<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Model untuk tabel jenis_simpanan
 *
 * @property int $id
 * @property string $nama
 * @property string $kode
 * @property string|null $deskripsi
 * @property float $bunga_persen
 * @property float $saldo_minimum
 * @property float $batas_penarikan
 * @property bool $aktif
 * @property string $dibuat_pada
 *
 * @property RekeningSimpanan[] $rekeningSimpanan
 */
class JenisSimpanan extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jenis_simpanan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama', 'kode'], 'required'],
            [['deskripsi'], 'string'],
            [['bunga_persen', 'saldo_minimum', 'batas_penarikan'], 'number'],
            [['aktif'], 'boolean'],
            [['dibuat_pada'], 'safe'],
            [['nama'], 'string', 'max' => 255],
            [['kode'], 'string', 'max' => 10],
            [['kode'], 'unique'],
            [['bunga_persen', 'saldo_minimum', 'batas_penarikan'], 'default', 'value' => 0],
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
            'nama' => 'Nama Jenis Simpanan',
            'kode' => 'Kode',
            'deskripsi' => 'Deskripsi',
            'bunga_persen' => 'Bunga (%)',
            'saldo_minimum' => 'Saldo Minimum',
            'batas_penarikan' => 'Batas Penarikan',
            'aktif' => 'Status Aktif',
            'dibuat_pada' => 'Dibuat Pada',
        ];
    }

    /**
     * Gets query for [[RekeningSimpanan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRekeningSimpanan()
    {
        return $this->hasMany(RekeningSimpanan::class, ['jenis_simpanan_id' => 'id']);
    }

    /**
     * Get formatted bunga
     */
    public function getFormattedBunga()
    {
        return number_format($this->bunga_persen, 2) . '%';
    }

    /**
     * Get formatted saldo minimum
     */
    public function getFormattedSaldoMinimum()
    {
        return Yii::$app->formatter->asCurrency($this->saldo_minimum, 'IDR');
    }
}