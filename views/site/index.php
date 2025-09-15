<?php

/* @var $this yii\web\View */
/* @var $totalAnggota int */
/* @var $totalSimpanan float */
/* @var $totalPinjaman float */
/* @var $penjualanHariIni float */
/* @var $anggotaBaruBulanIni int */
/* @var $pinjamanJatuhTempo int */
/* @var $produkStokRendah int */
/* @var $salesData array */
/* @var $transaksiTerakhir array */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Dashboard';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="dashboard-index">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-2">Selamat Datang, <?= Html::encode(Yii::$app->user->identity->nama_pengguna) ?>!</h1>
                    <p class="text-muted mb-0">Berikut adalah ringkasan aktivitas koperasi hari ini</p>
                </div>
                <div>
                    <span class="badge bg-primary fs-6"><?= date('d F Y') ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Anggota -->
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card bg-primary-gradient h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-title text-white-50 mb-2">Total Anggota</h6>
                            <h2 class="text-white mb-0 fw-bold"><?= number_format($totalAnggota) ?></h2>
                            <small class="text-white-50">
                                <i class="bi bi-arrow-up"></i> +<?= $anggotaBaruBulanIni ?> bulan ini
                            </small>
                        </div>
                        <div class="text-white">
                            <i class="bi bi-people display-4 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Simpanan -->
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card bg-success-gradient h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-title text-white-50 mb-2">Total Simpanan</h6>
                            <h2 class="text-white mb-0 fw-bold"><?= Yii::$app->formatter->asCurrency($totalSimpanan, 'IDR') ?></h2>
                            <small class="text-white-50">
                                <i class="bi bi-graph-up"></i> Dana terkumpul
                            </small>
                        </div>
                        <div class="text-white">
                            <i class="bi bi-piggy-bank display-4 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pinjaman -->
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card bg-warning-gradient h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-title text-white-50 mb-2">Total Pinjaman</h6>
                            <h2 class="text-white mb-0 fw-bold"><?= Yii::$app->formatter->asCurrency($totalPinjaman, 'IDR') ?></h2>
                            <small class="text-white-50">
                                <i class="bi bi-exclamation-triangle"></i> <?= $pinjamanJatuhTempo ?> jatuh tempo
                            </small>
                        </div>
                        <div class="text-white">
                            <i class="bi bi-cash-coin display-4 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Penjualan Hari Ini -->
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card bg-info-gradient h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-title text-white-50 mb-2">Penjualan Hari Ini</h6>
                            <h2 class="text-white mb-0 fw-bold"><?= Yii::$app->formatter->asCurrency($penjualanHariIni, 'IDR') ?></h2>
                            <small class="text-white-50">
                                <i class="bi bi-cart-check"></i> Transaksi POS
                            </small>
                        </div>
                        <div class="text-white">
                            <i class="bi bi-cart3 display-4 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Tables Row -->
    <div class="row g-4 mb-4">
        <!-- Sales Chart -->
        <div class="col-xl-8">
            <div class="card h-100">
                <div class="card-header bg-transparent">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-graph-up text-primary me-2"></i>
                            Grafik Penjualan (7 Hari Terakhir)
                        </h5>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-primary active">7 Hari</button>
                            <button type="button" class="btn btn-outline-primary">30 Hari</button>
                            <button type="button" class="btn btn-outline-primary">90 Hari</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 300px;">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header bg-transparent">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lightning text-warning me-2"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if (!Yii::$app->user->isGuest): ?>
                            <?php $user = Yii::$app->user->identity; ?>
                            <?php if (isset($user->peran) && ($user->peran === 'admin' || $user->peran === 'kasir')): ?>
                            <a href="<?= Url::to(['/pos/index']) ?>" class="btn btn-primary btn-lg">
                                <i class="bi bi-cart-plus me-2"></i>Buka POS
                            </a>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <a href="<?= Url::to(['/anggota/create']) ?>" class="btn btn-success btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Daftar Anggota Baru
                        </a>
                        
                        <a href="<?= Url::to(['/simpanan/create']) ?>" class="btn btn-info btn-lg">
                            <i class="bi bi-piggy-bank-fill me-2"></i>Buat Rekening Simpanan
                        </a>
                        
                        <a href="<?= Url::to(['/pinjaman/create']) ?>" class="btn btn-warning btn-lg">
                            <i class="bi bi-cash-stack me-2"></i>Ajukan Pinjaman
                        </a>
                        
                        <a href="<?= Url::to(['/laporan/index']) ?>" class="btn btn-secondary btn-lg">
                            <i class="bi bi-file-earmark-text me-2"></i>Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions and Alerts -->
    <div class="row g-4">
        <!-- Recent Transactions -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header bg-transparent">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-clock-history text-info me-2"></i>
                            Transaksi Terakhir
                        </h5>
                        <a href="<?= Url::to(['/penjualan/index']) ?>" class="btn btn-sm btn-outline-primary">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($transaksiTerakhir)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Transaksi</th>
                                        <th>Tanggal</th>
                                        <th>Kasir</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transaksiTerakhir as $transaksi): ?>
                                        <tr>
                                            <td>
                                                <span class="fw-bold text-primary"><?= Html::encode($transaksi->nomor_penjualan) ?></span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= Yii::$app->formatter->asDatetime($transaksi->tanggal_penjualan, 'short') ?>
                                                </small>
                                            </td>
                                            <td><?= Html::encode($transaksi->kasir->nama_pengguna ?? 'N/A') ?></td>
                                            <td class="fw-bold"><?= Yii::$app->formatter->asCurrency($transaksi->total_penjualan, 'IDR') ?></td>
                                            <td>
                                                <span class="badge bg-success">Selesai</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <p class="text-muted mt-3">Belum ada transaksi hari ini</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Alerts and Notifications -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header bg-transparent">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-bell text-danger me-2"></i>
                        Notifikasi & Peringatan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if ($pinjamanJatuhTempo > 0): ?>
                            <div class="list-group-item px-0 border-0">
                                <div class="d-flex align-items-start">
                                    <div class="bg-warning rounded-circle p-2 me-3">
                                        <i class="bi bi-exclamation-triangle text-white"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">Pinjaman Jatuh Tempo</h6>
                                        <p class="mb-1 small text-muted">
                                            <?= $pinjamanJatuhTempo ?> pinjaman akan jatuh tempo dalam 7 hari ke depan
                                        </p>
                                        <small class="text-warning">Perlu perhatian</small>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($produkStokRendah > 0): ?>
                            <div class="list-group-item px-0 border-0">
                                <div class="d-flex align-items-start">
                                    <div class="bg-danger rounded-circle p-2 me-3">
                                        <i class="bi bi-box-seam text-white"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">Stok Produk Rendah</h6>
                                        <p class="mb-1 small text-muted">
                                            <?= $produkStokRendah ?> produk memiliki stok di bawah batas minimum
                                        </p>
                                        <small class="text-danger">Segera restok</small>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="list-group-item px-0 border-0">
                            <div class="d-flex align-items-start">
                                <div class="bg-info rounded-circle p-2 me-3">
                                    <i class="bi bi-people text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Anggota Baru</h6>
                                    <p class="mb-1 small text-muted">
                                        <?= $anggotaBaruBulanIni ?> anggota baru bergabung bulan ini
                                    </p>
                                    <small class="text-info">Informasi</small>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0 border-0">
                            <div class="d-flex align-items-start">
                                <div class="bg-success rounded-circle p-2 me-3">
                                    <i class="bi bi-graph-up text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Kinerja Baik</h6>
                                    <p class="mb-1 small text-muted">
                                        Penjualan hari ini mencapai <?= Yii::$app->formatter->asCurrency($penjualanHariIni, 'IDR') ?>
                                    </p>
                                    <small class="text-success">Selamat!</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Sales Chart
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesData = <?= json_encode($salesData) ?>;
    
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: salesData.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('id-ID', { 
                    weekday: 'short', 
                    day: 'numeric',
                    month: 'short'
                });
            }),
            datasets: [{
                label: 'Penjualan (IDR)',
                data: salesData.map(item => item.sales),
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 10,
                    bottom: 10,
                    left: 10,
                    right: 10
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#667eea',
                    borderWidth: 1,
                    callbacks: {
                        label: function(context) {
                            return 'Penjualan: ' + new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                minimumFractionDigits: 0
                            }).format(context.parsed.y);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                minimumFractionDigits: 0,
                                notation: 'compact'
                            }).format(value);
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });

    // Auto refresh stats every 5 minutes
    setInterval(function() {
        fetch('<?= Url::to(['/site/get-dashboard-stats']) ?>')
            .then(response => response.json())
            .then(data => {
                if (!data.error) {
                    // Update stats here if needed
                    console.log('Stats updated:', data);
                }
            })
            .catch(error => console.error('Error updating stats:', error));
    }, 300000); // 5 minutes
});
</script>