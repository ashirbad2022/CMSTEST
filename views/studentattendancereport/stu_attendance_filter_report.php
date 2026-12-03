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
if($filterchoice=='Equal')
{
    $disp='<font color="red">(Attendance '.$value1.'%)</font>';
}
if($filterchoice=='Less')
{
    $disp='<font color="red">(Less than '.$value1.'%)</font>';
}
if($filterchoice=='Greater')
{
    $disp='<font color="red">(Greater than '.$value1.'%)</font>';
}
if($filterchoice=='GreaterLess')
{
    $disp='<font color="red">(Greater than '.$value1.'% and Less than '.$value2.'%)</font>';
}
$this->title = Yii::t('report', 'Student Attendance Report (% Filtering)');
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


if($subjectname!='0'){$this->params['breadcrumbs'][] = Subjects::findOne($subjectname)->subject_name;}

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
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= Yii::t('report', 'Student Attendance Report '.$disp); ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['studentattendancereport/stuinforeport'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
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
$totalclassesheldcommon="0";
$totallabheldgrcombine="0";
$totalclassesheldgr1="0";
$totalclassesheldgr2="0";
$totalclassesheldhon="0";
$totalclassesheldmin="0"; 
foreach($subject_data as $u=>$sub)
                    {

                            if ($sub['student_group'] == 'ALL')
                            {
                              $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['shst_subject_type' => 'T'])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                                $totalclassesheldcommon=$totalclassesheldcommon+$totalclassesheld;
                                
                             
                            
                                 $totalclassesheldspllab = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['shst_subject_type' => 'L'])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();


                             $totallabheldgrcombine=$totallabheldgrcombine+$totalclassesheldspllab;
                            }
                           else if ($sub['student_group'] == 'GR1')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();


                             $totalclassesheldgr1=$totalclassesheldgr1+$totalclassesheld;
                            }
                           else if ($sub['student_group'] == 'GR2')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();


                             $totalclassesheldgr2=$totalclassesheldgr2+$totalclassesheld;
                            }
                            else if ($sub['student_group'] == 'HON')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                            
                             $totalclassesheldhon=$totalclassesheldhon+$totalclassesheld;
                            }
                                else if ($sub['student_group'] == 'MIN')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                            
                             $totalclassesheldmin=$totalclassesheldmin+$totalclassesheld;
                            }
                        }



echo "<tr><th class='text-left' colspan='6'>Summary # Theory Classes: <font color='blue'>".$totalclassesheldcommon."</font>, Lab(Common): <font color='blue'>".$totallabheldgrcombine."</font>, Lab(Gr1): <font color='blue'>".$totalclassesheldgr1."</font>, Lab(Gr2): <font color='blue'>".$totalclassesheldgr2."</font>, Honors Class: <font color='blue'>".$totalclassesheldhon."</font>, Minor Class: <font color='blue'>".$totalclassesheldmin."</font></th></tr>";

echo "<tr><th class='text-center'>Sl.No</th><th class='text-center'>Registration No.</th><th class='text-center'>Student Name</th><th class='text-center'>Domain email ID</th><th class='text-center'>Total Classes Held</th><th class='text-center'>Total Attended</th><th class='text-center'>% Attendance</th><th class='text-center'>Mentor Name</th><th class='text-center'>Father's Name</th><th class='text-center'>Contact No.</th></tr>";

$i="0";
if(isset($subjectname))
  {
    if($subjectname=='0'){$subjectname='';}
  }

