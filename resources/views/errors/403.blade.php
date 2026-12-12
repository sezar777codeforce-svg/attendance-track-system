<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>غير مصرح - AttendanceTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 60px 40px;
            text-align: center;
            max-width: 600px;
        }
        .error-code {
            font-size: 120px;
            font-weight: 900;
            background: linear-gradient(135deg, #dc3545, #fd7e14);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
        }
        .error-icon {
            font-size: 80px;
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <div class="error-code">403</div>
        <h2 class="mt-3 mb-3">غير مصرح لك بالدخول</h2>
        <p class="text-muted mb-4">
            عذراً، لا تملك الصلاحيات الكافية للوصول إلى هذه الصفحة.<br>
            يرجى الرجوع إلى لوحة التحكم الخاصة بك.
        </p>
        
        @if(session()->has('role'))
            <div class="alert alert-info mb-4">
                <strong>دورك الحالي:</strong> {{ session('role') }}<br>
                <small>ليس لديك صلاحية الوصول إلى هذا القسم.</small>
            </div>
        @endif

        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-house-door-fill"></i> العودة للوحة التحكم
            </a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-lg px-4">
                    <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
                </button>
            </form>
        </div>
    </div>
</body>
</html>