<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\export\ExportMenu;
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

$this->title = Yii::t('report', 'Applicant List');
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
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['applicant'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
      	         
      	        
	              
                </div>
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
                <?php
                
                if(isset($id))
                {
    $gridColumns = [
    ['class' => 'kartik\grid\SerialColumn'],
  'semester',
       'exam_name',
       'subject_code',
       ['label'=>'Subject Name',
       'attribute'=>'temp_subject_name',
       'value'=>'universitysubjectBy.subject_name',
           ],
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
           ['label'=>'e-mail',
       'value'=>function($model)
       {
           return $model->studentBy->stu_email_id;
           },
           ],
           
            ['label'=>'Branch',
       'value'=>function($model)
       {
           return app\modules\course\models\SectionMaster::findOne(app\modules\student\models\StuMaster::findOne($model->studentBy->stu_info_stu_master_id)->stu_master_branch_id)->section_master_name;
           },
           ],
       
       'amount',
    ['class' => 'kartik\grid\ActionColumn', 'template'=>'']
];                
             echo ExportMenu::widget([
    'dataProvider' => $dataProvider,
    'columns' => $gridColumns,
    'dropdownOptions' => [
        'label' => 'Export All',
        'class' => 'btn btn-outline-secondary btn-default'
    ]
]) . "<hr>\n";
?>

<?=GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => $gridColumns,
]);?>

            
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
