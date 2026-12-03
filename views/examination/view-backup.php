<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\City */

$this->title = $model->subjectexam_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Examination and Marks'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
  <div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('academics', 'Examination and Marks'); ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 left-padding">
    <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
    </div>
    <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'Update'), ['update', 'id' => $model->subjectexam_id], ['class' => 'btn btn-block btn-info']) ?>
    </div>
    <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'Delete'), ['delete', 'id' => $model->subjectexam_id], [
            'class' => 'btn btn-block btn-danger',
            'data' => [
                'confirm' => Yii::t('academics', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?> 
    </div>
   </div>
</div>
  
<div class="col-xs-12">
<div class="box box-primary view-item">
  <div class="examination-view">
     <?= DetailView::widget([
        'model' => $model,
    'options'=>['class'=>'table  detail-view'],
        'attributes' => [
            'subjectexam_id',
            'subjectfromShst.subject_name',
            'examfromExamdefined.exam_name',
            [
        'attribute' => 'created_at',
        'value' => Yii::$app->formatter->asDateTime($model->created_at),
        ],
            [
        'attribute' => 'created_by',
        //'label' => 'Created By',
        'value' => $model->createdBy->user_login_id,
        ],
        [
        'attribute' => 'updated_at',
        'value' => ($model->updated_at == null) ? " - ": Yii::$app->formatter->asDateTime($model->updated_at),
        ],
        [
        'attribute' => 'updated_by',
        //'label' => 'Updated By',
         'value' => ($model->updated_by == null) ? " - ":$model->updatedBy->user_login_id,
        ],
          //  'is_status', 
        ],
    ]) ?>


</div>
</div>
</div>
