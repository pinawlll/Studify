<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Http\Requests\Profile\UpdatePreferencesRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display profile edit page.
     */
    public function edit(Request $request): \Illuminate\View\View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    /**
     * Update user profile.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $user->update($data);

        return redirect()->route('profile.edit')
            ->with('success', 'Biodata berhasil diperbarui.');
    }

    /**
     * Update password.
     */
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi lama tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('profile.edit')
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }

    /**
     * Update preferences (theme & sidebar state).
     */
    public function updatePreferences(UpdatePreferencesRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if (isset($data['theme'])) {
            $data['theme_preference'] = $data['theme'];
            unset($data['theme']);
        }

        $user->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Preferensi berhasil disimpan.',
            'theme' => $user->theme_preference,
            'sidebar_collapsed' => $user->sidebar_collapsed,
        ]);
    }
}