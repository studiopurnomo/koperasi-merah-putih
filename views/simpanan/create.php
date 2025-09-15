<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\RekeningSimpanan */
/* @var $jenisSimpanan app\models\JenisSimpanan[] */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Tambah Rekening Simpanan';
$this->params['breadcrumbs'][] = ['label' => 'Rekening Simpanan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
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
                            <?= $form->field($model, 'jenis_simpanan_id')->dropDownList(
                                ArrayHelper::map($jenisSimpanan, 'id', 'nama'),
                                ['prompt' => 'Pilih Jenis Simpanan...', 'class' => 'form-select']
                            ) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'nomor_rekening')->textInput(['maxlength' => true, 'placeholder' => 'Nomor rekening akan dibuat otomatis']) ?>
                        </div>
                        
                        <div class="col-md-6">
                            <?= $form->field($model, 'saldo')->textInput([
                                'type' => 'number',
                                'min' => 0,
                                'step' => 'any',
                                'placeholder' => 'Setoran awal (opsional)'
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <?= $form->field($model, 'status_rekening')->dropDownList([
                                'aktif' => 'Aktif',
                                'tidak_aktif' => 'Tidak Aktif'
                            ], ['class' => 'form-select']) ?>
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
</style>

<script>
// Auto generate account number
document.addEventListener('DOMContentLoaded', function() {
    const anggotaSelect = document.querySelector('#rekeningSimpanan-anggota_id');
    const jenisSelect = document.querySelector('#rekeningSimpanan-jenis_simpanan_id');
    const nomorRekeningInput = document.querySelector('#rekeningSimpanan-nomor_rekening');
    
    function generateAccountNumber() {
        if (anggotaSelect.value && jenisSelect.value) {
            const anggotaId = anggotaSelect.value.padStart(4, '0');
            const jenisId = jenisSelect.value.padStart(2, '0');
            const timestamp = Date.now().toString().slice(-6);
            
            nomorRekeningInput.value = `SP${jenisId}${anggotaId}${timestamp}`;
        }
    }
    
    anggotaSelect.addEventListener('change', generateAccountNumber);
    jenisSelect.addEventListener('change', generateAccountNumber);
});
</script>