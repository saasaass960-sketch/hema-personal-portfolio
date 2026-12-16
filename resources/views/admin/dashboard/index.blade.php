
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')


@section('content')

@push('styles')
<style>
    .dashboard-header {
        margin-bottom: 25px;
    }

    .dashboard-header h1 {
        color: #111827;
        font-size: 27px;
        margin: 0 0 7px;
    }

    .dashboard-header p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 18px;
        margin-bottom: 30px;
    }

    .dashboard-stat {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 21px;
    }

    .dashboard-stat-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .dashboard-stat-number {
        color: #111827;
        font-size: 29px;
        font-weight: 700;
    }

    .dashboard-stat-note {
        color: #64748b;
        font-size: 12px;
        margin-top: 8px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .dashboard-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
    }

    .dashboard-panel-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .dashboard-panel-header h2 {
        color: #111827;
        font-size: 17px;
        margin: 0;
    }

    .dashboard-panel-body {
        padding: 20px;
    }

    .dashboard-item {
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .dashboard-item:last-child {
        border-bottom: none;
    }

    .dashboard-item strong {
        display: block;
        color: #111827;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .dashboard-item span {
        color: #64748b;
        font-size: 12px;
    }

    .dashboard-link {
        display: inline-block;
        margin-top: 12px;
        color: #2563eb;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .dashboard-empty {
        color: #94a3b8;
        font-size: 13px;
        padding: 15px 0;
    }

    @media(max-width: 800px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

<div class="dashboard-header">
    <h1>Dashboard Overview</h1>
    <p>Welcome to your portfolio management dashboard.</p>
</div>

<div class="dashboard-stats">

    <div class="dashboard-stat">
        <div class="dashboard-stat-label">Projects</div>
        <div class="dashboard-stat-number">{{ $stats['projects'] }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-label">Education</div>
        <div class="dashboard-stat-number">{{ $stats['educations'] }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-label">Experience</div>
        <div class="dashboard-stat-number">{{ $stats['experiences'] }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-label">Skills</div>
        <div class="dashboard-stat-number">{{ $stats['skills'] }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-label">Services</div>
        <div class="dashboard-stat-number">{{ $stats['services'] }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-label">Achievements</div>
        <div class="dashboard-stat-number">{{ $stats['achievements'] }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-label">Testimonials</div>
        <div class="dashboard-stat-number">{{ $stats['testimonials'] }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-label">Total Messages</div>
        <div class="dashboard-stat-number">{{ $stats['messages'] }}</div>
        <div class="dashboard-stat-note">
            {{ $stats['unread_messages'] }} unread messages
        </div>
    </div>

</div>

<div class="dashboard-grid">

    <div class="dashboard-panel">
        <div class="dashboard-panel-header">
            <h2>Recent Messages</h2>
        </div>

        <div class="dashboard-panel-body">
            @forelse($latestMessages as $message)
                <div class="dashboard-item">
                    <strong>{{ $message->name }}</strong>
                    <span>
                        {{ $message->subject }}
                        · {{ $message->created_at->format('M d, Y') }}
                    </span>
                </div>
            @empty
                <div class="dashboard-empty">
                    No messages received yet.
                </div>
            @endforelse

            <a href="{{ route('admin.messages.index') }}"
               class="dashboard-link">
                View All Messages →
            </a>
        </div>
    </div>

    <div class="dashboard-panel">
        <div class="dashboard-panel-header">
            <h2>Recent Projects</h2>
        </div>

        <div class="dashboard-panel-body">
            @forelse($latestProjects as $project)
                <div class="dashboard-item">
                    <strong>{{ $project->title_en }}</strong>
                    <span>
                        {{ $project->project_type }}
                    </span>
                </div>
            @empty
                <div class="dashboard-empty">
                    No projects added yet.
                </div>
            @endforelse

            <a href="{{ route('admin.projects.index') }}"
               class="dashboard-link">
                View All Projects →
            </a>
        </div>
    </div>

</div>

@endsection

