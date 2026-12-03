<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\City */

$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Manage Timetable'), 'url' => ['index']];

?>
<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-plus"></i> <?php echo Yii::t('academics', 'Assign Batch+Section/House+Semester') ?></h3></div>
</div>


  <div class="timetable-create">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
  </div>
