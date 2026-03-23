<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Portfolio</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    @auth
    <!-- Mobile Header -->
    <div class="mobile-header">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <i class="fas fa-user-circle" style="color: var(--primary); font-size: 1.25rem;"></i>
            <span style="font-weight: 700;">Admin</span>
        </div>
        <i class="fas fa-bars menu-toggle" id="sidebarToggle"></i>
    </div>

    <div class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
            <i class="fas fa-user-circle"></i>
            <span>{{ Auth::user()->name }}</span>
        </a>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="{{ route('admin.projects') }}" class="{{ request()->routeIs('admin.projects*') ? 'active' : '' }}">
                <i class="fas fa-layer-group"></i> Projects
            </a>
            <a href="{{ route('admin.skills') }}" class="{{ request()->routeIs('admin.skills*') ? 'active' : '' }}">
                <i class="fas fa-bolt"></i> Skills
            </a>
            <a href="{{ route('admin.experiences') }}" class="{{ request()->routeIs('admin.experiences*') ? 'active' : '' }}">
                <i class="fas fa-history"></i> Experience
            </a>
            <a href="{{ route('admin.education') }}" class="{{ request()->routeIs('admin.education*') ? 'active' : '' }}">
                <i class="fas fa-university"></i> Education
            </a>
            <a href="{{ route('admin.messages') }}" class="{{ request()->routeIs('admin.messages*') ? 'active' : '' }}">
                <i class="fas fa-comment-alt"></i> Messages
            </a>
            <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Settings
            </a>
        </nav>
        <form action="{{ route('admin.logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-power-off"></i> <span>Logout</span>
            </button>
        </form>
    </div>

    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebarToggle');
            if (window.innerWidth <= 1024 && 
                !sidebar.contains(event.target) && 
                !toggle.contains(event.target) && 
                sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });
    </script>
    @endauth

    <div class="main-content" style="{{ !Auth::check() ? 'margin-left: 0; width: 100vw; display: flex; align-items: center; justify-content: center; height: 100vh;' : '' }}">
        @yield('content')
    </div>

    @if(session('success'))
    <div style="position: fixed; bottom: 20px; right: 20px; background: #10b981; color: #fff; padding: 1rem 2rem; border-radius: 0.5rem; shadow: var(--shadow); z-index: 1000;" id="success-toast">
        <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> {{ session('success') }}
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('success-toast');
            if(toast) toast.style.display = 'none';
        }, 3000);
    </script>
    @endif

    @if($errors->any())
    <div style="position: fixed; bottom: 20px; right: 20px; background: #ef4444; color: #fff; padding: 1rem 2rem; border-radius: 0.5rem; shadow: var(--shadow); z-index: 1000;" id="error-toast">
        <div style="font-weight: 700; margin-bottom: 0.25rem;"><i class="fas fa-exclamation-circle"></i> Error</div>
        <ul style="margin: 0; padding-left: 1.25rem; font-size: 0.85rem;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('error-toast');
            if(toast) toast.style.display = 'none';
        }, 5000);
    </script>
    @endif
</body>
</html>
