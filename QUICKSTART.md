# 🚀 QUICK START GUIDE

## Cara Cepat Menjalankan Aplikasi

### 1️⃣ Pastikan XAMPP Running
- Buka XAMPP Control Panel
- Klik **Start** pada Apache
- Tunggu hingga status menjadi hijau

### 2️⃣ Akses Aplikasi
Buka browser dan ketik salah satu URL:

```
http://localhost/electronic_dashboard/toko_elektronik/
```

Atau langsung ke dashboard:
```
http://localhost/electronic_dashboard/toko_elektronik/dashboard.php
```

### 3️⃣ Menu Navigasi
- 🏠 **Dashboard** - Lihat statistik dan grafik
- 📦 **Produk** - Kelola data produk (CRUD)

---

## 📝 Testing Fitur CRUD

### Tambah Produk Baru
1. Klik menu **Produk**
2. Klik tombol **Tambah Produk**
3. Isi form:
   ```
   Thumbnail: https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400
   Kategori: Iphone
   Produk: iPhone 14 Pro Max
   Harga: 18000000
   Stok: 20
   Deskripsi: iPhone 14 Pro Max dengan chip A16 Bionic
   ```
4. Klik **Simpan**

### Edit Produk
1. Klik tombol **Edit** pada produk
2. Ubah data (misal: ubah harga atau stok)
3. Klik **Simpan**

### Hapus Produk
1. Klik tombol **Hapus** pada produk
2. Konfirmasi penghapusan
3. Produk terhapus

---

## 🎯 Fitur Dashboard

### Yang Bisa Dilihat:
✅ Statistik: Total Produk, Stok, Nilai Inventori, Kategori
✅ Grafik Bar: Produk per Kategori
✅ Grafik Pie: Distribusi Kategori
✅ Galeri Produk dengan gambar
✅ Video Tutorial
✅ Audio Player
✅ Tabel Top 5 Produk Termahal
✅ Alert Stok Rendah

---

## 💡 Tips

### Data Dummy
- Data saat ini di SESSION (sementara)
- Data hilang jika tutup browser/session habis
- Untuk data permanen → gunakan database

### Gambar Produk
Gunakan URL gambar online gratis:
- Unsplash: `https://images.unsplash.com/photo-...`
- Placeholder: `https://via.placeholder.com/400`

### Sample URLs Gambar:
```
iPhone: https://images.unsplash.com/photo-1632661674596-df8be070a5c5?w=400
Samsung: https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=400
Xiaomi: https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=400
Laptop: https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400
Headphone: https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400
Smartwatch: https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400
Camera: https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=400
Tablet: https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400
```

---

## ⚡ Shortcut

### Direct Links:
- **Login Page**: `http://localhost/electronic_dashboard/toko_elektronik/login.php`
- **Dashboard**: `http://localhost/electronic_dashboard/toko_elektronik/dashboard.php`
- **Produk**: `http://localhost/electronic_dashboard/toko_elektronik/admin.php`

---

## 🆘 Masalah Umum

### Halaman 404 Not Found
**Cek:**
- Apache di XAMPP sudah running?
- Folder benar di `C:\xampp\htdocs\electronic_dashboard\toko_elektronik\`?
- URL ketik dengan benar?

### Chart tidak muncul
**Solusi:**
- Pastikan internet aktif (Chart.js butuh koneksi)
- Refresh halaman (Ctrl + F5)

### Data hilang
**Normal:**
- Data dummy di SESSION
- Hilang saat session habis
- Bukan bug, ini by design

---

## 🎓 Next Steps

### Kalau Sudah Puas dengan Testing:

1. **Import Database**
   - Buka phpMyAdmin
   - Import file `data.sql`

2. **Buat Koneksi**
   - Buat file `config.php`
   - Setup koneksi database

3. **Update Code**
   - Ganti SESSION dengan database query
   - Test CRUD dengan database real

4. **Production Ready!**
   - Deploy ke hosting
   - Setup keamanan
   - Backup database

---

## 📞 Support

Butuh bantuan? Cek file dokumentasi:
- **README.md** - Dokumentasi lengkap
- **INFO.md** - Detail teknis

---

## ✅ Checklist Testing

Pastikan semua fitur berjalan:
- [ ] Dashboard terbuka dengan benar
- [ ] Menu navigasi berfungsi
- [ ] Statistik muncul (4 cards)
- [ ] Bar chart muncul
- [ ] Pie chart muncul
- [ ] Galeri produk muncul
- [ ] Video player muncul
- [ ] Audio player muncul
- [ ] Bisa tambah produk baru
- [ ] Bisa edit produk
- [ ] Bisa hapus produk
- [ ] Modal form berfungsi
- [ ] Alert muncul setelah aksi
- [ ] Responsive di mobile

---

**🎉 Selamat Mencoba!**

Aplikasi siap digunakan untuk testing dan development.
Database bisa disetup kapan saja tanpa mengubah banyak code! 🚀
