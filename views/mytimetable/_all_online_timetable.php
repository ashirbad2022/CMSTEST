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

$this->title = Yii::t('academics', 'Online Class Timetable');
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
        <?= Html::a(Yii::t('course', 'Floor&nbsp;Wise'), ['floorwise-timetable','d'=>'','s'=>'','w'=>''], ['class' => 'btn btn-block btn-back']) ?>
        
       </div>
       
       <div class="col-xs-2 left-padding">
        <?= Html::a(Yii::t('course', 'Online'), ['online-timetable','t'=>''], ['class' => 'btn btn-block btn-warning']) ?>
        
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

if($t=='')
{
echo "<table class ='table-bordered table table-striped'><tr><th class='text-center' colspan='2'><center><h4>ONLINE CLASS TIMETABLES</h4></center></th></tr>";

$counter=0;
$sqlt="SELECT distinct online_timetable.tt_id,tt_semester,tt_section_house_type,tt_section_house_id,tt_course_id FROM timetable_master,online_timetable WHERE timetable_master.tt_id=online_timetable.tt_id ORDER BY tt_semester DESC";

$resultt = mysqli_query($conn,$sqlt);

while($row = mysqli_fetch_array($resultt, MYSQLI_ASSOC))
{
$tt_id=$row['tt_id'];    
$tt_semester=$row['tt_semester'];
$tt_section_house_type=$row['tt_section_house_type'];
$tt_section_house_id=$row['tt_section_house_id'];
$tt_course_id=$row['tt_course_id'];

if($tt_id!='')
{
    if($tt_semester==1){$sem='1<sup>st</sup>Sem';}
    else if($tt_semester==2){$sem='2<sup>nd</sup>Sem';}
    else if($tt_semester==3){$sem='3<sup>rd</sup>Sem';}
    else{$sem=$tt_semester.'<sup>th</sup>Sem';}
    if($tt_section_house_type=='S')
    {
        
        $sqlt1="SELECT section_name FROM section_defined WHERE sid=$tt_section_house_id";

$resultt1 = mysqli_query($conn,$sqlt1);

while($row1 = mysqli_fetch_array($resultt1, MYSQLI_ASSOC))
{
$section_name=$row1['section_name'];   
}

        
    }
    if($tt_section_house_type=='H')
    {
        $sqlt1="SELECT section_name FROM house_defined WHERE id=$tt_section_house_id";

$resultt1 = mysqli_query($conn,$sqlt1);

while($row1 = mysqli_fetch_array($resultt1, MYSQLI_ASSOC))
{
$section_name=$row1['section_name'];   
}
    }
    if($tt_course_id=='6')
    {
        $counter++;
    echo "<tr><th>$counter</th><td align='left'>&nbsp;&nbsp;<a href='index.php?r=academics%2Fmytimetable%2Fonline-timetable&t=$tt_id' style='text-decoration: none;'>$sem &nbsp; $section_name (DIPLOMA)</a></td></tr>";
        
    }
    else
    {
        $counter++;
        echo "<tr><th>$counter</th><td align='left'>&nbsp;&nbsp;<a href='index.php?r=academics%2Fmytimetable%2Fonline-timetable&t=$tt_id' style='text-decoration: none;'>$sem &nbsp; $section_name</a></td></tr>";
    }
    
    unset($section_name);
}

unset($tt_id);
unset($tt_semester);
unset($sem);
unset($tt_section_house_type);
unset($tt_section_house_id);
unset($tt_course_id);
}



if (!mysqli_query($conn,$sqlt))
  {
  die('Bad Error: ' . mysqli_error());
  }
  echo "</table>";
}
else
{
?>
   
    <table class ='table-bordered table table-striped'>
    <?php
$ttid=$t;

$sqlt="SELECT tt_semester,tt_section_house_type,tt_section_house_id FROM timetable_master WHERE tt_id=$ttid";
$resultt = mysqli_query($conn,$sqlt);
while($row = mysqli_fetch_array($resultt, MYSQLI_ASSOC))
{
  
$tt_semester=$row['tt_semester'];
$tt_section_house_type=$row['tt_section_house_type'];
$tt_section_house_id=$row['tt_section_house_id'];
if($tt_semester!='')
{
    if($tt_semester==1){$sem='1<sup>st</sup>Sem';}
    else if($tt_semester==2){$sem='2<sup>nd</sup>Sem';}
    else if($tt_semester==3){$sem='3<sup>rd</sup>Sem';}
    else{$sem=$tt_semester.'<sup>th</sup>Sem';}
    if($tt_section_house_type=='S')
    {
        
        $sqlt1="SELECT section_name FROM section_defined WHERE sid=$tt_section_house_id";

$resultt1 = mysqli_query($conn,$sqlt1);

while($row1 = mysqli_fetch_array($resultt1, MYSQLI_ASSOC))
{
$section_name=$row1['section_name'];   
}

        
    }
    if($tt_section_house_type=='H')
    {
        $sqlt1="SELECT section_name FROM house_defined WHERE id=$tt_section_house_id";

$resultt1 = mysqli_query($conn,$sqlt1);

while($row1 = mysqli_fetch_array($resultt1, MYSQLI_ASSOC))
{
$section_name=$row1['section_name'];   
}
    }
    
    
    
    $sqltv="SELECT count(distinct(ot_from)) as kkk FROM online_timetable WHERE tt_id=$ttid AND is_status='0'";
    $resulttv = mysqli_query($conn,$sqltv);

while($rowv = mysqli_fetch_array($resulttv, MYSQLI_ASSOC))
{
$kkk=$rowv['kkk'];   
}
 if($kkk==''){$kkk="0";}
 
 if($kkk>=1)
 {
     $bkk=$kkk+1;
 echo "<tr><th align='center' colspan='$bkk' style='background:#999;'><div class=\"header\">
$sem &nbsp; $section_name ⇅ (Online Class Timetable)
</div></th></tr>";
    unset($section_name);  
    unset($bkk);
 }
 else
 {
 echo "<tr><th align='center' style='background:#999;'><div class=\"header\">
$sem &nbsp; $section_name ⇅ (Online Class Timetable)
</div></th></tr>";
    unset($section_name);    
 }
 
 if($kkk!=0)
 {
     echo "<tr><th>Day</th>";
  $sqltv1="SELECT distinct ot_from,ot_to FROM online_timetable WHERE tt_id=$ttid AND is_status='0' order by ot_from ASC";
    $resulttv1 = mysqli_query($conn,$sqltv1);

while($rowv1 = mysqli_fetch_array($resulttv1, MYSQLI_ASSOC))
{
$ot_from=$rowv1['ot_from'];
$ot_to=$rowv1['ot_to'];
if($ot_from!='')
{
    $from=date('h:i A', strtotime($ot_from));
    $to=date('h:i A', strtotime($ot_to));
    echo "<th align='center'>$from - $to</th>";
    unset($from);
    unset($to);
}
} 
echo "</tr>";


for($x="1";$x<=6;$x++)
{
    if($x=='1'){$theday="Monday";}
    if($x=='2'){$theday="Tuesday";}
    if($x=='3'){$theday="Wednesday";}
    if($x=='4'){$theday="Thursay";}
    if($x=='5'){$theday="Friday";}
    if($x=='6'){$theday="Saturday";}
    echo "<tr><th>$theday</th>";
    unset($theday);
    $sqltv12="SELECT distinct ot_from,ot_to,ot_subject_id,ot_teacher_id,ot_link FROM online_timetable WHERE tt_id=$ttid AND is_status='0' AND ot_day='$x' order by ot_from ASC";
    $resulttv12 = mysqli_query($conn,$sqltv12);

while($rowv12 = mysqli_fetch_array($resulttv12, MYSQLI_ASSOC))
{
$ot_subject_id=$rowv12['ot_subject_id'];
$ot_teacher_id=$rowv12['ot_teacher_id'];
$ot_link=$rowv12['ot_link'];
if($ot_subject_id!='')
{
    $sqltv123="SELECT subject_name FROM subjects WHERE subject_id=$ot_subject_id";
    $resulttv123 = mysqli_query($conn,$sqltv123);

while($rowv123 = mysqli_fetch_array($resulttv123, MYSQLI_ASSOC))
{
$subject_name=$rowv123['subject_name'];
}

$sqltv1234="SELECT emp_title,emp_first_name,emp_middle_name,emp_last_name FROM emp_info,emp_master WHERE emp_info.emp_info_emp_master_id=emp_master.emp_master_id AND emp_master.emp_master_user_id=$ot_teacher_id";
    $resulttv1234 = mysqli_query($conn,$sqltv1234);

while($rowv1234 = mysqli_fetch_array($resulttv1234, MYSQLI_ASSOC))
{
$emp_title=$rowv1234['emp_title'];
$emp_first_name=$rowv1234['emp_first_name'];
$emp_middle_name=$rowv1234['emp_middle_name'];
$emp_last_name=$rowv1234['emp_last_name'];
}

if($ot_link==''){$ot_link="<font color='red'>Class Link Will be Available Soon</font>";}
else
{
 $ot_link="<a href='$ot_link'><font color='blue'>$ot_link</font></a>";   
}

    echo "<td align='center'>$subject_name<br>($emp_title $emp_first_name $emp_middle_name $emp_last_name)<br><i>$ot_link</i></td>";
    unset($subject_name);
    unset($ot_subject_id);
    unset($ot_teacher_id);
    unset($ot_link);
    
    unset($emp_title);
    unset($emp_first_name);
    unset($emp_middle_name);
    unset($emp_last_name);
}
} 
    echo "</tr>";
}


 }
 

    
}


unset($tt_semester);
unset($sem);
unset($tt_section_house_type);
unset($tt_section_house_id);
}



if (!mysqli_query($conn,$sqlt))
  {
  die('Bad Error: ' . mysqli_error());
  }

?>
</table>
<?php
}
mysqli_close($conn);
  ?>  
       
       </div>
     </div>
  </div>
</div>
