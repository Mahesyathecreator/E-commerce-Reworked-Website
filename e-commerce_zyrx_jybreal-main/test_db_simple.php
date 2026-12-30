<?php
// test_db_simple.php - Direct MySQL connection tanpa CI4
echo "=== ZYRX & JYBREAL DATABASE TEST ===\n\n";

$host = 'localhost';
$username = 'root';
$password = ''; // Kosong untuk Laragon
$database = 'db_multi_role';

try {
    // Koneksi langsung ke MySQL
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    echo "✅ KONEKSI DATABASE BERHASIL!\n";
    echo "Database: $database\n";
    echo "Server: " . $pdo->query('SELECT VERSION() as version')->fetch()['version'] . "\n\n";

    // Test tabel users
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll();
    
    echo "=== STRUKTUR TABEL USERS ===\n";
    foreach ($columns as $col) {
        $extra = $col['Extra'] ? " ($col[Extra])" : '';
        echo "📍 {$col['Field']}: {$col['Type']}{$extra}\n";
    }
    echo "\n";

    // Test data users
    $stmt = $pdo->query("SELECT id, username, role, nama_lengkap, created_at, updated_at FROM users LIMIT 4");
    $users = $stmt->fetchAll();
    
    echo "=== DATA USERS (4 teratas) ===\n";
    if (empty($users)) {
        echo "❌ TIDAK ADA DATA USERS!\n";
        echo "Jalankan INSERT SQL untuk data test\n\n";
    } else {
        foreach ($users as $user) {
            $updated = $user['updated_at'] ?? 'NULL';
            echo "👤 ID: {$user['id']} | {$user['username']} ({$user['role']}) - {$user['nama_lengkap']}\n";
            echo "   Created: {$user['created_at']} | Updated: $updated\n\n";
        }
    }

    // Test count users
    $count = $pdo->query("SELECT COUNT(*) as total FROM users")->fetch()['total'];
    echo "📊 TOTAL USERS: $count\n\n";

    // Test login simulation
    $admin = $pdo->query("SELECT * FROM users WHERE username = 'Admin@gmail.com'")->fetch();
    if ($admin) {
        echo "✅ ADMIN DITEMUKAN!\n";
        echo "Username: {$admin['username']}\n";
        echo "Role: {$admin['role']}\n";
        echo "Password hash: " . substr($admin['password'], 0, 20) . "...\n";
        echo "Updated_at: " . ($admin['updated_at'] ?? 'NULL') . "\n\n";
    } else {
        echo "❌ ADMIN TIDAK DITEMUKAN!\n";
        echo "Pastikan data Admin@gmail.com sudah ada\n\n";
    }

    // Test tabel products
    $stmt = $pdo->query("SHOW TABLES LIKE 'products'");
    if ($stmt->rowCount() > 0) {
        $countProducts = $pdo->query("SELECT COUNT(*) as total FROM products")->fetch()['total'];
        echo "✅ TABEL PRODUCTS ADA - Total: $countProducts produk\n\n";
    } else {
        echo "❌ TABEL PRODUCTS TIDAK ADA!\n";
        echo "Jalankan CREATE TABLE products\n\n";
    }

    // Test tabel logs
    $stmt = $pdo->query("SHOW TABLES LIKE 'logs'");
    if ($stmt->rowCount() > 0) {
        $countLogs = $pdo->query("SELECT COUNT(*) as total FROM logs")->fetch()['total'];
        echo "✅ TABEL LOGS ADA - Total: $countLogs log\n\n";
    } else {
        echo "⚠️ TABEL LOGS BELUM ADA - Logout logging akan error\n";
        echo "Jalankan CREATE TABLE logs\n\n";
    }

    echo "=== TEST SELESAI ===\n";
    echo "Jika ada ❌, perbaiki database terlebih dahulu\n";

} catch (PDOException $e) {
    echo "❌ ERROR DATABASE: " . $e->getMessage() . "\n";
    
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "\n🔧 SOLUSI:\n";
        echo "1. Buka PHPMyAdmin: http://localhost/phpmyadmin\n";
        echo "2. Buat database: db_multi_role\n";
        echo "3. Jalankan SQL untuk tabel users, products, logs\n";
    } elseif (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "\n🔧 SOLUSI:\n";
        echo "1. Cek MySQL running di Laragon\n";
        echo "2. Username: root, Password: kosong\n";
    }
}
?>