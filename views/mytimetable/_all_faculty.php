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

$this->title = Yii::t('academics', 'Faculty Wise Class Timetable');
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
        <?= Html::a(Yii::t('course', 'Faculty&nbsp;Wise'), ['faculty-timetable','t'=>'','id'=>''], ['class' => 'btn btn-block btn-warning']) ?>
        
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

if($t=='' or $id=='')
{?>
     <div class="col-xs-12">

      <div class="col-lg-12 col-sm-12 col-xs-12 no-padding" style="padding-top: 0px !important;padding-bottom: 2px !important;">
     <div class="col-xs-10 left-padding">
         </div>
     <div class="col-xs-2 left-padding">
<?php
echo ExportButton::widget([
  'tableid'=>'tblx',
  'filename'=>'Faculty Time Table',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
</div></div></div>

<?php
echo "<table class ='table-bordered table table-striped' id='tblx'><tr><th class='text-center' colspan='10'><center><h4>FACULTY WISE CLASS TIMETABLES</h4></center></th></tr>
<tr><th>Sl</th><th>Department Name</th><th>Faculty Name</th><th>Theory</th><th>Lab</th><th>Honors</th><th>Minor</th><th>Value<br>Added</th><th>Total</th><th>Scheduled Timetable</th></tr>
";

$countttid="0";

$sqltx="SELECT count(tt_id) as countttid FROM timetable_master WHERE timetable_master.is_status='0' AND schedule_date IS NOT NULL";

$resulttx = mysqli_query($conn,$sqltx);

while($rowx = mysqli_fetch_array($resulttx, MYSQLI_ASSOC))
{
$countttid=$countttid+$rowx['countttid'];    
}


$counter=0;

$sqlt="SELECT emp_master_user_id,emp_title,emp_first_name,emp_middle_name,emp_last_name,emp_department_alias FROM emp_info,emp_master,emp_department WHERE emp_info.emp_info_id=emp_master.emp_master_emp_info_id AND emp_department.emp_department_id=emp_master.emp_master_department_id AND emp_master.is_status='0' AND emp_master.emp_master_status_id NOT IN (2,3) AND emp_first_name NOT LIKE 'GF%' AND emp_first_name NOT LIKE 'SD & P%' AND emp_first_name NOT LIKE 'Lab%' AND emp_first_name NOT LIKE 'NF%' AND emp_first_name NOT LIKE 'Guest%' AND emp_last_name NOT LIKE '.%' AND emp_master.emp_master_category_id='1' order by emp_department_name,emp_first_name asc";

$resultt = mysqli_query($conn,$sqlt);

while($row = mysqli_fetch_array($resultt, MYSQLI_ASSOC))
{
$emp_master_user_id=$row['emp_master_user_id'];
$emp_department_name=$row['emp_department_alias'];
if ($emp_master_user_id!='')
  {
$istakingclass="0";

$sqlt1="SELECT count(faculty_namett) as istakingclass FROM tablesheet WHERE faculty_namett='$emp_master_user_id'";

$resultt1 = mysqli_query($conn,$sqlt1);

while($row1 = mysqli_fetch_array($resultt1, MYSQLI_ASSOC))
{
$istakingclass=$row1['istakingclass'];
}
if ($istakingclass>=0)
    {
$emp_title=$row['emp_title'];
$emp_first_name=$row['emp_first_name'];
$emp_middle_name=$row['emp_middle_name'];
$emp_last_name=$row['emp_last_name'];


if ($emp_first_name!='')
{
$counter++;
if($emp_title=='Dr.'){$emp_first_name="Dr. $emp_first_name";}
if($emp_middle_name!=''){$emp_first_name.=" $emp_middle_name";}
if($emp_last_name!=''){$emp_first_name.=" $emp_last_name";}
$t="0";
$l="0";
$h="0";
$m="0";
$v="0";

$sqlt1xxyz="SELECT subject_type,tt_day,timefrom,timeto FROM tablesheet_public,subjects WHERE tablesheet_public.subject_tt=subjects.subject_id AND faculty_namett='$emp_master_user_id' group by subject_type,tt_day,timefrom,timeto";

$resultt1xxyz = mysqli_query($conn,$sqlt1xxyz);

while($row1xxyz = mysqli_fetch_array($resultt1xxyz, MYSQLI_ASSOC))
        {
$subject_type=$row1xxyz['subject_type'];
if($subject_type=='T'){$t++;}
if($subject_type=='L'){$l++;}
if($subject_type=='H'){$h++;}
if($subject_type=='M'){$m++;}
if($subject_type=='V'){$v++;}
unset($subject_type);
        }
$total="0";

if($t>0){$t=$t*30;}
if($l>0){$l=$l*15;}
if($h>0){$h=$h*15;}
if($m>0){$m=$m*15;}
if($v>0){$v=$v*15;}


$total=$total+$t+$l+$h+$m+$v;

$total=floor($total / 60).':'.($total -   floor($total / 60) * 60);
$t=floor($t / 60).':'.($t -   floor($t / 60) * 60);
$l=floor($l / 60).':'.($l -   floor($l / 60) * 60);
$h=floor($h / 60).':'.($h -   floor($h / 60) * 60);
$m=floor($m / 60).':'.($m -   floor($m / 60) * 60);
$v=floor($v / 60).':'.($v -   floor($v / 60) * 60);





$t11="0";
$l11="0";
$h11="0";
$m11="0";
$v11="0";

$sqlt1xxyz11="SELECT subject_type FROM tablesheet,subjects WHERE tablesheet.subject_tt=subjects.subject_id AND faculty_namett='$emp_master_user_id'";

$resultt1xxyz11 = mysqli_query($conn,$sqlt1xxyz11);

while($row1xxyz11 = mysqli_fetch_array($resultt1xxyz11, MYSQLI_ASSOC))
        {
$subject_type=$row1xxyz11['subject_type'];
if($subject_type=='T'){$t11++;}
if($subject_type=='L'){$l11++;}
if($subject_type=='H'){$h11++;}
if($subject_type=='M'){$m11++;}
if($subject_type=='V'){$v11++;}
unset($subject_type);
        }
$total11="0";

if($t11>0){$t11=$t11*30;}
if($l11>0){$l11=$l11*15;}
if($h11>0){$h11=$h11*15;}
if($m11>0){$m11=$m11*15;}
if($v11>0){$v11=$v11*15;}


$total11=$total11+$t11+$l11+$h11+$m11+$v11;

$total11=floor($total11 / 60).':'.($total11 -   floor($total11 / 60) * 60);
$t11=floor($t11 / 60).':'.($t11 -   floor($t11 / 60) * 60);
$l11=floor($l11 / 60).':'.($l11 -   floor($l11 / 60) * 60);
$h11=floor($h11 / 60).':'.($h11 -   floor($h11 / 60) * 60);
$m11=floor($m11 / 60).':'.($m11 -   floor($m11 / 60) * 60);
$v11=floor($v11 / 60).':'.($v11 -   floor($v11 / 60) * 60);







if($countttid>0)
  {



$t1="0";
$l1="0";
$h1="0";
$m1="0";
$v1="0";

$sqlt1xxyz1="SELECT subject_type FROM tablesheet_public_schedule2,subjects WHERE tablesheet_public_schedule2.subject_tt=subjects.subject_id AND faculty_namett='$emp_master_user_id'";

$resultt1xxyz1 = mysqli_query($conn,$sqlt1xxyz1);

while($row1xxyz1 = mysqli_fetch_array($resultt1xxyz1, MYSQLI_ASSOC))
        {
$subject_type=$row1xxyz1['subject_type'];
if($subject_type=='T'){$t1++;}
if($subject_type=='L'){$l1++;}
if($subject_type=='H'){$h1++;}
if($subject_type=='M'){$m1++;}
if($subject_type=='V'){$v1++;}
unset($subject_type);
        }
$total1="0";

if($t1>0){$t1=$t1*30;}
if($l1>0){$l1=$l1*15;}
if($h1>0){$h1=$h1*15;}
if($m1>0){$m1=$m1*15;}
if($v1>0){$v1=$v1*15;}


$total1=$total1+$t1+$l1+$h1+$m1+$v1;

$total1=floor($total1 / 60).':'.($total1 -   floor($total1 / 60) * 60);
$t1=floor($t1 / 60).':'.($t1 -   floor($t1 / 60) * 60);
$l1=floor($l1 / 60).':'.($l1 -   floor($l1 / 60) * 60);
$h1=floor($h1 / 60).':'.($h1 -   floor($h1 / 60) * 60);
$m1=floor($m1 / 60).':'.($m1 -   floor($m1 / 60) * 60);
$v1=floor($v1 / 60).':'.($v1 -   floor($v1 / 60) * 60);

echo"<tr><th>$counter.</th><td>$emp_department_name</td><td> <a href=\"index.php?r=academics%2Fmytimetable%2Ffaculty-timetable&t=r&id=$emp_master_user_id\" target=\"_blank\">$emp_first_name</a></td><td>$t</td><td>$l</td><td>$h</td><td>$m</td><td>$v</td><th>$total</th><td><a href=\"index.php?r=academics%2Fmytimetable%2Ffaculty-timetable-scheduled&t=r&id=$emp_master_user_id\" target=\"_blank\">Upcoming Timetable</a></td></tr>"; 

unset($t1);
unset($l1);
unset($h1);
unset($m1);
unset($v1);
unset($total1);
}
else
{
    echo"<tr><th>$counter.</th><td>$emp_department_name</td><td> <a href=\"index.php?r=academics%2Fmytimetable%2Ffaculty-timetable&t=r&id=$emp_master_user_id\" target=\"_blank\">$emp_first_name</a></td><td>$t</td><td>$l</td><td>$h</td><td>$m</td><td>$v</td><th>$total</th><td></td></tr>";    
    
   
}
unset($t);
unset($l);
unset($h);
unset($m);
unset($v);
unset($total);


unset($t111);
unset($l111);
unset($h111);
unset($m111);
unset($v111);
unset($total111);

}


unset($emp_title);
unset($emp_first_name);
unset($emp_middle_name);
unset($emp_last_name);
    }



  }




unset($emp_master_user_id);
unset($emp_department_name);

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
$emp_first_name="";
if ($fac_name!='')
{
$sqlt="SELECT emp_title,emp_first_name,emp_middle_name,emp_last_name,emp_department_name FROM emp_info,emp_master,emp_department WHERE emp_info.emp_info_id=emp_master.emp_master_emp_info_id AND emp_department.emp_department_id=emp_master.emp_master_department_id AND emp_master.is_status='0' AND emp_master.emp_master_category_id='1' AND emp_master.emp_master_user_id='$fac_name'";

$resultt = mysqli_query($conn,$sqlt);

while($row = mysqli_fetch_array($resultt, MYSQLI_ASSOC))
{
$emp_title=$row['emp_title'];
$emp_first_name=$row['emp_first_name'];
$emp_middle_name=$row['emp_middle_name'];
$emp_last_name=$row['emp_last_name'];
$emp_department_name=$row['emp_department_name'];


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
echo "<font color='red'><b>No Such Faculty is Taking any Class!</b></font>";
}
else
{?>
    <div class="col-xs-12">

      <div class="col-lg-12 col-sm-12 col-xs-12 no-padding" style="padding-top: 0px !important;padding-bottom: 2px !important;">
     <div class="col-xs-10 left-padding">
         </div>
     <div class="col-xs-2 left-padding">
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
</div></div></div>
<?php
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
.rcorners1 {
  border-radius: 25px;
  background: #EEF7F0;
  padding: 0px;
  
}
</style>

<table id=tbl class="gridtable">

   <thead>
   <tr><td colspan="7"><h4><center><?php echo"$emp_first_name ($emp_department_name)";?></center></h4></td></tr>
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
###############

$sqlt1xxyzV_="SELECT break_time_start_1 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_1=$row1xxyzV_['break_time_start_1'];

}
####################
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

if(isset($break_time_start_1))
{
$endTime = strtotime("+15 minutes", strtotime($break_time_start_1));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_1)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_1 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
}

$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_1 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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

###############

$sqlt1xxyzV_="SELECT break_time_start_2 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_2=$row1xxyzV_['break_time_start_2'];

}
####################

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
        if(isset($break_time_start_2))
        {
        $endTime = strtotime("+15 minutes", strtotime($break_time_start_2));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_2)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_2 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }}
  
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_2 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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

###############

$sqlt1xxyzV_="SELECT break_time_start_3 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_3=$row1xxyzV_['break_time_start_3'];

}
####################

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
       if(isset($break_time_start_3))
       {
        $endTime = strtotime("+15 minutes", strtotime($break_time_start_3));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_3)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_3 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
       }
  
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_3 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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

