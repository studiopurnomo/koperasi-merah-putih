<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Pinjaman */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Tambah Pinjaman Baru';
$this->params['breadcrumbs'][] = ['label' => 'Pinjaman', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-plus me-2"></i>
                        <?= Html::encode($this->title) ?>
                    </h5>
                </div>
                
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'options' => ['class' => 'needs-validation', 'novalidate' => true],
                        'fieldConfig' => [
                            'template' => '{label}{input}{error}',
                            'labelOptions' => ['class' => 'form-label fw-bold'],
                            'inputOptions' => ['class' => 'form-control'],
                            'errorOptions' => ['class' => 'invalid-feedback d-block'],
                        ],
                    ]); ?>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'anggota_id')->dropDownList(
                                ArrayHelper::map(\app\models\Anggota::find()->where(['status_anggota' => 'aktif'])->all(), 'id', 'nama_lengkap'),
                                ['prompt' => 'Pilih Anggota...', 'class' => 'form-select']
                            ) ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'nomor_pinjaman')->textInput([
                                'maxlength' => true, 
                                'placeholder' => 'Nomor akan dibuat otomatis jika kosong'
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'jumlah_pinjaman')->textInput([
                                'type' => 'number',
                                'min' => 0,
                                'step' => 'any',
                                'placeholder' => 'Jumlah pinjaman yang diajukan'
                            ]) ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'bunga_persen')->textInput([
                                'type' => 'number',
                                'min' => 0,
                                'max' => 100,
                                'step' => '0.01',
                                'placeholder' => 'Persentase bunga per tahun'
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'tenor_bulan')->textInput([
                                'type' => 'number',
                                'min' => 1,
                                'max' => 60,
                                'placeholder' => 'Jangka waktu pinjaman dalam bulan'
                            ]) ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'tanggal_pinjaman')->input('date', [
                                'value' => date('Y-m-d')
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <?= $form->field($model, 'tujuan_pinjaman')->textarea([
                                'rows' => 3,
                                'placeholder' => 'Jelaskan tujuan penggunaan pinjaman'
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'jaminan')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Jenis jaminan yang diserahkan'
                            ]) ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'status_pinjaman')->dropDownList([
                                'menunggu' => 'Menunggu Persetujuan',
                                'disetujui' => 'Disetujui',
                                'aktif' => 'Aktif'
                            ], ['class' => 'form-select']) ?>
                        </div>
                    </div>

                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Informasi:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Angsuran akan dihitung otomatis berdasarkan jumlah, bunga, dan tenor</li>
                            <li>Jatuh tempo akan dihitung berdasarkan tanggal pinjaman dan tenor</li>
                            <li>Bunga dihitung dengan metode anuitas</li>
                        </ul>
                    </div>

                    <div class="form-group mt-4">
                        <div class="d-flex justify-content-between">
                            <?= Html::a('<i class="fas fa-arrow-left me-2"></i>Kembali', ['index'], [
                                'class' => 'btn btn-secondary'
                            ]) ?>
                            
                            <?= Html::submitButton('<i class="fas fa-save me-2"></i>Simpan', [
                                'class' => 'btn btn-warning'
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
    border-color: #ffc107;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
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

.alert {
    border-radius: 8px;
    border: none;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto generate loan number
    const nomorPinjamanInput = document.querySelector('#pinjaman-nomor_pinjaman');
    
    if (nomorPinjamanInput && !nomorPinjamanInput.value) {
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const day = String(today.getDate()).padStart(2, '0');
        const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
        
        nomorPinjamanInput.value = `PJM-${year}${month}${day}-${random}`;
    }
    
    // Calculate installment amount
    function calculateInstallment() {
        const jumlah = parseFloat(document.querySelector('#pinjaman-jumlah_pinjaman').value) || 0;
        const bunga = parseFloat(document.querySelector('#pinjaman-bunga_persen').value) || 0;
        const tenor = parseFloat(document.querySelector('#pinjaman-tenor_bulan').value) || 0;
        
        if (jumlah > 0 && bunga > 0 && tenor > 0) {
            const bungaBulan = (bunga / 100) / 12;
            const angsuran = (jumlah * bungaBulan * Math.pow(1 + bungaBulan, tenor)) / (Math.pow(1 + bungaBulan, tenor) - 1);
            
            // Display calculation info
            let infoDiv = document.querySelector('#calculation-info');
            if (!infoDiv) {
                infoDiv = document.createElement('div');
                infoDiv.id = 'calculation-info';
                infoDiv.className = 'alert alert-success mt-2';
                document.querySelector('#pinjaman-tenor_bulan').parentNode.appendChild(infoDiv);
            }
            
            infoDiv.innerHTML = `
                <i class="fas fa-calculator me-2"></i>
                <strong>Perkiraan Angsuran:</strong> 
                ${new Intl.NumberFormat('id-ID', {style: 'currency', currency: 'IDR'}).format(angsuran)} per bulan
            `;
        }
    }
    
    // Bind calculation to input changes
    ['#pinjaman-jumlah_pinjaman', '#pinjaman-bunga_persen', '#pinjaman-tenor_bulan'].forEach(selector => {
        const input = document.querySelector(selector);
        if (input) {
            input.addEventListener('input', calculateInstallment);
        }
    });
    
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
});
</script>