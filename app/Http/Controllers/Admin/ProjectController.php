<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('technologies')
            ->orderBy('sort_order')
            ->latest()
            ->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $technologies = \App\Models\Technology::orderBy('name_en')->get();

        return view('admin.projects.create', compact('technologies'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',

            'short_description_en' => 'required|string',
            'short_description_ar' => 'required|string',

            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',

            'featured_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',

            'github_url' => 'nullable|url|max:255',
            'live_demo_url' => 'nullable|url|max:255',

            'project_type' => 'required|string|max:100',

            'is_featured' => 'nullable|boolean',
            'is_visible' => 'nullable|boolean',

            'sort_order' => 'nullable|integer|min:0',

            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',

            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['slug'] = $this->generateUniqueSlug($data['title_en']);

        $data['featured_image'] = $request
            ->file('featured_image')
            ->store('projects', 'public');

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_visible'] = $request->boolean('is_visible');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $technologies = $data['technologies'] ?? [];

        unset($data['images'], $data['technologies']);

        $project = Project::create($data);

        $project->technologies()->sync($technologies);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $project->images()->create([
                    'image_path' => $image->store('projects/gallery', 'public'),
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        $project->load('technologies', 'images');

        $technologies = \App\Models\Technology::orderBy('name_en')->get();

        return view('admin.projects.edit', compact(
            'project',
            'technologies'
        ));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',

            'short_description_en' => 'required|string',
            'short_description_ar' => 'required|string',

            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',

            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'github_url' => 'nullable|url|max:255',
            'live_demo_url' => 'nullable|url|max:255',

            'project_type' => 'required|string|max:100',

            'is_featured' => 'nullable|boolean',
            'is_visible' => 'nullable|boolean',

            'sort_order' => 'nullable|integer|min:0',

            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',

            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer|exists:project_images,id',
        ]);

        $data['slug'] = $this->generateUniqueSlug(
            $data['title_en'],
            $project->id
        );

        if ($request->hasFile('featured_image')) {
            Storage::disk('public')->delete($project->featured_image);

            $data['featured_image'] = $request
                ->file('featured_image')
                ->store('projects', 'public');
        } else {
            unset($data['featured_image']);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_visible'] = $request->boolean('is_visible');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $technologies = $data['technologies'] ?? [];

        unset($data['images'], $data['technologies']);
        $imagesToDelete = $request->input('delete_images', []);

$images = $project->images()
    ->whereIn('id', $imagesToDelete)
    ->get();

foreach ($images as $image) {
    Storage::disk('public')->delete($image->image_path);
    $image->delete();
}

        $project->update($data);

        $project->technologies()->sync($technologies);

        if ($request->hasFile('images')) {
            $nextOrder = $project->images()->max('sort_order') ?? -1;

            foreach ($request->file('images') as $index => $image) {
                $project->images()->create([
                    'image_path' => $image->store('projects/gallery', 'public'),
                    'sort_order' => $nextOrder + $index + 1,
                ]);
            }
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        Storage::disk('public')->delete($project->featured_image);

        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Project::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
