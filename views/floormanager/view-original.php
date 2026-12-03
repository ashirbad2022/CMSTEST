<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\City */

$this->title = $model->fm_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Floor Management'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
  <div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('academics', 'View Class Taken Details'); ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 left-padding">
    <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
    </div>
    <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'Update'), ['update', 'id' => $model->fm_id], ['class' => 'btn btn-block btn-info']) ?>
    </div>
    <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'Delete'), ['delete', 'id' => $model->fm_id], [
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
  <div class="floormanager-view">
     <?= DetailView::widget([
        'model' => $model,
    'options'=>['class'=>'table  detail-view'],
        'attributes' => [
           'fm_id',
            'fm_date',
            'fm_classstarttime',
            'fm_classendtime',
            'fm_course_id',
            'fm_batch_id',
            'fm_semester',
            'fm_section_house_type',
            'fm_section_house_id',
            'fm_subject_id',
            'fm_actual_teacher_id',
            'fm_is_actual_teacher_absent',
            'fm_actual_teacher_absent_type',
            'fm_substitute_teacher_id',
            'fm_teacher_type',
            'fm_student_group',
            'abnormality_remarks',
            'late_coming',
            'over_time:datetime',
            'created_at',
            'created_by',
            'updated_at',
            'updated_by',
            'is_status',
            
            
        ],
    ]) ?>


</div>
</div>
</div>
