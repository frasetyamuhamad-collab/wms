# PRD - Warehouse Management System (WMS)

## Vibe Coding Version

### Product Overview

Warehouse Management System (WMS) adalah aplikasi berbasis web untuk mengelola aktivitas pergudangan yang mencakup pencatatan barang masuk, barang keluar, monitoring stok, serta proses approval oleh Supervisor Gudang.

Target pengguna:

* Super Admin
* Admin Gudang
* Supervisor Gudang

---

# PHASE 1 - UI & AUTHENTICATION

## Halaman Login

### Tujuan

Memastikan hanya pengguna yang memiliki akun dapat mengakses sistem.

### Komponen

* Logo Perusahaan
* Input Username
* Input Password
* Checkbox Remember Me
* Tombol Login
* Link Lupa Password

### Validasi

* Username wajib diisi
* Password wajib diisi
* Menampilkan pesan error jika login gagal

---

# Sidebar Menu

## Super Admin

* Dashboard
* Master Barang
* Kategori Barang
* Supplier
* Barang Masuk
* Barang Keluar
* Approval
* Monitoring Stok
* Laporan
* Manajemen User
* Audit Log
* Pengaturan

---

## Admin Gudang

* Dashboard
* Barang Masuk
* Barang Keluar
* Monitoring Stok
* Riwayat Transaksi

---

## Supervisor Gudang

* Dashboard
* Approval Barang Masuk
* Approval Barang Keluar
* Monitoring Stok
* Laporan

---

# Dashboard

## Widget

### Card Summary

* Total Barang
* Total Stok
* Barang Masuk Hari Ini
* Barang Keluar Hari Ini
* Pending Approval

### Chart

* Barang Masuk Bulanan
* Barang Keluar Bulanan

### Table

Transaksi Terbaru

Kolom:

* Nomor Transaksi
* Jenis Transaksi
* Barang
* Qty
* Status
* Tanggal

---

# PHASE 2 - MASTER DATA

## Modul Master Barang

### List Barang

Kolom:

* Kode Barang
* Nama Barang
* Kategori
* Satuan
* Lokasi Rak
* Minimum Stok
* Stok Saat Ini
* Status

Action:

* Detail
* Edit
* Delete

---

## Form Tambah Barang

Field:

* Kode Barang
* Nama Barang
* Kategori
* Satuan
* Lokasi Rak
* Minimum Stok

Button:

* Simpan
* Batal

---

## Modul Kategori

CRUD Kategori Barang

Field:

* Nama Kategori
* Deskripsi

---

## Modul Supplier

CRUD Supplier

Field:

* Nama Supplier
* Alamat
* PIC
* Nomor Telepon
* Email

---

# PHASE 3 - TRANSAKSI BARANG MASUK

## Halaman Daftar Barang Masuk

Filter:

* Tanggal
* Supplier
* Status

Button:

* Tambah Barang Masuk

---

## Form Barang Masuk

Field Header

* Nomor Transaksi (Auto Generate)
* Tanggal
* Supplier

Detail Barang

* Barang
* Qty
* Harga (Opsional)
* Keterangan

Attachment

* Upload Surat Jalan
* Upload Invoice

Status

* Draft
* Submitted
* Approved
* Rejected

Workflow

Admin Gudang
→ Input Barang Masuk
→ Submit
→ SPV Gudang Approval
→ Sistem Menambah Stok

---

# PHASE 4 - TRANSAKSI BARANG KELUAR

## Halaman Daftar Barang Keluar

Filter:

* Tanggal
* Barang
* Status

Button:

* Tambah Barang Keluar

---

## Form Barang Keluar

Field:

* Nomor Transaksi
* Tanggal
* Barang
* Qty
* Tujuan Pengeluaran
* Keterangan

Validasi

* Qty tidak boleh melebihi stok tersedia

Workflow

Admin Gudang
→ Input Barang Keluar
→ Submit
→ SPV Approval
→ Sistem Mengurangi Stok

---

# PHASE 5 - APPROVAL

## Approval Barang Masuk

Table

* Nomor Transaksi
* Supplier
* Qty
* Status

Action

* View
* Approve
* Reject

---

## Approval Barang Keluar

Table

* Nomor Transaksi
* Barang
* Qty
* Status

Action

* View
* Approve
* Reject

---

# PHASE 6 - MONITORING STOK

## Dashboard Stok

Table

* Kode Barang
* Nama Barang
* Stok Saat Ini
* Minimum Stok
* Status

Status:

* Aman
* Menipis
* Habis

Color Indicator:

* Hijau
* Kuning
* Merah

---

# PHASE 7 - LAPORAN

## Laporan Barang Masuk

Filter:

* Periode
* Supplier

Export:

* PDF
* Excel

---

## Laporan Barang Keluar

Filter:

* Periode
* Barang

Export:

* PDF
* Excel

---

## Laporan Stok

Filter:

* Periode

Export:

* PDF
* Excel

---

# PHASE 8 - USER MANAGEMENT

Role:

### Super Admin

Akses penuh

### Admin Gudang

Input transaksi

### SPV Gudang

Approval transaksi

---

# DATABASE TABLES

users

* id
* name
* username
* email
* password
* role_id

roles

* id
* role_name

categories

* id
* name

suppliers

* id
* name
* address
* phone
* email

items

* id
* item_code
* item_name
* category_id
* unit
* rack_location
* minimum_stock
* current_stock

stock_ins

* id
* transaction_number
* supplier_id
* transaction_date
* status
* created_by
* approved_by

stock_in_details

* id
* stock_in_id
* item_id
* qty

stock_outs

* id
* transaction_number
* transaction_date
* status
* created_by
* approved_by

stock_out_details

* id
* stock_out_id
* item_id
* qty

approval_logs

* id
* transaction_type
* transaction_id
* approver_id
* status
* notes

---

# TECH STACK

Backend:

* Laravel 12
* PHP 8.4

Frontend:

* Blade
* Bootstrap 5

Database:

* PostgreSQL

Authentication:

* Laravel Breeze

Permission:

* Spatie Laravel Permission

Export:

* Laravel Excel
* DomPDF

---

# AI CODING INSTRUCTION

Buat aplikasi Warehouse Management System menggunakan Laravel 12.

Prioritas pengerjaan:

1. Generate seluruh UI terlebih dahulu.
2. Generate authentication dan role permission.
3. Generate database migration.
4. Generate CRUD Master Data.
5. Generate transaksi barang masuk.
6. Generate transaksi barang keluar.
7. Generate approval workflow.
8. Generate laporan.
9. Generate audit log.

Gunakan arsitektur:

* Service Layer
* Repository Pattern
* Form Request Validation
* Policy Authorization
* Bootstrap 5 Admin Dashboard

Pastikan seluruh halaman responsive desktop dan mobile.
