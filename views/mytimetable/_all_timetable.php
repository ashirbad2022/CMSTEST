<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use kartik\editable\Editable;
use app\modules\academics\models\OnlineInfo;

/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Offline Class Timetable');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<style>
    .swal-content__input, .swal-content__textarea{height:250px;}
</style>
 <?= Yii::$app->session->getFlash('msg') ?>
 <script src="../js/sweetalert.min.js"></script>
<div class="col-xs-12">

      <div class="col-lg-12 col-sm-12 col-xs-12 no-padding" style="padding-top: 20px !important;">
     
     <div class="col-xs-2 left-padding">
        <?= Html::a(Yii::t('course', 'Offline'), ['offline-timetable','c'=>'','b'=>'','sem'=>'','st'=>'','s'=>''], ['class' => 'btn btn-block btn-warning']) ?>
        
       </div>
       
      <div class="col-xs-2 left-padding">
        <?= Html::a(Yii::t('course', 'Faculty&nbsp;Wise'), ['faculty-timetable','t'=>'','id'=>''], ['class' => 'btn btn-block btn-back']) ?>
        
       </div>
       <div class="col-xs-2 left-padding">
        <?= Html::a(Yii::t('course', 'Academic&nbsp;Load'), ['faculty-load'], ['class' => 'btn btn-block btn-back']) ?>
        
       </div>
       <div class="col-xs-2 left-padding">
        <?= Html::a(Yii::t('course', 'Room&nbsp;Wise'), ['room-timetable','id'=>'','t'=>''], ['class' => 'btn btn-block btn-back']) ?>
        
       </div>
       <div class="col-xs-2 left-padding">
        <?= Html::a(Yii::t('course', 'Floor&nbsp;Wise'), ['floorwise-timetable','d'=>'','s'=>'','w'=>''], ['class' => 'btn btn-block btn-back']) ?>
        
       </div>
       
       <div class="col-xs-2 left-padding">
        <?= Html::a(Yii::t('course', 'Online'), ['online-timetable','t'=>''], ['class' => 'btn btn-block btn-back']) ?>
        
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="sectionhousesubjectteacher-index">
         


<?php
include($_SERVER['DOCUMENT_ROOT'].'/config/inc_lu_de.php');
$conn = @mysqli_connect($hostname, $username, $password) or die ('Error connecting to mysql');

if (!$conn)
  {
  die('Could not connect: ' . mysqli_error());
 
  }
mysqli_select_db($conn,$database);

