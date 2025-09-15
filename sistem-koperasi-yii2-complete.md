# Sistem Koperasi Merah Putih - Yii2 Basic Complete Guide

## Overview Proyek
Sistem koperasi lengkap menggunakan Yii2 Basic Application Template dengan PostgreSQL database, Bootstrap 5 untuk UI, dan JavaScript vanilla. Semua nama tabel, kolom, dan function menggunakan Bahasa Indonesia.

## Tech Stack
- **Framework Backend**: Yii2 Basic Application Template
- **Database**: PostgreSQL 
- **Frontend**: Bootstrap 5.3.x + JavaScript (Vanilla)
- **CSS Framework**: Bootstrap 5 + Custom CSS
- **Icons**: Feather Icons + Bootstrap Icons
- **Charts**: Chart.js untuk dashboard analytics
- **DataTables**: DataTables.net untuk tabel data

## Struktur Project Yii2 Basic
```
koperasi-merah-putih/
├── assets/
├── commands/
├── config/
├── controllers/
├── mail/
├── models/
├── runtime/
├── views/
├── web/
│   ├── css/
│   ├── js/
│   └── assets/
├── composer.json
└── requirements.php
```

## Database Schema PostgreSQL (Bahasa Indonesia)

### 1. Tabel Pengguna & Autentikasi
```sql
-- Tabel pengguna sistem
CREATE TABLE pengguna (
    id SERIAL PRIMARY KEY,
    nama_pengguna VARCHAR(255) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    kata_sandi_hash VARCHAR(255) NOT NULL,
    kunci_autentikasi VARCHAR(32) NOT NULL,
    token_reset_sandi VARCHAR(255),
    status SMALLINT DEFAULT 1,
    peran VARCHAR(50) DEFAULT 'anggota',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel data anggota koperasi
CREATE TABLE anggota (
    id SERIAL PRIMARY KEY,
    pengguna_id INTEGER REFERENCES pengguna(id),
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
    anggota_id INTEGER REFERENCES anggota(id),
    jenis_simpanan_id INTEGER REFERENCES jenis_simpanan(id),
    nomor_rekening VARCHAR(20) UNIQUE NOT NULL,
    saldo DECIMAL(15,2) DEFAULT 0,
    tanggal_transaksi_terakhir DATE,
    status_rekening VARCHAR(20) DEFAULT 'aktif',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel transaksi simpanan
CREATE TABLE transaksi_simpanan (
    id SERIAL PRIMARY KEY,
    rekening_simpanan_id INTEGER REFERENCES rekening_simpanan(id),
    jenis_transaksi VARCHAR(20) NOT NULL, -- 'debit', 'kredit'
    jumlah DECIMAL(15,2) NOT NULL,
    saldo_setelah DECIMAL(15,2) NOT NULL,
    keterangan TEXT,
    nomor_referensi VARCHAR(50),
    diproses_oleh INTEGER REFERENCES pengguna(id),
    tanggal_transaksi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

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
    anggota_id INTEGER REFERENCES anggota(id),
    jenis_pinjaman_id INTEGER REFERENCES jenis_pinjaman(id),
    nomor_pinjaman VARCHAR(20) UNIQUE NOT NULL,
    jumlah_pokok DECIMAL(15,2) NOT NULL,
    bunga_persen DECIMAL(5,2) NOT NULL,
    jangka_waktu_bulan INTEGER NOT NULL,
    angsuran_bulanan DECIMAL(15,2) NOT NULL,
    total_pinjaman DECIMAL(15,2) NOT NULL,
    sisa_pinjaman DECIMAL(15,2) NOT NULL,
    status_pinjaman VARCHAR(20) DEFAULT 'aktif', -- 'menunggu', 'aktif', 'lunas', 'bermasalah'
    tanggal_pencairan DATE,
    tanggal_jatuh_tempo DATE,
    disetujui_oleh INTEGER REFERENCES pengguna(id),
    tanggal_persetujuan TIMESTAMP,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel cicilan pinjaman
CREATE TABLE cicilan_pinjaman (
    id SERIAL PRIMARY KEY,
    pinjaman_id INTEGER REFERENCES pinjaman(id),
    nomor_cicilan INTEGER NOT NULL,
    tanggal_jatuh_tempo DATE NOT NULL,
    jumlah_cicilan DECIMAL(15,2) NOT NULL,
    pokok_cicilan DECIMAL(15,2) NOT NULL,
    bunga_cicilan DECIMAL(15,2) NOT NULL,
    denda_cicilan DECIMAL(15,2) DEFAULT 0,
    jumlah_dibayar DECIMAL(15,2) DEFAULT 0,
    tanggal_pembayaran DATE,
    status_cicilan VARCHAR(20) DEFAULT 'belum_bayar', -- 'belum_bayar', 'dibayar', 'terlambat'
    diproses_oleh INTEGER REFERENCES pengguna(id),
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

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
    harga_beli DECIMAL(15,2) NOT NULL,
    harga_jual DECIMAL(15,2) NOT NULL,
    stok_tersedia INTEGER DEFAULT 0,
    stok_minimum INTEGER DEFAULT 0,
    url_gambar VARCHAR(255),
    aktif BOOLEAN DEFAULT TRUE,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel penjualan POS
CREATE TABLE penjualan_pos (
    id SERIAL PRIMARY KEY,
    nomor_penjualan VARCHAR(20) UNIQUE NOT NULL,
    anggota_id INTEGER REFERENCES anggota(id), -- null jika non-anggota
    kasir_id INTEGER REFERENCES pengguna(id),
    subtotal DECIMAL(15,2) NOT NULL,
    jumlah_pajak DECIMAL(15,2) DEFAULT 0,
    jumlah_diskon DECIMAL(15,2) DEFAULT 0,
    total_penjualan DECIMAL(15,2) NOT NULL,
    metode_pembayaran VARCHAR(20) NOT NULL, -- 'tunai', 'transfer', 'qris'
    jumlah_bayar DECIMAL(15,2) NOT NULL,
    jumlah_kembalian DECIMAL(15,2) DEFAULT 0,
    tanggal_penjualan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    catatan TEXT
);

-- Tabel item penjualan POS
CREATE TABLE item_penjualan_pos (
    id SERIAL PRIMARY KEY,
    penjualan_id INTEGER REFERENCES penjualan_pos(id),
    produk_id INTEGER REFERENCES produk(id),
    jumlah INTEGER NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL,
    total_harga DECIMAL(15,2) NOT NULL,
    jumlah_diskon DECIMAL(15,2) DEFAULT 0
);

-- Tabel pengaturan sistem
CREATE TABLE pengaturan_sistem (
    id SERIAL PRIMARY KEY,
    kunci_pengaturan VARCHAR(255) UNIQUE NOT NULL,
    nilai_pengaturan TEXT,
    deskripsi TEXT,
    diperbarui_oleh INTEGER REFERENCES pengguna(id),
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert pengaturan default
INSERT INTO pengaturan_sistem (kunci_pengaturan, nilai_pengaturan, deskripsi) VALUES
('nama_koperasi', 'Koperasi Merah Putih Indonesia', 'Nama Koperasi'),
('alamat_koperasi', 'Jl. Merdeka No. 123', 'Alamat Koperasi'),
('telepon_koperasi', '021-12345678', 'Telepon Koperasi'),
('bunga_simpanan_default', '2.5', 'Bunga Simpanan Default (%)'),
('bunga_pinjaman_default', '12.0', 'Bunga Pinjaman Default (%)'),
('simbol_mata_uang', 'Rp', 'Simbol Mata Uang'),
('tarif_pajak', '10', 'Pajak PPN (%)');

-- Insert jenis simpanan default
INSERT INTO jenis_simpanan (nama, kode, deskripsi, bunga_persen, saldo_minimum) VALUES
('Simpanan Pokok', 'SP', 'Simpanan wajib yang harus dibayar saat menjadi anggota', 0, 100000),
('Simpanan Wajib', 'SW', 'Simpanan yang dibayar rutin setiap bulan', 2.5, 0),
('Simpanan Sukarela', 'SSK', 'Simpanan yang dapat diambil sewaktu-waktu', 3.0, 50000),
('Simpanan Berjangka', 'SB', 'Simpanan dengan jangka waktu tertentu', 5.0, 1000000);

-- Insert jenis pinjaman default
INSERT INTO jenis_pinjaman (nama, kode, bunga_persen, jumlah_maksimum, jangka_waktu_maksimum_bulan, jangka_waktu_minimum_bulan, biaya_admin_persen, denda_persen) VALUES
('Pinjaman Konsumtif', 'PK', 12.0, 50000000, 36, 6, 1.0, 2.0),
('Pinjaman Produktif', 'PP', 10.0, 100000000, 60, 12, 1.5, 2.0),
('Pinjaman Darurat', 'PD', 15.0, 10000000, 12, 3, 0.5, 3.0),
('Pinjaman Modal Usaha', 'PMU', 8.0, 200000000, 72, 24, 2.0, 1.5);

-- Insert kategori produk default
INSERT INTO kategori_produk (nama, kode, deskripsi) VALUES
('Sembako', 'SMB', 'Bahan makanan pokok'),
('Minuman', 'MNM', 'Berbagai jenis minuman'),
('Snack', 'SNK', 'Makanan ringan dan cemilan'),
('Keperluan Rumah Tangga', 'KRT', 'Peralatan dan perlengkapan rumah tangga'),
('Alat Tulis', 'ATK', 'Alat tulis kantor dan sekolah');
```

