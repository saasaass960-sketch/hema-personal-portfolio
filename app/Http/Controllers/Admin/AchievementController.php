<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::orderBy('sort_order')
            ->latest()
            ->paginate(10);

        return view('admin.achievements.index', compact('achievements'));
    }

    public function create()
    {
        return view('admin.achievements.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'organization_en' => 'nullable|string|max:255',
            'organization_ar' => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'certificate_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'certificate_url' => 'nullable|url|max:255',
            'issue_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('certificate_image')) {
            $data['certificate_image'] = $request
                ->file('certificate_image')
                ->store('achievements', 'public');
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_visible'] = $request->boolean('is_visible');

        Achievement::create($data);

        return redirect()
            ->route('admin.achievements.index')
            ->with('success', 'Achievement created successfully.');
    }

    public function edit(Achievement $achievement)
    {
        return view('admin.achievements.edit', compact('achievement'));
    }

    public function update(Request $request, Achievement $achievement)
    {
        $data = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'organization_en' => 'nullable|string|max:255',
            'organization_ar' => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'certificate_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'certificate_url' => 'nullable|url|max:255',
            'issue_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('certificate_image')) {
            if ($achievement->certificate_image) {
                Storage::disk('public')->delete(
                    $achievement->certificate_image
                );
            }

            $data['certificate_image'] = $request
                ->file('certificate_image')
                ->store('achievements', 'public');
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_visible'] = $request->boolean('is_visible');

        $achievement->update($data);

        return redirect()
            ->route('admin.achievements.index')
            ->with('success', 'Achievement updated successfully.');
    }

    public function destroy(Achievement $achievement)
    {
        if ($achievement->certificate_image) {
            Storage::disk('public')->delete(
                $achievement->certificate_image
            );
        }

        $achievement->delete();

        return redirect()
            ->route('admin.achievements.index')
            ->with('success', 'Achievement deleted successfully.');
    }
}
