<?php

namespace App\Http\Controllers;

class BoardController extends Controller
{
    public function show(int $board = 1)
    {
        // TODO: ganti dengan Eloquent, mis. Board::with('columns.cards.assignee')->findOrFail($board)
        $board = [
            'name'      => 'Pengembangan Web Plank',
            'title'     => 'Pengembangan Web Plank (UTS Pemrograman Web)',
            'owner'     => 'satu@example.com',
            'sprint'    => 'Sprint Aktif #2',
            'members'   => ['S1', 'D2', 'CR'],
            'assignees' => ['S1' => 'S1', 'D2' => 'D2', 'CR' => 'CR'],
            'columns'   => [
                [
                    'id' => 1, 'title' => 'To Do', 'color' => 'bg-indigo-500',
                    'cards' => [
                        [
                            'id' => 1, 'title' => 'Setup Project Laravel & Breeze Auth',
                            'description' => 'Konfigurasi instalasi awal Laravel 11, Breeze kit dengan styling Bootstrap 5, dan seeding akun.',
                            'priority' => 'high',
                            'labels' => [['text' => 'Backend', 'color' => 'indigo'], ['text' => 'Setup', 'color' => 'gray']],
                            'checklist' => [3, 3], 'attachments' => 2, 'due_date' => '25 Okt 2025', 'assignee' => 'S1',
                        ],
                        [
                            'id' => 2, 'title' => 'Rancang Database plank.sql & Migration',
                            'description' => 'Struktur tabel: users, boards, columns, cards, labels, card_attachments sesuai schema.',
                            'priority' => 'medium',
                            'labels' => [['text' => 'Database', 'color' => 'blue'], ['text' => 'Backend', 'color' => 'indigo']],
                            'checklist' => [1, 4], 'attachments' => 5, 'due_date' => '27 Okt 2025', 'assignee' => 'D2',
                        ],
                    ],
                ],
                [
                    'id' => 2, 'title' => 'In Progress', 'color' => 'bg-amber-700',
                    'cards' => [
                        [
                            'id' => 3, 'title' => 'CRUD TaskController & BoardColumn',
                            'description' => 'Implementasikan endpoint AJAX untuk reorder urutan kartu serta sinkronisasi data JSON.',
                            'priority' => 'urgent', 'overdue' => true,
                            'labels' => [['text' => 'Backend', 'color' => 'indigo']],
                            'due_date' => '22 Okt 2025', 'assignee' => 'D2',
                        ],
                        [
                            'id' => 4, 'title' => 'Slicing Tampilan Blade dengan Bootstrap 5',
                            'description' => 'Slicing navbar responsif, layout grid multi-board, modal popup detail tiket, dan card style.',
                            'priority' => 'medium',
                            'labels' => [['text' => 'Frontend', 'color' => 'green']],
                            'checklist' => [4, 6], 'comments' => 3, 'due_date' => '29 Okt 2025', 'assignee' => 'S1',
                        ],
                    ],
                ],
                [
                    'id' => 3, 'title' => 'Code Review', 'color' => 'bg-indigo-600',
                    'cards' => [
                        [
                            'id' => 5, 'title' => 'Implementasi BoardPolicy & Middleware Auth',
                            'description' => 'Validasi hak akses pengguna anggota board yang bisa mengubah urutan kartu atau menghapus.',
                            'priority' => 'high', 'branch' => 'PR #14: feature/board-policy',
                            'labels' => [['text' => 'Security', 'color' => 'purple'], ['text' => 'Backend', 'color' => 'indigo']],
                            'due_date' => '30 Okt 2025', 'assignee' => 'S1',
                        ],
                    ],
                ],
            ],
        ];

        return view('boards.show', compact('board'));
    }
}