## Models Yii2 dengan Bahasa Indonesia

### 1. Model Pengguna
```php
<?php
// File: models/Pengguna.php
namespace app\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class Pengguna extends ActiveRecord implements IdentityInterface
{
    const STATUS_DIHAPUS = 0;
    const STATUS_TIDAK_AKTIF = 9;
    const STATUS_AKTIF = 10;

    const PERAN_ADMIN = 'admin';
    const PERAN_KASIR = 'kasir';
    const PERAN_ANGGOTA = 'anggota';

    public static function tableName()
    {
        return 'pengguna';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class => [
                'createdAtAttribute' => 'dibuat_pada',
                'updatedAtAttribute' => 'diperbarui_pada',
                'value' => function() { return date('Y-m-d H:i:s'); },
            ],
        ];
    }

    public function rules()
    {
        return [
            ['status', 'default', 'value' => self::STATUS_AKTIF],
            ['status', 'in', 'range' => [self::STATUS_AKTIF, self::STATUS_TIDAK_AKTIF, self::STATUS_DIHAPUS]],
            ['peran', 'default', 'value' => self::PERAN_ANGGOTA],
            ['peran', 'in', 'range' => [self::PERAN_ADMIN, self::PERAN_KASIR, self::PERAN_ANGGOTA]],
            [['nama_pengguna', 'email'], 'required'],
            [['nama_pengguna', 'email'], 'unique'],
            ['email', 'email'],
            ['nama_pengguna', 'string', 'min' => 3, 'max' => 255],
            ['email', 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama_pengguna' => 'Nama Pengguna',
            'email' => 'Email',
            'status' => 'Status',
            'peran' => 'Peran',
            'dibuat_pada' => 'Dibuat Pada',
            'diperbarui_pada' => 'Diperbarui Pada',
        ];
    }

    // Implement IdentityInterface
    public static function cariIdentitas($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_AKTIF]);
    }

    public static function cariIdentitasDenganToken($token, $type = null)
    {
        throw new NotSupportedException('"cariIdentitasDenganToken" tidak diimplementasi.');
    }

    public function getId()
    {
        return $this->getPrimaryKey();
    }

    public function getAuthKey()
    {
        return $this->kunci_autentikasi;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    // Methods untuk password
    public function validasiKataSandi($password)
    {
        return Yii::$app->security->validatePassword($password, $this->kata_sandi_hash);
    }

    public function setKataSandi($password)
    {
        $this->kata_sandi_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function buatKunciAutentikasi()
    {
        $this->kunci_autentikasi = Yii::$app->security->generateRandomString();
    }

    // Relasi
    public function getAnggota()
    {
        return $this->hasOne(Anggota::class, ['pengguna_id' => 'id']);
    }

    // Helper methods
    public function apakahAdmin()
    {
        return $this->peran === self::PERAN_ADMIN;
    }

    public function apakahKasir()
    {
        return $this->peran === self::PERAN_KASIR;
    }

    public function apakahAnggota()
    {
        return $this->peran === self::PERAN_ANGGOTA;
    }
}
```

### 2. Model Anggota
```php
<?php
// File: models/Anggota.php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Anggota extends ActiveRecord
{
    public static function tableName()
    {
        return 'anggota';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class => [
                'createdAtAttribute' => 'dibuat_pada',
                'updatedAtAttribute' => 'diperbarui_pada',
                'value' => function() { return date('Y-m-d H:i:s'); },
            ],
        ];
    }

    public function rules()
    {
        return [
            [['pengguna_id', 'kode_anggota', 'nama_lengkap', 'no_ktp'], 'required'],
            [['pengguna_id'], 'integer'],
            [['kode_anggota', 'no_ktp'], 'unique'],
            [['alamat'], 'string'],
            [['tanggal_bergabung'], 'safe'],
            [['penghasilan_bulanan'], 'number'],
            [['telepon'], 'string', 'max' => 15],
            [['foto_profil'], 'string', 'max' => 255],
            ['status_anggota', 'in', 'range' => ['aktif', 'tidak_aktif', 'diskors']],
            ['nama_lengkap', 'string', 'max' => 255],
            ['no_ktp', 'string', 'length' => 16],
            ['pekerjaan', 'string', 'max' => 255],
            ['nama_kontak_darurat', 'string', 'max' => 255],
            ['telepon_kontak_darurat', 'string', 'max' => 15],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kode_anggota' => 'Kode Anggota',
            'nama_lengkap' => 'Nama Lengkap',
            'no_ktp' => 'No. KTP',
            'telepon' => 'Telepon',
            'alamat' => 'Alamat',
            'tanggal_bergabung' => 'Tanggal Bergabung',
            'status_anggota' => 'Status Anggota',
            'penghasilan_bulanan' => 'Penghasilan Bulanan',
            'pekerjaan' => 'Pekerjaan',
            'nama_kontak_darurat' => 'Nama Kontak Darurat',
            'telepon_kontak_darurat' => 'Telepon Kontak Darurat',
            'foto_profil' => 'Foto Profil',
        ];
    }

    // Relasi
    public function getPengguna()
    {
        return $this->hasOne(Pengguna::class, ['id' => 'pengguna_id']);
    }

    public function getRekeningSimpanan()
    {
        return $this->hasMany(RekeningSimpanan::class, ['anggota_id' => 'id']);
    }

    public function getPinjaman()
    {
        return $this->hasMany(Pinjaman::class, ['anggota_id' => 'id']);
    }

    // Helper methods
    public static function buatKodeAnggota()
    {
        $prefix = 'KMP';
        $anggotaTerakhir = self::find()->orderBy('id DESC')->one();
        $nomorSelanjutnya = $anggotaTerakhir ? intval(substr($anggotaTerakhir->kode_anggota, 3)) + 1 : 1;
        return $prefix . str_pad($nomorSelanjutnya, 6, '0', STR_PAD_LEFT);
    }

    public function getTotalSimpanan()
    {
        return $this->getRekeningSimpanan()->sum('saldo') ?: 0;
    }

    public function getTotalSisaPinjaman()
    {
        return $this->getPinjaman()->where(['status_pinjaman' => 'aktif'])->sum('sisa_pinjaman') ?: 0;
    }

    public function getStatusWarna()
    {
        switch ($this->status_anggota) {
            case 'aktif':
                return 'success';
            case 'tidak_aktif':
                return 'secondary';
            case 'diskors':
                return 'danger';
            default:
                return 'primary';
        }
    }
}
```

