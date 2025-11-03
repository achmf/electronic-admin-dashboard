<?php
session_start();
require_once 'config.php';
require_once 'crud_logger.php';

$message = '';
$messageType = '';

// Get notification count
$notificationCount = getUnreadNotificationCount($conn);

// CREATE - Add new product
if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $thumbnail = $conn->real_escape_string($_POST['thumbnail']);
    $kategori = $conn->real_escape_string($_POST['kategori']);
    $produk = $conn->real_escape_string($_POST['produk']);
    $harga = (float)$_POST['harga'];
    
    $sql = "INSERT INTO produk (thumbnail, kategori, produk, harga) 
            VALUES ('$thumbnail', '$kategori', '$produk', $harga)";
    
    if ($conn->query($sql) === TRUE) {
        $newId = $conn->insert_id;
        
        // Log CRUD activity
        $newData = [
            'id' => $newId,
            'thumbnail' => $thumbnail,
            'kategori' => $kategori,
            'produk' => $produk,
            'harga' => $harga
        ];
        logCrudActivity($conn, 'CREATE', 'produk', $newId, "Menambahkan produk: $produk", null, $newData);
        
        $message = 'Produk berhasil ditambahkan!';
        $messageType = 'success';
        header('Location: admin.php?success=1');
        exit();
    } else {
        $message = 'Error: ' . $conn->error;
        $messageType = 'danger';
    }
}

// UPDATE - Edit product
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = (int)$_POST['id'];
    
    // Get old data first
    $oldDataResult = $conn->query("SELECT * FROM produk WHERE id = $id");
    $oldData = $oldDataResult ? $oldDataResult->fetch_assoc() : null;
    
    $thumbnail = $conn->real_escape_string($_POST['thumbnail']);
    $kategori = $conn->real_escape_string($_POST['kategori']);
    $produk = $conn->real_escape_string($_POST['produk']);
    $harga = (float)$_POST['harga'];
    
    $sql = "UPDATE produk SET 
            thumbnail = '$thumbnail',
            kategori = '$kategori',
            produk = '$produk',
            harga = $harga,
            updated_at = CURRENT_TIMESTAMP
            WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        // Log CRUD activity
        $newData = [
            'id' => $id,
            'thumbnail' => $thumbnail,
            'kategori' => $kategori,
            'produk' => $produk,
            'harga' => $harga
        ];
        logCrudActivity($conn, 'UPDATE', 'produk', $id, "Mengupdate produk: $produk", $oldData, $newData);
        
        $message = 'Produk berhasil diupdate!';
        $messageType = 'success';
        header('Location: admin.php?success=2');
        exit();
    } else {
        $message = 'Error: ' . $conn->error;
        $messageType = 'danger';
    }
}

// DELETE - Remove product
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Get product data before deleting
    $productResult = $conn->query("SELECT * FROM produk WHERE id = $id");
    $productData = $productResult ? $productResult->fetch_assoc() : null;
    
    $sql = "DELETE FROM produk WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        // Log CRUD activity
        if ($productData) {
            logCrudActivity($conn, 'DELETE', 'produk', $id, "Menghapus produk: " . $productData['produk'], $productData, null);
        }
        
        header('Location: admin.php?success=3');
        exit();
    } else {
        header('Location: admin.php?error=1');
        exit();
    }
}

// Success messages
if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 1:
            $message = 'Produk berhasil ditambahkan!';
            $messageType = 'success';
            break;
        case 2:
            $message = 'Produk berhasil diupdate!';
            $messageType = 'success';
            break;
        case 3:
            $message = 'Produk berhasil dihapus!';
            $messageType = 'success';
            break;
    }
}

// Error messages
if (isset($_GET['error'])) {
    $message = 'Terjadi kesalahan saat memproses data!';
    $messageType = 'danger';
}

// READ - Get all products from database
$sql = "SELECT * FROM produk ORDER BY created_at DESC";
$result = $conn->query($sql);
$products = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Toko Elektronik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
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
            <li><a href="admin.php" class="active"><i class="fas fa-box"></i><span>Produk</span></a></li>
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
                <h1>Kelola Produk</h1>
                <p>Tambah, edit, dan hapus produk elektronik</p>
            </div>

            <!-- Alert Messages -->
            <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $messageType == 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Products Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2>Daftar Produk (<?php echo count($products); ?>)</h2>
                    <button class="btn btn-primary" onclick="openModal()">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 60px;">ID</th>
                                <th style="width: 80px;">Thumbnail</th>
                                <th style="width: 120px;">Kategori</th>
                                <th>Produk</th>
                                <th style="width: 150px;">Harga</th>
                                <th style="width: 200px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div style="padding: 40px 0;">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3" style="display: block; margin-bottom: 16px;"></i>
                                        <p class="text-muted" style="margin: 0;">Belum ada produk. Klik "Tambah Produk" untuk menambahkan.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo $product['id']; ?></td>
                                    <td>
                                        <img src="<?php echo htmlspecialchars($product['thumbnail']); ?>" 
                                             alt="<?php echo htmlspecialchars($product['produk']); ?>" 
                                             class="product-thumbnail"
                                             onerror="this.src='https://via.placeholder.com/60x60?text=No+Image'">
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?php echo htmlspecialchars($product['kategori']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($product['produk']); ?></strong>
                                    </td>
                                    <td class="price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" 
                                                onclick='editProduct(<?php echo json_encode($product, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                                                title="Edit Produk">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm"
                                                onclick="deleteProduct(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['produk'], ENT_QUOTES); ?>', event)"
                                                title="Hapus Produk">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Add/Edit Product -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Produk</h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form method="POST" action="admin.php" id="productForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="productId">
                    
                    <div class="form-group">
                        <label for="thumbnail">Thumbnail URL <span style="color: var(--danger);">*</span></label>
                        <input type="url" name="thumbnail" id="thumbnail" class="form-control" required 
                               placeholder="https://example.com/image.jpg">
                        <small class="text-muted">Gunakan URL gambar yang valid (https://...)</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="kategori">Kategori <span style="color: var(--danger);">*</span></label>
                        <select name="kategori" id="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Iphone">iPhone</option>
                            <option value="Samsung">Samsung</option>
                            <option value="Xiaomi">Xiaomi</option>
                            <option value="Oppo">Oppo</option>
                            <option value="Vivo">Vivo</option>
                            <option value="Realme">Realme</option>
                            <option value="Asus">Asus</option>
                            <option value="Lenovo">Lenovo</option>
                            <option value="Aksesoris">Aksesoris</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="produk">Nama Produk <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="produk" id="produk" class="form-control" required 
                               placeholder="Contoh: iPhone 14 Pro Max">
                    </div>
                    
                    <div class="form-group">
                        <label for="harga">Harga (Rp) <span style="color: var(--danger);">*</span></label>
                        <input type="number" name="harga" id="harga" class="form-control" required 
                               placeholder="12000000" min="0" step="1000">
                        <small class="text-muted">Masukkan harga tanpa titik atau koma</small>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/admin.js"></script>
    
    <!-- Auto hide alert after 5 seconds -->
    <script>
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>
<?php $conn->close(); ?>