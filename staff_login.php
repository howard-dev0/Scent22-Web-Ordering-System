<?php 
session_start();
// If already logged in as staff, redirect them away from the login page
if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'superadmin')) {
    $redirect = ($_SESSION['role'] === 'superadmin') ? 'master_control/index.php' : 'admin/dashboard.php';
    header("Location: $redirect");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Access | Scent 22</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #121212; /* Dark theme for security portal */
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background-color: #1e1e1e;
            border-radius: 8px;
            border: 1px solid #333;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            max-width: 400px;
            width: 100%;
        }
        .form-control {
            background-color: transparent;
            border: none;
            border-bottom: 2px solid #444;
            color: #fff;
            border-radius: 0;
            padding-left: 0;
        }
        .form-control:focus {
            background-color: transparent;
            border-color: #d1b054; /* Scent 22 Gold */
            color: #fff;
            box-shadow: none;
        }
        .form-label { color: #888; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="login-card p-5">
            <div class="text-center mb-5">
                <h3 class="text-white mb-1" style="font-family: 'Cinzel', serif; letter-spacing: 2px;">SCENT 22</h3>
                <span class="text-muted" style="font-size: 0.75rem; letter-spacing: 1px;">AUTHORIZED PERSONNEL ONLY</span>
            </div>

            <form action="api/staff_auth.php" method="POST">
                <div class="mb-4">
                    <label class="form-label">System Email</label>
                    <input type="email" name="email" class="form-control" required autocomplete="off">
                </div>
                
                <div class="mb-5">
                    <label class="form-label">Security Key</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn w-100 py-3 fw-bold" style="background-color: #d1b054; color: #121212; letter-spacing: 1px; text-transform: uppercase;">Secure Login</button>
                
                <div class="text-center mt-4">
                    <a href="index.php" class="text-muted text-decoration-none" style="font-size: 0.8rem;">&larr; Return to Storefront</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>