### 3. Model Rekening Simpanan
```php
<?php
// File: models/RekeningSimpanan.php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class RekeningSimpanan extends ActiveRecord
{
    public static function tableName()
    {
        return 'rekening_simpanan';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class => [
                'createdAtAttribute' => 'dibuat_pada',
                'updatedAtAttribute' => 'diperbarui_pada',
                'value' => function() { return date('Y-m-d H:i:s'); },
            ],
        ];
    }

    public function rules()
    {
        return [
            [['anggota_id', 'jenis_simpanan_id', 'nomor_rekening'], 'required'],
            [['anggota_id', 'jenis_simpanan_id'], 'integer'],
            [['saldo'], 'number', 'min' => 0],
            [['nomor_rekening'], 'unique'],
            [['tanggal_transaksi_terakhir'], 'safe'],
            ['status_rekening', 'in', 'range' => ['aktif', 'tidak_aktif', 'ditutup']],
            ['nomor_rekening', 'string', 'max' => 20],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'anggota_id' => 'Anggota',
            'jenis_simpanan_id' => 'Jenis Simpanan',
            'nomor_rekening' => 'Nomor Rekening',
            'saldo' => 'Saldo',
            'tanggal_transaksi_terakhir' => 'Transaksi Terakhir',
            'status_rekening' => 'Status Rekening',
        ];
    }

    // Relasi
    public function getAnggota()
    {
        return $this->hasOne(Anggota::class, ['id' => 'anggota_id']);
    }

    public function getJenisSimpanan()
    {
        return $this->hasOne(JenisSimpanan::class, ['id' => 'jenis_simpanan_id']);
    }

    public function getTransaksiSimpanan()
    {
        return $this->hasMany(TransaksiSimpanan::class, ['rekening_simpanan_id' => 'id']);
    }

    // Helper methods
    public static function buatNomorRekening($kodeJenisSimpanan)
    {
        $prefix = $kodeJenisSimpanan;
        $rekeningTerakhir = self::find()
            ->joinWith('jenisSimpanan')
            ->where(['jenis_simpanan.kode' => $kodeJenisSimpanan])
            ->orderBy('rekening_simpanan.id DESC')
            ->one();
        
        $nomorSelanjutnya = $rekeningTerakhir ? intval(substr($rekeningTerakhir->nomor_rekening, strlen($prefix))) + 1 : 1;
        return $prefix . str_pad($nomorSelanjutnya, 10, '0', STR_PAD_LEFT);
    }

    public function setor($jumlah, $keterangan = '', $diprosesOleh = null)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $this->saldo += $jumlah;
            $this->tanggal_transaksi_terakhir = date('Y-m-d');
            
            if (!$this->save()) {
                throw new \Exception('Gagal memperbarui saldo');
            }

            $transaksiSimpanan = new TransaksiSimpanan();
            $transaksiSimpanan->rekening_simpanan_id = $this->id;
            $transaksiSimpanan->jenis_transaksi = 'kredit';
            $transaksiSimpanan->jumlah = $jumlah;
            $transaksiSimpanan->saldo_setelah = $this->saldo;
            $transaksiSimpanan->keterangan = $keterangan ?: 'Setoran';
            $transaksiSimpanan->diproses_oleh = $diprosesOleh;
            
            if (!$transaksiSimpanan->save()) {
                throw new \Exception('Gagal menyimpan transaksi');
            }

            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage());
            return false;
        }
    }

    public function tarik($jumlah, $keterangan = '', $diprosesOleh = null)
    {
        if ($this->saldo < $jumlah) {
            return false; // Saldo tidak mencukupi
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $this->saldo -= $jumlah;
            $this->tanggal_transaksi_terakhir = date('Y-m-d');
            
            if (!$this->save()) {
                throw new \Exception('Gagal memperbarui saldo');
            }

            $transaksiSimpanan = new TransaksiSimpanan();
            $transaksiSimpanan->rekening_simpanan_id = $this->id;
            $transaksiSimpanan->jenis_transaksi = 'debit';
            $transaksiSimpanan->jumlah = $jumlah;
            $transaksiSimpanan->saldo_setelah = $this->saldo;
            $transaksiSimpanan->keterangan = $keterangan ?: 'Penarikan';
            $transaksiSimpanan->diproses_oleh = $diprosesOleh;
            
            if (!$transaksiSimpanan->save()) {
                throw new \Exception('Gagal menyimpan transaksi');
            }

            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage());
            return false;
        }
    }

    public function getSaldoFormatted()
    {
        return 'Rp ' . number_format($this->saldo, 0, ',', '.');
    }
}
```

