<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\Anggota;
use app\models\RekeningSimpanan;
use app\models\Pinjaman;
use app\models\JenisSimpanan;

/**
 * Controller untuk manajemen anggota
 */
class AnggotaController extends Controller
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
                            return Yii::$app->user->identity->role === 'admin';
                        }
                    ],
                ],
            ],
        ];
    }

    /**
     * Lists all Anggota models.
     * @return mixed
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Anggota::find()->orderBy(['nama_lengkap' => SORT_ASC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Anggota model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Get member's savings accounts
        $simpananProvider = new ActiveDataProvider([
            'query' => RekeningSimpanan::find()->where(['anggota_id' => $id]),
            'pagination' => ['pageSize' => 10],
        ]);
        
        // Get member's loans
        $pinjamanProvider = new ActiveDataProvider([
            'query' => Pinjaman::find()->where(['anggota_id' => $id]),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('view', [
            'model' => $model,
            'simpananProvider' => $simpananProvider,
            'pinjamanProvider' => $pinjamanProvider,
        ]);
    }

    /**
     * Creates a new Anggota model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Anggota();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Anggota berhasil ditambahkan.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Anggota model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data anggota berhasil diperbarui.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Anggota model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Check if member has active accounts or loans
        $activeAccounts = RekeningSimpanan::find()
            ->where(['anggota_id' => $id, 'status' => RekeningSimpanan::STATUS_AKTIF])
            ->count();
        
        $activeLoans = Pinjaman::find()
            ->where(['anggota_id' => $id, 'status' => Pinjaman::STATUS_AKTIF])
            ->count();
        
        if ($activeAccounts > 0 || $activeLoans > 0) {
            Yii::$app->session->setFlash('error', 'Tidak dapat menghapus anggota yang masih memiliki rekening aktif atau pinjaman aktif.');
            return $this->redirect(['view', 'id' => $id]);
        }
        
        $model->delete();
        Yii::$app->session->setFlash('success', 'Anggota berhasil dihapus.');

        return $this->redirect(['index']);
    }

    /**
     * Creates a new savings account for member
     */
    public function actionCreateSimpanan($id)
    {
        $anggota = $this->findModel($id);
        $model = new RekeningSimpanan();
        $model->anggota_id = $id;
        
        // Get available savings types
        $jenisSimpanan = JenisSimpanan::find()->where(['status' => 'aktif'])->all();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Rekening simpanan berhasil dibuat.');
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('create-simpanan', [
            'model' => $model,
            'anggota' => $anggota,
            'jenisSimpanan' => $jenisSimpanan,
        ]);
    }

    /**
     * Creates a new loan for member
     */
    public function actionCreatePinjaman($id)
    {
        $anggota = $this->findModel($id);
        $model = new Pinjaman();
        $model->anggota_id = $id;
        $model->petugas_id = Yii::$app->user->id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Pinjaman berhasil dibuat.');
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('create-pinjaman', [
            'model' => $model,
            'anggota' => $anggota,
        ]);
    }

    /**
     * Search members by name or member number
     */
    public function actionSearch($q = '')
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $query = Anggota::find()
            ->where(['like', 'nama_lengkap', $q])
            ->orWhere(['like', 'kode_anggota', $q])
            ->limit(10);
        
        $members = [];
        foreach ($query->all() as $anggota) {
            $members[] = [
                'id' => $anggota->id,
                'kode_anggota' => $anggota->kode_anggota,
                'nama_lengkap' => $anggota->nama_lengkap,
                'telepon' => $anggota->telepon,
                'no_ktp' => $anggota->no_ktp,
            ];
        }
        
        return $members;
    }

    /**
     * Get member statistics
     */
    public function actionStatistik()
    {
        $totalAnggota = Anggota::find()->count();
        $anggotaAktif = Anggota::find()->where(['status' => 'aktif'])->count();
        $anggotaBaru = Anggota::find()
            ->where(['>=', 'tanggal_daftar', date('Y-m-01')])
            ->count();
        
        $totalSimpanan = RekeningSimpanan::find()
            ->where(['status' => RekeningSimpanan::STATUS_AKTIF])
            ->sum('saldo') ?: 0;
        
        $totalPinjaman = Pinjaman::find()
            ->where(['status' => Pinjaman::STATUS_AKTIF])
            ->sum('sisa_pinjaman') ?: 0;

        return $this->render('statistik', [
            'totalAnggota' => $totalAnggota,
            'anggotaAktif' => $anggotaAktif,
            'anggotaBaru' => $anggotaBaru,
            'totalSimpanan' => $totalSimpanan,
            'totalPinjaman' => $totalPinjaman,
        ]);
    }

    /**
     * Export members to Excel
     */
    public function actionExport()
    {
        $members = Anggota::find()->orderBy(['nama_lengkap' => SORT_ASC])->all();
        
        // Set response headers for Excel download
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', 'application/vnd.ms-excel');
        Yii::$app->response->headers->add('Content-Disposition', 'attachment; filename="data-anggota-' . date('Y-m-d') . '.xls"');
        
        return $this->renderPartial('export', [
            'members' => $members,
        ]);
    }

    /**
     * Finds the Anggota model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Anggota the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Anggota::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}