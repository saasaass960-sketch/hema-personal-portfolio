<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::withCount('projects')
            ->orderBy('name_en')
            ->paginate(10);

        return view('admin.technologies.index', compact('technologies'));
    }

    public function create()
    {
        return view('admin.technologies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_en' => 'required|string|max:255|unique:technologies,name_en',
            'name_ar' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
        ]);

        Technology::create($data);

        return redirect()
            ->route('admin.technologies.index')
            ->with('success', 'Technology created successfully.');
    }

    public function edit(Technology $technology)
    {
        return view('admin.technologies.edit', compact('technology'));
    }

    public function update(Request $request, Technology $technology)
    {
        $data = $request->validate([
            'name_en' => [
                'required',
                'string',
                'max:255',
                Rule::unique('technologies', 'name_en')->ignore($technology->id),
            ],
            'name_ar' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
        ]);

        $technology->update($data);

        return redirect()
            ->route('admin.technologies.index')
            ->with('success', 'Technology updated successfully.');
    }

    public function destroy(Technology $technology)
    {
        $technology->projects()->detach();

        $technology->delete();

        return redirect()
            ->route('admin.technologies.index')
            ->with('success', 'Technology deleted successfully.');
    }
}