### 4. Model Pinjaman
```php
<?php
// File: models/Pinjaman.php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Pinjaman extends ActiveRecord
{
    public static function tableName()
    {
        return 'pinjaman';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class => [
                'createdAtAttribute' => 'dibuat_pada',
                'updatedAtAttribute' => 'diperbarui_pada',
                'value' => function() { return date('Y-m-d H:i:s'); },
            ],
        ];
    }

    public function rules()
    {
        return [
            [['anggota_id', 'jenis_pinjaman_id', 'jumlah_pokok', 'bunga_persen', 'jangka_waktu_bulan'], 'required'],
            [['anggota_id', 'jenis_pinjaman_id', 'jangka_waktu_bulan'], 'integer'],
            [['jumlah_pokok', 'bunga_persen', 'angsuran_bulanan', 'total_pinjaman', 'sisa_pinjaman'], 'number'],
            [['tanggal_pencairan', 'tanggal_jatuh_tempo', 'tanggal_persetujuan'], 'safe'],
            ['status_pinjaman', 'in', 'range' => ['menunggu', 'aktif', 'lunas', 'bermasalah']],
            ['nomor_pinjaman', 'unique'],
            ['nomor_pinjaman', 'string', 'max' => 20],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'anggota_id' => 'Anggota',
            'jenis_pinjaman_id' => 'Jenis Pinjaman',
            'nomor_pinjaman' => 'Nomor Pinjaman',
            'jumlah_pokok' => 'Jumlah Pokok',
            'bunga_persen' => 'Bunga (%)',
            'jangka_waktu_bulan' => 'Jangka Waktu (Bulan)',
            'angsuran_bulanan' => 'Angsuran Bulanan',
            'total_pinjaman' => 'Total Pinjaman',
            'sisa_pinjaman' => 'Sisa Pinjaman',
            'status_pinjaman' => 'Status Pinjaman',
            'tanggal_pencairan' => 'Tanggal Pencairan',
            'tanggal_jatuh_tempo' => 'Tanggal Jatuh Tempo',
        ];
    }

    // Relasi
    public function getAnggota()
    {
        return $this->hasOne(Anggota::class, ['id' => 'anggota_id']);
    }

    public function getJenisPinjaman()
    {
        return $this->hasOne(JenisPinjaman::class, ['id' => 'jenis_pinjaman_id']);
    }

    public function getCicilanPinjaman()
    {
        return $this->hasMany(CicilanPinjaman::class, ['pinjaman_id' => 'id']);
    }

    // Methods untuk kalkulasi pinjaman
    public function hitungPinjaman()
    {
        $pokok = $this->jumlah_pokok;
        $bungaBulanan = $this->bunga_persen / 100 / 12;
        $jumlahCicilan = $this->jangka_waktu_bulan;

        // Hitung angsuran bulanan dengan rumus PMT
        if ($bungaBulanan > 0) {
            $this->angsuran_bulanan = $pokok * ($bungaBulanan * pow(1 + $bungaBulanan, $jumlahCicilan)) / 
                                     (pow(1 + $bungaBulanan, $jumlahCicilan) - 1);
        } else {
            $this->angsuran_bulanan = $pokok / $jumlahCicilan;
        }

        $this->total_pinjaman = $this->angsuran_bulanan * $jumlahCicilan;
        $this->sisa_pinjaman = $this->jumlah_pokok;

        if ($this->tanggal_pencairan) {
            $this->tanggal_jatuh_tempo = date('Y-m-d', strtotime($this->tanggal_pencairan . " +{$this->jangka_waktu_bulan} months"));
        }
    }

    public function buatJadwalCicilan()
    {
        if ($this->status_pinjaman !== 'aktif') {
            return false;
        }

        // Hapus cicilan yang sudah ada jika ada
        CicilanPinjaman::deleteAll(['pinjaman_id' => $this->id]);

        $saldo = $this->jumlah_pokok;
        $bungaBulanan = $this->bunga_persen / 100 / 12;
        $tanggalJatuhTempo = date('Y-m-d', strtotime($this->tanggal_pencairan . ' +1 month'));

        for ($i = 1; $i <= $this->jangka_waktu_bulan; $i++) {
            $bungaCicilan = $saldo * $bungaBulanan;
            $pokokCicilan = $this->angsuran_bulanan - $bungaCicilan;
            $saldo = max(0, $saldo - $pokokCicilan);

            $cicilan = new CicilanPinjaman();
            $cicilan->pinjaman_id = $this->id;
            $cicilan->nomor_cicilan = $i;
            $cicilan->tanggal_jatuh_tempo = $tanggalJatuhTempo;
            $cicilan->jumlah_cicilan = $this->angsuran_bulanan;
            $cicilan->pokok_cicilan = $pokokCicilan;
            $cicilan->bunga_cicilan = $bungaCicilan;
            $cicilan->save();

            $tanggalJatuhTempo = date('Y-m-d', strtotime($tanggalJatuhTempo . ' +1 month'));
        }

        return true;
    }

    public static function buatNomorPinjaman()
    {
        $prefix = 'PJ';
        $tahun = date('Y');
        $pinjamanTerakhir = self::find()
            ->where(['LIKE', 'nomor_pinjaman', $prefix . $tahun])
            ->orderBy('id DESC')
            ->one();
        
        $nomorSelanjutnya = $pinjamanTerakhir ? intval(substr($pinjamanTerakhir->nomor_pinjaman, -6)) + 1 : 1;
        return $prefix . $tahun . str_pad($nomorSelanjutnya, 6, '0', STR_PAD_LEFT);
    }

    public function getJumlahPokokFormatted()
    {
        return 'Rp ' . number_format($this->jumlah_pokok, 0, ',', '.');
    }

    public function getAngsuranBulananFormatted()
    {
        return 'Rp ' . number_format($this->angsuran_bulanan, 0, ',', '.');
    }

    public function getSisaPinjamanFormatted()
    {
        return 'Rp ' . number_format($this->sisa_pinjaman, 0, ',', '.');
    }

    public function getStatusWarna()
    {
        switch ($this->status_pinjaman) {
            case 'menunggu':
                return 'warning';
            case 'aktif':
                return 'primary';
            case 'lunas':
                return 'success';
            case 'bermasalah':
                return 'danger';
            default:
                return 'secondary';
        }
    }
}
```

### 5. Model Produk
```php
<?php
// File: models/Produk.php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Produk extends ActiveRecord
{
    public static function tableName()
    {
        return 'produk';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class => [
                'createdAtAttribute' => 'dibuat_pada',
                'updatedAtAttribute' => 'diperbarui_pada',
                'value' => function() { return date('Y-m-d H:i:s'); },
            ],
        ];
    }

    public function rules()
    {
        return [
            [['kategori_id', 'nama', 'kode', 'harga_beli', 'harga_jual'], 'required'],
            [['kategori_id', 'stok_tersedia', 'stok_minimum'], 'integer'],
            [['harga_beli', 'harga_jual'], 'number', 'min' => 0],
            [['kode', 'barcode'], 'unique'],
            [['deskripsi'], 'string'],
            [['aktif'], 'boolean'],
            ['nama', 'string', 'max' => 255],
            ['kode', 'string', 'max' => 50],
            ['barcode', 'string', 'max' => 100],
            ['satuan', 'string', 'max' => 20],
            ['url_gambar', 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kategori_id' => 'Kategori',
            'nama' => 'Nama Produk',
            'kode' => 'Kode Produk',
            'barcode' => 'Barcode',
            'deskripsi' => 'Deskripsi',
            'satuan' => 'Satuan',
            'harga_beli' => 'Harga Beli',
            'harga_jual' => 'Harga Jual',
            'stok_tersedia' => 'Stok Tersedia',
            'stok_minimum' => 'Stok Minimum',
            'url_gambar' => 'Gambar Produk',
            'aktif' => 'Aktif',
        ];
    }

    // Relasi
    public function getKategori()
    {
        return $this->hasOne(KategoriProduk::class, ['id' => 'kategori_id']);
    }

    // Helper methods
    public function perbaruiStok($jumlah, $operasi = 'kurangi')
    {
        if ($operasi === 'kurangi') {
            if ($this->stok_tersedia < $jumlah) {
                return false; // Stok tidak mencukupi
            }
            $this->stok_tersedia -= $jumlah;
        } else {
            $this->stok_tersedia += $jumlah;
        }
        
        return $this->save();
    }

    public function apakahStokMenipis()
    {
        return $this->stok_tersedia <= $this->stok_minimum;
    }

    public function getMarginKeuntungan()
    {
        return $this->harga_jual - $this->harga_beli;
    }

    public function getPersentaseKeuntungan()
    {
        if ($this->harga_beli == 0) return 0;
        return (($this->harga_jual - $this->harga_beli) / $this->harga_beli) * 100;
    }

    public function getHargaBeliFormatted()
    {
        return 'Rp ' . number_format($this->harga_beli, 0, ',', '.');
    }

    public function getHargaJualFormatted()
    {
        return 'Rp ' . number_format($this->harga_jual, 0, ',', '.');
    }

    public function getStatusStok()
    {
        if ($this->stok_tersedia == 0) {
            return ['status' => 'Habis', 'warna' => 'danger'];
        } elseif ($this->apakahStokMenipis()) {
            return ['status' => 'Menipis', 'warna' => 'warning'];
        } else {
            return ['status' => 'Tersedia', 'warna' => 'success'];
        }
    }
}
```

## Controllers

