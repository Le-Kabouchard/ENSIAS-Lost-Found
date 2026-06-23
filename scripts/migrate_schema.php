<?php

require_once __DIR__ . '/../config/database.php';

function info(string $msg) {
    echo "[INFO] " . $msg . PHP_EOL;
}

function error(string $msg) {
    echo "[ERROR] " . $msg . PHP_EOL;
}

try {
    $pdo = getDatabaseConnection();

    info('Connected to database.');

    // Ensure users.role contains admin
    $col = $pdo->query("SHOW COLUMNS FROM users LIKE 'role'")->fetch();
    if ($col) {
        $type = $col['Type'];
        if (strpos($type, "'admin'") === false) {
            info('Adding "admin" to users.role enum');
            $pdo->exec("ALTER TABLE users MODIFY role ENUM('student','professor','admin') NOT NULL DEFAULT 'student'");
            info('users.role updated.');
        } else {
            info('users.role already contains admin.');
        }
    } else {
        info('users.role column missing — creating role column.');
        $pdo->exec("ALTER TABLE users ADD COLUMN role ENUM('student','professor','admin') NOT NULL DEFAULT 'student'");
        info('users.role column created.');
    }

    // Ensure lost_items and found_items category/status columns
    $categories = "ENUM('electronics','bags','documents','jewelry','clothing','accessories','other') NOT NULL DEFAULT 'other'";
    $status = "ENUM('open','claimed','returned') NOT NULL DEFAULT 'open'";

    foreach (['lost_items', 'found_items'] as $table) {
        $colCat = $pdo->query("SHOW COLUMNS FROM {$table} LIKE 'category'")->fetch();
        if ($colCat) {
            $type = $colCat['Type'];
            if (strpos($type, 'electronics') === false) {
                info("Updating {$table}.category to standard enum");
                $pdo->exec("ALTER TABLE {$table} MODIFY category {$categories}");
                info("{$table}.category updated.");
            } else {
                info("{$table}.category already matches expected enum.");
            }
        } else {
            info("Adding category to {$table}");
            $pdo->exec("ALTER TABLE {$table} ADD COLUMN category {$categories}");
            info("{$table}.category added.");
        }

        $colStatus = $pdo->query("SHOW COLUMNS FROM {$table} LIKE 'status'")->fetch();
        if ($colStatus) {
            info("{$table}.status already exists.");
        } else {
            info("Adding status to {$table}");
            $pdo->exec("ALTER TABLE {$table} ADD COLUMN status {$status}");
            info("{$table}.status added.");
        }
    }

    // Create claims table if missing
    info('Ensuring claims table exists');
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS claims (
            id INT AUTO_INCREMENT PRIMARY KEY,
            found_item_id INT NOT NULL,
            user_id INT NOT NULL,
            note TEXT,
            status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
            admin_id INT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            reviewed_at TIMESTAMP NULL DEFAULT NULL,
            FOREIGN KEY (found_item_id) REFERENCES found_items(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    );
    info('claims table ensured.');

    // Create password_resets table if missing
    info('Ensuring password_resets table exists');
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS password_resets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(200) NOT NULL,
            token_hash VARCHAR(255) NOT NULL,
            expires_at DATETIME NOT NULL,
            used TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    );
    info('password_resets table ensured.');

    info('Schema sync complete.');

    // Ensure users table has optional image column
    $colImage = $pdo->query("SHOW COLUMNS FROM users LIKE 'image'")->fetch();
    if ($colImage) {
        info('users.image column already exists.');
    } else {
        info('Adding image column to users table');
        $pdo->exec("ALTER TABLE users ADD COLUMN image VARCHAR(255) DEFAULT NULL");
        info('users.image column added.');
    }

    // Ensure users table has cndp_consent column
    $colConsent = $pdo->query("SHOW COLUMNS FROM users LIKE 'cndp_consent'")->fetch();
    if ($colConsent) {
        info('users.cndp_consent column already exists.');
    } else {
        info('Adding cndp_consent column to users table');
        $pdo->exec("ALTER TABLE users ADD COLUMN cndp_consent TINYINT(1) NOT NULL DEFAULT 0");
        info('users.cndp_consent column added.');
    }

    // Ensure users table has sso_provider column
    $colProvider = $pdo->query("SHOW COLUMNS FROM users LIKE 'sso_provider'")->fetch();
    if ($colProvider) {
        info('users.sso_provider column already exists.');
    } else {
        info('Adding sso_provider column to users table');
        $pdo->exec("ALTER TABLE users ADD COLUMN sso_provider VARCHAR(50) DEFAULT NULL");
        info('users.sso_provider column added.');
    }

    // Ensure users table has sso_uid column
    $colUid = $pdo->query("SHOW COLUMNS FROM users LIKE 'sso_uid'")->fetch();
    if ($colUid) {
        info('users.sso_uid column already exists.');
    } else {
        info('Adding sso_uid column to users table');
        $pdo->exec("ALTER TABLE users ADD COLUMN sso_uid VARCHAR(255) DEFAULT NULL");
        info('users.sso_uid column added.');
    }

} catch (PDOException $e) {
    error('Database error: ' . $e->getMessage());
    exit(1);
} catch (Exception $e) {
    error('Error: ' . $e->getMessage());
    exit(1);
}

echo PHP_EOL;