if($c=='' or $b=='' or $sem=='' or $st=='' or $s=='')
{
echo "<table class ='table-bordered table table-striped'><tr><th class='text-center' colspan='3'><center><h4>OFFLINE CLASS TIMETABLES</h4></center></th></tr>";

$counter=0;
$sqlt="SELECT schedule_date,tt_course_id,tt_batch_id,tt_semester,tt_section_house_type,tt_section_house_id,course_name FROM timetable_master,courses WHERE timetable_master.is_status='0' AND timetable_master.tt_course_id=courses.course_id";

$resultt = mysqli_query($conn,$sqlt);

while($row = mysqli_fetch_array($resultt, MYSQLI_ASSOC))
{
$schedule_date=$row['schedule_date'];    
$tt_course_id=$row['tt_course_id'];
$tt_batch_id=$row['tt_batch_id'];
$tt_semester=$row['tt_semester'];
$tt_section_house_type=$row['tt_section_house_type'];
$tt_section_house_id=$row['tt_section_house_id'];
$course_name=$row['course_name'];


if ($tt_course_id!='' AND $tt_batch_id!='' AND $tt_semester!='' AND $tt_section_house_type!='' AND $tt_section_house_id!='')
{
$counter++;

if ($tt_semester=='1'){$sem="ST";}
else if ($tt_semester=='2'){$sem="ND";}
else if ($tt_semester=='3'){$sem="RD";}
else {$sem="TH";}

if ($tt_section_house_type=='S')
  {
$sqlt1="SELECT section_name FROM section_defined WHERE sid='$tt_section_house_id'";

$resultt1 = mysqli_query($conn,$sqlt1);

while($row1 = mysqli_fetch_array($resultt1, MYSQLI_ASSOC))
{
$section_name=$row1['section_name'];
}
  }
else if ($tt_section_house_type=='H')
  {
$sqlt1="SELECT section_name FROM house_defined WHERE id='$tt_section_house_id'";

$resultt1 = mysqli_query($conn,$sqlt1);

while($row1 = mysqli_fetch_array($resultt1, MYSQLI_ASSOC))
{
$section_name=$row1['section_name'];
}
  }

if($schedule_date==NULL)
{
 echo"<tr><th>$counter.</th><td> <a href=\"index.php?r=academics%2Fmytimetable%2Foffline-timetable&c=$tt_course_id&b=$tt_batch_id&sem=$tt_semester&st=$tt_section_house_type&s=$tt_section_house_id\" target=\"_blank\">$course_name / $section_name ($tt_semester $sem SEM)</a></td><th></th></tr>";   
}
else
{
 echo"<tr><th>$counter.</th><td> <a href=\"index.php?r=academics%2Fmytimetable%2Foffline-timetable&c=$tt_course_id&b=$tt_batch_id&sem=$tt_semester&st=$tt_section_house_type&s=$tt_section_house_id\" target=\"_blank\">$course_name / $section_name ($tt_semester $sem SEM)</a></td><th><a href=\"index.php?r=academics%2Fmytimetable%2Foffline-timetable-scheduled&c=$tt_course_id&b=$tt_batch_id&sem=$tt_semester&st=$tt_section_house_type&s=$tt_section_house_id\" target=\"_blank\">New Time Table available w.e.f ".date("d-m-Y", strtotime($schedule_date))."</a> </th></tr>";   
}

}


unset($section_name);
unset($sem);
unset($tt_course_id);
unset($tt_batch_id);
unset($tt_semester);
unset($tt_section_house_type);
unset($tt_section_house_id);
unset($course_name);
unset($schedule_date);
}



if (!mysqli_query($conn,$sqlt))
  {
  die('Bad Error: ' . mysqli_error());
  }



echo "</table>";
}
else
{
  $sqlt1="SELECT tt_id,starttime,endtime,lunch_time_start,lunch_time_end,hobby_day,hobby_time_start,hobby_time_end FROM timetable_master WHERE tt_course_id='$c' AND tt_batch_id='$b' AND tt_semester='$sem' AND tt_section_house_type='$st' AND tt_section_house_id='$s' AND is_status='0'";

$resultt1 = mysqli_query($conn,$sqlt1);

while($row1 = mysqli_fetch_array($resultt1, MYSQLI_ASSOC))
{
$tt_id=$row1['tt_id'];
$starttime=$row1['starttime'];
$endtime=$row1['endtime'];
$lunch_time_start=$row1['lunch_time_start'];
$lunch_time_end=$row1['lunch_time_end'];
$hobby_day=$row1['hobby_day'];
$hobby_time_start=$row1['hobby_time_start'];
$hobby_time_end=$row1['hobby_time_end'];
}
if ($tt_id=='')
  {
echo "<font color='red'><b>No Such Timetable Exist!</b></font>";
  }
else
  {
   ###########
  

if ($c!='' && $b!='' && $sem!='' && $st!='' && $s!='')
{
?>
<div class="col-xs-12">

      <div class="col-lg-12 col-sm-12 col-xs-12 no-padding" style="padding-top: 0px !important;padding-bottom: 2px !important;">
     <div class="col-xs-10 left-padding">
         </div>
     <div class="col-xs-2 left-padding">

</div></div></div>
<?php
$sqlt1="SELECT tt_id,starttime,endtime,lunch_time_start,lunch_time_end,hobby_day,hobby_time_start,hobby_time_end,break_time_start_1,break_time_start_2,break_time_start_3,break_time_start_4,break_time_start_5,break_time_start_6 FROM timetable_master WHERE tt_course_id='$c' AND tt_batch_id='$b' AND tt_semester='$sem' AND tt_section_house_type='$st' AND tt_section_house_id='$s' AND is_status='0'";

$resultt1 = mysqli_query($conn,$sqlt1);

while($row1 = mysqli_fetch_array($resultt1, MYSQLI_ASSOC))
{
$tt_id=$row1['tt_id'];
$starttime=$row1['starttime'];
$endtime=$row1['endtime'];
$lunch_time_start=$row1['lunch_time_start'];
$lunch_time_end=$row1['lunch_time_end'];
$hobby_day=$row1['hobby_day'];
$hobby_time_start=$row1['hobby_time_start'];
$hobby_time_end=$row1['hobby_time_end'];

$break_time_start_1=$row1['break_time_start_1'];
$break_time_start_2=$row1['break_time_start_2'];
$break_time_start_3=$row1['break_time_start_3'];
$break_time_start_4=$row1['break_time_start_4'];
$break_time_start_5=$row1['break_time_start_5'];
$break_time_start_6=$row1['break_time_start_6'];
}


if ($tt_id=='')
  {
echo "<font color='red'><b>No Such Timetable Exists!</b></font>";
  }
else
  {

$sqlt1x="SELECT batch_name FROM batches WHERE batch_id='$b'";

$resultt1x = mysqli_query($conn,$sqlt1x);

while($row1x = mysqli_fetch_array($resultt1x, MYSQLI_ASSOC))
{
$batch_name=$row1x['batch_name'];
}

if ($sem=='1'){$postfix="ST";}
if ($sem=='2'){$postfix="ND";}
if ($sem=='3'){$postfix="RD";}
else {$postfix="TH";}

if($st=='S'){
  $sqlt1xx="SELECT section_name FROM section_defined WHERE sid='$s'";

$resultt1xx = mysqli_query($conn,$sqlt1xx);

while($row1xx = mysqli_fetch_array($resultt1xx, MYSQLI_ASSOC))
{
$section_name=$row1xx['section_name'];
}
}
else if($st=='H'){
$sqlt1xx="SELECT section_name FROM house_defined WHERE id='$s'";

$resultt1xx = mysqli_query($conn,$sqlt1xx);

while($row1xx = mysqli_fetch_array($resultt1xx, MYSQLI_ASSOC))
{
$section_name=$row1xx['section_name'];
}
}
?>


<style type="text/css">
table.gridtable {
  font-family: verdana,arial,sans-serif;
  font-size:11px;
  color:#333333;
  border-width: 1px;
  border-color: #666666;
  border-collapse: collapse;
}
table.gridtable th {
  border-width: 1px;
  padding: 8px;
  border-style: solid;
  border-color: #666666;
  background-color: #dedede;
}
table.gridtable td {
  border-width: 1px;
  padding: 8px;
  border-style: solid;
  border-color: #666666;
  background-color: #ffffff;
}
.hidden{
    display:none;
}
hr{
    border: 0;
    border-bottom: 1px dashed #ccc;
    background-image: linear-gradient(to right, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0));
}
.rcorners1 {
  border-radius: 25px;
  background: #EEF7F0;
  padding: 0px;
  
}
</style>



<table id="tbl" class="gridtable">

   <thead>
   <tr><td colspan="7"><h4><center><?php echo "$batch_name/$sem $postfix SEM/$section_name";?></center></h4></td></tr>
        <tr>
            <th>Time</th>
      
            <th>Monday</th>
            <th>Tuesday</th>
            <th>Wednesday</th>
            <th>Thursday</th>
            <th>Friday</th>
            <th>Sataurday</th>
        </tr>
    </thead>
    <tbody>
<?php

$totalcells=((strtotime($endtime)-strtotime($starttime))/60)/30;
if ($totalcells>=1)
    {
for ($i=1;$i<=$totalcells;$i++)
      {
    if ($i=='1')
        {
$classtimefrom=$starttime;

$minustendays1 = new DateTime("$classtimefrom");
$minustendays1->modify("+30 minutes");
$minustendays1= $minustendays1->format("h:i A");

$classtimeto=$minustendays1;
        }
        else
        {
$classtimefrom=$classtimeto;
$minustendays1 = new DateTime("$classtimefrom");
$minustendays1->modify("+30 minutes");
$minustendays1= $minustendays1->format("h:i A");
$classtimeto=$minustendays1;
        }
#####




######
######
$disp_from_t="";
$disp_to_t="";
$disp_from_t=$classtimefrom;
$disp_to_t=$classtimeto;




if($c==3 && $b==43 && $sem==4 && $st==S && $s==16)
{
if($disp_to_t=='12:45 PM'){$disp_to_t='12:30 PM';}   
if($disp_from_t=='12:45 PM'){$disp_from_t='12:30 PM';}  
if($disp_to_t=='01:15 PM'){$disp_to_t='01:00 PM';}   
if($disp_from_t=='01:15 PM'){$disp_from_t='01:00 PM';} 

if($disp_to_t=='01:45 PM'){$disp_to_t='01:30 PM';}   
if($disp_from_t=='01:45 PM'){$disp_from_t='01:30 PM';}  
if($disp_to_t=='02:15 PM'){$disp_to_t='02:00 PM';}   
if($disp_from_t=='02:15 PM'){$disp_from_t='02:00 PM';} 
if($disp_to_t=='02:45 PM'){$disp_to_t='02:30 PM';}  

if($disp_from_t=='02:45 PM'){$disp_from_t='';} 
if($disp_to_t=='03:15 PM'){$disp_to_t='';}  
}
if($disp_from_t=='')
{
echo "<tr>
            <th></th>
      
            <td>";
} 
else
{
echo "<tr>
            <th>$disp_from_t - $disp_to_t</th>
      
            <td>";    
}
unset($disp_from_t);
unset($disp_to_t);   
$ek="0";
$pri=0;

if(isset($break_time_start_1)){
  $endTime = strtotime("+15 minutes", strtotime($break_time_start_1));
    $endTime=date('h:i A', $endTime);
}
    
  if($classtimefrom==$break_time_start_1)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_1 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
$sqlt1xxyz="SELECT distinct subject_tt,student_group,room_no FROM tablesheet_public WHERE tt_day='1' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' GROUP BY subject_tt,student_group,room_no";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
if($room_noz=='303'){$pri++;}
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;


$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }

$sqlt1xxyzsublu="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsublu = mysqli_query($conn,$sqlt1xxyzsublu);

while($row1xxyzsublu = mysqli_fetch_array($resultt1xxyzsublu, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsublu['room_type'];
        }

if($room_type=='Lab')
{
 echo "<font color='purple'>";   
}

if ($ek=='1'){echo"$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
unset($subject_alias);
$do="0";
  #


$sqlt1xxy="SELECT faculty_namett,emp_title,emp_first_name,emp_middle_name,emp_last_name,emp_email_id,emp_master_user_id FROM tablesheet_public,emp_info,emp_master WHERE tt_day='1' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND subject_tt='$subject_ttz' AND student_group='$student_groupz' AND room_no='$room_noz' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' AND tablesheet_public.faculty_namett=emp_master.emp_master_user_id AND emp_master.emp_master_id=emp_info.emp_info_emp_master_id";

$resultt1xxy = mysqli_query($conn,$sqlt1xxy);

while($row1xxy = mysqli_fetch_array($resultt1xxy, MYSQLI_ASSOC))
{

$faculty_namett=$row1xxy['faculty_namett'];
$emp_title=$row1xxy['emp_title'];
$emp_first_name=$row1xxy['emp_first_name'];
$emp_middle_name=$row1xxy['emp_middle_name'];
$emp_last_name=$row1xxy['emp_last_name'];
$emp_email_id=$row1xxy['emp_email_id'];
$emp_master_user_id=$row1xxy['emp_master_user_id'];
if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if ($faculty_namett!=''){
  $do++;
  if ($do=='1'){
      	if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	   
      	    echo Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",1,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
      	else
      	      echo"$emp_first_name $emp_middle_name $emp_last_name";}
else {
    
    if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	    echo "<br>".Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",1,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
     else 	
    echo",$emp_first_name $emp_middle_name $emp_last_name";}


}
unset($emp_master_user_id);
unset($emp_email_id);
unset($faculty_namett);
unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);

}
if($room_type=='Lab')
{
 echo "</font>";   
}
unset($room_type);
//if($classtimeto==$endTime)
 // {
//echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_1 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
 // }
  //unset($endTime);
  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);

        }


if ($ek=='0'){if($pri==1){echo "<font color='red'><b>LIBRARY</b></font>";}
else
echo "<font color=\"maroon\"><b><i>LUNCH</i></b></font>";}
echo "</td>
            <td>";
      $ek="0";
      $pri=0;
      if(isset($break_time_start_2))
      {
  $endTime = strtotime("+15 minutes", strtotime($break_time_start_2));
    $endTime=date('h:i A', $endTime);
      }
  if($classtimefrom==$break_time_start_2)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_2 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }

$sqlt1xxyz="SELECT distinct subject_tt,student_group,room_no FROM tablesheet_public WHERE tt_day='2' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' GROUP BY subject_tt,student_group,room_no";

  
$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
if($room_noz==303){$pri++;}
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
        $sqlt1xxyzsublu="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsublu = mysqli_query($conn,$sqlt1xxyzsublu);

while($row1xxyzsublu = mysqli_fetch_array($resultt1xxyzsublu, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsublu['room_type'];
        }

if($room_type=='Lab')
{
 echo "<font color='purple'>";   
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
unset($subject_alias);
$do="0";
  #
  
  

$sqlt1xxy="SELECT faculty_namett,emp_title,emp_first_name,emp_middle_name,emp_last_name,emp_email_id,emp_master_user_id FROM tablesheet_public,emp_info,emp_master WHERE tt_day='2' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND subject_tt='$subject_ttz' AND student_group='$student_groupz' AND room_no='$room_noz' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' AND tablesheet_public.faculty_namett=emp_master.emp_master_user_id AND emp_master.emp_master_id=emp_info.emp_info_emp_master_id";

$resultt1xxy = mysqli_query($conn,$sqlt1xxy);

while($row1xxy = mysqli_fetch_array($resultt1xxy, MYSQLI_ASSOC))
{

$faculty_namett=$row1xxy['faculty_namett'];
$emp_title=$row1xxy['emp_title'];
$emp_first_name=$row1xxy['emp_first_name'];
$emp_middle_name=$row1xxy['emp_middle_name'];
$emp_last_name=$row1xxy['emp_last_name'];
$emp_email_id=$row1xxy['emp_email_id'];
$emp_master_user_id=$row1xxy['emp_master_user_id'];
if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if ($faculty_namett!=''){
  $do++;
  if ($do=='1'){
      if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	    echo Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",2,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
      else
      echo"$emp_first_name $emp_middle_name $emp_last_name";}
else {
    if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	    echo "<br>".Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",2,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
      	else
    echo",$emp_first_name $emp_middle_name $emp_last_name";}
}
unset($emp_master_user_id);
unset($emp_email_id);
unset($faculty_namett);
unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);

}
if($room_type=='Lab')
{
 echo "</font>";   
}
unset($room_type);
//if($classtimeto==$endTime)
  //{
//echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_2 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
 // }
  //unset($endTime);
  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);

        }
      if ($ek=='0'){if($pri==1){echo "<font color='red'><b>LIBRARY</b></font>";}
else
echo "<font color=\"maroon\"><b><i>LUNCH</i></b></font>";}
      echo"</td>
            <td>";
      $ek="0";
      $pri=0;
      if(isset($break_time_start_3)){
    $endTime = strtotime("+15 minutes", strtotime($break_time_start_3));
    $endTime=date('h:i A', $endTime);
      }
  if($classtimefrom==$break_time_start_3)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_3 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
$sqlt1xxyz="SELECT distinct subject_tt,student_group,room_no FROM tablesheet_public WHERE tt_day='3' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' GROUP BY subject_tt,student_group,room_no";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
if($room_noz=='303'){$pri++;}
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
        $sqlt1xxyzsublu="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsublu = mysqli_query($conn,$sqlt1xxyzsublu);

while($row1xxyzsublu = mysqli_fetch_array($resultt1xxyzsublu, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsublu['room_type'];
        }

if($room_type=='Lab')
{
 echo "<font color='purple'>";   
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
unset($subject_alias);
$do="0";
  #


$sqlt1xxy="SELECT faculty_namett,emp_title,emp_first_name,emp_middle_name,emp_last_name,emp_email_id,emp_master_user_id FROM tablesheet_public,emp_info,emp_master WHERE tt_day='3' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND subject_tt='$subject_ttz' AND student_group='$student_groupz' AND room_no='$room_noz' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' AND tablesheet_public.faculty_namett=emp_master.emp_master_user_id AND emp_master.emp_master_id=emp_info.emp_info_emp_master_id";

$resultt1xxy = mysqli_query($conn,$sqlt1xxy);

while($row1xxy = mysqli_fetch_array($resultt1xxy, MYSQLI_ASSOC))
{

$faculty_namett=$row1xxy['faculty_namett'];
$emp_title=$row1xxy['emp_title'];
$emp_first_name=$row1xxy['emp_first_name'];
$emp_middle_name=$row1xxy['emp_middle_name'];
$emp_last_name=$row1xxy['emp_last_name'];
$emp_email_id=$row1xxy['emp_email_id'];
$emp_master_user_id=$row1xxy['emp_master_user_id'];
if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if ($faculty_namett!=''){
  $do++;
  if ($do=='1'){
      if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	    echo Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",3,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
      	else
      echo"$emp_first_name $emp_middle_name $emp_last_name";}
else {
    if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	   echo "<br>".Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",3,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
      	else
    echo",$emp_first_name $emp_middle_name $emp_last_name";}
}
unset($emp_master_user_id);
unset($emp_email_id);
unset($faculty_namett);
unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);

}
if($room_type=='Lab')
{
 echo "</font>";   
}
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_3 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);

        }
        if ($ek=='0'){if($pri==1){echo "<font color='red'><b>LIBRARY</b></font>";}
else
echo "<font color=\"maroon\"><b><i>LUNCH</i></b></font>";}
echo"</td>
            <td>";
    $ek="0";
    $pri=0;
    if(isset($break_time_start_4))
    {
  $endTime = strtotime("+15 minutes", strtotime($break_time_start_4));
    $endTime=date('h:i A', $endTime);
    }
  if($classtimefrom==$break_time_start_4)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_4 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
