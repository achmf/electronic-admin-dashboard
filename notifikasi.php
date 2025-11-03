<?php
session_start();
require_once 'config.php';
require_once 'crud_logger.php';

// Get notification count
$notificationCount = getUnreadNotificationCount($conn);

// Pagination
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total records
$totalSql = "SELECT COUNT(*) as total FROM crud_history";
$totalResult = $conn->query($totalSql);
$totalRecords = $totalResult ? $totalResult->fetch_assoc()['total'] : 0;
$totalPages = ceil($totalRecords / $limit);

// Get CRUD history
$sql = "SELECT * FROM crud_history ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
$history = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
}

// Helper function to get icon based on action type
function getActionIcon($actionType) {
    switch($actionType) {
        case 'CREATE':
            return '<i class="fas fa-plus-circle" style="color: #10b981;"></i>';
        case 'UPDATE':
            return '<i class="fas fa-edit" style="color: #f59e0b;"></i>';
        case 'DELETE':
            return '<i class="fas fa-trash-alt" style="color: #ef4444;"></i>';
        default:
            return '<i class="fas fa-info-circle" style="color: #2563eb;"></i>';
    }
}

// Helper function to format time ago
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return $diff . ' detik yang lalu';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return $minutes . ' menit yang lalu';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' jam yang lalu';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' hari yang lalu';
    } else {
        return date('d M Y, H:i', $timestamp);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Toko Elektronik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .timeline {
            position: relative;
            padding-left: 50px;
        }
        
        .timeline-item {
            position: relative;
            padding-bottom: 30px;
        }
        
        .timeline-item:last-child {
            padding-bottom: 0;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -35px;
            top: 8px;
            bottom: -22px;
            width: 2px;
            background: var(--border);
        }
        
        .timeline-item:last-child::before {
            display: none;
        }
        
        .timeline-icon {
            position: absolute;
            left: -47px;
            top: 0;
            width: 40px;
            height: 40px;
            background: white;
            border: 2px solid var(--border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        
        .timeline-content {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s ease;
        }
        
        .timeline-content:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .timeline-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
        }
        
        .timeline-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark);
            margin: 0;
        }
        
        .timeline-time {
            font-size: 13px;
            color: var(--secondary);
        }
        
        .timeline-description {
            font-size: 14px;
            color: var(--secondary);
            margin-bottom: 12px;
        }
        
        .timeline-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-create {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-update {
            background: #fef3c7;
            color: #92400e;
        }
        
        .badge-delete {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .data-diff {
            background: #f8fafc;
            border-radius: 8px;
            padding: 12px;
            margin-top: 12px;
            font-size: 13px;
        }
        
        .data-diff-row {
            display: flex;
            padding: 4px 0;
            border-bottom: 1px solid var(--border);
        }
        
        .data-diff-row:last-child {
            border-bottom: none;
        }
        
        .data-diff-label {
            font-weight: 600;
            width: 120px;
            color: var(--dark);
        }
        
        .data-diff-old {
            color: #ef4444;
            text-decoration: line-through;
            margin-right: 8px;
        }
        
        .data-diff-new {
            color: #10b981;
            font-weight: 600;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 64px;
            color: var(--secondary);
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            font-size: 20px;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .empty-state p {
            color: var(--secondary);
        }
        
        .pagination {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 8px;
        }
        
        .pagination a {
            padding: 8px 16px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .pagination a:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .pagination a.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Toko Elektronik</h2>
            <p>Admin Dashboard</p>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
            <li><a href="admin.php"><i class="fas fa-box"></i><span>Produk</span></a></li>
            <li>
                <a href="notifikasi.php" class="active">
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi</span>
                    <?php if ($notificationCount > 0): ?>
                        <span class="notification-badge"><?php echo $notificationCount > 99 ? '99+' : $notificationCount; ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1><i class="fas fa-bell"></i> Notifikasi & History CRUD</h1>
                <p>Riwayat semua aktivitas Create, Read, Update, Delete pada sistem</p>
            </div>

            <!-- Stats Cards -->
            <div class="dashboard-cards" style="margin-bottom: 32px;">
                <div class="stat-card">
                    <div class="card-icon success">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <h3>Total Create</h3>
                    <div class="number">
                        <?php 
                        $createCount = $conn->query("SELECT COUNT(*) as count FROM crud_history WHERE action_type = 'CREATE'")->fetch_assoc()['count'];
                        echo $createCount;
                        ?>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="card-icon warning">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h3>Total Update</h3>
                    <div class="number">
                        <?php 
                        $updateCount = $conn->query("SELECT COUNT(*) as count FROM crud_history WHERE action_type = 'UPDATE'")->fetch_assoc()['count'];
                        echo $updateCount;
                        ?>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="card-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white;">
                        <i class="fas fa-trash-alt"></i>
                    </div>
                    <h3>Total Delete</h3>
                    <div class="number">
                        <?php 
                        $deleteCount = $conn->query("SELECT COUNT(*) as count FROM crud_history WHERE action_type = 'DELETE'")->fetch_assoc()['count'];
                        echo $deleteCount;
                        ?>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="card-icon primary">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>Total Aktivitas</h3>
                    <div class="number"><?php echo $totalRecords; ?></div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="table-container">
                <div class="table-header">
                    <h2>Timeline Aktivitas</h2>
                </div>
                
                <div style="padding: 30px;">
                    <?php if (empty($history)): ?>
                        <div class="empty-state">
                            <i class="fas fa-clipboard-list"></i>
                            <h3>Belum Ada Aktivitas</h3>
                            <p>Semua aktivitas CRUD akan ditampilkan di sini</p>
                        </div>
                    <?php else: ?>
                        <div class="timeline">
                            <?php foreach ($history as $item): ?>
                                <div class="timeline-item">
                                    <div class="timeline-icon">
                                        <?php echo getActionIcon($item['action_type']); ?>
                                    </div>
                                    
                                    <div class="timeline-content">
                                        <div class="timeline-header">
                                            <div>
                                                <h3 class="timeline-title"><?php echo htmlspecialchars($item['description']); ?></h3>
                                                <span class="timeline-badge badge-<?php echo strtolower($item['action_type']); ?>">
                                                    <?php echo $item['action_type']; ?>
                                                </span>
                                            </div>
                                            <div class="timeline-time">
                                                <i class="fas fa-clock"></i> <?php echo timeAgo($item['created_at']); ?>
                                            </div>
                                        </div>
                                        
                                        <?php if ($item['action_type'] == 'UPDATE' && $item['old_data'] && $item['new_data']): ?>
                                            <?php 
                                            $oldData = json_decode($item['old_data'], true);
                                            $newData = json_decode($item['new_data'], true);
                                            ?>
                                            <div class="data-diff">
                                                <strong><i class="fas fa-exchange-alt"></i> Perubahan Data:</strong>
                                                <?php foreach ($newData as $key => $newValue): ?>
                                                    <?php if (isset($oldData[$key]) && $oldData[$key] != $newValue && $key != 'updated_at'): ?>
                                                        <div class="data-diff-row">
                                                            <div class="data-diff-label"><?php echo ucfirst($key); ?>:</div>
                                                            <div>
                                                                <span class="data-diff-old"><?php echo htmlspecialchars($oldData[$key]); ?></span>
                                                                <i class="fas fa-arrow-right" style="color: var(--secondary);"></i>
                                                                <span class="data-diff-new"><?php echo htmlspecialchars($newValue); ?></span>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php elseif ($item['action_type'] == 'CREATE' && $item['new_data']): ?>
                                            <?php $newData = json_decode($item['new_data'], true); ?>
                                            <div class="timeline-description">
                                                <i class="fas fa-info-circle"></i>
                                                Data baru ditambahkan dengan ID: <strong><?php echo $newData['id']; ?></strong>
                                            </div>
                                        <?php elseif ($item['action_type'] == 'DELETE' && $item['old_data']): ?>
                                            <?php $oldData = json_decode($item['old_data'], true); ?>
                                            <div class="timeline-description">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                Data dengan ID <strong><?php echo $oldData['id']; ?></strong> telah dihapus secara permanen
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div style="margin-top: 12px; font-size: 12px; color: var(--secondary);">
                                            <i class="fas fa-calendar"></i> <?php echo date('d F Y, H:i:s', strtotime($item['created_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                            <div class="pagination">
                                <?php if ($page > 1): ?>
                                    <a href="?page=<?php echo $page - 1; ?>">
                                        <i class="fas fa-chevron-left"></i> Prev
                                    </a>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <?php if ($i == $page || $i == 1 || $i == $totalPages || ($i >= $page - 1 && $i <= $page + 1)): ?>
                                        <a href="?page=<?php echo $i; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    <?php elseif ($i == $page - 2 || $i == $page + 2): ?>
                                        <span>...</span>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                
                                <?php if ($page < $totalPages): ?>
                                    <a href="?page=<?php echo $page + 1; ?>">
                                        Next <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
