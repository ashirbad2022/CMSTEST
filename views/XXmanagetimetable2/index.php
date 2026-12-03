<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Manage Timetable Subject and Teacher Allotment');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-9 col-sm-9 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    Manage Timetable Subject and Teacher Allotment</h3></div>
      <div class="col-lg-3 col-sm-3 col-xs-12 no-padding" style="padding-top: 20px !important;">

      <div class="col-xs-6 left-padding">
       
      </div>
       <div class="col-xs-6 left-padding">
       
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="timetable-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
            //'shst_id',
              ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'tt_course_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
          ],
          ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'tt_batch_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->all(), 'batch_id', 'batch_name')
          ],
            
            'tt_semester',
            //'shst_section_house_type',
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'tt_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          'filter' => ArrayHelper::map(\app\modules\academics\models\Timetablemaster::find()->all(), function($model){if($model->tt_section_house_type=='S')
              return $model->tt_section_house_id;
              else 
              return $model->tt_section_house_id;
          },function($model){if($model->tt_section_house_type=='S')
              return $model->onlyifsectionBy->section_name;
               else 
               return $model->onlyifhouseBy->section_name;
          },function($model){if($model->tt_section_house_type=='S')
              return "Section";
              else 
              return "House";
          })
          
         // 'filter' => ''
          ],
          'starttime',
          'endtime',
          'lunch_time_start',
          'lunch_time_end',
          ['label' => Yii::t('academics', 'Hobby Class On'),
          'attribute' => 'hobby_day',
          'value' => function ($model){
            if ($model->hobby_day=='0'){return '';}
            if ($model->hobby_day=='1'){return 'Monday';}
            if ($model->hobby_day=='2'){return 'Tuesday';}
            if ($model->hobby_day=='3'){return 'Wednesday';}
            if ($model->hobby_day=='4'){return 'Thursday';}
            if ($model->hobby_day=='5'){return 'Friday';}
            if ($model->hobby_day=='6'){return 'saturday';}
            else {return '';}
          },
          'filter' => '',
          ],
          'hobby_time_start',
          'hobby_time_end',

          
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{allotment}',
         'buttons'=> [
               
                 'allotment'=> function($url,$model) {
if (Yii::$app->user->can('/academics/managetimetable/allotment')) {

                    return Html::a( '<span class="glyphicon glyphicon-user"></span>', $url);

} 

                },	
		    ],
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
