<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Label;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * Manajemen label berwarna per board (hanya pemilik board).
 * Form-nya ada di halaman anggota per board (members.show).
 */
class LabelController extends Controller
{
    // POST /boards/{board}/labels  -> boards.labels.store
    public function store(Request $request, Board $board): RedirectResponse
    {
        Gate::authorize('update', $board);

        $data = $this->validated($request, $board);

        $board->labels()->create($data);

        return redirect()
            ->to(route('members.show', $board) . '#labels')
            ->with('status', "Label \"{$data['name']}\" berhasil dibuat.");
    }

    // PATCH /labels/{label}  -> labels.update
    public function update(Request $request, Label $label): RedirectResponse
    {
        $board = $label->board;
        Gate::authorize('update', $board);

        $data = $this->validated($request, $board, $label);

        $label->update($data);

        return redirect()
            ->to(route('members.show', $board) . '#labels')
            ->with('status', 'Label berhasil diperbarui.');
    }

    // DELETE /labels/{label}  -> labels.destroy
    public function destroy(Label $label): RedirectResponse
    {
        $board = $label->board;
        Gate::authorize('update', $board);

        // relasi di label_task ikut terhapus (cascadeOnDelete)
        $label->delete();

        return redirect()
            ->to(route('members.show', $board) . '#labels')
            ->with('status', "Label \"{$label->name}\" berhasil dihapus.");
    }

    private function validated(Request $request, Board $board, ?Label $label = null): array
    {
        $data = $request->validate([
            'name'  => [
                'required', 'string', 'max:50',
                Rule::unique('labels', 'name')
                    ->where('board_id', $board->id)
                    ->ignore($label?->id),
            ],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], [
            'name.unique'  => 'Nama label ini sudah dipakai di board ini.',
            'color.regex'  => 'Warna harus berupa kode hex, contoh #4F46E5.',
        ]);

        $data['color'] = strtolower($data['color']);

        return $data;
    }
}
