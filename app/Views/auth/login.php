<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #001d3d 0%, #003566 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            color: white;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 12px;
            padding: 12px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            box-shadow: none;
            border-color: #ffc300;
        }
        .btn-login {
            background: #ffc300;
            color: #001d3d;
            font-weight: bold;
            border-radius: 12px;
            padding: 12px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: #ffd60a;
            transform: translateY(-3px);
        }
        .utm-logo {
            width: 100px;
            margin-bottom: 20px;
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.3));
        }
    </style>
</head>
<body>

<div class="login-card text-center">
    <img src="/utm.jpg" alt="Logo UTM" class="utm-logo">
    <h3 class="fw-bold mb-1">SIAKAD UTMJ</h3>
    <p class="text-white-50 mb-4">Silakan masuk ke akun Anda</p>

    <?php if(session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error'); ?></div>
    <?php endif; ?>

    <form action="/login/process" method="post">
        <div class="mb-3 text-start">
            <label class="form-label small">Username</label>
            <input type="text" name="username" class="form-control" placeholder="admin" required>
        </div>
        <div class="mb-4 text-start">
            <label class="form-label small">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-login w-100 mb-3">MASUK SEKARANG</button>
    </form>
    
    <small class="text-white-50">©️ 2026 Lab Komputer R304</small>
</div>

</body>
</html>