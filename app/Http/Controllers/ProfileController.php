<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::guard('web')->user();

        $rawCounts = Order::where('email', $user->email)
            ->select('order_status', DB::raw('COUNT(*) as total'))
            ->groupBy('order_status')
            ->pluck('total', 'order_status');

        $statusCounts = [];
        foreach (['Pending', 'Processing', 'On the way', 'Completed', 'Cancelled'] as $st) {
            $statusCounts[$st] = (int) ($rawCounts[$st] ?? 0);
        }

        return view('frontend.profile', [
            'judul' => 'Pengaturan Profil - Pizza Hut',
            'user' => $user,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::guard('web')->user();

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

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
