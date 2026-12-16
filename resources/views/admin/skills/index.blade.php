
@extends('layouts.admin')

@section('title', 'Skills')
@section('page-title', 'Skills Management')

@push('styles')
<style>
    .skills-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .skills-header h1 {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .skills-header p {
        color: #64748b;
        font-size: 14px;
    }

    .add-button {
        background: #2563eb;
        color: white;
        text-decoration: none;
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .add-button:hover {
        background: #1d4ed8;
    }

    .success-message {
        background: #dcfce7;
        color: #166534;
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .skills-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .skills-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .skills-table th {
        background: #f8fafc;
        color: #475569;
        text-align: left;
        padding: 16px;
        font-size: 12px;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
    }

    .skills-table td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #334155;
    }

    .skills-table tr:last-child td {
        border-bottom: none;
    }

    .skill-name {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .secondary-text {
        color: #94a3b8;
        font-size: 12px;
    }

    .category-badge {
        display: inline-block;
        background: #eff6ff;
        color: #1d4ed8;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .progress-container {
        width: 120px;
        height: 7px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 7px;
    }

    .progress-bar {
        height: 100%;
        background: #2563eb;
        border-radius: 10px;
    }

    .visibility {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .visible {
        background: #dcfce7;
        color: #15803d;
    }

    .hidden {
        background: #fee2e2;
        color: #dc2626;
    }

    .action-buttons {
        display: flex;
        gap: 7px;
    }

    .action-button {
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .edit-button {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .delete-button {
        background: #fee2e2;
        color: #dc2626;
    }

    .empty-state {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 55px 20px;
        text-align: center;
    }

    .empty-state h3 {
        font-size: 19px;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .pagination-wrapper {
        padding: 18px;
        border-top: 1px solid #e2e8f0;
    }
</style>
@endpush

@section('content')

<div class="skills-header">
    <div>
        <h1>My Skills</h1>
        <p>Manage your technical and professional skills.</p>
    </div>

    <a href="{{ route('admin.skills.create') }}" class="add-button">
        + Add Skill
    </a>
</div>

@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

@if($skills->count() > 0)

    <div class="skills-card">
        <div class="table-wrapper">
            <table class="skills-table">

                <thead>
                    <tr>
                        <th>Skill</th>
                        <th>Category</th>
                        <th>Proficiency</th>
                        <th>Order</th>
                        <th>Visibility</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($skills as $skill)
                        <tr>
                            <td>
                                <div class="skill-name">
                                    @if($skill->icon)
                                        {{ $skill->icon }}
                                    @endif
                                    {{ $skill->name_en }}
                                </div>

                                <div class="secondary-text">
                                    {{ $skill->name_ar }}
                                </div>
                            </td>

                            <td>
                                <span class="category-badge">
                                    {{ $skill->category }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $skill->proficiency_level }}%</strong>

                                <div class="progress-container">
                                    <div
                                        class="progress-bar"
                                        style="width: {{ $skill->proficiency_level }}%"
                                    ></div>
                                </div>
                            </td>

                            <td>{{ $skill->sort_order }}</td>

                            <td>
                                @if($skill->is_visible)
                                    <span class="visibility visible">Visible</span>
                                @else
                                    <span class="visibility hidden">Hidden</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.skills.edit', $skill) }}"
                                        class="action-button edit-button"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.skills.destroy', $skill) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this skill?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-button delete-button"
                                        >
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $skills->links() }}
        </div>
    </div>

@else

    <div class="empty-state">
        <h3>No Skills Yet</h3>
        <p>Start by adding your first skill.</p>

        <a href="{{ route('admin.skills.create') }}" class="add-button">
            Add Your First Skill
        </a>
    </div>

@endif

@endsection
