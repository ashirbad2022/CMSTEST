<?php

use yii\helpers\Html;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\models\City */



$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Lessonplan'), 'url' => ['index']];
if (isset($model->subjectBy->subject_name)){

$xs = app\modules\academics\models\FacultyBooks::find()->andWhere(['subject_id' => $model->subjectBy->subject_id])->all();

  if (count($xs)>0){
  //  echo count($xs);
  $this->params['breadcrumbs'][] = ['label' => $model->subjectBy->subject_name, 'url' => ['view', 'id' => $model->id]];
  }
  else {return Yii::$app->response->redirect(Url::to(['lessonplan/index']));}
}
else {return Yii::$app->response->redirect(Url::to(['lessonplan/index']));}
$this->params['breadcrumbs'][] = Yii::t('academics', 'Add or Update Topics');
?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-book"></i> <?php echo Yii::t('academics', $model->subjectBy->subject_name) ?> </h3>
  </div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
	<div class="col-xs-4 edusecArLangHide"></div>
	<div class="col-xs-4 edusecArLangHide"></div>
	<div class="col-xs-4 left-padding">
	<?= Html::a(Yii::t('academics', 'Back'), ['view','id' => $model->id], ['class' => 'btn btn-block btn-back']) ?>
	</div>
  </div>
</div>
  
   <div class="lessonplan-update">

    <?= $this->render('_form', [
        'model' => $model,
        'modelDetails' => $modelDetails
    ]) ?>

  </div>

