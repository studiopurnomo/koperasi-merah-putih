<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Model untuk tabel item_penjualan_pos
 *
 * @property int $id
 * @property int $penjualan_id
 * @property int $produk_id
 * @property int $jumlah
 * @property float $harga_satuan
 * @property float $subtotal
 * @property float $diskon
 * @property float $total
 *
 * @property PenjualanPos $penjualan
 * @property Produk $produk
 */
class ItemPenjualanPos extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'item_penjualan_pos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['penjualan_id', 'produk_id', 'jumlah', 'harga_satuan'], 'required'],
            [['penjualan_id', 'produk_id', 'jumlah'], 'integer'],
            [['harga_satuan', 'subtotal', 'diskon', 'total'], 'number'],
            [['jumlah'], 'integer', 'min' => 1],
            [['harga_satuan', 'subtotal', 'diskon', 'total'], 'default', 'value' => 0],
            [['penjualan_id'], 'exist', 'skipOnError' => true, 'targetClass' => PenjualanPos::class, 'targetAttribute' => ['penjualan_id' => 'id']],
            [['produk_id'], 'exist', 'skipOnError' => true, 'targetClass' => Produk::class, 'targetAttribute' => ['produk_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'penjualan_id' => 'Penjualan',
            'produk_id' => 'Produk',
            'jumlah' => 'Jumlah',
            'harga_satuan' => 'Harga Satuan',
            'subtotal' => 'Subtotal',
            'diskon' => 'Diskon',
            'total' => 'Total',
        ];
    }

    /**
     * Gets query for [[Penjualan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPenjualan()
    {
        return $this->hasOne(PenjualanPos::class, ['id' => 'penjualan_id']);
    }

    /**
     * Gets query for [[Produk]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduk()
    {
        return $this->hasOne(Produk::class, ['id' => 'produk_id']);
    }

    /**
     * Get formatted harga satuan
     */
    public function getFormattedHargaSatuan()
    {
        return Yii::$app->formatter->asCurrency($this->harga_satuan, 'IDR');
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
        return Yii::$app->formatter->asCurrency($this->total, 'IDR');
    }

    /**
     * Get formatted diskon
     */
    public function getFormattedDiskon()
    {
        return Yii::$app->formatter->asCurrency($this->diskon, 'IDR');
    }

    /**
     * Calculate total before save
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Calculate subtotal
            $this->subtotal = $this->harga_satuan * $this->jumlah;
            
            // Calculate total after discount
            $this->total = $this->subtotal - $this->diskon;
            
            return true;
        }
        return false;
    }

    /**
     * Update product stock after save
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        
        if ($insert) {
            // Reduce product stock
            $this->produk->updateCounters(['stok' => -$this->jumlah]);
        } else if (isset($changedAttributes['jumlah'])) {
            // Adjust stock based on quantity change
            $oldQuantity = $changedAttributes['jumlah'];
            $quantityDiff = $this->jumlah - $oldQuantity;
            $this->produk->updateCounters(['stok' => -$quantityDiff]);
        }
    }

    /**
     * Restore product stock after delete
     */
    public function afterDelete()
    {
        parent::afterDelete();
        
        // Restore product stock
        $this->produk->updateCounters(['stok' => $this->jumlah]);
    }

    /**
     * Get profit for this item
     */
    public function getProfit()
    {
        if ($this->produk) {
            return ($this->harga_satuan - $this->produk->harga_beli) * $this->jumlah;
        }
        return 0;
    }

    /**
     * Get profit margin percentage
     */
    public function getProfitMargin()
    {
        if ($this->produk && $this->produk->harga_beli > 0) {
            return (($this->harga_satuan - $this->produk->harga_beli) / $this->produk->harga_beli) * 100;
        }
        return 0;
    }
}