### 1. Site Controller (Dashboard)
```php
<?php
// File: controllers/SiteController.php
namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Anggota;
use app\models\RekeningSimpanan;
use app\models\Pinjaman;
use app\models\PenjualanPos;
use app\models\Produk;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'index'],
                'rules' => [
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        // Data statistik untuk dashboard
        $totalAnggota = Anggota::find()->where(['status_anggota' => 'aktif'])->count();
        $anggotaBaruBulanIni = Anggota::find()
            ->where(['>=', 'tanggal_bergabung', date('Y-m-01')])
            ->count();

        $totalSimpanan = RekeningSimpanan::find()->sum('saldo') ?: 0;
        $totalPinjaman = Pinjaman::find()->where(['status_pinjaman' => 'aktif'])->sum('sisa_pinjaman') ?: 0;
        $pinjamanAktif = Pinjaman::find()->where(['status_pinjaman' => 'aktif'])->count();

        $penjualanHariIni = PenjualanPos::find()
            ->where(['>=', 'tanggal_penjualan', date('Y-m-d')])
            ->sum('total_penjualan') ?: 0;
        $transaksiHariIni = PenjualanPos::find()
            ->where(['>=', 'tanggal_penjualan', date('Y-m-d')])
            ->count();

        // Data untuk chart
        $labelChart = [];
        $dataSimpanan = [];
        $dataPenjualan = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $bulan = date('Y-m', strtotime("-$i months"));
            $labelChart[] = date('M Y', strtotime("-$i months"));
            
            // Data simpanan per bulan (total setoran)
            $simpananBulan = \app\models\TransaksiSimpanan::find()
                ->where(['like', 'tanggal_transaksi', $bulan])
                ->andWhere(['jenis_transaksi' => 'kredit'])
                ->sum('jumlah') ?: 0;
            $dataSimpanan[] = $simpananBulan;
            
            // Data penjualan per bulan
            $penjualanBulan = PenjualanPos::find()
                ->where(['like', 'tanggal_penjualan', $bulan])
                ->sum('total_penjualan') ?: 0;
            $dataPenjualan[] = $penjualanBulan;
        }

        // Aktivitas terbaru
        $aktivitasTerbaru = $this->getAktivitasTerbaru();

        // Produk terlaris
        $produkTerlaris = $this->getProdukTerlaris();

        // Stok menipis
        $stokMenipis = Produk::find()
            ->where(['<=', 'stok_tersedia', 'stok_minimum'])
            ->andWhere(['aktif' => true])
            ->limit(10)
            ->all();

        return $this->render('index', [
            'totalAnggota' => $totalAnggota,
            'anggotaBaruBulanIni' => $anggotaBaruBulanIni,
            'totalSimpanan' => $totalSimpanan,
            'totalPinjaman' => $totalPinjaman,
            'pinjamanAktif' => $pinjamanAktif,
            'penjualanHariIni' => $penjualanHariIni,
            'transaksiHariIni' => $transaksiHariIni,
            'labelChart' => $labelChart,
            'dataSimpanan' => $dataSimpanan,
            'dataPenjualan' => $dataPenjualan,
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'produkTerlaris' => $produkTerlaris,
            'stokMenipis' => $stokMenipis,
        ]);
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    private function getAktivitasTerbaru()
    {
        $aktivitas = [];
        
        // Transaksi simpanan terbaru
        $transaksiSimpanan = \app\models\TransaksiSimpanan::find()
            ->with(['rekeningSimpanan.anggota'])
            ->orderBy('tanggal_transaksi DESC')
            ->limit(5)
            ->all();
            
        foreach ($transaksiSimpanan as $transaksi) {
            $aktivitas[] = [
                'jenis' => 'simpanan',
                'ikon' => 'dollar-sign',
                'nama_anggota' => $transaksi->rekeningSimpanan->anggota->nama_lengkap,
                'deskripsi' => ($transaksi->jenis_transaksi == 'kredit' ? 'menyetor' : 'menarik') . ' Rp ' . number_format($transaksi->jumlah, 0, ',', '.'),
                'dibuat_pada' => $transaksi->tanggal_transaksi,
            ];
        }
        
        // Penjualan POS terbaru
        $penjualanPos = PenjualanPos::find()
            ->with(['anggota'])
            ->orderBy('tanggal_penjualan DESC')
            ->limit(5)
            ->all();
            
        foreach ($penjualanPos as $penjualan) {
            $aktivitas[] = [
                'jenis' => 'penjualan',
                'ikon' => 'shopping-cart',
                'nama_anggota' => $penjualan->anggota ? $penjualan->anggota->nama_lengkap : 'Customer',
                'deskripsi' => 'berbelanja senilai Rp ' . number_format($penjualan->total_penjualan, 0, ',', '.'),
                'dibuat_pada' => $penjualan->tanggal_penjualan,
            ];
        }
        
        // Sort by date
        usort($aktivitas, function($a, $b) {
            return strtotime($b['dibuat_pada']) - strtotime($a['dibuat_pada']);
        });
        
        return array_slice($aktivitas, 0, 10);
    }

    private function getProdukTerlaris()
    {
        return \app\models\ItemPenjualanPos::find()
            ->select([
                'produk.nama',
                'SUM(item_penjualan_pos.jumlah) as total_terjual',
                'SUM(item_penjualan_pos.total_harga) as total_pendapatan'
            ])
            ->joinWith('produk')
            ->where(['>=', 'penjualan_pos.tanggal_penjualan', date('Y-m-01')])
            ->groupBy('produk.id')
            ->orderBy('total_terjual DESC')
            ->limit(5)
            ->asArray()
            ->all();
    }
}
```

