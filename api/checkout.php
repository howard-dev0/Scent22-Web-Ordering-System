<?php 
// Only registered customers can check out
$allowed_roles = ['customer']; 
require_once('includes/auth_check.php'); 
?>
<!DOCTYPE html>