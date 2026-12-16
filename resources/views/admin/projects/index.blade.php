
@extends('layouts.admin')

@section('title', 'Projects')

@push('styles')
<style>
    .projects-page {
        padding: 10px 0;
    }

    .projects-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .projects-header h1 {
        font-size: 26px;
        margin: 0 0 6px;
        color: #111827;
    }

    .projects-header p {
        color: #64748b;
        margin: 0;
    }

    .add-project-btn {
        background: #2563eb;
        color: white;
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .add-project-btn:hover {
        background: #1d4ed8;
        color: white;
    }

    .projects-table-wrapper {
        background: white;
        border-radius: 12px;
        padding: 20px;
        overflow-x: auto;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }

    .projects-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .projects-table th,
    .projects-table td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .projects-table th {
        color: #64748b;
        font-size: 13px;
        background: #f8fafc;
    }

    .project-image {
        width: 75px;
        height: 55px;
        object-fit: cover;
        border-radius: 7px;
    }

    .project-title {
        font-weight: 600;
        color: #111827;
    }

    .technology-list {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        max-width: 200px;
    }

    .technology-badge {
        background: #eff6ff;
        color: #2563eb;
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 12px;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .status-inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .featured-badge {
        background: #fef3c7;
        color: #92400e;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 12px;
    }

    .action-buttons {
        display: flex;
        gap: 7px;
    }

    .edit-btn,
    .delete-btn {
        border: none;
        padding: 7px 11px;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
    }

    .edit-btn {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .delete-btn {
        background: #fee2e2;
        color: #b91c1c;
    }

    .empty-projects {
        text-align: center;
        padding: 45px 15px;
        color: #64748b;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    .success-message {
        background: #dcfce7;
        color: #166534;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div class="projects-page">

    <div class="projects-header">
        <div>
            <h1>Projects</h1>
            <p>Manage your portfolio projects.</p>
        </div>

        <a href="{{ route('admin.projects.create') }}" class="add-project-btn">
            + Add New Project
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="projects-table-wrapper">

        @if($projects->count() > 0)

            <table class="projects-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Project</th>
                        <th>Type</th>
                        <th>Technologies</th>
                        <th>Featured</th>
                        <th>Visibility</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($projects as $project)
                        <tr>
                            <td>
                                @if($project->featured_image)
                                    <img
                                        src="{{ asset('storage/' . $project->featured_image) }}"
                                        alt="{{ $project->title_en }}"
                                        class="project-image"
                                    >
                                @else
                                    <span>No Image</span>
                                @endif
                            </td>

                            <td>
                                <div class="project-title">
                                    {{ $project->title_en }}
                                </div>
                                <small>{{ $project->title_ar }}</small>
                            </td>

                            <td>
                                {{ $project->project_type }}
                            </td>

                            <td>
                                <div class="technology-list">
                                    @forelse($project->technologies as $technology)
                                        <span class="technology-badge">
                                            {{ $technology->name_en }}
                                        </span>
                                    @empty
                                        <small>No technologies</small>
                                    @endforelse
                                </div>
                            </td>

                            <td>
                                @if($project->is_featured)
                                    <span class="featured-badge">Featured</span>
                                @else
                                    <span>-</span>
                                @endif
                            </td>

                            <td>
                                @if($project->is_visible)
                                    <span class="status-badge status-active">
                                        Visible
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        Hidden
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.projects.edit', $project) }}"
                                        class="edit-btn"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.projects.destroy', $project) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this project?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination-wrapper">
                {{ $projects->links() }}
            </div>

        @else

            <div class="empty-projects">
                <h3>No Projects Yet</h3>
                <p>Start by adding your first portfolio project.</p>
            </div>

        @endif

    </div>

</div>
@endsection
