<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\Examination;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\student\models\StuMaster;
use app\modules\academics\models\Admitcardmaster;
use app\modules\academics\models\ExamAttendance;
use app\modules\academics\models\Examinationsitting;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

if (isset($id))
{
$current_exam=Examinationsitting::find()->andWhere(['id'=>$id])->One();
$current_exam_master=Admitcardmaster::find()->andWhere(['id'=>$current_exam->xam_id])->One();

if ($current_exam->s_type=='S')
{
    
    $section = \app\modules\course\models\SectionDefined::findOne(['sid'=>$current_exam->section_name])->section_name;
}
else if ($current_exam->s_type=='H')
{
 
    $section = \app\modules\academics\models\HouseDefined::findOne($model->section_name)->section_name;
}
}
$this->title = Yii::t('academics', 'Examination Attendnace Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>



<div class="col-xs-12">
  <div class="col-lg-10 col-sm-10 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo Yii::t('academics', $current_exam_master->exam_name.'/'.$current_exam_master->batchBy->batch_name.'/'.$section.'/<font color="blue">'.$current_exam->paper_name.' ('.$current_exam->paper_code.')/ (Date of Examination: '.date("d-m-Y", strtotime($current_exam->exam_date)).' '.$current_exam->xamtime.')</font>') ?></h3></div>
      <div class="col-lg-2 col-sm-2 col-xs-12 no-padding" style="padding-top: 20px !important;">
          <div class="col-xs-6 left-padding edusecArLangHide">
<?= Html::a(Yii::t('course', 'EXCEL'), ['/export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
     </div>
     <div class="col-xs-6 left-padding edusecArLangHide">
<?= Html::a(Yii::t('course', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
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
              
               
         
          ['label' => Yii::t('academics', 'Registration No.'),
          'attribute'=>'stu_unique_id',
          'value' => function($model)
          {
           return $model->stuInfos->stu_unique_id;
          }
          
          ], 
          
         ['label' => Yii::t('academics', 'Student Name'),
          'attribute'=>'studentname',
          'value' => function($model)
          {
           return $model->stuInfos->stu_first_name.' '.$model->stuInfos->stu_middle_name.' '.$model->stuInfos->stu_last_name;
          }
          
          ],
          
           ['label' => Yii::t('academics', 'Attendance'),
          'attribute'=>'student_marks_present_absent',
          'format'=>'raw',
          'value' => function($model)
          {
              if($model->student_marks_present_absent=='1')
              {
               return "<i class=\"fa fa-check-circle\" style=\"color:green\"></i>";   
              }
              else
              {
              return "<i class=\"fa fa-times-circle\" style=\"color:red\"></i>";    
              }
           
          },
          'filter'=>['1'=>'Present','0'=>'Absent']
          
          ],
          
          'rem',
         
          
          
       [
			'class' => 'app\components\CustomActionColumn',
			'template' => ''
		    ],
		],
	    ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