$sqlt1xxyz="SELECT distinct subject_tt,student_group,room_no FROM tablesheet_public WHERE tt_day='4' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' GROUP BY subject_tt,student_group,room_no";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
if($room_noz=='303'){$pri++;}
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
        $sqlt1xxyzsublu="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsublu = mysqli_query($conn,$sqlt1xxyzsublu);

while($row1xxyzsublu = mysqli_fetch_array($resultt1xxyzsublu, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsublu['room_type'];
        }

if($room_type=='Lab')
{
 echo "<font color='purple'>";   
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";
    
    if($b==24 && $sem==6){
        echo "Room No. & Schedule of EET: <a href=\"https://bit.ly/3boWcV1\" target=\"_blank\">Click Here</a><br>";
    }
}
else {echo"<hr>$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
unset($subject_alias);
$do="0";
  #
  

$sqlt1xxy="SELECT faculty_namett,emp_title,emp_first_name,emp_middle_name,emp_last_name,emp_email_id,emp_master_user_id FROM tablesheet_public,emp_info,emp_master WHERE tt_day='4' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND subject_tt='$subject_ttz' AND student_group='$student_groupz' AND room_no='$room_noz' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' AND tablesheet_public.faculty_namett=emp_master.emp_master_user_id AND emp_master.emp_master_id=emp_info.emp_info_emp_master_id";

$resultt1xxy = mysqli_query($conn,$sqlt1xxy);

while($row1xxy = mysqli_fetch_array($resultt1xxy, MYSQLI_ASSOC))
{

$faculty_namett=$row1xxy['faculty_namett'];
$emp_title=$row1xxy['emp_title'];
$emp_first_name=$row1xxy['emp_first_name'];
$emp_middle_name=$row1xxy['emp_middle_name'];
$emp_last_name=$row1xxy['emp_last_name'];
$emp_email_id=$row1xxy['emp_email_id'];
$emp_master_user_id=$row1xxy['emp_master_user_id'];
if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if ($faculty_namett!=''){
  $do++;
  if ($do=='1'){
      if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	    echo Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",4,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
      	else
      echo"$emp_first_name $emp_middle_name $emp_last_name";}
else {
    if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	    echo "<br>".Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",4,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
      	else
    echo",$emp_first_name $emp_middle_name $emp_last_name";}
}
unset($emp_master_user_id);
unset($emp_email_id);
unset($faculty_namett);
unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);

}
if($room_type=='Lab')
{
 echo "</font>";   
}
unset($room_type);
if(isset($endTime) AND$classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_4 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);

        }
                
                
                 if($c=='6' OR $c=='2')
                {
                  if ($ek=='0' AND ($classtimefrom!='01:30 PM' AND $classtimefrom!='02:00 PM' AND $classtimefrom!='02:30 PM' AND $classtimefrom!='01:00 PM')){
                      if($pri==1)
                  {echo "<font color=\"red\"><b><i>LIBRARY</i></b></font>";
                      }
                      else
                      echo "<font color=\"maroon\"><b><i>LUNCH</i></b></font>";
                  }
        if ($ek=='0' AND ($classtimefrom=='01:30 PM' OR $classtimefrom=='02:00 PM' OR $classtimefrom=='02:30 PM' OR $classtimefrom=='01:00 PM'))
        {
            if($pri==1)
                  {echo "<font color=\"red\"><b><i>LIBRARY</i></b></font>";
                      }
                      else
          echo "<center><font color=\"blue\"><b><i>HOBBY CLUB</i></b></font></center>";
        }  
                }
                else
                {
                 if ($ek=='0' AND ($classtimefrom!='04:00 PM' AND $classtimefrom!='04:30 PM' AND $classtimefrom!='03:00 PM' AND $classtimefrom!='03:30 PM')){
                     if($pri==1)
                  {echo "<font color=\"red\"><b><i>LIBRARY</i></b></font>";
                      }
                      else
                     echo "<font color=\"maroon\"><b><i>LUNCH</i></b></font>";}
        if ($ek=='0' AND ($classtimefrom=='04:00 PM' OR $classtimefrom=='04:30 PM' OR $classtimefrom=='03:00 PM' OR $classtimefrom=='03:30 PM'))
        {
            if($pri==1)
                  {echo "<font color=\"red\"><b><i>LIBRARY</i></b></font>";
                      }
                      else
          echo "<center><font color=\"blue\"><b><i>HOBBY CLUB</i></b></font></center>";
        }   
                }
        
      echo"</td>
            <td>";
      $ek="0";
      $pri=0;
      if(isset($break_time_start_5))
      {
  $endTime = strtotime("+15 minutes", strtotime($break_time_start_5));
    $endTime=date('h:i A', $endTime);
      }
  if($classtimefrom==$break_time_start_5)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_5 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
