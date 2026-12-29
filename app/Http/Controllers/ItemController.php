<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Tampilkan daftar laporan (kelola Edit / Resolve / Delete).
     */
    public function index()
    {
        $items = Item::latest()->paginate(10);

        return view('items.manage', compact('items'));
    }

    /**
     * Tampilkan form Report Item.
     */
    public function create()
    {
        return view('report');
    }

    /**
     * Simpan laporan baru + upload foto ke storage/app/public/items.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:lost,found'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'campus_region' => ['required', 'string', 'max:100'],
            'campus_location' => ['required', 'string', 'max:150'],
            'reported_at' => ['required', 'date'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string', 'max:2000'],
            'is_deposited' => ['nullable', 'boolean'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        Item::create([
            'type' => $validated['type'],
            'name' => $validated['name'],
            'category' => $validated['category'],
            'campus_region' => $validated['campus_region'],
            'campus_location' => $validated['campus_location'],
            'reported_at' => $validated['reported_at'],
            'photo_path' => $photoPath,
            'description' => $validated['description'],
            'is_deposited' => $request->boolean('is_deposited'),
            'status' => 'active',
        ]);

        return redirect()
            ->route('items.manage')
            ->with('success', 'Laporan berhasil dikirim!');
    }

    /**
     * Tampilkan form Edit laporan.
     */
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    /**
     * Perbarui data laporan.
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:lost,found'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'campus_region' => ['required', 'string', 'max:100'],
            'campus_location' => ['required', 'string', 'max:150'],
            'reported_at' => ['required', 'date'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string', 'max:2000'],
            'is_deposited' => ['nullable', 'boolean'],
        ]);

        $photoPath = $item->photo_path;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        $item->update([
            'type' => $validated['type'],
            'name' => $validated['name'],
            'category' => $validated['category'],
            'campus_region' => $validated['campus_region'],
            'campus_location' => $validated['campus_location'],
            'reported_at' => $validated['reported_at'],
            'photo_path' => $photoPath,
            'description' => $validated['description'],
            'is_deposited' => $request->boolean('is_deposited'),
        ]);

        return redirect()
            ->route('items.manage')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Tandai laporan selesai (active -> resolved).
     */
    public function resolve(Item $item)
    {
        if ($item->status === 'resolved') {
            return back()->with('success', 'Laporan ini sudah berstatus resolved.');
        }

        $item->update(['status' => 'resolved']);

        return back()->with('success', 'Laporan berhasil ditandai sebagai Resolved.');
    }

    /**
     * Hapus laporan beserta foto di storage jika ada.
     */
    public function destroy(Item $item)
    {
        if ($item->photo_path) {
            Storage::disk('public')->delete($item->photo_path);
        }

        $item->delete();

        return redirect()
            ->route('items.manage')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}