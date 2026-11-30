<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\BoardColumn;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BoardController extends Controller
{
    /**
     * Kolom bawaan yang otomatis dibuat saat board baru dibuat.
     * Kolom terakhir dianggap "Done" (task di sana tidak ditandai overdue).
     */
    private const DEFAULT_COLUMNS = ['To Do', 'In Progress', 'Done'];

    /**
     * Warna titik di header kolom (class Tailwind yang dipakai x-kanban.column).
     * Dipakai bergantian sesuai urutan kolom, karena tabel board_columns
     * tidak punya kolom warna.
     */
    private const COLUMN_DOTS = [
        'bg-indigo-500',
        'bg-amber-700',
        'bg-indigo-600',
        'bg-emerald-500',
        'bg-rose-500',
        'bg-sky-500',
    ];

    /**
     * Pemetaan kode hex label (di database) ke nama warna yang dikenal
     * komponen x-ui.badge. Kode di luar daftar ini jatuh ke "gray".
     */
    private const LABEL_COLORS = [
        '#6c757d' => 'gray',
        '#6610f2' => 'indigo',
        '#0d6efd' => 'blue',
        '#198754' => 'green',
        '#dc3545' => 'red',
        '#fd7e14' => 'orange',
        '#ffc107' => 'yellow',
        '#6f42c1' => 'purple',
    ];

    /**
     * Daftar board: milik user dan yang dibagikan ke user.
     * (Butuh view resources/views/boards/index.blade.php, atau arahkan
     * route /dashboard ke method ini.)
     */
    public function index(Request $request): View
{
    $user   = $request->user();
    $search = trim((string) $request->query('q', ''));

    $filter = fn ($query) => $query->where(function ($q) use ($search) {
        $q->where('boards.name', 'like', "%{$search}%")
          ->orWhereHas('tasks', fn ($t) => $t->where('tasks.title', 'like', "%{$search}%"));
    });

    $ownedBoards = $user->ownedBoards()
        ->when($search !== '', $filter)
        ->with('labels:id,board_id,name')
        ->withCount(['columns', 'tasks'])
        ->latest()
        ->get();

    $sharedBoards = $user->boards()
        ->when($search !== '', $filter)
        ->with(['owner:id,name,email', 'labels:id,board_id,name'])
        ->withCount(['columns', 'tasks'])
        ->latest('boards.created_at')
        ->get();

    return view('boards.index', compact('ownedBoards', 'sharedBoards'));
}


    /**
     * Simpan board baru + 3 kolom bawaan (To Do, In Progress, Done).
     * Form-nya berupa modal dari tombol "+ Buat Board Baru".
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Board::class);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $board = DB::transaction(function () use ($request, $data) {
            $board = $request->user()->ownedBoards()->create($data);

            foreach (self::DEFAULT_COLUMNS as $i => $name) {
                $board->columns()->create([
                    'name'     => $name,
                    'position' => $i + 1,
                ]);
            }

            return $board;
        });

        return redirect()
            ->route('boards.show', $board)
            ->with('status', 'Board berhasil dibuat.');
    }

    /**
     * Tampilan papan Kanban.
     *
     * Data Eloquent diubah ke bentuk array yang sama dengan data dummy
     * sebelumnya, jadi boards/show.blade.php dan komponen kanban
     * tidak perlu diubah.
     *
     * Filter lewat query string (sesuai form di x-kanban.toolbar):
     *   ?q=judul &priority=high &assignee=<id user>
     */
    public function show(Request $request, Board $board): View
    {
        Gate::authorize('view', $board);

        $filters = $request->validate([
            'q'        => ['nullable', 'string', 'max:100'],
            'priority' => ['nullable', 'in:urgent,high,medium,low'],
            'assignee' => ['nullable', 'integer'],
        ]);

        $board->load([
            'owner:id,name,email',
            'members:id,name,email',
            'columns.tasks' => function ($query) use ($filters) {
                $query
                    ->when($filters['q'] ?? null, fn ($q, $v) => $q->where('title', 'like', "%{$v}%"))
                    ->when($filters['priority'] ?? null, fn ($q, $v) => $q->where('priority', $v))
                    ->when($filters['assignee'] ?? null, fn ($q, $v) => $q->where('assigned_to', $v));
            },
            'columns.tasks.labels',
            'columns.tasks.assignee:id,name',
        ]);

        // pemilik + anggota, tanpa duplikat
        $people = $board->members->prepend($board->owner)->unique('id')->values();

        $lastIndex = $board->columns->count() - 1;

        $columns = $board->columns->values()->map(
            fn (BoardColumn $column, int $i) => [
                'id'    => $column->id,
                'title' => $column->name,
                'color' => self::COLUMN_DOTS[$i % count(self::COLUMN_DOTS)],
                'cards' => $column->tasks->map(
                    fn (Task $task) => $this->cardData($task, $i === $lastIndex)
                )->all(),
            ]
        )->all();

        $data = [
            'name'      => $board->name,
            'title'     => $board->name,
            'owner'     => $board->owner->email,
            'owner_is_you' => $board->isOwnedBy($request->user()),
            'sprint'    => null,
            'members'   => $people->map(fn (User $u) => $this->initials($u->name))->all(),
            'assignees' => $people->mapWithKeys(fn (User $u) => [$u->id => $u->name])->all(),
            'columns'   => $columns,
        ];

        return view('boards.show', [
            'board'         => $data,
            'boardModel'    => $board, // untuk form/route (mis. route('boards.update', $boardModel))
            'isOwner'       => $board->isOwnedBy($request->user()),
            'sidebarBoards' => $this->sidebarBoards($request->user(), $board),
        ]);
    }

    /**
     * Ubah nama / deskripsi board (hanya pemilik).
     */
    public function update(Request $request, Board $board): RedirectResponse
    {
        Gate::authorize('update', $board);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $board->update($data);

        return redirect()
            ->route('boards.show', $board)
            ->with('status', 'Board berhasil diperbarui.');
    }

    /**
     * Hapus board (hanya pemilik). Kolom, task, label, dan anggota ikut
     * terhapus lewat cascadeOnDelete di migration.
     */
    public function destroy(Board $board): RedirectResponse
    {
        Gate::authorize('delete', $board);

        $board->delete();

        return redirect()
            ->route('boards.index')
            ->with('status', 'Board berhasil dihapus.');
    }

    // ------------------------------------------------------------------
    // Helper privat
    // ------------------------------------------------------------------

    /**
     * Ubah satu Task menjadi array untuk <x-kanban.card>.
     */
    private function cardData(Task $task, bool $inLastColumn): array
    {
        return [
            'id'          => $task->id,
            'title'       => $task->title,
            'description' => $task->description,
            'priority'    => $task->priority,
            'labels'      => $task->labels->map(fn ($label) => [
                'text'  => $label->name,
                'color' => self::LABEL_COLORS[strtolower($label->color)] ?? 'gray',
                'hex'   => $label->color, // warna asli, dipakai x-ui.badge
            ])->all(),
            'due_date'    => $task->due_date?->locale('id')->translatedFormat('d M Y') ?? '-',
            // task di kolom terakhir (Done) tidak ditandai overdue
            'overdue'     => $task->is_overdue && ! $inLastColumn,
            'assignee'    => $task->assignee ? $this->initials($task->assignee->name) : null,
        ];
    }

    /**
     * "Fauzi Rahman" -> "FR", "Fauzi" -> "F".
     */
    private function initials(string $name): string
    {
        $letters = collect(preg_split('/\s+/', trim($name)))
            ->filter()
            ->take(2)
            ->map(fn ($word) => Str::upper(Str::substr($word, 0, 1)))
            ->implode('');

        return $letters !== '' ? $letters : '?';
    }

    /**
     * Daftar board untuk sidebar "Board Favorit" (milik + diikuti).
     */
    private function sidebarBoards(User $user, Board $current)
    {
        return $user->ownedBoards()->get(['id', 'name'])
            ->merge($user->boards()->get(['boards.id', 'boards.name']))
            ->unique('id')
            ->map(fn (Board $b) => [
                'id'     => $b->id,
                'name'   => $b->name,
                'active' => $b->is($current),
            ])
            ->values();
    }
}
