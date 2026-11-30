<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Pilihan urutan di halaman Anggota Tim (value => label).
     * Dipakai view members/index lewat variabel $sorts dan $sort.
     */
    private const SORTS = [
        'latest'  => 'Terbaru',
        'name'    => 'Nama Board (A-Z)',
        'members' => 'Jumlah Anggota',
        'role'    => 'Peran Anda (Owner dulu)',
    ];

    // ------------------------------------------------------------------
    // GET /members  -> members.index
    // Daftar board milik user + board yang diikuti, beserta ringkasan anggota.
    // ------------------------------------------------------------------
    public function index(Request $request): View
    {
        $user = $request->user();

        $data = $request->validate([
            'q'    => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'in:' . implode(',', array_keys(self::SORTS))],
        ]);

        $search = trim((string) ($data['q'] ?? ''));
        $sort   = $data['sort'] ?? 'latest';

        $boards = Board::query()
            // board milik user ATAU board yang user ikuti sebagai anggota
            ->where(function ($q) use ($user) {
                $q->where('owner_id', $user->id)
                  ->orWhereHas('members', fn ($m) => $m->whereKey($user->id));
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhereHas('tasks', fn ($t) => $t->where('tasks.title', 'like', "%{$search}%"));
                });
            })
            ->with([
                'owner:id,name,email',
                'members:id,name,email',
                // columns sudah terurut position; withCount untuk hitung tugas berjalan
                'columns' => fn ($q) => $q->withCount('tasks'),
            ])
            ->get()
            ->map(fn (Board $board) => $this->boardSummary($board, $user));

        $boards = match ($sort) {
            'name'    => $boards->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE),
            'members' => $boards->sortByDesc('people_count'),
            'role'    => $boards->sortByDesc('is_owner'),
            default   => $boards->sortByDesc('created_at'),
        };

        return view('members.index', [
            'boards' => $boards->values(),
            'sorts'  => self::SORTS,
            'sort'   => $sort,
        ]);
    }

    // ------------------------------------------------------------------
    // GET /boards/{board}/members  -> members.show
    // Anggota & label satu board (design/membersByIdBoard.png).
    // ------------------------------------------------------------------
    public function show(Request $request, Board $board): View
    {
        Gate::authorize('view', $board);

        $user = $request->user();

        $board->load([
            'owner:id,name,email',
            'members:id,name,email',
            'labels' => fn ($q) => $q->withCount('tasks')->orderBy('name'),
        ]);

        $activeTasks = $this->activeTaskCounts($board);
        $isOwner     = $board->isOwnedBy($user);

        // pemilik di urutan pertama, lalu anggota sesuai urutan nama
        $members = $board->members
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->prepend($board->owner)
            ->unique('id')
            ->values()
            ->map(fn (User $member) => [
                'id'           => $member->id,
                'name'         => $member->name,
                'email'        => $member->email,
                'initials'     => $member->initials,
                'is_owner'     => $board->isOwnedBy($member),
                'is_self'      => $member->is($user),
                'active_tasks' => $activeTasks[$member->id] ?? 0,
                // owner bisa mengeluarkan siapa saja (kecuali dirinya sendiri sebagai owner),
                // anggota biasa hanya bisa keluar sendiri
                'can_remove'   => ! $board->isOwnedBy($member)
                                  && ($isOwner || $member->is($user)),
            ]);

        $labels = $board->labels->map(fn ($label) => [
            'id'          => $label->id,
            'name'        => $label->name,
            'color'       => $label->color,
            'tasks_count' => $label->tasks_count,
        ]);

        return view('members.show', [
            'board'        => $board,
            'isOwner'      => $isOwner,
            'members'      => $members,
            'membersCount' => $members->count(),
            'labels'       => $labels,
        ]);
    }

    // ------------------------------------------------------------------
    // POST /boards/{board}/members  -> members.store
    // Undang user terdaftar lewat email (hanya pemilik board).
    // ------------------------------------------------------------------
    public function store(Request $request, Board $board): RedirectResponse
    {
        Gate::authorize('update', $board);

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $invitee = User::where('email', $data['email'])->first();

        if (! $invitee) {
            throw ValidationException::withMessages([
                'email' => 'Email ini belum terdaftar di Plank.',
            ]);
        }

        if ($board->isOwnedBy($invitee)) {
            throw ValidationException::withMessages([
                'email' => 'User ini adalah pemilik board.',
            ]);
        }

        if ($board->members()->whereKey($invitee->id)->exists()) {
            throw ValidationException::withMessages([
                'email' => 'User ini sudah menjadi anggota board.',
            ]);
        }

        $board->members()->attach($invitee->id);

        return redirect()
            ->route('members.show', $board)
            ->with('status', "{$invitee->name} berhasil ditambahkan ke board.");
    }

    // ------------------------------------------------------------------
    // DELETE /boards/{board}/members/{user}  -> members.destroy
    // Owner mengeluarkan anggota, atau anggota keluar sendiri.
    // ------------------------------------------------------------------
    public function destroy(Request $request, Board $board, User $user): RedirectResponse
    {
        Gate::authorize('view', $board);

        $actor = $request->user();

        // pemilik tidak boleh dikeluarkan
        if ($board->isOwnedBy($user)) {
            return back()->withErrors(['member' => 'Pemilik board tidak dapat dikeluarkan.']);
        }

        // selain owner, hanya boleh mengeluarkan diri sendiri
        abort_unless($board->isOwnedBy($actor) || $actor->is($user), 403);

        // user yang dituju harus benar-benar anggota board
        abort_unless($board->members()->whereKey($user->id)->exists(), 404);

        DB::transaction(function () use ($board, $user) {
            // lepaskan tugas yang ditugaskan ke user di board ini
            Task::query()
                ->whereIn('board_column_id', $board->columns()->reorder()->select('board_columns.id'))
                ->where('assigned_to', $user->id)
                ->update(['assigned_to' => null]);

            $board->members()->detach($user->id);
        });

        // anggota yang keluar sendiri tidak lagi punya akses ke halaman board ini
        if ($actor->is($user)) {
            return redirect()
                ->route('members.index')
                ->with('status', "Kamu telah keluar dari board \"{$board->name}\".");
        }

        return redirect()
            ->route('members.show', $board)
            ->with('status', "{$user->name} telah dikeluarkan dari board.");
    }

    // ------------------------------------------------------------------
    // Helper privat
    // ------------------------------------------------------------------

    /**
     * Ringkasan satu board untuk kartu di halaman Anggota Tim.
     * Key-nya sesuai yang dipakai view members/index.blade.php.
     */
    private function boardSummary(Board $board, User $user): array
    {
        // pemilik + anggota, tanpa duplikat
        $people = $board->members->prepend($board->owner)->unique('id')->values();

        // "Tugas berjalan" = semua tugas di luar kolom terakhir (Done)
        $ongoing = $board->columns->slice(0, -1)->sum('tasks_count');

        return [
            'id'            => $board->id,
            'name'          => $board->name,
            'description'   => $board->description,
            'is_owner'      => $board->isOwnedBy($user),
            'people'        => $people->map(fn (User $u) => $u->initials)->all(),
            'people_count'  => $people->count(),
            'columns_count' => $board->columns->count(),
            'ongoing_tasks' => $ongoing,
            'created_at'    => $board->created_at,
        ];
    }

    /**
     * Jumlah tugas aktif (di luar kolom terakhir) per user di satu board.
     *
     * @return Collection<int, int>  [user_id => jumlah]
     */
    private function activeTaskCounts(Board $board): Collection
    {
        $lastColumnId = $board->columns()->reorder('position', 'desc')->value('id');

        return Task::query()
            ->whereIn('board_column_id', $board->columns()->reorder()->select('board_columns.id'))
            ->when($lastColumnId, fn ($q) => $q->where('board_column_id', '!=', $lastColumnId))
            ->whereNotNull('assigned_to')
            ->groupBy('assigned_to')
            ->selectRaw('assigned_to, count(*) as total')
            ->pluck('total', 'assigned_to');
    }
}
