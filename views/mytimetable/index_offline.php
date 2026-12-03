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

$this->title = Yii::t('academics', 'My Timetable');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    My Offline Class Timetable</h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     
      
       <div class="col-xs-8 left-padding">
        <?= Html::a(Yii::t('course', 'My Online Class Timetable'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
        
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
$emp_first_name="";
if ($fac_name!='')
{
$sqlt="SELECT emp_title,emp_first_name,emp_middle_name,emp_last_name FROM emp_info,emp_master WHERE emp_info.emp_info_id=emp_master.emp_master_emp_info_id AND emp_master.is_status='0' AND emp_master.emp_master_user_id='$fac_name'";

$resultt = mysqli_query($conn,$sqlt);

while($row = mysqli_fetch_array($resultt, MYSQLI_ASSOC))
{
$emp_title=$row['emp_title'];
$emp_first_name=$row['emp_first_name'];
$emp_middle_name=$row['emp_middle_name'];
$emp_last_name=$row['emp_last_name'];


if ($emp_first_name!='')
{

if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name.=" $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name.=" $emp_last_name";}

}


    }

if (!mysqli_query($conn,$sqlt))
  {
  die('Bad Error: ' . mysqli_error());
  }

  }






if($emp_first_name=='')
{
echo "Data Not Found!";
exit;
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


<table id=tbl class="gridtable">

   <thead>
   <tr><td colspan="7"><h2><center><?php echo"$emp_first_name";?></center></h2></td></tr>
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

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='1' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];

$batch_ttz=$row1xxyz['batch_tt'];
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

if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";
  #

  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);
        }



echo "</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='2' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];

$batch_ttz=$row1xxyz['batch_tt'];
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
if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";

          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);
        }
      echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='3' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
$batch_ttz=$row1xxyz['batch_tt'];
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
if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";
  #


  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);
        }
echo"</td>
            <td>";
    $ek="0";

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='4' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
$batch_ttz=$row1xxyz['batch_tt'];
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
if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";
  #

  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);
        }
      echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='5' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
$batch_ttz=$row1xxyz['batch_tt'];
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
if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";
  #


  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);
        }
        echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet_public WHERE tt_day='6' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
$batch_ttz=$row1xxyz['batch_tt'];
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
if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";
  #


  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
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

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='1' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
$batch_ttz=$row1xxyz['batch_tt'];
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

if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";
  #

  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);
        }



echo "</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='2' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
$batch_ttz=$row1xxyz['batch_tt'];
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
if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";

          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);
        }
      echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='3' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
$batch_ttz=$row1xxyz['batch_tt'];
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
if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";
  #


  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);
        }
echo"</td>
            <td>";
    $ek="0";

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='4' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
$batch_ttz=$row1xxyz['batch_tt'];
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
if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";
  #

  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);
        }
      echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='5' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
$batch_ttz=$row1xxyz['batch_tt'];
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
if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";
  #


  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
unset($semester_ttz);
unset($sectionhousetype_ttz);
unset($sectionhousename_ttz);
        }
        echo"</td>
            <td>";
      $ek="0";

$sqlt1xxyz="SELECT subject_tt,student_group,room_no,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt FROM tablesheet WHERE tt_day='6' AND timefrom='$classtimefrom' AND timeto='$classtimeto' AND faculty_namett='$fac_name'";


$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_ttz=$row1xxyz['subject_tt'];
$student_groupz=$row1xxyz['student_group'];
$room_noz=$row1xxyz['room_no'];
$batch_ttz=$row1xxyz['batch_tt'];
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
if ($ek=='1'){echo"$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
else {echo"<hr>$subject_alias($student_groupz) $semester_ttz $section_name [R-$room_noz]<br>";}
unset($subject_alias);
$do="0";
  #


  #
          }
unset($subject_ttz);
unset($student_groupz);
unset($room_noz);
unset($section_name);
unset($batch_ttz);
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


    
       
       </div>
     </div>
  </div>
</div>
