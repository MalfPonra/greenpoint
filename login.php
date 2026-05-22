<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Akun Greenpoint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; font-family: 'Arial', sans-serif; }
        .login-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); width: 100%; max-width: 500px; }
        .login-title { color: #7ab342; font-weight: bold; text-align: center; margin-bottom: 30px; font-size: 2rem; }
        label { font-weight: bold; color: #6c757d; margin-bottom: 8px; display: block; }
        .form-control { background-color: #e9ecef; border: none; border-radius: 12px; padding: 12px 20px; margin-bottom: 20px; color: #495057; }
        .btn-login { background-color: #8cc63f; color: white; border: none; border-radius: 12px; padding: 12px; width: 100%; font-weight: bold; font-size: 1.1rem; margin-top: 10px; }
        .btn-login:hover { background-color: #7ab342; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2 class="login-title">Login Akun Greenpoint</h2>
        <form action="proses_login.php" method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" placeholder="Tulis Nama Lengkap Disini" required>
            
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Tulis Email Aktifmu Disini" required>
            
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Tulis Password Disini" required>
            
            <label>Lokasi</label>
            <input type="text" name="lokasi" class="form-control" placeholder="Tulis Lokasi Lengkapmu Disini" required>
            
            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>
</body>
</html>