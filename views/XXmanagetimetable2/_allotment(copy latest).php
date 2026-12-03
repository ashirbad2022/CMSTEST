<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\RoomsDefined;
use app\modules\academics\models\Tablesheetmasterbeta;
use app\modules\academics\models\Timetablemaster;
use app\modules\academics\models\Tablesheet;
use app\modules\academics\models\SubjectClass;
use app\modules\course\models\Subjects;
use app\modules\course\models\SectionDefined;
use app\modules\employee\models\EmpInfo;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;


/* @var $this yii\web\View */
/* @var $model app\models\City */

$this->title = $model->tt_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Manage Timetable'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Subject and Teacher Allotment'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<style>
    .modal-large{width:900px;}
</style>
<script>
$(function(){$("#pModal").draggable().resizable();});
</script>
<?php
Modal::begin([
    'header' => '<h3>Faculty wise abstract of class / subject / teaching hours</h3>',
    'id'=>'pModal',
    'size'   => 'modal-large',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-warning').click(function(e){
       e.preventDefault();      
       $('#pModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");
?>

<?= Yii::$app->session->getFlash('msg') ?>

  <div class="col-xs-12">
  <div class="col-lg-5 col-sm-5 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-calendar"></i><sup><i class="fa fa-clock-o"></i></sup> <?php echo Yii::t('academics', 'Subject & Teacher Allotment'); ?></h3></div>
  <div class="col-lg-7 col-sm-7 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-2 left-padding">
    <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
    </div>
    <div class="col-xs-2 left-padding">
     <?= Html::a('Preview', Url::to('http://timetable.gift.edu.in/tt-view.php?c='.$model->tt_course_id.'&b='.$model->tt_batch_id.'&sem='.$model->tt_semester.'&st='.$model->tt_section_house_type.'&s='.$model->tt_section_house_id, true), ['class' => 'btn btn-block btn-success','target'=>'_blank']) ?>
    </div>
     <div class="col-xs-2 left-padding">
         <?php
         if(Yii::$app->user->can('/academics/timetable/publish'))
         {
             ?>
       
     <?= Html::a(Yii::t('academics', 'Publish'), ['publish', 'id' => $model->tt_id], ['class' => 'btn btn-block btn-info']) ?>
     <?php
         }
         ?>
    </div>
    <div class="col-xs-5 left-padding">
        <?php
$sch="";
if($model->schedule_date<>'0000-00-00')
{
    $sch="&nbsp;(".Yii::$app->formatter->asDate($model->schedule_date, 'dd-MM-yyyy').")";
}
?>
     <?= Html::a('<i class="fa fa-pencil-square-o"></i>'.Yii::t('academics', 'Schedule'.$sch),'#', ['class' => 'btn btn-block btn-danger','onclick' => "schedule(".$model->tt_id.", 'schedule');return false;"]) ?>


    </div>
     
        
   </div>
</div>
  
  
  <div class="col-xs-12">
      <?php
      echo Html::a(Yii::t('course', 'Faculty wise abstract of class / subject / teaching hours'), ['facultywiseabstract', 'id' => $model->tt_id], ['class' => 'btn btn-block btn-warning', 'data-pjax' => '0'])
      ?>
      </div>
  
<div class="col-xs-12">
<div class="box box-primary view-item">
  <div class="timetable-view">
     <?php
if ($model->tt_id<>''){
if (isset($_POST["shstidstoupdate"]) AND isset($_POST["periodtime"]))
{

  $updatetheseids=$_POST["shstidstoupdate"];
  $updatetothistime=$_POST["periodtime"];
  if ($updatetheseids!='' AND $updatetothistime!='')
  {
    $array=explode(',',$updatetheseids);
    foreach ($array as $b1) {
      \Yii::$app->db->createCommand("UPDATE section_house_subject_teacher SET duration='$updatetothistime' WHERE shst_id='$b1'")
//->bindValue(':duration', $updatetothistime)
->execute();
    }
  }
}

if (isset($_POST["breaktoupdate"]) AND $_POST["breaktoupdate"]==1)
{

  $up1d=$_POST["break_time_start_1"];
 
     \Yii::$app->db->createCommand("UPDATE timetable_master SET break_time_start_1='$up1d' WHERE tt_id='$model->tt_id'")
//->bindValue(':duration', $updatetothistime)
->execute();
    
  }
  
  if (isset($_POST["breaktoupdate"]) AND $_POST["breaktoupdate"]==2)
{

  $up1d=$_POST["break_time_start_2"];
 
     \Yii::$app->db->createCommand("UPDATE timetable_master SET break_time_start_2='$up1d' WHERE tt_id='$model->tt_id'")
//->bindValue(':duration', $updatetothistime)
->execute();
    
  }
  
  if (isset($_POST["breaktoupdate"]) AND $_POST["breaktoupdate"]==3)
{

  $up1d=$_POST["break_time_start_3"];
 
     \Yii::$app->db->createCommand("UPDATE timetable_master SET break_time_start_3='$up1d' WHERE tt_id='$model->tt_id'")
//->bindValue(':duration', $updatetothistime)
->execute();
    
  }
  
  if (isset($_POST["breaktoupdate"]) AND $_POST["breaktoupdate"]==4)
{

  $up1d=$_POST["break_time_start_4"];
 
     \Yii::$app->db->createCommand("UPDATE timetable_master SET break_time_start_4='$up1d' WHERE tt_id='$model->tt_id'")
//->bindValue(':duration', $updatetothistime)
->execute();
    
  }
  
  if (isset($_POST["breaktoupdate"]) AND $_POST["breaktoupdate"]==5)
{

  $up1d=$_POST["break_time_start_5"];
 
     \Yii::$app->db->createCommand("UPDATE timetable_master SET break_time_start_5='$up1d' WHERE tt_id='$model->tt_id'")
//->bindValue(':duration', $updatetothistime)
->execute();
    
  }
  
  if (isset($_POST["breaktoupdate"]) AND $_POST["breaktoupdate"]==6)
{

  $up1d=$_POST["break_time_start_6"];
 
     \Yii::$app->db->createCommand("UPDATE timetable_master SET break_time_start_6='$up1d' WHERE tt_id='$model->tt_id'")
//->bindValue(':duration', $updatetothistime)
->execute();
    
  }
  
$queryfetchsubjectsandgroups = SectionHouseSubjectTeacher::find()->select(['shst_subject_id','student_group','duration'])->distinct()->andWhere(['shst_course_id'=>$model->tt_course_id, 'shst_batch_id'=>$model->tt_batch_id, 'shst_semester'=>$model->tt_semester, 'shst_section_house_type'=>$model->tt_section_house_type, 'shst_section_house_id'=>$model->tt_section_house_id,'is_status'=>'0'])->groupBy(['shst_course_id','shst_batch_id','shst_semester','shst_section_house_type','shst_section_house_id','shst_subject_id','student_group','duration'])->orderBy(['shst_subject_id' => SORT_ASC,'student_group' =>SORT_ASC])->all();

$queryfetchsubjectsandgroupsforlabroom = SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->select(['shst_subject_id'])->distinct()->andWhere(['shst_course_id'=>$model->tt_course_id, 'shst_batch_id'=>$model->tt_batch_id, 'shst_semester'=>$model->tt_semester, 'shst_section_house_type'=>$model->tt_section_house_type, 'shst_section_house_id'=>$model->tt_section_house_id])->andWhere(['subjects.subject_type'=>'L'])->groupBy(['shst_course_id','shst_batch_id','shst_semester','shst_section_house_type','shst_section_house_id','shst_subject_id'])->all();
if(!is_null($queryfetchsubjectsandgroupsforlabroom))
{
    $labs_to_search_for="";
foreach($queryfetchsubjectsandgroupsforlabroom as $qlab)
{
if(isset($qlab->subjectBy->labroom))
{
   
    $labs_to_search_for.=$qlab->subjectBy->labroom;
    
}
}
}

if (isset($queryfetchsubjectsandgroups))
{
  if (count($queryfetchsubjectsandgroups)>0)
  {
    //echo count($queryfetchsubjectsandgroups);
    $diff =strtotime($model->endtime)-strtotime($model->starttime);
                $hours= floor($diff/(60*60));
                $mins= floor(($diff-($hours*60*60))/60);
                $mincell="0";
                if ($mins>=30){$mincell="1";}
                $totalcells="0";
$totalcells=($hours*2)+$mincell;
if ($totalcells=='0'){echo "<font color=\"red\">Error! Can't Display Data to Generate Timetable. Please go Back and check wheather you have entered correct class start time and end time.</font>";}
else
{
  if (isset($_GET["cell"]))
{
$currentcell=$_GET["cell"];
}
else
{
$currentcell=1;
}



if ($currentcell/6<='1')
{
$starttimetocheck=$model->starttime;
$endtimetocheck=date('h:i A',strtotime('+30 minutes',strtotime($model->starttime)));
}
else if ($currentcell/6>'1' AND $currentcell/6<='2')
{
$starttimetocheck=date('h:i A',strtotime('+30 minutes',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+1 hour',strtotime($model->starttime)));
}
else if ($currentcell/6>'2' AND $currentcell/6<='3')
{
$starttimetocheck=date('h:i A',strtotime('+1 hour',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+1 hour 30 minutes',strtotime($model->starttime)));
}
else if ($currentcell/6>'3' AND $currentcell/6<='4')
{
$starttimetocheck=date('h:i A',strtotime('+1 hour 30 minutes',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+2 hours',strtotime($model->starttime)));
}
else if ($currentcell/6>'4' AND $currentcell/6<='5')
{
$starttimetocheck=date('h:i A',strtotime('+2 hours',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+2 hours 30 minutes',strtotime($model->starttime)));
}
else if ($currentcell/6>'5' AND $currentcell/6<='6')
{
$starttimetocheck=date('h:i A',strtotime('+2 hours 30 minutes',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+3 hours',strtotime($model->starttime)));
}
else if ($currentcell/6>'6' AND $currentcell/6<='7')
{
$starttimetocheck=date('h:i A',strtotime('+3 hours',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+3 hours 30 minutes',strtotime($model->starttime)));
}
else if ($currentcell/6>'7' AND $currentcell/6<='8')
{
$starttimetocheck=date('h:i A',strtotime('+3 hours 30 minutes',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+4 hours',strtotime($model->starttime)));
}
else if ($currentcell/6>'8' AND $currentcell/6<='9')
{
$starttimetocheck=date('h:i A',strtotime('+4 hours',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+4 hours 30 minutes',strtotime($model->starttime)));
}
else if ($currentcell/6>'9' AND $currentcell/6<='10')
{
$starttimetocheck=date('h:i A',strtotime('+4 hours 30 minutes',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+5 hours',strtotime($model->starttime)));
}
else if ($currentcell/6>'10' AND $currentcell/6<='11')
{
$starttimetocheck=date('h:i A',strtotime('+5 hours',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+5 hours 30 minutes',strtotime($model->starttime)));
}
else if ($currentcell/6>'11' AND $currentcell/6<='12')
{
$starttimetocheck=date('h:i A',strtotime('+5 hours 30 minutes',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+6 hours',strtotime($model->starttime)));
}
else if ($currentcell/6>'12' AND $currentcell/6<='13')
{
$starttimetocheck=date('h:i A',strtotime('+6 hours',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+6 hours 30 minutes',strtotime($model->starttime)));
}
else if ($currentcell/6>'13' AND $currentcell/6<='14')
{
$starttimetocheck=date('h:i A',strtotime('+6 hours 30 minutes',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+7 hours',strtotime($model->starttime)));
}
else if ($currentcell/6>'14' AND $currentcell/6<='15')
{
$starttimetocheck=date('h:i A',strtotime('+7 hours',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+7 hours 30 minutes',strtotime($model->starttime)));
}
else if ($currentcell/6>'15' AND $currentcell/6<='16')
{
$starttimetocheck=date('h:i A',strtotime('+7 hours 30 minutes',strtotime($model->starttime)));
$endtimetocheck=date('h:i A',strtotime('+8 hours',strtotime($model->starttime)));
}

$cellid=$currentcell;
if ($cellid==1 or $cellid==7 or $cellid==13 or $cellid==19 or $cellid==25 or $cellid==31 or $cellid==37 or $cellid==43 or $cellid==49 or $cellid==55 or $cellid==61 or $cellid==67 or $cellid==73 or $cellid==79 or $cellid==85)
{
  $tt_day='1';
}
if ($cellid==2 or $cellid==8 or $cellid==14 or $cellid==20 or $cellid==26 or $cellid==32 or $cellid==38 or $cellid==44 or $cellid==50 or $cellid==56 or $cellid==62 or $cellid==68 or $cellid==74 or $cellid==80 or $cellid==86)
{
  $tt_day='2';
}
if ($cellid==3 or $cellid==9 or $cellid==15 or $cellid==21 or $cellid==27 or $cellid==33 or $cellid==39 or $cellid==45 or $cellid==51 or $cellid==57 or $cellid==63 or $cellid==69 or $cellid==75 or $cellid==81 or $cellid==87)
{
  $tt_day='3';
}
if ($cellid==4 or $cellid==10 or $cellid==16 or $cellid==22 or $cellid==28 or $cellid==34 or $cellid==40 or $cellid==46 or $cellid==52 or $cellid==58 or $cellid==64 or $cellid==70 or $cellid==76 or $cellid==82 or $cellid==88)
{
  $tt_day='4';
}
if ($cellid==5 or $cellid==11 or $cellid==17 or $cellid==23 or $cellid==29 or $cellid==35 or $cellid==41 or $cellid==47 or $cellid==53 or $cellid==59 or $cellid==65 or $cellid==71 or $cellid==77 or $cellid==83 or $cellid==89)
{
  $tt_day='5';
}
if ($cellid==6 or $cellid==12 or $cellid==18 or $cellid==24 or $cellid==30 or $cellid==36 or $cellid==42 or $cellid==48 or $cellid==54 or $cellid==60 or $cellid==66 or $cellid==72 or $cellid==78 or $cellid==84 or $cellid==90)
{
  $tt_day='6';
}



$suruz=$starttimetocheck;
$suruendz=$endtimetocheck;

if ($model->tt_semester=='1' or $model->tt_semester=='3' or $model->tt_semester=='5' or $model->tt_semester=='7')
{
  $semestercheck="O";
}
else if ($model->tt_semester=='2' or $model->tt_semester=='4' or $model->tt_semester=='6' or $model->tt_semester=='8')
{
  $semestercheck="E";
  //$semestercheck="O";
}

######## DELETE

 if (isset($_POST["celltodelete"]))
{
$celletobedeletednow=$_POST["room"];
//echo $celletobedeletednow;
}
if (isset($_POST["combinewithcell"]) && isset($_POST["tablesheetidtocombine"]) && isset($_POST["subjectidtocombine"]) && isset($_POST["facultytocombine"]) && isset($_POST["studentgrouptocombine"]))
{


$isfacultyexistforcombineclass = SectionHouseSubjectTeacher::find()->andWhere(['shst_course_id'=>$model->tt_course_id, 'shst_batch_id'=>$model->tt_batch_id, 'shst_semester'=>$model->tt_semester, 'shst_section_house_type'=>$model->tt_section_house_type, 'shst_section_house_id'=>$model->tt_section_house_id,'shst_subject_id'=>$_POST["subjectidtocombine"],'student_group'=>$_POST["studentgrouptocombine"],'shst_teacher_id'=>$_POST["facultytocombine"],'is_status'=>'0'])->one();

if (isset($isfacultyexistforcombineclass))
{
  //echo "we entered here also";
if ($isfacultyexistforcombineclass->shst_semester=='1' or $isfacultyexistforcombineclass->shst_semester=='3' or $isfacultyexistforcombineclass->shst_semester=='5' or $isfacultyexistforcombineclass->shst_semester=='7')
{
$smsr="O";
}
else if ($isfacultyexistforcombineclass->shst_semester=='2' or $isfacultyexistforcombineclass->shst_semester=='4' or $isfacultyexistforcombineclass->shst_semester=='6' or $isfacultyexistforcombineclass->shst_semester=='8')
{
$smsr="E";
}

  $c_b = Yii::$app->getid->getId();
$c_a = $model->created_at= new \yii\db\Expression('NOW()');


$iscellthere=Tablesheetmasterbeta::find()->andWhere(['cell'=>$_POST["combinewithcell"],'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->one();

      if(isset($iscellthere->room_no) AND $iscellthere->room_no!='')
      {$room_unc=$iscellthere->room_no;}
      else
      {
      $room_unc=$_POST["roomtocombine"];
      }


Yii::$app->db->createCommand()->delete('tablesheet', ['cell'=>$_POST["combinewithcell"],'course_tt'=>$model->tt_course_id,'batch_tt' => $model->tt_batch_id,'semester_tt' => $model->tt_semester,'sectionhousetype_tt' => $model->tt_section_house_type,'sectionhousename_tt' => $model->tt_section_house_id,'tt_day' => Tablesheetmasterbeta::findOne($_POST["tablesheetidtocombine"])->tt_day,'timefrom' => Tablesheetmasterbeta::findOne($_POST["tablesheetidtocombine"])->timefrom,'timeto' => Tablesheetmasterbeta::findOne($_POST["tablesheetidtocombine"])->timeto])->execute();

if(isset($_POST["stringtocombine"]) AND $_POST["stringtocombine"]!='')
{
$st_ringtocombine=$_POST["stringtocombine"]."JollYLlB";
}
else
{
$st_ringtocombine="";    
}
Yii::$app->db->createCommand()->insert('tablesheet', ['cell'=>$_POST["combinewithcell"],'course_tt'=>$model->tt_course_id,'batch_tt' => $model->tt_batch_id,'semester_tt' => $model->tt_semester,'sectionhousetype_tt' => $model->tt_section_house_type,'sectionhousename_tt' => $model->tt_section_house_id,'subject_tt' => $_POST["subjectidtocombine"],'faculty_namett'=>$_POST["facultytocombine"],'faculty_typett' => $isfacultyexistforcombineclass->teacher_type,  'student_group'=>$_POST["studentgrouptocombine"],'tt_day' => Tablesheetmasterbeta::findOne($_POST["tablesheetidtocombine"])->tt_day,'timefrom' => Tablesheetmasterbeta::findOne($_POST["tablesheetidtocombine"])->timefrom,'timeto' => Tablesheetmasterbeta::findOne($_POST["tablesheetidtocombine"])->timeto,'room_no'=>$room_unc,'created_at'=>$c_a,'created_by'=>$c_b,'randstring'=>$st_ringtocombine])->execute();
}


}
####################


//echo 'make 30 minute '.$totalcells.' cells for total '.$hours.':'.$mins;  
    ?>
  
  
<!DOCTYPE html>
<html>
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title>
    Time Table Management System
  </title>
  
      <script src="http://code.jquery.com/jquery-1.10.2.js"></script>
   
    
    
  <script src="newscript.js"></script>
  
  <link rel="stylesheet" type="text/css" href="style.css">
  
    
  
</head>
<body>

<div class="Table">
    <div class="Title">
  <p> </p>
        <p><h3 style="color:#1C7E7E;"><?php echo Html::img(Yii::$app->urlManager->createUrl('/site/loadimage'), ['style'=>'width:70px; height:50px']); ?>&nbsp;<strong>Gandhi Institute for Technology (GIFT) Autonomous College<br><font color="#900C3F">Time Table</font></strong></h3></p>
    <p style="color:#FF5733;font-family: verdana,arial,sans-serif;"><?php
    if($model->tt_semester==1){$display_sem="1<sup>ST</sup> Semester";}
    else if($model->tt_semester==2){$display_sem="2<sup>ND</sup> Semester";}
    else if($model->tt_semester==3){$display_sem="3<sup>RD</sup> Semester";}
    else
    {$display_sem="$model->tt_semester<sup>TH</sup> Semester";}
    
    echo Batches::findone($model->tt_batch_id)->batch_name." / ".$display_sem." / ";
if ($model->tt_section_house_type=='S'){echo SectionDefined::findone($model->tt_section_house_id)->section_name;}
if ($model->tt_section_house_type=='H'){echo HouseDefined::findone($model->tt_section_house_id)->section_name;}
?>
    </P>
    <p align="right">
    
  </p>
    </div>


<table><tr>
<td valign="top">

<table><tr></tr>

  </table></td>

<td valign="top">

    <div class="Heading">
        <div class="Cell">
            <p>Time/Day<br><br><i class="fa fa-coffee" style="font-size:40px;color:#9FA69C"></i></p>
        </div>
        <div class="Cell">
            <p>  M o n d a y  <br>
           <?php
           
           $current_now_st=Timetablemaster::find()->andWhere(['tt_id'=>$model->tt_id])->one();
           
            if($current_now_st->break_time_start_1=="09:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=1>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_1' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM' selected>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_1=="10:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=1>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_1' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM' selected>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}
           
           else if($current_now_st->break_time_start_1=="10:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=1>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_1' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM' selected>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}
else if($current_now_st->break_time_start_1=="10:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=1>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_1' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM' selected>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_1=="11:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=1>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_1' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM' selected>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_1=="11:15 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=1>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_1' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM' selected>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_1=="11:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=1>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_1' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM' selected>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_1=="11:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=1>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_1' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM' selected>11:45 AM</option></select></div>

</form>";
}
else
{
 echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=1>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_1' onchange='this.form.submit()'><option value='' selected>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";   
}

?>
            </p>
        </div>
        <div class="Cell">
            <p>  T u e s d a y  <br>
            <?php
            if($current_now_st->break_time_start_2=="09:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=2>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_2' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM' selected>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_2=="10:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=2>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_2' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM' selected>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

            else if($current_now_st->break_time_start_2=="10:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=2>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_2' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM' selected>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}
else if($current_now_st->break_time_start_2=="10:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=2>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_2' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM' selected>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_2=="11:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=2>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_2' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM' selected>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_2=="11:15 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=2>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_2' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM' selected>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_2=="11:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=2>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_2' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM' selected>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_2=="11:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=2>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_2' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM' selected>11:45 AM</option></select></div>

</form>";
}
else
{
 echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=2>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_2' onchange='this.form.submit()'><option value='' selected>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";   
}

?>
            </p>
        </div>
        <div class="Cell">
            <p>  W e d n e s d a y<br>
             <?php
             if($current_now_st->break_time_start_3=="09:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=3>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_3' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM' selected>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_3=="10:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=3>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_3' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM' selected>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}
            else if($current_now_st->break_time_start_3=="10:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=3>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_3' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM' selected>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}
else if($current_now_st->break_time_start_3=="10:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=3>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_3' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM' selected>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_3=="11:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=3>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_3' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM' selected>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_3=="11:15 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=3>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_3' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM' selected>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_3=="11:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=3>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_3' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM' selected>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_3=="11:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=3>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_3' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM' selected>11:45 AM</option></select></div>

</form>";
}
else
{
 echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=3>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_3' onchange='this.form.submit()'><option value='' selected>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";   
}

?></p>
        </div>
    <div class="Cell">
            <p>  T h r u s d a y  <br>
             <?php
             if($current_now_st->break_time_start_4=="09:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=4>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_4' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM' selected>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_4=="10:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=4>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_4' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM' selected>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

            else if($current_now_st->break_time_start_4=="10:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=4>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_4' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM' selected>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}
else if($current_now_st->break_time_start_4=="10:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=4>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_4' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM' selected>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_4=="11:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=4>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_4' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM' selected>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_4=="11:15 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=4>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_4' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM' selected>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_4=="11:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=4>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_4' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM' selected>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_4=="11:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=4>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_4' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM' selected>11:45 AM</option></select></div>

</form>";
}
else
{
 echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=4>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_4' onchange='this.form.submit()'><option value='' selected>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";   
}

?></p>
        </div>
        <div class="Cell">
            <p>  F  r  i  d  a  y  <br>
             <?php
             if($current_now_st->break_time_start_5=="09:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=5>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_5' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM' selected>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_5=="10:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=5>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_5' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM' selected>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}
            else if($current_now_st->break_time_start_5=="10:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=5>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_5' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM' selected>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}
else if($current_now_st->break_time_start_5=="10:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=5>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_5' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM' selected>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_5=="11:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=5>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_5' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM' selected>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_5=="11:15 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=5>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_5' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM' selected>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_5=="11:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=5>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_5' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM' selected>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_5=="11:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=5>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_5' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM' selected>11:45 AM</option></select></div>

</form>";
}
else
{
 echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=5>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_5' onchange='this.form.submit()'><option value='' selected>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";   
}

?>
            </p>
        </div>
        <div class="Cell">
            <p>  S a t u r d a y  <br>
             <?php
             
             if($current_now_st->break_time_start_6=="09:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=6>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_6' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM' selected>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_6=="10:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=6>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_6' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM' selected>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

            else if($current_now_st->break_time_start_6=="10:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=6>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_6' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM' selected>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}
else if($current_now_st->break_time_start_6=="10:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=6>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_6' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM' selected>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_6=="11:00 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=6>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_6' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM' selected>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_6=="11:15 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=6>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_6' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM' selected>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_6=="11:30 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=6>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_6' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM' selected>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";
}

else if($current_now_st->break_time_start_6=="11:45 AM")
           {
           echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=6>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_6' onchange='this.form.submit()'><option value=''>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM' selected>11:45 AM</option></select></div>

</form>";
}
else
{
 echo "<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='breaktoupdate' value=6>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='break_time_start_6' onchange='this.form.submit()'><option value='' selected>---</option><option value='09:30 AM'>09:30 AM</option><option value='10:00 AM'>10:00 AM</option><option value='10:30 AM'>10:30 AM</option><option value='10:45 AM'>10:45 AM</option><option value='11:00 AM'>11:00 AM</option><option value='11:15 AM'>11:15 AM</option><option value='11:30 AM'>11:30 AM</option><option value='11:45 AM'>11:45 AM</option></select></div>

</form>";   
}

?></p>
        </div>
    </div>

  <script type="text/javascript">
function doSomething(clicked_id) {
  clicked_id++;
  location.href = 'index.php?r=academics%2Fmanagetimetable%2Fallotment&id=<?php echo $model->tt_id;?>&cell='+ clicked_id;

}
</script>


<?php


for ($z=0; $z < $totalcells; $z++) { 
  $cid=$z*6;
  $id0=$cid;
  if($id0=='0'){$id0="00";}
  if($id0=='6'){$id0="06";}
  $id1=$cid+1;
  if($id1=='1'){$id1="01";}
  if($id1=='7'){$id1="07";}
  $id2=$cid+2;
  if($id2=='2'){$id2="02";}
  if($id2=='8'){$id2="08";}
  $id3=$cid+3;
  if($id3=='3'){$id3="03";}
  if($id3=='9'){$id3="09";}
  $id4=$cid+4;
  if($id4=='4'){$id4="04";}
  $id5=$cid+5;
  if($id5=='5'){$id5="05";}

  if ($z=='0'){$cenvertedstartTime=$model->starttime;
    $cenvertedendTime = date('h:i A',strtotime('+30 minutes',strtotime($model->starttime)));

    
  }
  else{
    $cenvertedstartTime=$cenvertedendTime;
    $cenvertedendTime = date('h:i A',strtotime('+30 minutes',strtotime($cenvertedstartTime)));
  }


  
?>
  <div class="Row">
        <div class="Cell">
            <p><?php echo $cenvertedstartTime."-".$cenvertedendTime;?></p>
        </div>
<?php
if ($cenvertedstartTime == $model->lunch_time_start or $cenvertedendTime == $model->lunch_time_end)
{
?>
<div class="Cell">
            <p><strong><font color="#B44B23">LUNCH</font></strong></p>
        </div>
            <div class="Cell">
            <p><strong><font color="#B44B23">LUNCH</font></strong></p>
        </div>
              <div class="Cell">
            <p><strong><font color="#B44B23">LUNCH</font></strong></p>
        </div>
            <div class="Cell">
            <p><strong><font color="#B44B23">LUNCH</font></strong></p>
        </div>
          <div class="Cell">
            <p><strong><font color="#B44B23">LUNCH</font></strong></p>
        </div>
            <div class="Cell">
            <p><strong><font color="#B44B23">LUNCH</font></strong></p>
        </div>
        
    </div>
<?php
}
else
{

$a=$id0+1;
$b=$id1+1;
$c=$id2+1;
$d=$id3+1;
$e=$id4+1;
$f=$id5+1;

$existingdataintimetable1 = Tablesheetmasterbeta::find()->andWhere(['cell'=>$a,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();

$existingdataintimetable2 = Tablesheetmasterbeta::find()->andWhere(['cell'=>$b,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();

$existingdataintimetable3 = Tablesheetmasterbeta::find()->andWhere(['cell'=>$c,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();

$existingdataintimetable4 = Tablesheetmasterbeta::find()->andWhere(['cell'=>$d,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();

$existingdataintimetable5 = Tablesheetmasterbeta::find()->andWhere(['cell'=>$e,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();

$existingdataintimetable6 = Tablesheetmasterbeta::find()->andWhere(['cell'=>$f,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();
  

if ($id0+1==$currentcell)
{
?>
<div class="Cell" id="<?php echo"$id0";?>" style="background-color: lightblue;" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable1)){
    $c_eee=0;
foreach ($existingdataintimetable1 as $ke1 => $va1) {
    if(RoomsDefined::findOne(['room_no'=>$va1->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $c_eee++;
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va1->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va1->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va1->subject_tt)->subject_alias."&nbsp;(".$va1->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va1->room_no;
    }
    else
    {
        if($va1->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va1->room_no;
    }}
    else
    {
     if(Subjects::findOne($va1->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va1->subject_tt)->subject_alias."&nbsp;(".$va1->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va1->room_no;
    }
    else
    {
        if($va1->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va1->room_no;
    }    
    }
    echo "</font>";
  } 
}

if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id0%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id0%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id0%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id0%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id0%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id0%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?>
                         
            </p>
        </div>
<?php
}
else
{
?>
<div class="Cell" id="<?php echo"$id0";?>" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable1)){
    $c_eee=0;
foreach ($existingdataintimetable1 as $ke1 => $va1) {
 $c_eee++;
 if(RoomsDefined::findOne(['room_no'=>$va1->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va1->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va1->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va1->subject_tt)->subject_alias."&nbsp;(".$va1->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va1->room_no;
    }
    else
    {
        if($va1->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va1->room_no;
    }}
    else
    {
     if(Subjects::findOne($va1->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va1->subject_tt)->subject_alias."&nbsp;(".$va1->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va1->room_no;
    }
    else
    {
        if($va1->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va1->room_no;
    }    
    }
    echo "</font>";
  } 
}
   if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id0%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id0%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id0%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id0%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id0%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id0%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}

        ?>
              
            </p>
        </div>
<?php
}

if ($id1+1==$currentcell)
{
?>
<div class="Cell" id="<?php echo"$id1";?>" style="background-color: lightblue;" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable2)){
    $c_eee=0;
foreach ($existingdataintimetable2 as $ke2 => $va2) {
   $c_eee++;
   if(RoomsDefined::findOne(['room_no'=>$va2->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va2->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va2->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va2->subject_tt)->subject_alias."&nbsp;(".$va2->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va2->room_no;
    }
    else
    {
        if($va2->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va2->room_no;
    }}
    else
    {
     if(Subjects::findOne($va2->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va2->subject_tt)->subject_alias."&nbsp;(".$va2->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va2->room_no;
    }
    else
    {
        if($va2->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va2->room_no;
    }    
    }
    echo "</font>";
  } 
}
if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id1%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id1%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id1%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id1%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id1%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id1%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?>
              
            </p>
        </div>
<?php
}
else
{
?>
<div class="Cell" id="<?php echo"$id1";?>" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable2)){
    $c_eee=0;
foreach ($existingdataintimetable2 as $ke2 => $va2) {
    if(RoomsDefined::findOne(['room_no'=>$va2->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
     $c_eee++;
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va2->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va2->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va2->subject_tt)->subject_alias."&nbsp;(".$va2->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va2->room_no;
    }
    else
    {
        if($va2->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va2->room_no;
    }}
    else
    {
     if(Subjects::findOne($va2->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va2->subject_tt)->subject_alias."&nbsp;(".$va2->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va2->room_no;
    }
    else
    {
        if($va2->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va2->room_no;
    }    
    }
    echo "</font>";
  } 
}

if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id1%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id1%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id1%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id1%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id1%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id1%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?></p>
        </div>
<?php
}

if ($id2+1==$currentcell)
{
?>
<div class="Cell" id="<?php echo"$id2";?>" style="background-color: lightblue;" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable3)){
    $c_eee=0;
foreach ($existingdataintimetable3 as $ke3 => $va3) {
     $c_eee++;
     if(RoomsDefined::findOne(['room_no'=>$va3->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va3->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va3->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va3->subject_tt)->subject_alias."&nbsp;(".$va3->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va3->room_no;
    }
    else
    {
        if($va3->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va3->room_no;
    }}
    else
    {
     if(Subjects::findOne($va3->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va3->subject_tt)->subject_alias."&nbsp;(".$va3->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va3->room_no;
    }
    else
    {
         if($va3->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va3->room_no;
    }    
    }
    echo "</font>";
  } 
}
if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id2%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id2%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id2%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id2%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id2%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id2%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?></i></p>
        </div>
<?php
}
else
{
?>
<div class="Cell" id="<?php echo"$id2";?>" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable3)){
    $c_eee=0;
foreach ($existingdataintimetable3 as $ke3 => $va3) {
     $c_eee++;
     if(RoomsDefined::findOne(['room_no'=>$va3->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va3->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va3->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va3->subject_tt)->subject_alias."&nbsp;(".$va3->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va3->room_no;
    }
    else
    {
         if($va3->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va3->room_no;
    }}
    else
    {
     if(Subjects::findOne($va3->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va3->subject_tt)->subject_alias."&nbsp;(".$va3->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va3->room_no;
    }
    else
    {
         if($va3->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va3->room_no;
    }    
    }
    echo "</font>";
  } 
}
if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id2%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id2%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id2%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id2%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id2%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id2%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?></i></p>
        </div>
<?php
}
if ($id3+1==$currentcell)
{
?>
<div class="Cell" id="<?php echo"$id3";?>" style="background-color: lightblue;" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable4)){
    $c_eee=0;
foreach ($existingdataintimetable4 as $ke4 => $va4) {
    $c_eee++;
    if(RoomsDefined::findOne(['room_no'=>$va4->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va4->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va4->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va4->subject_tt)->subject_alias."&nbsp;(".$va4->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va4->room_no;
    }
    else
    {
         if($va4->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va4->room_no;
    }}
    else
    {
     if(Subjects::findOne($va4->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va4->subject_tt)->subject_alias."&nbsp;(".$va4->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va4->room_no;
    }
    else
    {
        if($va4->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va4->room_no;
    }    
    }
    echo "</font>";
  } 
}
if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id3%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id3%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id3%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id3%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id3%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id3%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?></i></p>
        </div>
<?php
}
else
{
?>
<div class="Cell" id="<?php echo"$id3";?>" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable4)){
    $c_eee=0;
foreach ($existingdataintimetable4 as $ke4 => $va4) {
     $c_eee++;
     if(RoomsDefined::findOne(['room_no'=>$va4->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va4->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va4->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va4->subject_tt)->subject_alias."&nbsp;(".$va4->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va4->room_no;
    }
    else
    {
        if($va4->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va4->room_no;
    }}
    else
    {
     if(Subjects::findOne($va4->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va4->subject_tt)->subject_alias."&nbsp;(".$va4->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va4->room_no;
    }
    else
    {
        if($va4->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va4->room_no;
    }    
    }
    echo "</font>";
  } 
}
if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id3%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id3%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id3%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id3%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id3%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id3%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?></i></p>
        </div>
<?php
}
if ($id4+1==$currentcell)
{
?>
<div class="Cell" id="<?php echo"$id4";?>" style="background-color: lightblue;" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable5)){
    $c_eee=0;
foreach ($existingdataintimetable5 as $ke5 => $va5) {
    $c_eee++;
    if(RoomsDefined::findOne(['room_no'=>$va5->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va5->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va5->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va5->subject_tt)->subject_alias."&nbsp;(".$va5->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va5->room_no;
    }
    else
    {
        if($va5->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va5->room_no;
    }}
    else
    {
     if(Subjects::findOne($va5->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va5->subject_tt)->subject_alias."&nbsp;(".$va5->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va5->room_no;
    }
    else
    {
         if($va5->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va5->room_no;
    }    
    }
    echo "</font>";
  } 
}
if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id4%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id4%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id4%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id4%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id4%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id4%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?></i></p>
        </div>
<?php
}
else
{
?>
<div class="Cell" id="<?php echo"$id4";?>" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable5)){
    $c_eee=0;
foreach ($existingdataintimetable5 as $ke5 => $va5) {
    $c_eee++;
    if(RoomsDefined::findOne(['room_no'=>$va5->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va5->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va5->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va5->subject_tt)->subject_alias."&nbsp;(".$va5->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va5->room_no;
    }
    else
    {
         if($va5->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va5->room_no;
    }}
    else
    {
     if(Subjects::findOne($va5->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va5->subject_tt)->subject_alias."&nbsp;(".$va5->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va5->room_no;
    }
    else
    {
         if($va5->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va5->room_no;
    }    
    }
    echo "</font>";
  } 
}
if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id4%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id4%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id4%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id4%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id4%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id4%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?></i></p>
        </div>
<?php
}
if ($id5+1==$currentcell)
{
?>
<div class="Cell" id="<?php echo"$id5";?>" style="background-color: lightblue;" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable6)){
    $c_eee=0;
foreach ($existingdataintimetable6 as $ke6 => $va6) {
    $c_eee++;
    if(RoomsDefined::findOne(['room_no'=>$va6->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va6->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va6->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va6->subject_tt)->subject_alias."&nbsp;(".$va6->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va6->room_no;
    }
    else
    {
         if($va6->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va6->room_no;
    }}
    else
    {
     if(Subjects::findOne($va6->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va6->subject_tt)->subject_alias."&nbsp;(".$va6->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va6->room_no;
    }
    else
    {
        if($va6->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va6->room_no;
    }    
    }
    echo "</font>";
  } 
}
if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id5%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id5%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id5%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id5%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id5%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id5%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?></i></p>
        </div>
<?php
}
else
{
?>
<div class="Cell" id="<?php echo"$id5";?>" onclick="doSomething(this.id);this.style.background='#000000';">
            <p><?php 
if(isset($existingdataintimetable6)){
    $c_eee=0;
foreach ($existingdataintimetable6 as $ke6 => $va6) {
    $c_eee++;
    if(RoomsDefined::findOne(['room_no'=>$va6->room_no])->room_type=='Lab')
    {
        echo "<font color='#286BB9'>";
    }
    $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va6->faculty_namett])->one();
    if($c_eee==1)
    {
    if(Subjects::findOne($va6->subject_tt)->subject_alias)
    {
    echo Subjects::findOne($va6->subject_tt)->subject_alias."&nbsp;(".$va6->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va6->room_no;
    }
    else
    {
        if($va6->room_no==303)
        {
            echo "<b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo $va6->room_no;
    }}
    else
    {
     if(Subjects::findOne($va6->subject_tt)->subject_alias)
    {
    echo ", ".Subjects::findOne($va6->subject_tt)->subject_alias."&nbsp;(".$va6->student_group.")<br>".$ename->emp_first_name."&nbsp;".$ename->emp_middle_name."&nbsp;".$ename->emp_last_name."<br>Room&nbsp;No.-".$va6->room_no;
    }
    else
    {
        if($va6->room_no==303)
        {
            echo ", <b><font color=\"red\">LIBRARY</font></b>";
        }
        else
    echo ", ".$va6->room_no;
    }    
    }
    echo "</font>";
  } 
}
if ($cenvertedstartTime == $model->hobby_time_start or $cenvertedendTime == $model->hobby_time_end or (strtotime($cenvertedstartTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedstartTime)<strtotime($model->hobby_time_end)) or (strtotime($cenvertedendTime)>strtotime($model->hobby_time_start) AND strtotime($cenvertedendTime)<strtotime($model->hobby_time_end)))
{
  if ($model->hobby_day=='1' AND $id5%6=='0'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='2' AND $id5%6=='1'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='3' AND $id5%6=='2'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='4' AND $id5%6=='3'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='5' AND $id5%6=='4'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}
  if ($model->hobby_day=='6' AND $id5%6=='5'){echo "<font color='#900C3F'><strong>HOBBY&nbsp;CLASS</strong></font>";}

}
            ?></i></p>
        </div>
<?php
}
?>





            
        
    </div>
  <?php
}
 
}

?>


    

    
      
      <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

<style type="text/css">
#draggable {
  width:100%;
  height:auto;
  background-color:#2E2E2E;
  }
 #success{
  background-color:#dbe398;
  font-weight: bold;
  color: blue;
  }
</style>
<!--
    <script>
        $(function() {
            $( "#draggable" ).draggable();
        });
      </script>
    -->
<!--
<div id="draggable">
-->
<br>
<div id="success"></div>
<!--
<div onmouseover="$( '#draggable' ).draggable('enable');">
<br><br></div>
     -->
     <style>
         
.__table {
  border-collapse: collapse;
  width: 100%;
  margin: 20px auto;
  border: 1px solid;
}
.__table tr td {
  border: 1px solid #ddd;
  padding: 5px;
}
.__table tr.parent td {
  cursor: pointer;
  }
.__table tr.child td {
  color: #062D3E;
  background-color:#F4FBFB;
}
.__table tr.child.hidden {
  display: none;
}
 
  .__table th, .__table td { padding: 5px; border: solid 1px #777;}
  
  
</style>
     
<?php






$letter = 'a';
$seven="0";
###BELOW ADDED ON 03-01-2022###
$queryfetch_teacher_distinct = SectionHouseSubjectTeacher::find()->joinWith('facultyBy')->distinct('shst_teacher_id')->andWhere(['shst_course_id'=>$model->tt_course_id, 'shst_batch_id'=>$model->tt_batch_id, 'shst_semester'=>$model->tt_semester, 'shst_section_house_type'=>$model->tt_section_house_type, 'shst_section_house_id'=>$model->tt_section_house_id])->orderBy(['emp_first_name'=>SORT_ASC])->groupBy(['shst_teacher_id'])->all();
if(!is_null($queryfetch_teacher_distinct))
{
    echo "<table  class='__table' style='width: 80% !important; max-width:100%; white-space:nowrap;margin-left: auto; margin-right: auto;'>";
  
  echo "<thead><tr><th style='background-color: #E6EAE5;' rowspan='2'>Sl</th><th style='background-color: #E6EAE5;' rowspan='2'>Faculty Name</th><th style='background-color: #E6EAE5;' rowspan='2'>Subject Name</th><th style='background-color: #E6EAE5;' rowspan='2'>Group</th><th style='background-color: #E6EAE5;' rowspan='2'>Type</th><th style='background-color: #E6EAE5;' rowspan='2'>Hours as per<br>Syllabus</th><th style='background-color: #E6EAE5;' rowspan='2'>Hours<br>Assigned</th><th style='background-color: #E6EAE5;' rowspan='2'>Hours<br>Left</th><th style='background-color: #E6EAE5;' colspan='2'>Total Hours<br>(for this Section<br>as per Syllabus)</th><th style='background-color: #E6EAE5;' rowspan='2'>Total Hours<br>Assigned<br>in this<br>Section</th><th style='background-color: #E6EAE5;' colspan='2'>Total Hours<br>(for current<br>Semester<br>as per<br> Syllabus)</th><th style='background-color: #E6EAE5;' rowspan='2'>Total Hours<br>Assigned<br>in current<br>Semester</th></tr>
  
  
  <tr><th style='background-color: #EFF6EE;'>Default<br>Hours</th><th style='background-color: #EFF6EE;'>Hours<br>Left</th><th style='background-color: #EFF6EE;'>Default<br>Hours</th><th style='background-color: #EFF6EE;'>Hours<br>Left</th></tr>
  </thead><tbody>";
  
  
  
  
    foreach($queryfetch_teacher_distinct as $q_t_d)
    {
    if($q_t_d->facultyBy->emp_title=="Dr."){$e_m_p_name=$q_t_d->facultyBy->emp_title." ".$q_t_d->facultyBy->emp_first_name." ".$q_t_d->facultyBy->emp_middle_name." ".$q_t_d->facultyBy->emp_last_name;}
    else
    {
    $e_m_p_name=$q_t_d->facultyBy->emp_first_name." ".$q_t_d->facultyBy->emp_middle_name." ".$q_t_d->facultyBy->emp_last_name;    
    }
    
    ###########SHIFT######
  $first_shift1="07:30 AM";
  $first_shift2="08:00 AM";
  $first_shift3="08:30 AM";
  
  $second_shift1="03:00 PM";
  $second_shift2="03:30 PM";
  $second_shift3="04:00 PM";
  $second_shift3="04:30 PM";
  $suru=$starttimetocheck;
  $suruend=$endtimetocheck;
  if($suru==$first_shift1 OR $suru==$first_shift2 OR $suru==$first_shift3)
  {
   $myloadatthistimeinfirstshift = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$q_t_d->shst_teacher_id,'tt_day'=>$tt_day])->andWhere(['OR',['timefrom'=>$second_shift1],['timefrom'=>$second_shift2],['timefrom'=>$second_shift3],['timefrom'=>$second_shift4]])->all();
  }
  if($suru==$second_shift1 OR $suru==$second_shift2 OR $suru==$second_shift3 OR $suru==$second_shift4)
  {
   $myloadatthistimeinsecondshift = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$q_t_d->shst_teacher_id,'tt_day'=>$tt_day])->andWhere(['OR',['timefrom'=>$first_shift1],['timefrom'=>$first_shift2],['timefrom'=>$first_shift3]])->all();
  }
  
  $shift_warning="";
 if(!is_null($myloadatthistimeinfirstshift)){
  if(count($myloadatthistimeinfirstshift)>0)
  {
      $shift_warning="<br><span style='font-weight:900;font-size:10px;color:#900C3F'>(Has Class in 2nd Shift)</span>";
  }
  }
  if(!is_null($myloadatthistimeinsecondshift)){
  if(count($myloadatthistimeinsecondshift)>0)
  {
      $shift_warning="<br><span style='font-weight:900;font-size:10px;color:#900C3F'>(Has Class in 1st Shift)</span>";
  }}
    
    ######################
        $queryfetch_subject_assigned_to_faculty = SectionHouseSubjectTeacher::find()->joinWith('subjectBy')->andWhere(['shst_course_id'=>$model->tt_course_id, 'shst_batch_id'=>$model->tt_batch_id, 'shst_semester'=>$model->tt_semester, 'shst_section_house_type'=>$model->tt_section_house_type, 'shst_section_house_id'=>$model->tt_section_house_id,'shst_teacher_id'=>$q_t_d->shst_teacher_id])->orderBy(['subject_name'=>SORT_ASC])->all();
        $noofhoursaspersyllabus_forthisfaculty=0;
         if(!is_null($queryfetch_subject_assigned_to_faculty))
{
 foreach($queryfetch_subject_assigned_to_faculty as $q_s_a_t_f)
 {
     $noofhoursaspersyllabus_forthisfaculty+=SubjectClass::findOne(['cs_course_id'=>$model->tt_course_id, 'cs_batch_id'=>$model->tt_batch_id, 'cs_semester'=>$model->tt_semester, 'cs_section_house_type'=>$model->tt_section_house_type, 'cs_section_house_id'=>$model->tt_section_house_id, 'cs_subject_id'=>$q_s_a_t_f->shst_subject_id])->cs_teaching_hours;
 }
}
        
         $noofhoursasperallotment_forfaculty_this_section=Tablesheet::find()->andWhere(['course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id,'faculty_namett'=>$q_t_d->shst_teacher_id])->count();
    
    $noofhoursasperallotment_forfaculty_this_section=$noofhoursasperallotment_forfaculty_this_section*0.5;
    
    if($noofhoursasperallotment_forfaculty_this_section>$noofhoursaspersyllabus_forthisfaculty or $noofhoursasperallotment_forfaculty_this_section<$noofhoursaspersyllabus_forthisfaculty)
    {
        $font_color="#FF5733";
    }
    else
    {
        $font_color="#000000";
    }
    
    $hours_left=$noofhoursaspersyllabus_forthisfaculty-$noofhoursasperallotment_forfaculty_this_section;
    if($hours_left==0)
    {
     $le_h_display="<th style='background-color: #F6F6ED;'><font color='#36833F'><font color='#87878B'>$hours_left</font></th>";   
    }
    else if($hours_left>0)
    {
    $le_h_display="<th style='background-color: #D0E7CA;'><font color='#36833F'>$hours_left</font></th>"; 
    
    }
    else
    {
    $le_h_display="<th style='background-color: #F6DED1;'><font color='#E69957'>$hours_left</font></th>";       
    }
    
    
    $noofhoursaspersyllabus_forthisfaculty_this_sem=0;
    ###
    $queryfetch_subject_assigned_to_faculty_for_semester = SectionHouseSubjectTeacher::find()->joinWith('activesemBy')->andWhere(['shst_teacher_id'=>$q_t_d->shst_teacher_id])->all();
    if(!is_null($queryfetch_subject_assigned_to_faculty_for_semester))
    {
        foreach($queryfetch_subject_assigned_to_faculty_for_semester as $q_s_a_t_f_f_s)
        {
         $noofhoursaspersyllabus_forthisfaculty_this_sem+=SubjectClass::findOne(['cs_course_id'=>$q_s_a_t_f_f_s->shst_course_id, 'cs_batch_id'=>$q_s_a_t_f_f_s->shst_batch_id, 'cs_semester'=>$q_s_a_t_f_f_s->shst_semester, 'cs_section_house_type'=>$q_s_a_t_f_f_s->shst_section_house_type, 'cs_section_house_id'=>$q_s_a_t_f_f_s->shst_section_house_id, 'cs_subject_id'=>$q_s_a_t_f_f_s->shst_subject_id])->cs_teaching_hours;   
        }
    }
    
    
    $noofhoursasperallotment_forfaculty_this_section_sem=Tablesheet::find()->andWhere(['faculty_namett'=>$q_t_d->shst_teacher_id])->count();
    
    $noofhoursasperallotment_forfaculty_this_section_sem=$noofhoursasperallotment_forfaculty_this_section_sem*0.5;
    
    if($noofhoursasperallotment_forfaculty_this_section_sem>$$noofhoursaspersyllabus_forthisfaculty_this_sem or $noofhoursasperallotment_forfaculty_this_section_sem<$$noofhoursaspersyllabus_forthisfaculty_this_sem)
    {
        $font_color="#FF5733";
    }
    else
    {
        $font_color="#000000";
    }
    
    $hours_left_sem=$noofhoursaspersyllabus_forthisfaculty_this_sem-$noofhoursasperallotment_forfaculty_this_section_sem;
    if($hours_left_sem==0)
    {
     $le_h_display_sem="<th style='background-color: #F6F6ED;'><font color='#36833F'><font color='#87878B'>$hours_left_sem</font></th>";   
    }
    else if($hours_left_sem>0)
    {
    $le_h_display_sem="<th style='background-color: #D0E7CA;'><font color='#36833F'>$hours_left_sem</font></th>"; 
    
    }
    else
    {
    $le_h_display_sem="<th style='background-color: #F6DED1;'><font color='#E69957'>$hours_left_sem</font></th>";       
    }
    ###
    if($q_t_d->facultyBy->emp_gender=='MALE')
    {
        $seven++;
    echo "<tr class=\"parent\" data-child=\"john-$seven\"><th style='background-color: #F6F6ED;cursor: pointer;'>$seven</th><th  style='background-color: #F6F6ED;cursor: pointer;' id=\"wifi-$seven\"><i class=\"fa fa-male\"></i>&nbsp;&nbsp;".$e_m_p_name."".$shift_warning."</th><th style='background-color: #F6F6ED;' colspan='6'></th><th style='background-color: #F6F6ED;'>$noofhoursaspersyllabus_forthisfaculty</th>$le_h_display<th style='background-color: #F6F6ED;'><font color='$font_color'>$noofhoursasperallotment_forfaculty_this_section</font></th><th style='background-color: #F6F6ED;cursor: pointer;'>$noofhoursaspersyllabus_forthisfaculty_this_sem</th>$le_h_display_sem<th style='background-color: #F6F6ED;cursor: pointer;'>$noofhoursasperallotment_forfaculty_this_section_sem</th></tr>";
    }
    else
    {
        $seven++;
    echo "<tr class=\"parent\" data-child=\"john-$seven\"><th style='background-color: #F6F6ED;cursor: pointer;'>$seven</th><th style='background-color: #F6F6ED;cursor: pointer;' id=\"wifi-$seven\"><i class=\"fa fa-female\"></i>&nbsp;&nbsp;".$e_m_p_name."".$shift_warning."</th><th style='background-color: #F6F6ED;' colspan='6'></th><th style='background-color: #F6F6ED;'>$noofhoursaspersyllabus_forthisfaculty</th>$le_h_display<th style='background-color: #F6F6ED;'><font color='$font_color'>$noofhoursasperallotment_forfaculty_this_section</font></th><th style='background-color: #F6F6ED;cursor: pointer;'>$noofhoursaspersyllabus_forthisfaculty_this_sem</th>$le_h_display_sem<th style='background-color: #F6F6ED;cursor: pointer;'>$noofhoursasperallotment_forfaculty_this_section_sem</th></tr>";    
    }
    ##
    $is_there_options=0;
    if(!is_null($queryfetch_subject_assigned_to_faculty))
{
 foreach($queryfetch_subject_assigned_to_faculty as $q_s_a_t_f)
 {
     unset($allotment_action);
     $allotment_action="";
     if($q_s_a_t_f->subjectBy->subject_type=='L'){$s_type="<font color='purple'>".$q_s_a_t_f->subjectBy->subject_type."</font>";}
         else
         {$s_type=$q_s_a_t_f->subjectBy->subject_type;}
         
         $noofhoursaspersyllabus=SubjectClass::findOne(['cs_course_id'=>$model->tt_course_id, 'cs_batch_id'=>$model->tt_batch_id, 'cs_semester'=>$model->tt_semester, 'cs_section_house_type'=>$model->tt_section_house_type, 'cs_section_house_id'=>$model->tt_section_house_id, 'cs_subject_id'=>$q_s_a_t_f->shst_subject_id])->cs_teaching_hours;
         $noofhoursasperallotment=Tablesheet::find()->andWhere(['course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id, 'subject_tt'=>$q_s_a_t_f->shst_subject_id,'student_group'=>$q_s_a_t_f->student_group,'faculty_namett'=>$q_t_d->shst_teacher_id])->count();
         $noofhoursasperallotment=$noofhoursasperallotment*0.5;
         
         $noofhoursasperallotment_left=$noofhoursaspersyllabus-$noofhoursasperallotment;
         
         if($noofhoursasperallotment_left==0){$pr_nt="<td class='text-left'><font color='#DBD7D1'>".$noofhoursasperallotment_left."</font></td>";}
         else if($noofhoursasperallotment_left>0){$pr_nt="<td class='text-left' style='background-color:#166E64'><font color='#DBD7D1'>".$noofhoursasperallotment_left."</font></td>";}
         else {$pr_nt="<td class='text-left' style='background-color:#F3E0D4'><font color='#FF5733'>".$noofhoursasperallotment_left."</font></td>";}
          
            if($q_s_a_t_f->duration=='1'){$dur_display="<option value=''>-:-</option><option value='1' selected>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option>";}   
            else if($q_s_a_t_f->duration=='1.5'){$dur_display="<option value=''>-:-</option><option value='1'>1 Hour</option><option value='1.5' selected>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option>";}   
            else if($q_s_a_t_f->duration=='2'){$dur_display="<option value=''>-:-</option><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2' selected>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option>";}   
            else if($q_s_a_t_f->duration=='2.5'){$dur_display="<option value=''>-:-</option><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5' selected>2:30 Hour</option><option value='3'>3 Hour</option>";} 
            else if($q_s_a_t_f->duration=='3'){$dur_display="<option value=''>-:-</option><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3' selected>3 Hour</option>";} 
            else
            {$dur_display="<option value='' selected>-:-</option><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option>";}    
 ##
 $lunch_stop=0;
 $end_stop=0;
 $hehehe="0";
if ($q_s_a_t_f->duration!='')
{
$hehehe=$q_s_a_t_f->duration/0.5;  
}
else
{
  $hehehe=1;  
}

$suru=$starttimetocheck;
$suruend=$endtimetocheck;
$loadare="";
$theend=0;
for ($ikka=1; $ikka <=$hehehe ; $ikka++) {
    $haveiclassherethistime = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$q_s_a_t_f->shst_teacher_id,'tt_day'=>$tt_day,'timefrom'=>$suru,'timeto'=>$suruend,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id])->one();
    if(isset($haveiclassherethistime))
    {
     $theend++;   
    }
    
$suru=date('h:i A',strtotime('+30 minutes',strtotime($suru)));
$suruend=date('h:i A',strtotime('+30 minutes',strtotime($suruend)));
}




if($theend>0){$whether_subject_able="<strike>".$q_s_a_t_f->subjectBy->subject_name."</strike>"; }
else
{

$suru=$starttimetocheck;
$suruend=$endtimetocheck;
for ($ik=1; $ik <=$hehehe ; $ik++) {
    $isluchtime = Timetablemaster::find()->andWhere(['tt_id'=>$model->tt_id,'lunch_time_start'=>$suru])->one();
    if(isset($isluchtime))
    {
      $lunch_stop++;   
    }
    
 $suru=date('h:i A',strtotime('+30 minutes',strtotime($suru)));
 $suruend=date('h:i A',strtotime('+30 minutes',strtotime($suruend)));
}

$suru=$starttimetocheck;
$suruend=$endtimetocheck;
for ($ik=1; $ik <=$hehehe ; $ik++) {
    $isshortoftime = Timetablemaster::find()->andWhere(['tt_id'=>$model->tt_id,'endtime'=>$suru])->one();
    if(isset($isshortoftime))
    {
      $end_stop++;   
    }
    
 $suru=date('h:i A',strtotime('+30 minutes',strtotime($suru)));
 $suruend=date('h:i A',strtotime('+30 minutes',strtotime($suruend)));
}

if($lunch_stop>0)
{
 $whether_subject_able="<strike>".$q_s_a_t_f->subjectBy->subject_name."</strike><br><font color='red'>Conflict with Lunch Time</font>";   
}
else if($end_stop>0)
{
 $whether_subject_able="<strike>".$q_s_a_t_f->subjectBy->subject_name."</strike><br><font color='red'>Conflict due to shortage of Slots</font>";   
}
else
{
$suru=$starttimetocheck;
$suruend=$endtimetocheck;
    ######## NOW CHECK CONFLICT WITH OTHER SECTIONS #########
    $conflict_withclass=0;
    for ($ikk=1; $ikk <=$hehehe ; $ikk++) {
    $myloadatthistime = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$q_s_a_t_f->shst_teacher_id,'tt_day'=>$tt_day,'timefrom'=>$suru,'timeto'=>$suruend])->one();
    if(isset($myloadatthistime))
    {
        $sest="";
    $conflict_withclass++;
    if($conflict_withclass==1)
    {
        if ($myloadatthistime->semester_tt=='1'){$sest="1st";}
  if ($myloadatthistime->semester_tt=='2'){$sest="2nd";}
  if ($myloadatthistime->semester_tt=='3'){$sest="3rd";}
  if ($myloadatthistime->semester_tt=='4' or $myloadatthistime->semester_tt=='5' or $myloadatthistime->semester_tt=='6' or $myloadatthistime->semester_tt=='7' or $myloadatthistime->semester_tt=='8'){$sest=$myloadatthistime->semester_tt."th";}
  
        if($myloadatthistime->sectionhousetype_tt=='S')
        {
    $conflict_line=Batches::findOne($myloadatthistime->batch_tt)->batch_name."/".SectionDefined::findOne($myloadatthistime->sectionhousename_tt)->section_name."/".$sest;   
        }
        if($myloadatthistime->sectionhousetype_tt=='H')
        {
    $conflict_line=Batches::findOne($myloadatthistime->batch_tt)->batch_name."/".HouseDefined::findOne($myloadatthistime->sectionhousename_tt)->section_name."/".$sest;   
        }
    }
    }
    
 $suru=date('h:i A',strtotime('+30 minutes',strtotime($suru)));
 $suruend=date('h:i A',strtotime('+30 minutes',strtotime($suruend)));
    }
    #########################################################
    
if($conflict_withclass>0)
{
 $whether_subject_able="<strike>".$q_s_a_t_f->subjectBy->subject_name."</strike><br><font color='red'>".$conflict_line."</font>";     
}
else
{


######
$consecutiveloadare="";
$myloadatthistimeminus30minutes = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$q_s_a_t_f->shst_teacher_id,'tt_day'=>$tt_day,'timeto'=>$starttimetocheck])->one();
if (isset($myloadatthistimeminus30minutes)){

  $sest="";
  if ($myloadatthistimeminus30minutes->semester_tt=='1'){$sest="1st";}
  if ($myloadatthistimeminus30minutes->semester_tt=='2'){$sest="2nd";}
  if ($myloadatthistimeminus30minutes->semester_tt=='3'){$sest="3rd";}
  if ($myloadatthistimeminus30minutes->semester_tt=='4' or $myloadatthistimeminus30minutes->semester_tt=='5' or $myloadatthistimeminus30minutes->semester_tt=='6' or $myloadatthistimeminus30minutes->semester_tt=='7' or $myloadatthistimeminus30minutes->semester_tt=='8'){$sest=$myloadatthistimeminus30minutes->semester_tt."th";}
if ($myloadatthistimeminus30minutes->sectionhousetype_tt=='S'){$shname=SectionDefined::findOne($myloadatthistimeminus30minutes->sectionhousename_tt)->section_name;}
if ($myloadatthistimeminus30minutes->sectionhousetype_tt=='H'){$shname=HouseDefined::findOne($myloadatthistimeminus30minutes->sectionhousename_tt)->section_name;}

 $consecutiveloadare.="<br><font size='1' color='#923BCA'>".date('h:i A',strtotime('-30 minutes',strtotime($starttimetocheck))).":".Subjects::findOne($myloadatthistimeminus30minutes->subject_tt)->subject_alias."(".$sest." sem ".$shname.")</font>";
}

$sururu=$starttimetocheck;

for ($ikkal=1; $ikkal <=$hehehe ; $ikkal++) {$sururu=date('h:i A',strtotime('+30 minutes',strtotime($sururu)));}

$myloadatthistimeplus30minutes = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$q_s_a_t_f->shst_teacher_id,'tt_day'=>$tt_day,'timefrom'=>$sururu])->one();
if (isset($myloadatthistimeplus30minutes)){
  $sest="";
  if ($myloadatthistimeplus30minutes->semester_tt=='1'){$sest="1st";}
  if ($myloadatthistimeplus30minutes->semester_tt=='2'){$sest="2nd";}
  if ($myloadatthistimeplus30minutes->semester_tt=='3'){$sest="3rd";}
  if ($myloadatthistimeplus30minutes->semester_tt=='4' or $myloadatthistimeplus30minutes->semester_tt=='5' or $myloadatthistimeplus30minutes->semester_tt=='6' or $myloadatthistimeplus30minutes->semester_tt=='7' or $myloadatthistimeplus30minutes->semester_tt=='8'){$sest=$myloadatthistimeplus30minutes->semester_tt."th";}
if ($myloadatthistimeplus30minutes->sectionhousetype_tt=='S'){$shname=SectionDefined::findOne($myloadatthistimeplus30minutes->sectionhousename_tt)->section_name;}
if ($myloadatthistimeplus30minutes->sectionhousetype_tt=='H'){$shname=HouseDefined::findOne($myloadatthistimeplus30minutes->sectionhousename_tt)->section_name;}

 $consecutiveloadare.="<br><font size='1' color='#923BCA'>".$sururu.":".Subjects::findOne($myloadatthistimeplus30minutes->subject_tt)->subject_alias."(".$sest." sem ".$shname.")</font>"; # code...
}

######
$whether_subject_able=$q_s_a_t_f->subjectBy->subject_name."".$consecutiveloadare;   

$assigned_rooms=Tablesheetmasterbeta::find()->andWhere(['cell'=>$currentcell,'tt_day'=>$tt_day,'timefrom'=>$starttimetocheck,'timeto'=>$endtimetocheck,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id])->all();
$new_counter=0;
if(isset($assigned_rooms) AND !is_null($assigned_rooms))
{
    foreach($assigned_rooms as $a_r)
    {
        $new_counter++;
        if($new_counter==1)
        {
     $allotment_action.="<span class=\"label label-success\" id=\"alm$q_s_a_t_f->shst_id$currentcell$a_r->room_no\" onclick=\"doallot('$q_s_a_t_f->shst_id','$starttimetocheck','$a_r->room_no','$currentcell','$tt_day','$endtimetocheck')\">Allot (R-$a_r->room_no)</span>";   
        }
        else
        {
      $allotment_action.="<br><span class=\"label label-success\" id=\"alm$q_s_a_t_f->shst_id$currentcell$a_r->room_no\" onclick=\"doallot('$q_s_a_t_f->shst_id','$starttimetocheck','$a_r->room_no','$currentcell','$tt_day','$endtimetocheck')\">Allot (R-$a_r->room_no)</span>";       
        }
    }
}

$is_there_options++;
}
}
}
 ##
        echo "<tr class=\"child john-$seven hidden\"><td class='text-left'><div class=\"seoptionbox\"  >

           <div class='styled-select yellow rounded' id=\"myyaSt$q_s_a_t_f->shst_id\">
<select name='periodtime' id='here$q_s_a_t_f->shst_id' onchange=\"updateclasshours('".$q_s_a_t_f->shst_id."')\">$dur_display</select></div>
</td><td class='text-left'>$allotment_action</td><td class='text-left'>".$whether_subject_able." ".$stop."</td><td class='text-left'>".$q_s_a_t_f->student_group."</td><td class='text-left'>".$s_type."</td><td class='text-left'>".$noofhoursaspersyllabus."</td><td class='text-left'>".$noofhoursasperallotment."</td>$pr_nt<td class='text-left'></td><td class='text-left'></td><td class='text-left'></td><td class='text-left'></td><td class='text-left'></td><td class='text-left'></td></tr>";
         
 }
}
    
    if($is_there_options==0)
    {
        if($q_t_d->facultyBy->emp_gender=='FEMALE')
    {
        ?>
    <script>
    document.getElementById("wifi-<?=$seven?>").innerHTML = "<strike><font color='red'><i class=\"fa fa-female\"></i>&nbsp;&nbsp;<?=$e_m_p_name?></font></strike><?=$shift_warning?>";
    </script>
    <?php
    }
    else
    {
    ?>
     <script>
    document.getElementById("wifi-<?=$seven?>").innerHTML = "<strike><font color='red'><i class=\"fa fa-male\"></i>&nbsp;&nbsp;<?=$e_m_p_name?></font></strike><?=$shift_warning?>";
    </script>
    <?php
    }
    }
    ##
    }
   
    echo "</tbody></table>";
}
?>
<script id="rendered-js" >
var table = document.querySelectorAll('.__table')[0];

var parents = table.querySelectorAll('.parent');
console.clear();
parents.forEach(p => {

  p.addEventListener('click', el => {
    var classname = p.getAttribute("data-child");
    var children = table.querySelectorAll('.' + classname);
    children.forEach(c => {
      if (c.className.search("hidden") > -1) {
        c.className = c.className.replace("hidden", " ");
      } else {
        c.className = c.className + ' hidden';
      }
    });
  });
});
//# sourceURL=pen.js
    </script>

<?php
###ABOVE ADDED ON 03-01-2022###
foreach ($queryfetchsubjectsandgroups as $k1 => $v1) {
  

  $subjectalias = Subjects::find()->andWhere(['subject_id'=>$v1->shst_subject_id])->one();

  $queryfetchsubjectandfaculty = SectionHouseSubjectTeacher::find()->andWhere(['shst_course_id'=>$model->tt_course_id, 'shst_batch_id'=>$model->tt_batch_id, 'shst_semester'=>$model->tt_semester, 'shst_section_house_type'=>$model->tt_section_house_type, 'shst_section_house_id'=>$model->tt_section_house_id,'shst_subject_id'=>$v1->shst_subject_id,'student_group'=>$v1->student_group, 'is_status'=>'0'])->all();

$teachersare="";
$teacherids="";
$tcounter="0";
$theids="";
$stop="0";
$stopforload="0";

  foreach ($queryfetchsubjectandfaculty as $k2 => $v2) {
   
    # code...
 
 $teachername = EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$v2->shst_teacher_id])->one(); 
if (isset($teachername))
{
  $tcounter++;
  if ($tcounter=='1'){
    $teacherids.=$v2->shst_teacher_id.".".$v2->teacher_type;
    $theids.=$v2->shst_id;
  }
  else if ($tcounter>'1'){
    $teacherids.=",".$v2->shst_teacher_id.".".$v2->teacher_type;
    $theids.=",".$v2->shst_id;
  }

############CHECK FACULTY LOAD STATUS#####
//$whatdurationofclassisthere=
$hehehe="0";
if ($v2->duration!='')
{
$hehehe=$v2->duration/0.5;  
}
else
{
  $hehehe=1;  
}

############ BELOW PENDING
$suru=$starttimetocheck;
$suruend=$endtimetocheck;
$loadare="";
for ($ik=1; $ik <=$hehehe ; $ik++) {
    $myloadatthistime = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$v2->shst_teacher_id,'tt_day'=>$tt_day,'timefrom'=>$suru,'timeto'=>$suruend])->all();

    $isluchtime = Timetablemaster::find()->andWhere(['tt_id'=>$model->tt_id,'lunch_time_start'=>$suru])->all();

if (isset($myloadatthistime) AND count($myloadatthistime)>0){
foreach ($myloadatthistime as $keyi => $valu) {
  $sest="";
  if ($valu->semester_tt=='1'){$sest="1st";}
  if ($valu->semester_tt=='2'){$sest="2nd";}
  if ($valu->semester_tt=='3'){$sest="3rd";}
  if ($valu->semester_tt=='4' or $valu->semester_tt=='5' or $valu->semester_tt=='6' or $valu->semester_tt=='7' or $valu->semester_tt=='8'){$sest=$valu->semester_tt."th";}
if ($valu->sectionhousetype_tt=='S'){$shname=SectionDefined::findOne($valu->sectionhousename_tt)->section_name;}
if ($valu->sectionhousetype_tt=='H'){$shname=HouseDefined::findOne($valu->sectionhousename_tt)->section_name;}

 
 if ($v1->shst_subject_id == $valu->subject_tt)
 {


  $iscombineddoneorexist = Tablesheetmasterbeta::find()->andWhere(['course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$valu->subject_tt,'student_group'=>$v1->student_group,'faculty_namett'=>$v2->shst_teacher_id,'faculty_typett'=>$v2->teacher_type,'tt_day'=>$tt_day,'timefrom'=>$suru,'timeto'=>$suruend])->all();
if (isset($iscombineddoneorexist))
{
//echo count($iscombineddoneorexist).'<br>';
if (count($iscombineddoneorexist)>0)
{
  $loadare.="<br><font size='1' color='#FE642E'>".$suru.":".Subjects::findOne($valu->subject_tt)->subject_alias."(".$sest." sem ".$shname.")</font>";
  
}
else
{
   
   
   $uncheck = Tablesheet::find()->andWhere(['course_tt'=>$v2->shst_course_id,'batch_tt'=>$v2->shst_batch_id,'semester_tt'=>$valu->semester_tt,'sectionhousetype_tt'=>$valu->sectionhousetype_tt,'sectionhousename_tt'=>$valu->sectionhousename_tt,'subject_tt'=>$valu->subject_tt,'student_group'=>$v1->student_group,'faculty_namett'=>$v2->shst_teacher_id,'faculty_typett'=>$v2->teacher_type,'cell'=>$currentcell,])->one();
   $rands_tring="";
   $ro_no="";
    if(isset($uncheck->randstring)){$rands_tring=$uncheck->randstring;}
    if(isset($uncheck->room_no)){$ro_no=$uncheck->room_no;}
    if($ro_no=='')
    {
        
    }
    else
    {
$loadare.="<br><font size='1' color='#FE642E'>".$suru.":".Subjects::findOne($valu->subject_tt)->subject_alias."(".$sest." sem ".$shname.")<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='combinewithcell' value='".$currentcell."'>
<input type='hidden' name='tablesheetidtocombine' value='".$valu->id."'>
<input type='hidden' name='subjectidtocombine' value='".$valu->subject_tt."'>
<input type='hidden' name='facultytocombine' value='".$v2->shst_teacher_id."'>
<input type='hidden' name='stringtocombine' value='".$rands_tring."'>
<input type='hidden' name='studentgrouptocombine' value='".$v1->student_group."'>
<input type='hidden' name='roomtocombine' value='".$ro_no."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<input type='submit' value='(Set as Combine Class)[R-$ro_no]'>
</form></font>";
}
}  
}

 }
 else
 {
  $loadare.="<br><font size='1' color='#FE642E'>".$suru.":".Subjects::findOne($valu->subject_tt)->subject_alias."(".$sest." sem ".$shname.")</font>";
 }
}
  

}
if (isset($isluchtime) AND count($isluchtime)>0){
  $loadare.="<br><font size='1' color='#FE642E'>".$suru.":(LUNCH TIME)</font>"; # code...
}
 $suru=date('h:i A',strtotime('+30 minutes',strtotime($suru)));
 $suruend=date('h:i A',strtotime('+30 minutes',strtotime($suruend)));
    
}






########### ABOVE PENDING


if ($loadare=='')
{
  $consecutiveloadare="";
$myloadatthistimeminus30minutes = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$v2->shst_teacher_id,'tt_day'=>$tt_day,'timeto'=>$starttimetocheck])->all();
if (isset($myloadatthistimeminus30minutes) AND count($myloadatthistimeminus30minutes)>0){
foreach ($myloadatthistimeminus30minutes as $keyj => $valuj) {
  $sest="";
  if ($valuj->semester_tt=='1'){$sest="1st";}
  if ($valuj->semester_tt=='2'){$sest="2nd";}
  if ($valuj->semester_tt=='3'){$sest="3rd";}
  if ($valuj->semester_tt=='4' or $valuj->semester_tt=='5' or $valuj->semester_tt=='6' or $valuj->semester_tt=='7' or $valuj->semester_tt=='8'){$sest=$valuj->semester_tt."th";}
if ($valuj->sectionhousetype_tt=='S'){$shname=SectionDefined::findOne($valuj->sectionhousename_tt)->section_name;}
if ($valuj->sectionhousetype_tt=='H'){$shname=HouseDefined::findOne($valuj->sectionhousename_tt)->section_name;}

 $consecutiveloadare.="<br><font size='1' color='#923BCA'>".date('h:i A',strtotime('-30 minutes',strtotime($starttimetocheck))).":".Subjects::findOne($valuj->subject_tt)->subject_alias."(".$sest." sem ".$shname.")</font>"; # code...
}
  

}
$myloadatthistimeplus30minutes = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$v2->shst_teacher_id,'tt_day'=>$tt_day,'timefrom'=>$suru])->all();
if (isset($myloadatthistimeplus30minutes) AND count($myloadatthistimeplus30minutes)>0){
foreach ($myloadatthistimeplus30minutes as $keyk => $valuk) {
  $sest="";
  if ($valuk->semester_tt=='1'){$sest="1st";}
  if ($valuk->semester_tt=='2'){$sest="2nd";}
  if ($valuk->semester_tt=='3'){$sest="3rd";}
  if ($valuk->semester_tt=='4' or $valuk->semester_tt=='5' or $valuk->semester_tt=='6' or $valuk->semester_tt=='7' or $valuk->semester_tt=='8'){$sest=$valuk->semester_tt."th";}
if ($valuk->sectionhousetype_tt=='S'){$shname=SectionDefined::findOne($valuk->sectionhousename_tt)->section_name;}
if ($valuk->sectionhousetype_tt=='H'){$shname=HouseDefined::findOne($valuk->sectionhousename_tt)->section_name;}

 $consecutiveloadare.="<br><font size='1' color='#923BCA'>".$suru.":".Subjects::findOne($valuk->subject_tt)->subject_alias."(".$sest." sem ".$shname.")</font>"; # code...
}
  

}
  ###################################
  $first_shift1="07:30 AM";
  $first_shift2="08:00 AM";
  $first_shift3="08:30 AM";
  
  $second_shift1="03:00 PM";
  $second_shift2="03:30 PM";
  $second_shift3="04:00 PM";
  $second_shift3="04:30 PM";
  
  if($suru==$first_shift1 OR $suru==$first_shift2 OR $suru==$first_shift3)
  {
   $myloadatthistimeinfirstshift = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$v2->shst_teacher_id,'tt_day'=>$tt_day])->andWhere(['OR',['timefrom'=>$second_shift1],['timefrom'=>$second_shift2],['timefrom'=>$second_shift3],['timefrom'=>$second_shift4]])->all();
  }
  
  if($suru==$second_shift1 OR $suru==$second_shift2 OR $suru==$second_shift3 OR $suru==$second_shift4)
  {
   $myloadatthistimeinsecondshift = Tablesheetmasterbeta::find()->andWhere(['faculty_namett'=>$v2->shst_teacher_id,'tt_day'=>$tt_day])->andWhere(['OR',['timefrom'=>$first_shift1],['timefrom'=>$first_shift2],['timefrom'=>$first_shift3]])->all();
  }
  $shift_warning="";
 if(!is_null($myloadatthistimeinfirstshift)){
  if(count($myloadatthistimeinfirstshift)>0)
  {
      $shift_warning="<span style=\"font-weight:900;color:#900C3F\">(Has Class in 2nd Shift)</span>";
  }
  }
  if(!is_null($myloadatthistimeinsecondshift)){
  if(count($myloadatthistimeinsecondshift)>0)
  {
      $shift_warning="<span style=\"font-weight:900;color:#900C3F\">(Has Class in 1st Shift)</span>";
  }}
  
  

  
if($consecutiveloadare<>''){
    $stop--;
    $stopforload--;
    
    if($v2->temp_enable_disable=='0'){$teacherstatusactdeact="<i class=\"fa fa-check-circle-o\" style=\"color:#04A2FC\"></i>&nbsp;";
        
        $colcode="#923BCA";
    }
if($v2->temp_enable_disable=='1'){$teacherstatusactdeact="<i class='fa fa-times-circle' style='color:#8D8F90'></i>&nbsp;";
    
    $colcode="#8D8F90";
}

  $teachersare.= "<span onClick=\"recp('".$v2->shst_id."')\" id=\"mySt$v2->shst_id\">$teacherstatusactdeact</span><a href='http://mytimetable.gift.edu.in/mytimetable.php?id=".$v2->shst_teacher_id."' target='_blank'><font color='$colcode'>".$teachername->emp_first_name." ".$teachername->emp_middle_name." ".$teachername->emp_last_name."</a>".$shift_warning."".$consecutiveloadare."</font><br>";
  
  
}
  else
  {
      $stop--;
      $stopforload--;
      if($v2->temp_enable_disable=='0'){$teacherstatusactdeact="<i class=\"fa fa-check-circle-o\" style=\"color:#04A2FC\"></i>&nbsp;";
          $colcode="#0B9907";
      }
if($v2->temp_enable_disable=='1'){$teacherstatusactdeact="<i class='fa fa-times-circle' style='color:#8D8F90'></i>&nbsp;";
    $colcode="#8D8F90";
}
  $teachersare.= "<span onClick=\"recp('".$v2->shst_id."')\" id=\"mySt$v2->shst_id\">$teacherstatusactdeact</span><a href='http://mytimetable.gift.edu.in/mytimetable.php?id=".$v2->shst_teacher_id."' target='_blank'><font color='$colcode'>".$teachername->emp_first_name." ".$teachername->emp_middle_name." ".$teachername->emp_last_name."</a>".$shift_warning."".$consecutiveloadare."</font><br>";
  
  }
  ###################################
}
else if($loadare<>'')
{
    if($stop==0)
    {
    $stop++;
    }
    else
    {
    $stop--;    
    }
    
    if($stopforload==0)
    {
    $stopforload++;
    }
    else
    {
    $stopforload--;    
    }
    
    if($v2->temp_enable_disable=='0'){$teacherstatusactdeact="<i class=\"fa fa-check-circle-o\" style=\"color:#04A2FC\"></i>&nbsp;";
        
        $colcode="red";
    }
if($v2->temp_enable_disable=='1'){$teacherstatusactdeact="<i class='fa fa-times-circle' style='color:#8D8F90'></i>&nbsp;";
    
    $colcode="#8D8F90";
}
  $teachersare.= "<span onClick=\"recp('".$v2->shst_id."')\" id=\"mySt$v2->shst_id\">$teacherstatusactdeact</span><a href='http://mytimetable.gift.edu.in/mytimetable.php?id=".$v2->shst_teacher_id."' target='_blank'><font color='$colcode'><strike>".$teachername->emp_first_name." ".$teachername->emp_middle_name." ".$teachername->emp_last_name."</strike></font></a>".$loadare."<br>";
  
}

}
   

}

?>
<style>

.styled-select {
   background: url(../images/timetable-background.png) no-repeat 96% 0;
   height: 29px;
   overflow: hidden;
   width: 90px;
}

.styled-select select {
   background: transparent;
   border: none;
   font-size: 14px;
   height: 29px;
   padding: 5px; /* If you add too much padding here, the options won't show in IE */
   width: 268px;
}

.styled-select.slate {
   background: url(http://i62.tinypic.com/2e3ybe1.jpg) no-repeat right center;
   height: 34px;
   width: 240px;
}

.styled-select.slate select {
   border: 1px solid #ccc;
   font-size: 16px;
   height: 34px;
   width: 268px;
}

/* -------------------- Rounded Corners */
.rounded {
   -webkit-border-radius: 20px;
   -moz-border-radius: 20px;
   border-radius: 20px;
}

.semi-square {
   -webkit-border-radius: 5px;
   -moz-border-radius: 5px;
   border-radius: 5px;
}

/* -------------------- Colors: Background */
.slate   { background-color: #ddd; }

.yellow  { background-color: #eec111; }

.yellow select  { color: #000; }





/* -------------------- Select Box Styles: stackoverflow.com Method */
/* -------------------- Source: http://stackoverflow.com/a/5809186 */
select#soflow, select#soflow-color {
   -webkit-appearance: button;
   -webkit-border-radius: 2px;
   -webkit-box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.1);
   -webkit-padding-end: 20px;
   -webkit-padding-start: 2px;
   -webkit-user-select: none;
   background-image: url(http://i62.tinypic.com/15xvbd5.png), -webkit-linear-gradient(#FAFAFA, #F4F4F4 40%, #E5E5E5);
   background-position: 97% center;
   background-repeat: no-repeat;
   border: 1px solid #AAA;
   color: #555;
   font-size: inherit;
   margin: 20px;
   overflow: hidden;
   padding: 5px 10px;
   text-overflow: ellipsis;
   white-space: nowrap;
   width: 300px;
}

select#soflow-color {
   color: #fff;
   background-image: url(http://i62.tinypic.com/15xvbd5.png), -webkit-linear-gradient(#779126, #779126 40%, #779126);
   background-color: #779126;
   -webkit-border-radius: 20px;
   -moz-border-radius: 20px;
   border-radius: 20px;
   padding-left: 15px;
}
</style>

<?php

if ($v1->duration=='' or $stopforload>0 or $stop>0)

{
  if ($v1->duration=='1')
{

$howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();

$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
                " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
  
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken()."><div class='styled-select yellow rounded'>
<select name='periodtime' onchange='this.form.submit()'><option value=''>-:-</option><option value='1' selected>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 
}

else if ($v1->duration=='1.5')
{
  $howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();
$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
               " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
  
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken()."><div class='styled-select yellow rounded'>
<select name='periodtime' onchange='this.form.submit()'><option value=''>-:-</option><option value='1'>1 Hour</option><option value='1.5' selected>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 
}

else if ($v1->duration=='2')
{
  $howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();
$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
                " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
  
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken()."><div class='styled-select yellow rounded'>
<select name='periodtime' onchange='this.form.submit()'><option value=''>-:-</option><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2' selected>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 
}

else if ($v1->duration=='2.5')
{
  $howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();
$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
                " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
  
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken()."><div class='styled-select yellow rounded'>
<select name='periodtime' onchange='this.form.submit()'><option value=''>-:-</option><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5' selected>2:30 Hour</option><option value='3'>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 
}

else if ($v1->duration=='3')
{
  $howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();
$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
                " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
  
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken()."><div class='styled-select yellow rounded'>
<select name='periodtime' onchange='this.form.submit()'><option value=''>-:-</option><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3' selected>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 
}

    else{
      $howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();
$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
                " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
  
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken()."><div class='styled-select yellow rounded'>
<select name='periodtime' onchange='this.form.submit()'><option value='' selected>-:-</option><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 

  }


}


else 

{
 if ($v1->duration=='1')
{
  $howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();
$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
                " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist' id='".$letter."'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>^".$v1->duration."^".$model->tt_id."[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='periodtime' onchange='this.form.submit()'><option value='1' selected>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 
}

else if ($v1->duration=='1.5')
{
  $howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();
$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
                " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist' id='".$letter."'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>^".$v1->duration."^".$model->tt_id."[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='periodtime' onchange='this.form.submit()'><option value='1'>1 Hour</option><option value='1.5' selected>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 
}
else if ($v1->duration=='2')
{
  $howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();
$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
                " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist' id='".$letter."'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>^".$v1->duration."^".$model->tt_id."[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='periodtime' onchange='this.form.submit()'><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2' selected>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3'>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 
}
else if ($v1->duration=='2.5')
{
  $howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();
$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
                " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist' id='".$letter."'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>^".$v1->duration."^".$model->tt_id."[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='periodtime' onchange='this.form.submit()'><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5' selected>2:30 Hour</option><option value='3'>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 
}
else
{
  $howmanyhoursalreadyalloted=Tablesheetmasterbeta::find()->andWhere(['student_group'=>$v1->student_group,'course_tt'=>$model->tt_course_id,'batch_tt'=>$model->tt_batch_id,'semester_tt'=>$model->tt_semester,'sectionhousetype_tt'=>$model->tt_section_house_type,'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$v1->shst_subject_id])->count();
$howmanyhoursalreadyalloted=$howmanyhoursalreadyalloted/2;
 echo 
                " <div class= 'Table' title=".$howmanyhoursalreadyalloted.">".
                "<div class='Row'><div class=\"black redips-clone climit1_2\">".
                  "<div class='sublist' id='".$letter."'><b>".$subjectalias->subject_alias."(.".$v1->student_group.".)</b>^".$v1->duration."^".$model->tt_id."[".$model->tt_course_id."/".$model->tt_batch_id."/".$model->tt_semester."/".$model->tt_section_house_type."/".$model->tt_section_house_id."/".$v1->shst_subject_id."*".Yii::$app->getid->getId()."`".$teacherids."]</div><div class='sublist'>".$teachersare."</div>
<form action='/index.php?r=academics%2Fmanagetimetable%2Fallotment&id=".$model->tt_id."' method='post'>
<input type='hidden' name='shstidstoupdate' value='".$theids."'>
<input type='hidden' name='_csrf' value=".Yii::$app->request->getCsrfToken().">
<div class='styled-select yellow rounded'><select name='periodtime' onchange='this.form.submit()'><option value='1'>1 Hour</option><option value='1.5'>1:30 Hour</option><option value='2'>2 Hour</option><option value='2.5'>2:30 Hour</option><option value='3' selected>3 Hour</option></select></div>

</form>
                  </div></div></div>"; 
} 
}

  

$letter++;

}
?>



   <div onmouseover="$( '#draggable' ).draggable('enable');">
</div>
<!--
</div>
-->
<script type='text/javascript'>//<![CDATA[

var selected = null, // Object of the element to be moved
    x_pos = 0, y_pos = 0, // Stores x & y coordinates of the mouse pointer
    x_elem = 0, y_elem = 0; // Stores top, left values (edge) of the element

// Will be called when user starts dragging an element
function _drag_init(elem) {
    // Store the object of the element which needs to be moved
    selected = elem;
    x_elem = x_pos - selected.offsetLeft;
    y_elem = y_pos - selected.offsetTop;
}

// Will be called when user dragging an element
function _move_elem(e) {
    x_pos = document.all ? window.event.clientX : e.pageX;
    y_pos = document.all ? window.event.clientY : e.pageY;
    if (selected !== null) {
        selected.style.left = (x_pos - x_elem) + 'px';
        selected.style.top = (y_pos - y_elem) + 'px';
    }
}

// Destroy the object when we are done
function _destroy() {
    selected = null;
}

// Bind the functions...
document.getElementById('draggable-element').onmousedown = function () {
    _drag_init(this);
    return false;
};

document.onmousemove = _move_elem;
document.onmouseup = _destroy;
//]]> 

</script>

</td></tr></table>
  </div>

<script type="text/javascript">
function doSomeOtherthing(onclicked_id) {
  //offclicked_id = '67';
  //location.href = 'table.php?id=' + onclicked_id +'&war=' + offclicked_id +'';
  location.href = 'index.php?r=academics%2Fmanagetimetable%2Fallotment&id=<?php echo $model->tt_id;?>&cell=<?php echo $currentcell;?>&room='+ onclicked_id;
}

</script>

</body>
</html>
<?php
}
    ###########
  }
  else 
  {
echo "<font color=\"red\">Oops! No subject and Teacher allotment data found.</font>";
  }
}
else
{
echo "<font color=\"red\">Oops! No subject and Teacher allotment data found.</font>";
}

}
  else
    {echo "<font color=\"red\">Warning! You are unauthorized to view this.</font>";}
  ?>

</div>
</div>
</div>

<!--  POP UP Window for Guardian -->
<?php
  yii\bootstrap\Modal::begin([
    'id' => 'guardModal',
    'header' => "<h3>Schedule Updated Timetable</h3>",
  ]);
  yii\bootstrap\Modal::end(); 
?>
<script>
/***
  * Start Update Gardian Jquery
***/
function schedule(id) {
  $.ajax({
    type:'GET',
    url:'<?= Url::toRoute(["managetimetable/schedule"]) ?>',
    data: { id : id},
    success: function(data)
       {
           $(".modal-content").addClass("row");
           $('.modal-body').html(data);
           $('#guardModal').modal();

       }
  });
}
</script>

<script type="text/javascript">
function recp(idElement){
    $.ajax({
    type:'post',
        url:'change_faculty_allotment_status.php', 
        data:{id: idElement},
        success:function(msg){
        if (msg=='')
        {
        alert ('Error!!');
               }
        else
        {
        document.getElementById('mySt' + idElement).innerHTML=msg;
        
        
                }
        }
 });
}

</script>


<script type="text/javascript">
function updateclasshours(idElement){
    var sel = document.getElementById('here' + idElement).value;
    $.ajax({
    type:'post',
        url:'update_class_hours.php', 
        data:{id: idElement, selectData: sel},
        success:function(msg){
        if (msg=='')
        {
        alert ('Error!!');
               }
        else
        {
        document.getElementById('myyaSt' + idElement).innerHTML=msg;
        
        
                }
        }
 });
}

</script>

<script type="text/javascript">
function doallot(a,b,c,d,e,f){
    $.ajax({
    type:'post',
        url:'allot_class_subject_in_timetable.php', 
        data:{id1: a, id2: b, id3: c, id4: d, id5: e, id6: f},
        success:function(msg){
        if (msg=='')
        {
        alert ('Error!!');
               }
        else
        {
        document.getElementById('alm' +''+a+''+d+''+ c).innerHTML=msg;
        
        
                }
        }
 });
    
   
}

</script>


