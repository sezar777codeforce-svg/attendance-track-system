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
        body {
            font-family: 'Tajawal', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        .auth-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* الجزء الجمالي (اليسار) */
        .auth-visual {
            flex: 1;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 50px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* دوائر زخرفية في الخلفية */
        .auth-visual::before, .auth-visual::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
        }
        .auth-visual::before { width: 300px; height: 300px; top: -100px; right: -100px; }
        .auth-visual::after { width: 400px; height: 400px; bottom: -150px; left: -150px; }

        .visual-icon {
            font-size: 5rem;
            color: #3b82f6;
            margin-bottom: 20px;
            z-index: 1;
        }

        .visual-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            z-index: 1;
        }

        .visual-text {
            font-size: 1.1rem;
            color: #94a3b8;
            max-width: 400px;
            z-index: 1;
        }

        /* الجزء الخاص بالفورم (اليمين) */
        .auth-form-container {
            width: 100%;
            max-width: 500px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
            background-color: #ffffff;
        }

        .form-control {
            padding: 14px 18px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.25rem rgba(37, 99, 235, 0.15);
            background-color: #fff;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.1rem;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-2px); }

        /* تجاوب الشاشات الصغيرة */
        @media (max-width: 992px) {
            .auth-visual { display: none; }
            .auth-form-container { max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <!-- الجانب الجمالي -->
        <div class="auth-visual">
            <i class="bi bi-mortarboard-fill visual-icon"></i>
            <h1 class="visual-title">AttendanceTrack</h1>
            <p class="visual-text">
                النظام المتكامل لإدارة الحضور والغياب، الامتحانات، والدرجات. صُمم خصيصاً ليكون سريعاً، آمناً، وسهل الاستخدام.
            </p>
        </div>

        <!-- جانب الفورم -->
        <div class="auth-form-container">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>