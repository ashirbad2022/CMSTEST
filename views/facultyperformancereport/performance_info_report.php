<?php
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
use app\modules\employee\models\EmpInfo;
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\Floormanager;
use app\modules\academics\models\StudentAttendance;
use app\modules\academics\models\StudentMarks;
use app\modules\academics\models\Setmarkentrydeadline;
use app\modules\academics\models\SectionHouseSubjectTeacher;

if($criteria=='MS'){$this->title = Yii::t('report', 'Faculty Performance Report in Student Mentoring');}
    if($criteria=='MP'){$this->title = Yii::t('report', 'Faculty Performance Report in Parent Communication');}
        if($criteria=='MB'){$this->title = Yii::t('report', 'Faculty Performance Report in both Student Mentoring and Parent Communication');}
            if($criteria=='AE'){$this->title = Yii::t('report', 'Faculty Performance Report in Attendance Entry');}
if($criteria=='ME'){$this->title = Yii::t('report', 'Faculty Performance Report in Marks Entry');}
if($criteria=='AL'){$this->title = Yii::t('report', 'Faculty Performance Report in Academics and Mentoring');}

$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['facultyperformancereport/performanceinforeport'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	              <?php echo Html::a('<i class="fa fa-file-excel-o"></i> '.Yii::t('report', "Excel"),['stuinforeport','exportExcel'=>'excel'],array('title'=>'Export to Excel','target'=>'_blank','class'=>'btn btn-info', 'style'=>'color:#fff'));?>
	              <?php echo Html::a('<i class="fa fa-file-pdf-o"></i> ' .Yii::t('report', "PDF"),array('stuinforeport','exportPDF'=>'PDF'),array('title'=>'Export to PDF','target'=>'_blank','class'=>'btn btn-warning', 'style'=>'color:#fff')); ?>
                </div>
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
                <?php
               
                if(!empty($emp_data) && !empty($from_date) && !empty($to_date))
                {

                	$e_info = new EmpInfo();
                	echo "<table class ='table-bordered table table-striped'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Faculty Name.')."</th>";
                    $period = new DatePeriod(
     new DateTime($from_date),
     new DateInterval('P1D'),
     new DateTime($to_date)
);
                	foreach($period as $key => $value)
                	{
                		
                			echo "<th class='text-center'>".$value->format('d-m-Y')."</th>";

                	}
                    ####


#####               
                    echo "<th class='text-center'>".Yii::t('report', 'Average')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Rank')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Percentile')."</th>";
                   	echo "</tr>";
                	##
$i = 1;
$rank=array();                    

#####################################################
foreach($emp_data as $t=>$sd)
                    {
                       $eachday="0";
                       $noofdays="0";
                       
                                          

                        
                            foreach($period as $u=>$sub)
                    {
                        
                           
                            
                           
                             
if($criteria=='MS'){
            //$currentdate=;
            $currentdate = new DateTime($sub->format('Y-m-d 00:00:01'));
            $currentdate->modify('-15 days');
            $minus15day=$currentdate->format('Y-m-d H:i:s');
            
            $stuCount = (new \yii\db\Query())
            ->select(["CONCAT('Students Counselled (', COUNT(distinct(sc.sc_student_master_id)), ')') AS '0'", 'COUNT(distinct(sc.sc_student_master_id)) AS "1"']) 
            ->from('studentcounselling sc')
            ->join('JOIN','stu_master sm', 'sm.stu_master_id = sc.sc_student_master_id')
            ->join('JOIN', 'stu_info si', 'si.stu_info_stu_master_id = sm.stu_master_id')
            ->join('JOIN', 'courses cs', 'cs.course_id = sm.stu_master_course_id')
            ->join('JOIN', 'batches b', 'b.batch_id = sm.stu_master_batch_id')
            ->join('JOIN', 'stu_guardians sg', 'sg.guardia_stu_master_id = sm.stu_master_id')
            ->where(['sc.discussed_with'=>'ST','sm.is_status' => '0','sm.mentor_id' => $sd['emp_master_user_id'],'sg.guardian_relation' => 'Father'])
            ->andWhere(['>=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($minus15day)))])
            ->andWhere(['<=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($sub->format('Y-m-d 23:59:59'))))])
            ->groupBy('sc.discussed_with')
           // ->limit(10)
            ->all();



            $stuundermentorCount = (new \yii\db\Query())
            ->select(['COUNT(stu_master_id) AS "0"']) 
            ->from('stu_master')
            ->where(['is_status'=>'0','mentor_id' => $sd['emp_master_user_id']])
            ->all();
            
            
if($stuCount) {

        if (($stuundermentorCount[0][0]-$stuCount[0][1])>0)
{
    
    $stu_per= number_format(((100/$stuundermentorCount[0][0])*$stuCount[0][1]),2);
    if ($stu_per<50){
        $stu_per=round($stu_per);
        $eachday=$eachday+$stu_per;
        }
    else {
        $stu_per=round($stu_per);
        $eachday=$eachday+$stu_per;
        }


}
}

    
    $noofdays++;
}


if($criteria=='MP'){
           $currentdate = new DateTime($sub->format('Y-m-d 00:00:01'));
            $currentdate->modify('-30 days');
            $minus15day=$currentdate->format('Y-m-d H:i:s');
            
            $stuCount = (new \yii\db\Query())
            ->select(["CONCAT('Students Counselled (', COUNT(distinct(sc.sc_student_master_id)), ')') AS '0'", 'COUNT(distinct(sc.sc_student_master_id)) AS "1"']) 
            ->from('studentcounselling sc')
            ->join('JOIN','stu_master sm', 'sm.stu_master_id = sc.sc_student_master_id')
            ->join('JOIN', 'stu_info si', 'si.stu_info_stu_master_id = sm.stu_master_id')
            ->join('JOIN', 'courses cs', 'cs.course_id = sm.stu_master_course_id')
            ->join('JOIN', 'batches b', 'b.batch_id = sm.stu_master_batch_id')
            ->join('JOIN', 'stu_guardians sg', 'sg.guardia_stu_master_id = sm.stu_master_id')
            ->where(['sc.discussed_with'=>'PA','sm.is_status' => '0','sm.mentor_id' => $sd['emp_master_user_id'],'sg.guardian_relation' => 'Father'])
            ->andWhere(['>=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($minus15day)))])
            ->andWhere(['<=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($sub->format('Y-m-d 23:59:59'))))])
            ->groupBy('sc.discussed_with')
           // ->limit(10)
            ->all();



            $stuundermentorCount = (new \yii\db\Query())
            ->select(['COUNT(stu_master_id) AS "0"']) 
            ->from('stu_master')
            ->where(['is_status'=>'0','mentor_id' => $sd['emp_master_user_id']])
            ->all();
            
            
if($stuCount) {

        if (($stuundermentorCount[0][0]-$stuCount[0][1])>0)
{
    
    $stu_per= number_format(((100/$stuundermentorCount[0][0])*$stuCount[0][1]),2);
    if ($stu_per<50){
        $stu_per=round($stu_per);
        $eachday=$eachday+$stu_per;
        }
    else {
        $stu_per=round($stu_per);
        $eachday=$eachday+$stu_per;
        }


}
}

    
    $noofdays++;
}
############### CRITERIA MENTOR BOTH ###########


if($criteria=='MB'){
            $currentdate = new DateTime($sub->format('Y-m-d 00:00:01'));
            $currentdate->modify('-15 days');
            $minus15day=$currentdate->format('Y-m-d H:i:s');
            
            $stuCount = (new \yii\db\Query())
            ->select(["CONCAT('Students Counselled (', COUNT(distinct(sc.sc_student_master_id)), ')') AS '0'", 'COUNT(distinct(sc.sc_student_master_id)) AS "1"']) 
            ->from('studentcounselling sc')
            ->join('JOIN','stu_master sm', 'sm.stu_master_id = sc.sc_student_master_id')
            ->join('JOIN', 'stu_info si', 'si.stu_info_stu_master_id = sm.stu_master_id')
            ->join('JOIN', 'courses cs', 'cs.course_id = sm.stu_master_course_id')
            ->join('JOIN', 'batches b', 'b.batch_id = sm.stu_master_batch_id')
            ->join('JOIN', 'stu_guardians sg', 'sg.guardia_stu_master_id = sm.stu_master_id')
            ->where(['sc.discussed_with'=>'ST','sm.is_status' => '0','sm.mentor_id' => $sd['emp_master_user_id'],'sg.guardian_relation' => 'Father'])
            ->andWhere(['>=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($minus15day)))])
            ->andWhere(['<=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($sub->format('Y-m-d 23:59:59'))))])
            ->groupBy('sc.discussed_with')
           // ->limit(10)
            ->all();

            $currentdatex = new DateTime($sub->format('Y-m-d 00:00:01'));
            $currentdatex->modify('-30 days');
            $minus30day=$currentdatex->format('Y-m-d H:i:s');
            
            $stupCount = (new \yii\db\Query())
            ->select(["CONCAT('Students Counselled (', COUNT(distinct(sc.sc_student_master_id)), ')') AS '0'", 'COUNT(distinct(sc.sc_student_master_id)) AS "1"']) 
            ->from('studentcounselling sc')
            ->join('JOIN','stu_master sm', 'sm.stu_master_id = sc.sc_student_master_id')
            ->join('JOIN', 'stu_info si', 'si.stu_info_stu_master_id = sm.stu_master_id')
            ->join('JOIN', 'courses cs', 'cs.course_id = sm.stu_master_course_id')
            ->join('JOIN', 'batches b', 'b.batch_id = sm.stu_master_batch_id')
            ->join('JOIN', 'stu_guardians sg', 'sg.guardia_stu_master_id = sm.stu_master_id')
            ->where(['sc.discussed_with'=>'PA','sm.is_status' => '0','sm.mentor_id' => $sd['emp_master_user_id'],'sg.guardian_relation' => 'Father'])
            ->andWhere(['>=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($minus30day)))])
            ->andWhere(['<=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($sub->format('Y-m-d 23:59:59'))))])
            ->groupBy('sc.discussed_with')
           // ->limit(10)
            ->all();


            $stuundermentorCount = (new \yii\db\Query())
            ->select(['COUNT(stu_master_id) AS "0"']) 
            ->from('stu_master')
            ->where(['is_status'=>'0','mentor_id' => $sd['emp_master_user_id']])
            ->all();
            
            
$stu_per="0";            
if($stuCount) {

        if (($stuundermentorCount[0][0]-$stuCount[0][1])>0)
{
    
    $stu_per= number_format(((100/$stuundermentorCount[0][0])*$stuCount[0][1]),2);
      
        $stu_per=round($stu_per);
       
     
}
}


    
             
            
$stup_per=0;           
if($stupCount) {

        if (($stuundermentorCount[0][0]-$stupCount[0][1])>0)
{
    
    $stup_per= number_format(((100/$stuundermentorCount[0][0])*$stupCount[0][1]),2);
   
        $stup_per=round($stup_per);
        

}
}

    
    $finalper=($stu_per+$stup_per)/2;
    $eachday=$eachday+$finalper; 
    $noofdays++;
}






############### MB END ###############

if($criteria=='AE'){
  $attendanceentered="0";
    $class="0";
$currentdate = new DateTime($sub->format('Y-m-d'));
$currentdate=$currentdate->format('Y-m-d');

$floormanagerCountasOriginalFaculty = Floormanager::find()->select(['mastertimetable_id', 'subject_alias', 'room_no'])->distinct()->andWhere(['class_date'=>$currentdate,'teacher_name' => $sd['emp_master_user_id'],'subject_taught' => '0','class_not_held' => ''])->andWhere(['or',['taken_by'=>0],['taken_by'=>$sd['emp_master_user_id']]])->andWhere(['<>','subject_alias', 0])->all();
if (count($floormanagerCountasOriginalFaculty)>0)
{
foreach ($floormanagerCountasOriginalFaculty as $k) {
$floormanagerCountasOriginalFacultyisTakenAttendance = StudentAttendance::find()->andWhere(['created_by' => $sd['emp_master_user_id'],'shst_subject_id' => $k->subject_alias])->andWhere(['like', 'created_at', $currentdate])->all();
if (count($floormanagerCountasOriginalFacultyisTakenAttendance)>0){$attendanceentered++; $class++;}
if (count($floormanagerCountasOriginalFacultyisTakenAttendance)==0){$class++;}

}

}


$floormanagerCountasSubstituteFaculty = Floormanager::find()->select(['mastertimetable_id', 'subject_alias', 'room_no'])->distinct()->andWhere(['class_date'=>$currentdate,'subject_taught' => '0','class_not_held' => '','taken_by'=>$sd['emp_master_user_id']])->andWhere(['<>','subject_alias', 0])->andWhere(['<>','teacher_name', $sd['emp_master_user_id']])->all();
if (count($floormanagerCountasSubstituteFaculty)>0)
{
foreach ($floormanagerCountasSubstituteFaculty as $k) {
$floormanagerCountasSubstituteFacultyisTakenAttendance = StudentAttendance::find()->andWhere(['created_by' => $sd['emp_master_user_id'],'shst_subject_id' => $k->subject_alias])->andWhere(['like', 'created_at', $currentdate])->all();
if (count($floormanagerCountasSubstituteFacultyisTakenAttendance)>0){$attendanceentered++; $class++;}
if (count($floormanagerCountasSubstituteFacultyisTakenAttendance)==0){$class++;}

}

}

$floormanagerCountasSubstituteFacultysubjectchange = Floormanager::find()->select(['mastertimetable_id', 'subject_taught', 'room_no'])->distinct()->andWhere(['class_date'=>$currentdate,'class_not_held' => '','taken_by'=>$sd['emp_master_user_id']])->andWhere(['<>','subject_alias', 0])->andWhere(['<>','subject_taught', 0])->andWhere(['<>','teacher_name', $sd['emp_master_user_id']])->all();
if (count($floormanagerCountasSubstituteFacultysubjectchange)>0)
{
foreach ($floormanagerCountasSubstituteFacultysubjectchange as $k) {
$floormanagerCountasSubstituteFacultyisTakenAttendancesubjectchange = StudentAttendance::find()->andWhere(['created_by' => $sd['emp_master_user_id'],'shst_subject_id' => $k->subject_alias])->andWhere(['like', 'created_at', $currentdate])->all();
if (count($floormanagerCountasSubstituteFacultyisTakenAttendancesubjectchange)>0){$attendanceentered++; $class++;}
if (count($floormanagerCountasSubstituteFacultyisTakenAttendancesubjectchange)==0){$class++;}

}

}
$percentered="0";
if ($class > 0)
{
$percentered=round((($attendanceentered/$class)*100),2);
$noofdays++;
//echo "<td class='text-center'>".$percentered."%</td>";
}
else
{
//echo "<td class='text-center'>-</td>";
}
$eachday=$eachday+$percentered; 
 
}
if($criteria=='ME'){
###############################

$currentdate = new DateTime($sub->format('Y-m-d'));
$currentdate1 = new DateTime($sub->format('Y-m-d'));
$currentdate=$currentdate->format('Y-m-d');
$currentdate1=$currentdate1->format('Y-m-d 23:59:59');

$howmanyexams="0";
$howmanytaken="0";

$findbatchandsemester = SectionHouseSubjectTeacher::find()->andWhere(['shst_teacher_id' => $sd['emp_master_user_id'],'teacher_type'=>'M'])->all();
if (count($findbatchandsemester)>0)
{
    foreach ($findbatchandsemester as $fbs) {
        $findsubjecttype = Subjects::find()->andWhere(['subject_id' => $fbs->shst_subject_id])->one();
        if (isset($findsubjecttype->subject_type))
        {
            if ($findsubjecttype->subject_type=='L')
            {
               $howmanyexamstilldateLab = Setmarkentrydeadline::find()->andWhere(['med_course_id' => $fbs->shst_course_id, 'med_batch_id' =>$fbs->shst_batch_id,'med_semester' =>$fbs->shst_semester,'med_section_house_type' =>$fbs->shst_section_house_type,'med_section_house_id' =>$fbs->shst_section_house_id,'med_semester_master_id'=>$fbs->shst_semester_master_id])->andWhere(['<=','due_date',$currentdate])->andWhere(['>=','med_exam_id',9])->all();

               $howmanyexamstilldateteachertakenLab = StudentMarks::find()->select(['student_marks_subjectexam_exam_id', 'student_marks_shst_subject_id'])->distinct()->andWhere(['student_marks_shst_teacher_user_id' => $sd['emp_master_user_id'], 'student_marks_shst_course_id' => $fbs->shst_course_id, 'student_marks_shst_batch_id' => $fbs->shst_batch_id, 'student_marks_shst_semester' => $fbs->shst_semester, 'student_marks_shst_section_house_type' => $fbs->shst_section_house_type, 'student_marks_shst_section_house_id' => $fbs->shst_section_house_id, 'student_marks_shst_subject_id' => $fbs->shst_subject_id])->andWhere(['<=','created_at',$currentdate1])->all();

               $howmanyexams=$howmanyexams+count($howmanyexamstilldateLab);
               $howmanytaken=$howmanytaken+count($howmanyexamstilldateteachertakenLab);
            }
            if ($findsubjecttype->subject_type<>'L')
            {
               $howmanyexamstilldateOth = Setmarkentrydeadline::find()->andWhere(['med_course_id' => $fbs->shst_course_id, 'med_batch_id' =>$fbs->shst_batch_id,'med_semester' =>$fbs->shst_semester,'med_section_house_type' =>$fbs->shst_section_house_type,'med_section_house_id' =>$fbs->shst_section_house_id,'med_semester_master_id'=>$fbs->shst_semester_master_id])->andWhere(['<=','due_date',$currentdate])->andWhere(['<','med_exam_id',9])->all();

               $howmanyexamstilldateteachertakenOth = StudentMarks::find()->select(['student_marks_subjectexam_exam_id', 'student_marks_shst_subject_id'])->distinct()->andWhere(['student_marks_shst_teacher_user_id' => $sd['emp_master_user_id'], 'student_marks_shst_course_id' => $fbs->shst_course_id, 'student_marks_shst_batch_id' => $fbs->shst_batch_id, 'student_marks_shst_semester' => $fbs->shst_semester, 'student_marks_shst_section_house_type' => $fbs->shst_section_house_type, 'student_marks_shst_section_house_id' => $fbs->shst_section_house_id, 'student_marks_shst_subject_id' => $fbs->shst_subject_id])->andWhere(['<=','created_at',$currentdate1])->all();
               $howmanyexams=$howmanyexams+count($howmanyexamstilldateOth);
               $howmanytaken=$howmanytaken+count($howmanyexamstilldateteachertakenOth); 
            }
        }
    }
   
   if ($howmanyexams=='0' AND $howmanytaken=='0')
    {
        $percentered="0";
        $noofdays++;
//echo "<td class='text-center'>0%</td>";        
    }
    else if ($howmanyexams=='0' AND $howmanytaken>0)
    {
        $percentered="100";
        $noofdays++;
//echo "<td class='text-center'>100%</td>";        
    }
    else 
    {
        $noofdays++;
$percentered=round((($howmanytaken/$howmanyexams)*100),2);
//echo "<td class='text-center'>".$percentered."%</td>";     

    }


}
else
{
//echo "<td class='text-center'>-</td>";
}
$eachday=$eachday+$percentered;

###############################
}
if($criteria=='AL'){}
 
                    }
$average="0";
if($noofdays >1){  
$average=round(($eachday/$noofdays),2);
}


array_push($rank,$average);

                    }



#####################################################
                    foreach($emp_data as $t=>$sd)
                    {
                       $eachday="0";
                       $noofdays="0";
                        echo "<tr>";
                        echo "<td class='text-center'>".$i."</td>";
                        echo "<td class='text-center'>".EmpInfo::findOne($sd['emp_master_emp_info_id'])->emp_first_name.' '.EmpInfo::findOne($sd['emp_master_emp_info_id'])->emp_middle_name.' '.EmpInfo::findOne($sd['emp_master_emp_info_id'])->emp_last_name."</td>";
                    

                        
                            foreach($period as $u=>$sub)
                    {
                        
                           
                            
                           
                              //$totalclassesheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,shst_subject_type,student_group')->distinct()->andFilterWhere(['shst_course_id' => $sd['stu_master_course_id']])->andFilterWhere(['shst_batch_id' => $sd['stu_master_batch_id']])->andFilterWhere(['shst_subject_id' => $sub['shst_subject_id']])->andFilterWhere(['shst_semester' => $semester])->andFilterWhere(['shst_section_house_type' => $sectionorhouse])->andFilterWhere(['shst_section_house_id' => $sectionorhouseid])->andFilterWhere(['student_group' => $sub['student_group']])->count();
if($criteria=='MS'){
            //$currentdate=;
            $currentdate = new DateTime($sub->format('Y-m-d 00:00:01'));
            $currentdate->modify('-15 days');
            $minus15day=$currentdate->format('Y-m-d H:i:s');
            
            $stuCount = (new \yii\db\Query())
            ->select(["CONCAT('Students Counselled (', COUNT(distinct(sc.sc_student_master_id)), ')') AS '0'", 'COUNT(distinct(sc.sc_student_master_id)) AS "1"']) 
            ->from('studentcounselling sc')
            ->join('JOIN','stu_master sm', 'sm.stu_master_id = sc.sc_student_master_id')
            ->join('JOIN', 'stu_info si', 'si.stu_info_stu_master_id = sm.stu_master_id')
            ->join('JOIN', 'courses cs', 'cs.course_id = sm.stu_master_course_id')
            ->join('JOIN', 'batches b', 'b.batch_id = sm.stu_master_batch_id')
            ->join('JOIN', 'stu_guardians sg', 'sg.guardia_stu_master_id = sm.stu_master_id')
            ->where(['sc.discussed_with'=>'ST','sm.is_status' => '0','sm.mentor_id' => $sd['emp_master_user_id'],'sg.guardian_relation' => 'Father'])
            ->andWhere(['>=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($minus15day)))])
            ->andWhere(['<=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($sub->format('Y-m-d 23:59:59'))))])
            ->groupBy('sc.discussed_with')
           // ->limit(10)
            ->all();



            $stuundermentorCount = (new \yii\db\Query())
            ->select(['COUNT(stu_master_id) AS "0"']) 
            ->from('stu_master')
            ->where(['is_status'=>'0','mentor_id' => $sd['emp_master_user_id']])
            ->all();
            
            $stu_per="<font color='red'><b>0%</b></font>";
if($stuCount) {

        if (($stuundermentorCount[0][0]-$stuCount[0][1])>0)
{
    
    $stu_per= number_format(((100/$stuundermentorCount[0][0])*$stuCount[0][1]),2);
    if ($stu_per<50){
        $stu_per=round($stu_per);
        $eachday=$eachday+$stu_per;
        $stu_per="<font color='red'><b>$stu_per%</b></font>";}
    else {
        $stu_per=round($stu_per);
        $eachday=$eachday+$stu_per;
        $stu_per="<font color='green'><b>$stu_per%</b></font>";}


}
}

    echo "<td class='text-center'>".$stu_per."</td>";
    $noofdays++;
}


if($criteria=='MP'){
         $currentdate = new DateTime($sub->format('Y-m-d 00:00:01'));
            $currentdate->modify('-30 days');
            $minus15day=$currentdate->format('Y-m-d H:i:s');
            
            $stuCount = (new \yii\db\Query())
            ->select(["CONCAT('Students Counselled (', COUNT(distinct(sc.sc_student_master_id)), ')') AS '0'", 'COUNT(distinct(sc.sc_student_master_id)) AS "1"']) 
            ->from('studentcounselling sc')
            ->join('JOIN','stu_master sm', 'sm.stu_master_id = sc.sc_student_master_id')
            ->join('JOIN', 'stu_info si', 'si.stu_info_stu_master_id = sm.stu_master_id')
            ->join('JOIN', 'courses cs', 'cs.course_id = sm.stu_master_course_id')
            ->join('JOIN', 'batches b', 'b.batch_id = sm.stu_master_batch_id')
            ->join('JOIN', 'stu_guardians sg', 'sg.guardia_stu_master_id = sm.stu_master_id')
            ->where(['sc.discussed_with'=>'PA','sm.is_status' => '0','sm.mentor_id' => $sd['emp_master_user_id'],'sg.guardian_relation' => 'Father'])
            ->andWhere(['>=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($minus15day)))])
            ->andWhere(['<=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($sub->format('Y-m-d 23:59:59'))))])
            ->groupBy('sc.discussed_with')
           // ->limit(10)
            ->all();



            $stuundermentorCount = (new \yii\db\Query())
            ->select(['COUNT(stu_master_id) AS "0"']) 
            ->from('stu_master')
            ->where(['is_status'=>'0','mentor_id' => $sd['emp_master_user_id']])
            ->all();
            
            $stu_per="<font color='red'><b>0%</b></font>";
if($stuCount) {

        if (($stuundermentorCount[0][0]-$stuCount[0][1])>0)
{
    
    $stu_per= number_format(((100/$stuundermentorCount[0][0])*$stuCount[0][1]),2);
    if ($stu_per<50){
        $stu_per=round($stu_per);
        $eachday=$eachday+$stu_per;
        $stu_per="<font color='red'><b>$stu_per%</b></font>";}
    else {
        $stu_per=round($stu_per);
        $eachday=$eachday+$stu_per;
        $stu_per="<font color='green'><b>$stu_per%</b></font>";}


}
}

    echo "<td class='text-center'>".$stu_per."</td>";
    $noofdays++;

}
############# MENTOR CALL BOTH########

if($criteria=='MB'){

            $currentdate = new DateTime($sub->format('Y-m-d 00:00:01'));
            $currentdate->modify('-15 days');
            $minus15day=$currentdate->format('Y-m-d H:i:s');
            
            $stuCount = (new \yii\db\Query())
            ->select(["CONCAT('Students Counselled (', COUNT(distinct(sc.sc_student_master_id)), ')') AS '0'", 'COUNT(distinct(sc.sc_student_master_id)) AS "1"']) 
            ->from('studentcounselling sc')
            ->join('JOIN','stu_master sm', 'sm.stu_master_id = sc.sc_student_master_id')
            ->join('JOIN', 'stu_info si', 'si.stu_info_stu_master_id = sm.stu_master_id')
            ->join('JOIN', 'courses cs', 'cs.course_id = sm.stu_master_course_id')
            ->join('JOIN', 'batches b', 'b.batch_id = sm.stu_master_batch_id')
            ->join('JOIN', 'stu_guardians sg', 'sg.guardia_stu_master_id = sm.stu_master_id')
            ->where(['sc.discussed_with'=>'ST','sm.is_status' => '0','sm.mentor_id' => $sd['emp_master_user_id'],'sg.guardian_relation' => 'Father'])
            ->andWhere(['>=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($minus15day)))])
            ->andWhere(['<=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($sub->format('Y-m-d 23:59:59'))))])
            ->groupBy('sc.discussed_with')
           // ->limit(10)
            ->all();

            $currentdatex = new DateTime($sub->format('Y-m-d 00:00:01'));
            $currentdatex->modify('-30 days');
            $minus30day=$currentdatex->format('Y-m-d H:i:s');
            
            $stupCount = (new \yii\db\Query())
            ->select(["CONCAT('Students Counselled (', COUNT(distinct(sc.sc_student_master_id)), ')') AS '0'", 'COUNT(distinct(sc.sc_student_master_id)) AS "1"']) 
            ->from('studentcounselling sc')
            ->join('JOIN','stu_master sm', 'sm.stu_master_id = sc.sc_student_master_id')
            ->join('JOIN', 'stu_info si', 'si.stu_info_stu_master_id = sm.stu_master_id')
            ->join('JOIN', 'courses cs', 'cs.course_id = sm.stu_master_course_id')
            ->join('JOIN', 'batches b', 'b.batch_id = sm.stu_master_batch_id')
            ->join('JOIN', 'stu_guardians sg', 'sg.guardia_stu_master_id = sm.stu_master_id')
            ->where(['sc.discussed_with'=>'PA','sm.is_status' => '0','sm.mentor_id' => $sd['emp_master_user_id'],'sg.guardian_relation' => 'Father'])
            ->andWhere(['>=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($minus30day)))])
            ->andWhere(['<=', 'sc.created_at', date('Y-m-d H:i:s',strtotime(date($sub->format('Y-m-d 23:59:59'))))])
            ->groupBy('sc.discussed_with')
           // ->limit(10)
            ->all();


            $stuundermentorCount = (new \yii\db\Query())
            ->select(['COUNT(stu_master_id) AS "0"']) 
            ->from('stu_master')
            ->where(['is_status'=>'0','mentor_id' => $sd['emp_master_user_id']])
            ->all();
            
$stu_per="0";            
if($stuCount) {

        if (($stuundermentorCount[0][0]-$stuCount[0][1])>0)
{
    
    $stu_per= number_format(((100/$stuundermentorCount[0][0])*$stuCount[0][1]),2);
      
        $stu_per=round($stu_per);
       
     
}
}


    
             
            
$stup_per=0;           
if($stupCount) {

        if (($stuundermentorCount[0][0]-$stupCount[0][1])>0)
{
    
    $stup_per= number_format(((100/$stuundermentorCount[0][0])*$stupCount[0][1]),2);
   
        $stup_per=round($stup_per);
        

}
}

    

    
    $finalper=($stu_per+$stup_per)/2;
    $eachday=$eachday+$finalper; 
    if ($finalper<50){$finalper="<font color='red'><b>$finalper%</b></font>";}
    else {$finalper="<font color='green'><b>$finalper%</b></font>";}
    echo "<td class='text-center'>".$finalper."</td>";
    $noofdays++;
}


############ MB PRINT END #########
if($criteria=='AE'){
    $attendanceentered="0";
    $class="0";
$currentdate = new DateTime($sub->format('Y-m-d'));
$currentdate=$currentdate->format('Y-m-d');

$floormanagerCountasOriginalFaculty = Floormanager::find()->select(['mastertimetable_id', 'subject_alias', 'room_no'])->distinct()->andWhere(['class_date'=>$currentdate,'teacher_name' => $sd['emp_master_user_id'],'subject_taught' => '0','class_not_held' => ''])->andWhere(['or',['taken_by'=>0],['taken_by'=>$sd['emp_master_user_id']]])->andWhere(['<>','subject_alias', 0])->all();
if (count($floormanagerCountasOriginalFaculty)>0)
{
foreach ($floormanagerCountasOriginalFaculty as $k) {
$floormanagerCountasOriginalFacultyisTakenAttendance = StudentAttendance::find()->andWhere(['created_by' => $sd['emp_master_user_id'],'shst_subject_id' => $k->subject_alias])->andWhere(['like', 'created_at', $currentdate])->all();
if (count($floormanagerCountasOriginalFacultyisTakenAttendance)>0){$attendanceentered++; $class++;}
if (count($floormanagerCountasOriginalFacultyisTakenAttendance)==0){$class++;}

}

}


$floormanagerCountasSubstituteFaculty = Floormanager::find()->select(['mastertimetable_id', 'subject_alias', 'room_no'])->distinct()->andWhere(['class_date'=>$currentdate,'subject_taught' => '0','class_not_held' => '','taken_by'=>$sd['emp_master_user_id']])->andWhere(['<>','subject_alias', 0])->andWhere(['<>','teacher_name', $sd['emp_master_user_id']])->all();
if (count($floormanagerCountasSubstituteFaculty)>0)
{
foreach ($floormanagerCountasSubstituteFaculty as $k) {
$floormanagerCountasSubstituteFacultyisTakenAttendance = StudentAttendance::find()->andWhere(['created_by' => $sd['emp_master_user_id'],'shst_subject_id' => $k->subject_alias])->andWhere(['like', 'created_at', $currentdate])->all();
if (count($floormanagerCountasSubstituteFacultyisTakenAttendance)>0){$attendanceentered++; $class++;}
if (count($floormanagerCountasSubstituteFacultyisTakenAttendance)==0){$class++;}

}

}

$floormanagerCountasSubstituteFacultysubjectchange = Floormanager::find()->select(['mastertimetable_id', 'subject_taught', 'room_no'])->distinct()->andWhere(['class_date'=>$currentdate,'class_not_held' => '','taken_by'=>$sd['emp_master_user_id']])->andWhere(['<>','subject_alias', 0])->andWhere(['<>','subject_taught', 0])->andWhere(['<>','teacher_name', $sd['emp_master_user_id']])->all();
if (count($floormanagerCountasSubstituteFacultysubjectchange)>0)
{
foreach ($floormanagerCountasSubstituteFacultysubjectchange as $k) {
$floormanagerCountasSubstituteFacultyisTakenAttendancesubjectchange = StudentAttendance::find()->andWhere(['created_by' => $sd['emp_master_user_id'],'shst_subject_id' => $k->subject_alias])->andWhere(['like', 'created_at', $currentdate])->all();
if (count($floormanagerCountasSubstituteFacultyisTakenAttendancesubjectchange)>0){$attendanceentered++; $class++;}
if (count($floormanagerCountasSubstituteFacultyisTakenAttendancesubjectchange)==0){$class++;}

}

}
$percentered="0";
if ($class > 0)
{
$percentered=round((($attendanceentered/$class)*100),2);
$noofdays++;
if ($percentered<100){echo "<td class='text-center'><font color='red'><b>".$percentered."%</b></font></td>";}
if ($percentered==100){echo "<td class='text-center'><font color='green'><b>".$percentered."%</b></font></td>";}
}
else
{
echo "<td class='text-center'>-</td>";
}
$eachday=$eachday+$percentered; 
 

}
if($criteria=='ME'){
###############################

$currentdate = new DateTime($sub->format('Y-m-d'));
$currentdate1 = new DateTime($sub->format('Y-m-d'));
$currentdate=$currentdate->format('Y-m-d');
$currentdate1=$currentdate1->format('Y-m-d 23:59:59');

$howmanyexams="0";
$howmanytaken="0";

$findbatchandsemester = SectionHouseSubjectTeacher::find()->andWhere(['shst_teacher_id' => $sd['emp_master_user_id'],'teacher_type'=>'M'])->all();
if (count($findbatchandsemester)>0)
{
    foreach ($findbatchandsemester as $fbs) {
        $findsubjecttype = Subjects::find()->andWhere(['subject_id' => $fbs->shst_subject_id])->one();
        if (isset($findsubjecttype->subject_type))
        {
            if ($findsubjecttype->subject_type=='L')
            {
               $howmanyexamstilldateLab = Setmarkentrydeadline::find()->andWhere(['med_course_id' => $fbs->shst_course_id, 'med_batch_id' =>$fbs->shst_batch_id,'med_semester' =>$fbs->shst_semester,'med_section_house_type' =>$fbs->shst_section_house_type,'med_section_house_id' =>$fbs->shst_section_house_id,'med_semester_master_id'=>$fbs->shst_semester_master_id])->andWhere(['<=','due_date',$currentdate])->andWhere(['>=','med_exam_id',9])->all();

               $howmanyexamstilldateteachertakenLab = StudentMarks::find()->select(['student_marks_subjectexam_exam_id', 'student_marks_shst_subject_id'])->distinct()->andWhere(['student_marks_shst_teacher_user_id' => $sd['emp_master_user_id'], 'student_marks_shst_course_id' => $fbs->shst_course_id, 'student_marks_shst_batch_id' => $fbs->shst_batch_id, 'student_marks_shst_semester' => $fbs->shst_semester, 'student_marks_shst_section_house_type' => $fbs->shst_section_house_type, 'student_marks_shst_section_house_id' => $fbs->shst_section_house_id, 'student_marks_shst_subject_id' => $fbs->shst_subject_id])->andWhere(['<=','created_at',$currentdate1])->all();

               $howmanyexams=$howmanyexams+count($howmanyexamstilldateLab);
               $howmanytaken=$howmanytaken+count($howmanyexamstilldateteachertakenLab);
            }
            if ($findsubjecttype->subject_type<>'L')
            {
               $howmanyexamstilldateOth = Setmarkentrydeadline::find()->andWhere(['med_course_id' => $fbs->shst_course_id, 'med_batch_id' =>$fbs->shst_batch_id,'med_semester' =>$fbs->shst_semester,'med_section_house_type' =>$fbs->shst_section_house_type,'med_section_house_id' =>$fbs->shst_section_house_id,'med_semester_master_id'=>$fbs->shst_semester_master_id])->andWhere(['<=','due_date',$currentdate])->andWhere(['<','med_exam_id',9])->all();

               $howmanyexamstilldateteachertakenOth = StudentMarks::find()->select(['student_marks_subjectexam_exam_id', 'student_marks_shst_subject_id'])->distinct()->andWhere(['student_marks_shst_teacher_user_id' => $sd['emp_master_user_id'], 'student_marks_shst_course_id' => $fbs->shst_course_id, 'student_marks_shst_batch_id' => $fbs->shst_batch_id, 'student_marks_shst_semester' => $fbs->shst_semester, 'student_marks_shst_section_house_type' => $fbs->shst_section_house_type, 'student_marks_shst_section_house_id' => $fbs->shst_section_house_id, 'student_marks_shst_subject_id' => $fbs->shst_subject_id])->andWhere(['<=','created_at',$currentdate1])->all();
               $howmanyexams=$howmanyexams+count($howmanyexamstilldateOth);
               $howmanytaken=$howmanytaken+count($howmanyexamstilldateteachertakenOth); 
            }
        }
    }
   
   if ($howmanyexams=='0' AND $howmanytaken=='0')
    {
        $percentered="0";
        $noofdays++;
echo "<td class='text-center'>0%</td>";        
    }
    else if ($howmanyexams=='0' AND $howmanytaken>0)
    {
        $percentered="100";
        $noofdays++;
echo "<td class='text-center'>100%</td>";        
    }
    else 
    {
        $noofdays++;
$percentered=round((($howmanytaken/$howmanyexams)*100),2);
echo "<td class='text-center'>".$percentered."%</td>";     

    }


}
else
{
echo "<td class='text-center'>-</td>";
}
$eachday=$eachday+$percentered;

###############################
}




if($criteria=='AL'){echo "<td class='text-center'>?</td>";}
                                 
                          
                           
                          
                               
                             

                    }
                   
$average="0";
if($noofdays >1){              
$average=round(($eachday/$noofdays),2);
}

$ordered_values = $rank;
$j=1;
foreach($ordered_values as $kkey=>$vvalues)
{
    $max = max($ordered_values);
    //echo "\n".$max." rank is ". $i."\n";
    if ($max=="$average"){$myrank="$j";break;}
    $kkeys = array_search($max, $ordered_values);    
    unset($ordered_values[$kkeys]);
    if(sizeof($ordered_values) >0)
    if(!in_array($max,$ordered_values))
        $j++;

}

//$ordered_values = $rank;
//rsort($ordered_values);

//foreach ($rank as $key => $value) {
  //  foreach ($ordered_values as $ordered_key => $ordered_value) {
    //    if ($value === $ordered_value) {
      //      $key = $ordered_key;
        //    break;
        //}
    //}
    //if ($value==$rank[$i-1]){$myrank=((int) $key + 1);}
//}




$percentile=ROUND(((count($emp_data)-$myrank)/count($emp_data))*100,2);

                        echo "<td class='text-center'>".$average."</td>";
                        echo "<td class='text-center'>".$myrank."</td>";
                        echo "<td class='text-center'>".$percentile."</td>";
                        
                        
                    
                        $i++;
                        echo "</tr>";

                    }
                    ##
                    echo "</table>";
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