$sqlt1xxyz="SELECT distinct subject_tt,student_group,room_no FROM tablesheet_public WHERE tt_day='5' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' GROUP BY subject_tt,student_group,room_no";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
if($room_noz=='303'){$pri++;}
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
        $sqlt1xxyzsublu="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsublu = mysqli_query($conn,$sqlt1xxyzsublu);

while($row1xxyzsublu = mysqli_fetch_array($resultt1xxyzsublu, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsublu['room_type'];
        }

if($room_type=='Lab')
{
 echo "<font color='purple'>";   
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
unset($subject_alias);
$do="0";
  #
  

$sqlt1xxy="SELECT faculty_namett,emp_title,emp_first_name,emp_middle_name,emp_last_name,emp_email_id,emp_master_user_id FROM tablesheet_public,emp_info,emp_master WHERE tt_day='5' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND subject_tt='$subject_ttz' AND student_group='$student_groupz' AND room_no='$room_noz' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' AND tablesheet_public.faculty_namett=emp_master.emp_master_user_id AND emp_master.emp_master_id=emp_info.emp_info_emp_master_id";

$resultt1xxy = mysqli_query($conn,$sqlt1xxy);

while($row1xxy = mysqli_fetch_array($resultt1xxy, MYSQLI_ASSOC))
{

$faculty_namett=$row1xxy['faculty_namett'];
$emp_title=$row1xxy['emp_title'];
$emp_first_name=$row1xxy['emp_first_name'];
$emp_middle_name=$row1xxy['emp_middle_name'];
$emp_last_name=$row1xxy['emp_last_name'];
$emp_email_id=$row1xxy['emp_email_id'];
$emp_master_user_id=$row1xxy['emp_master_user_id'];
if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if ($faculty_namett!=''){
  $do++;
  if ($do=='1'){
      if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	    echo Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",5,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
      	else
      echo"$emp_first_name $emp_middle_name $emp_last_name";}
else {
    if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	    echo "<br>".Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",5,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
      	else
      	echo",$emp_first_name $emp_middle_name $emp_last_name";}
}
unset($emp_email_id);
unset($faculty_namett);
unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);
unset($emp_master_user_id);

}
if($room_type=='Lab')
{
 echo "</font>";   
}
unset($room_type);
//if($classtimeto==$endTime)
  //{
//echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_5 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
 // }
  //unset($endTime);
  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);

        }
        if ($ek=='0'){if($pri==1){echo "<font color='red'><b>LIBRARY</b></font>";}
else
echo "<font color=\"maroon\"><b><i>LUNCH</i></b></font>";}
        echo"</td>
            <td>";
      $ek="0";
      $pri=0;
      if(isset($break_time_start_6))
      {
  $endTime = strtotime("+15 minutes", strtotime($break_time_start_6));
    $endTime=date('h:i A', $endTime);
      }
  if($classtimefrom==$break_time_start_6)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_6 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
