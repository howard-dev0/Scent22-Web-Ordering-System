<?php
// Start the session to track logged-in users
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include the database connection
require_once('../includes/db_connect.php');

// ==========================================
// POST REQUESTS: Form Submissions
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $action = $_POST['action'] ?? '';

    // ------------------------------------------
    // 1. REGISTRATION LOGIC
    // ------------------------------------------
    if ($action === 'register') {
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        // Check if the email already exists in the customers table
        $check_stmt = $conn->prepare("SELECT id FROM customers WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            echo "<script>alert('An account with this email already exists. Please log in.'); window.location.href='../login.php';</script>";
            exit();
        }
        $check_stmt->close();

        // Hash the password securely
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert the new customer into the database
        $insert_stmt = $conn->prepare("INSERT INTO customers (full_name, email, password) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("sss", $full_name, $email, $hashed_password);

        if ($insert_stmt->execute()) {
            // Registration successful, log them in automatically
            $_SESSION['user_id'] = $insert_stmt->insert_id;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['role'] = 'customer'; // Strictly assign the customer role
            
            echo "<script>alert('Welcome to Scent 22, $full_name!'); window.location.href='../index.php';</script>";
        } else {
            echo "<script>alert('Registration failed. Please try again later.'); window.location.href='../login.php';</script>";
        }
        $insert_stmt->close();
    }

    // ------------------------------------------
    // 2. LOGIN LOGIC
    // ------------------------------------------
    elseif ($action === 'login') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        // Only query the customers table
        $stmt = $conn->prepare("SELECT id, full_name, password FROM customers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify the entered password against the hashed password in the DB
            if (password_verify($password, $user['password'])) {
                
                // Password is correct, set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = 'customer';

                // Send them to the storefront
                header("Location: ../index.php");
                exit();
            } else {
                echo "<script>alert('Incorrect password. Please try again.'); window.location.href='../login.php';</script>";
            }
        } else {
            echo "<script>alert('No customer account found with that email address.'); window.location.href='../login.php';</script>";
        }
        $stmt->close();
    }
}

// ==========================================
// GET REQUESTS: URL Actions
// ==========================================
elseif (isset($_GET['action']) && $_GET['action'] === 'logout') {
    
    // Unset all session variables and destroy the session
    session_unset();
    session_destroy();
    
    // Redirect back to the public login page
    header("Location: ../login.php");
    exit();
}
?>