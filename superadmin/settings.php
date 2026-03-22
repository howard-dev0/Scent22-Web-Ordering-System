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

$success_msg = '';
$error_msg = '';

// --- Handle Settings Update ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    
    // Gather inputs. Note: Checkboxes don't send a POST value if unchecked, so we default to '0'
    $settings_to_update = [
        'site_name' => trim($_POST['site_name']),
        'contact_email' => trim($_POST['contact_email']),
        'tax_rate' => floatval($_POST['tax_rate']),
        'maintenance_mode' => isset($_POST['maintenance_mode']) ? '1' : '0'
    ];

    try {
        $conn->begin_transaction();
        
        $update_stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = ?");
        
        foreach ($settings_to_update as $key => $value) {
            // Because $value is passed by reference in bind_param sometimes, we use variables cleanly
            $val_str = (string)$value;
            $key_str = (string)$key;
            $update_stmt->bind_param("ss", $val_str, $key_str);
            $update_stmt->execute();
        }
        $update_stmt->close();
        
        // Log the action
        $log_stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details) VALUES (?, 'System Settings Updated', 'Modified global site configurations')");
        $log_stmt->bind_param("i", $_SESSION['user_id']);
        $log_stmt->execute();
        $log_stmt->close();

        $conn->commit();
        $success_msg = "Site settings updated successfully.";

    } catch (Exception $e) {
        $conn->rollback();
        $error_msg = "Failed to update settings: " . $e->getMessage();
    }
}

// --- Fetch Current Settings ---
$settings = [];
$result = $conn->query("SELECT setting_key, setting_value FROM site_settings");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Fallbacks just in case the database rows were accidentally deleted
$site_name = $settings['site_name'] ?? 'Scent 22';
$contact_email = $settings['contact_email'] ?? 'info@scent22.com';
$tax_rate = $settings['tax_rate'] ?? '0.12';
$maintenance_mode = ($settings['maintenance_mode'] ?? '0') === '1';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scent 22 | Site Settings</title>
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
        
        /* Custom Toggle Switch Styling */
        .form-switch .form-check-input { width: 3em; height: 1.5em; cursor: pointer; }
        .form-switch .form-check-input:checked { background-color: #dc3545; border-color: #dc3545; }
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
                    <a href="settings.php" class="nav-link active fw-bold py-3"><i class="bi bi-gear me-3 fs-5"></i> Site Settings</a>
                </li>
                <li class="nav-item">
                    <a href="backup.php" class="nav-link py-3"><i class="bi bi-database-down me-3 fs-5"></i> DB Backup</a>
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
            
            <?php if ($success_msg): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if ($error_msg): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold mb-1 cinzel">Global Site Settings</h2>
                    <p class="text-muted mb-0 small">Configure core variables that affect the entire Scent 22 platform.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-0 border-top border-dark border-3">
                <form method="POST">
                    <div class="card-body p-5">
                        <div class="row g-5">
                            
                            <div class="col-md-7 border-end pe-5">
                                <h5 class="cinzel fw-bold mb-4">General Configuration</h5>
                                
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-uppercase tracking-wide text-muted">Brand / Site Name</label>
                                    <input type="text" name="site_name" class="form-control form-control-lg rounded-0 bg-light border-0" value="<?php echo htmlspecialchars($site_name); ?>" required>
                                    <div class="form-text small">This is displayed in browser tabs and automated emails.</div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-uppercase tracking-wide text-muted">Support Contact Email</label>
                                    <input type="email" name="contact_email" class="form-control form-control-lg rounded-0 bg-light border-0" value="<?php echo htmlspecialchars($contact_email); ?>" required>
                                    <div class="form-text small">Where customer inquiries and system alerts are sent.</div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-uppercase tracking-wide text-muted">Default Tax Rate (Decimal)</label>
                                    <input type="number" step="0.01" min="0" max="1" name="tax_rate" class="form-control form-control-lg rounded-0 bg-light border-0" value="<?php echo htmlspecialchars($tax_rate); ?>" required>
                                    <div class="form-text small">Example: Enter <code>0.12</code> for 12% VAT.</div>
                                </div>
                            </div>

                            <div class="col-md-5 ps-md-4">
                                <h5 class="cinzel fw-bold mb-4 text-danger"><i class="bi bi-exclamation-triangle me-2"></i> System Status</h5>
                                
                                <div class="p-4 border border-danger rounded bg-white shadow-sm position-relative">
                                    <div class="form-check form-switch d-flex align-items-center mb-2">
                                        <input class="form-check-input me-3" type="checkbox" id="maintenanceMode" name="maintenance_mode" value="1" <?php echo $maintenance_mode ? 'checked' : ''; ?>>
                                        <label class="form-check-label fw-bold text-uppercase tracking-wide" for="maintenanceMode">Maintenance Mode</label>
                                    </div>
                                    <p class="small text-muted mb-0 mt-3">
                                        Enabling this will lock the storefront. Customers will see a "Down for Maintenance" screen. <strong class="text-danger">Use only during major system updates.</strong> Admins will still be able to log in.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="card-footer bg-light p-4 text-end border-top">
                        <button type="submit" name="update_settings" class="btn btn-dark btn-lg rounded-0 px-5 text-uppercase tracking-wide fw-bold shadow">
                            Save Configurations
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>