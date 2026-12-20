<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = MenuCategory::withCount('items')->orderBy('catName', 'asc')->get();

        return view('backend.kategori.index', [
            'judul' => 'Data Kategori Menu',
            'index' => $kategori,
        ]);
    }

    public function create()
    {
        return view('backend.kategori.create', [
            'judul' => 'Tambah Kategori Menu',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'catName' => ['required', 'string', 'max:255', 'unique:menucategory,catName'],
        ]);

        MenuCategory::create($validated);

        return redirect()->route('backend.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $kategori = MenuCategory::findOrFail($id);

        return view('backend.kategori.edit', [
            'judul' => 'Ubah Kategori Menu',
            'edit' => $kategori,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $kategori = MenuCategory::findOrFail($id);

        $validated = $request->validate([
            'catName' => ['required', 'string', 'max:255', 'unique:menucategory,catName,' . $kategori->catId . ',catId'],
        ]);

        $oldName = $kategori->catName;
        $kategori->update($validated);

        if ($oldName !== $validated['catName']) {
            MenuItem::where('catName', $oldName)->update(['catName' => $validated['catName']]);
        }

        return redirect()->route('backend.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $kategori = MenuCategory::findOrFail($id);

        if ($kategori->items()->exists()) {
            return redirect()->route('backend.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki item menu.');
        }

        $kategori->delete();

        return redirect()->route('backend.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
