<?php

/* @var $this \yii\web\View */
/* @var $content string */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?> - <?= Html::encode(Yii::$app->name) ?></title>
    <?php $this->head() ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/feather-icons@4.29.1/dist/feather.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            background: #212529;
            width: 280px;
            transition: all 0.3s;
        }
        
        .sidebar-sticky {
            position: relative;
            top: 0;
            height: calc(100vh - 48px);
            padding-top: .5rem;
            overflow-x: hidden;
            overflow-y: auto;
        }
        
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 24px;
            border-radius: 0;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255,255,255,0.1);
        }
        
        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: #0d6efd;
        }
        
        .sidebar .nav-link i {
            margin-right: 8px;
            width: 20px;
        }
        
        .main-content {
            margin-left: 280px;
            transition: all 0.3s;
        }
        
        .navbar-brand {
            padding-top: .75rem;
            padding-bottom: .75rem;
            font-size: 1rem;
            background-color: rgba(0, 0, 0, .25);
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .25);
        }
        
        .pos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .product-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .product-image {
            height: 120px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .cart-sidebar {
            position: fixed;
            right: 0;
            top: 0;
            height: 100vh;
            width: 350px;
            background: white;
            box-shadow: -2px 0 8px rgba(0,0,0,0.1);
            z-index: 1050;
            transform: translateX(100%);
            transition: transform 0.3s;
        }
        
        .cart-sidebar.show {
            transform: translateX(0);
        }
        
        .stats-card {
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            overflow: hidden;
            position: relative;
        }
        
        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            transform: translate(30px, -30px);
        }
        
        .bg-primary-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .bg-success-gradient {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .bg-warning-gradient {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .bg-info-gradient {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -280px;
            }
            
            .sidebar.show {
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<?php if (!Yii::$app->user->isGuest): ?>
<!-- Sidebar -->
<nav class="sidebar d-md-block bg-dark">
    <div class="position-sticky pt-3">
        <div class="text-center mb-4">
            <h4 class="text-white">Koperasi</h4>
            <p class="text-muted mb-0">Merah Putih</p>
        </div>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <?= Html::a('<i class="bi bi-speedometer2"></i> Dashboard', 
                    ['/site/index'], 
                    ['class' => 'nav-link' . (Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index' ? ' active' : '')]
                ) ?>
            </li>
            
            <?php if (Yii::$app->user->identity->isAdmin() || Yii::$app->user->identity->isKasir()): ?>
            <li class="nav-item">
                <?= Html::a('<i class="bi bi-cart3"></i> Point of Sale', 
                    ['/pos/index'], 
                    ['class' => 'nav-link' . (Yii::$app->controller->id === 'pos' ? ' active' : '')]
                ) ?>
            </li>
            <?php endif; ?>
            
            <li class="nav-item">
                <?= Html::a('<i class="bi bi-people"></i> Anggota', 
                    ['/anggota/index'], 
                    ['class' => 'nav-link' . (Yii::$app->controller->id === 'anggota' ? ' active' : '')]
                ) ?>
            </li>
            
            <li class="nav-item">
                <?= Html::a('<i class="bi bi-piggy-bank"></i> Simpanan', 
                    ['/simpanan/index'], 
                    ['class' => 'nav-link' . (Yii::$app->controller->id === 'simpanan' ? ' active' : '')]
                ) ?>
            </li>
            
            <li class="nav-item">
                <?= Html::a('<i class="bi bi-cash-coin"></i> Pinjaman', 
                    ['/pinjaman/index'], 
                    ['class' => 'nav-link' . (Yii::$app->controller->id === 'pinjaman' ? ' active' : '')]
                ) ?>
            </li>
            
            <?php if (Yii::$app->user->identity->isAdmin() || Yii::$app->user->identity->isKasir()): ?>
            <li class="nav-item">
                <?= Html::a('<i class="bi bi-box-seam"></i> Produk', 
                    ['/produk/index'], 
                    ['class' => 'nav-link' . (Yii::$app->controller->id === 'produk' ? ' active' : '')]
                ) ?>
            </li>
            <?php endif; ?>
            
            <li class="nav-item">
                <?= Html::a('<i class="bi bi-file-text"></i> Laporan', 
                    ['/laporan/index'], 
                    ['class' => 'nav-link' . (Yii::$app->controller->id === 'laporan' ? ' active' : '')]
                ) ?>
            </li>
            
            <?php if (Yii::$app->user->identity->isAdmin()): ?>
            <li class="nav-item">
                <?= Html::a('<i class="bi bi-gear"></i> Pengaturan', 
                    ['/pengaturan/index'], 
                    ['class' => 'nav-link' . (Yii::$app->controller->id === 'pengaturan' ? ' active' : '')]
                ) ?>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- Main Content -->
<main class="main-content">
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <span class="navbar-brand me-auto"><?= Html::encode($this->title) ?></span>
            
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        <?= Html::encode(Yii::$app->user->identity->nama_pengguna) ?>
                        <span class="badge bg-light text-dark ms-1"><?= Html::encode(Yii::$app->user->identity->getNamaPeran()) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Pengaturan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'dropdown-item']) ?>
                            <?= Html::submitButton('<i class="bi bi-box-arrow-right"></i> Logout', ['class' => 'btn btn-link text-decoration-none p-0 text-start w-100']) ?>
                            <?= Html::endForm() ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Page Content -->
    <div class="container-fluid" style="padding-top: 80px;">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
            'options' => ['class' => 'breadcrumb bg-light p-2 rounded mb-3'],
        ]) ?>
        
        <?= Alert::widget() ?>
        
        <?= $content ?>
    </div>
</main>

<?php else: ?>
<!-- Login Page Layout -->
<main class="d-flex w-100 h-100">
    <div class="container d-flex flex-column">
        <div class="row vh-100 justify-content-center align-items-center">
            <div class="col-12 col-md-5 col-lg-4">
                <?= $content ?>
            </div>
        </div>
    </div>
</main>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/feather-icons"></script>
<script>
    // Initialize Feather Icons
    feather.replace();
    
    // Add animation to stats cards
    document.addEventListener('DOMContentLoaded', function() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        });
        
        document.querySelectorAll('.stats-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });
    });
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>