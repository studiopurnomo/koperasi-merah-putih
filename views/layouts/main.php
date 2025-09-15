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
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary-green: #28a745;
            --light-green: #d4edda;
            --dark-green: #1e7e34;
            --sidebar-width: 280px;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-green) 0%, var(--dark-green) 100%);
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }
        
        .sidebar.collapsed {
            width: 70px;
        }
        
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header .logo {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .sidebar.collapsed .sidebar-header .logo {
            font-size: 1rem;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu .menu-item {
            margin: 5px 15px;
        }
        
        .sidebar-menu .menu-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .sidebar-menu .menu-link:hover,
        .sidebar-menu .menu-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar-menu .menu-link i {
            width: 20px;
            margin-right: 15px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        .sidebar.collapsed .menu-link span {
            display: none;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            min-height: 100vh;
        }
        
        .sidebar.collapsed + .main-content {
            margin-left: 70px;
        }
        
        .top-navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 15px 30px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.2rem;
            color: #6c757d;
            cursor: pointer;
            padding: 8px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .sidebar-toggle:hover {
            background: #f8f9fa;
            color: var(--primary-green);
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-menu .user-info {
            text-align: right;
        }
        
        .user-menu .user-name {
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
            font-size: 0.9rem;
        }
        
        .user-menu .user-role {
            color: #6c757d;
            margin: 0;
            font-size: 0.8rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        .content-wrapper {
            padding: 0 30px 30px;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-radius: 15px;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #f1f3f4;
            padding: 20px 25px;
            border-radius: 15px 15px 0 0 !important;
        }
        
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            color: var(--primary-green);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--dark-green), #155724);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.mobile-show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar.collapsed + .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="h-100">
<?php $this->beginBody() ?>

<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-leaf me-2"></i>
            <span>COINEST</span>
        </div>
    </div>
    
    <div class="sidebar-menu">
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['site/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['pos/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'pos' ? 'active' : '' ?>">
                <i class="fas fa-shopping-cart"></i>
                <span>Point of Sale</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['anggota/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'anggota' ? 'active' : '' ?>">
                <i class="fas fa-users"></i>
                <span>Anggota</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['simpanan/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'simpanan' ? 'active' : '' ?>">
                <i class="fas fa-piggy-bank"></i>
                <span>Simpanan</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['pinjaman/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'pinjaman' ? 'active' : '' ?>">
                <i class="fas fa-hand-holding-usd"></i>
                <span>Pinjaman</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['produk/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'produk' ? 'active' : '' ?>">
                <i class="fas fa-box"></i>
                <span>Produk</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['laporan/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'laporan' ? 'active' : '' ?>">
                <i class="fas fa-chart-line"></i>
                <span>Laporan</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['pengaturan/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'pengaturan' ? 'active' : '' ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Pengaturan</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['inbox/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'inbox' ? 'active' : '' ?>">
                <i class="fas fa-inbox"></i>
                <span>Inbox</span>
                <span class="badge bg-danger ms-auto">2</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['promos/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'promos' ? 'active' : '' ?>">
                <i class="fas fa-gift"></i>
                <span>Promos</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="<?= \yii\helpers\Url::to(['insights/index']) ?>" class="menu-link <?= Yii::$app->controller->id === 'insights' ? 'active' : '' ?>">
                <i class="fas fa-lightbulb"></i>
                <span>Insights</span>
            </a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content" id="main-content">
    <!-- Top Navbar -->
    <div class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="ms-3">
                <input type="text" class="form-control" placeholder="Search placeholder" style="width: 300px; border-radius: 8px;">
            </div>
        </div>
        
        <div class="user-menu">
            <?php if (!Yii::$app->user->isGuest): ?>
                <?php $user = Yii::$app->user->identity; ?>
                <button class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px;">
                    <i class="fas fa-bell"></i>
                </button>
                
                <div class="user-info">
                    <p class="user-name"><?= Html::encode($user->nama_pengguna ?? 'User') ?></p>
                    <p class="user-role"><?= Html::encode(ucfirst($user->peran ?? 'guest')) ?></p>
                </div>
                <div class="user-avatar">
                    <?= substr($user->nama_pengguna ?? 'U', 0, 1) ?>
                </div>
                <div class="dropdown">
                    <button class="btn btn-link text-muted" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <?= Html::beginForm(['site/logout'], 'post', ['class' => 'mb-0']) ?>
                            <?= Html::submitButton('<i class="fas fa-sign-out-alt me-2"></i>Logout', [
                                'class' => 'dropdown-item text-danger'
                            ]) ?>
                            <?= Html::endForm() ?>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Page Content -->
    <div class="content-wrapper">
        <div class="row justify-content-center">
            <div class="col-md-12 col-lg-12">
                <div class="card" style="border-radius: 20px;">
                    <div class="card-header" style="border-radius: 15px 15px 0 0;">
                        <div class="row align-items-center">
                            <div class="col">
                                <?= Breadcrumbs::widget([
                                    'links' => $this->params['breadcrumbs'] ?? [],
                                    'options' => ['class' => 'breadcrumb mb-0'],
                                ]) ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body pt-0">
                        <?= Alert::widget() ?>
                        <?= $content ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    
    sidebar.classList.toggle('collapsed');
    
    // Store sidebar state in localStorage
    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
}

// Restore sidebar state on page load
document.addEventListener('DOMContentLoaded', function() {
    const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (isCollapsed) {
        document.getElementById('sidebar').classList.add('collapsed');
    }
    
    // Mobile sidebar toggle
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    if (window.innerWidth <= 768) {
        sidebarToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('sidebar').classList.toggle('mobile-show');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.contains(e.target) && !e.target.closest('.sidebar-toggle')) {
                    sidebar.classList.remove('mobile-show');
                }
            }
        });
    }
});
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>