### 2. Anggota Controller
```php
<?php
// File: controllers/AnggotaController.php
namespace app\controllers;

use Yii;
use app\models\Anggota;
use app\models\Pengguna;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use yii\web\Response;

class AnggotaController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->apakahAdmin() || Yii::$app->user->identity->apakahKasir();
                        }
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Anggota::find()->with('pengguna'),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'dibuat_pada' => SORT_DESC,
                ]
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionTambah()
    {
        $model = new Anggota();
        $pengguna = new Pengguna();
        
        if ($model->load(Yii::$app->request->post()) && $pengguna->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            
            try {
                // Set data pengguna
                $pengguna->setKataSandi($pengguna->nama_pengguna); // Password default = nama pengguna
                $pengguna->buatKunciAutentikasi();
                $pengguna->peran = Pengguna::PERAN_ANGGOTA;
                $pengguna->status = Pengguna::STATUS_AKTIF;
                
                if (!$pengguna->save()) {
                    throw new \Exception('Gagal menyimpan pengguna');
                }
                
                // Set data anggota
                $model->pengguna_id = $pengguna->id;
                $model->kode_anggota = Anggota::buatKodeAnggota();
                $model->tanggal_bergabung = date('Y-m-d');
                $model->status_anggota = 'aktif';
                
                if (!$model->save()) {
                    throw new \Exception('Gagal menyimpan anggota');
                }
                
                $transaction->commit();
                
                Yii::$app->session->setFlash('success', 'Anggota berhasil ditambahkan');
                return $this->redirect(['lihat', 'id' => $model->id]);
                
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        return $this->render('tambah', [
            'model' => $model,
            'pengguna' => $pengguna,
        ]);
    }

    public function actionLihat($id)
    {
        $model = $this->cariModel($id);
        
        // Statistik anggota
        $totalSimpanan = $model->getTotalSimpanan();
        $totalSisaPinjaman = $model->getTotalSisaPinjaman();
        
        // Transaksi terakhir
        $transaksiTerakhir = \app\models\TransaksiSimpanan::find()
            ->joinWith(['rekeningSimpanan' => function($query) use ($id) {
                $query->where(['anggota_id' => $id]);
            }])
            ->orderBy('tanggal_transaksi DESC')
            ->limit(10)
            ->all();

        return $this->render('lihat', [
            'model' => $model,
            'totalSimpanan' => $totalSimpanan,
            'totalSisaPinjaman' => $totalSisaPinjaman,
            'transaksiTerakhir' => $transaksiTerakhir,
        ]);
    }

    public function actionEdit($id)
    {
        $model = $this->cariModel($id);
        $pengguna = $model->pengguna;

        if ($model->load(Yii::$app->request->post()) && $pengguna->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            
            try {
                if (!$pengguna->save()) {
                    throw new \Exception('Gagal memperbarui pengguna');
                }
                
                if (!$model->save()) {
                    throw new \Exception('Gagal memperbarui anggota');
                }
                
                $transaction->commit();
                
                Yii::$app->session->setFlash('success', 'Data anggota berhasil diperbarui');
                return $this->redirect(['lihat', 'id' => $model->id]);
                
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        return $this->render('edit', [
            'model' => $model,
            'pengguna' => $pengguna,
        ]);
    }

    public function actionCari($q)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $anggota = Anggota::find()
            ->where(['like', 'nama_lengkap', $q])
            ->orWhere(['like', 'kode_anggota', $q])
            ->limit(10)
            ->all();
            
        return array_map(function($anggota) {
            return [
                'id' => $anggota->id,
                'kode_anggota' => $anggota->kode_anggota,
                'nama_lengkap' => $anggota->nama_lengkap,
            ];
        }, $anggota);
    }

    public function actionHapus($id)
    {
        $model = $this->cariModel($id);
        
        // Cek apakah anggota memiliki transaksi
        if ($model->getRekeningSimpanan()->count() > 0 || $model->getPinjaman()->count() > 0) {
            Yii::$app->session->setFlash('error', 'Tidak dapat menghapus anggota yang memiliki transaksi');
            return $this->redirect(['index']);
        }
        
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $pengguna = $model->pengguna;
            $model->delete();
            $pengguna->delete();
            
            $transaction->commit();
            Yii::$app->session->setFlash('success', 'Anggota berhasil dihapus');
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Terjadi kesalahan saat menghapus anggota');
        }

        return $this->redirect(['index']);
    }

    protected function cariModel($id)
    {
        if (($model = Anggota::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Anggota tidak ditemukan.');
    }
}
```

### 3. POS Controller
```php
<?php
// File: controllers/PosController.php
namespace app\controllers;

use Yii;
use app\models\Produk;
use app\models\KategoriProduk;
use app\models\PenjualanPos;
use app\models\ItemPenjualanPos;
use app\models\Anggota;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\AccessControl;

class PosController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->apakahAdmin() || Yii::$app->user->identity->apakahKasir();
                        }
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $produk = Produk::find()
            ->with('kategori')
            ->where(['aktif' => true])
            ->orderBy('nama ASC')
            ->all();

        $kategori = KategoriProduk::find()
            ->where(['aktif' => true])
            ->orderBy('nama ASC')
            ->all();

        return $this->render('index', [
            'produk' => $produk,
            'kategori' => $kategori,
        ]);
    }

    public function actionProsesPenjualan()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $request = Yii::$app->request->post();
        
        if (!isset($request['items']) || empty($request['items'])) {
            return ['success' => false, 'message' => 'Keranjang kosong'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Buat penjualan baru
            $penjualan = new PenjualanPos();
            $penjualan->nomor_penjualan = $this->buatNomorPenjualan();
            $penjualan->anggota_id = $request['anggota_id'] ?? null;
            $penjualan->kasir_id = Yii::$app->user->id;
            $penjualan->subtotal = $request['subtotal'];
            $penjualan->jumlah_pajak = $request['jumlah_pajak'];
            $penjualan->jumlah_diskon = $request['jumlah_diskon'] ?? 0;
            $penjualan->total_penjualan = $request['total_penjualan'];
            $penjualan->metode_pembayaran = $request['metode_pembayaran'];
            $penjualan->jumlah_bayar = $request['jumlah_bayar'];
            $penjualan->jumlah_kembalian = $request['jumlah_kembalian'] ?? 0;
            $penjualan->catatan = $request['catatan'] ?? '';
            
            if (!$penjualan->save()) {
                throw new \Exception('Gagal menyimpan penjualan');
            }

            // Simpan item penjualan dan update stok
            foreach ($request['items'] as $item) {
                $produk = Produk::findOne($item['id']);
                if (!$produk) {
                    throw new \Exception('Produk tidak ditemukan');
                }
                
                // Cek stok
                if ($produk->stok_tersedia < $item['qty']) {
                    throw new \Exception('Stok ' . $produk->nama . ' tidak mencukupi');
                }
                
                // Simpan item penjualan
                $itemPenjualan = new ItemPenjualanPos();
                $itemPenjualan->penjualan_id = $penjualan->id;
                $itemPenjualan->produk_id = $item['id'];
                $itemPenjualan->jumlah = $item['qty'];
                $itemPenjualan->harga_satuan = $item['price'];
                $itemPenjualan->total_harga = $item['price'] * $item['qty'];
                
                if (!$itemPenjualan->save()) {
                    throw new \Exception('Gagal menyimpan item penjualan');
                }
                
                // Update stok produk
                if (!$produk->perbaruiStok($item['qty'], 'kurangi')) {
                    throw new \Exception('Gagal memperbarui stok ' . $produk->nama);
                }
            }
            
            $transaction->commit();
            
            // Siapkan data untuk struk
            $dataPenjualan = [
                'id' => $penjualan->id,
                'nomor_penjualan' => $penjualan->nomor_penjualan,
                'tanggal_penjualan' => $penjualan->tanggal_penjualan,
                'nama_anggota' => $penjualan->anggota ? $penjualan->anggota->nama_lengkap : null,
                'nama_kasir' => Yii::$app->user->identity->nama_pengguna,
                'subtotal' => $penjualan->subtotal,
                'jumlah_pajak' => $penjualan->jumlah_pajak,
                'jumlah_diskon' => $penjualan->jumlah_diskon,
                'total_penjualan' => $penjualan->total_penjualan,
                'jumlah_bayar' => $penjualan->jumlah_bayar,
                'jumlah_kembalian' => $penjualan->jumlah_kembalian,
                'items' => array_map(function($item) {
                    $produk = Produk::findOne($item['id']);
                    return [
                        'nama_produk' => $produk->nama,
                        'jumlah' => $item['qty'],
                        'harga_satuan' => $item['price'],
                        'total_harga' => $item['price'] * $item['qty'],
                    ];
                }, $request['items'])
            ];
            
            return [
                'success' => true,
                'message' => 'Penjualan berhasil diproses',
                'penjualan' => $dataPenjualan
            ];
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function actionRiwayatPenjualan()
    {
        $penjualan = PenjualanPos::find()
            ->with(['anggota', 'kasir', 'itemPenjualanPos.produk'])
            ->orderBy('tanggal_penjualan DESC')
            ->limit(50)
            ->all();

        return $this->render('riwayat-penjualan', [
            'penjualan' => $penjualan,
        ]);
    }

    private function buatNomorPenjualan()
    {
        $prefix = 'POS';
        $tanggal = date('Ymd');
        $penjualanTerakhir = PenjualanPos::find()
            ->where(['like', 'nomor_penjualan', $prefix . $tanggal])
            ->orderBy('id DESC')
            ->one();
        
        $nomorUrut = $penjualanTerakhir ? intval(substr($penjualanTerakhir->nomor_penjualan, -4)) + 1 : 1;
        return $prefix . $tanggal . str_pad($nomorUrut, 4, '0', STR_PAD_LEFT);
    }
}
```

