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

$this->title = Yii::t('academics', 'Semester and Floor Wise Class Timetable (Floor Manager View)');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">

      <div class="col-lg-12 col-sm-12 col-xs-12 no-padding" style="padding-top: 20px !important;">
     
     <div class="col-xs-2 left-padding">
        <?= Html::a(Yii::t('course', 'Offline'), ['offline-timetable','c'=>'','b'=>'','sem'=>'','st'=>'','s'=>''], ['class' => 'btn btn-block btn-back']) ?>
        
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
        <?= Html::a(Yii::t('course', 'Floor&nbsp;Wise'), ['floorwise-timetable','d'=>'','s'=>'','w'=>''], ['class' => 'btn btn-block btn-warning']) ?>
        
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

if($d=='' or $s=='' or $w=='')
{
echo "<table class ='table-bordered table table-striped'><tr><th class='text-center' colspan='9'><center><h4>SEMESTER/FLOOR WISE TIMETABLES</h4></center></th></tr>";
?>
<tr><th>Monday</th><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=1&s=1&w=1" target="_blank">1st Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=1&s=2&w=1" target="_blank">2nd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=1&s=3&w=1" target="_blank">3rd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=1&s=4&w=1" target="_blank">4th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=1&s=5&w=1" target="_blank">5th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=1&s=6&w=1" target="_blank">6th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=1&s=7&w=1" target="_blank">7th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=1&s=8&w=1" target="_blank">8th Sem</a></td></tr>

  <tr><th>Tuesday</th><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=2&s=1&w=2" target="_blank">1st Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=2&s=2&w=2" target="_blank">2nd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=2&s=3&w=2" target="_blank">3rd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=2&s=4&w=2" target="_blank">4th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=2&s=5&w=2" target="_blank">5th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=2&s=6&w=2" target="_blank">6th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=2&s=7&w=2" target="_blank">7th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=2&s=8&w=2" target="_blank">8th Sem</a></td></tr>

  <tr><th>Wednesday</th><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=3&s=1&w=3" target="_blank">1st Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=3&s=2&w=3" target="_blank">2nd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=3&s=3&w=3" target="_blank">3rd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=3&s=4&w=3" target="_blank">4th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=3&s=5&w=3" target="_blank">5th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=3&s=6&w=3" target="_blank">6th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=3&s=7&w=3" target="_blank">7th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=3&s=8&w=3" target="_blank">8th Sem</a></td></tr>

  <tr><th>Thursday</th><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=4&s=1&w=4" target="_blank">1st Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=4&s=2&w=4" target="_blank">2nd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=4&s=3&w=4" target="_blank">3rd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=4&s=4&w=4" target="_blank">4th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=4&s=5&w=4" target="_blank">5th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=4&s=6&w=4" target="_blank">6th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=4&s=7&w=4" target="_blank">7th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=4&s=8&w=4" target="_blank">8th Sem</a></td></tr>

  <tr><th>Friday</th><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=5&s=1&w=5" target="_blank">1st Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=5&s=2&w=5" target="_blank">2nd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=5&s=3&w=5" target="_blank">3rd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=5&s=4&w=5" target="_blank">4th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=5&s=5&w=5" target="_blank">5th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=5&s=6&w=5" target="_blank">6th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=5&s=7&w=5" target="_blank">7th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=5&s=8&w=5" target="_blank">8th Sem</a></td></tr>

  <tr><th>Saturday</th><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=6&s=1&w=6" target="_blank">1st Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=6&s=2&w=6" target="_blank">2nd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=6&s=3&w=6" target="_blank">3rd Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=6&s=4&w=6" target="_blank">4th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=6&s=5&w=6" target="_blank">5th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=6&s=6&w=6" target="_blank">6th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=6&s=7&w=6" target="_blank">7th Sem</a></td><td><a href="index.php?r=academics%2Fmytimetable%2Ffloorwise-timetable&d=6&s=8&w=6" target="_blank">8th Sem</a></td></tr>

<?php

echo "</table>";
}
else
{
    ?>
    
<style type="text/css">
table.gridtable {
  font-family: verdana,arial,sans-serif;
  font-size:10px;
  color:#333333;
  border-width: 1px;
  border-color: #666666;
  border-collapse: collapse;
  width:100%;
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


<table align="center" border="1">

<?php
$day=$d;
$sem=$s;
$weekday=$w;
if($day!='' AND $sem!='' AND $weekday!='')
{

  if ($weekday=='1'){$ff="Monday";}
  if ($weekday=='2'){$ff="Tuesday";}
  if ($weekday=='3'){$ff="Wednesday";}
  if ($weekday=='4'){$ff="Thursday";}
  if ($weekday=='5'){$ff="Friday";}
  if ($weekday=='6'){$ff="saturday";}

  if($sem=='1'){$fff="1st Sem"; $oddeven='O';}
    if($sem=='3'){$fff="3rd Sem";$oddeven='O';}
      if($sem=='5'){$fff="5th Sem";$oddeven='O';}
        if($sem=='7'){$fff="7th Sem";$oddeven='O';}
        if($sem=='2'){$fff="2nd Sem";$oddeven='E';}
    if($sem=='4'){$fff="4th Sem";$oddeven='E';}
      if($sem=='6'){$fff="6th Sem";$oddeven='E';}
        if($sem=='8'){$fff="8th Sem";$oddeven='E';}
echo "<center><h4>$ff / $fff</h4></center>";
  echo "<table id=tbl class=\"gridtable\">
   <thead>

        <tr>
            <th>Time</th>
      
            
     ";


$c="0";
$sqlt1z="SELECT tt_course_id,tt_batch_id,tt_section_house_type,tt_section_house_id,break_time_start_1,break_time_start_2,break_time_start_3,break_time_start_4,break_time_start_5,break_time_start_6  FROM timetable_master WHERE tt_semester='$sem' AND is_status='0' AND report_send='0' order by tt_course_id ASC";

$resultt1z = mysqli_query($conn,$sqlt1z);

while($row1z = mysqli_fetch_array($resultt1z, MYSQLI_ASSOC))
{
$tt_course_id=$row1z['tt_course_id'];
$tt_batch_id=$row1z['tt_batch_id'];

$tt_section_house_type=$row1z['tt_section_house_type'];
$tt_section_house_id=$row1z['tt_section_house_id'];
$xbreak_time_start_1=$row1z['break_time_start_1'];
$xbreak_time_start_2=$row1['break_time_start_2'];
$xbreak_time_start_3=$row1['break_time_start_3'];
$xbreak_time_start_4=$row1['break_time_start_4'];
$xbreak_time_start_5=$row1['break_time_start_5'];
$xbreak_time_start_6=$row1['break_time_start_6'];

if ($tt_course_id!=''){
  $allhere[$c++]="$tt_course_id*$tt_batch_id*$tt_section_house_type*$tt_section_house_id*$xbreak_time_start_1*$xbreak_time_start_2*$xbreak_time_start_3*$xbreak_time_start_4*$xbreak_time_start_5*$xbreak_time_start_6";
  if ($tt_section_house_type=='S')
  {
$sqlt1zz="SELECT section_name FROM section_defined WHERE sid='$tt_section_house_id'";

$resultt1zz = mysqli_query($conn,$sqlt1zz);

while($row1zz = mysqli_fetch_array($resultt1zz, MYSQLI_ASSOC))
{
$section_name=$row1zz['section_name'];
}
  }
  if ($tt_section_house_type=='H')
  {
$sqlt1zz="SELECT section_name FROM house_defined WHERE id='$tt_section_house_id'";

$resultt1zz = mysqli_query($conn,$sqlt1zz);

while($row1zz = mysqli_fetch_array($resultt1zz, MYSQLI_ASSOC))
{
$section_name=$row1zz['section_name'];
}
  }
echo "<th>$section_name</th>";
}


unset($tt_course_id);
unset($tt_batch_id);

unset($tt_section_house_type);
unset($tt_section_house_id);

}

echo"   </tr>
    </thead>
    <tbody>";

$start="11:00 AM";
$end="2:00 PM";

$sqlt1="SELECT starttime,endtime FROM timetable_master WHERE is_status='0'";

$resultt1 = mysqli_query($conn,$sqlt1);

while($row1 = mysqli_fetch_array($resultt1, MYSQLI_ASSOC))
{

$starttime=$row1['starttime'];
$endtime=$row1['endtime'];

if (strtotime($endtime)>strtotime($end))
  {
$end=$endtime;
  }
if (strtotime($starttime)<strtotime($start))
  {
$start=$starttime;
  }

}


$totalcells=((strtotime($end)-strtotime($start))/60)/30;
if ($totalcells>=1)
    {
for ($i=1;$i<=$totalcells;$i++)
      {
    if ($i=='1')
        {
$classtimefrom=$start;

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
        echo "<tr>
            <th>$classtimefrom - $classtimeto</th>";
      
if(isset($allhere))
{
    

foreach($allhere as $onethere)
        {
$papaya="";
$vem="0";
$mycbssinfo=explode('*',$onethere);
if($weekday==1)
{
 $endTime = strtotime("+15 minutes", strtotime($mycbssinfo[4]));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$mycbssinfo[4])
  {
$papaya.= "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[4] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }   
}
if($weekday==2)
{
  $endTime = strtotime("+15 minutes", strtotime($mycbssinfo[5]));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$mycbssinfo[5])
  {
$papaya.= "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[5] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }      
}
if($weekday==3)
{
 $endTime = strtotime("+15 minutes", strtotime($mycbssinfo[6]));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$mycbssinfo[6])
  {
$papaya.= "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[6] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }       
}
if($weekday==4)
{
  $endTime = strtotime("+15 minutes", strtotime($mycbssinfo[7]));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$mycbssinfo[7])
  {
$papaya.= "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[7] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }      
}
if($weekday==5)
{
  $endTime = strtotime("+15 minutes", strtotime($mycbssinfo[8]));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$mycbssinfo[8])
  {
$papaya.= "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[8] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }     
}
if($weekday==6)
{
   $endTime = strtotime("+15 minutes", strtotime($mycbssinfo[9]));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$mycbssinfo[9])
  {
$papaya.= "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[9] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }     
}

$sqlt1vcs="SELECT distinct subject_tt,student_group,room_no FROM tablesheet_public WHERE course_tt='$mycbssinfo[0]' AND batch_tt='$mycbssinfo[1]' AND semester_tt='$sem' AND sectionhousetype_tt='$mycbssinfo[2]' AND sectionhousename_tt='$mycbssinfo[3]' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND tt_day='$weekday' AND oddeven='$oddeven' group by subject_tt,student_group,room_no";

$resultt1vcs = mysqli_query($conn,$sqlt1vcs);

while($row1vcs = mysqli_fetch_array($resultt1vcs, MYSQLI_ASSOC))
{

$subject_ttx=$row1vcs['subject_tt'];
$subject_ttg=$row1vcs['student_group'];
$subject_ttr=$row1vcs['room_no'];
if ($subject_ttx!='' AND $subject_ttg!='')
  {
  $vem++;


$sqlt1vcsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttx'";

$resultt1vcsub = mysqli_query($conn,$sqlt1vcsub);

while($row1vcsub = mysqli_fetch_array($resultt1vcsub, MYSQLI_ASSOC))
{
$subject_alias=$row1vcsub['subject_alias'];
}


  if($vem=='1'){$papaya.="$subject_alias($subject_ttg)[$subject_ttr]";}
  else if ($vem>'1'){$papaya.="<hr>$subject_alias($subject_ttg)[$subject_ttr]";}
  unset($subject_alias);
$sqlt1vc="SELECT emp_title,emp_first_name,emp_middle_name,emp_last_name FROM tablesheet_public,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet_public.faculty_namett AND course_tt='$mycbssinfo[0]' AND batch_tt='$mycbssinfo[1]' AND semester_tt='$sem' AND sectionhousetype_tt='$mycbssinfo[2]' AND sectionhousename_tt='$mycbssinfo[3]' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND tt_day='$weekday' AND oddeven='$oddeven' AND student_group='$subject_ttg' AND subject_tt='$subject_ttx' AND room_no='$subject_ttr'";
$resultt1vc = mysqli_query($conn,$sqlt1vc);
while($row1vc = mysqli_fetch_array($resultt1vc, MYSQLI_ASSOC))
{


$emp_title=$row1vc['emp_title'];
$emp_first_name=$row1vc['emp_first_name'];
$emp_middle_name=$row1vc['emp_middle_name'];
$emp_last_name=$row1vc['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
$papaya.="/$emp_first_name";
  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
  }
unset($subject_ttx);
unset($subject_ttg);
unset($subject_ttr);
}

if($weekday==1)
{
    if($classtimeto==$endTime)
  {
$papaya.= "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[4] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
}
if($weekday==2)
{
    if($classtimeto==$endTime)
  {
$papaya.= "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[5] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
}
if($weekday==3)
{
    if($classtimeto==$endTime)
  {
$papaya.= "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[6] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
}
if($weekday==4)
{
    if($classtimeto==$endTime)
  {
$papaya.= "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[7] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
}
if($weekday==5)
{
    if($classtimeto==$endTime)
  {
$papaya.= "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[8] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
}
if($weekday==6)
{
    if($classtimeto==$endTime)
  {
$papaya.= "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$mycbssinfo[9] - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
}


echo "<td>$papaya</td>";
unset($onethere);
unset($mycbssinfo);

        }
}


echo "</tr>";
           
}



    }
    }
?>
</tbody></table>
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
    </script>


    
<?php   
}
mysqli_close($conn);
  ?>  
       
       </div>
     </div>
  </div>
</div>
