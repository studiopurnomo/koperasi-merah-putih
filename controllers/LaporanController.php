<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

/**
 * LaporanController implements the CRUD actions for reports.
 */
class LaporanController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all reports.
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Laporan Keuangan
     */
    public function actionKeuangan()
    {
        return $this->render('keuangan');
    }

    /**
     * Laporan Anggota
     */
    public function actionAnggota()
    {
        return $this->render('anggota');
    }

    /**
     * Laporan Simpanan
     */
    public function actionSimpanan()
    {
        return $this->render('simpanan');
    }

    /**
     * Laporan Pinjaman
     */
    public function actionPinjaman()
    {
        return $this->render('pinjaman');
    }

    /**
     * Laporan Transaksi
     */
    public function actionTransaksi()
    {
        return $this->render('transaksi');
    }
}