foreach($student_data as $t=>$sd)
                    {
$classbyme="0";
$formetotal="0";

if ($totalclassesheldcommon>0 AND ($subjecttype=='A' OR $subjecttype=='T'))
{
$totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['shst_subject_type' => 'T'])->andFilterWhere(['student_group' => 'ALL'])->andFilterWhere(['shst_subject_id' => $subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
$classbyme=$classbyme+$totalclassesattendedbystudentx;
$formetotal=$formetotal+$totalclassesheldcommon;
}

if ($totallabheldgrcombine>0 AND ($subjecttype=='A' OR $subjecttype=='L'))
{
$totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['shst_subject_type' => 'L'])->andFilterWhere(['student_group' => 'ALL'])->andFilterWhere(['shst_subject_id' => $subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
$classbyme=$classbyme+$totalclassesattendedbystudentx;
$formetotal=$formetotal+$totallabheldgrcombine;
}

if ($totalclassesheldgr1>0 AND ($subjecttype=='A' OR $subjecttype=='L'))
{
   if($sd['grop']=='1')
   {
    $totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['shst_subject_type' => 'L'])->andFilterWhere(['student_group' => 'GR1'])->andFilterWhere(['shst_subject_id' => $subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
   $classbyme=$classbyme+$totalclassesattendedbystudentx;
   $formetotal=$formetotal+$totalclassesheldgr1;
   }

}
if ($totalclassesheldgr2>0 AND ($subjecttype=='A' OR $subjecttype=='L'))
{
    if($sd['grop']=='2')
   {
    $totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['shst_subject_type' => 'L'])->andFilterWhere(['student_group' => 'GR2'])->andFilterWhere(['shst_subject_id' => $subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
    $classbyme=$classbyme+$totalclassesattendedbystudentx;
    $formetotal=$formetotal+$totalclassesheldgr2;
   } 
}
if ($totalclassesheldhon>0 AND ($subjecttype=='A' OR $subjecttype=='H'))
{
    if($sd['honors']=='Y')
   {
    $totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['shst_subject_type' => 'H'])->andFilterWhere(['student_group' => 'HON'])->andFilterWhere(['shst_subject_id' => $subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
    $classbyme=$classbyme+$totalclassesattendedbystudentx;
    $formetotal=$formetotal+$totalclassesheldhon;
   } 
}
if ($totalclassesheldmin>0 AND ($subjecttype=='A' OR $subjecttype=='M'))
{
  if($sd['minor']=='Y')
   {
    $totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['shst_subject_type' => 'M'])->andFilterWhere(['student_group' => 'MIN'])->andFilterWhere(['shst_subject_id' => $subjectname])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
    $classbyme=$classbyme+$totalclassesattendedbystudentx;
    $formetotal=$formetotal+$totalclassesheldmin;
   }   
}

if ($formetotal!='0')
{

if($filterchoice=='Equal')
{
   if(round(($classbyme/$formetotal)*100)==$value1)
   {
    $i++;
    
    $guard=StuGuardians::find()->andWhere(['guardia_stu_master_id'=>$sd['stu_master_id']])->andWhere(['guardian_relation'=>'Father'])->one();
    if(isset($guard->guardian_name))
    {
        $father=$guard->guardian_name;
    }
    else
    {
        $father="";
    }
    if(isset($guard->guardian_mobile_no))
    {
        $father_m=$guard->guardian_mobile_no;
    }
    else
    {
        $father_m="";
    }
    
echo "<tr><td class='text-center'>".$i."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_first_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_middle_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_last_name."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_domain_email_id."</td><td>".$formetotal."</td><td>".$classbyme."</td><td>".round((($classbyme/$formetotal)*100),2)."</td><td>".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_first_name." ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_middle_name." ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_last_name."</td><td>".$father."</td><td>".$father_m."</td></tr>";

   }
}
if($filterchoice=='Less')
{
    if(round((($classbyme/$formetotal)*100),2)<$value1)
   {
    $i++;
    $guard=StuGuardians::find()->andWhere(['guardia_stu_master_id'=>$sd['stu_master_id']])->andWhere(['guardian_relation'=>'Father'])->one();
    if(isset($guard->guardian_name))
    {
        $father=$guard->guardian_name;
    }
    else
    {
        $father="";
    }
    if(isset($guard->guardian_mobile_no))
    {
        $father_m=$guard->guardian_mobile_no;
    }
    else
    {
        $father_m="";
    }
echo "<tr><td class='text-center'>".$i."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_first_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_middle_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_last_name."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_domain_email_id."</td><td>".$formetotal."</td><td>".$classbyme."</td><td>".round((($classbyme/$formetotal)*100),2)."</td><td>".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_first_name." ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_middle_name." ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_last_name."</td><td>".$father."</td><td>".$father_m."</td></tr>";
   }
}
if($filterchoice=='Greater')
{
    if(round((($classbyme/$formetotal)*100),2)>$value1)
   {
    $i++;
    $guard=StuGuardians::find()->andWhere(['guardia_stu_master_id'=>$sd['stu_master_id']])->andWhere(['guardian_relation'=>'Father'])->one();
    if(isset($guard->guardian_name))
    {
        $father=$guard->guardian_name;
    }
    else
    {
        $father="";
    }
    if(isset($guard->guardian_mobile_no))
    {
        $father_m=$guard->guardian_mobile_no;
    }
    else
    {
        $father_m="";
    }
echo "<tr><td class='text-center'>".$i."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_first_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_middle_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_last_name."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_domain_email_id."</td><td>".$formetotal."</td><td>".$classbyme."</td><td>".round((($classbyme/$formetotal)*100),2)."</td><td>".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_first_name." ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_middle_name." ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_last_name."</td><td>".$father."</td><td>".$father_m."</td></tr>";
   }
}
if($filterchoice=='GreaterLess')
{
    if((round((($classbyme/$formetotal)*100),2)>$value1) AND (round((($classbyme/$formetotal)*100),2)<$value2))
   {
    $i++;
    $guard=StuGuardians::find()->andWhere(['guardia_stu_master_id'=>$sd['stu_master_id']])->andWhere(['guardian_relation'=>'Father'])->one();
    if(isset($guard->guardian_name))
    {
        $father=$guard->guardian_name;
    }
    else
    {
        $father="";
    }
    if(isset($guard->guardian_mobile_no))
    {
        $father_m=$guard->guardian_mobile_no;
    }
    else
    {
        $father_m="";
    }
echo "<tr><td class='text-center'>".$i."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_first_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_middle_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_last_name."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_domain_email_id."</td><td>".$formetotal."</td><td>".$classbyme."</td><td>".round((($classbyme/$formetotal)*100),2)."</td><td>".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_first_name." ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_middle_name." ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$sd['mentor_id']])->emp_master_id])->emp_last_name."</td><td>".$father."</td><td>".$father_m."</td></tr>";
   }
}

    
}

                    }




 echo "</table>";
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
