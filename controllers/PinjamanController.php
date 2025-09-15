<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\Pinjaman;
use app\models\AngsuranPinjaman;
use app\models\Anggota;

/**
 * Controller untuk manajemen pinjaman
 */
class PinjamanController extends Controller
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
     * Lists all loans
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Pinjaman::find()
                ->with(['anggota', 'petugas'])
                ->orderBy(['tanggal_pinjaman' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * View loan details
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Get installment schedule
        $angsuranProvider = new ActiveDataProvider([
            'query' => AngsuranPinjaman::find()
                ->where(['pinjaman_id' => $id])
                ->with(['petugas'])
                ->orderBy(['angsuran_ke' => SORT_ASC]),
            'pagination' => ['pageSize' => 24], // Show 2 years at once
        ]);

        return $this->render('view', [
            'model' => $model,
            'angsuranProvider' => $angsuranProvider,
        ]);
    }

    /**
     * Create new loan
     */
    public function actionCreate()
    {
        $model = new Pinjaman();
        $model->petugas_id = Yii::$app->user->id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Pinjaman berhasil dibuat.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Update loan
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Only allow update if loan is not yet disbursed or has no payments
        $hasPayments = AngsuranPinjaman::find()
            ->where(['pinjaman_id' => $id, 'status' => AngsuranPinjaman::STATUS_LUNAS])
            ->exists();
            
        if ($hasPayments) {
            Yii::$app->session->setFlash('error', 'Tidak dapat mengubah pinjaman yang sudah ada pembayaran.');
            return $this->redirect(['view', 'id' => $id]);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data pinjaman berhasil diperbarui.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Process installment payment
     */
    public function actionBayarAngsuran($id)
    {
        $angsuran = AngsuranPinjaman::findOne($id);
        
        if (!$angsuran) {
            throw new NotFoundHttpException('Angsuran tidak ditemukan.');
        }
        
        if ($angsuran->status === AngsuranPinjaman::STATUS_LUNAS) {
            Yii::$app->session->setFlash('error', 'Angsuran sudah lunas.');
            return $this->redirect(['view', 'id' => $angsuran->pinjaman_id]);
        }

        if (Yii::$app->request->isPost) {
            $jumlahBayar = (float) Yii::$app->request->post('jumlah_bayar');
            $keterangan = Yii::$app->request->post('keterangan');
            
            // Calculate total due including penalty
            $totalDue = $angsuran->jumlah_total;
            if ($angsuran->isOverdue()) {
                $angsuran->denda = $angsuran->calculatePenalty();
                $angsuran->save(false);
                $totalDue += $angsuran->denda;
            }
            
            if ($jumlahBayar < $totalDue) {
                Yii::$app->session->setFlash('error', 'Jumlah pembayaran kurang. Total yang harus dibayar: ' . Yii::$app->formatter->asCurrency($totalDue, 'IDR'));
                return $this->redirect(['view', 'id' => $angsuran->pinjaman_id]);
            }
            
            if ($angsuran->payInstallment($jumlahBayar, $keterangan)) {
                Yii::$app->session->setFlash('success', 'Pembayaran angsuran berhasil diproses.');
            } else {
                Yii::$app->session->setFlash('error', 'Gagal memproses pembayaran.');
            }
            
            return $this->redirect(['view', 'id' => $angsuran->pinjaman_id]);
        }

        return $this->render('bayar-angsuran', [
            'model' => $angsuran,
        ]);
    }

    /**
     * Close/finish loan
     */
    public function actionTutup($id)
    {
        $model = $this->findModel($id);
        
        if ($model->status !== Pinjaman::STATUS_AKTIF) {
            Yii::$app->session->setFlash('error', 'Pinjaman tidak dalam status aktif.');
            return $this->redirect(['view', 'id' => $id]);
        }
        
        // Check remaining installments
        $remainingInstallments = AngsuranPinjaman::find()
            ->where(['pinjaman_id' => $id])
            ->andWhere(['!=', 'status', AngsuranPinjaman::STATUS_LUNAS])
            ->count();
            
        if ($remainingInstallments > 0) {
            Yii::$app->session->setFlash('error', 'Masih ada angsuran yang belum lunas.');
            return $this->redirect(['view', 'id' => $id]);
        }
        
        $model->status = Pinjaman::STATUS_LUNAS;
        $model->sisa_pinjaman = 0;
        
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Pinjaman berhasil ditutup.');
        } else {
            Yii::$app->session->setFlash('error', 'Gagal menutup pinjaman.');
        }
        
        return $this->redirect(['view', 'id' => $id]);
    }

    /**
     * Mark loan as bad debt
     */
    public function actionMacet($id)
    {
        $model = $this->findModel($id);
        
        if (Yii::$app->request->isPost) {
            $keterangan = Yii::$app->request->post('keterangan');
            
            $model->status = Pinjaman::STATUS_MACET;
            $model->keterangan = $keterangan;
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Pinjaman berhasil ditandai macet.');
            } else {
                Yii::$app->session->setFlash('error', 'Gagal mengubah status pinjaman.');
            }
            
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('macet', [
            'model' => $model,
        ]);
    }

    /**
     * Overdue installments report
     */
    public function actionTunggakan()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => AngsuranPinjaman::find()
                ->joinWith(['pinjaman', 'pinjaman.anggota'])
                ->where(['<', 'tanggal_jatuh_tempo', date('Y-m-d')])
                ->andWhere(['!=', 'status', AngsuranPinjaman::STATUS_LUNAS])
                ->orderBy(['tanggal_jatuh_tempo' => SORT_ASC]),
            'pagination' => [
                'pageSize' => 50,
            ],
        ]);

        return $this->render('tunggakan', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Search loans
     */
    public function actionSearch($q = '')
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $query = Pinjaman::find()
            ->joinWith(['anggota'])
            ->where(['like', 'nomor_pinjaman', $q])
            ->orWhere(['like', 'anggota.nama_lengkap', $q])
            ->orWhere(['like', 'anggota.kode_anggota', $q])
            ->limit(10);
        
        $loans = [];
        foreach ($query->all() as $pinjaman) {
            $loans[] = [
                'id' => $pinjaman->id,
                'nomor_pinjaman' => $pinjaman->nomor_pinjaman,
                'nama_anggota' => $pinjaman->anggota->nama_lengkap,
                'jumlah_pinjaman' => $pinjaman->jumlah_pinjaman,
                'sisa_pinjaman' => $pinjaman->sisa_pinjaman,
                'status' => $pinjaman->status,
            ];
        }
        
        return $loans;
    }

    /**
     * Loan statistics
     */
    public function actionStatistik()
    {
        $totalPinjaman = Pinjaman::find()->count();
        $pinjamanAktif = Pinjaman::find()->where(['status' => Pinjaman::STATUS_AKTIF])->count();
        $pinjamanLunas = Pinjaman::find()->where(['status' => Pinjaman::STATUS_LUNAS])->count();
        $pinjamanMacet = Pinjaman::find()->where(['status' => Pinjaman::STATUS_MACET])->count();
        
        $totalNilai = Pinjaman::find()->sum('jumlah_pinjaman') ?: 0;
        $totalSisa = Pinjaman::find()->where(['status' => Pinjaman::STATUS_AKTIF])->sum('sisa_pinjaman') ?: 0;
        
        $tunggakan = AngsuranPinjaman::find()
            ->where(['<', 'tanggal_jatuh_tempo', date('Y-m-d')])
            ->andWhere(['!=', 'status', AngsuranPinjaman::STATUS_LUNAS])
            ->count();

        return $this->render('statistik', [
            'totalPinjaman' => $totalPinjaman,
            'pinjamanAktif' => $pinjamanAktif,
            'pinjamanLunas' => $pinjamanLunas,
            'pinjamanMacet' => $pinjamanMacet,
            'totalNilai' => $totalNilai,
            'totalSisa' => $totalSisa,
            'tunggakan' => $tunggakan,
        ]);
    }

    /**
     * Export loan report
     */
    public function actionExport()
    {
        $loans = Pinjaman::find()
            ->with(['anggota', 'petugas'])
            ->orderBy(['nomor_pinjaman' => SORT_ASC])
            ->all();
        
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', 'application/vnd.ms-excel');
        Yii::$app->response->headers->add('Content-Disposition', 'attachment; filename="laporan-pinjaman-' . date('Y-m-d') . '.xls"');
        
        return $this->renderPartial('export', [
            'loans' => $loans,
        ]);
    }

    /**
     * Finds the Pinjaman model based on its primary key value.
     */
    protected function findModel($id)
    {
        if (($model = Pinjaman::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}