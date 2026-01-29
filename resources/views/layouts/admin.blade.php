<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MG Events</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-bolt" style="color: var(--accent); margin-right: 8px;"></i> MG Admin</h3>
            </div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.services.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                        <i class="fas fa-concierge-bell"></i> Services
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.projects.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                        <i class="fas fa-images"></i> Gallery
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.videos.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
                        <i class="fas fa-video"></i> Videos
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.testimonials.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                        <i class="fas fa-comment-alt"></i> Testimonials
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.cities.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.cities.*') ? 'active' : '' }}">
                        <i class="fas fa-city"></i> Cities
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.team_members.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.team_members.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Team
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.blog_categories.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.blog_categories.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i> Blog Categories
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.blog_posts.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.blog_posts.*') ? 'active' : '' }}">
                        <i class="fas fa-pen-nib"></i> Blog Posts
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.packages.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i> Packages
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="fas fa-cogs"></i> Settings
                    </a>
                </li>
            </ul>
        </div>
        <div class="main-content">
            <div class="admin-header">
                <h2>@yield('title', 'Dashboard')</h2>
                <div class="user-menu">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
            <div class="content-body">
                @yield('content')
            </div>
        </div>
    </div>
</body>

</html>