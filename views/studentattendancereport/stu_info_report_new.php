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
use app\modules\student\models\StuInfo;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuGuardians;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;
use app\modules\academics\models\HouseDefined;
use \aayushmhu\htmltocsv\ExportButton;
$this->title = Yii::t('report', 'Student Attendance Report');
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
$this->params['breadcrumbs'][] = $semester."TH";    
}

if ($sectionorhouse=='S'){$this->params['breadcrumbs'][] = SectionDefined::findOne($sectionorhouseid)->section_name;
    
    $xyz_n=SectionDefined::findOne($sectionorhouseid)->section_name;
}
else if ($sectionorhouse=='H'){$this->params['breadcrumbs'][] = HouseDefined::findOne($sectionorhouseid)->section_name;
   
   $xyz_n=HouseDefined::findOne($sectionorhouseid)->section_name; 
    
}


if ($todate!='' AND $fromdate!=''){$this->params['breadcrumbs'][] = $fromdate." - ".$todate;}
else if ($todate!='' AND $fromdate==''){
    $fromdate=$todate;
    $this->params['breadcrumbs'][] = $todate;}
else if ($todate=='' AND $fromdate!=''){
    $todate=$fromdate;
    $this->params['breadcrumbs'][] = $fromdate;}

$this->params['breadcrumbs'][] = "ALL SUBJECTS ATTENDANCE SUMMARY";  
?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> ALL SUBJECTS ATTENDANCE SUMMARY</h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['studentattendancereport/stuinforeportnew'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	              <?php
echo ExportButton::widget([
  'tableid'=>'tbl',
  'filename'=>'Student Attendance Report',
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
               echo "<table class ='table-bordered table table-striped' id='tbl'>";
                if(!empty($student_data))
                {
                    echo "<tr><th class='text-left'>Sl</th><th class='text-left'>Branch</th><th class='text-left'>Registration No.</th><th class='text-left'>Student Name</th><th class='text-left'>Group</th><th class='text-left'>Student Contact</th><th class='text-left'>e-Mail ID</th><th class='text-left'>Father's No.</th><th class='text-left'>Mentor</th><th class='text-left'>Total Classes Held</th><th class='text-left'>Attended</th><th class='text-left'>%ge</th></tr>";
                    
                    $sl=0;
                    foreach($student_data as $t=>$sd)
                    {
                        $guard=StuGuardians::find()->andWhere(['guardia_stu_master_id'=>$sd['stu_master_id'],'guardian_relation'=>'Father'])->One();
                        
                        $empname='-';
                        $emp=EmpMaster::find()->andWhere(['emp_master_user_id'=>$sd['mentor_id']])->One();
                        if(isset($emp))
                        {
                         $einfo=EmpInfo::find()->andWhere(['emp_info_emp_master_id'=>$emp->emp_master_id])->One(); 
                         if(isset($einfo)){$empname=$einfo->emp_first_name." ".$einfo->emp_middle_name." ".$einfo->emp_last_name;}
                        }
                        
                        $sl++;
                        echo "<tr>";
                        if(isset($guard->guardian_mobile_no))
                        echo "<td class='text-left'>".$sl."</td><td class='text-left'>".$xyz_n."</td><td class='text-left'>".$sd['stu_unique_id']."</td><td class='text-left'>".$sd['stu_first_name']." ".$sd['stu_middle_name']." ".$sd['stu_last_name']."</td><td class='text-left'>GR-".$sd['grop']."</td><td class='text-left'>".$sd['stu_mobile_no']."</td><td class='text-left'>".$sd['stu_domain_email_id']."</td><td class='text-left'>".$guard->guardian_mobile_no."</td><td class='text-left'>".$empname."</td>";
                        else
                        echo "<td class='text-left'>".$sl."</td><td class='text-left'>".$xyz_n."</td><td class='text-left'>".$sd['stu_unique_id']."</td><td class='text-left'>".$sd['stu_first_name']." ".$sd['stu_middle_name']." ".$sd['stu_last_name']."</td><td class='text-left'>GR-".$sd['grop']."</td><td class='text-left'>".$sd['stu_mobile_no']."</td><td class='text-left'>".$sd['stu_domain_email_id']."</td><td class='text-left'>-</td><td class='text-left'>".$empname."</td>";
                        
                        $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->andWhere(['student_attendance_user_id'=>$sd['stu_master_user_id']])->andWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
                        
                        echo "<td class='text-left'>".$totalclassesheld."</td>";
                        
                        $totalclassesheld_attended = app\modules\academics\models\StudentAttendance::find()->andWhere(['student_attendance_user_id'=>$sd['stu_master_user_id']])->andWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->andWhere(['student_attendance_present_absent'=>0])->count();
                        echo "<td class='text-left'>".$totalclassesheld_attended."</td>";
                        if($totalclassesheld>0)
                        {
                        echo "<td class='text-left'>".round(($totalclassesheld_attended/$totalclassesheld)*100)."%</td>";
                        }
                        else
                        {
                        echo "<td class='text-left'>-</td>";    
                        }
                        echo "</tr>";
                    }

                }
                echo "</table>";
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
