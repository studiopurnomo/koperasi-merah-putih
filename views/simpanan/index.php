<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Rekening Simpanan';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-piggy-bank me-2"></i>
                            <?= Html::encode($this->title) ?>
                        </h5>
                        <?= Html::a('<i class="fas fa-plus me-2"></i>Tambah Rekening', ['create'], [
                            'class' => 'btn btn-light btn-sm'
                        ]) ?>
                    </div>
                </div>
                
                <div class="card-body">
                    <?php Pjax::begin(); ?>
                    
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'options' => ['class' => 'table-responsive'],
                        'tableOptions' => ['class' => 'table table-striped table-hover'],
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],

                            'nomor_rekening',
                            [
                                'attribute' => 'anggota_id',
                                'label' => 'Nama Anggota',
                                'value' => function($model) {
                                    return $model->anggota ? $model->anggota->nama_lengkap : '-';
                                }
                            ],
                            [
                                'attribute' => 'jenis_simpanan_id',
                                'label' => 'Jenis Simpanan',
                                'value' => function($model) {
                                    return $model->jenisSimpanan ? $model->jenisSimpanan->nama : '-';
                                }
                            ],
                            [
                                'attribute' => 'saldo',
                                'label' => 'Saldo',
                                'format' => ['currency', 'IDR'],
                                'contentOptions' => ['class' => 'text-end']
                            ],
                            [
                                'attribute' => 'tanggal_transaksi_terakhir',
                                'label' => 'Transaksi Terakhir',
                                'format' => ['date', 'php:d/m/Y'],
                                'value' => function($model) {
                                    return $model->tanggal_transaksi_terakhir ? date('d/m/Y', strtotime($model->tanggal_transaksi_terakhir)) : '-';
                                }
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
                                'class' => 'yii\grid\ActionColumn',
                                'header' => 'Aksi',
                                'template' => '{view} {update} {delete}',
                                'buttons' => [
                                    'view' => function ($url, $model, $key) {
                                        return Html::a('<i class="fas fa-eye"></i>', $url, [
                                            'title' => 'Lihat Detail',
                                            'class' => 'btn btn-sm btn-outline-info me-1'
                                        ]);
                                    },
                                    'update' => function ($url, $model, $key) {
                                        return Html::a('<i class="fas fa-edit"></i>', $url, [
                                            'title' => 'Edit',
                                            'class' => 'btn btn-sm btn-outline-warning me-1'
                                        ]);
                                    },
                                    'delete' => function ($url, $model, $key) {
                                        return Html::a('<i class="fas fa-trash"></i>', $url, [
                                            'title' => 'Hapus',
                                            'class' => 'btn btn-sm btn-outline-danger',
                                            'data' => [
                                                'confirm' => 'Apakah Anda yakin ingin menghapus rekening ini?',
                                                'method' => 'post',
                                            ],
                                        ]);
                                    },
                                ],
                                'contentOptions' => ['style' => 'width: 120px; text-align: center;']
                            ],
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

.btn-sm {
    border-radius: 6px;
}

.grid-view {
    overflow: hidden;
}

.table-responsive {
    border-radius: 8px;
}
</style>