###############

$sqlt1xxyzV_="SELECT break_time_start_4 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_4=$row1xxyzV_['break_time_start_4'];

}
####################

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
        if(isset($break_time_start_4))
        {
        $endTime = strtotime("+15 minutes", strtotime($break_time_start_4));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_4)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_4 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
        }
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_4 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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

###############

$sqlt1xxyzV_="SELECT break_time_start_5 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_5=$row1xxyzV_['break_time_start_5'];

}
####################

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
        if(isset($break_time_start_5))
        {
        $endTime = strtotime("+15 minutes", strtotime($break_time_start_5));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_5)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_5 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
        }
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_5 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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
###############

$sqlt1xxyzV_="SELECT break_time_start_6 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_6=$row1xxyzV_['break_time_start_6'];

}
####################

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
        if(isset($break_time_start_6))
        {
        $endTime = strtotime("+15 minutes", strtotime($break_time_start_6));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_6)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_6 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
        }
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_6 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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

###############

$sqlt1xxyzV_="SELECT break_time_start_1 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_1=$row1xxyzV_['break_time_start_1'];

}
####################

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
        if(isset($break_time_start_1))
        {
$endTime = strtotime("+15 minutes", strtotime($break_time_start_1));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_1)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_1 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
        }
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_1 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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

###############

