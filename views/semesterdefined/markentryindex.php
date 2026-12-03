<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Lock/Unlock Mark Entry Feature');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
 <?php if (Yii::$app->session->hasFlash('success')): ?>
  <div class="alert alert-success alert-dismissable">
  <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
  <h4><i class="icon fa fa-check"></i>Saved!</h4>
  <?= Yii::$app->session->getFlash('success') ?>
  </div>
<?php endif; ?>
<div class="col-xs-12">
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-6 col-sm-6 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
       
      </div>
       <div class="col-xs-4 left-padding">
        
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="semesterdefined-index">
      <?php
	\yii\widgets\Pjax::begin(
	    [
		'id' => 'course-id',
		'enablePushState'=>false,
		'enableReplaceState' =>false,
	    ]
	); ?>
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
        ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'sem_course_master_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
          ],
        ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'sem_batch_master_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->where(['is_status' => 0])->all(), 'batch_id', 'batch_name', 'batchCourse.course_name')
            ],
        ['label' => Yii::t('academics', 'Semester'),
          'attribute' => 'semester',
          'value' => 'semester'],
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'sem_section_house_type',
          'value' => function ($model) {if ($model->sem_section_house_type=='H'){return 'House';}
          else if ($model->sem_section_house_type=='S'){return 'Section';}
          else {return 'Others';}
            },
          'filter' => ArrayHelper::map(app\modules\academics\models\SemesterDefined::find()->select('sem_section_house_type')->distinct()->all(), 'sem_section_house_type', function ($model) {if ($model->sem_section_house_type=='H'){return 'House';}
          else if ($model->sem_section_house_type=='S'){return 'Section';}
          else {return 'Others';}
            })

        ],
        
         [
            'label' => Yii::t('academics', 'Mark Entry Status'),
			'class' => '\pheme\grid\ToggleColumn',
			'contentOptions' => ['class' => 'text-center'],
			'attribute'=>'is_markentry_active',
			'format' => 'raw',
			'enableAjax' => false,
			'filter'=>['0'=>'Open', '1'=>'Locked'],
		    ],
		    
         
         
        [
         'class' => 'app\components\CustomActionColumn','template'=>''
        ],
          ],
      ]); ?>
    
   	<?php \yii\widgets\Pjax::end(); ?>    
       </div>
     </div>
  </div>
</div>

