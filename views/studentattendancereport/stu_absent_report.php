<?php
ini_set('max_execution_time', 0);

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\models\City;
use app\models\State;
use app\models\Country;
use yii\web\Controller;
use app\modules\academics\models\SemesterDefined;
use app\modules\student\models\StuInfo;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuGuardians;
use app\modules\student\models\StuMaster;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;

use app\modules\academics\models\HouseDefined;
use \aayushmhu\htmltocsv\ExportButton;
$this->title = Yii::t('report', 'Student Absent Report');
$this->params['breadcrumbs'][] = $this->title;
if ($semester=='1'){
$this->params['breadcrumbs'][] = "1ST";    
}
else if ($semester=='2'){
$this->params['breadcrumbs'][] = "2ND";    
}
else if ($semester=='3'){
$this->params['breadcrumbs'][] = "3RD";    
}
else
{
    if ($semester<>'')
   $this->params['breadcrumbs'][] = $semester."TH";    
}

if ($sectionorhouse=='S'){$this->params['breadcrumbs'][] = SectionDefined::findOne($sectionorhouseid)->section_name;}
else if ($sectionorhouse=='H'){$this->params['breadcrumbs'][] = HouseDefined::findOne($sectionorhouseid)->section_name;}


if ($subjecttype=='A'){
$this->params['breadcrumbs'][] = "All Subjects";    
}
else if ($subjecttype=='T'){
$this->params['breadcrumbs'][] = "Theory Subjects";    
}
else if ($subjecttype=='L'){
$this->params['breadcrumbs'][] = "Practical Subjects";    
}

else if ($subjecttype=='H'){
$this->params['breadcrumbs'][] = "Honors Subject";    
}
else if ($subjecttype=='M'){
$this->params['breadcrumbs'][] = "Minor Subject";    
}
else if ($subjecttype=='V'){
$this->params['breadcrumbs'][] = "Value Added Subjects";    
}


if($subjectname<>''){$this->params['breadcrumbs'][] = Subjects::findOne($subjectname)->subject_name;}

if ($todate!='' AND $fromdate!=''){$this->params['breadcrumbs'][] = $fromdate." - ".$todate;}
else if ($todate!='' AND $fromdate==''){
    $fromdate=$todate;
    $this->params['breadcrumbs'][] = $todate;}
else if ($todate=='' AND $fromdate!=''){
    $todate=$fromdate;
    $this->params['breadcrumbs'][] = $fromdate;}


?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['studentattendancereport/stuabsentreport'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	               <?php
echo ExportButton::widget([
  'tableid'=>'tbl',
  'filename'=>'Continuously Absent Student Report',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
                </div>
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
                <table class ='table-bordered table table-striped' id='tbl'><tr><th class='text-center'>Sl No.</th><th class='text-center'>Registration No</th><th class='text-center'>Student Name</th><th class='text-center'>Course</th><th class='text-center'>Batch</th><th class='text-center'>Section/House</th><th class='text-center'>Semester</th><th class='text-center'>Contact No</th><th class='text-center'>Father's Contact No</th><th class='text-center'>Mentor Name</th></tr>
                	
                <?php
                $c="1";
               foreach($student_data as $sd)
               {
                  echo "<tr><th class='text-center'>".$c++."</th>";
                	echo "<th class='text-center'>".StuInfo::findOne(['stu_info_stu_master_id'=>$sd])->stu_unique_id."</th>";
                	echo "<th class='text-center'>".StuInfo::findOne(['stu_info_stu_master_id'=>$sd])->stu_first_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>$sd])->stu_middle_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>$sd])->stu_last_name."</th>";
                	echo "<th class='text-center'>".Courses::findOne(StuMaster::findOne($sd)->stu_master_course_id)->course_name."</th>";
                	echo "<th class='text-center'>".Batches::findOne(StuMaster::findOne($sd)->stu_master_batch_id)->batch_name."</th>";
                	
                	$semhousedata=SemesterDefined::find()->andWhere(['sem_batch_master_id'=>StuMaster::findOne($sd)->stu_master_batch_id])->andWhere(['is_active'=>'0'])->one();
                	if($semhousedata->sem_section_house_type=='S')
                	{
                	  echo "<th class='text-center'>".SectionDefined::findOne(StuMaster::findOne($sd)->stu_master_section_id)->section_name."</th>";  
                	}
                	else
                	{
                	   echo "<th class='text-center'>".HouseDefined::findOne(StuMaster::findOne($sd)->student_master_house_id)->section_name."</th>"; 
                	}
                	
                	echo "<th class='text-center'>".$semhousedata->semester."</th>";
                	echo "<th class='text-center'>".StuInfo::findOne(['stu_info_stu_master_id'=>$sd])->stu_mobile_no."</th>";
                	$stux=StuMaster::findOne($sd);
                
                	echo "<th class='text-center'>".StuGuardians::findOne(['guardia_stu_master_id'=>$sd])->guardian_mobile_no."</th>"; 
                	$techname="";
                	
                	if(isset($stux))
                	{
                	$ment=$stux->mentor_id;  
                	if(isset($ment))
                	{
                	$amp=EmpMaster::findOne(['emp_master_user_id'=>$ment]);
                	if(isset($amp))
                	{
                	$ampn=EmpInfo::findOne($amp->emp_master_emp_info_id); 
                	if(isset($ampn))
                	{
                	    $techname=$ampn->emp_title." ".$ampn->emp_first_name." ".$ampn->emp_middle_name." ".$ampn->emp_last_name;
                	}
                	}
                	}
                	}
                	
                	
                	echo "<th class='text-center'>".$techname."</th></tr>"; 
               }
                
                ?>
                </table>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
