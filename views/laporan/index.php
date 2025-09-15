<?php

use yii\helpers\Html;

/* @var $this yii\web\View */

$this->title = 'Laporan';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="laporan-index">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        <?= Html::encode($this->title) ?>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Laporan Keuangan -->
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-coins text-success" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Laporan Keuangan</h5>
                                    <p class="card-text text-muted">Laporan keuangan lengkap koperasi</p>
                                    <a href="<?= \yii\helpers\Url::to(['laporan/keuangan']) ?>" class="btn btn-success">
                                        Lihat Laporan
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Laporan Anggota -->
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-users text-primary" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Laporan Anggota</h5>
                                    <p class="card-text text-muted">Data dan statistik anggota</p>
                                    <a href="<?= \yii\helpers\Url::to(['laporan/anggota']) ?>" class="btn btn-primary">
                                        Lihat Laporan
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Laporan Simpanan -->
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-piggy-bank text-info" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Laporan Simpanan</h5>
                                    <p class="card-text text-muted">Data simpanan anggota</p>
                                    <a href="<?= \yii\helpers\Url::to(['laporan/simpanan']) ?>" class="btn btn-info">
                                        Lihat Laporan
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Laporan Pinjaman -->
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-hand-holding-usd text-warning" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Laporan Pinjaman</h5>
                                    <p class="card-text text-muted">Data pinjaman anggota</p>
                                    <a href="<?= \yii\helpers\Url::to(['laporan/pinjaman']) ?>" class="btn btn-warning">
                                        Lihat Laporan
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Laporan Transaksi -->
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-exchange-alt text-secondary" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Laporan Transaksi</h5>
                                    <p class="card-text text-muted">Riwayat transaksi koperasi</p>
                                    <a href="<?= \yii\helpers\Url::to(['laporan/transaksi']) ?>" class="btn btn-secondary">
                                        Lihat Laporan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 15px;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.btn {
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 600;
}
</style>