$sqlt1xxyz="SELECT distinct subject_tt,student_group,room_no FROM tablesheet_public WHERE tt_day='6' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' GROUP BY subject_tt,student_group,room_no";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
if($room_noz=='303'){$pri++;}
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
        $sqlt1xxyzsublu="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsublu = mysqli_query($conn,$sqlt1xxyzsublu);

while($row1xxyzsublu = mysqli_fetch_array($resultt1xxyzsublu, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsublu['room_type'];
        }

if($room_type=='Lab')
{
 echo "<font color='purple'>";   
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br>Room&nbsp;No.-$room_noz<br>";}
unset($subject_alias);
$do="0";
  #
  

$sqlt1xxy="SELECT faculty_namett,emp_title,emp_first_name,emp_middle_name,emp_last_name,emp_email_id,emp_master_user_id FROM tablesheet_public,emp_info,emp_master WHERE tt_day='6' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND subject_tt='$subject_ttz' AND student_group='$student_groupz' AND room_no='$room_noz' AND course_tt='$c' AND batch_tt='$b' AND semester_tt='$sem' AND sectionhousetype_tt='$st' AND sectionhousename_tt='$s' AND tablesheet_public.faculty_namett=emp_master.emp_master_user_id AND emp_master.emp_master_id=emp_info.emp_info_emp_master_id";

$resultt1xxy = mysqli_query($conn,$sqlt1xxy);

while($row1xxy = mysqli_fetch_array($resultt1xxy, MYSQLI_ASSOC))
{

$faculty_namett=$row1xxy['faculty_namett'];
$emp_title=$row1xxy['emp_title'];
$emp_first_name=$row1xxy['emp_first_name'];
$emp_middle_name=$row1xxy['emp_middle_name'];
$emp_last_name=$row1xxy['emp_last_name'];
$emp_email_id=$row1xxy['emp_email_id'];
$emp_master_user_id=$row1xxy['emp_master_user_id'];
if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if ($faculty_namett!=''){
  $do++;
  if ($do=='1'){
      if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	    echo Html::a('<i class="fa fa-envelope" style="font-size:16px;color:green"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",6,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	   
      	     
      	}
      	else
      	      echo"$emp_first_name $emp_middle_name $emp_last_name";}
else {
    if(Yii::$app->user->can('/academics/irregularity/index'))
      	{
      	    echo "<br>".Html::a('<i class="fa fa-envelope" style="font-size:16px;color:red"></i> '.Yii::t('stu', $emp_first_name.' '.$emp_middle_name.' '.$emp_last_name), '#', ['onclick' => "updateGuard(event,".$c.",".$b.",".$sem.",'".$st."',".$s.",6,'".$emp_email_id."','".$emp_master_user_id."');return false;"]);
      	     
      	}
      	else
    echo",$emp_first_name $emp_middle_name $emp_last_name";}
}
unset($emp_master_user_id);
unset($emp_email_id);
unset($faculty_namett);
unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);

}
if($room_type=='Lab')
{
 echo "</font>";   
}
unset($room_type);
//if($classtimeto==$endTime)
  //{
//echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_6 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
 // }
  //unset($endTime);
  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);

        }
        if ($ek=='0'){if($pri==1){echo "<font color='red'><b>LIBRARY</b></font>";}
else
echo "<font color=\"maroon\"><b><i>LUNCH</i></b></font>";}
      echo"</td>
        </tr>";
      
      }

    }
