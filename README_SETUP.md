# 💰 Saldo Santri App - Setup Guide

## Cara Install & Setup (XAMPP)

### 1. Setup Database (SUDAH AUTO IMPORT!)
Database sudah otomatis di-import ke phpMyAdmin XAMPP kamu dengan:
- ✅ Database: **saldo_app**
- ✅ 5 Tabel: users, santri, saldo, transaksi, riwayat_transaksi
- ✅ Data dummy: 2 admin + 5 santri

### 2. Jalankan Server
```bash
php spark serve
```

### 3. Buka Browser
Ketik: `http://localhost:8080`

### 4. Login
- **Username**: admin
- **Password**: password123

## Fitur Lengkap

### ✅ Kelola Santri
- **Tambah Santri** - Tambah santri baru dengan NIS, nama, kelas
- **Edit Santri** - Edit nama dan kelas santri
- **Hapus Santri** - Hapus data santri (dengan konfirmasi)

### ✅ Transaksi Saldo
- **Jajan** - Santri bisa jajan, saldo berkurang (BISA MINUS/HUTANG!)
- **Top Up** - Isi saldo santri
- **Riwayat** - Semua transaksi tersimpan di database

### ✅ Fitur Khusus
- **Saldo Minus** - Jika santri jajan lebih dari saldo, akan minus (hutang)
- **Warna Merah** - Saldo minus ditampilkan dengan warna merah
- **Warna Hijau** - Saldo positif ditampilkan dengan warna hijau

## Contoh Kasus

**Santri A punya saldo Rp 10.000**
- Jajan Rp 15.000
- Saldo jadi: **-Rp 5.000** (MINUS/HUTANG) ❌ Warna Merah
- Top up Rp 20.000
- Saldo jadi: **Rp 15.000** ✅ Warna Hijau

## Database Structure

**users** - Admin/Pengurus
**santri** - Data santri (NIS, nama, kelas)
**saldo** - Saldo per santri (foreign key ke santri)
**transaksi** - Transaksi jajan/topup (foreign key ke santri)
**riwayat_transaksi** - History lengkap (foreign key ke santri & transaksi)

Selamat menggunakan! 🚀

## Fitur

✅ Register dengan password encryption (bcrypt)
✅ Login dengan validasi
✅ Dashboard dengan tampilan elegan
✅ Tambah saldo
✅ Tarik saldo
✅ Riwayat transaksi
✅ Responsive design

## Struktur Database

**Table: users**
- id (PK)
- username (unique)
- email (unique)
- password (encrypted)
- created_at
- updated_at

**Table: saldo**
- id (PK)
- user_id (FK)
- amount
- type (credit/debit)
- description
- created_at
- updated_at

## Security

- Password di-encrypt menggunakan `password_hash()` dengan algoritma bcrypt
- CSRF protection aktif
- SQL injection protection via Query Builder
- XSS protection via `esc()` helper

Selamat coding! 🚀
