<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Ovos de Páscoa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --primary: #7c3aed; --primary-dark: #6d28d9; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #ede9fe 0%, #f3e8ff 50%, #fce7f3 100%);
        }
        .auth-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(124, 58, 237, .12);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
        }
        .auth-logo { font-size: 2.5rem; text-align: center; margin-bottom: .25rem; }
        .auth-title { font-weight: 800; color: var(--primary); text-align: center; margin-bottom: 1.5rem; font-size: 1.1rem; }
        .btn-primary { background: linear-gradient(135deg, var(--primary), #a855f7); border: none; font-weight: 600; }
        .btn-primary:hover { background: linear-gradient(135deg, var(--primary-dark), #9333ea); }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 .2rem rgba(124, 58, 237, .15); }
        a { color: var(--primary); }
        a:hover { color: var(--primary-dark); }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-logo">🥚</div>
        <div class="auth-title">Ovos de Páscoa</div>
        {{ $slot }}
    </div>
</body>
</html>
