<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Anggota;
use app\models\RekeningSimpanan;
use app\models\Pinjaman;
use app\models\PenjualanPos;
use app\models\Produk;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'index'],
                'rules' => [
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $this->view->title = 'Dashboard';

        // Statistik untuk dashboard
        $totalAnggota = Anggota::find()->where(['status_anggota' => 'aktif'])->count();
        $totalSimpanan = RekeningSimpanan::find()
            ->where(['status_rekening' => 'aktif'])
            ->sum('saldo') ?: 0;
        $totalPinjaman = Pinjaman::find()
            ->where(['status_pinjaman' => 'aktif'])
            ->sum('sisa_pinjaman') ?: 0;
        
        // Penjualan hari ini
        $penjualanHariIni = PenjualanPos::find()
            ->where(['>=', 'tanggal_penjualan', date('Y-m-d 00:00:00')])
            ->sum('total_penjualan') ?: 0;

        // Anggota baru bulan ini
        $anggotaBaruBulanIni = Anggota::find()
            ->where(['>=', 'tanggal_bergabung', date('Y-m-01')])
            ->count();

        // Pinjaman yang jatuh tempo minggu ini
        $pinjamanJatuhTempo = Pinjaman::find()
            ->where(['status_pinjaman' => 'aktif'])
            ->andWhere(['between', 'tanggal_jatuh_tempo', date('Y-m-d'), date('Y-m-d', strtotime('+7 days'))])
            ->count();

        // Produk dengan stok rendah
        $produkStokRendah = Produk::find()
            ->where(['<=', 'stok_tersedia', new \yii\db\Expression('stok_minimum')])
            ->andWhere(['aktif' => true])
            ->count();

        // Data untuk grafik penjualan 7 hari terakhir
        $salesData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $sales = PenjualanPos::find()
                ->where(['>=', 'tanggal_penjualan', $date . ' 00:00:00'])
                ->andWhere(['<', 'tanggal_penjualan', date('Y-m-d', strtotime($date . ' +1 day')) . ' 00:00:00'])
                ->sum('total_penjualan') ?: 0;
            
            $salesData[] = [
                'date' => $date,
                'sales' => (float) $sales
            ];
        }

        // Transaksi terakhir
        $transaksiTerakhir = PenjualanPos::find()
            ->with(['kasir'])
            ->orderBy(['tanggal_penjualan' => SORT_DESC])
            ->limit(5)
            ->all();

        return $this->render('index', [
            'totalAnggota' => $totalAnggota,
            'totalSimpanan' => $totalSimpanan,
            'totalPinjaman' => $totalPinjaman,
            'penjualanHariIni' => $penjualanHariIni,
            'anggotaBaruBulanIni' => $anggotaBaruBulanIni,
            'pinjamanJatuhTempo' => $pinjamanJatuhTempo,
            'produkStokRendah' => $produkStokRendah,
            'salesData' => $salesData,
            'transaksiTerakhir' => $transaksiTerakhir,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        $this->layout = 'login';
        
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            Yii::$app->session->setFlash('success', 'Selamat datang, ' . Yii::$app->user->identity->nama_pengguna . '!');
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();
        Yii::$app->session->setFlash('info', 'Anda telah berhasil logout.');

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * AJAX action untuk mendapatkan data dashboard
     */
    public function actionGetDashboardStats()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->user->can('viewDashboard')) {
            return ['error' => 'Access denied'];
        }

        $stats = [
            'totalAnggota' => Anggota::find()->where(['status_anggota' => 'aktif'])->count(),
            'totalSimpanan' => (float) (RekeningSimpanan::find()
                ->where(['status_rekening' => 'aktif'])
                ->sum('saldo') ?: 0),
            'totalPinjaman' => (float) (Pinjaman::find()
                ->where(['status_pinjaman' => 'aktif'])
                ->sum('sisa_pinjaman') ?: 0),
            'penjualanHariIni' => (float) (PenjualanPos::find()
                ->where(['>=', 'tanggal_penjualan', date('Y-m-d 00:00:00')])
                ->sum('total_penjualan') ?: 0),
        ];

        return $stats;
    }

    /**
     * Error action
     */
    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;
        if ($exception !== null) {
            return $this->render('error', ['exception' => $exception]);
        }
    }
}