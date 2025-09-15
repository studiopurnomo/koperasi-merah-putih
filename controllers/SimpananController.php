<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\RekeningSimpanan;
use app\models\TransaksiSimpanan;
use app\models\JenisSimpanan;
use app\models\Anggota;

/**
 * Controller untuk manajemen simpanan
 */
class SimpananController extends Controller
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
                        'matchCallback' => function ($rule, $action) {
                            return in_array(Yii::$app->user->identity->role, ['admin', 'kasir']);
                        }
                    ],
                ],
            ],
        ];
    }

    /**
     * Lists all savings accounts
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => RekeningSimpanan::find()
                ->with(['anggota', 'jenisSimpanan'])
                ->orderBy(['nomor_rekening' => SORT_ASC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * View savings account details
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Get transaction history
        $transaksiProvider = new ActiveDataProvider([
            'query' => TransaksiSimpanan::find()
                ->where(['rekening_id' => $id])
                ->with(['petugas'])
                ->orderBy(['tanggal_transaksi' => SORT_DESC]),
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('view', [
            'model' => $model,
            'transaksiProvider' => $transaksiProvider,
        ]);
    }

    /**
     * Create new savings account
     */
    public function actionCreate()
    {
        $model = new RekeningSimpanan();
        $jenisSimpanan = JenisSimpanan::find()->where(['aktif' => true])->all();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Rekening simpanan berhasil dibuat.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'jenisSimpanan' => $jenisSimpanan,
        ]);
    }

    /**
     * Update savings account
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $jenisSimpanan = JenisSimpanan::find()->where(['aktif' => true])->all();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data rekening berhasil diperbarui.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'jenisSimpanan' => $jenisSimpanan,
        ]);
    }

    /**
     * Make deposit transaction
     */
    public function actionSetoran($id)
    {
        $rekening = $this->findModel($id);
        
        if ($rekening->status !== RekeningSimpanan::STATUS_AKTIF) {
            Yii::$app->session->setFlash('error', 'Rekening tidak aktif.');
            return $this->redirect(['view', 'id' => $id]);
        }

        if (Yii::$app->request->isPost) {
            $jumlah = (float) Yii::$app->request->post('jumlah');
            $keterangan = Yii::$app->request->post('keterangan');
            
            if ($jumlah <= 0) {
                Yii::$app->session->setFlash('error', 'Jumlah setoran harus lebih dari 0.');
                return $this->redirect(['view', 'id' => $id]);
            }
            
            $transaksi = TransaksiSimpanan::createSetoran($id, $jumlah, $keterangan);
            
            if ($transaksi) {
                Yii::$app->session->setFlash('success', 'Setoran berhasil diproses.');
            } else {
                Yii::$app->session->setFlash('error', 'Gagal memproses setoran.');
            }
            
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('setoran', [
            'model' => $rekening,
        ]);
    }

    /**
     * Make withdrawal transaction
     */
    public function actionPenarikan($id)
    {
        $rekening = $this->findModel($id);
        
        if ($rekening->status !== RekeningSimpanan::STATUS_AKTIF) {
            Yii::$app->session->setFlash('error', 'Rekening tidak aktif.');
            return $this->redirect(['view', 'id' => $id]);
        }

        if (Yii::$app->request->isPost) {
            $jumlah = (float) Yii::$app->request->post('jumlah');
            $keterangan = Yii::$app->request->post('keterangan');
            
            if ($jumlah <= 0) {
                Yii::$app->session->setFlash('error', 'Jumlah penarikan harus lebih dari 0.');
                return $this->redirect(['view', 'id' => $id]);
            }
            
            if (!$rekening->canWithdraw($jumlah)) {
                Yii::$app->session->setFlash('error', 'Saldo tidak mencukupi atau akan menyebabkan saldo di bawah minimum.');
                return $this->redirect(['view', 'id' => $id]);
            }
            
            $transaksi = TransaksiSimpanan::createPenarikan($id, $jumlah, $keterangan);
            
            if ($transaksi) {
                Yii::$app->session->setFlash('success', 'Penarikan berhasil diproses.');
            } else {
                Yii::$app->session->setFlash('error', 'Gagal memproses penarikan.');
            }
            
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('penarikan', [
            'model' => $rekening,
        ]);
    }

    /**
     * Close savings account
     */
    public function actionTutup($id)
    {
        $rekening = $this->findModel($id);
        
        if (Yii::$app->request->isPost) {
            $keterangan = Yii::$app->request->post('keterangan');
            
            if ($rekening->closeAccount($keterangan)) {
                Yii::$app->session->setFlash('success', 'Rekening berhasil ditutup.');
            } else {
                Yii::$app->session->setFlash('error', 'Tidak dapat menutup rekening. Pastikan saldo adalah 0.');
            }
            
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('tutup', [
            'model' => $rekening,
        ]);
    }

    /**
     * Block savings account
     */
    public function actionBlokir($id)
    {
        $rekening = $this->findModel($id);
        
        if (Yii::$app->request->isPost) {
            $keterangan = Yii::$app->request->post('keterangan');
            
            if ($rekening->blockAccount($keterangan)) {
                Yii::$app->session->setFlash('success', 'Rekening berhasil diblokir.');
            } else {
                Yii::$app->session->setFlash('error', 'Gagal memblokir rekening.');
            }
            
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('blokir', [
            'model' => $rekening,
        ]);
    }

    /**
     * Search savings account
     */
    public function actionSearch($q = '')
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $query = RekeningSimpanan::find()
            ->joinWith(['anggota'])
            ->where(['like', 'nomor_rekening', $q])
            ->orWhere(['like', 'anggota.nama_lengkap', $q])
            ->orWhere(['like', 'anggota.kode_anggota', $q])
            ->limit(10);
        
        $accounts = [];
        foreach ($query->all() as $rekening) {
            $accounts[] = [
                'id' => $rekening->id,
                'nomor_rekening' => $rekening->nomor_rekening,
                'nama_anggota' => $rekening->anggota->nama_lengkap,
                'jenis_simpanan' => $rekening->jenisSimpanan->nama,
                'saldo' => $rekening->saldo,
                'status' => $rekening->status,
            ];
        }
        
        return $accounts;
    }

    /**
     * Monthly interest calculation
     */
    public function actionBungaBulanan()
    {
        if (Yii::$app->user->identity->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('Hanya admin yang dapat menjalankan proses ini.');
        }
        
        $accounts = RekeningSimpanan::find()
            ->where(['status' => RekeningSimpanan::STATUS_AKTIF])
            ->all();
        
        $processed = 0;
        $errors = [];
        
        foreach ($accounts as $account) {
            if ($account->addMonthlyInterest()) {
                $processed++;
            } else {
                $errors[] = "Gagal memproses bunga untuk rekening {$account->nomor_rekening}";
            }
        }
        
        if ($processed > 0) {
            Yii::$app->session->setFlash('success', "Berhasil memproses bunga untuk {$processed} rekening.");
        }
        
        if (!empty($errors)) {
            Yii::$app->session->setFlash('warning', implode('<br>', $errors));
        }
        
        return $this->redirect(['index']);
    }

    /**
     * Export savings report
     */
    public function actionExport()
    {
        $accounts = RekeningSimpanan::find()
            ->with(['anggota', 'jenisSimpanan'])
            ->orderBy(['nomor_rekening' => SORT_ASC])
            ->all();
        
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', 'application/vnd.ms-excel');
        Yii::$app->response->headers->add('Content-Disposition', 'attachment; filename="laporan-simpanan-' . date('Y-m-d') . '.xls"');
        
        return $this->renderPartial('export', [
            'accounts' => $accounts,
        ]);
    }

    /**
     * Finds the RekeningSimpanan model based on its primary key value.
     */
    protected function findModel($id)
    {
        if (($model = RekeningSimpanan::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}