<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstitutionProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InstitutionProfileController extends Controller
{
    public function edit()
    {
        $profile = InstitutionProfile::firstOrFail();
        return view('admin.institution-profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = InstitutionProfile::firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('institution_profiles', 'email')->ignore($profile->id)],
            'website' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('logo')) {
            $newPath = $request->file('logo')->store('institution_logos', config('filesystems.default'));
            $this->deleteImage($profile->logo);
            $validated['logo'] = $newPath;
        } else {
            unset($validated['logo']);
        }

        $profile->update($validated);

        return redirect()->route('admin.institution-profile.edit')
            ->with('success', 'Profil institusi berhasil diperbarui.');
    }

    /**
     * Remove the logo from both the local public disk and the configured
     * default disk (Supabase in production).
     */
    private function deleteImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        foreach (array_unique(['public', config('filesystems.default', 'public')]) as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }
        }
    }
}
