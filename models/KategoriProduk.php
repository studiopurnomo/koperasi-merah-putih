<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Model untuk tabel kategori_produk
 *
 * @property int $id
 * @property string $nama
 * @property string $kode
 * @property string|null $deskripsi
 * @property bool $aktif
 * @property string $dibuat_pada
 *
 * @property Produk[] $produk
 */
class KategoriProduk extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kategori_produk';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama', 'kode'], 'required'],
            [['deskripsi'], 'string'],
            [['aktif'], 'boolean'],
            [['dibuat_pada'], 'safe'],
            [['nama'], 'string', 'max' => 255],
            [['kode'], 'string', 'max' => 20],
            [['kode'], 'unique'],
            [['aktif'], 'default', 'value' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama' => 'Nama Kategori',
            'kode' => 'Kode',
            'deskripsi' => 'Deskripsi',
            'aktif' => 'Status Aktif',
            'dibuat_pada' => 'Dibuat Pada',
        ];
    }

    /**
     * Gets query for [[Produk]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduk()
    {
        return $this->hasMany(Produk::class, ['kategori_id' => 'id']);
    }

    /**
     * Get total products in this category
     */
    public function getTotalProduk()
    {
        return $this->getProduk()->where(['aktif' => true])->count();
    }
}