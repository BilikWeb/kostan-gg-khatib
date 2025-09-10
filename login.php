<?php 
session_start();

if(isset($_SESSION['auth']) && $_SESSION['auth'] == 1){
    header("location:index.php");
}

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $pass = $_POST['password'];

    if($id=='admin' && $pass=='admin'){
        $_SESSION['auth'] = 1;
        header("location:index.php");
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 380px;
            padding: 30px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: #fff;
        }
        .login-title {
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
        }
        .form-control {
            border-radius: 12px;
            border: none;
            padding: 12px;
        }
        .input-group-text {
            border-radius: 12px 0 0 12px;
            background: rgba(255,255,255,0.2);
            border: none;
            color: #fff;
        }
        .btn-login {
            width: 100%;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: #fff;
            color: #2575fc;
        }
        .alert {
            border-radius: 12px;
            font-size: 14px;
        }
        ::placeholder {
            color: #ddd !important;
            opacity: 1;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="login-title">Login Admin</h3>
    <?php if(!empty($error)): ?>
        <div class="alert alert-danger text-center py-2"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" action="">
        <div class="mb-3">
            <label for="username" class="form-label">Nama Pengguna</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input type="text" class="form-control" id="username" name="id" placeholder="Masukkan username" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>
        </div>
        <button type="submit" class="btn btn-light btn-login" name="submit">
            <i class="bi bi-box-arrow-in-right"></i> Masuk
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>