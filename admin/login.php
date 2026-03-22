<?php
session_start();
require_once('../includes/db_connect.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // THE FIX: Now queries the dedicated 'staff' table instead of 'customers'
    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM staff WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        
        // Verifying password (Update to password_verify() if using hashed passwords later)
        if ($password === $row['password']) {
            // Set the session variables for the staff member
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['role'] = $row['role']; 
            
            // Route them to the correct dashboard based on their specific staff role
            if ($row['role'] === 'super_admin') {
                header("Location: ../superadmin/index.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Invalid credentials.";
        }
    } else {
        $error = "Access denied. Staff account not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scent 22 | Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card shadow-sm border-0" style="width: 400px;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h4 class="fw-bold text-uppercase tracking-wide">Admin Portal</h4>
                <p class="text-muted small">Scent 22 Operational Management</p>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Admin Email</label>
                    <input type="email" name="email" class="form-control rounded-0" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control rounded-0" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 rounded-0 fw-bold text-uppercase">Secure Login</button>
            </form>
        </div>
    </div>
</body>
</html>