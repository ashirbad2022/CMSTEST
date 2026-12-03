<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\State */

$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Update Examination and Due Date for Marks Entry Setting', [
    'modelClass' => 'Setmarkentrydeadline',
]), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->med_id, 'url' => ['view', 'id' => $model->med_id]];
$this->params['breadcrumbs'][] = Yii::t('academics', 'Update');
?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-edit"></i> <?php echo Yii::t('academics', 'Update:', [
    'modelClass' => 'Setmarkentrydeadline',
]). ' ' . $model->med_id; ?> </h3>
  </div>
  <div class="col-xs-4"></div>
    <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
	<div class="col-xs-4 edusecArLangHide"></div>
	<div class="col-xs-4 edusecArLangHide"></div>
	<div class="col-xs-4 left-padding">
	<?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
	</div>
    </div>
 </div>
  
 <div class="setmarkentrydeadline-update">

   <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

  </div>
