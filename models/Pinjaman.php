<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Model untuk tabel pinjaman
 *
 * @property int $id
 * @property int $anggota_id
 * @property int $jenis_pinjaman_id
 * @property string $nomor_pinjaman
 * @property float $jumlah_pokok
 * @property float $bunga_persen
 * @property int $jangka_waktu_bulan
 * @property float $angsuran_bulanan
 * @property float $total_pinjaman
 * @property float $sisa_pinjaman
 * @property string $status_pinjaman
 * @property string $tanggal_pencairan
 * @property string $tanggal_jatuh_tempo
 * @property int $disetujui_oleh
 * @property string $tanggal_persetujuan
 * @property string $dibuat_pada
 * @property string $diperbarui_pada
 *
 * @property Anggota $anggota
 * @property JenisPinjaman $jenisPinjaman
 * @property Pengguna $disetujuiOleh
 * @property CicilanPinjaman[] $cicilanPinjaman
 */
class Pinjaman extends ActiveRecord
{
    const STATUS_AKTIF = 'aktif';
    const STATUS_LUNAS = 'lunas';
    const STATUS_MACET = 'macet';
    const STATUS_DITOLAK = 'ditolak';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pinjaman';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nomor_pinjaman', 'anggota_id', 'jumlah_pokok', 'bunga_persen', 'jangka_waktu_bulan'], 'required'],
            [['anggota_id', 'jenis_pinjaman_id', 'jangka_waktu_bulan', 'disetujui_oleh'], 'integer'],
            [['jumlah_pokok', 'bunga_persen', 'angsuran_bulanan', 'total_pinjaman', 'sisa_pinjaman'], 'number'],
            [['tanggal_pencairan', 'tanggal_jatuh_tempo', 'tanggal_persetujuan', 'dibuat_pada', 'diperbarui_pada'], 'safe'],
            [['nomor_pinjaman'], 'string', 'max' => 20],
            [['status_pinjaman'], 'string', 'max' => 20],
            [['status_pinjaman'], 'in', 'range' => [self::STATUS_AKTIF, self::STATUS_LUNAS, self::STATUS_MACET, self::STATUS_DITOLAK]],
            [['nomor_pinjaman'], 'unique'],
            [['jumlah_pokok'], 'number', 'min' => 100000], // Minimum loan 100k
            [['bunga_persen'], 'number', 'min' => 0, 'max' => 100],
            [['jangka_waktu_bulan'], 'integer', 'min' => 1, 'max' => 60], // Max 5 years
            [['angsuran_bulanan', 'total_pinjaman', 'sisa_pinjaman'], 'default', 'value' => 0],
            [['status_pinjaman'], 'default', 'value' => 'menunggu'],
            [['anggota_id'], 'exist', 'skipOnError' => true, 'targetClass' => Anggota::class, 'targetAttribute' => ['anggota_id' => 'id']],
            [['disetujui_oleh'], 'exist', 'skipOnError' => true, 'targetClass' => Pengguna::class, 'targetAttribute' => ['disetujui_oleh' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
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
            'status_pinjaman' => 'Status',
            'tanggal_pencairan' => 'Tanggal Pencairan',
            'tanggal_jatuh_tempo' => 'Tanggal Jatuh Tempo',
            'disetujui_oleh' => 'Disetujui Oleh',
            'tanggal_persetujuan' => 'Tanggal Persetujuan',
            'dibuat_pada' => 'Dibuat Pada',
            'diperbarui_pada' => 'Diperbarui Pada',
        ];
    }

    /**
     * Gets query for [[Anggota]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAnggota()
    {
        return $this->hasOne(Anggota::class, ['id' => 'anggota_id']);
    }

    /**
     * Gets query for [[DisetujuiOleh]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisetujuiOleh()
    {
        return $this->hasOne(Pengguna::class, ['id' => 'disetujui_oleh']);
    }

    /**
     * Gets query for [[AngsuranPinjaman]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAngsuranPinjaman()
    {
        return $this->hasMany(AngsuranPinjaman::class, ['pinjaman_id' => 'id']);
    }

    /**
     * Get formatted jumlah pinjaman
     */
    public function getFormattedJumlahPinjaman()
    {
        return Yii::$app->formatter->asCurrency($this->jumlah_pinjaman, 'IDR');
    }

    /**
     * Get formatted angsuran total
     */
    public function getFormattedAngsuranTotal()
    {
        return Yii::$app->formatter->asCurrency($this->angsuran_total, 'IDR');
    }

    /**
     * Get formatted sisa pinjaman
     */
    public function getFormattedSisaPinjaman()
    {
        return Yii::$app->formatter->asCurrency($this->sisa_pinjaman, 'IDR');
    }

    /**
     * Get status label
     */
    public function getStatusLabel()
    {
        $labels = [
            self::STATUS_AKTIF => 'Aktif',
            self::STATUS_LUNAS => 'Lunas',
            self::STATUS_MACET => 'Macet',
            self::STATUS_DITOLAK => 'Ditolak',
        ];
        
        return $labels[$this->status] ?? 'Tidak Diketahui';
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClass()
    {
        $classes = [
            self::STATUS_AKTIF => 'badge-primary',
            self::STATUS_LUNAS => 'badge-success',
            self::STATUS_MACET => 'badge-danger',
            self::STATUS_DITOLAK => 'badge-secondary',
        ];
        
        return $classes[$this->status] ?? 'badge-light';
    }

    /**
     * Calculate total installments paid
     */
    public function getTotalAngsuranDibayar()
    {
        return $this->getAngsuranPinjaman()
            ->where(['status' => 'lunas'])
            ->sum('jumlah_bayar') ?: 0;
    }

    /**
     * Get remaining installments count
     */
    public function getSisaAngsuran()
    {
        $totalAngsuran = $this->lama_bulan;
        $angsuranDibayar = $this->getAngsuranPinjaman()
            ->where(['status' => 'lunas'])
            ->count();
        
        return $totalAngsuran - $angsuranDibayar;
    }

    /**
     * Get progress percentage
     */
    public function getProgressPercentage()
    {
        if ($this->lama_bulan == 0) return 0;
        
        $angsuranDibayar = $this->getAngsuranPinjaman()
            ->where(['status' => 'lunas'])
            ->count();
        
        return ($angsuranDibayar / $this->lama_bulan) * 100;
    }

    /**
     * Generate nomor pinjaman
     */
    public static function generateNomorPinjaman()
    {
        $prefix = 'PJM' . date('Ymd');
        $sequence = Yii::$app->db->createCommand("SELECT nextval('seq_nomor_pinjaman')")->queryScalar();
        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate installment amounts
     */
    public function calculateInstallments()
    {
        if ($this->lama_bulan > 0) {
            // Simple flat interest calculation
            $this->angsuran_pokok = $this->jumlah_pinjaman / $this->lama_bulan;
            $this->angsuran_bunga = ($this->jumlah_pinjaman * $this->bunga_persen / 100) / $this->lama_bulan;
            $this->angsuran_total = $this->angsuran_pokok + $this->angsuran_bunga;
        }
    }

    /**
     * Before save handler
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                if (empty($this->nomor_pinjaman)) {
                    $this->nomor_pinjaman = self::generateNomorPinjaman();
                }
                if (empty($this->tanggal_pinjaman)) {
                    $this->tanggal_pinjaman = date('Y-m-d');
                }
                
                // Calculate installment amounts
                $this->calculateInstallments();
                
                // Set initial sisa_pinjaman
                $this->sisa_pinjaman = $this->jumlah_pinjaman;
                
                // Calculate due date
                if ($this->tanggal_pinjaman && $this->lama_bulan) {
                    $dueDate = new \DateTime($this->tanggal_pinjaman);
                    $dueDate->add(new \DateInterval('P' . $this->lama_bulan . 'M'));
                    $this->tanggal_jatuh_tempo = $dueDate->format('Y-m-d');
                }
            }
            return true;
        }
        return false;
    }

    /**
     * After save handler - create installment schedule
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        
        if ($insert) {
            $this->createInstallmentSchedule();
        }
    }

    /**
     * Create installment schedule
     */
    public function createInstallmentSchedule()
    {
        $startDate = new \DateTime($this->tanggal_pinjaman);
        
        for ($i = 1; $i <= $this->lama_bulan; $i++) {
            $dueDate = clone $startDate;
            $dueDate->add(new \DateInterval('P' . $i . 'M'));
            
            $angsuran = new AngsuranPinjaman();
            $angsuran->pinjaman_id = $this->id;
            $angsuran->angsuran_ke = $i;
            $angsuran->jumlah_pokok = $this->angsuran_pokok;
            $angsuran->jumlah_bunga = $this->angsuran_bunga;
            $angsuran->jumlah_total = $this->angsuran_total;
            $angsuran->tanggal_jatuh_tempo = $dueDate->format('Y-m-d');
            $angsuran->status = 'belum_bayar';
            $angsuran->save(false);
        }
    }
}