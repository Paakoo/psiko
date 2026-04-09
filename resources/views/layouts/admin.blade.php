<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - Aplikasi Psikotes')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f5f5f5; }
        
        /* Navbar */
        .navbar { background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; padding: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.15); position: fixed; top: 0; left: 0; right: 0; z-index: 100; }
        .navbar-content { display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
        .navbar h1 { font-size: 1.25rem; font-weight: 700; letter-spacing: 0.5px; }
        .navbar .app-title { display: flex; align-items: center; gap: 10px; }
        .navbar .logo { width: 32px; height: 32px; background: white; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .navbar .user-info { display: flex; align-items: center; gap: 15px; font-size: 0.875rem; }
        
        /* Layout with sidebar */
        .layout-container { display: flex; margin-top: 64px; min-height: calc(100vh - 64px); }
        
        /* Sidebar */
        .sidebar { width: 260px; background: #1e293b; box-shadow: 2px 0 8px rgba(0,0,0,0.1); position: fixed; left: 0; top: 64px; bottom: 0; overflow-y: auto; }
        .sidebar::-webkit-scrollbar { width: 6px; }
        .sidebar::-webkit-scrollbar-track { background: #0f172a; }
        .sidebar::-webkit-scrollbar-thumb { background: #475569; border-radius: 3px; }
        .sidebar::-webkit-scrollbar-thumb:hover { background: #64748b; }
        
        .sidebar-menu { padding: 12px 0; }
        
        /* Menu Items */
        .sidebar-menu-item { 
            display: flex; 
            align-items: center; 
            padding: 12px 20px; 
            color: #cbd5e1; 
            text-decoration: none; 
            transition: all 0.2s; 
            font-size: 0.875rem;
            cursor: pointer;
            position: relative;
        }
        .sidebar-menu-item:hover { background: #334155; color: white; }
        .sidebar-menu-item.active { background: #0ea5e9; color: white; font-weight: 500; }
        .sidebar-menu-item i { margin-right: 12px; width: 20px; display: inline-block; text-align: center; font-size: 1rem; }
        
        /* Collapsible Menu */
        .sidebar-menu-parent { 
            display: flex; 
            align-items: center; 
            justify-content: space-between;
            padding: 12px 20px; 
            color: #e2e8f0; 
            text-decoration: none; 
            transition: all 0.2s; 
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            background: #0f172a;
            border-top: 1px solid #334155;
            border-bottom: 1px solid #334155;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .sidebar-menu-parent:hover { background: #1e293b; color: white; }
        .sidebar-menu-parent.expanded { background: #1e293b; color: #0ea5e9; }
        .sidebar-menu-parent .icon-left { display: flex; align-items: center; gap: 10px; }
        .sidebar-menu-parent .expand-icon { 
            transition: transform 0.2s; 
            font-size: 0.7rem;
            color: #94a3b8;
        }
        .sidebar-menu-parent.expanded .expand-icon { transform: rotate(90deg); color: #0ea5e9; }
        
        /* Submenu */
        .sidebar-submenu { 
            max-height: 0; 
            overflow: hidden; 
            transition: max-height 0.3s ease-out;
            background: #0f172a;
        }
        .sidebar-submenu.expanded { max-height: 500px; }
        .sidebar-submenu .sidebar-menu-item { 
            padding: 10px 20px 10px 52px; 
            font-size: 0.8125rem;
            color: #94a3b8;
        }
        .sidebar-submenu .sidebar-menu-item:hover { color: white; background: #1e293b; }
        .sidebar-submenu .sidebar-menu-item.active { background: #0ea5e9; color: white; }
        
        /* Main content */
        .main-content { flex: 1; margin-left: 260px; padding: 24px; }
        
        /* Common styles */
        .card { background: white; border-radius: 8px; padding: 24px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .btn { display: inline-block; padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 0.875rem; }
        .btn:hover { background: #1d4ed8; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-success { background: #16a34a; }
        .btn-success:hover { background: #15803d; }
        .btn-secondary { background: #6b7280; }
        .btn-secondary:hover { background: #4b5563; }
        .alert { padding: 12px 20px; margin-bottom: 20px; border-radius: 6px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 500; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline: none; border-color: #2563eb; }
        .error { color: #dc2626; font-size: 0.875rem; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        table th { background: #f9fafb; font-weight: 600; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 0.875rem; }
        .badge-admin { background: #dbeafe; color: #1e40af; }
        .badge-peserta { background: #fef3c7; color: #92400e; }
        .badge-draft { background: #f3f4f6; color: #374151; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-completed { background: #dbeafe; color: #1e40af; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .stat-card h3 { color: #6b7280; font-size: 0.875rem; margin-bottom: 8px; }
        .stat-card .number { font-size: 2rem; font-weight: bold; color: #2563eb; }
    </style>
</head>
<body>
    <!-- Top Navbar -->
    <nav class="navbar">
        <div class="navbar-content">
            <div class="app-title">
                <div class="logo"></div>
                <h1>SI Psikotes</h1>
            </div>
            <div class="user-info">
                <span>{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger" style="padding: 6px 14px; font-size: 0.8125rem;">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Layout Container -->
    <div class="layout-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-menu">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                
                <!-- KEGIATAN (Collapsible) -->
                <div class="sidebar-menu-parent {{ request()->routeIs('admin.activities*') || request()->routeIs('superadmin.*') ? 'expanded' : '' }}" onclick="toggleSubmenu(this)">
                    <div class="icon-left">
                        <span>KEGIATAN</span>
                    </div>
                    <span class="expand-icon">▶</span>
                </div>
                <div class="sidebar-submenu {{ request()->routeIs('admin.activities*') || request()->routeIs('superadmin.*') ? 'expanded' : '' }}">
                    <a href="{{ route('admin.activities') }}" class="sidebar-menu-item {{ request()->routeIs('admin.activities') && !request()->routeIs('admin.activities.create') ? 'active' : '' }}">
                        List Kegiatan
                    </a>
                    <a href="{{ route('admin.peserta.index') }}" class="sidebar-menu-item {{ request()->routeIs('admin.peserta.*') ? 'active' : '' }}">
                        List Peserta
                    </a>
                </div>
                
                <!-- CFIT (Collapsible) -->
                <div class="sidebar-menu-parent {{ request()->routeIs('admin.cfit.*') ? 'expanded' : '' }}" onclick="toggleSubmenu(this)">
                    <div class="icon-left">
                        <span>CFIT</span>
                    </div>
                    <span class="expand-icon">▶</span>
                </div>
                <div class="sidebar-submenu {{ request()->routeIs('admin.cfit.*') ? 'expanded' : '' }}">
                    <a href="{{ route('admin.cfit.questions.index') }}" class="sidebar-menu-item {{ request()->routeIs('admin.cfit.questions.*') ? 'active' : '' }}">
                        Kelola Soal
                    </a>
                    <a href="{{ route('admin.cfit.answers') }}" class="sidebar-menu-item {{ request()->routeIs('admin.cfit.answers') ? 'active' : '' }}">
                        Lihat Jawaban
                    </a>
                    <a href="{{ route('admin.test-types.edit', ['testType' => 'cfit']) }}" class="sidebar-menu-item {{ request()->routeIs('admin.test-types.edit') && request()->route('testType') == 'cfit' ? 'active' : '' }}">
                        Tutorial
                    </a>
                    <a href="{{ route('admin.cfit.settings') }}" class="sidebar-menu-item {{ request()->routeIs('admin.cfit.settings') ? 'active' : '' }}">
                        Pengaturan Tes
                    </a>
                </div>
                
                <!-- Kraepelin (Collapsible) -->
                <div class="sidebar-menu-parent {{ request()->routeIs('admin.kraepelin.*') ? 'expanded' : '' }}" onclick="toggleSubmenu(this)">
                    <div class="icon-left">
                        <span>KRAEPELIN</span>
                    </div>
                    <span class="expand-icon">▶</span>
                </div>
                <div class="sidebar-submenu {{ request()->routeIs('admin.kraepelin.*') ? 'expanded' : '' }}">
                    <a href="{{ route('admin.kraepelin.answers') }}" class="sidebar-menu-item {{ request()->routeIs('admin.kraepelin.answers.*') ? 'active' : '' }}">
                        Lihat Hasil
                    </a>
                    <a href="{{ route('admin.test-types.edit', ['testType' => 'kraepelin']) }}" class="sidebar-menu-item {{ request()->routeIs('admin.test-types.edit') && request()->route('testType') == 'kraepelin' ? 'active' : '' }}">
                        Tutorial
                    </a>
                    <a href="{{ route('admin.kraepelin.settings') }}" class="sidebar-menu-item {{ request()->routeIs('admin.kraepelin.settings') ? 'active' : '' }}">
                        Pengaturan Tes
                    </a>
                </div>
                
                <!-- Wartegg (Collapsible) -->
                <div class="sidebar-menu-parent {{ request()->routeIs('admin.wartegg.*') ? 'expanded' : '' }}" onclick="toggleSubmenu(this)">
                    <div class="icon-left">
                        <span>WARTEGG</span>
                    </div>
                    <span class="expand-icon">▶</span>
                </div>
                <div class="sidebar-submenu {{ request()->routeIs('admin.wartegg.*') ? 'expanded' : '' }}">
                    <a href="{{ route('admin.wartegg.answers') }}" class="sidebar-menu-item {{ request()->routeIs('admin.wartegg.answers.*') ? 'active' : '' }}">
                        Lihat Hasil
                    </a>
                    <a href="{{ route('admin.test-types.edit', ['testType' => 'wartegg']) }}" class="sidebar-menu-item {{ request()->routeIs('admin.test-types.edit') && request()->route('testType') == 'wartegg' ? 'active' : '' }}">
                        Tutorial
                    </a>
                    <a href="{{ route('admin.wartegg.settings') }}" class="sidebar-menu-item {{ request()->routeIs('admin.wartegg.settings') ? 'active' : '' }}">
                        Pengaturan Tes
                    </a>
                </div>
                
                <!-- Pohon (Collapsible) -->
                <div class="sidebar-menu-parent {{ request()->routeIs('admin.pohon.*') ? 'expanded' : '' }}" onclick="toggleSubmenu(this)">
                    <div class="icon-left">
                        <span>POHON</span>
                    </div>
                    <span class="expand-icon">▶</span>
                </div>
                <div class="sidebar-submenu {{ request()->routeIs('admin.pohon.*') ? 'expanded' : '' }}">
                    <a href="{{ route('admin.pohon.answers') }}" class="sidebar-menu-item {{ request()->routeIs('admin.pohon.answers*') ? 'active' : '' }}">
                        Lihat Hasil
                    </a>
                    <a href="{{ route('admin.test-types.edit', ['testType' => 'pohon']) }}" class="sidebar-menu-item {{ request()->routeIs('admin.test-types.edit') && request()->route('testType') == 'pohon' ? 'active' : '' }}">
                        Tutorial
                    </a>
                    <a href="{{ route('admin.pohon.settings') }}" class="sidebar-menu-item {{ request()->routeIs('admin.pohon.settings') ? 'active' : '' }}">
                        Pengaturan Tes
                    </a>
                </div>
                
                <!-- Orang/DAP (Collapsible) -->
                <div class="sidebar-menu-parent {{ request()->routeIs('admin.orang.*') ? 'expanded' : '' }}" onclick="toggleSubmenu(this)">
                    <div class="icon-left">
                        <span>ORANG (DAP)</span>
                    </div>
                    <span class="expand-icon">▶</span>
                </div>
                <div class="sidebar-submenu {{ request()->routeIs('admin.orang.*') ? 'expanded' : '' }}">
                    <a href="{{ route('admin.orang.answers') }}" class="sidebar-menu-item {{ request()->routeIs('admin.orang.answers*') ? 'active' : '' }}">
                        Lihat Hasil
                    </a>
                    <a href="{{ route('admin.test-types.edit', ['testType' => 'orang']) }}" class="sidebar-menu-item {{ request()->routeIs('admin.test-types.edit') && request()->route('testType') == 'orang' ? 'active' : '' }}">
                        Tutorial
                    </a>
                    <a href="{{ route('admin.orang.settings') }}" class="sidebar-menu-item {{ request()->routeIs('admin.orang.settings') ? 'active' : '' }}">
                        Pengaturan Tes
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            
            @if(session('info'))
                <div class="alert alert-info">{{ session('info') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
    
    <script>
        function toggleSubmenu(element) {
            element.classList.toggle('expanded');
            const submenu = element.nextElementSibling;
            submenu.classList.toggle('expanded');
        }
    </script>
</body>
</html>
