<?php
session_start();
require_once 'config.php';
require_once 'crud_logger.php';

// Get notification count
$notificationCount = getUnreadNotificationCount($conn);

// Get all products from database
$sql = "SELECT * FROM produk ORDER BY created_at DESC";
$result = $conn->query($sql);
$products = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Calculate statistics
$totalProducts = count($products);
$totalValue = 0;
$categories = [];

foreach ($products as $product) {
    $totalValue += $product['harga'];

    if (!isset($categories[$product['kategori']])) {
        $categories[$product['kategori']] = 0;
    }
    $categories[$product['kategori']]++;
}

// Prepare data for chart
$categoryLabels = array_keys($categories);
$categoryData = array_values($categories);

// Get top 5 most expensive products
$sql = "SELECT * FROM produk ORDER BY harga DESC LIMIT 5";
$result = $conn->query($sql);
$topExpensive = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $topExpensive[] = $row;
    }
}


?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Elektronik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Toko Elektronik</h2>
            <p>Admin Dashboard</p>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
            <li><a href="admin.php"><i class="fas fa-box"></i><span>Produk</span></a></li>
            <li>
                <a href="notifikasi.php">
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
                <h1>Dashboard</h1>
                <p>Selamat datang di Dashboard Admin Toko Elektronik</p>
            </div>

            <!-- Dashboard Cards -->
            <div class="dashboard-cards">
                <div class="stat-card">
                    <div class="card-icon primary">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3>Total Produk</h3>
                    <div class="number"><?php echo $totalProducts; ?></div>
                </div>

                <div class="stat-card">
                    <div class="card-icon accent">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Total Nilai Produk</h3>
                    <div class="number" style="font-size: 16px;">Rp <?php echo number_format($totalValue, 0, ',', '.'); ?></div>
                </div>

                <div class="stat-card">
                    <div class="card-icon warning">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3>Kategori</h3>
                    <div class="number"><?php echo count($categories); ?></div>
                </div>
            </div>

            <!-- Charts Section -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                <!-- Bar Chart -->
                <div class="chart-container">
                    <h2>Produk per Kategori</h2>
                    <canvas id="categoryChart"></canvas>
                </div>

                <!-- Pie Chart -->
                <div class="chart-container">
                    <h2>Distribusi Kategori</h2>
                    <canvas id="pieChart"></canvas>
                </div>
            </div>

            <!-- Products Gallery -->
            <div class="table-container" style="margin-bottom: 30px;">
                <div class="table-header">
                    <h2>Galeri Produk</h2>
                </div>
                <div class="product-gallery">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <img src="<?php echo htmlspecialchars($product['thumbnail']); ?>"
                                alt="<?php echo htmlspecialchars($product['produk']); ?>"
                                onerror="this.src='https://via.placeholder.com/250x200'">
                            <div class="product-card-body">
                                <div class="product-category">
                                    <?php echo htmlspecialchars($product['kategori']); ?>
                                </div>
                                <h3><?php echo htmlspecialchars($product['produk']); ?></h3>
                                <div class="product-card-footer">
                                    <span class="product-price">
                                        Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Top Products Table -->
            <div class="table-container" style="margin-bottom: 30px;">
                <div class="table-header">
                    <h2>Top 5 Produk Termahal</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Ranking</th>
                                <th>Thumbnail</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topExpensive as $index => $product): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">
                                            #<?php echo $index + 1; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <img src="<?php echo htmlspecialchars($product['thumbnail']); ?>"
                                            alt="<?php echo htmlspecialchars($product['produk']); ?>"
                                            class="product-thumbnail"
                                            onerror="this.src='https://via.placeholder.com/60'">
                                    </td>
                                    <td><?php echo htmlspecialchars($product['produk']); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($product['kategori']); ?></span></td>
                                    <td class="price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Category Bar Chart
        const ctxBar = document.getElementById('categoryChart').getContext('2d');
        const categoryChart = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($categoryLabels); ?>,
                datasets: [{
                    label: 'Jumlah Produk',
                    data: <?php echo json_encode($categoryData); ?>,
                    backgroundColor: 'rgba(37, 99, 235, 0.8)',
                    borderColor: 'rgba(37, 99, 235, 1)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Pie Chart
        const ctxPie = document.getElementById('pieChart').getContext('2d');
        const pieChart = new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($categoryLabels); ?>,
                datasets: [{
                    data: <?php echo json_encode($categoryData); ?>,
                    backgroundColor: [
                        'rgba(37, 99, 235, 0.8)',
                        'rgba(100, 116, 139, 0.8)',
                        'rgba(14, 165, 233, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php $conn->close(); ?>