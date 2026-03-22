<?php
session_start();
// Ensure only authorized staff can add inventory
$allowed_roles = ['admin', 'superadmin'];
require_once('../includes/auth_check.php');
require_once('../includes/db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'add_product') {
    
    // 1. Sanitize Inputs
    $sku = trim(strtolower($_POST['sku'])); // Standardize SKUs to lowercase
    $name = trim($_POST['name']);
    $category = $_POST['category'];
    $scent_profile = trim($_POST['scent_profile']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image_url = trim($_POST['image_url']);

    // 2. Check if SKU already exists
    $check_stmt = $conn->prepare("SELECT id FROM products WHERE sku = ?");
    $check_stmt->bind_param("s", $sku);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('Error: A product with SKU ($sku) already exists.'); window.location.href='../admin/inventory.php';</script>";
        exit();
    }
    $check_stmt->close();

    // 3. Insert into Database
    $insert_stmt = $conn->prepare("INSERT INTO products (sku, name, category, scent_profile, price, stock, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $insert_stmt->bind_param("ssssdis", $sku, $name, $category, $scent_profile, $price, $stock, $image_url);

    if ($insert_stmt->execute()) {
        echo "<script>alert('Product added successfully!'); window.location.href='../admin/inventory.php';</script>";
    } else {
        echo "<script>alert('System Error: Could not add product.'); window.location.href='../admin/inventory.php';</script>";
    }
    
    $insert_stmt->close();
} else {
    // Invalid request method
    header("Location: ../admin/inventory.php");
    exit();
}
?>