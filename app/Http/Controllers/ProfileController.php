<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\ImageVariantService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request, ImageVariantService $images): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->safe()->except(['photo']);
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($request->hasFile('photo')) {
            $oldPaths = [$user->photo, $user->photo_thumbnail, $user->photo_square];
            $variants = $images->storeUserPhotoVariants($request->file('photo'));
            $user->fill($variants);
            $images->deleteVariants(...$oldPaths);
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function destroy(Request $request, ImageVariantService $images): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        $photoPaths = [$user->photo, $user->photo_thumbnail, $user->photo_square];

        Auth::logout();

        $user->delete();
        $images->deleteVariants(...$photoPaths);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
