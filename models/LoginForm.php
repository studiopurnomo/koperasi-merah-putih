<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm adalah model untuk form login
 *
 * @property-read Pengguna|null $user
 *
 */
class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_user = false;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // username dan password diperlukan
            [['username', 'password'], 'required'],
            // rememberMe harus boolean
            ['rememberMe', 'boolean'],
            // password divalidasi dengan validatePassword()
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Validasi password.
     * Method ini digunakan sebagai inline validation untuk password.
     *
     * @param string $attribute attribute yang sedang divalidasi
     * @param array $params parameter tambahan
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Username atau password salah.');
            }
        }
    }

    /**
     * Login pengguna dengan username dan password yang diberikan.
     * @return bool apakah login berhasil
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600*24*30 : 0);
        }
        return false;
    }

    /**
     * Cari pengguna berdasarkan [[username]]
     *
     * @return Pengguna|null
     */
    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = Pengguna::findByUsername($this->username);
        }

        return $this->_user;
    }

    /**
     * @return array customized attribute labels
     */
    public function attributeLabels()
    {
        return [
            'username' => 'Nama Pengguna',
            'password' => 'Password',
            'rememberMe' => 'Ingat Saya',
        ];
    }
}