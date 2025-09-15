<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Model untuk tabel anggota
 *
 * @property int $id
 * @property int|null $pengguna_id
 * @property string $kode_anggota
 * @property string $nama_lengkap
 * @property string $no_ktp
 * @property string|null $telepon
 * @property string|null $alamat
 * @property string $tanggal_bergabung
 * @property string $status_anggota
 * @property string|null $nama_kontak_darurat
 * @property string|null $telepon_kontak_darurat
 * @property string|null $pekerjaan
 * @property float|null $penghasilan_bulanan
 * @property string|null $foto_profil
 * @property string $dibuat_pada
 * @property string $diperbarui_pada
 *
 * @property Pengguna $pengguna
 * @property RekeningSimpanan[] $rekeningSimpanan
 * @property Pinjaman[] $pinjaman
 */
class Anggota extends ActiveRecord
{
    const STATUS_AKTIF = 'aktif';
    const STATUS_TIDAK_AKTIF = 'tidak_aktif';
    const STATUS_KELUAR = 'keluar';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'anggota';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'dibuat_pada',
                'updatedAtAttribute' => 'diperbarui_pada',
                'value' => function() {
                    return date('Y-m-d H:i:s');
                }
            ]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['kode_anggota', 'nama_lengkap', 'no_ktp'], 'required'],
            [['pengguna_id'], 'integer'],
            [['alamat'], 'string'],
            [['tanggal_bergabung', 'dibuat_pada', 'diperbarui_pada'], 'safe'],
            [['penghasilan_bulanan'], 'number'],
            [['kode_anggota'], 'string', 'max' => 20],
            [['nama_lengkap', 'nama_kontak_darurat', 'pekerjaan', 'foto_profil'], 'string', 'max' => 255],
            [['no_ktp', 'status_anggota'], 'string', 'max' => 20],
            [['telepon', 'telepon_kontak_darurat'], 'string', 'max' => 15],
            [['status_anggota'], 'in', 'range' => [self::STATUS_AKTIF, self::STATUS_TIDAK_AKTIF, self::STATUS_KELUAR]],
            [['kode_anggota'], 'unique'],
            [['no_ktp'], 'unique'],
            [['pengguna_id'], 'unique'],
            [['pengguna_id'], 'exist', 'skipOnError' => true, 'targetClass' => Pengguna::class, 'targetAttribute' => ['pengguna_id' => 'id']],
            [['telepon', 'telepon_kontak_darurat'], 'match', 'pattern' => '/^[0-9+\-\s]*$/'],
            [['no_ktp'], 'match', 'pattern' => '/^\d{16}$/'],
            [['penghasilan_bulanan'], 'default', 'value' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pengguna_id' => 'Pengguna ID',
            'kode_anggota' => 'Kode Anggota',
            'nama_lengkap' => 'Nama Lengkap',
            'no_ktp' => 'No. KTP',
            'telepon' => 'Telepon',
            'alamat' => 'Alamat',
            'tanggal_bergabung' => 'Tanggal Bergabung',
            'status_anggota' => 'Status Anggota',
            'nama_kontak_darurat' => 'Nama Kontak Darurat',
            'telepon_kontak_darurat' => 'Telepon Kontak Darurat',
            'pekerjaan' => 'Pekerjaan',
            'penghasilan_bulanan' => 'Penghasilan Bulanan',
            'foto_profil' => 'Foto Profil',
            'dibuat_pada' => 'Dibuat Pada',
            'diperbarui_pada' => 'Diperbarui Pada',
        ];
    }

    /**
     * Gets query for [[Pengguna]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPengguna()
    {
        return $this->hasOne(Pengguna::class, ['id' => 'pengguna_id']);
    }

    /**
     * Gets query for [[RekeningSimpanan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRekeningSimpanan()
    {
        return $this->hasMany(RekeningSimpanan::class, ['anggota_id' => 'id']);
    }

    /**
     * Gets query for [[Pinjaman]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPinjaman()
    {
        return $this->hasMany(Pinjaman::class, ['anggota_id' => 'id']);
    }

    /**
     * Generate kode anggota otomatis
     */
    public static function generateKodeAnggota()
    {
        $prefix = 'AGT';
        $lastAnggota = static::find()
            ->where(['like', 'kode_anggota', $prefix])
            ->orderBy(['kode_anggota' => SORT_DESC])
            ->one();

        if ($lastAnggota) {
            $lastNumber = (int) substr($lastAnggota->kode_anggota, strlen($prefix));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Get status label
     */
    public function getStatusLabel()
    {
        $statuses = [
            self::STATUS_AKTIF => 'Aktif',
            self::STATUS_TIDAK_AKTIF => 'Tidak Aktif',
            self::STATUS_KELUAR => 'Keluar',
        ];
        
        return $statuses[$this->status_anggota] ?? 'Tidak Diketahui';
    }

    /**
     * Get status (alias for status_anggota)
     */
    public function getStatus()
    {
        return $this->status_anggota;
    }

    /**
     * Get total simpanan
     */
    public function getTotalSimpanan()
    {
        return (float) $this->getRekeningSimpanan()
            ->where(['status_rekening' => 'aktif'])
            ->sum('saldo') ?: 0;
    }

    /**
     * Get total pinjaman aktif
     */
    public function getTotalPinjamanAktif()
    {
        return (float) $this->getPinjaman()
            ->where(['status_pinjaman' => 'aktif'])
            ->sum('sisa_pinjaman') ?: 0;
    }

    /**
     * Check if anggota dapat mengajukan pinjaman
     */
    public function canApplyLoan()
    {
        if ($this->status_anggota !== self::STATUS_AKTIF) {
            return false;
        }

        // Check if has overdue loans
        $overdueLoan = $this->getPinjaman()
            ->where(['status_pinjaman' => 'bermasalah'])
            ->exists();

        return !$overdueLoan;
    }

    /**
     * Get formatted penghasilan
     */
    public function getFormattedPenghasilan()
    {
        return Yii::$app->formatter->asCurrency($this->penghasilan_bulanan, 'IDR');
    }

    /**
     * Before save handler
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && empty($this->kode_anggota)) {
                $this->kode_anggota = self::generateKodeAnggota();
            }
            if ($insert && empty($this->tanggal_bergabung)) {
                $this->tanggal_bergabung = date('Y-m-d');
            }
            return true;
        }
        return false;
    }
}