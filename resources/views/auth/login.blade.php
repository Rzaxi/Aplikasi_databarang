<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Aplikasi Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: url('{{ asset('images/background.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        .login-container {
            width: 450px;
            padding: 40px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 10;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
        }
        .school-name {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .login-title {
            text-align: center;
            font-size: 14px;
            margin-bottom: 20px;
            color: #555;
        }
        .form-control {
            padding: 12px 15px;
            height: auto;
            border: 1px solid #ced4da;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
            border-color: #6366F1;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            padding: 0;
        }
        .input-group-text i {
            font-size: 1.2rem;
            color: #6366F1;
        }
        .btn-login {
            width: 100%;
            background-color: #6366F1;
            border: none;
            padding: 12px;
            border-radius: 5px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: #4F46E5;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
        .forgot-password {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
        .forgot-password a {
            color: #0099ff;
            text-decoration: none;
        }
        .register-link {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }
        .register-link a {
            color: #0099ff;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo-container">
        <img src="{{ asset('images/logo-removebg-preview.png') }}" alt="Logo" class="logo">
            <div class="school-name">Gudang Material</div>
        </div>
        
        <div class="login-title">Silahkan Login Terlebih Dahulu</div>
        
        <form action="/login" method="POST" autocomplete="off">
            @csrf
            <!-- Field tersembunyi untuk mengecoh browser -->
            <input type="text" style="display:none">
            <input type="password" style="display:none">
            
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input type="email" class="form-control" id="email" name="email" placeholder="Username" required autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');">
            </div>
            
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');">
            </div>
            
         
            
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif
            
            <button type="submit" class="btn btn-primary btn-login">Masuk</button>
        </form>
        
  
        
       
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle forgot password link
        document.querySelector('.forgot-password a').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Fitur lupa password akan segera tersedia.');
        });
        
        // Handle register link
        document.querySelector('.register-link a').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Fitur pendaftaran akan segera tersedia.');
        });
    </script>
</body>
</html>
