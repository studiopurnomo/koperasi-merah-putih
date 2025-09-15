<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Model untuk tabel produk
 *
 * @property int $id
 * @property int|null $kategori_id
 * @property string $nama
 * @property string $kode
 * @property string|null $barcode
 * @property string|null $deskripsi
 * @property string $satuan
 * @property float $harga_beli
 * @property float $harga_jual
 * @property int $stok_tersedia
 * @property int $stok_minimum
 * @property string|null $url_gambar
 * @property bool $aktif
 * @property string $dibuat_pada
 * @property string $diperbarui_pada
 *
 * @property KategoriProduk $kategori
 * @property ItemPenjualanPos[] $itemPenjualanPos
 */
class Produk extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'produk';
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
            [['nama', 'kode', 'harga_beli', 'harga_jual'], 'required'],
            [['kategori_id', 'stok_tersedia', 'stok_minimum'], 'integer'],
            [['deskripsi'], 'string'],
            [['harga_beli', 'harga_jual'], 'number'],
            [['aktif'], 'boolean'],
            [['dibuat_pada', 'diperbarui_pada'], 'safe'],
            [['nama', 'url_gambar'], 'string', 'max' => 255],
            [['kode'], 'string', 'max' => 50],
            [['barcode'], 'string', 'max' => 100],
            [['satuan'], 'string', 'max' => 20],
            [['kode'], 'unique'],
            [['barcode'], 'unique', 'when' => function($model) {
                return !empty($model->barcode);
            }],
            [['harga_beli', 'harga_jual'], 'compare', 'compareValue' => 0, 'operator' => '>='],
            [['stok_tersedia', 'stok_minimum'], 'default', 'value' => 0],
            [['satuan'], 'default', 'value' => 'pcs'],
            [['aktif'], 'default', 'value' => true],
            [['kategori_id'], 'exist', 'skipOnError' => true, 'targetClass' => KategoriProduk::class, 'targetAttribute' => ['kategori_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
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
            'url_gambar' => 'Gambar',
            'aktif' => 'Status Aktif',
            'dibuat_pada' => 'Dibuat Pada',
            'diperbarui_pada' => 'Diperbarui Pada',
        ];
    }

    /**
     * Gets query for [[Kategori]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKategori()
    {
        return $this->hasOne(KategoriProduk::class, ['id' => 'kategori_id']);
    }

    /**
     * Gets query for [[ItemPenjualanPos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getItemPenjualanPos()
    {
        return $this->hasMany(ItemPenjualanPos::class, ['produk_id' => 'id']);
    }

    /**
     * Generate product code
     */
    public static function generateKodeProduk($kategoriId = null)
    {
        $prefix = 'PRD';
        
        if ($kategoriId) {
            $kategori = KategoriProduk::findOne($kategoriId);
            if ($kategori) {
                $prefix = strtoupper($kategori->kode);
            }
        }
        
        $lastProduct = static::find()
            ->where(['like', 'kode', $prefix])
            ->orderBy(['kode' => SORT_DESC])
            ->one();

        if ($lastProduct) {
            $lastNumber = (int) substr($lastProduct->kode, strlen($prefix));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Get formatted harga jual
     */
    public function getFormattedHargaJual()
    {
        return Yii::$app->formatter->asCurrency($this->harga_jual, 'IDR');
    }

    /**
     * Get formatted harga beli
     */
    public function getFormattedHargaBeli()
    {
        return Yii::$app->formatter->asCurrency($this->harga_beli, 'IDR');
    }

    /**
     * Get profit margin
     */
    public function getProfitMargin()
    {
        if ($this->harga_beli > 0) {
            return (($this->harga_jual - $this->harga_beli) / $this->harga_beli) * 100;
        }
        return 0;
    }

    /**
     * Get profit amount
     */
    public function getProfitAmount()
    {
        return $this->harga_jual - $this->harga_beli;
    }

    /**
     * Check if stock is low
     */
    public function isStockLow()
    {
        return $this->stok_tersedia <= $this->stok_minimum;
    }

    /**
     * Check if product is available
     */
    public function isAvailable()
    {
        return $this->aktif && $this->stok_tersedia > 0;
    }

    /**
     * Update stock
     */
    public function updateStock($quantity, $operation = 'subtract')
    {
        if ($operation === 'add') {
            $this->stok_tersedia += $quantity;
        } else {
            $this->stok_tersedia -= $quantity;
        }
        
        return $this->save();
    }

    /**
     * Get stock status label
     */
    public function getStockStatusLabel()
    {
        if ($this->stok_tersedia <= 0) {
            return '<span class="badge bg-danger">Habis</span>';
        } elseif ($this->isStockLow()) {
            return '<span class="badge bg-warning">Rendah</span>';
        } else {
            return '<span class="badge bg-success">Tersedia</span>';
        }
    }

    /**
     * Before save handler
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && empty($this->kode)) {
                $this->kode = self::generateKodeProduk($this->kategori_id);
            }
            
            // Ensure non-negative stock
            if ($this->stok_tersedia < 0) {
                $this->stok_tersedia = 0;
            }
            
            return true;
        }
        return false;
    }
}