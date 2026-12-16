<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::latest('start_date')->paginate(10);

        return view('admin.educations.index', compact('educations'));
    }

    public function create()
    {
        return view('admin.educations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_en' => ['required', 'string', 'max:255'],
            'institution_ar' => ['required', 'string', 'max:255'],

            'degree_en' => ['required', 'string', 'max:255'],
            'degree_ar' => ['required', 'string', 'max:255'],

            'field_en' => ['required', 'string', 'max:255'],
            'field_ar' => ['required', 'string', 'max:255'],

            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],

            'grade' => ['nullable', 'string', 'max:100'],

            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],

            'is_current' => ['nullable', 'boolean'],
        ]);

        $validated['is_current'] = $request->boolean('is_current');

        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        Education::create($validated);

        return redirect()
            ->route('admin.educations.index')
            ->with('success', 'Education added successfully.');
    }

    public function show(Education $education)
    {
        return view('admin.educations.show', compact('education'));
    }

    public function edit(Education $education)
    {
        return view('admin.educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'institution_en' => ['required', 'string', 'max:255'],
            'institution_ar' => ['required', 'string', 'max:255'],

            'degree_en' => ['required', 'string', 'max:255'],
            'degree_ar' => ['required', 'string', 'max:255'],

            'field_en' => ['required', 'string', 'max:255'],
            'field_ar' => ['required', 'string', 'max:255'],

            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],

            'grade' => ['nullable', 'string', 'max:100'],

            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],

            'is_current' => ['nullable', 'boolean'],
        ]);

        $validated['is_current'] = $request->boolean('is_current');

        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        $education->update($validated);

        return redirect()
            ->route('admin.educations.index')
            ->with('success', 'Education updated successfully.');
    }

    public function destroy(Education $education)
    {
        $education->delete();

        return redirect()
            ->route('admin.educations.index')
            ->with('success', 'Education deleted successfully.');
    }
}
