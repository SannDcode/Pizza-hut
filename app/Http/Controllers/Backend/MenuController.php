<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $selectedCategory = trim((string) $request->query('kategori', ''));

        $query = MenuItem::with('category')->orderByDesc('updatedDate');
        if ($selectedCategory !== '') {
            $query->where('catName', $selectedCategory);
        }

        return view('backend.menu.index', [
            'judul' => 'Manajemen Menu',
            'index' => $query->get(),
            'categories' => MenuCategory::orderBy('catName')->get(),
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function create()
    {
        return view('backend.menu.create', [
            'judul' => 'Tambah Menu Baru',
            'categories' => MenuCategory::orderBy('catName')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'itemName' => ['required', 'string', 'max:255'],
            'catName' => ['required', 'string', 'exists:menucategory,catName'],
            'price' => ['required', 'integer', 'min:1000'],
            'status' => ['required', 'in:Available,Unavailable'],
            'description' => ['required', 'string', 'max:1000'],
            'is_popular' => ['nullable', 'boolean'],
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:2048'],
        ]);

        $file = $request->file('image');
        $fileName = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        ImageHelper::uploadAndResize($file, 'storage/img-menu/', $fileName, 800, null);

        MenuItem::create([
            'itemName' => $validated['itemName'],
            'catName' => $validated['catName'],
            'price' => $validated['price'],
            'status' => $validated['status'],
            'description' => $validated['description'],
            'is_popular' => $request->boolean('is_popular'),
            'image' => $fileName,
        ]);

        return redirect()->route('backend.menu.index')
            ->with('success', 'Item menu berhasil disimpan.');
    }

    public function show(string $id)
    {
        $menu = MenuItem::with('category')->findOrFail($id);

        return view('backend.menu.show', [
            'judul' => 'Detail Menu',
            'menu' => $menu,
        ]);
    }

    public function edit(string $id)
    {
        $menu = MenuItem::findOrFail($id);

        return view('backend.menu.edit', [
            'judul' => 'Ubah Item Menu',
            'edit' => $menu,
            'categories' => MenuCategory::orderBy('catName')->get(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $menu = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'itemName' => ['required', 'string', 'max:255'],
            'catName' => ['required', 'string', 'exists:menucategory,catName'],
            'price' => ['required', 'integer', 'min:1000'],
            'status' => ['required', 'in:Available,Unavailable'],
            'description' => ['required', 'string', 'max:1000'],
            'is_popular' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:2048'],
        ]);

        $data = [
            'itemName' => $validated['itemName'],
            'catName' => $validated['catName'],
            'price' => $validated['price'],
            'status' => $validated['status'],
            'description' => $validated['description'],
            'is_popular' => $request->boolean('is_popular'),
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            ImageHelper::deleteIfExists('storage/img-menu/', $menu->image);
            ImageHelper::uploadAndResize($file, 'storage/img-menu/', $fileName, 800, null);
            $data['image'] = $fileName;
        }

        $menu->update($data);

        return redirect()->route('backend.menu.index')
            ->with('success', 'Item menu berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $menu = MenuItem::findOrFail($id);
        ImageHelper::deleteIfExists('storage/img-menu/', $menu->image);
        $menu->delete();

        return redirect()->route('backend.menu.index')
            ->with('success', 'Item menu berhasil dihapus.');
    }

    public function togglePopular(Request $request, string $id)
    {
        $menu = MenuItem::findOrFail($id);
        $menu->update([
            'is_popular' => ! $menu->is_popular,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'is_popular' => $menu->is_popular,
            ]);
        }

        return back()->with('success', 'Status populer diperbarui.');
    }

    public function formMenu()
    {
        return view('backend.laporan.form_menu', [
            'judul' => 'Laporan Data Menu',
        ]);
    }

    public function cetakMenu(Request $request)
    {
        if ($request->isMethod('get') && ! $request->filled('tanggal_awal')) {
            return redirect()->route('backend.laporan.formmenu');
        }

        $validated = $request->validate([
            'tanggal_awal' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_awal'],
        ]);

        $cetak = MenuItem::with('category')
            ->whereBetween('dateCreated', [
                $validated['tanggal_awal'] . ' 00:00:00',
                $validated['tanggal_akhir'] . ' 23:59:59',
            ])
            ->orderByDesc('itemId')
            ->get();

        return view('backend.laporan.cetak_menu', [
            'judul' => 'Laporan Data Menu Restoran',
            'tanggalAwal' => $validated['tanggal_awal'],
            'tanggalAkhir' => $validated['tanggal_akhir'],
            'cetak' => $cetak,
        ]);
    }
}