?>
  </tbody>
  </table>
  <script type="text/javascript">
        function MergeCommonRows(table) {
    var firstColumnBrakes = [];
    // iterate through the columns instead of passing each column as function parameter:
    for(var i=1; i<=table.find('th').length; i++){
        var previous = null, cellToExtend = null, rowspan = 1;
        table.find("td:nth-child(" + i + ")").each(function(index, e){
            var jthis = $(this), content = jthis.text();
            // check if current row "break" exist in the array. If not, then extend rowspan:
            if (previous == content && content !== "" && $.inArray(index, firstColumnBrakes) === -1) {
                // hide the row instead of remove(), so the DOM index won't "move" inside loop.
                jthis.addClass('hidden');
                cellToExtend.attr("rowspan", (rowspan = rowspan+1));
            }else{
                // store row breaks only for the first column:
                if(i === 1) firstColumnBrakes.push(index);
                rowspan = 1;
                previous = content;
                cellToExtend = jthis;
            }
        });
    }
    // now remove hidden td's (or leave them hidden if you wish):
    $('td.hidden').remove();
}

$( window ).load(function() {
MergeCommonRows($('#tbl'));
});


// Get the cell and row range of a particular cell
function getCellRange(cell) {
  var colRange = cell.cellIndex + '-' + (cell.cellIndex + cell.colSpan - 1);
  var row = cell.parentNode;
  var rowRange = row.rowIndex + '-' + (row.rowIndex + cell.rowSpan - 1);
  return [colRange, rowRange];
}

