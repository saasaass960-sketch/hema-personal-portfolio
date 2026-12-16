
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Portfolio Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */

        .sidebar {
            width: 250px;
            background: #111827;
            color: white;
            padding: 25px 18px;
            flex-shrink: 0;
        }

        .sidebar-brand {
            font-size: 21px;
            font-weight: bold;
            color: #38bdf8;
            padding: 0 12px 30px;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 7px;
        }

        .sidebar-menu a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #2563eb;
            color: white;
        }

        .menu-heading {
            color: #64748b;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 22px 12px 10px;
        }

        /* Main Content */

        .main-area {
            flex: 1;
            min-width: 0;
        }

        /* Topbar */

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .topbar h2 {
            font-size: 18px;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-user span {
            font-size: 14px;
            font-weight: 600;
        }

        .logout-button {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 9px 14px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-button:hover {
            background: #fecaca;
        }

        /* Page Content */

        .page-content {
            padding: 30px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
        }

        /* Responsive */

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
                padding: 20px 12px;
            }

            .topbar {
                padding: 0 15px;
            }

            .page-content {
                padding: 20px 15px;
            }
        }

        @media (max-width: 600px) {
            .admin-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
            }

            .sidebar-brand {
                padding: 5px 10px 15px;
            }

            .sidebar-menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .sidebar-menu li {
                margin: 0;
            }

            .menu-heading {
                display: none;
            }

            .sidebar-menu a {
                padding: 9px;
                font-size: 12px;
            }

            .topbar {
                height: auto;
                min-height: 65px;
                gap: 10px;
                flex-wrap: wrap;
            }

            .admin-user {
                gap: 8px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            Portfolio Admin
        </div>

        <ul class="sidebar-menu">

            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>

            <li class="menu-heading">Portfolio</li>

            <li>
                <a href="{{ route('admin.profile.edit') }}"
                   class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    Profile
                </a>
            </li>

            <li>
                <a href="{{ route('admin.educations.index') }}"
                   class="{{ request()->routeIs('admin.educations.*') ? 'active' : '' }}">
                    Education
                </a>
            </li>

            <li>
                <a href="{{ route('admin.experiences.index') }}"
                   class="{{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}">
                    Experience
                </a>
            </li>

            <li>
                <a href="{{ route('admin.skills.index') }}"
                   class="{{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
                    Skills
                </a>
            </li>

            <li>
                <a href="{{ route('admin.projects.index') }}"
                   class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    Projects
                </a>
            </li>


            <a href="{{ route('admin.technologies.index') }}"
   class="{{ request()->routeIs('admin.technologies.*') ? 'active' : '' }}">
    <span>Technologies</span>
</a>
            <li>
                <a href="{{ route('admin.services.index') }}"
                   class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    Services
                </a>
            </li>

            <li>
                <a href="{{ route('admin.achievements.index') }}"
                   class="{{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}">
                    Achievements
                </a>
            </li>

            <li>
                <a href="{{ route('admin.testimonials.index') }}"
                   class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                    Testimonials
                </a>
            </li>

            <li class="menu-heading">System</li>

            <li>
                <a href="{{ route('admin.messages.index') }}"
                   class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    Messages
                </a>
            </li>

            <li>
                <a href="{{ route('admin.settings.edit') }}"
                   class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    Settings
                </a>
            </li>

        </ul>

    </aside>

    <!-- Main Area -->
    <div class="main-area">

        <!-- Topbar -->
        <header class="topbar">

            <h2>@yield('page-title', 'Dashboard')</h2>

            <div class="admin-user">

                <span>{{ auth()->user()->name }}</span>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-button">
                        Logout
                    </button>
                </form>

            </div>

        </header>

        <!-- Page Content -->
        <main class="page-content">

            @yield('content')

        </main>

    </div>

</div>

@stack('scripts')

</body>
</html>
