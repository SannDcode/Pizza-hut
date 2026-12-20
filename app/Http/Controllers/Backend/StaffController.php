<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = Staff::orderByDesc('createdAt')->get();

        return view('backend.staff.index', [
            'judul' => 'Data Staff',
            'index' => $staffs,
        ]);
    }

    public function create()
    {
        return view('backend.staff.create', [
            'judul' => 'Tambah Staff',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:100', 'unique:staff,email'],
            'firstName' => ['required', 'string', 'max:50'],
            'lastName' => ['required', 'string', 'max:50'],
            'contact' => ['required', 'string', 'min:10', 'max:15'],
            'role' => ['required', 'in:superadmin,admin,delivery boy,waiter'],
            'password' => ['required', 'string', 'min:6'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:2048'],
        ]);

        $fileName = 'default.jpg';
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $fileName = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            ImageHelper::uploadAndResize($file, 'storage/img-user/', $fileName, 385, 400);
        }

        Staff::create([
            'email' => $validated['email'],
            'firstName' => $validated['firstName'],
            'lastName' => $validated['lastName'],
            'contact' => $validated['contact'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'profile_image' => $fileName,
        ]);

        return redirect()->route('backend.staff.index')
            ->with('success', 'Data staff berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $staff = Staff::findOrFail($id);

        return view('backend.staff.edit', [
            'judul' => 'Ubah Data Staff',
            'edit' => $staff,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $staff = Staff::findOrFail($id);

        $validated = $request->validate([
            'firstName' => ['required', 'string', 'max:50'],
            'lastName' => ['required', 'string', 'max:50'],
            'contact' => ['required', 'string', 'min:10', 'max:15'],
            'role' => ['required', 'in:superadmin,admin,delivery boy,waiter'],
            'password' => ['nullable', 'string', 'min:6'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:2048'],
        ]);

        $data = [
            'firstName' => $validated['firstName'],
            'lastName' => $validated['lastName'],
            'contact' => $validated['contact'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $fileName = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            ImageHelper::deleteIfExists('storage/img-user/', $staff->profile_image);
            ImageHelper::uploadAndResize($file, 'storage/img-user/', $fileName, 385, 400);
            $data['profile_image'] = $fileName;
        }

        $staff->update($data);

        return redirect()->route('backend.staff.index')
            ->with('success', 'Data staff berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $staff = Staff::findOrFail($id);

        if ((int) Auth::guard('staff')->id() === (int) $staff->id) {
            return redirect()->route('backend.staff.index')
                ->with('error', 'Akun yang sedang aktif tidak dapat dihapus.');
        }

        ImageHelper::deleteIfExists('storage/img-user/', $staff->profile_image);
        $staff->delete();

        return redirect()->route('backend.staff.index')
            ->with('success', 'Data staff berhasil dihapus.');
    }
}