## Views dengan Bootstrap 5

### 1. Layout Utama
```php
<?php
// File: views/layouts/main.php
use yii\helpers\Html;
use yii\helpers\Url;

$this->beginPage() ?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= Html::encode($this->title) ?> | Koperasi Merah Putih</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Feather Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.css">
    
    <style>
        :root {
            --warna-primer: #435ebe;
            --warna-sekunder: #6c757d;
            --warna-sukses: #198754;
            --warna-bahaya: #dc3545;
            --warna-peringatan: #ffc107;
            --warna-info: #0dcaf0;
            --warna-terang: #f8f9fa;
            --warna-gelap: #212529;
            --lebar-sidebar: 260px;
        }

        .sidebar {
            width: var(--lebar-sidebar);
            height: 100vh;
            background: linear-gradient(135deg, var(--warna-primer) 0%, #364574 100%);
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand {
            color: white;
            font-size: 1.25rem;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            margin: 0.25rem 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.aktif {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }

        .main-content {
            margin-left: var(--lebar-sidebar);
            min-height: 100vh;
            background: #f8f9fa;
        }

        .topbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .kartu-statistik {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .kartu-statistik:hover {
            transform: translateY(-2px);
        }

        .ikon-statistik {
            width: 60px;
            height: 60px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .kartu-kustom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        .btn-kustom {
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .tabel-kustom {
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .tabel-kustom thead th {
            background: var(--warna-primer);
            color: white;
            border: none;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 1050;
            }
            
            .sidebar.aktif {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
        }

        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
        }

        .overlay.aktif {
            display: block;
        }
    </style>
    
    <?php $this->head() ?>
</head>
<body>
    <?php $this->beginBody() ?>
    
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="<?= Url::to(['/site/index']) ?>" class="sidebar-brand">
                    <i data-feather="home" style="margin-right: 0.5rem;"></i>
                    Koperasi Merah Putih
                </a>
            </div>
            <ul class="nav nav-pills flex-column sidebar-nav">
                <li class="nav-item">
                    <a class="nav-link <?= $this->context->id == 'site' ? 'aktif' : '' ?>" href="<?= Url::to(['/site/index']) ?>">
                        <i data-feather="grid" style="margin-right: 0.5rem;"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->context->id == 'anggota' ? 'aktif' : '' ?>" href="<?= Url::to(['/anggota/index']) ?>">
                        <i data-feather="users" style="margin-right: 0.5rem;"></i>
                        Manajemen Anggota
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->context->id == 'simpanan' ? 'aktif' : '' ?>" href="<?= Url::to(['/simpanan/index']) ?>">
                        <i data-feather="dollar-sign" style="margin-right: 0.5rem;"></i>
                        Simpanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->context->id == 'pinjaman' ? 'aktif' : '' ?>" href="<?= Url::to(['/pinjaman/index']) ?>">
                        <i data-feather="credit-card" style="margin-right: 0.5rem;"></i>
                        Pinjaman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->context->id == 'produk' ? 'aktif' : '' ?>" href="<?= Url::to(['/produk/index']) ?>">
                        <i data-feather="package" style="margin-right: 0.5rem;"></i>
                        Manajemen Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->context->id == 'pos' ? 'aktif' : '' ?>" href="<?= Url::to(['/pos/index']) ?>">
                        <i data-feather="shopping-cart" style="margin-right: 0.5rem;"></i>
                        Point of Sale
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->context->id == 'laporan' ? 'aktif' : '' ?>" href="<?= Url::to(['/laporan/index']) ?>">
                        <i data-feather="bar-chart-2" style="margin-right: 0.5rem;"></i>
                        Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $this->context->id == 'pengaturan' ? 'aktif' : '' ?>" href="<?= Url::to(['/pengaturan/index']) ?>">
                        <i data-feather="settings" style="margin-right: 0.5rem;"></i>
                        Pengaturan
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Overlay untuk mobile -->
        <div class="overlay" id="overlay"></div>

        <!-- Main Content -->
        <div class="main-content" id="main-content">
            <!-- Top Bar -->
            <div class="topbar d-flex justify-content-between align-items-center">
                <div>
                    <button class="btn btn-outline-primary d-md-none" id="sidebar-toggle">
                        <i data-feather="menu"></i>
                    </button>
                    <h4 class="mb-0 d-none d-md-block"><?= Html::encode($this->title) ?></h4>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i data-feather="user" style="margin-right: 0.25rem;"></i>
                        <?= Yii::$app->user->identity->nama_pengguna ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= Url::to(['/site/profil']) ?>">Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline']) ?>
                            <?= Html::submitButton('Logout', ['class' => 'dropdown-item']) ?>
                            <?= Html::endForm() ?>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Page Content -->
            <div class="container-fluid p-4">
                <!-- Flash Messages -->
                <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= Yii::$app->session->getFlash('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if (Yii::$app->session->hasFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= Yii::$app->session->getFlash('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?= $content ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Feather Icons -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Initialize Feather Icons
        feather.replace();

        // Sidebar Toggle untuk Mobile
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('aktif');
                overlay.classList.toggle('aktif');
            });
        }

        // Close sidebar ketika overlay diklik
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('aktif');
            overlay.classList.remove('aktif');
        });

        // Auto hide flash messages
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
    
    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
```

