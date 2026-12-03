<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\mentor\models\Mentorallotment */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mentorallotment-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'stu_master_stu_info_id')->textInput() ?>

    <?= $form->field($model, 'stu_master_user_id')->textInput() ?>

    <?= $form->field($model, 'stu_master_nationality_id')->textInput() ?>

    <?= $form->field($model, 'stu_master_category_id')->textInput() ?>

    <?= $form->field($model, 'stu_master_course_id')->textInput() ?>

    <?= $form->field($model, 'stu_master_batch_id')->textInput() ?>

    <?= $form->field($model, 'stu_master_section_id')->textInput() ?>

    <?= $form->field($model, 'student_master_house_id')->textInput() ?>

    <?= $form->field($model, 'grop')->textInput() ?>

    <?= $form->field($model, 'honors')->textInput(['maxlength' => 1]) ?>

    <?= $form->field($model, 'vcourse1')->textInput() ?>

    <?= $form->field($model, 'vcourse2')->textInput() ?>

    <?= $form->field($model, 'vcourse3')->textInput() ?>

    <?= $form->field($model, 'mentor_id')->textInput(['maxlength' => 11]) ?>

    <?= $form->field($model, 'stu_master_stu_status_id')->textInput() ?>

    <?= $form->field($model, 'stu_master_stu_address_id')->textInput() ?>

    <?= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'created_by')->textInput() ?>

    <?= $form->field($model, 'updated_at')->textInput() ?>

    <?= $form->field($model, 'updated_by')->textInput() ?>

    <?= $form->field($model, 'is_status')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('mentor', 'Create') : Yii::t('mentor', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
