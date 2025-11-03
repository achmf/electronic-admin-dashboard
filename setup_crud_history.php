<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database - CRUD History</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2563eb;
            margin-bottom: 10px;
        }
        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .info {
            background: #dbeafe;
            color: #1e40af;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .btn {
            background: #2563eb;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #1d4ed8;
        }
        code {
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }
        pre {
            background: #1e293b;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗄️ Setup Tabel CRUD History</h1>
        <p>Halaman ini akan membuat tabel <code>crud_history</code> untuk menyimpan history semua aktivitas CRUD.</p>
        
        <?php
        require_once 'config.php';
        
        $message = '';
        $messageType = '';
        
        if (isset($_POST['create_table'])) {
            $sql = "CREATE TABLE IF NOT EXISTS crud_history (
                id INT(11) AUTO_INCREMENT PRIMARY KEY,
                action_type ENUM('CREATE', 'UPDATE', 'DELETE') NOT NULL,
                table_name VARCHAR(50) NOT NULL,
                record_id INT(11) NOT NULL,
                description TEXT NOT NULL,
                old_data JSON DEFAULT NULL,
                new_data JSON DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            
            if ($conn->query($sql) === TRUE) {
                // Create indexes
                $conn->query("CREATE INDEX IF NOT EXISTS idx_action_type ON crud_history(action_type)");
                $conn->query("CREATE INDEX IF NOT EXISTS idx_created_at ON crud_history(created_at)");
                
                $message = '✅ Tabel crud_history berhasil dibuat!';
                $messageType = 'success';
            } else {
                $message = '❌ Error: ' . $conn->error;
                $messageType = 'error';
            }
        }
        
        // Check if table exists
        $tableExists = false;
        $checkTable = $conn->query("SHOW TABLES LIKE 'crud_history'");
        if ($checkTable && $checkTable->num_rows > 0) {
            $tableExists = true;
        }
        ?>
        
        <?php if ($message): ?>
            <div class="<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($tableExists): ?>
            <div class="success">
                <strong>✅ Tabel sudah ada!</strong><br>
                Tabel <code>crud_history</code> sudah tersedia di database.
            </div>
            
            <?php
            $countResult = $conn->query("SELECT COUNT(*) as total FROM crud_history");
            $totalRecords = $countResult ? $countResult->fetch_assoc()['total'] : 0;
            ?>
            
            <div class="info">
                <strong>📊 Statistik:</strong><br>
                Total record dalam tabel: <strong><?php echo $totalRecords; ?></strong>
            </div>
            
            <a href="dashboard.php" class="btn">
                🏠 Kembali ke Dashboard
            </a>
            
            <a href="notifikasi.php" class="btn" style="background: #10b981; margin-left: 10px;">
                🔔 Lihat Notifikasi
            </a>
            
        <?php else: ?>
            <div class="info">
                <strong>ℹ️ Tabel belum ada</strong><br>
                Klik tombol di bawah untuk membuat tabel <code>crud_history</code>.
            </div>
            
            <div style="margin: 20px 0;">
                <strong>Struktur Tabel:</strong>
                <pre>CREATE TABLE crud_history (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    action_type ENUM('CREATE', 'UPDATE', 'DELETE'),
    table_name VARCHAR(50),
    record_id INT(11),
    description TEXT,
    old_data JSON,
    new_data JSON,
    created_at TIMESTAMP
)</pre>
            </div>
            
            <form method="POST">
                <button type="submit" name="create_table" class="btn">
                    ✨ Buat Tabel Sekarang
                </button>
            </form>
        <?php endif; ?>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
            <p style="color: #64748b; font-size: 14px;">
                💡 <strong>Tips:</strong> Tabel ini akan otomatis mencatat semua aktivitas CREATE, UPDATE, dan DELETE yang dilakukan pada sistem.
            </p>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
