<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap5\ActiveForm */
/* @var $model app\models\LoginForm */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Masuk - Koperasi Merah Putih';
?>

<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #e8f5e8 0%, #f0f8f0 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="card shadow-lg border-0" style="border-radius: 20px;">
                    <div class="card-body p-5">
                        <!-- Logo dan Header -->
                        <div class="text-center mb-4">
                            <div class="mb-3">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle" 
                                     style="width: 80px; height: 80px; background: linear-gradient(135deg, #28a745, #34ce57);">
                                    <i class="fas fa-users text-white" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                            <h2 class="fw-bold mb-2" style="color: #1e7e34;">Koperasi Merah Putih</h2>
                            <p class="text-muted mb-0">Silakan masuk ke sistem koperasi menggunakan akun Anda</p>
                        </div>

                        <?php $form = ActiveForm::begin([
                            'id' => 'login-form',
                            'options' => ['class' => 'needs-validation', 'novalidate' => true],
                        ]); ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark" for="loginform-username">Nama Pengguna</label>
                            <div class="position-relative">
                                <?= $form->field($model, 'username', [
                                    'template' => "{input}\n{error}",
                                    'options' => ['class' => '']
                                ])->textInput([
                                    'class' => 'form-control form-control-lg ps-5',
                                    'placeholder' => 'Masukkan nama pengguna',
                                    'id' => 'loginform-username',
                                    'style' => 'border-radius: 12px; border: 2px solid #e9ecef; padding-left: 50px;'
                                ])->label(false) ?>
                                <i class="fas fa-user position-absolute" style="left: 18px; top: 18px; color: #6c757d; font-size: 1.1rem;"></i>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark" for="loginform-password">Kata Sandi</label>
                            <div class="position-relative">
                                <?= $form->field($model, 'password', [
                                    'template' => "{input}\n{error}",
                                    'options' => ['class' => '']
                                ])->passwordInput([
                                    'class' => 'form-control form-control-lg ps-5 pe-5',
                                    'placeholder' => 'Masukkan kata sandi',
                                    'id' => 'loginform-password',
                                    'style' => 'border-radius: 12px; border: 2px solid #e9ecef; padding-left: 50px; padding-right: 50px;'
                                ])->label(false) ?>
                                <i class="fas fa-lock position-absolute" style="left: 18px; top: 18px; color: #6c757d; font-size: 1.1rem;"></i>
                                <i class="fas fa-eye-slash position-absolute password-toggle" 
                                   style="right: 18px; top: 18px; color: #6c757d; cursor: pointer; font-size: 1.1rem;"
                                   onclick="togglePassword()"></i>
                            </div>
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <?= $form->field($model, 'rememberMe', [
                                'template' => "<div class=\"form-check\">{input}{label}</div>",
                                'options' => ['class' => '']
                            ])->checkbox([
                                'class' => 'form-check-input',
                                'style' => 'border-radius: 4px;'
                            ])->label('Ingat saya', [
                                'class' => 'form-check-label text-muted'
                            ]) ?>
                            
                            <a href="#" class="text-decoration-none" style="color: #28a745;">Lupa kata sandi?</a>
                        </div>

                        <div class="d-grid mb-4">
                            <?= Html::submitButton('Masuk', [
                                'class' => 'btn btn-lg text-white fw-semibold',
                                'style' => 'background: linear-gradient(135deg, #28a745, #34ce57); border: none; border-radius: 12px; padding: 15px;'
                            ]) ?>
                        </div>

                        <?php ActiveForm::end(); ?>

                        <!-- Demo Credentials -->
                        <div class="mt-4 p-4 rounded" style="background-color: #f8f9fa; border-left: 4px solid #28a745;">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="fas fa-info-circle me-2"></i>Akun Demo
                            </h6>
                            <div class="row">
                                <div class="col-12">
                                    <small class="text-muted d-block mb-1">
                                        <strong>Admin:</strong> admin / admin
                                    </small>
                                    <small class="text-muted d-block mb-1">
                                        <strong>Kasir:</strong> kasir1 / kasir1
                                    </small>
                                    <small class="text-muted d-block">
                                        <strong>Anggota:</strong> anggota1 / anggota1
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                © <?= date('Y') ?> Koperasi Merah Putih. Hak cipta dilindungi.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById('loginform-password');
    const toggleIcon = document.querySelector('.password-toggle');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
    
    // Auto focus on username field
    const usernameField = document.querySelector('input[name="LoginForm[username]"]');
    if (usernameField) {
        setTimeout(() => usernameField.focus(), 100);
    }
    
    // Add loading state to submit button
    const submitButton = document.querySelector('button[type="submit"]');
    const loginForm = document.getElementById('login-form');
    
    if (loginForm && submitButton) {
        loginForm.addEventListener('submit', function() {
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
            submitButton.disabled = true;
        });
    }
});
</script>

<style>
.form-control:focus {
    border-color: #28a745 !important;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
}

.form-check-input:checked {
    background-color: #28a745;
    border-color: #28a745;
}

.btn:hover {
    transform: translateY(-2px);
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3) !important;
}

.card {
    backdrop-filter: blur(10px);
    background-color: rgba(255, 255, 255, 0.95);
}

.password-toggle:hover {
    color: #28a745 !important;
}

.form-control {
    transition: all 0.3s ease;
}

.form-control:hover {
    border-color: #28a745;
}

.invalid-feedback {
    display: block;
    margin-top: 0.5rem;
    font-size: 0.875rem;
    color: #dc3545;
}

.was-validated .form-control:invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.was-validated .form-control:valid {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

@media (max-width: 576px) {
    .card-body {
        padding: 2rem 1.5rem !important;
    }
    
    .form-control-lg {
        font-size: 1rem;
        padding: 12px 40px 12px 40px;
    }
    
    .position-absolute {
        font-size: 1rem !important;
    }
    
    .password-toggle {
        right: 15px !important;
        top: 15px !important;
    }
}
</style>