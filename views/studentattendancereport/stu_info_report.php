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
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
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


if($subjectname!='0'){$this->params['breadcrumbs'][] = $subjectname;}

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
               
                if(!empty($student_data) && !empty($selected_list))
                {

                	$s_info = new StuInfo();
                	echo "<table class ='table-bordered table table-striped' id='tbl'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                	foreach($selected_list as $s)
                	{
                		
                			echo "<th class='text-center'>".Html::activeLabel($s_info,$s)."</th>";

                	}
                    foreach($subject_data as $u=>$sub)
                    {

                            if ($sub['student_group'] <> 'ALL')
                            {
                               echo "<th class='text-center'>".Subjects::findOne($sub['shst_subject_id'])->subject_name.'-'.$sub['student_group']; 
                            }
                            else
                            {
                                echo "<th class='text-center'>".Subjects::findOne($sub['shst_subject_id'])->subject_name;
                            }
                            
                            if ($sub['student_group'] == 'ALL')
                            {
                              $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                             
                                echo '<br><font color="blue">('.$totalclassesheld.")</font></th>";
                             
                            }
                           else if ($sub['student_group'] == 'GR1')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                             
                             echo '<br><font color="blue">('.$totalclassesheld.")</font></th>";
                            }
                           else if ($sub['student_group'] == 'GR2')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                           
                             echo '<br><font color="blue">('.$totalclassesheld.")</font></th>";
                            }
                            else if ($sub['student_group'] == 'HON')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                            
                             echo '<br><font color="blue">('.$totalclassesheld.")</font></th>";
                            }
                                else if ($sub['student_group'] == 'MIN')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $course])->andFilterWhere(['shst_batch_id' => $batch])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                            
                             echo '<br><font color="blue">('.$totalclassesheld.")</font></th>";
                            }
                             else
                             {
                             echo '<br><font color="red">(No Class)</font></th>';
                             }
                        
                             
                            

                    }

echo "<th class='text-center'>".Yii::t('report', '%ge Cummulative Attendance')."</th>";



                	echo "</tr>";
                	$i = 1;
                	foreach($student_data as $t=>$sd)
                	{
                       // ob_start();

                		$totalcummulativeclassesheld="0";
                        $totalcummulativeclassesattended="0";
                        echo "<tr>";
                		echo "<td class='text-center'>".$i."</td>";
                    

                		foreach($selected_list as $s)
                		{
                			
                			   echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->$s." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_middle_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_last_name."</td>";
                			
                		}
                            foreach($subject_data as $u=>$sub)
                    {
                        
                           // echo "<td class='text-center'>".StuMaster::findOne($sd['stu_master_stu_info_id'])->stu_master_user_id.'-'.StuMaster::findOne($sd['stu_master_stu_info_id'])->grop.'-'.StuMaster::findOne($sd['stu_master_stu_info_id'])->honors.'-'.Courses::findOne($sd['stu_master_course_id'])->course_name.'-'.Batches::findOne($sd['stu_master_batch_id'])->batch_name.'-'.Section::findOne($sd['stu_master_section_id'])->section_name.'-'.Subjects::findOne($sub['shst_subject_id'])->subject_name."</td>";
                            
                            if ($sub['student_group'] == 'ALL')
                            {
                              $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                             $totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
                             if ($totalclassesheld > 0){
                                 //echo "<td class='text-center'>".round(($totalclassesattendedbystudentx/$totalclassesheld*100),2)."%</td>";
                                echo "<td class='text-center'>".$totalclassesattendedbystudentx."</td>";
                                $totalcummulativeclassesheld=$totalcummulativeclassesheld+$totalclassesheld;
                                $totalcummulativeclassesattended=$totalcummulativeclassesattended+$totalclassesattendedbystudentx;
                             }
                             else

                                 echo "<td class='text-center'>No Class Held</td>";
                            }
                           else if ($sub['student_group'] == 'GR1' AND $sd['grop']=='1')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                             $totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
                             if ($totalclassesheld > 0){
                                 echo "<td class='text-center'>".$totalclassesattendedbystudentx."</td>";
                                 $totalcummulativeclassesheld=$totalcummulativeclassesheld+$totalclassesheld;
                                $totalcummulativeclassesattended=$totalcummulativeclassesattended+$totalclassesattendedbystudentx;
                             }
                             else

                                 echo "<td class='text-center'>No Class Held</td>";
                            }
                           else if ($sub['student_group'] == 'GR2' AND $sd['grop']=='2')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                             $totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
                             if ($totalclassesheld > 0){
                                echo "<td class='text-center'>".$totalclassesattendedbystudentx."</td>";
                                $totalcummulativeclassesheld=$totalcummulativeclassesheld+$totalclassesheld;
                                $totalcummulativeclassesattended=$totalcummulativeclassesattended+$totalclassesattendedbystudentx;
                             }
                             else

                                 echo "<td class='text-center'>No Class Held</td>";
                            }
                            else if ($sub['student_group'] == 'HON' AND $sd['honors']=='Y')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                             $totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
                             if ($totalclassesheld > 0){
                                 echo "<td class='text-center'>".$totalclassesattendedbystudentx."</td>";
                                 $totalcummulativeclassesheld=$totalcummulativeclassesheld+$totalclassesheld;
                                $totalcummulativeclassesattended=$totalcummulativeclassesattended+$totalclassesattendedbystudentx;
                             }
                             else

                                 echo "<td class='text-center'>No Class Held</td>";
                            }
                             else if ($sub['student_group'] == 'MIN' AND $sd['minor']=='Y')
                            {
                                 $totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();

                             $totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['student_attendance_user_id' => $sd['stu_master_user_id']])->andFilterWhere(['student_attendance_present_absent' => 0])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->andFilterWhere(['>=','student_attendance_date', Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->andFilterWhere(['<=','student_attendance_date', Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')])->count();
                             if ($totalclassesheld > 0){
                                 echo "<td class='text-center'>".$totalclassesattendedbystudentx."</td>";
                                 $totalcummulativeclassesheld=$totalcummulativeclassesheld+$totalclassesheld;
                                $totalcummulativeclassesattended=$totalcummulativeclassesattended+$totalclassesattendedbystudentx;
                             }
                             else

                                 echo "<td class='text-center'>No Class Held</td>";
                            }
                             else
                             {
                              echo "<td class='text-center'>-</td>";  
                             }
                               
                             //andWhere(['shst_semester' => $_GET['sm']])->andWhere(['shst_section_house_type' => $_GET['sh']])->andWhere(['shst_section_house_id' => $_GET['s']])->andWhere(['' => $_GET['su']])->andWhere(['student_group' => $_GET['sg']])->andWhere(['student_attendance_student_id' => $model->student_attendance_student_id])->andWhere(['student_attendance_present_absent' => 0])->all()

                    }
                		$i++;
                        if ($totalcummulativeclassesheld =='0')
                        {
                        echo "<td class='text-center'>-</td>";
                        }
                        else
                        {
                        echo "<td class='text-center'>".round((($totalcummulativeclassesattended/$totalcummulativeclassesheld)*100),2)."%</td>";
                        }
                        
                		echo "</tr>";
                      //  ob_end_clean();

                	}
                    echo "</table>";
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
