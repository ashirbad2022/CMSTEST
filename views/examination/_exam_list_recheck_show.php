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
$this->title = Yii::t('report', 'Display Script to Student');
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

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ."&nbsp;<b>(".$content.")</b>" ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['recheckedpapershow'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
      	         
      	         <?php
echo ExportButton::widget([
  'tableid'=>'tblx',
  'filename'=>'List of Scripts for Rechecking',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
	              
                </div>
            </div><!-- /.box-header -->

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
               $thepaperuwillreevaluate=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->one();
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
		         'label'=>'Status',
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'display_to_student',
    'format' => 'raw',
    'readonly'=>function($model){
            $thepaperuwillreevaluate=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->andWhere(['locunlock'=>0,'is_file_available'=>'Y'])->one();
            return isset($thepaperuwillreevaluate) ? false:true; },
   'value'=>function($model)
    {
    if($model->display_to_student=='Y')
         {
          return '<span class="label label-success">Display</span>';
        }
        if($model->display_to_student=='N')
         {
          return '<span class="label label-warning">Hidden</span>';
        } 
    },
    'filter'=>['Y'=>'Display','N'=>'Hidden' ],
   'editableOptions'=>[
        'header'=>'Status',
        'formOptions' => ['action' => ['change-script-visibility']],
        'asPopover' => false,
        'inputType' => Editable::INPUT_DROPDOWN_LIST,
        'data' => ['Y' => 'Display', 'N' => 'Hidden'],
        'options' => ['class'=>'form-control', 'placeholder'=>'...'],
       'displayValueConfig'=> [
        'Y' => '<span class="label label-success">Display</span>',
        'N' => '<span class="label label-warning">Hidden</span>',
    ],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'20%',
], 

 ['label'=>'Original Mark',
           'value'=>function($model)
           {
               if(\app\modules\academics\models\EvaluatorMaster::findOne(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->copied_for_recheck=='Y')
               {
                return \app\modules\academics\models\EvaluatorMasterRecheckBackup::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->max('mark_secured');   
               }
               else
               return \app\modules\academics\models\EvaluatorMaster::find()->andWhere(['subject_code'=>$model->subject_code,'semester'=>$model->semester,'stu_regd'=>\app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id'=>$model->stu_id])->stu_unique_id])->max('mark_secured'); 
	      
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
