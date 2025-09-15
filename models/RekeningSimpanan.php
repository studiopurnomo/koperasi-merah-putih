<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Model untuk tabel rekening_simpanan
 *
 * @property int $id
 * @property int $anggota_id
 * @property int $jenis_simpanan_id
 * @property string $nomor_rekening
 * @property float $saldo
 * @property string|null $tanggal_transaksi_terakhir
 * @property string $status_rekening
 * @property string $dibuat_pada
 * @property string $diperbarui_pada
 *
 * @property Anggota $anggota
 * @property JenisSimpanan $jenisSimpanan
 * @property TransaksiSimpanan[] $transaksiSimpanan
 */
class RekeningSimpanan extends ActiveRecord
{
    const STATUS_AKTIF = 'aktif';
    const STATUS_DITUTUP = 'ditutup';
    const STATUS_DIBLOKIR = 'diblokir';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rekening_simpanan';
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
            [['anggota_id', 'jenis_simpanan_id', 'nomor_rekening'], 'required'],
            [['anggota_id', 'jenis_simpanan_id'], 'integer'],
            [['saldo'], 'number'],
            [['tanggal_transaksi_terakhir', 'dibuat_pada', 'diperbarui_pada'], 'safe'],
            [['nomor_rekening'], 'string', 'max' => 20],
            [['status_rekening'], 'string', 'max' => 20],
            [['status_rekening'], 'in', 'range' => [self::STATUS_AKTIF, self::STATUS_DITUTUP, self::STATUS_DIBLOKIR]],
            [['nomor_rekening'], 'unique'],
            [['saldo'], 'default', 'value' => 0],
            [['status_rekening'], 'default', 'value' => self::STATUS_AKTIF],
            [['anggota_id'], 'exist', 'skipOnError' => true, 'targetClass' => Anggota::class, 'targetAttribute' => ['anggota_id' => 'id']],
            [['jenis_simpanan_id'], 'exist', 'skipOnError' => true, 'targetClass' => JenisSimpanan::class, 'targetAttribute' => ['jenis_simpanan_id' => 'id']],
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
            'jenis_simpanan_id' => 'Jenis Simpanan',
            'nomor_rekening' => 'Nomor Rekening',
            'saldo' => 'Saldo',
            'tanggal_transaksi_terakhir' => 'Transaksi Terakhir',
            'status_rekening' => 'Status Rekening',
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
     * Gets query for [[JenisSimpanan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJenisSimpanan()
    {
        return $this->hasOne(JenisSimpanan::class, ['id' => 'jenis_simpanan_id']);
    }

    /**
     * Gets query for [[TransaksiSimpanan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransaksiSimpanan()
    {
        return $this->hasMany(TransaksiSimpanan::class, ['rekening_simpanan_id' => 'id']);
    }

    /**
     * Generate nomor rekening otomatis
     */
    public static function generateNomorRekening()
    {
        $prefix = date('y'); // 2 digit tahun
        $sequence = Yii::$app->db->createCommand("SELECT nextval('seq_nomor_rekening')")->queryScalar();
        return $prefix . str_pad($sequence, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Get status label
     */
    public function getStatusLabel()
    {
        $statuses = [
            self::STATUS_AKTIF => 'Aktif',
            self::STATUS_DITUTUP => 'Ditutup',
            self::STATUS_DIBLOKIR => 'Diblokir',
        ];
        
        return $statuses[$this->status_rekening] ?? 'Tidak Diketahui';
    }

    /**
     * Get formatted saldo
     */
    public function getFormattedSaldo()
    {
        return Yii::$app->formatter->asCurrency($this->saldo, 'IDR');
    }

    /**
     * Check if can perform transaction
     */
    public function canPerformTransaction()
    {
        return $this->status_rekening === self::STATUS_AKTIF;
    }

    /**
     * Add transaction
     */
    public function addTransaction($jenis, $jumlah, $keterangan = '', $prosesOleh = null)
    {
        if (!$this->canPerformTransaction()) {
            throw new \Exception('Rekening tidak aktif untuk transaksi');
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $saldoBaru = $this->saldo;
            
            if ($jenis === 'kredit') {
                $saldoBaru += $jumlah;
            } elseif ($jenis === 'debit') {
                if ($saldoBaru < $jumlah) {
                    throw new \Exception('Saldo tidak mencukupi');
                }
                $saldoBaru -= $jumlah;
            }

            // Create transaction record
            $transaksi = new TransaksiSimpanan();
            $transaksi->rekening_simpanan_id = $this->id;
            $transaksi->jenis_transaksi = $jenis;
            $transaksi->jumlah = $jumlah;
            $transaksi->saldo_setelah = $saldoBaru;
            $transaksi->keterangan = $keterangan;
            $transaksi->diproses_oleh = $prosesOleh ?: Yii::$app->user->id;
            $transaksi->nomor_referensi = 'TRX' . date('YmdHis') . mt_rand(1000, 9999);

            if (!$transaksi->save()) {
                throw new \Exception('Gagal menyimpan transaksi');
            }

            // Update account balance
            $this->saldo = $saldoBaru;
            $this->tanggal_transaksi_terakhir = date('Y-m-d H:i:s');

            if (!$this->save()) {
                throw new \Exception('Gagal mengupdate saldo rekening');
            }

            $transaction->commit();
            return $transaksi;

        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * Before save handler
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && empty($this->nomor_rekening)) {
                $this->nomor_rekening = self::generateNomorRekening();
            }
            return true;
        }
        return false;
    }
}