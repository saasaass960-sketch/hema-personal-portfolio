
@extends('layouts.admin')

@section('content')

<style>
    .education-page {
        max-width: 1200px;
        margin: auto;
        color: #1e293b;
    }

    .education-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .education-header h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .education-header p {
        color: #64748b;
        margin: 0;
    }

    .education-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
    }

    .education-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        font-weight: 700;
    }

    .education-table-wrapper {
        overflow-x: auto;
    }

    .education-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .education-table th,
    .education-table td {
        padding: 16px 20px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .education-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
    }

    .education-table td {
        font-size: 14px;
    }

    .education-table tr:last-child td {
        border-bottom: none;
    }

    .education-name {
        font-weight: 700;
        color: #0f172a;
    }

    .education-subtitle {
        color: #64748b;
        font-size: 12px;
        margin-top: 5px;
    }

    .education-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #dcfce7;
        color: #166534;
    }

    .education-completed {
        background: #e2e8f0;
        color: #475569;
    }

    .education-actions {
        display: flex;
        gap: 8px;
    }

    .education-btn {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .education-edit {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .education-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .education-add {
        background: #2563eb;
        color: white;
        padding: 11px 18px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    .education-add:hover {
        background: #1d4ed8;
        color: white;
    }

    .education-alert {
        padding: 14px 18px;
        border-radius: 9px;
        margin-bottom: 20px;
        background: #dcfce7;
        color: #166534;
    }

    .education-empty {
        text-align: center !important;
        padding: 45px 20px !important;
        color: #64748b;
    }

    .education-pagination {
        padding: 20px;
    }

    @media (max-width: 768px) {
        .education-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .education-add {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="education-page">

    <div class="education-header">
        <div>
            <h2>Education Management</h2>
            <p>Manage your educational background and qualifications.</p>
        </div>

        <a href="{{ route('admin.educations.create') }}"
           class="education-add">
            + Add Education
        </a>
    </div>

    @if (session('success'))
        <div class="education-alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="education-card">

        <div class="education-card-header">
            All Education Records
        </div>

        <div class="education-table-wrapper">

            <table class="education-table">

                <thead>
                    <tr>
                        <th>Institution</th>
                        <th>Degree</th>
                        <th>Field</th>
                        <th>Period</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($educations as $education)

                        <tr>

                            <td>
                                <div class="education-name">
                                    {{ $education->institution_en }}
                                </div>

                                <div class="education-subtitle">
                                    {{ $education->institution_ar }}
                                </div>
                            </td>

                            <td>
                                {{ $education->degree_en }}
                            </td>

                            <td>
                                {{ $education->field_en }}
                            </td>

                            <td>
                                {{ $education->start_date?->format('Y') ?? '—' }}
                                -
                                {{ $education->is_current
                                    ? 'Present'
                                    : ($education->end_date?->format('Y') ?? '—') }}
                            </td>

                            <td>
                                @if ($education->is_current)
                                    <span class="education-status">
                                        Currently Studying
                                    </span>
                                @else
                                    <span class="education-status education-completed">
                                        Completed
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="education-actions">

                                    <a href="{{ route('admin.educations.edit', $education) }}"
                                       class="education-btn education-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.educations.destroy', $education) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this education record?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="education-btn education-delete">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="education-empty">
                                No education records found.
                                <br>
                                Click "Add Education" to create your first record.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="education-pagination">
            {{ $educations->links() }}
        </div>

    </div>

</div>

@endsection
