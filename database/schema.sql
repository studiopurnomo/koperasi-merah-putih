-- Database: koperasi_merah_putih
-- Sistem Koperasi Merah Putih - Complete PostgreSQL Schema

-- Drop existing database if exists and create new one
-- DROP DATABASE IF EXISTS koperasi_merah_putih;
-- CREATE DATABASE koperasi_merah_putih;

-- Connect to the database
-- \c koperasi_merah_putih;

-- Create extensions
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- ===========================================
-- TABEL PENGGUNA & AUTENTIKASI
-- ===========================================

-- Tabel pengguna sistem
CREATE TABLE pengguna (
    id SERIAL PRIMARY KEY,
    nama_pengguna VARCHAR(255) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    kata_sandi_hash VARCHAR(255) NOT NULL,
    kunci_autentikasi VARCHAR(32) NOT NULL,
    token_reset_sandi VARCHAR(255),
    status SMALLINT DEFAULT 10,
    peran VARCHAR(50) DEFAULT 'anggota',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Trigger untuk update timestamp
CREATE OR REPLACE FUNCTION update_diperbarui_pada_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.diperbarui_pada = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language 'plpgsql';

CREATE TRIGGER update_pengguna_diperbarui_pada BEFORE UPDATE
    ON pengguna FOR EACH ROW EXECUTE FUNCTION update_diperbarui_pada_column();

-- ===========================================
-- TABEL ANGGOTA KOPERASI
-- ===========================================

-- Tabel data anggota koperasi
CREATE TABLE anggota (
    id SERIAL PRIMARY KEY,
    pengguna_id INTEGER REFERENCES pengguna(id) ON DELETE CASCADE,
    kode_anggota VARCHAR(20) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(255) NOT NULL,
    no_ktp VARCHAR(20) UNIQUE NOT NULL,
    telepon VARCHAR(15),
    alamat TEXT,
    tanggal_bergabung DATE DEFAULT CURRENT_DATE,
    status_anggota VARCHAR(20) DEFAULT 'aktif',
    nama_kontak_darurat VARCHAR(255),
    telepon_kontak_darurat VARCHAR(15),
    pekerjaan VARCHAR(255),
    penghasilan_bulanan DECIMAL(15,2),
    foto_profil VARCHAR(255),
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TRIGGER update_anggota_diperbarui_pada BEFORE UPDATE
    ON anggota FOR EACH ROW EXECUTE FUNCTION update_diperbarui_pada_column();

-- ===========================================
-- TABEL SISTEM SIMPANAN
-- ===========================================

-- Tabel jenis simpanan
CREATE TABLE jenis_simpanan (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    kode VARCHAR(10) UNIQUE NOT NULL,
    deskripsi TEXT,
    bunga_persen DECIMAL(5,2) DEFAULT 0,
    saldo_minimum DECIMAL(15,2) DEFAULT 0,
    batas_penarikan DECIMAL(15,2) DEFAULT 0,
    aktif BOOLEAN DEFAULT TRUE,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel rekening simpanan
CREATE TABLE rekening_simpanan (
    id SERIAL PRIMARY KEY,
    anggota_id INTEGER REFERENCES anggota(id) ON DELETE CASCADE,
    jenis_simpanan_id INTEGER REFERENCES jenis_simpanan(id),
    nomor_rekening VARCHAR(20) UNIQUE NOT NULL,
    saldo DECIMAL(15,2) DEFAULT 0,
    tanggal_transaksi_terakhir DATE,
    status_rekening VARCHAR(20) DEFAULT 'aktif',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TRIGGER update_rekening_simpanan_diperbarui_pada BEFORE UPDATE
    ON rekening_simpanan FOR EACH ROW EXECUTE FUNCTION update_diperbarui_pada_column();

-- Tabel transaksi simpanan
CREATE TABLE transaksi_simpanan (
    id SERIAL PRIMARY KEY,
    rekening_simpanan_id INTEGER REFERENCES rekening_simpanan(id) ON DELETE CASCADE,
    jenis_transaksi VARCHAR(20) NOT NULL CHECK (jenis_transaksi IN ('debit', 'kredit')),
    jumlah DECIMAL(15,2) NOT NULL CHECK (jumlah > 0),
    saldo_setelah DECIMAL(15,2) NOT NULL,
    keterangan TEXT,
    nomor_referensi VARCHAR(50),
    diproses_oleh INTEGER REFERENCES pengguna(id),
    tanggal_transaksi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===========================================
-- TABEL SISTEM PINJAMAN
-- ===========================================

-- Tabel jenis pinjaman
CREATE TABLE jenis_pinjaman (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    kode VARCHAR(10) UNIQUE NOT NULL,
    bunga_persen DECIMAL(5,2) NOT NULL,
    jumlah_maksimum DECIMAL(15,2),
    jangka_waktu_maksimum_bulan INTEGER,
    jangka_waktu_minimum_bulan INTEGER,
    biaya_admin_persen DECIMAL(5,2) DEFAULT 0,
    denda_persen DECIMAL(5,2) DEFAULT 0,
    deskripsi TEXT,
    aktif BOOLEAN DEFAULT TRUE,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel pinjaman
CREATE TABLE pinjaman (
    id SERIAL PRIMARY KEY,
    anggota_id INTEGER REFERENCES anggota(id) ON DELETE CASCADE,
    jenis_pinjaman_id INTEGER REFERENCES jenis_pinjaman(id),
    nomor_pinjaman VARCHAR(20) UNIQUE NOT NULL,
    jumlah_pokok DECIMAL(15,2) NOT NULL CHECK (jumlah_pokok > 0),
    bunga_persen DECIMAL(5,2) NOT NULL,
    jangka_waktu_bulan INTEGER NOT NULL CHECK (jangka_waktu_bulan > 0),
    angsuran_bulanan DECIMAL(15,2) NOT NULL,
    total_pinjaman DECIMAL(15,2) NOT NULL,
    sisa_pinjaman DECIMAL(15,2) NOT NULL,
    status_pinjaman VARCHAR(20) DEFAULT 'menunggu' CHECK (status_pinjaman IN ('menunggu', 'aktif', 'lunas', 'bermasalah')),
    tanggal_pencairan DATE,
    tanggal_jatuh_tempo DATE,
    disetujui_oleh INTEGER REFERENCES pengguna(id),
    tanggal_persetujuan TIMESTAMP,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TRIGGER update_pinjaman_diperbarui_pada BEFORE UPDATE
    ON pinjaman FOR EACH ROW EXECUTE FUNCTION update_diperbarui_pada_column();

-- Tabel cicilan pinjaman
CREATE TABLE cicilan_pinjaman (
    id SERIAL PRIMARY KEY,
    pinjaman_id INTEGER REFERENCES pinjaman(id) ON DELETE CASCADE,
    nomor_cicilan INTEGER NOT NULL,
    tanggal_jatuh_tempo DATE NOT NULL,
    jumlah_cicilan DECIMAL(15,2) NOT NULL CHECK (jumlah_cicilan > 0),
    pokok_cicilan DECIMAL(15,2) NOT NULL,
    bunga_cicilan DECIMAL(15,2) NOT NULL,
    denda_cicilan DECIMAL(15,2) DEFAULT 0,
    jumlah_dibayar DECIMAL(15,2) DEFAULT 0,
    tanggal_pembayaran DATE,
    status_cicilan VARCHAR(20) DEFAULT 'belum_bayar' CHECK (status_cicilan IN ('belum_bayar', 'dibayar', 'terlambat')),
    diproses_oleh INTEGER REFERENCES pengguna(id),
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===========================================
-- TABEL SISTEM POS (POINT OF SALE)
-- ===========================================

-- Tabel kategori produk
CREATE TABLE kategori_produk (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    kode VARCHAR(20) UNIQUE NOT NULL,
    deskripsi TEXT,
    aktif BOOLEAN DEFAULT TRUE,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel produk untuk POS
CREATE TABLE produk (
    id SERIAL PRIMARY KEY,
    kategori_id INTEGER REFERENCES kategori_produk(id),
    nama VARCHAR(255) NOT NULL,
    kode VARCHAR(50) UNIQUE NOT NULL,
    barcode VARCHAR(100),
    deskripsi TEXT,
    satuan VARCHAR(20) DEFAULT 'pcs',
    harga_beli DECIMAL(15,2) NOT NULL CHECK (harga_beli >= 0),
    harga_jual DECIMAL(15,2) NOT NULL CHECK (harga_jual >= 0),
    stok_tersedia INTEGER DEFAULT 0 CHECK (stok_tersedia >= 0),
    stok_minimum INTEGER DEFAULT 0 CHECK (stok_minimum >= 0),
    url_gambar VARCHAR(255),
    aktif BOOLEAN DEFAULT TRUE,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TRIGGER update_produk_diperbarui_pada BEFORE UPDATE
    ON produk FOR EACH ROW EXECUTE FUNCTION update_diperbarui_pada_column();

-- Tabel penjualan POS
CREATE TABLE penjualan_pos (
    id SERIAL PRIMARY KEY,
    nomor_penjualan VARCHAR(20) UNIQUE NOT NULL,
    anggota_id INTEGER REFERENCES anggota(id), -- null jika non-anggota
    kasir_id INTEGER REFERENCES pengguna(id),
    subtotal DECIMAL(15,2) NOT NULL CHECK (subtotal >= 0),
    jumlah_pajak DECIMAL(15,2) DEFAULT 0 CHECK (jumlah_pajak >= 0),
    jumlah_diskon DECIMAL(15,2) DEFAULT 0 CHECK (jumlah_diskon >= 0),
    total_penjualan DECIMAL(15,2) NOT NULL CHECK (total_penjualan >= 0),
    metode_pembayaran VARCHAR(20) NOT NULL CHECK (metode_pembayaran IN ('tunai', 'transfer', 'qris', 'kartu')),
    jumlah_bayar DECIMAL(15,2) NOT NULL CHECK (jumlah_bayar >= 0),
    jumlah_kembalian DECIMAL(15,2) DEFAULT 0 CHECK (jumlah_kembalian >= 0),
    tanggal_penjualan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    catatan TEXT
);

-- Tabel item penjualan POS
CREATE TABLE item_penjualan_pos (
    id SERIAL PRIMARY KEY,
    penjualan_id INTEGER REFERENCES penjualan_pos(id) ON DELETE CASCADE,
    produk_id INTEGER REFERENCES produk(id),
    jumlah INTEGER NOT NULL CHECK (jumlah > 0),
    harga_satuan DECIMAL(15,2) NOT NULL CHECK (harga_satuan >= 0),
    total_harga DECIMAL(15,2) NOT NULL CHECK (total_harga >= 0),
    jumlah_diskon DECIMAL(15,2) DEFAULT 0 CHECK (jumlah_diskon >= 0)
);

-- ===========================================
-- TABEL PENGATURAN SISTEM
-- ===========================================

-- Tabel pengaturan sistem
CREATE TABLE pengaturan_sistem (
    id SERIAL PRIMARY KEY,
    kunci_pengaturan VARCHAR(255) UNIQUE NOT NULL,
    nilai_pengaturan TEXT,
    deskripsi TEXT,
    diperbarui_oleh INTEGER REFERENCES pengguna(id),
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TRIGGER update_pengaturan_sistem_diperbarui_pada BEFORE UPDATE
    ON pengaturan_sistem FOR EACH ROW EXECUTE FUNCTION update_diperbarui_pada_column();

-- ===========================================
-- INDEXES FOR PERFORMANCE
-- ===========================================

-- Indexes untuk tabel pengguna
CREATE INDEX idx_pengguna_nama_pengguna ON pengguna(nama_pengguna);
CREATE INDEX idx_pengguna_email ON pengguna(email);
CREATE INDEX idx_pengguna_status ON pengguna(status);

-- Indexes untuk tabel anggota
CREATE INDEX idx_anggota_kode_anggota ON anggota(kode_anggota);
CREATE INDEX idx_anggota_no_ktp ON anggota(no_ktp);
CREATE INDEX idx_anggota_status ON anggota(status_anggota);

-- Indexes untuk tabel rekening simpanan
CREATE INDEX idx_rekening_simpanan_nomor ON rekening_simpanan(nomor_rekening);
CREATE INDEX idx_rekening_simpanan_anggota ON rekening_simpanan(anggota_id);

-- Indexes untuk tabel transaksi simpanan
CREATE INDEX idx_transaksi_simpanan_rekening ON transaksi_simpanan(rekening_simpanan_id);
CREATE INDEX idx_transaksi_simpanan_tanggal ON transaksi_simpanan(tanggal_transaksi);

-- Indexes untuk tabel pinjaman
CREATE INDEX idx_pinjaman_nomor ON pinjaman(nomor_pinjaman);
CREATE INDEX idx_pinjaman_anggota ON pinjaman(anggota_id);
CREATE INDEX idx_pinjaman_status ON pinjaman(status_pinjaman);

-- Indexes untuk tabel produk
CREATE INDEX idx_produk_kode ON produk(kode);
CREATE INDEX idx_produk_barcode ON produk(barcode);
CREATE INDEX idx_produk_kategori ON produk(kategori_id);

-- Indexes untuk tabel penjualan POS
CREATE INDEX idx_penjualan_pos_nomor ON penjualan_pos(nomor_penjualan);
CREATE INDEX idx_penjualan_pos_tanggal ON penjualan_pos(tanggal_penjualan);
CREATE INDEX idx_penjualan_pos_kasir ON penjualan_pos(kasir_id);

-- ===========================================
-- INSERT DATA DEFAULT
-- ===========================================

-- Insert admin user default
INSERT INTO pengguna (nama_pengguna, email, kata_sandi_hash, kunci_autentikasi, status, peran) VALUES
('admin', 'admin@koperasi.com', '$2y$13$EjH5d3jsEuFjklJkl2lFGuOJ1q5lFGuOJ1q5lFGuOJ1q5lFGuOJ1q5', 'admin-auth-key-2024', 10, 'admin'),
('kasir1', 'kasir1@koperasi.com', '$2y$13$EjH5d3jsEuFjklJkl2lFGuOJ1q5lFGuOJ1q5lFGuOJ1q5lFGuOJ1q5', 'kasir1-auth-key-2024', 10, 'kasir'),
('kasir2', 'kasir2@koperasi.com', '$2y$13$EjH5d3jsEuFjklJkl2lFGuOJ1q5lFGuOJ1q5lFGuOJ1q5lFGuOJ1q5', 'kasir2-auth-key-2024', 10, 'kasir');

-- Insert pengaturan sistem default
INSERT INTO pengaturan_sistem (kunci_pengaturan, nilai_pengaturan, deskripsi) VALUES
('nama_koperasi', 'Koperasi Merah Putih Indonesia', 'Nama Koperasi'),
('alamat_koperasi', 'Jl. Merdeka No. 123, Jakarta Pusat', 'Alamat Koperasi'),
('telepon_koperasi', '021-12345678', 'Telepon Koperasi'),
('email_koperasi', 'info@koperasi-merahputih.co.id', 'Email Koperasi'),
('bunga_simpanan_default', '2.5', 'Bunga Simpanan Default (%)'),
('bunga_pinjaman_default', '12.0', 'Bunga Pinjaman Default (%)'),
('simbol_mata_uang', 'Rp', 'Simbol Mata Uang'),
('tarif_pajak', '10', 'Pajak PPN (%)'),
('denda_keterlambatan', '2.0', 'Denda Keterlambatan (%)'),
('biaya_admin_default', '1.0', 'Biaya Admin Default (%)');

-- Insert jenis simpanan default
INSERT INTO jenis_simpanan (nama, kode, deskripsi, bunga_persen, saldo_minimum) VALUES
('Simpanan Pokok', 'SP', 'Simpanan wajib yang harus dibayar saat menjadi anggota', 0, 100000),
('Simpanan Wajib', 'SW', 'Simpanan yang dibayar rutin setiap bulan', 2.5, 0),
('Simpanan Sukarela', 'SSK', 'Simpanan yang dapat diambil sewaktu-waktu', 3.0, 50000),
('Simpanan Berjangka', 'SB', 'Simpanan dengan jangka waktu tertentu dan bunga lebih tinggi', 5.0, 1000000);

-- Insert jenis pinjaman default
INSERT INTO jenis_pinjaman (nama, kode, bunga_persen, jumlah_maksimum, jangka_waktu_maksimum_bulan, jangka_waktu_minimum_bulan, biaya_admin_persen, denda_persen) VALUES
('Pinjaman Konsumtif', 'PK', 12.0, 50000000, 36, 6, 1.0, 2.0),
('Pinjaman Produktif', 'PP', 10.0, 100000000, 60, 12, 1.5, 2.0),
('Pinjaman Darurat', 'PD', 15.0, 10000000, 12, 3, 0.5, 3.0),
('Pinjaman Modal Usaha', 'PMU', 8.0, 200000000, 72, 24, 2.0, 1.5);

-- Insert kategori produk default
INSERT INTO kategori_produk (nama, kode, deskripsi) VALUES
('Sembako', 'SMB', 'Bahan makanan pokok dan kebutuhan sehari-hari'),
('Minuman', 'MNM', 'Berbagai jenis minuman ringan dan kesehatan'),
('Snack', 'SNK', 'Makanan ringan dan cemilan untuk semua usia'),
('Keperluan Rumah Tangga', 'KRT', 'Peralatan dan perlengkapan rumah tangga'),
('Alat Tulis', 'ATK', 'Alat tulis kantor dan sekolah'),
('Elektronik', 'ELK', 'Peralatan elektronik dan gadget'),
('Pakaian', 'PKN', 'Pakaian dan aksesoris fashion'),
('Kesehatan', 'KSH', 'Produk kesehatan dan kecantikan');

-- Insert produk sample untuk POS
INSERT INTO produk (kategori_id, nama, kode, barcode, deskripsi, satuan, harga_beli, harga_jual, stok_tersedia, stok_minimum) VALUES
-- Sembako
(1, 'Beras Premium 5kg', 'BRS001', '8999999001001', 'Beras premium kualitas terbaik', 'kg', 55000, 65000, 50, 10),
(1, 'Minyak Goreng 2L', 'MYK001', '8999999001002', 'Minyak goreng kelapa sawit', 'botol', 28000, 35000, 30, 5),
(1, 'Gula Pasir 1kg', 'GUL001', '8999999001003', 'Gula pasir kristal putih', 'kg', 12000, 15000, 40, 8),
(1, 'Tepung Terigu 1kg', 'TPG001', '8999999001004', 'Tepung terigu protein sedang', 'kg', 8000, 12000, 25, 5),

-- Minuman
(2, 'Air Mineral 600ml', 'AIR001', '8999999002001', 'Air mineral dalam kemasan', 'botol', 2000, 3000, 100, 20),
(2, 'Teh Botol Sosro', 'TEH001', '8999999002002', 'Teh botol rasa original', 'botol', 3500, 5000, 80, 15),
(2, 'Kopi Kapal Api', 'KOP001', '8999999002003', 'Kopi bubuk mix sachet', 'sachet', 1500, 2500, 60, 10),

-- Snack
(3, 'Keripik Kentang', 'KRP001', '8999999003001', 'Keripik kentang rasa original', 'bungkus', 8000, 12000, 45, 10),
(3, 'Biskuit Marie', 'BSK001', '8999999003002', 'Biskuit marie rasa vanilla', 'bungkus', 5000, 8000, 35, 8),
(3, 'Coklat Batang', 'COK001', '8999999003003', 'Coklat batang premium', 'batang', 15000, 20000, 25, 5),

-- Keperluan Rumah Tangga
(4, 'Sabun Cuci Piring', 'SBN001', '8999999004001', 'Sabun cuci piring cair', 'botol', 8000, 12000, 30, 6),
(4, 'Detergen Bubuk 1kg', 'DTR001', '8999999004002', 'Detergen bubuk untuk mencuci', 'kg', 18000, 25000, 20, 4),
(4, 'Sikat Gigi', 'SKT001', '8999999004003', 'Sikat gigi soft bristle', 'buah', 8000, 12000, 40, 8),

-- Alat Tulis
(5, 'Pulpen Biru', 'PEN001', '8999999005001', 'Pulpen tinta biru', 'buah', 2000, 3000, 50, 10),
(5, 'Buku Tulis 38 lembar', 'BKU001', '8999999005002', 'Buku tulis garis 38 lembar', 'buah', 3000, 5000, 60, 12),
(5, 'Pensil 2B', 'PSL001', '8999999005003', 'Pensil 2B untuk menulis', 'buah', 1500, 2500, 70, 14);

-- Insert sample anggota
INSERT INTO anggota (kode_anggota, nama_lengkap, no_ktp, telepon, alamat, pekerjaan, penghasilan_bulanan) VALUES
('AGT001', 'Budi Santoso', '3201234567890001', '081234567890', 'Jl. Merdeka No. 1, Jakarta', 'Pegawai Swasta', 5000000),
('AGT002', 'Siti Nurhasanah', '3201234567890002', '081234567891', 'Jl. Sudirman No. 2, Jakarta', 'Ibu Rumah Tangga', 0),
('AGT003', 'Ahmad Fauzi', '3201234567890003', '081234567892', 'Jl. Thamrin No. 3, Jakarta', 'Wiraswasta', 7500000),
('AGT004', 'Dewi Lestari', '3201234567890004', '081234567893', 'Jl. Gatot Subroto No. 4, Jakarta', 'Guru', 4500000),
('AGT005', 'Rizki Pratama', '3201234567890005', '081234567894', 'Jl. Rasuna Said No. 5, Jakarta', 'Programmer', 8000000);

-- Create sequence untuk nomor otomatis
CREATE SEQUENCE seq_nomor_rekening START 1000001;
CREATE SEQUENCE seq_nomor_pinjaman START 2000001;
CREATE SEQUENCE seq_nomor_penjualan START 3000001;