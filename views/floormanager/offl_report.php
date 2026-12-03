<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Floor Manager Report (Offline Class Report)');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Floor Management')];
$this->params['breadcrumbs'][] =$this->title;

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?=$this->title?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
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
              
          ['label' => Yii::t('mentor', 'Date'),
          'attribute' => 'today_date',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->today_date));
                },
          'filter' => \yii\jui\DatePicker::widget([
                'model'=>$searchModel,
                'attribute'=>'today_date',
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
                    'changeYear'=> true,
        'defaultValue'=>null,
        'yearRange'=>'1900:'.(date('Y')+1),
        'defaultDate'=> null,],
           'options'=>[
        'id' => 'today_date',
                    'value' => NULL,
        'class'=>'form-control',
                     ],
            ]),
      'format' => 'html',
           
            ],
            ['label'=>'Time (From - To)',
          'value'=>function($model)
          {
              return $model->timefrom." - ".$model->timeto;
          }
             ],
            
            ['label'=>'Course',
          'attribute'=>'course_tt',
          'value'=>function($model)
          {
              return $model->courseBy->course_name;
          }
             ],
             
            ['label'=>'Batch',
          'attribute'=>'batch_tt',
          'value'=>function($model)
          {
              return $model->batchBy->batch_name;
          }
             ],
             
             ['label'=>'Semester',
          'attribute'=>'semester_tt',
             ],
             
            
            'group_attended',
            
             ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'sectionhousename_tt',
          'value' => 'sectionhouseBy.section_name',
          'filter' => ArrayHelper::map(\app\modules\academics\models\Tablesheetfloormanager::find()->all(), function($model){if($model->sectionhousetype_tt=='S')
              return $model->sectionhousename_tt;
              else 
              return $model->sectionhousename_tt;
          },function($model){if($model->sectionhousetype_tt=='S')
              return $model->onlyifsectionBy->section_name;
               else 
               return $model->onlyifhouseBy->section_name;
          },function($model){if($model->sectionhousetype_tt=='S')
              return "Section";
              else 
              return "House";
          })
          
         // 'filter' => ''
          ],
          
           
            
            
            [
            'attribute' => 'subject_taught',
            'value' => 'subjectxBy.subject_name',
            ],
             [
            'attribute' => 'faculty_present',
            'value' => function ($model) {                      
        return $model->subjectteacherEmployee->emp_first_name.' '.$model->subjectteacherEmployee->emp_middle_name.' '.$model->subjectteacherEmployee->emp_last_name;
    },
    
    
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
          
              ],
          
          [ 'label'=>'Class',
            'attribute' => 'class_cancelled',
            'value' => function($model)
            {
                if($model->class_cancelled=='0')
                return "Held";
                else
                return "Cancelled";
            },
            ],
            
            'is_late',
            'is_early',
        
      [
         'class' => 'app\components\CustomActionColumn', 'template' => '',
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
