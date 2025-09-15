<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $model app\models\RekeningSimpanan */
/* @var $transaksiProvider yii\data\ActiveDataProvider */

$this->title = 'Detail Rekening: ' . $model->nomor_rekening;
$this->params['breadcrumbs'][] = ['label' => 'Rekening Simpanan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-piggy-bank me-2"></i>
                        Detail Rekening Simpanan
                    </h5>
                </div>
                
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $model,
                        'options' => ['class' => 'table table-striped table-bordered detail-view'],
                        'attributes' => [
                            'nomor_rekening',
                            [
                                'attribute' => 'anggota_id',
                                'label' => 'Nama Anggota',
                                'value' => $model->anggota ? $model->anggota->nama_lengkap : '-'
                            ],
                            [
                                'attribute' => 'jenis_simpanan_id',
                                'label' => 'Jenis Simpanan',
                                'value' => $model->jenisSimpanan ? $model->jenisSimpanan->nama : '-'
                            ],
                            [
                                'attribute' => 'saldo',
                                'label' => 'Saldo',
                                'format' => ['currency', 'IDR']
                            ],
                            [
                                'attribute' => 'tanggal_transaksi_terakhir',
                                'label' => 'Transaksi Terakhir',
                                'value' => $model->tanggal_transaksi_terakhir ? date('d/m/Y H:i', strtotime($model->tanggal_transaksi_terakhir)) : '-'
                            ],
                            [
                                'attribute' => 'status_rekening',
                                'label' => 'Status',
                                'format' => 'raw',
                                'value' => function($model) {
                                    $class = '';
                                    switch($model->status_rekening) {
                                        case 'aktif':
                                            $class = 'badge bg-success';
                                            break;
                                        case 'ditutup':
                                            $class = 'badge bg-secondary';
                                            break;
                                        case 'diblokir':
                                            $class = 'badge bg-danger';
                                            break;
                                        default:
                                            $class = 'badge bg-light text-dark';
                                    }
                                    return Html::tag('span', ucfirst($model->status_rekening), ['class' => $class]);
                                }
                            ],
                            [
                                'attribute' => 'dibuat_pada',
                                'label' => 'Dibuat Pada',
                                'value' => date('d/m/Y H:i', strtotime($model->dibuat_pada))
                            ],
                        ],
                    ]) ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>
                        Aksi Rekening
                    </h6>
                </div>
                
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?= Html::a('<i class="fas fa-edit me-2"></i>Edit Rekening', ['update', 'id' => $model->id], [
                            'class' => 'btn btn-warning'
                        ]) ?>
                        
                        <?php if ($model->status_rekening === 'aktif'): ?>
                            <?= Html::a('<i class="fas fa-plus-circle me-2"></i>Setoran', ['setoran', 'id' => $model->id], [
                                'class' => 'btn btn-success'
                            ]) ?>
                            
                            <?= Html::a('<i class="fas fa-minus-circle me-2"></i>Penarikan', ['penarikan', 'id' => $model->id], [
                                'class' => 'btn btn-info'
                            ]) ?>
                        <?php endif; ?>
                        
                        <?= Html::a('<i class="fas fa-arrow-left me-2"></i>Kembali', ['index'], [
                            'class' => 'btn btn-secondary'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        Riwayat Transaksi
                    </h5>
                </div>
                
                <div class="card-body">
                    <?php Pjax::begin(); ?>
                    
                    <?= GridView::widget([
                        'dataProvider' => $transaksiProvider,
                        'options' => ['class' => 'table-responsive'],
                        'tableOptions' => ['class' => 'table table-striped table-hover'],
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],

                            [
                                'attribute' => 'tanggal_transaksi',
                                'label' => 'Tanggal',
                                'value' => function($model) {
                                    return date('d/m/Y H:i', strtotime($model->tanggal_transaksi));
                                }
                            ],
                            [
                                'attribute' => 'jenis_transaksi',
                                'label' => 'Jenis',
                                'format' => 'raw',
                                'value' => function($model) {
                                    $class = $model->jenis_transaksi === 'setoran' ? 'badge bg-success' : 'badge bg-warning';
                                    return Html::tag('span', ucfirst($model->jenis_transaksi), ['class' => $class]);
                                }
                            ],
                            [
                                'attribute' => 'jumlah',
                                'label' => 'Jumlah',
                                'format' => ['currency', 'IDR'],
                                'contentOptions' => ['class' => 'text-end']
                            ],
                            [
                                'attribute' => 'saldo_setelah',
                                'label' => 'Saldo Setelah',
                                'format' => ['currency', 'IDR'],
                                'contentOptions' => ['class' => 'text-end']
                            ],
                            [
                                'attribute' => 'petugas_id',
                                'label' => 'Petugas',
                                'value' => function($model) {
                                    return $model->petugas ? $model->petugas->nama_pengguna : '-';
                                }
                            ],
                            'keterangan:ntext',
                        ],
                    ]); ?>
                    
                    <?php Pjax::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    border-radius: 12px;
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
    border-bottom: none;
}

.table th {
    background-color: #f8f9fa;
    border-top: none;
    font-weight: 600;
    color: #495057;
}

.btn {
    border-radius: 8px;
}

.detail-view th {
    width: 30%;
    background-color: #f8f9fa;
}
</style>