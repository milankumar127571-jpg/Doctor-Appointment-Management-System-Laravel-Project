<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Doctor-Appointment-Management-System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #173b66, #1769aa);
            color: #243047;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        }

        .login-card h1 {
            font-size: 26px;
            color: #173b66;
            margin-bottom: 4px;
        }

        .login-sub {
            color: #718096;
            margin-bottom: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 16px;
        }

        .form-group label {
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
        }

        .form-group input:focus {
            outline: 2px solid #a8d4ff;
            border-color: #1769aa;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 4px 0 20px;
            font-size: 14px;
            cursor: pointer;
        }

        .remember input {
            width: auto;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 6px;
            background: #1769aa;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-login:hover {
            background: #125487;
        }

        .alert-error {
            background: #ffe0e0;
            color: #a12424;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h1>Doctor-Appointment-Management-System</h1>
    <p class="login-sub">Sign in to your account</p>

    <?php if($errors->any()): ?>
        <div class="alert-error">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('login.submit')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?php echo e(old('email')); ?>" placeholder="admin@clinic.com"
                   required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Enter your password" required>
        </div>

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>

        <button type="submit" class="btn-login">Login</button>
    </form>
</div>

</body>
</html><?php /**PATH C:\laragon\www\Doctor-Appointment-Management-System\resources\views/auth/login.blade.php ENDPATH**/ ?>