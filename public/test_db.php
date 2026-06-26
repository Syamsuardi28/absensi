<?php
require_once __DIR__ . '/../app/config/config.php';

// Custom Autoloader for testing
spl_autoload_register(function($className) {
    if (file_exists(__DIR__ . '/../app/core/' . $className . '.php')) {
        require_once __DIR__ . '/../app/core/' . $className . '.php';
    } elseif (file_exists(__DIR__ . '/../app/models/' . $className . '.php')) {
        require_once __DIR__ . '/../app/models/' . $className . '.php';
    }
});

echo "--- RUNNING SYSTEM INTEGRITY VERIFICATION ---\n";

try {
    // 1. Test Database connection
    $db = new Database();
    echo "[PASS] Database connection established successfully.\n";

    // 2. Test Table integrity
    $requiredTables = ['users', 'positions', 'departments', 'employees', 'attendances', 'leave_requests', 'settings'];
    foreach ($requiredTables as $table) {
        // Query a single item to verify table presence safely
        $db->query("SELECT 1 FROM `$table` LIMIT 1");
        $db->execute();
        echo "[PASS] Table '$table' exists and is accessible.\n";
    }

    // 3. Test User verification
    $db->query("SELECT * FROM users WHERE email = :email");
    $db->bind(':email', 'admin@absensi.com');
    $admin = $db->single();
    if ($admin) {
        if (password_verify('admin123', $admin['password'])) {
            echo "[PASS] Password hashing verification matches correctly.\n";
        } else {
            throw new Exception("Admin credentials verification failed.");
        }
    } else {
        throw new Exception("Seeded Admin user not found.");
    }

    // 4. Test Employee verification
    $db->query("SELECT * FROM users WHERE email = :email");
    $db->bind(':email', 'john@absensi.com');
    $emp = $db->single();
    if ($emp) {
        if (password_verify('employee123', $emp['password'])) {
            echo "[PASS] Employee password verify works.\n";
        } else {
            throw new Exception("Employee credentials verification failed.");
        }
    } else {
        throw new Exception("Seeded Employee user not found.");
    }

    echo "\n>>> ALL INTEGRITY TESTS PASSED SUCCESSFULLY! <<<\n";
} catch (Exception $e) {
    echo "\n[FAIL] Test encountered an error: " . $e->getMessage() . "\n";
    exit(1);
}
