<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\BoardColumn;
use App\Models\Label;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $satu = $this->user('Demo Satu', 'satu@example.com');
            $dua  = $this->user('Demo Dua', 'dua@example.com');

            $this->plankBoard($satu, $dua);
            $this->kuyStudioBoard($dua, $satu);
            $this->belajarBoard($satu);
        });
    }

    private function user(string $name, string $email): User
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => 'password'] // di-hash otomatis oleh cast di model User
        );

        $user->forceFill(['email_verified_at' => $user->email_verified_at ?? now()])->save();

        return $user;
    }

    /**
     * Buat board beserta kolom, label, dan anggotanya.
     * Mengembalikan null kalau board dengan nama itu sudah ada.
     *
     * @param  list<string>               $columns
     * @param  array<string, string>      $labels  nama => kode hex
     * @param  list<User>                 $members
     * @return array{board: Board, columns: array<string, BoardColumn>, labels: array<string, Label>}|null
     */
    private function board(User $owner, string $name, string $description, array $columns, array $labels, array $members = []): ?array
    {
        if (Board::where('owner_id', $owner->id)->where('name', $name)->exists()) {
            return null;
        }

        $board = Board::create([
            'owner_id'    => $owner->id,
            'name'        => $name,
            'description' => $description,
        ]);

        foreach ($members as $member) {
            $board->members()->syncWithoutDetaching([$member->id]);
        }

        $columnModels = [];
        foreach (array_values($columns) as $i => $columnName) {
            $columnModels[$columnName] = BoardColumn::create([
                'board_id' => $board->id,
                'name'     => $columnName,
                'position' => $i,
            ]);
        }

        $labelModels = [];
        foreach ($labels as $labelName => $color) {
            $labelModels[$labelName] = Label::create([
                'board_id' => $board->id,
                'name'     => $labelName,
                'color'    => $color,
            ]);
        }

        return ['board' => $board, 'columns' => $columnModels, 'labels' => $labelModels];
    }

    /**
     * @param  array{board: Board, columns: array<string, BoardColumn>, labels: array<string, Label>}  $ctx
     * @param  list<array{0: string, 1: string, 2: string, 3: string, 4: int|null, 5: User|null, 6: list<string>}>  $tasks
     *         [kolom, judul, deskripsi, prioritas, tenggat (hari dari sekarang, boleh negatif), penanggung jawab, label]
     */
    private function tasks(array $ctx, User $creator, array $tasks): void
    {
        $positions = [];

        foreach ($tasks as [$column, $title, $description, $priority, $dueInDays, $assignee, $labelNames]) {
            $positions[$column] = $positions[$column] ?? 0;

            $task = Task::create([
                'board_column_id' => $ctx['columns'][$column]->id,
                'title'           => $title,
                'description'     => $description,
                'priority'        => $priority,
                'due_date'        => $dueInDays === null ? null : now()->addDays($dueInDays)->toDateString(),
                'position'        => $positions[$column]++,
                'created_by'      => $creator->id,
                'assigned_to'     => $assignee?->id,
            ]);

            $task->labels()->sync(
                collect($labelNames)->map(fn ($name) => $ctx['labels'][$name]->id)->all()
            );
        }
    }

    private function plankBoard(User $owner, User $member): void
    {
        $ctx = $this->board(
            $owner,
            'Plank - Tugas Besar',
            'Pengerjaan aplikasi kanban Plank untuk tugas besar mata kuliah pemrograman web.',
            ['To Do', 'In Progress', 'Review', 'Done'],
            [
                'Backend'  => '#198754',
                'Frontend' => '#0d6efd',
                'Database' => '#6f42c1',
                'Bug'      => '#dc3545',
                'Desain'   => '#fd7e14',
            ],
            [$member],
        );

        if ($ctx === null) {
            return;
        }

        $this->tasks($ctx, $owner, [
            ['To Do', 'Tulis dokumentasi README', 'Cara instalasi, akun demo, dan pembagian tugas anggota.', 'medium', 5, $member, ['Backend']],
            ['To Do', 'Rapikan tampilan halaman anggota tim', 'Samakan jarak dan ukuran avatar dengan halaman board.', 'low', 7, $member, ['Frontend', 'Desain']],
            ['To Do', 'Validasi tanggal tenggat saat edit task', 'Tenggat tidak boleh diisi tanggal yang sudah lewat untuk task baru.', 'medium', 3, $owner, ['Backend']],
            ['In Progress', 'Fitur pindah task antar kolom', 'Task bisa dipindah lewat menu di kartu, posisi dihitung ulang di kolom tujuan.', 'high', 2, $owner, ['Backend', 'Frontend']],
            ['In Progress', 'Pencarian board dan task', 'Kolom cari di header mencari nama board dan judul task.', 'medium', 4, $member, ['Backend']],
            ['Review', 'Policy hak akses board', 'Hanya pemilik yang boleh mengubah dan menghapus board. Anggota hanya bisa melihat dan mengelola task.', 'high', 1, $owner, ['Backend']],
            ['Review', 'Halaman login dan register', 'Alur daftar lalu login, serta pengalihan ke halaman board setelah masuk.', 'medium', 0, $member, ['Frontend']],
            ['Done', 'Rancang struktur database', 'Tabel users, boards, board_members, board_columns, tasks, labels, dan label_task.', 'high', -6, $owner, ['Database']],
            ['Done', 'Setup project Laravel dan Breeze', 'Instalasi awal, koneksi MySQL, dan autentikasi dasar.', 'medium', -10, $owner, ['Backend']],
            ['Done', 'Buat desain halaman di Figma', 'Daftar board, detail board, anggota tim, dan form task.', 'low', -8, $member, ['Desain']],
            ['In Progress', 'Perbaiki label tidak tampil di kartu', 'Label dengan warna hex tertentu tidak muncul di daftar board.', 'urgent', -2, $member, ['Bug', 'Frontend']],
        ]);
    }

    private function kuyStudioBoard(User $owner, User $member): void
    {
        $ctx = $this->board(
            $owner,
            'Website Kuy Studio',
            'Pembuatan website profil dan portofolio untuk Kuy Studio.',
            ['To Do', 'In Progress', 'Done'],
            [
                'Konten'   => '#ffc107',
                'Frontend' => '#0d6efd',
                'Desain'   => '#fd7e14',
                'Backend'  => '#198754',
            ],
            [$member],
        );

        if ($ctx === null) {
            return;
        }

        $this->tasks($ctx, $owner, [
            ['To Do', 'Kumpulkan foto portofolio', 'Minta file asli dari tiap anggota tim, minimal 6 proyek.', 'medium', 6, $member, ['Konten']],
            ['To Do', 'Halaman kontak dan formulir pesan', 'Formulir sederhana dengan validasi dan pengiriman ke email studio.', 'medium', 9, $owner, ['Frontend', 'Backend']],
            ['In Progress', 'Desain beranda', 'Hero, daftar layanan, dan potongan portofolio.', 'high', 3, $owner, ['Desain']],
            ['In Progress', 'Tulis teks halaman Tentang Kami', 'Profil singkat studio dan anggota tim.', 'low', 5, $member, ['Konten']],
            ['Done', 'Tentukan palet warna dan font', 'Sudah disetujui seluruh tim.', 'low', -4, $owner, ['Desain']],
            ['Done', 'Pesan domain dan hosting', 'Paket hosting paling kecil sudah cukup untuk tahap awal.', 'medium', -7, $owner, ['Backend']],
        ]);
    }

    private function belajarBoard(User $owner): void
    {
        $ctx = $this->board(
            $owner,
            'Belajar Laravel',
            'Catatan pribadi materi yang sedang dipelajari.',
            ['To Do', 'In Progress', 'Done'],
            [
                'Teori'  => '#6c757d',
                'Latihan' => '#198754',
            ],
        );

        if ($ctx === null) {
            return;
        }

        $this->tasks($ctx, $owner, [
            ['To Do', 'Pelajari Eloquent relationship', 'hasMany, belongsToMany, dan hasManyThrough.', 'medium', 8, null, ['Teori']],
            ['To Do', 'Latihan testing dengan PHPUnit', 'Tulis feature test untuk login dan register.', 'low', 12, null, ['Latihan']],
            ['In Progress', 'Middleware dan route group', 'Pahami urutan middleware auth dan guest.', 'medium', 2, $owner, ['Teori']],
            ['Done', 'Instalasi Laravel dan XAMPP', null, 'low', -12, $owner, ['Latihan']],
            ['Done', 'Migration dan seeder dasar', 'Sudah bisa membuat tabel dan mengisi data awal.', 'low', -9, $owner, ['Latihan', 'Teori']],
        ]);
    }
}
