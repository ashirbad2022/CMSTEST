<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\course\models\Courses */

$this->title = Yii::t('academics', 'Take Modular Test Attendance');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Manage Modular Test Attendance'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= Yii::$app->session->getFlash('msgg') ?>
<div class="col-xs-12">
    <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-plus"></i> <?php echo Yii::t('academics', 'Take Modular Test Attendance') ?></h3></div>
    <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
        <div class="col-xs-4 edusecArLangHide"></div>
        <div class="col-xs-4 edusecArLangHide"></div>
        <div class="col-xs-4 left-padding">
            <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
        </div>
    </div>
</div>

<div class="student-attendance-create">
     <?= $this->render('_form', [
        'model' => $model,
        'cid' => $did,
    ]) ?>
</div>
