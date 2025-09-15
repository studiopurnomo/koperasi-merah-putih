<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Model untuk tabel penjualan_pos
 *
 * @property int $id
 * @property string $nomor_penjualan
 * @property int|null $anggota_id
 * @property int $kasir_id
 * @property float $subtotal
 * @property float $jumlah_pajak
 * @property float $jumlah_diskon
 * @property float $total_penjualan
 * @property string $metode_pembayaran
 * @property float $jumlah_bayar
 * @property float $jumlah_kembalian
 * @property string $tanggal_penjualan
 * @property string|null $catatan
 *
 * @property Anggota $anggota
 * @property Pengguna $kasir
 * @property ItemPenjualanPos[] $itemPenjualanPos
 */
class PenjualanPos extends ActiveRecord
{
    const METODE_TUNAI = 'tunai';
    const METODE_TRANSFER = 'transfer';
    const METODE_QRIS = 'qris';
    const METODE_KARTU = 'kartu';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'penjualan_pos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nomor_penjualan', 'kasir_id', 'subtotal', 'total_penjualan', 'metode_pembayaran', 'jumlah_bayar'], 'required'],
            [['anggota_id', 'kasir_id'], 'integer'],
            [['subtotal', 'jumlah_pajak', 'jumlah_diskon', 'total_penjualan', 'jumlah_bayar', 'jumlah_kembalian'], 'number'],
            [['tanggal_penjualan'], 'safe'],
            [['catatan'], 'string'],
            [['nomor_penjualan'], 'string', 'max' => 20],
            [['metode_pembayaran'], 'string', 'max' => 20],
            [['metode_pembayaran'], 'in', 'range' => [self::METODE_TUNAI, self::METODE_TRANSFER, self::METODE_QRIS, self::METODE_KARTU]],
            [['nomor_penjualan'], 'unique'],
            [['subtotal', 'jumlah_pajak', 'jumlah_diskon', 'total_penjualan', 'jumlah_bayar', 'jumlah_kembalian'], 'default', 'value' => 0],
            [['anggota_id'], 'exist', 'skipOnError' => true, 'targetClass' => Anggota::class, 'targetAttribute' => ['anggota_id' => 'id']],
            [['kasir_id'], 'exist', 'skipOnError' => true, 'targetClass' => Pengguna::class, 'targetAttribute' => ['kasir_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nomor_penjualan' => 'Nomor Penjualan',
            'anggota_id' => 'Anggota',
            'kasir_id' => 'Kasir',
            'subtotal' => 'Subtotal',
            'jumlah_pajak' => 'Pajak',
            'jumlah_diskon' => 'Diskon',
            'total_penjualan' => 'Total Penjualan',
            'metode_pembayaran' => 'Metode Pembayaran',
            'jumlah_bayar' => 'Jumlah Bayar',
            'jumlah_kembalian' => 'Kembalian',
            'tanggal_penjualan' => 'Tanggal Penjualan',
            'catatan' => 'Catatan',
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
     * Gets query for [[Kasir]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKasir()
    {
        return $this->hasOne(Pengguna::class, ['id' => 'kasir_id']);
    }

    /**
     * Gets query for [[ItemPenjualanPos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getItemPenjualanPos()
    {
        return $this->hasMany(ItemPenjualanPos::class, ['penjualan_id' => 'id']);
    }

    /**
     * Get formatted subtotal
     */
    public function getFormattedSubtotal()
    {
        return Yii::$app->formatter->asCurrency($this->subtotal, 'IDR');
    }

    /**
     * Get formatted total
     */
    public function getFormattedTotal()
    {
        return Yii::$app->formatter->asCurrency($this->total_penjualan, 'IDR');
    }

    /**
     * Get formatted jumlah bayar
     */
    public function getFormattedJumlahBayar()
    {
        return Yii::$app->formatter->asCurrency($this->jumlah_bayar, 'IDR');
    }

    /**
     * Get formatted kembalian
     */
    public function getFormattedKembalian()
    {
        return Yii::$app->formatter->asCurrency($this->jumlah_kembalian, 'IDR');
    }

    /**
     * Get metode pembayaran label
     */
    public function getMetodePembayaranLabel()
    {
        $methods = [
            self::METODE_TUNAI => 'Tunai',
            self::METODE_TRANSFER => 'Transfer Bank',
            self::METODE_QRIS => 'QRIS',
            self::METODE_KARTU => 'Kartu Debit/Kredit',
        ];
        
        return $methods[$this->metode_pembayaran] ?? 'Tidak Diketahui';
    }

    /**
     * Get total items
     */
    public function getTotalItems()
    {
        return $this->getItemPenjualanPos()->sum('jumlah') ?: 0;
    }

    /**
     * Get profit from this sale
     */
    public function getProfit()
    {
        $profit = 0;
        foreach ($this->itemPenjualanPos as $item) {
            $profitPerItem = ($item->harga_satuan - $item->produk->harga_beli) * $item->jumlah;
            $profit += $profitPerItem;
        }
        return $profit;
    }

    /**
     * Generate nomor penjualan
     */
    public static function generateNomorPenjualan()
    {
        $prefix = 'POS' . date('Ymd');
        $sequence = Yii::$app->db->createCommand("SELECT nextval('seq_nomor_penjualan')")->queryScalar();
        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Before save handler
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                if (empty($this->nomor_penjualan)) {
                    $this->nomor_penjualan = self::generateNomorPenjualan();
                }
                if (empty($this->tanggal_penjualan)) {
                    $this->tanggal_penjualan = date('Y-m-d H:i:s');
                }
            }
            return true;
        }
        return false;
    }
}