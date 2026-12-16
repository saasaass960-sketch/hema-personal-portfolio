<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(10);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'person_name' => 'required|string|max:255',
            'person_position' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'content_en' => 'required|string',
            'content_ar' => 'nullable|string',
            'person_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'rating' => 'nullable|integer|min:1|max:5',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('person_image')) {
            $data['person_image'] = $request
                ->file('person_image')
                ->store('testimonials', 'public');
        }

        $data['is_visible'] = $request->boolean('is_visible');

        Testimonial::create($data);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial created successfully.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $request->validate([
            'person_name' => 'required|string|max:255',
            'person_position' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'content_en' => 'required|string',
            'content_ar' => 'nullable|string',
            'person_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'rating' => 'nullable|integer|min:1|max:5',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('person_image')) {
            if ($testimonial->person_image) {
                Storage::disk('public')->delete($testimonial->person_image);
            }

            $data['person_image'] = $request
                ->file('person_image')
                ->store('testimonials', 'public');
        }

        $data['is_visible'] = $request->boolean('is_visible');

        $testimonial->update($data);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->person_image) {
            Storage::disk('public')->delete($testimonial->person_image);
        }

        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial deleted successfully.');
    }
}
