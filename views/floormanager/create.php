<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\City */

$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Floor Management'), 'url' => ['index']];

$empInfo = app\modules\employee\models\EmpMaster::find()->where([ 'emp_master_user_id' => Yii::$app->getid->getId()])->one();
if (isset($empInfo)){


if ($empInfo->is_floormanager=='1'){
?>
<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-plus"></i> <?php echo Yii::t('academics', 'Enter Daily Class Details') ?></h3></div>
</div>


  <div class="floormanager-create">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
  </div>
  <?php 
  } } 
  ?>

