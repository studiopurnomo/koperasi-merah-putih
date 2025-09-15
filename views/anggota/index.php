<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Manajemen Anggota';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="anggota-index">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('<i class="bi bi-plus-circle me-2"></i>Tambah Anggota', 
            ['create'], 
            ['class' => 'btn btn-primary']
        ) ?>
    </div>

    <div class="card">
        <div class="card-header bg-light">
            <div class="row align-items-center">
                <div class="col">
                    <h6 class="card-title mb-0">Daftar Anggota Koperasi</h6>
                </div>
                <div class="col-auto">
                    <div class="btn-group" role="group">
                        <?= Html::a('<i class="bi bi-download me-1"></i>Export Excel', 
                            ['export'], 
                            ['class' => 'btn btn-outline-success btn-sm']
                        ) ?>
                        <?= Html::a('<i class="bi bi-bar-chart me-1"></i>Statistik', 
                            ['statistik'], 
                            ['class' => 'btn btn-outline-info btn-sm']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <?php Pjax::begin(); ?>
            
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-striped table-hover mb-0'],
                'layout' => '{items}{pager}',
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'nomor_anggota',
                        'label' => 'No. Anggota',
                        'format' => 'text',
                        'contentOptions' => ['style' => 'font-weight: 600; color: #0d6efd;'],
                    ],
                    
                    [
                        'attribute' => 'nama',
                        'label' => 'Nama Lengkap',
                        'format' => 'text',
                    ],
                    
                    [
                        'attribute' => 'telepon',
                        'label' => 'Telepon',
                        'format' => 'text',
                    ],
                    
                    [
                        'attribute' => 'email',
                        'label' => 'Email',
                        'format' => 'email',
                    ],
                    
                    [
                        'attribute' => 'tanggal_daftar',
                        'label' => 'Tanggal Daftar',
                        'format' => 'date',
                        'contentOptions' => ['style' => 'white-space: nowrap;'],
                    ],
                    
                    [
                        'attribute' => 'status',
                        'label' => 'Status',
                        'format' => 'html',
                        'value' => function($model) {
                            $badgeClass = $model->status === 'aktif' ? 'bg-success' : 'bg-secondary';
                            return '<span class="badge ' . $badgeClass . '">' . ucfirst($model->status) . '</span>';
                        },
                        'contentOptions' => ['style' => 'text-align: center;'],
                    ],

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Aksi',
                        'headerOptions' => ['style' => 'text-align: center; width: 120px;'],
                        'contentOptions' => ['style' => 'text-align: center;'],
                        'template' => '{view} {update} {delete}',
                        'buttons' => [
                            'view' => function ($url, $model, $key) {
                                return Html::a('<i class="bi bi-eye"></i>', $url, [
                                    'title' => 'Lihat Detail',
                                    'class' => 'btn btn-outline-primary btn-sm',
                                    'data-bs-toggle' => 'tooltip',
                                ]);
                            },
                            'update' => function ($url, $model, $key) {
                                return Html::a('<i class="bi bi-pencil"></i>', $url, [
                                    'title' => 'Edit',
                                    'class' => 'btn btn-outline-warning btn-sm',
                                    'data-bs-toggle' => 'tooltip',
                                ]);
                            },
                            'delete' => function ($url, $model, $key) {
                                return Html::a('<i class="bi bi-trash"></i>', $url, [
                                    'title' => 'Hapus',
                                    'class' => 'btn btn-outline-danger btn-sm',
                                    'data-bs-toggle' => 'tooltip',
                                    'data-confirm' => 'Apakah Anda yakin ingin menghapus anggota ini?',
                                    'data-method' => 'post',
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>
            
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>

<?php
$this->registerJs("
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle=\"tooltip\"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
");
?>