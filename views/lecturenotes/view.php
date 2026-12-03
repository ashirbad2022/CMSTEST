<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\City */

$this->title = $model->shst_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Class/Subject/Teacher Allotment'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
  <div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('academics', 'View Class/Subject/Teacher Allotment Details'); ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 left-padding">
    <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
    </div>
    <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'Update'), ['update', 'id' => $model->shst_id], ['class' => 'btn btn-block btn-info']) ?>
    </div>
    <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'Delete'), ['delete', 'id' => $model->shst_id], [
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
  <div class="sectionhousesubjectteacher-view">
     <?= DetailView::widget([
        'model' => $model,
    'options'=>['class'=>'table  detail-view'],
        'attributes' => [
            'shst_id',
            'shst_course_id',
            'shst_batch_id',
            'shst_semester',
            'shst_section_house_type',
            'shst_section_house_id',
            'shst_semester_master_id',
            'shst_subject_id',
            'shst_teacher_id',
            'teacher_type',
            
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
           // 'is_status',, 
        ],
    ]) ?>


</div>
</div>
</div>

