<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = Profile::first();

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = Profile::first();

        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],

            'job_title_en' => ['required', 'string', 'max:255'],
            'job_title_ar' => ['required', 'string', 'max:255'],

            'tagline_en' => ['nullable', 'string'],
            'tagline_ar' => ['nullable', 'string'],

            'about_en' => ['nullable', 'string'],
            'about_ar' => ['nullable', 'string'],

            'location_en' => ['nullable', 'string', 'max:255'],
            'location_ar' => ['nullable', 'string', 'max:255'],

            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],

            'cv_en' => ['nullable', 'mimes:pdf', 'max:5120'],
            'cv_ar' => ['nullable', 'mimes:pdf', 'max:5120'],
        ]);

        foreach (['profile_image', 'cv_en', 'cv_ar'] as $fileField) {

            if ($request->hasFile($fileField)) {

                if ($profile && $profile->$fileField) {
                    Storage::disk('public')->delete($profile->$fileField);
                }

                $validated[$fileField] = $request
                    ->file($fileField)
                    ->store('portfolio/' . $fileField, 'public');
            }
        }

        if ($profile) {
            $profile->update($validated);
        } else {
            $profile = Profile::create($validated);
        }

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profile updated successfully.');
    }
}
