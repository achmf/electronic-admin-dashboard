// Open modal for adding product
function openModal() {
    document.getElementById('productModal').style.display = 'block';
    document.getElementById('modalTitle').textContent = 'Tambah Produk';
    document.getElementById('formAction').value = 'add';
    document.getElementById('productId').value = '';
    
    // Clear form
    document.getElementById('thumbnail').value = '';
    document.getElementById('kategori').value = '';
    document.getElementById('produk').value = '';
    document.getElementById('harga').value = '';
}

// Edit product with confirmation
function editProduct(product) {
    showConfirmDialog(
        'Konfirmasi Edit',
        'Apakah Anda yakin ingin mengedit produk ini?<br><strong>' + product.produk + '</strong>',
        'warning',
        function() {
            // User confirmed
            document.getElementById('productModal').style.display = 'block';
            document.getElementById('modalTitle').textContent = 'Edit Produk';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('productId').value = product.id;
            
            // Fill form with product data
            document.getElementById('thumbnail').value = product.thumbnail;
            document.getElementById('kategori').value = product.kategori;
            document.getElementById('produk').value = product.produk;
            document.getElementById('harga').value = product.harga;
        }
    );
}

// Close modal
function closeModal() {
    document.getElementById('productModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('productModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.animation = 'fadeOut 0.3s';
            setTimeout(function() {
                alert.style.display = 'none';
            }, 300);
        }, 5000);
    });
});

// Add fadeOut animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
`;
document.head.appendChild(style);

// Format currency input
document.getElementById('harga').addEventListener('input', function(e) {
    // Remove non-numeric characters
    let value = e.target.value.replace(/\D/g, '');
    e.target.value = value;
});

// Preview thumbnail
document.getElementById('thumbnail').addEventListener('input', function(e) {
    // You can add image preview functionality here if needed
    console.log('Thumbnail URL:', e.target.value);
});

// Custom Confirmation Dialog
function showConfirmDialog(title, message, type, onConfirm, onCancel) {
    // Create overlay
    const overlay = document.createElement('div');
    overlay.className = 'confirm-overlay';
    overlay.id = 'confirmOverlay';
    
    // Create dialog
    const dialog = document.createElement('div');
    dialog.className = 'confirm-dialog';
    
    // Icon based on type
    let icon = '';
    let iconColor = '';
    switch(type) {
        case 'danger':
            icon = 'fa-trash-alt';
            iconColor = '#ef4444';
            break;
        case 'warning':
            icon = 'fa-exclamation-triangle';
            iconColor = '#f59e0b';
            break;
        case 'success':
            icon = 'fa-check-circle';
            iconColor = '#10b981';
            break;
        default:
            icon = 'fa-question-circle';
            iconColor = '#2563eb';
    }
    
    dialog.innerHTML = `
        <div class="confirm-header">
            <i class="fas ${icon}" style="color: ${iconColor};"></i>
        </div>
        <div class="confirm-body">
            <h3>${title}</h3>
            <p>${message}</p>
        </div>
        <div class="confirm-footer">
            <button class="btn btn-secondary" onclick="closeConfirmDialog()">
                <i class="fas fa-times"></i> Batal
            </button>
            <button class="btn btn-primary" id="confirmBtn">
                <i class="fas fa-check"></i> Ya, Lanjutkan
            </button>
        </div>
    `;
    
    overlay.appendChild(dialog);
    document.body.appendChild(overlay);
    
    // Add click event to confirm button
    document.getElementById('confirmBtn').addEventListener('click', function() {
        closeConfirmDialog();
        if (onConfirm) onConfirm();
    });
    
    // Add click event to overlay (close on click outside)
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            closeConfirmDialog();
            if (onCancel) onCancel();
        }
    });
    
    // Show with animation
    setTimeout(() => {
        overlay.classList.add('show');
    }, 10);
}

function closeConfirmDialog() {
    const overlay = document.getElementById('confirmOverlay');
    if (overlay) {
        overlay.classList.remove('show');
        setTimeout(() => {
            overlay.remove();
        }, 300);
    }
}

// Intercept form submit for confirmation
document.addEventListener('DOMContentLoaded', function() {
    const productForm = document.getElementById('productForm');
    if (productForm) {
        productForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const action = document.getElementById('formAction').value;
            const produkName = document.getElementById('produk').value;
            
            let title = '';
            let message = '';
            
            if (action === 'add') {
                title = 'Konfirmasi Tambah Produk';
                message = 'Apakah Anda yakin ingin menambahkan produk baru?<br><strong>' + produkName + '</strong>';
            } else {
                title = 'Konfirmasi Update Produk';
                message = 'Apakah Anda yakin ingin menyimpan perubahan?<br><strong>' + produkName + '</strong>';
            }
            
            showConfirmDialog(
                title,
                message,
                'success',
                function() {
                    // User confirmed, submit the form
                    productForm.submit();
                }
            );
        });
    }
});

// Delete product with confirmation
function deleteProduct(id, productName, event) {
    event.preventDefault();
    
    showConfirmDialog(
        'Konfirmasi Hapus Produk',
        'Apakah Anda yakin ingin menghapus produk ini?<br><strong>' + productName + '</strong><br><br><span style="color: #ef4444;">Tindakan ini tidak dapat dibatalkan!</span>',
        'danger',
        function() {
            // User confirmed, proceed with deletion
            window.location.href = 'admin.php?action=delete&id=' + id;
        }
    );
    
    return false;
}
