<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Daftar Produk';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-box me-2"></i>
                            <?= Html::encode($this->title) ?>
                        </h5>
                        <?= Html::a('<i class="fas fa-plus me-2"></i>Tambah Produk', ['create'], [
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

                            'kode_produk',
                            'nama_produk',
                            [
                                'attribute' => 'kategori_id',
                                'label' => 'Kategori',
                                'value' => function($model) {
                                    return $model->kategori ? $model->kategori->nama : '-';
                                }
                            ],
                            [
                                'attribute' => 'harga_jual',
                                'label' => 'Harga Jual',
                                'format' => ['currency', 'IDR'],
                                'contentOptions' => ['class' => 'text-end']
                            ],
                            [
                                'attribute' => 'stok',
                                'label' => 'Stok',
                                'contentOptions' => ['class' => 'text-center'],
                                'value' => function($model) {
                                    $class = $model->stok <= $model->stok_minimum ? 'text-danger fw-bold' : '';
                                    return Html::tag('span', $model->stok, ['class' => $class]);
                                },
                                'format' => 'raw'
                            ],
                            [
                                'attribute' => 'stok_minimum',
                                'label' => 'Stok Min',
                                'contentOptions' => ['class' => 'text-center']
                            ],
                            [
                                'attribute' => 'status_produk',
                                'label' => 'Status',
                                'format' => 'raw',
                                'value' => function($model) {
                                    $class = '';
                                    switch($model->status_produk) {
                                        case 'aktif':
                                            $class = 'badge bg-success';
                                            break;
                                        case 'tidak_aktif':
                                            $class = 'badge bg-secondary';
                                            break;
                                        case 'habis':
                                            $class = 'badge bg-danger';
                                            break;
                                        default:
                                            $class = 'badge bg-light text-dark';
                                    }
                                    return Html::tag('span', ucfirst($model->status_produk), ['class' => $class]);
                                }
                            ],

                            [
                                'class' => 'yii\grid\ActionColumn',
                                'header' => 'Aksi',
                                'template' => '{view} {update} {update-stok}',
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
                                    'update-stok' => function ($url, $model, $key) {
                                        return Html::a('<i class="fas fa-boxes"></i>', ['update-stok', 'id' => $model->id], [
                                            'title' => 'Update Stok',
                                            'class' => 'btn btn-sm btn-outline-primary'
                                        ]);
                                    },
                                ],
                                'contentOptions' => ['style' => 'width: 140px; text-align: center;']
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