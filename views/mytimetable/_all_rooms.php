<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use kartik\editable\Editable;
use app\modules\academics\models\OnlineInfo;
use \aayushmhu\htmltocsv\ExportButton;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Room Wise Class Timetable');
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
        <?= Html::a(Yii::t('course', 'Room&nbsp;Wise'), ['room-timetable','id'=>'','t'=>''], ['class' => 'btn btn-block btn-warning']) ?>
        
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

if($t=='' or $id=='')
{
    ?>
    <div class="col-xs-12">

      <div class="col-lg-12 col-sm-12 col-xs-12 no-padding" style="padding-top: 0px !important;padding-bottom: 2px !important;">
     <div class="col-xs-10 left-padding">
         </div>
     <div class="col-xs-2 left-padding">
<?php
echo ExportButton::widget([
  'tableid'=>'tblx',
  'filename'=>'Room Time Table',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
</div></div></div>
<?php
echo "<table class ='table-bordered table table-striped' id='tblx'><tr><th class='text-center' colspan='4'><center><h4>ROOM WISE CLASS TIMETABLES</h4></center></th></tr><tr><th>Sl.</th><th>Room No.</th><th>No. of Hours Engaged in a Week</th><th>Normal Use of the Room</th></tr>";

$counter=0;
$sqlt="SELECT distinct(room_no) as uniquerooms,room_desc FROM rooms order by room_no asc";

$resultt = mysqli_query($conn,$sqlt);

while($row = mysqli_fetch_array($resultt, MYSQLI_ASSOC))
{
$faculty_name=$row['uniquerooms'];
$room_desc=$row['room_desc'];
if ($faculty_name!='')
{
$counter++;
$ketch="0";

$sqlt1xxyz="SELECT distinct tt_day,timefrom,timeto FROM tablesheet_public WHERE room_no='$faculty_name' GROUP BY tt_day,timefrom,timeto";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$tt_dayzz=$row1xxyz['tt_day'];
$timefromzz=$row1xxyz['timefrom'];
$timetozz=$row1xxyz['timeto'];
if($tt_dayzz!='' AND $timefromzz!='' AND $timetozz!='')
{
 $ketch++;   
}
unset($tt_dayzz);
unset($timefromzz);
unset($timetozz);
}

$ketch=$ketch*30;

$hours = floor($ketch / 60);
$min = $ketch - ($hours * 60);

if($faculty_name==0){$faculty_name_print="<strong>CANTEEN</strong>";}
else if($faculty_name==303){$faculty_name_print="<strong>LIBRARY</strong>";}
else {$faculty_name_print=$faculty_name;}
echo"<tr><th>$counter.</th><td> <a href=\"index.php?r=academics%2Fmytimetable%2Froom-timetable&id=$faculty_name&t=r\" target=\"_blank\">Room No - $faculty_name_print</a></td><td>$hours:$min</td><td>$room_desc</td></tr>";

unset($hours);
unset($min);
unset($ketch);
}
unset($room_desc);
unset($faculty_name);
}



if (!mysqli_query($conn,$sqlt))
  {
  die('Bad Error: ' . mysqli_error());
  }
echo "</table>";
}
else
{
 
$fac_name=$id;
$type=$t;

if($fac_name==0){$faculty_name_print="<strong>CANTEEN</strong>";}
else if($fac_name==303){$faculty_name_print="<strong>LIBRARY</strong>";}
else {$faculty_name_print=$fac_name;}

?>
<html>
<head>
<style type="text/css">
table.gridtable {
  font-family: verdana,arial,sans-serif;
  font-size:11px;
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
</style>
<div class="col-xs-12">

      <div class="col-lg-12 col-sm-12 col-xs-12 no-padding" style="padding-top: 0px !important;padding-bottom: 2px !important;">
     <div class="col-xs-10 left-padding">
         </div>
     <div class="col-xs-2 left-padding">
<?php
echo ExportButton::widget([
  'tableid'=>'tbl',
  'filename'=>'Room Wise Time Table',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
</div></div></div>
<table id=tbl class="gridtable">

   <thead>
   <tr><td colspan="7"><h4><center><?php echo"Room No. $faculty_name_print";?></center></h4></td></tr>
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

if ($type=='r')
{

echo "<tr>
            <th>$classtimefrom - $classtimeto</th>
      
            <td>";
$ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='1' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];

$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }

if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;


$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }

if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b> <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";
  #

  #
          }
          ################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet_public.faculty_namett AND tt_day='1' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################
unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);


        }



echo "</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='2' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];

$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";

          }
          ################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet_public.faculty_namett AND tt_day='2' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################
unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);



        }
      echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='3' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];

$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";
  #


  #
          }
          ################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet_public.faculty_namett AND tt_day='3' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################
unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);



        }
echo"</td>
            <td>";
    $ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='4' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }

if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";
  #

  #
          }
          ################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet_public.faculty_namett AND tt_day='4' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################
unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);



        }
      echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='5' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];

$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";
  #


  #
          }
          ################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet_public.faculty_namett AND tt_day='5' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################
unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);


        }
        echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='6' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }

if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";
  #


  #
          }

################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet_public.faculty_namett AND tt_day='6' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################

unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);



        }
      echo"</td>
        </tr>";

}


if ($type=='')
{

echo "<tr>
            <th>$classtimefrom - $classtimeto</th>
      
            <td>";
$ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='1' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];

$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }

if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;


$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }

if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b> <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";
  #

  #
          }
          ################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet.faculty_namett AND tt_day='1' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################
unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);


        }



echo "</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='2' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];

$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";

          }
          ################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet.faculty_namett AND tt_day='2' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################
unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);



        }
      echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='3' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];

$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";
  #


  #
          }
          ################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet.faculty_namett AND tt_day='3' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################
unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);



        }
echo"</td>
            <td>";
    $ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='4' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }

if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";
  #

  #
          }
          ################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet.faculty_namett AND tt_day='4' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################
unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);



        }
      echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='5' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];

$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";
  #


  #
          }
          ################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet.faculty_namett AND tt_day='5' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################
unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);


        }
        echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT distinct subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='6' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$semester_ttz=$row1xxyz['semester_tt'];
$sectionhousetype_ttz=$row1xxyz['sectionhousetype_tt'];
$sectionhousename_ttz=$row1xxyz['sectionhousename_tt'];

if ($semester_ttz=='1'){$semester_ttz="1ST Sem";}
else if ($semester_ttz=='2'){$semester_ttz="2ND Sem";}
else if ($semester_ttz=='3'){$semester_ttz="3RD Sem";}
else if ($semester_ttz=='4'){$semester_ttz="4TH Sem";}
else if ($semester_ttz=='5'){$semester_ttz="5TH Sem";}
else if ($semester_ttz=='6'){$semester_ttz="6TH Sem";}
else if ($semester_ttz=='7'){$semester_ttz="7TH Sem";}
else if ($semester_ttz=='8'){$semester_ttz="8TH Sem";}
else {$semester_ttz="";}

if($sectionhousetype_ttz=='S' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM section_defined WHERE sid='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }
if($sectionhousetype_ttz=='H' AND $sectionhousename_ttz!='')
          {
$sqlt1xxyzv="SELECT section_name FROM house_defined WHERE id='$sectionhousename_ttz'";


$resultt1xxyzv = mysqli_query($conn,$sqlt1xxyzv);

while($row1xxyzv = mysqli_fetch_array($resultt1xxyzv, MYSQLI_ASSOC))
        {
$section_name=$row1xxyzv['section_name'];
        }
          }

if ($subject_ttz!='' AND $student_groupz!='')
          {
  $ek++;
$sqlt1xxyzsub="SELECT subject_alias FROM subjects WHERE subject_id='$subject_ttz'";


$resultt1xxyzsub = mysqli_query($conn,$sqlt1xxyzsub);

while($row1xxyzsub = mysqli_fetch_array($resultt1xxyzsub, MYSQLI_ASSOC))
        {
$subject_alias=$row1xxyzsub['subject_alias'];
        }
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b>  <br>";}
unset($subject_alias);
$do="0";
  #


  #
          }

################################################################
$papaya="";
$kantrr="0";
$sqlt1vcfff="SELECT distinct emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet,emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=tablesheet.faculty_namett AND tt_day='6' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND room_no='$fac_name' GROUP BY emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_tt,student_group,semester_tt,sectionhousetype_tt,sectionhousename_tt";


$resultt1vcfff = mysqli_query($conn,$sqlt1vcfff);
while($row1vcfff = mysqli_fetch_array($resultt1vcfff, MYSQLI_ASSOC))
{


$emp_title=$row1vcfff['emp_title'];
$emp_first_name=$row1vcfff['emp_first_name'];
$emp_middle_name=$row1vcfff['emp_middle_name'];
$emp_last_name=$row1vcfff['emp_last_name'];


if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name="$emp_first_name $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name="$emp_first_name $emp_last_name";}

if ($emp_first_name!='')
  {
      $kantrr++;
      if($kantrr=='1')
      {
      $papaya.=" ($emp_first_name";    
      }
      else
      {
      $papaya.="/$emp_first_name";    
      }

  }



unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);


}
if($papaya!=''){echo "$papaya)";}

unset($papaya);
################################################################

unset($subject_ttz);
unset($student_groupz);
unset($section_name);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);



        }
      echo"</td>
        </tr>";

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
