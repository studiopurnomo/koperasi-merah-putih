<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Anggota */

$this->title = 'Detail Anggota: ' . $model->nama_lengkap;
$this->params['breadcrumbs'][] = ['label' => 'Anggota', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>
                        Detail Anggota
                    </h5>
                </div>
                
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $model,
                        'options' => ['class' => 'table table-striped table-bordered detail-view'],
                        'attributes' => [
                            'kode_anggota',
                            'nama_lengkap',
                            'no_ktp',
                            'telepon',
                            'alamat:ntext',
                            [
                                'attribute' => 'tanggal_bergabung',
                                'value' => date('d/m/Y', strtotime($model->tanggal_bergabung))
                            ],
                            [
                                'attribute' => 'status_anggota',
                                'format' => 'raw',
                                'value' => function($model) {
                                    $class = '';
                                    switch($model->status_anggota) {
                                        case 'aktif':
                                            $class = 'badge bg-success';
                                            break;
                                        case 'tidak_aktif':
                                            $class = 'badge bg-warning';
                                            break;
                                        case 'keluar':
                                            $class = 'badge bg-danger';
                                            break;
                                        default:
                                            $class = 'badge bg-light text-dark';
                                    }
                                    return Html::tag('span', ucfirst($model->status_anggota), ['class' => $class]);
                                }
                            ],
                            'pekerjaan',
                            [
                                'attribute' => 'penghasilan_bulanan',
                                'format' => ['currency', 'IDR']
                            ],
                            'nama_kontak_darurat',
                            'telepon_kontak_darurat',
                            [
                                'attribute' => 'pengguna_id',
                                'value' => $model->pengguna ? $model->pengguna->nama_pengguna : 'Tidak terhubung'
                            ],
                            [
                                'attribute' => 'dibuat_pada',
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
                        Aksi
                    </h6>
                </div>
                
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?= Html::a('<i class="fas fa-edit me-2"></i>Edit Anggota', ['update', 'id' => $model->id], [
                            'class' => 'btn btn-warning'
                        ]) ?>
                        
                        <?= Html::a('<i class="fas fa-piggy-bank me-2"></i>Buat Rekening Simpanan', ['create-simpanan', 'id' => $model->id], [
                            'class' => 'btn btn-success'
                        ]) ?>
                        
                        <?= Html::a('<i class="fas fa-hand-holding-usd me-2"></i>Ajukan Pinjaman', ['create-pinjaman', 'id' => $model->id], [
                            'class' => 'btn btn-info'
                        ]) ?>
                        
                        <?= Html::a('<i class="fas fa-chart-bar me-2"></i>Statistik', ['statistik', 'id' => $model->id], [
                            'class' => 'btn btn-secondary'
                        ]) ?>
                        
                        <?= Html::a('<i class="fas fa-arrow-left me-2"></i>Kembali', ['index'], [
                            'class' => 'btn btn-outline-secondary'
                        ]) ?>
                    </div>
                </div>
            </div>
            
            <?php if ($model->foto_profil): ?>
            <div class="card shadow-sm mt-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-image me-2"></i>
                        Foto Profil
                    </h6>
                </div>
                <div class="card-body text-center">
                    <img src="<?= Yii::getAlias('@web') . '/uploads/' . $model->foto_profil ?>" 
                         class="img-fluid rounded" 
                         alt="Foto Profil" 
                         style="max-height: 200px;">
                </div>
            </div>
            <?php endif; ?>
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
    width: 30%;
}

.btn {
    border-radius: 8px;
}

.detail-view th {
    background-color: #f8f9fa;
}
</style>