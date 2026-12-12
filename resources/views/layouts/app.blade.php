<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AttendanceTrack')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #0f172a;
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --accent-color: #3b82f6;
            --bg-color: #f8fafc;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: var(--bg-color);
            overflow-x: hidden;
            transition: all 0.3s;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            right: 0;
            background-color: var(--sidebar-bg);
            color: #fff;
            transition: all 0.3s ease-in-out;
            z-index: 1000;
            box-shadow: -2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            padding: 20px;
            font-size: 1.3rem;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            text-decoration: none;
            display: block;
        }

        .sidebar-menu {
            padding: 15px 0;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background-color: var(--sidebar-hover);
            color: #fff;
            border-right: 4px solid var(--accent-color);
        }

        .sidebar-menu li a i {
            margin-left: 10px;
            font-size: 1.2rem;
        }

        .sidebar-heading {
            padding: 15px 20px 5px;
            font-size: 0.8rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Main Content Styles */
        .main-content {
            margin-right: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease-in-out;
        }

        /* Collapsed State */
        body.sidebar-collapsed .sidebar {
            right: calc(var(--sidebar-width) * -1);
        }
        body.sidebar-collapsed .main-content {
            margin-right: 0;
        }

        .top-navbar {
            background-color: #fff;
            padding: 15px 30px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            color: #334155;
        }

        .content-wrapper {
            padding: 30px;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    @if(session()->has('user_id'))
    <div class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <i class="bi bi-calendar-check"></i> AttendanceTrack
        </a>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> لوحة التحكم
                </a>
            </li>

            @if(in_array(session('role'), ['مدير النظام', 'مدير المستخدمين', 'موظف المستخدمين']))
                <li class="sidebar-heading">إدارة النظام</li>
                <li>
                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i> إدارة المستخدمين
                    </a>
                </li>
            @endif

            @if(in_array(session('role'), ['مدير النظام', 'مدير المواد', 'موظف المواد']))
                <li class="sidebar-heading">الموارد الأكاديمية</li>
                <li>
                    <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                        <i class="bi bi-book-fill"></i> إدارة المواد
                    </a>
                </li>
            @endif

            @if(in_array(session('role'), ['مدير النظام', 'مدير الطلاب', 'موظف الطلاب', 'شؤون الطلاب']))
                <li>
                    <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                        <i class="bi bi-person-video3"></i> إدارة الطلاب
                    </a>
                </li>
            @endif

            @if(in_array(session('role'), ['مدير النظام', 'مدير المحاضرات', 'موظف المحاضرات', 'شؤون الطلاب', 'مدرس']))
                <li class="sidebar-heading">العملية التعليمية</li>
                <li>
                    <a href="{{ route('lectures.index') }}" class="{{ request()->routeIs('lectures.*', 'attendance.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-event-fill"></i> إدارة المحاضرات
                    </a>
                </li>
            @endif

            @if(in_array(session('role'), ['مدير النظام', 'مدير الامتحانات', 'موظف الامتحانات', 'شؤون الامتحانات', 'مدرس']))
                <li>
                    <a href="{{ route('exams.index') }}" class="{{ request()->routeIs('exams.*', 'grades.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check-fill"></i> إدارة الامتحانات
                    </a>
                </li>
            @endif
        </ul>
    </div>
    @endif

    <!-- Main Content -->
    <div class="main-content">
        @if(session()->has('user_id'))
        <nav class="top-navbar">
            <!-- زر إخفاء/إظهار القائمة الجانبية -->
            <button class="btn btn-outline-secondary" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            
            <div class="user-info">
                <i class="bi bi-person-circle fs-4 text-primary"></i>
                <div>
                    <span class="d-block fw-bold">{{ session('username') }}</span>
                    <small class="text-muted">{{ session('role') }}</small>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
                </button>
            </form>
        </nav>
        @endif

        <div class="content-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // زر إخفاء/إظهار القائمة الجانبية
            $('#sidebarToggle').on('click', function() {
                $('body').toggleClass('sidebar-collapsed');
            });
        });
    </script>

    @stack('scripts')
</body>
</html>