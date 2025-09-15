<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;

$this->title = $name;
?>

<div class="site-error">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="error-page text-center py-5">
                    <!-- Error Icon -->
                    <div class="error-icon mb-4">
                        <i class="fas fa-exclamation-triangle text-warning" style="font-size: 5rem;"></i>
                    </div>
                    
                    <!-- Error Title -->
                    <h1 class="error-title display-4 fw-bold text-dark mb-3">
                        <?= Html::encode($name) ?>
                    </h1>
                    
                    <!-- Error Message -->
                    <div class="error-message mb-4">
                        <p class="lead text-muted">
                            <?= nl2br(Html::encode($message)) ?>
                        </p>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="error-actions">
                        <a href="<?= Yii::$app->homeUrl ?>" class="btn btn-success btn-lg me-3">
                            <i class="fas fa-home me-2"></i>
                            Kembali ke Beranda
                        </a>
                        <button onclick="history.back()" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i>
                            Kembali
                        </button>
                    </div>
                    
                    <!-- Additional Info -->
                    <div class="error-info mt-5 p-4 bg-light rounded">
                        <h5 class="mb-3">Apa yang bisa Anda lakukan?</h5>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Periksa URL yang Anda masukkan
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Kembali ke halaman sebelumnya
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Hubungi administrator jika masalah berlanjut
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.site-error {
    min-height: 80vh;
    display: flex;
    align-items: center;
}

.error-page {
    max-width: 600px;
    margin: 0 auto;
}

.error-icon {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}

.btn {
    border-radius: 10px;
    padding: 12px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.error-info {
    border: 1px solid #e9ecef;
}
</style>