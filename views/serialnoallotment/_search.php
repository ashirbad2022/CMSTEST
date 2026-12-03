<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\mentor\models\MentorallotmentSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mentorallotment-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'stu_master_id') ?>

    <?= $form->field($model, 'stu_master_stu_info_id') ?>

    <?= $form->field($model, 'stu_master_user_id') ?>

    <?= $form->field($model, 'stu_master_nationality_id') ?>

    <?= $form->field($model, 'stu_master_category_id') ?>

    <?php // echo $form->field($model, 'stu_master_course_id') ?>

    <?php // echo $form->field($model, 'stu_master_batch_id') ?>

    <?php // echo $form->field($model, 'stu_master_section_id') ?>

    <?php // echo $form->field($model, 'student_master_house_id') ?>

    <?php // echo $form->field($model, 'grop') ?>

    <?php // echo $form->field($model, 'honors') ?>

    <?php // echo $form->field($model, 'vcourse1') ?>

    <?php // echo $form->field($model, 'vcourse2') ?>

    <?php // echo $form->field($model, 'vcourse3') ?>

    <?php // echo $form->field($model, 'mentor_id') ?>

    <?php // echo $form->field($model, 'stu_master_stu_status_id') ?>

    <?php // echo $form->field($model, 'stu_master_stu_address_id') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'created_by') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'updated_by') ?>

    <?php // echo $form->field($model, 'is_status') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('mentor', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('mentor', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
