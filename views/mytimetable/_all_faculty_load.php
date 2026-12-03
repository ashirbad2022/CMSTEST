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
        <?= Html::a(Yii::t('course', 'Faculty&nbsp;Wise'), ['faculty-timetable','t'=>'','id'=>''], ['class' => 'btn btn-block btn-back']) ?>
        
       </div>
       <div class="col-xs-2 left-padding">
        <?= Html::a(Yii::t('course', 'Academic&nbsp;Load'), ['faculty-load'], ['class' => 'btn btn-block btn-warning']) ?>
        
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
 <div class="col-xs-12">

      <div class="col-lg-12 col-sm-12 col-xs-12 no-padding" style="padding-top: 0px !important;padding-bottom: 2px !important;">
     <div class="col-xs-10 left-padding">
         </div>
     <div class="col-xs-2 left-padding">
         <br>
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
?>
<style>
.divcontainer {
  overflow-x: scroll;
  overflow-y: auto;
  transform: rotateX(180deg);
}

.divcontainer table {
  transform: rotateX(180deg);
}

.table-striped {
  width: 100%;
  display: block overflow-x: scroll;
}

table tr> :nth-child(10),
table tr> :nth-child(11),
table tr> :nth-child(12),
table tr> :nth-child(13),
table tr> :nth-child(14),
table tr> :nth-child(15),
table tr> :nth-child(16),
table tr> :nth-child(17),
table tr> :nth-child(18),
table tr> :nth-child(19),
table tr> :nth-child(20),
table tr> :nth-child(21),
table tr> :nth-child(22){
  font-size: 0px;
  transition: font-size 1s linear;
}

table.expand tr> :nth-child(10),
table.expand tr> :nth-child(11),
table.expand tr> :nth-child(12),
table.expand tr> :nth-child(13),
table.expand tr> :nth-child(14),
table.expand tr> :nth-child(15),
table.expand tr> :nth-child(16),
table.expand tr> :nth-child(17),
table.expand tr> :nth-child(18),
table.expand tr> :nth-child(19),
table.expand tr> :nth-child(20),
table.expand tr> :nth-child(21),
table.expand tr> :nth-child(22){
  font-size: 14px;
}
</style>
<div class="divcontainer">
<table class ='table-bordered table table-striped' id='tbl'><tr><td colspan="22"><center><h4>FACULTY ACADEMIC/TEACHING LOAD</h4></center></td></tr>
<tr><th></th><th colspan="8"><font color="#111AA5">Load as per Existing Timetable</font></th><th colspan="7" onclick="document.querySelector('table').classList.toggle('expand');"><font color="#F43FAA">Load as per Scheduled Timetable</font><br><font size="2" color="#70A1B6">Click here to Expand/Collapse</font></th><th colspan="6" onclick="document.querySelector('table').classList.toggle('expand');"><font color="#F11F4C">Load (As per Live Timetable Editing)</font><br><font size="2" color="#70A1B6">Click here to Expand/Collapse</font></th></tr>
<tr><th></th><th>Department Name</th><th>Faculty Name</th><th>Theory</th><th>Lab/<br>Practical</th><th>Honors</th><th>Minor</th><th>Value Added</th><th>Total Load in Hours</th><th>Scheduled Timetable Link</th><th>Theory</th><th>Lab/<br>Practical</th><th>Honors</th><th>Minor</th><th>Value Added</th><th>Total Load in Hours</th><th>Theory</th><th>Lab/<br>Practical</th><th>Honors</th><th>Minor</th><th>Value Added</th><th>Total Load in Hours</th></tr>

<?php

$countttid="0";

$sqltx="SELECT count(tt_id) as countttid FROM timetable_master WHERE timetable_master.is_status='0' AND schedule_date IS NOT NULL";

$resulttx = mysqli_query($conn,$sqltx);

while($rowx = mysqli_fetch_array($resulttx, MYSQLI_ASSOC))
{
$countttid=$countttid+$rowx['countttid'];    
}





$counter=0;
$sqlt="SELECT emp_master_user_id,emp_title,emp_first_name,emp_middle_name,emp_last_name,emp_department_alias FROM emp_info,emp_master,emp_department WHERE emp_info.emp_info_id=emp_master.emp_master_emp_info_id AND emp_department.emp_department_id=emp_master.emp_master_department_id AND emp_master.is_status='0' AND emp_master.emp_master_category_id='1' order by emp_department_name,emp_first_name asc";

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
if ($istakingclass>0)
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

$sqlt1xxyz11="SELECT subject_type,tt_day,timefrom,timeto FROM tablesheet,subjects WHERE tablesheet.subject_tt=subjects.subject_id AND faculty_namett='$emp_master_user_id' group by subject_type,tt_day,timefrom,timeto";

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

$sqlt1xxyz1="SELECT subject_type,tt_day,timefrom,timeto FROM tablesheet_public_schedule2,subjects WHERE tablesheet_public_schedule2.subject_tt=subjects.subject_id AND faculty_namett='$emp_master_user_id' group by subject_type,tt_day,timefrom,timeto";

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


echo"<tr><th>$counter.</th><td>$emp_department_name</td><td><a href=\"index.php?r=academics%2Fmytimetable%2Ffaculty-timetable&t=r&id=$emp_master_user_id\" target=\"_blank\">$emp_first_name</a></td>
<td>$t</td><td>$l</td><td>$h</td><td>$m</td><td>$v</td><th>$total</th>

<td><a href=\"index.php?r=academics%2Fmytimetable%2Ffaculty-timetable-scheduled&t=r&id=$emp_master_user_id\" target=\"_blank\">Upcoming Timetable</a></td><td>$t1</td><td>$l1</td><td>$h1</td><td>$m1</td><td>$v1</td><th>$total1</th><td>$t11</td><td>$l11</td><td>$h11</td><td>$m11</td><td>$v11</td><th>$total11</th></tr>";    
unset($t1);
unset($l1);
unset($h1);
unset($m1);
unset($v1);
unset($total1);
}
else
{
echo"<tr><th>$counter.</th><td>$emp_department_name</td><td> <a href=\"index.php?r=academics%2Fmytimetable%2Ffaculty-timetable&t=r&id=$emp_master_user_id\" target=\"_blank\">$emp_first_name</a></td><td>$t</td><td>$l</td><td>$h</td><td>$m</td><td>$v</td><th>$total</th><td colspan=\"7\"></td><td>$t11</td><td>$l11</td><td>$h11</td><td>$m11</td><td>$v11</td><th>$total11</th></tr>";    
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
echo "</table></div>";

mysqli_close($conn);
  ?>  
       
       </div>
     </div>
  </div>
</div>