$sqlt1xxyzV_="SELECT break_time_start_2 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_2=$row1xxyzV_['break_time_start_2'];

}
####################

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
        if(isset($break_time_start_2))
        {
        $endTime = strtotime("+15 minutes", strtotime($break_time_start_2));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_2)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_2 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
        }
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_2 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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

###############

$sqlt1xxyzV_="SELECT break_time_start_3 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_3=$row1xxyzV_['break_time_start_3'];

}
####################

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
        if(isset($break_time_start_3))
        {
        $endTime = strtotime("+15 minutes", strtotime($break_time_start_3));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_3)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_3 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
        }
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_3 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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

###############

$sqlt1xxyzV_="SELECT break_time_start_4 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_4=$row1xxyzV_['break_time_start_4'];

}
####################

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
        if(isset($break_time_start_4))
        {
        $endTime = strtotime("+15 minutes", strtotime($break_time_start_4));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_4)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_4 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
        }
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_4 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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

###############

$sqlt1xxyzV_="SELECT break_time_start_5 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_5=$row1xxyzV_['break_time_start_5'];

}
####################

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
        if(isset($break_time_start_5))
        {
        $endTime = strtotime("+15 minutes", strtotime($break_time_start_5));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_5)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_5 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
        }
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_5 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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

###############

