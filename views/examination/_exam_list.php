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
use app\modules\student\models\ImprovementtestCart;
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
$this->title = Yii::t('report', 'Internal Improvement Examination List');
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
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['examsetting'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
      	         
      	         <?php
echo ExportButton::widget([
  'tableid'=>'tblx',
  'filename'=>'List of Internal Improvement Examinations',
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
        'semester',
       'exam_name',
       'subject_code',
       ['label'=>'Subject Name',
       'attribute'=>'temp_subject_name',
       'value'=>'universitysubjectBy.subject_name',
           ],
        
       [
		         'label'=>'Assigned for Mark Entry to',
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'faculty_assignedto',
    'format' => 'raw',
    'value' => function ($model) {
        $forfac=ImprovementtestCart::find()->andWhere(['id'=>$model->id])->One();
        if(isset($forfac))
        {
        if(isset($forfac->faculty_assignedto) AND $forfac->faculty_assignedto<>0)
        {
        return $forfac->facultyBy ? $forfac->facultyBy->emp_first_name.' '.$forfac->facultyBy->emp_middle_name.' '.$forfac->facultyBy->emp_last_name : '<p><i class="fa fa-question-circle" style="color:#FEC2C0"></i></p>';    
        }
        else
        return '-';
        }
        else
        {
        return '-';
        }
       
        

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
        'formOptions' => ['action' => ['updatefaculty']],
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
