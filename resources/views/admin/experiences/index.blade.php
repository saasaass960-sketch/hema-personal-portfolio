
@extends('layouts.admin')

@section('title', 'Experiences')
@section('page-title', 'Experience Management')

@push('styles')
<style>
    .experience-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .experience-header h1 {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .experience-header p {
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
        transition: 0.2s;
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
        font-size: 14px;
    }

    .experience-card {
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

    .experience-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .experience-table th {
        background: #f8fafc;
        color: #475569;
        text-align: left;
        padding: 16px;
        font-size: 12px;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
    }

    .experience-table td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #334155;
    }

    .experience-table tr:last-child td {
        border-bottom: none;
    }

    .company-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .company-logo {
        width: 43px;
        height: 43px;
        object-fit: contain;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 3px;
    }

    .company-name {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .secondary-text {
        color: #94a3b8;
        font-size: 12px;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-current {
        background: #dcfce7;
        color: #15803d;
    }

    .status-previous {
        background: #f1f5f9;
        color: #64748b;
    }

    .action-buttons {
        display: flex;
        align-items: center;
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
        color: #1e293b;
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

    @media (max-width: 600px) {
        .experience-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="experience-header">
    <div>
        <h1>Work Experiences</h1>
        <p>Manage your professional experience and career history.</p>
    </div>

    <a href="{{ route('admin.experiences.create') }}" class="add-button">
        + Add Experience
    </a>
</div>

@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

@if($experiences->count() > 0)

    <div class="experience-card">

        <div class="table-wrapper">
            <table class="experience-table">

                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Position</th>
                        <th>Employment Type</th>
                        <th>Period</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($experiences as $experience)
                        <tr>

                            <td>
                                <div class="company-info">

                                    @if($experience->company_logo)
                                        <img
                                            src="{{ asset('storage/' . $experience->company_logo) }}"
                                            class="company-logo"
                                            alt="Company Logo"
                                        >
                                    @endif

                                    <div>
                                        <div class="company-name">
                                            {{ $experience->company_en }}
                                        </div>

                                        <div class="secondary-text">
                                            {{ $experience->company_ar }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <div class="company-name">
                                    {{ $experience->position_en }}
                                </div>

                                <div class="secondary-text">
                                    {{ $experience->position_ar }}
                                </div>
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $experience->employment_type ?? 'Not specified')) }}
                            </td>

                            <td>
                                {{ $experience->start_date?->format('M Y') }}
                                -
                                {{ $experience->is_current ? 'Present' : ($experience->end_date?->format('M Y') ?? 'N/A') }}
                            </td>

                            <td>
                                @if($experience->is_current)
                                    <span class="status status-current">Current</span>
                                @else
                                    <span class="status status-previous">Previous</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.experiences.edit', $experience) }}"
                                        class="action-button edit-button"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.experiences.destroy', $experience) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this experience?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-button delete-button">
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
            {{ $experiences->links() }}
        </div>

    </div>

@else

    <div class="empty-state">
        <h3>No Experiences Yet</h3>
        <p>Start by adding your first professional experience.</p>

        <a href="{{ route('admin.experiences.create') }}" class="add-button">
            Add Your First Experience
        </a>
    </div>

@endif

@endsection
