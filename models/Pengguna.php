<?php

namespace app\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Model untuk tabel pengguna
 *
 * @property int $id
 * @property string $nama_pengguna
 * @property string $email
 * @property string $kata_sandi_hash
 * @property string $kunci_autentikasi
 * @property string|null $token_reset_sandi
 * @property int $status
 * @property string $peran
 * @property string $dibuat_pada
 * @property string $diperbarui_pada
 *
 * @property Anggota $anggota
 */
class Pengguna extends ActiveRecord implements IdentityInterface
{
    const STATUS_DIHAPUS = 0;
    const STATUS_TIDAK_AKTIF = 9;
    const STATUS_AKTIF = 10;

    const PERAN_ADMIN = 'admin';
    const PERAN_KASIR = 'kasir';
    const PERAN_ANGGOTA = 'anggota';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pengguna';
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
            [['nama_pengguna', 'email', 'kata_sandi_hash', 'kunci_autentikasi'], 'required'],
            [['status'], 'integer'],
            [['dibuat_pada', 'diperbarui_pada'], 'safe'],
            [['nama_pengguna', 'email', 'kata_sandi_hash', 'token_reset_sandi'], 'string', 'max' => 255],
            [['kunci_autentikasi'], 'string', 'max' => 32],
            [['peran'], 'string', 'max' => 50],
            [['peran'], 'in', 'range' => [self::PERAN_ADMIN, self::PERAN_KASIR, self::PERAN_ANGGOTA]],
            [['status'], 'in', 'range' => [self::STATUS_AKTIF, self::STATUS_TIDAK_AKTIF, self::STATUS_DIHAPUS]],
            [['nama_pengguna'], 'unique'],
            [['email'], 'unique'],
            [['email'], 'email'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama_pengguna' => 'Nama Pengguna',
            'email' => 'Email',
            'kata_sandi_hash' => 'Password',
            'kunci_autentikasi' => 'Auth Key',
            'token_reset_sandi' => 'Password Reset Token',
            'status' => 'Status',
            'peran' => 'Peran',
            'dibuat_pada' => 'Dibuat Pada',
            'diperbarui_pada' => 'Diperbarui Pada',
        ];
    }

    /**
     * Getter untuk property role (alias untuk peran)
     * @return string
     */
    public function getRole()
    {
        return $this->peran;
    }

    /**
     * Setter untuk property role (alias untuk peran)
     * @param string $value
     */
    public function setRole($value)
    {
        $this->peran = $value;
    }

    /**
     * Implementasi IdentityInterface
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_AKTIF]);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

    /**
     * Cari pengguna berdasarkan nama pengguna
     */
    public static function findByUsername($username)
    {
        return static::findOne(['nama_pengguna' => $username, 'status' => self::STATUS_AKTIF]);
    }

    /**
     * Cari pengguna berdasarkan password reset token
     */
    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'token_reset_sandi' => $token,
            'status' => self::STATUS_AKTIF,
        ]);
    }

    /**
     * Cek apakah password reset token valid
     */
    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'] ?? 3600;

        return $timestamp + $expire >= time();
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->kunci_autentikasi;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validasi password
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->kata_sandi_hash);
    }

    /**
     * Set password
     */
    public function setPassword($password)
    {
        $this->kata_sandi_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generate auth key
     */
    public function generateAuthKey()
    {
        $this->kunci_autentikasi = Yii::$app->security->generateRandomString();
    }

    /**
     * Generate password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->token_reset_sandi = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Remove password reset token
     */
    public function removePasswordResetToken()
    {
        $this->token_reset_sandi = null;
    }

    /**
     * Get relasi anggota
     */
    public function getAnggota()
    {
        return $this->hasOne(Anggota::class, ['pengguna_id' => 'id']);
    }

    /**
     * Helper methods
     */
    public function isAdmin()
    {
        return $this->peran === self::PERAN_ADMIN;
    }

    public function isKasir()
    {
        return $this->peran === self::PERAN_KASIR;
    }

    public function isAnggota()
    {
        return $this->peran === self::PERAN_ANGGOTA;
    }

    public function getNamaPeran()
    {
        $roles = [
            self::PERAN_ADMIN => 'Administrator',
            self::PERAN_KASIR => 'Kasir',
            self::PERAN_ANGGOTA => 'Anggota',
        ];
        
        return $roles[$this->peran] ?? 'Tidak Diketahui';
    }

    public function getStatusLabel()
    {
        $statuses = [
            self::STATUS_AKTIF => 'Aktif',
            self::STATUS_TIDAK_AKTIF => 'Tidak Aktif',
            self::STATUS_DIHAPUS => 'Dihapus',
        ];
        
        return $statuses[$this->status] ?? 'Tidak Diketahui';
    }

    /**
     * Before save handler
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && empty($this->kunci_autentikasi)) {
                $this->generateAuthKey();
            }
            return true;
        }
        return false;
    }
}