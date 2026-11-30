<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\BoardColumn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

/**
 * Kelola kolom Kanban. Hanya pemilik board yang boleh menambah,
 * mengganti nama, atau menghapus kolom.
 *
 * Catatan: kolom TERAKHIR dianggap "Done" (task di sana tidak ditandai
 * overdue), jadi kolom baru disisipkan tepat SEBELUM kolom terakhir.
 */
class ColumnController extends Controller
{
    // POST /boards/{board}/columns  -> boards.columns.store
    public function store(Request $request, Board $board): RedirectResponse
    {
        Gate::authorize('update', $board);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($board, $data) {
            $last = $board->columns()->get()->last();

            if ($last) {
                // kolom baru menempati posisi kolom terakhir; kolom terakhir bergeser satu
                $position = $last->position;
                $last->update(['position' => $position + 1]);
            } else {
                $position = 1;
            }

            $board->columns()->create([
                'name'     => $data['name'],
                'position' => $position,
            ]);
        });

        return redirect()
            ->route('boards.show', $board)
            ->with('status', "Kolom \"{$data['name']}\" berhasil ditambahkan.");
    }

    // PATCH /columns/{column}  -> columns.update
    public function update(Request $request, BoardColumn $column): RedirectResponse
    {
        $board = $column->board;
        Gate::authorize('update', $board);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('boards.show', $board)
                ->with('error', $validator->errors()->first());
        }

        $column->update(['name' => $validator->validated()['name']]);

        return redirect()
            ->route('boards.show', $board)
            ->with('status', 'Nama kolom berhasil diperbarui.');
    }

    // DELETE /columns/{column}  -> columns.destroy
    public function destroy(BoardColumn $column): RedirectResponse
    {
        $board = $column->board;
        Gate::authorize('update', $board);

        if ($board->columns()->count() <= 1) {
            return redirect()
                ->route('boards.show', $board)
                ->with('error', 'Board harus memiliki minimal satu kolom.');
        }

        // jangan hapus diam-diam task milik anggota tim
        if ($column->tasks()->exists()) {
            return redirect()
                ->route('boards.show', $board)
                ->with('error', "Kolom \"{$column->name}\" masih berisi tugas. Pindahkan atau hapus tugasnya dulu.");
        }

        $column->delete();

        return redirect()
            ->route('boards.show', $board)
            ->with('status', "Kolom \"{$column->name}\" berhasil dihapus.");
    }
}
