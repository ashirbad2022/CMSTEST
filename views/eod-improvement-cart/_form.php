<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\EodImprovementCart $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="eod-improvement-cart-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'student_id')->textInput() ?>

    <?= $form->field($model, 'stu_regno')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'stu_semester')->textInput() ?>

    <?= $form->field($model, 'paper_code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'paper_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'grade')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'component')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'fee_amount')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'payment_status')->textInput() ?>

    <?= $form->field($model, 'application_status')->textInput() ?>

    <?= $form->field($model, 'created_by')->textInput() ?>

    <?= $form->field($model, 'updated_by')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <?= $form->field($model, 'is_status')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
