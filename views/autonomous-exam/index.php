<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\Examination;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\student\models\StuMaster;
use app\modules\academics\models\Admitcardmaster;
use app\modules\academics\models\ExamAttendance;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Examination Attendnace');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<?php if (Yii::$app->session->hasFlash('success')): ?>
  <div class="alert alert-success alert-dismissable">
  <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
  <h4><i class="icon fa fa-check"></i>Saved!</h4>
  <?= Yii::$app->session->getFlash('success') ?>
  </div>
<?php endif; ?>


<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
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
     <div class="examination-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
          'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
         
           
           ['label' => Yii::t('mentor', 'Examination Date'),
          'attribute' => 'exam_date',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->exam_date));
                },
          'filter' => \yii\jui\DatePicker::widget([
                'model'=>$searchModel,
                'attribute'=>'exam_date',
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
                    'changeYear'=> true,
        'defaultValue'=>null,
        'yearRange'=>'1900:'.(date('Y')+1),
        'defaultDate'=> null,],
           'options'=>[
        'id' => 'exam_date',
                    'value' => NULL,
        'class'=>'form-control',
                     ],
            ]),
      'format' => 'html',
           
            ],
            'sitting',
          
         'xamtime',
         'paper_code',
         'paper_name',
         ['label' => Yii::t('academics', 'Examination Name'),
          'attribute' => 'xam_id',
          'value' => 'exammasterBy.exam_name',
          'filter' => ArrayHelper::map(\app\modules\academics\models\Admitcardmaster::find()->orderBy(['exam_name'=>SORT_ASC])->all(),'id','exam_name')
          
         // 'filter' => ''
          ],
           ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'the_batch_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->orderBy(['batch_id'=>SORT_DESC])->all(), 'batch_id', 'batch_name','batchCourse.course_name')
          ],
         ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'section_house_name',
          'value' => function ($model) { 
              if($model->s_type=='H')
                    return \app\modules\academics\models\HouseDefined::findOne($model->section_name)->section_name;
                    else
                    return \app\modules\course\models\SectionDefined::findOne(['sid'=>$model->section_name])->section_name;
                    
                },
          'filter' => ArrayHelper::map(\app\modules\academics\models\Timetablemaster::find()->all(), function($model){if($model->tt_section_house_type=='S')
              return 'S'.$model->tt_section_house_id;
              else 
              return 'H'.$model->tt_section_house_id;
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
         ['label' => Yii::t('academics', 'Total Students'),
          'value' => function($model)
          {
$count=ExamAttendance::find()->andWhere(['xam_name'=>$model->id])->count();
if($count>0)
return $count;
else
return '-';
          },
          ],
          
           ['label' => Yii::t('academics', 'Attended'),
          'value' => function($model)
          {
if(ExamAttendance::find()->andWhere(['xam_name'=>$model->id])->count()==0)
{
    return "-";
}
else
return ExamAttendance::find()->andWhere(['xam_name'=>$model->id])->andWhere(['student_marks_present_absent'=>1])->count();

      },
          ],
          
           ['label' => Yii::t('academics', 'Absent'),
          'value' => function($model)
          {
if(ExamAttendance::find()->andWhere(['xam_name'=>$model->id])->count()==0)
{
    return "-";
}
else
return ExamAttendance::find()->andWhere(['xam_name'=>$model->id])->andWhere(['student_marks_present_absent'=>0])->count();

      },
          ],
          [
              'format'=>'raw',
            'value'=>function ($model) {
				        return ((Yii::$app->user->can("/academics/autonomous-exam/index") AND ExamAttendance::find()->andWhere(['xam_name'=>$model->id])->count()>0) ? Html::a('<i class="fa fa-file-excel-o"></i>&nbsp;'.Yii::t('stu', 'Report'), ['report', 'd' => $model->id], ['class' => 'btn-sm btn btn-info', 'id' => 'export-pdf', 'target' => 'blank']) : '');
				    }, ],
          
       [
			'class' => 'app\components\CustomActionColumn',
			'template' => '{attendance} {updateattendance}','buttons' => [
				'attendance' => function ($url, $model) {
				        return ((Yii::$app->user->can("/academics/autonomous-exam/attendance") AND ExamAttendance::find()->andWhere(['xam_name'=>$model->id])->count()==0) ? Html::a('<i class="fa fa-child"></i><i class="fa fa-female"></i>&nbsp;'.Yii::t('stu', 'Enter&nbsp;Attendance'), ['attendance', 'id' => $model->id], ['class' => 'btn-sm btn btn-success', 'id' => 'export-pdf', 'target' => 'blank']) : '');
				    },
				    
				'updateattendance' => function ($url, $model) {
				        return ((Yii::$app->user->can("/academics/autonomous-exam/updateattendance") AND ExamAttendance::find()->andWhere(['xam_name'=>$model->id])->count()>0) ? Html::a('<i class="fa fa-child"></i><i class="fa fa-female"></i>&nbsp;'.Yii::t('stu', 'Edit&nbsp;Attendance'), ['updateattendance', 'id' => $model->id], ['class' => 'btn-sm btn btn-warning', 'id' => 'export-pdf', 'target' => 'blank']) : '');
				    },
				    
			],
		    ],
		],
	    ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
