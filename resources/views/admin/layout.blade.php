<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - ระบบจัดการผู้ดูแลระบบ</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --admin-primary: #667eea;
            --admin-secondary: #764ba2;
            --admin-sidebar: #2d3748;
            --admin-header: #f7fafc;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
        }
        
        .admin-sidebar {
            background: var(--admin-sidebar);
            min-height: 100vh;
            transition: all 0.3s ease;
        }
        
        .admin-sidebar a {
            display: block;
            padding: 12px 20px;
            color: #e2e8f0;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .admin-sidebar a:hover {
            background: #4a5568;
            border-left-color: var(--admin-primary);
        }
        
        .admin-sidebar a.active {
            background: #4a5568;
            border-left-color: var(--admin-primary);
        }
        
        .admin-sidebar form button {
            background: none;
            border: none;
            width: 100%;
            text-align: left;
        }
        
        .admin-header {
            background: var(--admin-header);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .admin-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.2s ease;
        }
        
        .admin-card:hover {
            transform: translateY(-2px);
        }
        
        .admin-btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .admin-btn-primary {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            color: white;
        }
        
        .admin-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(var(--admin-primary), 0.4);
        }
        
        .admin-btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }
        
        .admin-btn-secondary:hover {
            background: #cbd5e0;
        }
        
        .admin-btn-success {
            background: #48bb78;
            color: white;
        }
        
        .admin-btn-danger {
            background: #f56565;
            color: white;
        }
        
        .admin-btn-danger:hover {
            background: #e53e3e;
        }
        
        .admin-form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        .admin-form-control:focus {
            outline: none;
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 3px rgba(var(--admin-primary), 0.1);
        }
        
        .admin-form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2d3748;
        }
        
        .admin-table th {
            background: #edf2f7;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #4a5568;
        }
        
        .admin-table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .admin-table tr:hover {
            background: #f7fafc;
        }
        
        .admin-alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .admin-alert-success {
            background: #c6f6d5;
            color: #22543d;
            border-left: 4px solid #48bb78;
        }
        
        .admin-alert-error {
            background: #fed7d7;
            color: #742a2a;
            border-left: 4px solid #f56565;
        }
        
        .admin-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .admin-badge-info {
            background: #bee3f8;
            color: #2a4365;
        }
        
        .admin-badge-warning {
            background: #faf089;
            color: #744210;
        }
        
        .admin-badge-success {
            background: #c6f6d5;
            color: #22543d;
        }
    </style>
</head>
<body>
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="admin-sidebar w-64">
            <div class="p-6">
                <h1 class="text-xl font-bold text-white mb-8 flex items-center">
                    <i class="fas fa-cogs mr-3"></i>
                    ระบบจัดการผู้ดูแล
                </h1>
                <nav class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i> แดชบอร์ด
                    </a>
                    <a href="{{ route('admin.homepage') }}" class="{{ request()->routeIs('admin.homepage') ? 'active' : '' }}">
                        <i class="fas fa-home mr-3"></i> หน้าแรก
                    </a>
                    <a href="{{ route('admin.posts') }}" class="{{ request()->routeIs('admin.posts') ? 'active' : '' }}">
                        <i class="fas fa-newspaper mr-3"></i> ข่าวประชาสัมพันธ์
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-left p-3 rounded-lg text-gray-300 hover:bg-gray-700 mb-2">
                            <i class="fas fa-sign-out-alt mr-3"></i> ออกจากระบบ
                        </button>
                    </form>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="admin-header p-4">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800">
                        @yield('page-title', 'หน้าหลัก')
                        <small class="text-sm font-normal text-gray-600 ml-2">/ {{ Auth::user() ? Auth::user()->name : 'Administrator' }}</small>
                    </h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">
                            <i class="fas fa-user mr-2"></i> 
                            @if(session('admin_name'))
                                {{ session('admin_name') }}
                            @else
                                ผู้ดูแลระบบ
                            @endif
                        </span>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-6 bg-gray-50">
                @if(session('success'))
                    <div class="admin-alert admin-alert-success mb-6">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="admin-alert admin-alert-error mb-6">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Add any admin-specific JavaScript here
    </script>
</body>
</html>