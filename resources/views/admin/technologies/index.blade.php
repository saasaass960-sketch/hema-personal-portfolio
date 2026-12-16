
@extends('layouts.admin')

@section('title', 'Technologies')

@push('styles')
<style>
    .technologies-page {
        padding: 10px 0;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 26px;
        color: #111827;
        margin: 0 0 6px;
    }

    .page-header p {
        color: #64748b;
        margin: 0;
    }

    .add-btn {
        background: #2563eb;
        color: white;
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .table-wrapper {
        background: white;
        padding: 20px;
        border-radius: 12px;
        overflow-x: auto;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }

    .technologies-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .technologies-table th,
    .technologies-table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }

    .technologies-table th {
        color: #64748b;
        background: #f8fafc;
        font-size: 13px;
    }

    .technology-name {
        font-weight: 600;
        color: #111827;
    }

    .icon-text {
        background: #eff6ff;
        color: #2563eb;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 12px;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .edit-btn,
    .delete-btn {
        padding: 7px 11px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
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

    .success-message {
        background: #dcfce7;
        color: #166534;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #64748b;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }
</style>
@endpush

@section('content')
<div class="technologies-page">

    <div class="page-header">
        <div>
            <h1>Technologies</h1>
            <p>Manage the technologies used in your projects.</p>
        </div>

        <a href="{{ route('admin.technologies.create') }}" class="add-btn">
            + Add Technology
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">

        @if($technologies->count() > 0)

            <table class="technologies-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name (English)</th>
                        <th>Name (Arabic)</th>
                        <th>Icon</th>
                        <th>Projects Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($technologies as $technology)
                        <tr>
                            <td>{{ $technologies->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="technology-name">
                                    {{ $technology->name_en }}
                                </span>
                            </td>

                            <td>{{ $technology->name_ar ?? '-' }}</td>

                            <td>
                                @if($technology->icon)
                                    <span class="icon-text">
                                        {{ $technology->icon }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $technology->projects_count }}</td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.technologies.edit', $technology) }}"
                                        class="edit-btn"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.technologies.destroy', $technology) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this technology?')"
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
                {{ $technologies->links() }}
            </div>

        @else

            <div class="empty-state">
                <h3>No Technologies Yet</h3>
                <p>Add your first technology to get started.</p>
            </div>

        @endif

    </div>
</div>
@endsection
