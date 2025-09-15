<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Anggota */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Tambah Anggota Baru';
$this->params['breadcrumbs'][] = ['label' => 'Anggota', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i>
                        <?= Html::encode($this->title) ?>
                    </h5>
                </div>
                
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'options' => ['class' => 'needs-validation', 'novalidate' => true, 'enctype' => 'multipart/form-data'],
                        'fieldConfig' => [
                            'template' => '{label}{input}{error}',
                            'labelOptions' => ['class' => 'form-label fw-bold'],
                            'inputOptions' => ['class' => 'form-control'],
                            'errorOptions' => ['class' => 'invalid-feedback d-block'],
                        ],
                    ]); ?>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'kode_anggota')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Kode akan dibuat otomatis jika kosong'
                            ]) ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'nama_lengkap')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Masukkan nama lengkap'
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'no_ktp')->textInput([
                                'maxlength' => true,
                                'placeholder' => '16 digit nomor KTP'
                            ]) ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'telepon')->textInput([
                                'maxlength' => true,
                                'placeholder' => '08xxxxxxxxxx'
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <?= $form->field($model, 'alamat')->textarea([
                                'rows' => 3,
                                'placeholder' => 'Alamat lengkap anggota'
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'tanggal_bergabung')->input('date', [
                                'value' => date('Y-m-d')
                            ]) ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'status_anggota')->dropDownList([
                                'aktif' => 'Aktif',
                                'tidak_aktif' => 'Tidak Aktif'
                            ], ['class' => 'form-select', 'prompt' => 'Pilih Status']) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'pekerjaan')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Pekerjaan saat ini'
                            ]) ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'penghasilan_bulanan')->input('number', [
                                'min' => 0,
                                'step' => 'any',
                                'placeholder' => 'Penghasilan per bulan'
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'nama_kontak_darurat')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Nama kontak darurat'
                            ]) ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'telepon_kontak_darurat')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Telepon kontak darurat'
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'pengguna_id')->dropDownList(
                                ArrayHelper::map(
                                    \app\models\Pengguna::find()
                                        ->where(['NOT EXISTS', 
                                            (new \yii\db\Query())
                                                ->select('1')
                                                ->from('anggota')
                                                ->where('pengguna_id = pengguna.id')
                                        ])
                                        ->all(), 
                                    'id', 
                                    'nama_pengguna'
                                ),
                                ['prompt' => 'Pilih Akun Pengguna (Opsional)', 'class' => 'form-select']
                            ) ?>
                            <small class="form-text text-muted">Hubungkan dengan akun pengguna yang sudah ada (opsional)</small>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'foto_profil')->fileInput([
                                'accept' => 'image/*',
                                'class' => 'form-control'
                            ]) ?>
                            <small class="form-text text-muted">Upload foto profil (opsional, max 2MB)</small>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <div class="d-flex justify-content-between">
                            <?= Html::a('<i class="fas fa-arrow-left me-2"></i>Kembali', ['index'], [
                                'class' => 'btn btn-secondary'
                            ]) ?>
                            
                            <?= Html::submitButton('<i class="fas fa-save me-2"></i>Simpan', [
                                'class' => 'btn btn-success'
                            ]) ?>
                        </div>
                    </div>

                    <?php ActiveForm::end(); ?>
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

.form-label {
    color: #495057;
    margin-bottom: 8px;
}

.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #ced4da;
    padding: 12px 16px;
    transition: all 0.2s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.btn {
    border-radius: 8px;
    padding: 12px 24px;
    font-weight: 500;
}

.invalid-feedback {
    margin-top: 5px;
    font-size: 0.875rem;
}

.form-text {
    margin-top: 0.25rem;
    font-size: 0.8rem;
}
</style>

<script>
// Auto generate member code
document.addEventListener('DOMContentLoaded', function() {
    const kodeAnggotaInput = document.querySelector('#anggota-kode_anggota');
    
    if (kodeAnggotaInput && !kodeAnggotaInput.value) {
        // Generate member code format: AGT-YYYYMMDD-XXX
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const day = String(today.getDate()).padStart(2, '0');
        const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
        
        kodeAnggotaInput.value = `AGT-${year}${month}${day}-${random}`;
    }
    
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
    
    // KTP validation
    const ktpInput = document.querySelector('#anggota-no_ktp');
    if (ktpInput) {
        ktpInput.addEventListener('input', function() {
            const value = this.value.replace(/\D/g, ''); // Remove non-digits
            if (value.length > 16) {
                this.value = value.substring(0, 16);
            } else {
                this.value = value;
            }
        });
    }
    
    // Phone number formatting
    const phoneInputs = document.querySelectorAll('#anggota-telepon, #anggota-telepon_kontak_darurat');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.startsWith('62')) {
                value = '0' + value.substring(2);
            }
            this.value = value;
        });
    });
});
</script>