// Helper functions
function upTo(el, tagName) {
  tagName = tagName.toLowerCase();
  while (el && el.nodeName.toLowerCase() != tagName) {
    el = el.parentNode;
  }
  return el || null;
}

// Call getCellRange from an event
function showCellRange(e) {
  var target = e.target || e.srcElement;
  var cell = upTo(target, 'td');
  return cell? getCellRange(cell): null;
}
    </script>
  

<?php
	yii\bootstrap\Modal::begin([
		'id' => 'guardModal',
		'header' => "<h3>Send Observation Message to Employees</h3>",
	]);
 	yii\bootstrap\Modal::end(); 
?>
<script>
/***
  * Start Update Gardian Jquery
***/
function updateGuard(e,c,b,sem,st,s,d,mail,uid) {
    var target = e.target || e.srcElement;
    var cell = upTo(target, 'td');
    var q = getCellRange(cell);
   
	$.ajax({
	  type:'POST',
	  url:'<?= Url::toRoute(["mytimetable/sendemail"]) ?>',
	  data: {
        'c': c, 'b': b, 'sem': sem, 'st': st, 's':s, 'd': d, 'mail': mail, 'uid':uid, 'q': q
      },
	  success: function(data)
		   {
		       $(".modal-content").addClass("row");
		       $('.modal-body').html(data);
		       $('#guardModal').modal();

		   }
	});
}
</script>

<?php
  }




}
else
{
echo "<font color='red'><b>No Such Timetable Exists!</b></font>";
}
   ###########
  }
}
mysqli_close($conn);
  ?>  
       
       </div>
     </div>
  </div>
</div>