$sqlt1xxyzV_="SELECT break_time_start_6 FROM timetable_master WHERE tt_batch_id='$batch_ttz' AND tt_semester='$semester_ttz' AND tt_section_house_type='$sectionhousetype_ttz' AND tt_section_house_id='$sectionhousename_ttz' AND is_status='0'";


$resultt1xxyzV_ = mysqli_query($conn,$sqlt1xxyzV_);

while($row1xxyzV_ = mysqli_fetch_array($resultt1xxyzV_, MYSQLI_ASSOC))
{
$break_time_start_6=$row1xxyzV_['break_time_start_6'];

}
####################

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
        if(isset($break_time_start_6))
        {
        $endTime = strtotime("+15 minutes", strtotime($break_time_start_6));
    $endTime=date('h:i A', $endTime);
    
  if($classtimefrom==$break_time_start_6)
  {
echo "<center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_6 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center><hr>";     
  }
        }
$sqlt1xxyzsubroom="SELECT room_type FROM rooms WHERE room_no='$room_noz'";


$resultt1xxyzsubroom = mysqli_query($conn,$sqlt1xxyzsubroom);

while($row1xxyzsubroom = mysqli_fetch_array($resultt1xxyzsubroom, MYSQLI_ASSOC))
        {
$room_type=$row1xxyzsubroom['room_type'];
        }
if($room_type=='Lab')
{
  echo "<font color='purple'>";
}
if ($ek=='1'){echo"$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
else {echo"<hr>$subject_alias($student_groupz)<br><b>$semester_ttz $section_name</b><br>Room&nbsp;No.$room_noz<br>";}
echo "</font>";
unset($room_type);
if(isset($endTime) AND $classtimeto==$endTime)
  {
echo "<hr><center><p class=\"rcorners1\"><b><font color=\"#f05b5b\">$break_time_start_6 - $endTime</font><br><font color=\"maroon\">BREAK</font></b></p></center>";     
  }
  unset($endTime);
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
<?php
}
mysqli_close($conn);
  ?>  
       
       </div>
     </div>
  </div>
</div>
