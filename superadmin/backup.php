<?php
// 1. Logic & Authentication First
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../includes/db_connect.php');

// STRICT SECURITY: Only Super Admins allowed.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: ../admin/login.php");
    exit();
}

$super_admin_name = $_SESSION['full_name'];
$success_msg = '';
$error_msg = '';

// --- Handle Database Backup (Pure PHP Method for XAMPP Compatibility) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['download_backup'])) {
    
    try {
        // 1. Get all tables in the database
        $tables = array();
        $result = $conn->query("SHOW TABLES");
        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }

        $sqlScript = "-- --------------------------------------------------------\n";
        $sqlScript .= "-- Scent 22 Master System Backup\n";
        $sqlScript .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sqlScript .= "-- --------------------------------------------------------\n\n";
        $sqlScript .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        // 2. Loop through each table to get its structure and data
        foreach ($tables as $table) {
            
            // Get Table Structure (CREATE TABLE...)
            $result = $conn->query("SHOW CREATE TABLE `$table`");
            $row = $result->fetch_row();
            $sqlScript .= "\n\nDROP TABLE IF EXISTS `$table`;\n";
            $sqlScript .= $row[1] . ";\n\n";

            // Get Table Data (INSERT INTO...)
            $result = $conn->query("SELECT * FROM `$table`");
            $columnCount = $result->field_count;

            while ($row = $result->fetch_row()) {
                $sqlScript .= "INSERT INTO `$table` VALUES(";
                for ($j = 0; $j < $columnCount; $j++) {
                    if (isset($row[$j])) {
                        // Clean the string to prevent SQL injection/breaking in the backup file
                        $cleaned_data = $conn->real_escape_string($row[$j]);
                        $sqlScript .= '"' . $cleaned_data . '"';
                    } else {
                        $sqlScript .= 'NULL';
                    }
                    if ($j < ($columnCount - 1)) {
                        $sqlScript .= ',';
                    }
                }
                $sqlScript .= ");\n";
            }
            $sqlScript .= "\n";
        }
        
        $sqlScript .= "SET FOREIGN_KEY_CHECKS=1;\n";

        // 3. Log the backup action (Strategic Management Requirement)
        $log_action = "System Backup Downloaded";
        $log_stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action) VALUES (?, ?)");
        $log_stmt->bind_param("is", $_SESSION['user_id'], $log_action);
        $log_stmt->execute();
        $log_stmt->close();

        // 4. Force browser to download the generated string as a .sql file
        $backup_file_name = 'Scent22_Backup_' . date("Y-m-d_H-i-s") . '.sql';
        
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $backup_file_name . '"');
        header('Content-Length: ' . strlen($sqlScript));
        
        echo $sqlScript;
        exit();

    } catch (Exception $e) {
        $error_msg = "Backup Failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scent 22 | Database Backup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        h1, h2, h3, h4, h5, .cinzel { font-family: 'Cinzel', serif; }
        .tracking-wide { letter-spacing: 2px; }
        .sidebar { width: 250px; min-height: 100vh; position: fixed; background-color: #111; }
        .nav-link.active { color: #d1b054 !important; border-left: 3px solid #d1b054; background: rgba(255,255,255,0.05); }
        .nav-link { color: #888; transition: all 0.3s ease; border-left: 3px solid transparent; }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,0.02); }
    </style>
</head>
<body>
    <div class="d-flex">
        
        <div class="sidebar text-white p-4 shadow">
            <div class="text-center mb-5 border-bottom border-secondary pb-4">
                <h4 class="text-uppercase fw-bold tracking-wide cinzel mb-0 text-warning">System Master</h4>
                <small class="text-muted tracking-wide" style="font-size: 0.7rem;">Super Admin Portal</small>
            </div>
            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a href="index.php" class="nav-link py-3"><i class="bi bi-speedometer2 me-3 fs-5"></i> Master Dash</a>
                </li>
                <li class="nav-item">
                    <a href="manage_admins.php" class="nav-link py-3"><i class="bi bi-people me-3 fs-5"></i> Admin Accounts</a>
                </li>
                <li class="nav-item">
                    <a href="settings.php" class="nav-link py-3"><i class="bi bi-gear me-3 fs-5"></i> Site Settings</a>
                </li>
                <li class="nav-item">
                    <a href="backup.php" class="nav-link active fw-bold py-3"><i class="bi bi-database-down me-3 fs-5"></i> DB Backup</a>
                </li>
                
                <li class="nav-item mt-5 pt-3 border-top border-secondary">
                    <a href="../admin/index.php" class="nav-link py-3"><i class="bi bi-arrow-return-left me-3 fs-5"></i> Back to Shop Admin</a>
                </li>
                <li class="nav-item">
                    <a href="../api/auth.php?action=logout" class="nav-link text-danger py-3"><i class="bi bi-box-arrow-left me-3 fs-5"></i> Secure Sign Out</a>
                </li>
            </ul>
        </div>

        <div class="flex-grow-1 p-5" style="margin-left: 250px;">
            
            <?php if ($error_msg): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold mb-1 cinzel">System Archival & Backup</h2>
                    <p class="text-muted mb-0 small">Generate and download secure snapshots of your entire database.</p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="card border-0 shadow-sm rounded-0 border-top border-warning border-3">
                        <div class="card-body p-5 text-center">
                            
                            <div class="d-inline-flex align-items-center justify-content-center bg-light text-dark rounded-circle mb-4" style="width: 100px; height: 100px;">
                                <i class="bi bi-cloud-arrow-down fs-1"></i>
                            </div>
                            
                            <h4 class="fw-bold cinzel mb-3">Download SQL Dump</h4>
                            <p class="text-muted mb-5">Clicking the button below will compile all current customers, staff, product inventory, and order history into a single <code>.sql</code> file. This file can be used to instantly restore the Scent 22 system in phpMyAdmin.</p>
                            
                            <form method="POST" action="">
                                <button type="submit" name="download_backup" class="btn btn-dark btn-lg rounded-0 px-5 text-uppercase tracking-wide fw-bold shadow">
                                    <i class="bi bi-download me-2"></i> Generate Backup File
                                </button>
                            </form>
                            
                            <div class="mt-4 pt-4 border-top text-start">
                                <h6 class="fw-bold small text-uppercase tracking-wide text-muted mb-3"><i class="bi bi-info-circle me-1"></i> Backup Details Includes:</h6>
                                <div class="row small text-muted">
                                    <div class="col-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check2 text-success me-1"></i> Customer Accounts</li>
                                            <li><i class="bi bi-check2 text-success me-1"></i> Staff Directory & Roles</li>
                                            <li><i class="bi bi-check2 text-success me-1"></i> Complete Audit Logs</li>
                                        </ul>
                                    </div>
                                    <div class="col-6">
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-check2 text-success me-1"></i> Product Inventory & Stats</li>
                                            <li><i class="bi bi-check2 text-success me-1"></i> Active & Historical Orders</li>
                                            <li><i class="bi bi-check2 text-success me-1"></i> System Configurations</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>