### 2. Dashboard View
```php
<?php
// File: views/site/index.php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Dashboard';
?>

<div class="row">
    <!-- Kartu Statistik -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="kartu-statistik">
            <div class="d-flex align-items-center">
                <div class="ikon-statistik bg-primary bg-gradient text-white me-3">
                    <i data-feather="users"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Anggota</div>
                    <div class="h4 mb-0"><?= number_format($totalAnggota) ?></div>
                    <div class="text-success small">
                        <i data-feather="trending-up" width="16" height="16"></i>
                        +<?= $anggotaBaruBulanIni ?> bulan ini
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="kartu-statistik">
            <div class="d-flex align-items-center">
                <div class="ikon-statistik bg-success bg-gradient text-white me-3">
                    <i data-feather="dollar-sign"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Simpanan</div>
                    <div class="h4 mb-0">Rp <?= number_format($totalSimpanan, 0, ',', '.') ?></div>
                    <div class="text-success small">
                        <i data-feather="trending-up" width="16" height="16"></i>
                        Berkembang stabil
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="kartu-statistik">
            <div class="d-flex align-items-center">
                <div class="ikon-statistik bg-warning bg-gradient text-white me-3">
                    <i data-feather="credit-card"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pinjaman</div>
                    <div class="h4 mb-0">Rp <?= number_format($totalPinjaman, 0, ',', '.') ?></div>
                    <div class="text-info small">
                        <?= $pinjamanAktif ?> pinjaman aktif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="kartu-statistik">
            <div class="d-flex align-items-center">
                <div class="ikon-statistik bg-info bg-gradient text-white me-3">
                    <i data-feather="shopping-cart"></i>
                </div>
                <div>
                    <div class="text-muted small">Penjualan Hari Ini</div>
                    <div class="h4 mb-0">Rp <?= number_format($penjualanHariIni, 0, ',', '.') ?></div>
                    <div class="text-success small">
                        <?= $transaksiHariIni ?> transaksi
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Grafik Pendapatan -->
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card kartu-kustom">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Grafik Pendapatan</h5>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        12 Bulan Terakhir
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">30 Hari</a></li>
                        <li><a class="dropdown-item" href="#">3 Bulan</a></li>
                        <li><a class="dropdown-item" href="#">12 Bulan</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <canvas id="grafikPendapatan" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="col-xl-4 col-lg-5 mb-4">
        <div class="card kartu-kustom">
            <div class="card-header">
                <h5 class="card-title mb-0">Aktivitas Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="aktivitas-feed">
                    <?php foreach($aktivitasTerbaru as $aktivitas): ?>
                    <div class="aktivitas-item d-flex align-items-start mb-3">
                        <div class="aktivitas-ikon me-3">
                            <div class="rounded-circle p-2 bg-<?= $aktivitas['jenis'] === 'simpanan' ? 'success' : 'primary' ?> bg-opacity-10">
                                <i data-feather="<?= $aktivitas['ikon'] ?>" class="text-<?= $aktivitas['jenis'] === 'simpanan' ? 'success' : 'primary' ?>" width="16" height="16"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="aktivitas-konten">
                                <strong><?= Html::encode($aktivitas['nama_anggota']) ?></strong>
                                <?= $aktivitas['deskripsi'] ?>
                            </div>
                            <div class="aktivitas-waktu text-muted small">
                                <?= Yii::$app->formatter->asRelativeTime($aktivitas['dibuat_pada']) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center">
                    <a href="<?= Url::to(['/aktivitas/index']) ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Produk Terlaris -->
    <div class="col-lg-6 mb-4">
        <div class="card kartu-kustom">
            <div class="card-header">
                <h5 class="card-title mb-0">Produk Terlaris</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Terjual</th>
                                <th>Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($produkTerlaris as $produk): ?>
                            <tr>
                                <td><?= Html::encode($produk['nama']) ?></td>
                                <td><?= $produk['total_terjual'] ?></td>
                                <td>Rp <?= number_format($produk['total_pendapatan'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Stok Menipis -->
    <div class="col-lg-6 mb-4">
        <div class="card kartu-kustom">
            <div class="card-header">
                <h5 class="card-title mb-0">Stok Menipis</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Stok</th>
                                <th>Min. Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($stokMenipis as $produk): ?>
                            <?php $statusStok = $produk->getStatusStok(); ?>
                            <tr>
                                <td><?= Html::encode($produk->nama) ?></td>
                                <td><?= $produk->stok_tersedia ?></td>
                                <td><?= $produk->stok_minimum ?></td>
                                <td>
                                    <span class="badge bg-<?= $statusStok['warna'] ?>">
                                        <?= $statusStok['status'] ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Grafik Pendapatan
const ctx = document.getElementById('grafikPendapatan').getContext('2d');
const grafikPendapatan = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($labelChart) ?>,
        datasets: [
            {
                label: 'Simpanan',
                data: <?= json_encode($dataSimpanan) ?>,
                borderColor: 'rgb(67, 94, 190)',
                backgroundColor: 'rgba(67, 94, 190, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            },
            {
                label: 'Penjualan POS',
                data: <?= json_encode($dataPenjualan) ?>,
                borderColor: 'rgb(25, 135, 84)',
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
            },
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value, index, values) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        },
        elements: {
            point: {
                radius: 6,
                hoverRadius: 8
            }
        }
    }
});

// Reload feather icons setelah content dimuat
feather.replace();
</script>
```

## Setup Instructions

### 1. Instalasi Yii2 Basic
```bash
# 1. Install Yii2 Basic Template
composer create-project yiisoft/yii2-app-basic koperasi-merah-putih

# 2. Masuk ke direktori project
cd koperasi-merah-putih

# 3. Konfigurasi database di config/db.php
# Edit konfigurasi database untuk PostgreSQL

# 4. Buat file migration
php yii migrate/create create_tabel_pengguna
php yii migrate/create create_tabel_anggota
php yii migrate/create create_tabel_simpanan
php yii migrate/create create_tabel_pinjaman
php yii migrate/create create_tabel_produk_pos

# 5. Jalankan migration
php yii migrate

# 6. Jalankan development server
php yii serve
```

### 2. Konfigurasi Database (config/db.php)
```php
<?php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'pgsql:host=localhost;dbname=koperasi_merah_putih',
    'username' => 'postgres',
    'password' => 'password_anda',
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    'enableSchemaCache' => true,
    'schemaCacheDuration' => 60,
    'schemaCache' => 'cache',
];
```

### 3. Konfigurasi Web (config/web.php)
```php
<?php
$config = [
    'id' => 'sistem-koperasi',
    'name' => 'Sistem Koperasi Merah Putih',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'language' => 'id-ID',
    'timezone' => 'Asia/Jakarta',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => 'kunci-validasi-cookie-anda',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\Pengguna',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => require __DIR__ . '/db.php',
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'anggota/<action:\w+>' => 'anggota/<action>',
                'pos/<action:\w+>' => 'pos/<action>',
                'simpanan/<action:\w+>' => 'simpanan/<action>',
                'pinjaman/<action:\w+>' => 'pinjaman/<action>',
            ],
        ],
        'formatter' => [
            'class' => 'yii\i18n\Formatter',
            'defaultTimeZone' => 'Asia/Jakarta',
            'timeZone' => 'Asia/Jakarta',
            'locale' => 'id-ID',
            'currencyCode' => 'IDR',
        ],
    ],
    'params' => require __DIR__ . '/params.php',
];

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
    ];
}

return $config;
```

## Fitur Lengkap yang Harus Diimplementasi

### ✅ Sudah Tersedia
- ✅ Sistem autentikasi dan manajemen pengguna
- ✅ Manajemen anggota koperasi
- ✅ Sistem simpanan (berbagai jenis)
- ✅ Sistem pinjaman dengan kalkulasi bunga
- ✅ Point of Sale (POS) system
- ✅ Manajemen produk dan inventori
- ✅ Dashboard dengan statistik
- ✅ UI Bootstrap 5 responsive
- ✅ Database PostgreSQL schema

### 🔄 Perlu Implementasi Lanjutan
- 🔄 Laporan keuangan (neraca, laba rugi)
- 🔄 Perhitungan dan pembagian SHU
- 🔄 Sistem pembayaran QRIS
- 🔄 Export laporan ke PDF/Excel
- 🔄 Notifikasi email/SMS
- 🔄 Backup dan restore data
- 🔄 Multi-bahasa
- 🔄 API untuk mobile app
- 🔄 Real-time notifications
- 🔄 Advanced reporting & analytics

## Catatan Penting

1. **Keamanan**: Semua form harus menggunakan CSRF protection Yii2
2. **Validasi**: Implementasi validasi data yang ketat di model
3. **Transaction**: Gunakan database transaction untuk operasi kompleks
4. **Logging**: Log semua aktivitas penting untuk audit trail
5. **Performance**: Implementasi caching untuk query yang sering diakses
6. **Backup**: Implementasi sistem backup otomatis
7. **Testing**: Buat unit test untuk fungsi-fungsi kritikal
8. **Documentation**: Dokumentasikan semua API dan fungsi

## Kontribusi dan Pengembangan

Dokumentasi ini menyediakan foundation lengkap untuk sistem koperasi. Pengembang dapat:

1. Menggunakan code template yang sudah ada
2. Menyesuaikan dengan kebutuhan spesifik
3. Menambahkan fitur-fitur tambahan
4. Mengintegrasikan dengan sistem eksternal
5. Melakukan customization UI/UX sesuai brand

**Total estimasi waktu pengembangan**: 4-6 bulan dengan 2-3 developer full-time.