<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('orders')->orderByDesc('dateCreated')->get();

        return view('backend.user.index', [
            'judul' => 'Data Pelanggan (User)',
            'index' => $users,
        ]);
    }

    public function create()
    {
        return view('backend.user.create', [
            'judul' => 'Tambah Pelanggan',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'min:10', 'max:15'],
            'password' => ['required', 'string', 'min:6'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:2048'],
        ]);

        $fileName = 'default.jpg';
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $fileName = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            ImageHelper::uploadAndResize($file, 'storage/img-user/', $fileName, 385, 400);
        }

        User::create([
            'email' => $validated['email'],
            'firstName' => $validated['firstName'],
            'lastName' => $validated['lastName'],
            'contact' => $validated['contact'],
            'password' => Hash::make($validated['password']),
            'profile_image' => $fileName,
        ]);

        return redirect()->route('backend.user.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(string $email)
    {
        $user = User::where('email', $email)->firstOrFail();

        return view('backend.user.edit', [
            'judul' => 'Ubah Data Pelanggan',
            'edit' => $user,
        ]);
    }

    public function update(Request $request, string $email)
    {
        $user = User::where('email', $email)->firstOrFail();

        $validated = $request->validate([
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'min:10', 'max:15'],
            'password' => ['nullable', 'string', 'min:6'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:2048'],
        ]);

        $data = [
            'firstName' => $validated['firstName'],
            'lastName' => $validated['lastName'],
            'contact' => $validated['contact'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $fileName = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            ImageHelper::deleteIfExists('storage/img-user/', $user->profile_image);
            ImageHelper::uploadAndResize($file, 'storage/img-user/', $fileName, 385, 400);
            $data['profile_image'] = $fileName;
        }

        $user->update($data);

        return redirect()->route('backend.user.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(string $email)
    {
        $user = User::where('email', $email)->firstOrFail();
        ImageHelper::deleteIfExists('storage/img-user/', $user->profile_image);
        $user->delete();

        return redirect()->route('backend.user.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }

    public function formUser()
    {
        return view('backend.laporan.form_user', [
            'judul' => 'Laporan Data Pelanggan',
        ]);
    }

    public function cetakUser(Request $request)
    {
        if ($request->isMethod('get') && ! $request->filled('tanggal_awal')) {
            return redirect()->route('backend.laporan.formuser');
        }

        $validated = $request->validate([
            'tanggal_awal' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_awal'],
        ]);

        $cetak = User::withCount('orders')
            ->whereBetween('dateCreated', [
                $validated['tanggal_awal'] . ' 00:00:00',
                $validated['tanggal_akhir'] . ' 23:59:59',
            ])
            ->orderByDesc('dateCreated')
            ->get();

        return view('backend.laporan.cetak_user', [
            'judul' => 'Laporan Data Pelanggan',
            'tanggalAwal' => $validated['tanggal_awal'],
            'tanggalAkhir' => $validated['tanggal_akhir'],
            'cetak' => $cetak,
        ]);
    }
}
