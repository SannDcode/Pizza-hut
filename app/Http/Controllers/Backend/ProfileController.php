<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\ImageHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('backend.profile.edit', [
            'judul' => 'Pengaturan Profil Admin',
            'staff' => Auth::guard('staff')->user(),
        ]);
    }

    public function update(Request $request)
    {
        $staff = Auth::guard('staff')->user();

        $validated = $request->validate([
            'firstName' => ['required', 'string', 'max:50'],
            'lastName' => ['required', 'string', 'max:50'],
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
            ImageHelper::deleteIfExists('storage/img-user/', $staff->profile_image);
            ImageHelper::uploadAndResize($file, 'storage/img-user/', $fileName, 385, 400);
            $data['profile_image'] = $fileName;
        }

        $staff->update($data);

        return redirect()->route('backend.profile.edit')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }
}
