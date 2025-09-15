<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Model untuk tabel transaksi_simpanan
 *
 * @property int $id
 * @property int $rekening_id
 * @property string $jenis_transaksi
 * @property float $jumlah
 * @property float $saldo_sebelum
 * @property float $saldo_sesudah
 * @property string $tanggal_transaksi
 * @property string|null $keterangan
 * @property int $petugas_id
 *
 * @property RekeningSimpanan $rekening
 * @property Pengguna $petugas
 */
class TransaksiSimpanan extends ActiveRecord
{
    const JENIS_SETORAN = 'setoran';
    const JENIS_PENARIKAN = 'penarikan';
    const JENIS_BUNGA = 'bunga';
    const JENIS_ADMIN = 'admin';
    const JENIS_KOREKSI = 'koreksi';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaksi_simpanan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['rekening_id', 'jenis_transaksi', 'jumlah', 'petugas_id'], 'required'],
            [['rekening_id', 'petugas_id'], 'integer'],
            [['jumlah', 'saldo_sebelum', 'saldo_sesudah'], 'number'],
            [['tanggal_transaksi'], 'safe'],
            [['keterangan'], 'string'],
            [['jenis_transaksi'], 'string', 'max' => 20],
            [['jenis_transaksi'], 'in', 'range' => [
                self::JENIS_SETORAN, 
                self::JENIS_PENARIKAN, 
                self::JENIS_BUNGA, 
                self::JENIS_ADMIN, 
                self::JENIS_KOREKSI
            ]],
            [['jumlah'], 'number', 'min' => 0.01],
            [['saldo_sebelum', 'saldo_sesudah'], 'default', 'value' => 0],
            [['rekening_id'], 'exist', 'skipOnError' => true, 'targetClass' => RekeningSimpanan::class, 'targetAttribute' => ['rekening_id' => 'id']],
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
            'rekening_id' => 'Rekening Simpanan',
            'jenis_transaksi' => 'Jenis Transaksi',
            'jumlah' => 'Jumlah',
            'saldo_sebelum' => 'Saldo Sebelum',
            'saldo_sesudah' => 'Saldo Sesudah',
            'tanggal_transaksi' => 'Tanggal Transaksi',
            'keterangan' => 'Keterangan',
            'petugas_id' => 'Petugas',
        ];
    }

    /**
     * Gets query for [[Rekening]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRekening()
    {
        return $this->hasOne(RekeningSimpanan::class, ['id' => 'rekening_id']);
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
     * Get formatted jumlah
     */
    public function getFormattedJumlah()
    {
        return Yii::$app->formatter->asCurrency($this->jumlah, 'IDR');
    }

    /**
     * Get formatted saldo sebelum
     */
    public function getFormattedSaldoSebelum()
    {
        return Yii::$app->formatter->asCurrency($this->saldo_sebelum, 'IDR');
    }

    /**
     * Get formatted saldo sesudah
     */
    public function getFormattedSaldoSesudah()
    {
        return Yii::$app->formatter->asCurrency($this->saldo_sesudah, 'IDR');
    }

    /**
     * Get jenis transaksi label
     */
    public function getJenisTransaksiLabel()
    {
        $labels = [
            self::JENIS_SETORAN => 'Setoran',
            self::JENIS_PENARIKAN => 'Penarikan',
            self::JENIS_BUNGA => 'Bunga',
            self::JENIS_ADMIN => 'Biaya Admin',
            self::JENIS_KOREKSI => 'Koreksi',
        ];
        
        return $labels[$this->jenis_transaksi] ?? 'Tidak Diketahui';
    }

    /**
     * Get transaction type badge class
     */
    public function getTransactionBadgeClass()
    {
        $classes = [
            self::JENIS_SETORAN => 'badge-success',
            self::JENIS_PENARIKAN => 'badge-danger',
            self::JENIS_BUNGA => 'badge-info',
            self::JENIS_ADMIN => 'badge-warning',
            self::JENIS_KOREKSI => 'badge-secondary',
        ];
        
        return $classes[$this->jenis_transaksi] ?? 'badge-light';
    }

    /**
     * Check if transaction is credit (adds to balance)
     */
    public function isCredit()
    {
        return in_array($this->jenis_transaksi, [self::JENIS_SETORAN, self::JENIS_BUNGA, self::JENIS_KOREKSI]);
    }

    /**
     * Check if transaction is debit (reduces balance)
     */
    public function isDebit()
    {
        return in_array($this->jenis_transaksi, [self::JENIS_PENARIKAN, self::JENIS_ADMIN]);
    }

    /**
     * Before save handler
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                if (empty($this->tanggal_transaksi)) {
                    $this->tanggal_transaksi = date('Y-m-d H:i:s');
                }
                
                // Set saldo sebelum from current account balance
                if ($this->rekening) {
                    $this->saldo_sebelum = $this->rekening->saldo;
                    
                    // Calculate saldo sesudah
                    if ($this->isCredit()) {
                        $this->saldo_sesudah = $this->saldo_sebelum + $this->jumlah;
                    } else {
                        $this->saldo_sesudah = $this->saldo_sebelum - $this->jumlah;
                    }
                }
            }
            return true;
        }
        return false;
    }

    /**
     * After save handler - update account balance
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        
        if ($insert && $this->rekening) {
            // Update account balance
            $this->rekening->saldo = $this->saldo_sesudah;
            $this->rekening->tanggal_transaksi_terakhir = $this->tanggal_transaksi;
            $this->rekening->save(false);
        }
    }

    /**
     * Static method to create setoran
     */
    public static function createSetoran($rekeningId, $jumlah, $keterangan = null)
    {
        $transaksi = new self();
        $transaksi->rekening_id = $rekeningId;
        $transaksi->jenis_transaksi = self::JENIS_SETORAN;
        $transaksi->jumlah = $jumlah;
        $transaksi->keterangan = $keterangan;
        $transaksi->petugas_id = Yii::$app->user->id;
        
        return $transaksi->save() ? $transaksi : false;
    }

    /**
     * Static method to create penarikan
     */
    public static function createPenarikan($rekeningId, $jumlah, $keterangan = null)
    {
        $rekening = RekeningSimpanan::findOne($rekeningId);
        if (!$rekening || $rekening->saldo < $jumlah) {
            return false; // Insufficient balance
        }
        
        $transaksi = new self();
        $transaksi->rekening_id = $rekeningId;
        $transaksi->jenis_transaksi = self::JENIS_PENARIKAN;
        $transaksi->jumlah = $jumlah;
        $transaksi->keterangan = $keterangan;
        $transaksi->petugas_id = Yii::$app->user->id;
        
        return $transaksi->save() ? $transaksi : false;
    }
}