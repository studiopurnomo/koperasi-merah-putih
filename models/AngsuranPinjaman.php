<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Model untuk tabel angsuran_pinjaman
 *
 * @property int $id
 * @property int $pinjaman_id
 * @property int $angsuran_ke
 * @property float $jumlah_pokok
 * @property float $jumlah_bunga
 * @property float $jumlah_total
 * @property float|null $jumlah_bayar
 * @property string $tanggal_jatuh_tempo
 * @property string|null $tanggal_bayar
 * @property string $status
 * @property float|null $denda
 * @property string|null $keterangan
 * @property int|null $petugas_id
 *
 * @property Pinjaman $pinjaman
 * @property Pengguna $petugas
 */
class AngsuranPinjaman extends ActiveRecord
{
    const STATUS_BELUM_BAYAR = 'belum_bayar';
    const STATUS_LUNAS = 'lunas';
    const STATUS_TERLAMBAT = 'terlambat';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'angsuran_pinjaman';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pinjaman_id', 'angsuran_ke', 'jumlah_pokok', 'jumlah_bunga', 'jumlah_total', 'tanggal_jatuh_tempo'], 'required'],
            [['pinjaman_id', 'angsuran_ke', 'petugas_id'], 'integer'],
            [['jumlah_pokok', 'jumlah_bunga', 'jumlah_total', 'jumlah_bayar', 'denda'], 'number'],
            [['tanggal_jatuh_tempo', 'tanggal_bayar'], 'safe'],
            [['keterangan'], 'string'],
            [['status'], 'string', 'max' => 20],
            [['status'], 'in', 'range' => [self::STATUS_BELUM_BAYAR, self::STATUS_LUNAS, self::STATUS_TERLAMBAT]],
            [['angsuran_ke'], 'integer', 'min' => 1],
            [['jumlah_pokok', 'jumlah_bunga', 'jumlah_total'], 'number', 'min' => 0],
            [['jumlah_bayar', 'denda'], 'default', 'value' => 0],
            [['status'], 'default', 'value' => self::STATUS_BELUM_BAYAR],
            [['pinjaman_id'], 'exist', 'skipOnError' => true, 'targetClass' => Pinjaman::class, 'targetAttribute' => ['pinjaman_id' => 'id']],
            [['petugas_id'], 'exist', 'skipOnError' => true, 'targetClass' => Pengguna::class, 'targetAttribute' => ['petugas_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pinjaman_id' => 'Pinjaman',
            'angsuran_ke' => 'Angsuran Ke',
            'jumlah_pokok' => 'Jumlah Pokok',
            'jumlah_bunga' => 'Jumlah Bunga',
            'jumlah_total' => 'Jumlah Total',
            'jumlah_bayar' => 'Jumlah Bayar',
            'tanggal_jatuh_tempo' => 'Tanggal Jatuh Tempo',
            'tanggal_bayar' => 'Tanggal Bayar',
            'status' => 'Status',
            'denda' => 'Denda',
            'keterangan' => 'Keterangan',
            'petugas_id' => 'Petugas',
        ];
    }

    /**
     * Gets query for [[Pinjaman]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPinjaman()
    {
        return $this->hasOne(Pinjaman::class, ['id' => 'pinjaman_id']);
    }

    /**
     * Gets query for [[Petugas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPetugas()
    {
        return $this->hasOne(Pengguna::class, ['id' => 'petugas_id']);
    }

    /**
     * Get formatted jumlah total
     */
    public function getFormattedJumlahTotal()
    {
        return Yii::$app->formatter->asCurrency($this->jumlah_total, 'IDR');
    }

    /**
     * Get formatted jumlah bayar
     */
    public function getFormattedJumlahBayar()
    {
        return Yii::$app->formatter->asCurrency($this->jumlah_bayar ?: 0, 'IDR');
    }

    /**
     * Get formatted denda
     */
    public function getFormattedDenda()
    {
        return Yii::$app->formatter->asCurrency($this->denda ?: 0, 'IDR');
    }

    /**
     * Get status label
     */
    public function getStatusLabel()
    {
        $labels = [
            self::STATUS_BELUM_BAYAR => 'Belum Bayar',
            self::STATUS_LUNAS => 'Lunas',
            self::STATUS_TERLAMBAT => 'Terlambat',
        ];
        
        return $labels[$this->status] ?? 'Tidak Diketahui';
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClass()
    {
        $classes = [
            self::STATUS_BELUM_BAYAR => 'badge-warning',
            self::STATUS_LUNAS => 'badge-success',
            self::STATUS_TERLAMBAT => 'badge-danger',
        ];
        
        return $classes[$this->status] ?? 'badge-light';
    }

    /**
     * Check if installment is overdue
     */
    public function isOverdue()
    {
        if ($this->status === self::STATUS_LUNAS) {
            return false;
        }
        
        $today = new \DateTime();
        $dueDate = new \DateTime($this->tanggal_jatuh_tempo);
        
        return $today > $dueDate;
    }

    /**
     * Get days overdue
     */
    public function getDaysOverdue()
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        
        $today = new \DateTime();
        $dueDate = new \DateTime($this->tanggal_jatuh_tempo);
        
        return $today->diff($dueDate)->days;
    }

    /**
     * Calculate penalty/denda
     */
    public function calculatePenalty($dailyPenaltyRate = 0.001)
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        
        $daysOverdue = $this->getDaysOverdue();
        return $this->jumlah_total * $dailyPenaltyRate * $daysOverdue;
    }

    /**
     * Pay installment
     */
    public function payInstallment($amount, $keterangan = null)
    {
        if ($this->status === self::STATUS_LUNAS) {
            return false; // Already paid
        }
        
        $totalDue = $this->jumlah_total + ($this->denda ?: 0);
        
        if ($amount < $totalDue) {
            return false; // Insufficient payment
        }
        
        $this->jumlah_bayar = $amount;
        $this->tanggal_bayar = date('Y-m-d H:i:s');
        $this->status = self::STATUS_LUNAS;
        $this->keterangan = $keterangan;
        $this->petugas_id = Yii::$app->user->id;
        
        return $this->save();
    }

    /**
     * Before save handler
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Update status based on due date if not explicitly set
            if ($this->status === self::STATUS_BELUM_BAYAR && $this->isOverdue()) {
                $this->status = self::STATUS_TERLAMBAT;
                
                // Calculate automatic penalty if not set
                if ($this->denda === null || $this->denda == 0) {
                    $this->denda = $this->calculatePenalty();
                }
            }
            
            return true;
        }
        return false;
    }

    /**
     * After save handler - update loan balance
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        
        // If this installment was just paid, update the loan's remaining balance
        if (isset($changedAttributes['status']) && $this->status === self::STATUS_LUNAS) {
            $this->pinjaman->sisa_pinjaman -= $this->jumlah_pokok;
            
            // Check if loan is fully paid
            $remainingInstallments = $this->pinjaman->getAngsuranPinjaman()
                ->where(['!=', 'status', self::STATUS_LUNAS])
                ->count();
                
            if ($remainingInstallments == 0) {
                $this->pinjaman->status = Pinjaman::STATUS_LUNAS;
                $this->pinjaman->sisa_pinjaman = 0;
            }
            
            $this->pinjaman->save(false);
        }
    }
}