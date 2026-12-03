<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\models\City;
use app\models\State;
use app\models\Country;
use yii\web\Controller;
use app\modules\student\models\StuInfo;
use app\modules\student\models\StuGuardians;
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuCategory;
use app\modules\employee\models\EmpMaster;
use app\modules\employee\models\EmpInfo;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\SemesterDefined;
use app\modules\academics\models\ImprovementapplyDate;
use \aayushmhu\htmltocsv\ExportButton;
use yii\widgets\Pjax;
use kartik\editable\Editable;
$this->title = Yii::t('report', 'Rechecking Script List');
$this->params['breadcrumbs'][] = $this->title;

if(isset($id))
                {
                    $z=ImprovementapplyDate::findOne($id);
                    
                    if(SemesterDefined::findOne($z->semdefined_id)->semester==1){$sp="1<sup>ST</sup>";}
                    else if(SemesterDefined::findOne($z->semdefined_id)->semester==2){$sp="2<sup>ND</sup>";}
                    else if(SemesterDefined::findOne($z->semdefined_id)->semester==3){$sp="3<sup>RD</sup>";}
                    else
                    {$sp=SemesterDefined::findOne($z->semdefined_id)->semester."<sup>TH</sup>";}
                    
                    $content=$z->application_type."/".Batches::findOne(SemesterDefined::findOne($z->semdefined_id)->sem_batch_master_id)->batch_name."/".$sp;
                }
?>

<div class="col-xs-12">
  <div class="col-lg-10 col-sm-10 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <i class="fa fa-info-circle"></i> <?= $this->title ."&nbsp;<b>(".$content.")</b>" ?></h3></div>
  <div class="col-lg-2 col-sm-2 col-xs-12 no-padding" style="padding-top: 20px !important;">

	<div class="col-xs-6 left-padding">
	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['recheckexamsetting'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	</div>
	<div class="col-xs-6 left-padding">
	<?= Html::a(Yii::t('course', 'EXCEL'), ['/export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
	
	</div>
  </div>
</div>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
               <div class="box-body table-responsive no-padding">
                <?php
                
                if(isset($id))
                {
                    ?>
                    <?php Pjax::begin(); ?>
               <?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
          'id'=>'tblx',
          'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
           ['label'=>'Registration No.',
       'attribute'=>'stu_regd',
       'value'=>'studentBy.stu_unique_id',
           ],
        ['label'=>'Student Name',
       'attribute'=>'stu_name',
       'value'=>function($model)
       {
           return $model->studentBy->stu_first_name." ".$model->studentBy->stu_middle_name." ".$model->studentBy->stu_last_name;
           },
           ],
        'semester',
       'exam_name',
       'subject_code',
       ['label'=>'Subject Name',
       'attribute'=>'temp_subject_name',
       'value'=>'universitysubjectBy.subject_name',
           ],
           ['label'=>'Is Script Available?',
           'format'=>'raw',
           'value'=>function($model)
           {
               $thepaperuwillreevaluate=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->orderBy(['id'=>SORT_DESC])->one();
	       if(isset($thepaperuwillreevaluate))
	       	       {
           return '<i class="fa fa-check" style="color:green"></i>';
	       	       }  
	       	       else
	       	       {
	       	           return '<i class="fa fa-close" style="color:red"></i>';
	       	       }
           },
               ],
        
       [
		         'label'=>'Assigned for Rechecking to',
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'faculty_assignedto',
    'format' => 'raw',
    'readonly'=>function($model){
            $thepaperuwillreevaluate=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->orderBy(['id'=>SORT_DESC])->one();
            return isset($thepaperuwillreevaluate) ? false:true; },
    'value' => function ($model) {   
        if($model->faculty_assignedto==0)
        {
         return '';   
        }
        else
        return $model->facultyBy ? $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name : '<p><i class="fa fa-question-circle" style="color:#FEC2C0"></i></p>';

        },
        'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
    'editableOptions'=>
    function ($model, $key, $index, $widget) {
       
    return [
        'header'=>'Faculty Name',
        'formOptions' => ['action' => ['updatefacultyind']],
        'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data'=>ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
        'options' => ['class'=>'form-control', 'prompt'=>' -- Select Faculty --'],
    ];
      
      
    },
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
    //'format'=>['decimal', 2],
    //'pageSummary'=>true
], 

 ['label'=>'Original Mark',
           'value'=>function($model)
           {
               $thepaperuwillreevaluate=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->orderBy(['id'=>SORT_DESC])->one();
               if(isset($thepaperuwillreevaluate))
               {
               
               if(isset(\app\modules\academics\models\EvaluatorMasterRecheckBackup::findOne($thepaperuwillreevaluate->id)->mark_secured))
               {
                   return \app\modules\academics\models\EvaluatorMasterRecheckBackup::findOne($thepaperuwillreevaluate->id)->mark_secured;
               } 
               else
               return \app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->max('mark_secured');
               }
               else
               {
               return \app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->max('mark_secured');
               }
               
               
	      
           },
               ],
['label'=>'Rechecking Mark',
  'attribute'=>'rechecked_mark',
  'value'=>function($model)
  {
      if($model->rechecked_entryby!='')
      {
          return $model->rechecked_mark;
      }
      else
      {
          return '-';
      }
  }
               ],               

       [
         'class' => 'app\components\CustomActionColumn', 'template'=>''
        ],
          ],
      ]); ?>
      <?php Pjax::end(); ?>
      <?php
                }
                else
                {
                echo "No Applicants Found!";    
                }
                
                ?>
                
                
                
               
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
