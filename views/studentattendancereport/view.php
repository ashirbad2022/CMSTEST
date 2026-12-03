<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\modules\student\models\StuInfo;
use app\modules\student\models\StuMaster;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Section;
use app\models\City;
use \aayushmhu\htmltocsv\ExportButton;
$subject_name=\app\modules\course\models\Subjects::findOne(\app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_subject_id)->subject_name;
$semester=\app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_semester;

$batch_name=\app\modules\course\models\Batches::findOne(\app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_batch_id)->batch_name;

if(\app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_section_house_type=='S')
 {
     $section_name=\app\modules\course\models\SectionDefined::findOne(\app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_section_house_id)->section_name;
 }
if(\app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_section_house_type=='H')
 {
     $section_name=\app\modules\academics\models\HouseDefined::findOne(\app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_section_house_id)->section_name;
 }

if($semester=='1'){$seme="1<sup>ST</sup>";
    $semer="1ST";
}
else if($semester=='2'){$seme="2<sup>ND</sup>";
    $semer="2ND";
}
else if($semester=='3'){$seme="3<sup>RD</sup>";
    $semer="3RD";
}
else{$seme=$semester."<sup>TH</sup>";
    $semer=$semester."TH";
}

$this->title = Yii::t('report', 'Student Attendance Report (Subject Wise)');
$this->params['breadcrumbs'][] = ['label' => Yii::t('report', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = $subject_name;
$this->params['breadcrumbs'][] = $semer." Sem";
$this->params['breadcrumbs'][] = $batch_name;
$this->params['breadcrumbs'][] = $section_name;

?>
<style>
.example-date {
    background-color: #987;
    position: relative;
    padding: 45px 5px 0px;
    margin-left: 10px;
}
.examplesunday-date {
    background-color: #DA8C52;
    position: relative;
    padding: 45px 5px 0px;
    margin-left: 10px;
}
.exampleholiday-date {
    background-color: #F9C196;
    position: relative;
    padding: 45px 5px 0px;
    margin-left: 10px;
}

.example-date .example-day {
    font-size: 45px;
    line-height: 45px;
    position: absolute;
    left: 5px;
    top: 0px;
}
.example-date .example-month {
    text-transform: capitalize;
    font-size: 25px;
}
.example-date .example-dayname {
    text-transform: capitalize;
    font-size: 15px;
}
.example-date .example-year {
    display: block;
    position: absolute;
    right: -5px;
    top: 15px;
    -webkit-transform: rotate(-90deg);
    -moz-transform: rotate(-90deg);
}


.examplesunday-date .example-day {
    font-size: 45px;
    line-height: 45px;
    position: absolute;
    left: 5px;
    top: 0px;
}
.examplesunday-date .example-month {
    text-transform: capitalize;
    font-size: 25px;
}
.examplesunday-date .example-dayname {
    text-transform: capitalize;
    font-size: 15px;
}
.examplesunday-date .example-year {
    display: block;
    position: absolute;
    right: -5px;
    top: 15px;
    -webkit-transform: rotate(-90deg);
    -moz-transform: rotate(-90deg);
}


.exampleholiday-date .example-day {
    font-size: 45px;
    line-height: 45px;
    position: absolute;
    left: 5px;
    top: 0px;
}
.exampleholiday-date .example-month {
    text-transform: capitalize;
    font-size: 25px;
}
.exampleholiday-date .example-dayname {
    text-transform: capitalize;
    font-size: 15px;
}
.exampleholiday-date .example-year {
    display: block;
    position: absolute;
    right: -5px;
    top: 15px;
    -webkit-transform: rotate(-90deg);
    -moz-transform: rotate(-90deg);
}

</style>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h2 class="page-header">
	<i class="fa fa-info-circle"></i>&nbsp;<?php echo $subject_name."/".$seme." Sem/".$batch_name."/".$section_name;?>
</h2>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['studentattendancereport/subject'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	       <?php
echo ExportButton::widget([
  'tableid'=>'tbl',
  'filename'=>'Faculty Time Table',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
                </div>
            </div><!-- /.box-header -->
            
     </div></div> </div>      




<div class="box-body table-responsive no-padding">

 <?
 $alldatesclassesheld = \app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date')->distinct()->where([ 'shst_master_id' => $id])->orderBy(['student_attendance_date'=>SORT_ASC])->all();
 
 if(\app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_section_house_type=='S')
 {
   $allstudents = \app\modules\student\models\StuInfo::find()->joinWith('stuInfoStuMaster')->where([ 'stu_master.stu_master_batch_id' => \app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_batch_id,'stu_master.stu_master_section_id' => \app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_section_house_id])->all();  
 }
 if(\app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_section_house_type=='H')
 {
   $allstudents = \app\modules\student\models\StuInfo::find()->joinWith('stuInfoStuMaster')->where([ 'stu_master.stu_master_batch_id' => \app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_batch_id,'stu_master.student_master_house_id' => \app\modules\academics\models\SectionHouseSubjectTeacher::findOne($id)->shst_section_house_id])->all();  
 }
 
 if(count($alldatesclassesheld)==0)
 {
   echo "<font color='red'>-No Attendance Data Found-</font>";  
 }
 if(count($alldatesclassesheld)>0)
 {
echo "<table class ='table-bordered table table-striped' id='tbl'><tr><th>Registration No.</th><th>Student Name</th>";     
     
     foreach ($alldatesclassesheld as $s)
     {
         $thedate=strtotime($s->student_attendance_date);
         echo "<th class='text-center' style='background-color:#DA8C52;'><div class='examplesunday-date'><span class='example-day'>".date("d",$thedate)."</span> 
  <span class='example-month'>".date("F",$thedate)."</span><br> 
  <span class='example-dayname'>".date("l",$thedate)."</span> 
  <span class='example-year'>".date("Y",$thedate)."</span></div></th>";
         
     }
echo "<th>Summary</th><th>%</th></tr>";   
if(isset($allstudents))
{
    if(count($allstudents)>0)
    {
        foreach($allstudents as $thestudent)
        {
            $classheld=0;
      $classattended=0;
     echo "<tr><td>".$thestudent->stu_unique_id."</td><td>".$thestudent->stu_first_name." ".$thestudent->stu_middle_name." ".$thestudent->stu_last_name."</td>";  
     foreach ($alldatesclassesheld as $s)
     {
      
      $attendance_status=\app\modules\academics\models\StudentAttendance::find()->andWhere(['student_attendance_date'=>$s->student_attendance_date,'shst_master_id' => $id,'student_attendance_master_id'=>$thestudent->stu_info_stu_master_id,])->One();
     
      if(isset($attendance_status->student_attendance_present_absent))
      {
          if($attendance_status->student_attendance_present_absent=='0')
          {
              echo "<td><font color='green'>P</font></td>";
              $classheld++;
              $classattended++;
          }
          else if($attendance_status->student_attendance_present_absent=='1')
          {
              echo "<td><font color='red'>A</font></td>";
              $classheld++;
          }
          else
          {
              echo "<td><font color='blue'>?</font></td>";
          }
      }
      else
      {
         echo "<td>-</td>"; 
      }
     }
     if($classheld<>0)
     {
         echo "<td>".$classattended."/".$classheld."</td><td><b>".round(($classattended/$classheld)*100)."%</b></td>";
     }
     
     else
     {
        echo "<td>-</td><td><b>-</b></td>"; 
     }
     echo "</tr>";
        }
        
    }
    else
    {
        echo "<font color='red'>-No Student Data Found-</font>";
    }
}
else
    {
        echo "<font color='red'>-No Student Data Found-</font>";
    }


echo "</table>";
 }
 ?>
 
</div>
