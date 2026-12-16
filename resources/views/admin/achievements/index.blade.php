
@extends('layouts.admin')

@section('title', 'Achievements')

@push('styles')
<style>
    .achievements-page {
        max-width: 1200px;
        margin: auto;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .page-header h1 {
        color: #111827;
        font-size: 26px;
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
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
    }

    .table-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
        overflow-x: auto;
    }

    .achievements-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .achievements-table th,
    .achievements-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }

    .achievements-table th {
        color: #64748b;
        font-size: 13px;
        background: #f8fafc;
    }

    .achievements-table td {
        color: #334155;
        font-size: 14px;
    }

    .certificate-thumb {
        width: 65px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
    }

    .status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .visible {
        color: #15803d;
        background: #dcfce7;
    }

    .hidden {
        color: #b91c1c;
        background: #fee2e2;
    }

    .action-btn {
        padding: 7px 11px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        border: none;
        cursor: pointer;
    }

    .edit-btn {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .delete-btn {
        background: #fee2e2;
        color: #b91c1c;
    }

    .delete-form {
        display: inline;
    }

    .empty-state {
        text-align: center;
        color: #64748b;
        padding: 30px;
    }

    .success-message {
        padding: 12px 15px;
        background: #dcfce7;
        color: #166534;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }
</style>
@endpush

@section('content')
<div class="achievements-page">

    <div class="page-header">
        <div>
            <h1>Achievements</h1>
            <p>Manage your certificates and achievements.</p>
        </div>

        <a href="{{ route('admin.achievements.create') }}" class="add-btn">
            + Add Achievement
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <div class="table-card">
        <table class="achievements-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Certificate</th>
                    <th>Title</th>
                    <th>Organization</th>
                    <th>Issue Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($achievements as $achievement)
                    <tr>
                        <td>{{ $achievement->id }}</td>

                        <td>
                            @if($achievement->certificate_image)
                                <img
                                    src="{{ asset('storage/' . $achievement->certificate_image) }}"
                                    class="certificate-thumb"
                                    alt="{{ $achievement->title_en }}"
                                >
                            @else
                                —
                            @endif
                        </td>

                        <td>{{ $achievement->title_en }}</td>

                        <td>{{ $achievement->organization_en ?: '—' }}</td>

                        <td>
                            {{ $achievement->issue_date?->format('Y-m-d') ?? '—' }}
                        </td>

                        <td>
                            @if($achievement->is_visible)
                                <span class="status visible">Visible</span>
                            @else
                                <span class="status hidden">Hidden</span>
                            @endif
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.achievements.edit', $achievement) }}"
                                class="action-btn edit-btn"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.achievements.destroy', $achievement) }}"
                                method="POST"
                                class="delete-form"
                                onsubmit="return confirm('Are you sure you want to delete this achievement?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="action-btn delete-btn" type="submit">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            No achievements found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $achievements->links() }}
        </div>
    </div>

</div>
@endsection
