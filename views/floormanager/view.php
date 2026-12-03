<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\RoomsDefined;
use app\modules\academics\models\Tablesheetmaster;
use app\modules\academics\models\Tablesheetpublic;
use app\modules\academics\models\Tablesheetfloormanager;
use app\modules\academics\models\Timetablemaster;
use app\modules\course\models\Subjects;
use app\modules\course\models\SectionDefined;
use app\modules\employee\models\EmpInfo;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\City */

$dayofweek = date('w', strtotime(date('Y-m-d')));

if($model->tt_semester=='1'){$sempunch="ST";}
else if($model->tt_semester=='2'){$sempunch="ND";}
else if($model->tt_semester=='3'){$sempunch="RD";}
else {$sempunch="TH";}

if ($model->tt_section_house_type=='S')
{
  $this->title = app\modules\course\models\SectionDefined::findOne($model->tt_section_house_id)->section_name."(".$model->tt_semester."".$sempunch." Sem)";  
}
if ($model->tt_section_house_type=='H')
{
  $this->title = app\modules\academics\models\HouseDefined::findOne($model->tt_section_house_id)->section_name;  
}
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Floor Management'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= Yii::$app->session->getFlash('msg') ?>
  <div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('academics', 'Timetable # '.$this->title); ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 left-padding">
    <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
    </div>
    
   </div>
</div>
<?php
$c=$model->tt_course_id;
$b=$model->tt_batch_id;
$sem=$model->tt_semester;
$st=$model->tt_section_house_type;
$s=$model->tt_section_house_id;
if ($c!='' && $b!='' && $sem!='' && $st!='' && $s!='')
{
##########################################
if (isset($_GET['f']) AND isset($_GET['sub']) AND isset($_GET['gr']) AND isset($_GET['t']) AND isset($_GET['tf']) AND isset($_GET['tt']) AND isset($_GET['ro']))
{
  if ($_GET['f']=='t')
  {
   // echo $c.",".$b.",".$sem.",".$st.",".$s.",".$_GET['sub'].",".$_GET['gr'].",".$_GET['t'].",".$_GET['tf'].",".$_GET['tt'];

    if ($sem%2=='0'){$oddeven="E";}
    else {$oddeven="O";}
$isup="0";

if (Yii::$app->db->createCommand()->update('tablesheet_floormanager', ['is_status'=>'2'],['today_date'=>date('Y-m-d'),'course_tt'=>$c,'batch_tt' =>$b,'semester_tt' => $sem,'sectionhousetype_tt' => $st,'sectionhousename_tt' => $s,'subject_tt' => $_GET['sub'],'student_group' => $_GET['gr'],'faculty_namett'=>$_GET['t'],'tt_day'=>$dayofweek,'timefrom'=>$_GET['tf'],'timeto'=>$_GET['tt'],'oddeven'=>$oddeven,'room_no'=>$_GET['ro'],'is_status'=> '0'])->execute())
{
 $isup++;
}


$nowcount=Tablesheetfloormanager::find()->andWhere(['today_date'=>date('Y-m-d'),'course_tt'=>$c,'batch_tt' =>$b,'semester_tt' => $sem,'sectionhousetype_tt' => $st,'sectionhousename_tt' => $s,'subject_tt' => $_GET['sub'],'student_group' => $_GET['gr'],'faculty_namett'=>$_GET['t'],'tt_day'=>$dayofweek,'timefrom'=>$_GET['tf'],'timeto'=>$_GET['tt'],'oddeven'=>$oddeven,'room_no'=>$_GET['ro'],'is_status'=>'0'])->count();

if ($nowcount=='0')
{
 if (Yii::$app->db->createCommand()->insert('tablesheet_floormanager', ['today_date'=>date('Y-m-d'),'course_tt'=>$c,'batch_tt' =>$b,'semester_tt' => $sem,'sectionhousetype_tt' => $st,'sectionhousename_tt' => $s,'subject_tt' => $_GET['sub'],'subject_taught'=>$_GET['sub'],'student_group' => $_GET['gr'],'group_attended' => $_GET['gr'],'faculty_namett'=>$_GET['t'],'faculty_present'=>$_GET['t'],'tt_day'=>$dayofweek,'timefrom'=>$_GET['tf'],'timeto'=>$_GET['tt'],'oddeven'=>$oddeven,'room_no'=>$_GET['ro'],'room_occupied'=>$_GET['ro'],'class_cancelled'=>'0','created_by'=>Yii::$app->getid->getId(),'created_at'=> new \yii\db\Expression('NOW()')])->execute())
{
  


if ($isup=="0"){
echo '<div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Class information saved..</div>';

    }
else
{
echo '<div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Data restored and Class information saved..</div>';

}


}
 
}

else
{
  echo '<div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Error encountered. Please inform Software Development Unit.</div>';
}


  }
  else if ($_GET['f']=='u')
  {
?>
<div class="floormanager-update">

   <?= $this->render('_form', [
        'model' => $model,
        'room_occupied'=>$_GET['ro'],
        'tt_id'=>$model->tt_id,
        'faculty_id'=>$_GET['t'],
        'subject_id'=>$_GET['sub'],
        'gr_id'=>$_GET['gr'],
        'tt'=>$_GET['tt'],
        'tf'=>$_GET['tf'],
        'dayofweek'=>$dayofweek,
        

    ]) ?>

  </div>
<?php
  }
  else
  {

  }
}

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

</head>
<body>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<table id="tbl" class="gridtable">

   <thead>
   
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
$totalcells=((strtotime($model->endtime)-strtotime($model->starttime))/60)/30;
if ($totalcells>=1)
    {
for ($i=1;$i<=$totalcells;$i++)
      {
    if ($i=='1')
        {
$classtimefrom=$model->starttime;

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
            <th>$classtimefrom - $classtimeto</th>
      
            <td>";
$sqlt1xxyz=Tablesheetpublic::find()->select('subject_tt,faculty_namett,student_group,room_no')->distinct()->andWhere(['tt_day'=>'1','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();
$hr1="0";
foreach ($sqlt1xxyz as $key1 => $va1) {
  $hr1++;
  $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va1->faculty_namett])->one();
  if ($dayofweek=='1'){
$countme=Tablesheetfloormanager::find()->andWhere(['today_date'=>date('Y-m-d'),'tt_day'=>'1','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$va1->subject_tt,'student_group'=>$va1->student_group,'faculty_namett'=>$va1->faculty_namett,'room_no'=>$va1->room_no,'is_status'=>'0'])->count();
$s=Subjects::findOne($va1->subject_tt);
if ($countme==0)
{if(isset($s) AND isset($ename)){
if ($hr1>1){
    echo "<hr>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
  }
  else
    echo $s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
}}
else
{if(isset($s) AND isset($ename)){
  if ($hr1>1){
    echo "<hr><del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
  }
  else
    echo "<del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
}}
  }
  else
  {

echo "";

  }

  
}
echo "</td><td>";
$sqlt1xxyz=Tablesheetpublic::find()->select('subject_tt,faculty_namett,student_group,room_no')->distinct()->andWhere(['tt_day'=>'2','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();
$hr2="0";
foreach ($sqlt1xxyz as $key1 => $va1) {
  $hr2++;
  $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va1->faculty_namett])->one();
   if ($dayofweek=='2'){
$countme=Tablesheetfloormanager::find()->andWhere(['today_date'=>date('Y-m-d'),'tt_day'=>'2','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$va1->subject_tt,'student_group'=>$va1->student_group,'faculty_namett'=>$va1->faculty_namett,'room_no'=>$va1->room_no,'is_status'=>'0'])->count();
$s=Subjects::findOne($va1->subject_tt);
if ($countme==0)
{if(isset($s) AND isset($ename)){
if ($hr2>1){
    echo "<hr>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
  }
  else
    echo $s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
}}
else
{if(isset($s) AND isset($ename)){
  if ($hr2>1){
    echo "<hr><del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
  }
  else
    echo "<del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
}}
  }
  else
  {

echo "";

  }

}
echo "</td><td>";
$sqlt1xxyz=Tablesheetpublic::find()->select('subject_tt,faculty_namett,student_group,room_no')->distinct()->andWhere(['tt_day'=>'3','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();
$hr3="0";
foreach ($sqlt1xxyz as $key1 => $va1) {
  $hr3++;
  $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va1->faculty_namett])->one();
   if ($dayofweek=='3'){
$countme=Tablesheetfloormanager::find()->andWhere(['today_date'=>date('Y-m-d'),'tt_day'=>'3','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$va1->subject_tt,'student_group'=>$va1->student_group,'faculty_namett'=>$va1->faculty_namett,'room_no'=>$va1->room_no,'is_status'=>'0'])->count();
$s=Subjects::findOne($va1->subject_tt);
if ($countme==0)
{if(isset($s) AND isset($ename)){
if ($hr3>1){
    echo "<hr>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
  }
  else
    echo $s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
}}
else
{if(isset($s) AND isset($ename)){
  if ($hr3>1){
    echo "<hr><del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
  }
  else
    echo "<del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
}}
  }
  else
  {

echo "";

  }

}
echo "</td><td>";
$sqlt1xxyz=Tablesheetpublic::find()->select('subject_tt,faculty_namett,student_group,room_no')->distinct()->andWhere(['tt_day'=>'4','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();
$hr4="0";
foreach ($sqlt1xxyz as $key1 => $va1) {
  $hr4++;
  $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va1->faculty_namett])->one();
  if ($dayofweek=='4'){
$countme=Tablesheetfloormanager::find()->andWhere(['today_date'=>date('Y-m-d'),'tt_day'=>'4','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$va1->subject_tt,'student_group'=>$va1->student_group,'faculty_namett'=>$va1->faculty_namett,'room_no'=>$va1->room_no,'is_status'=>'0'])->count();
$s=Subjects::findOne($va1->subject_tt);
if ($countme==0)
{if(isset($s) AND isset($ename)){
if ($hr4>1){
    echo "<hr>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
  }
  else
    echo $s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
}}
else
{if(isset($s) AND isset($ename)){
  if ($hr4>1){
    echo "<hr><del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
  }
  else
    echo "<del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
}}
  }
  else
  {

echo "";

  }

}
echo "</td><td>";
$sqlt1xxyz=Tablesheetpublic::find()->select('subject_tt,faculty_namett,student_group,room_no')->distinct()->andWhere(['tt_day'=>'5','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();
$hr5="0";
foreach ($sqlt1xxyz as $key1 => $va1) {
  $hr5++;
  $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va1->faculty_namett])->one();
  if ($dayofweek=='5'){
$countme=Tablesheetfloormanager::find()->andWhere(['today_date'=>date('Y-m-d'),'tt_day'=>'5','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$va1->subject_tt,'student_group'=>$va1->student_group,'faculty_namett'=>$va1->faculty_namett,'room_no'=>$va1->room_no,'is_status'=>'0'])->count();
$s=Subjects::findOne($va1->subject_tt);
if ($countme==0)
{
    
    if(isset($s) AND isset($ename)){
if ($hr5>1){
    echo "<hr>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
  }
  else
    echo $s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
    }
}
else
{if(isset($s) AND isset($ename)){
  if ($hr5>1){
    echo "<hr><del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
  }
  else
    echo "<del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
}}
  }
  else
  {

echo "";

  }

}
echo "</td><td>";
$sqlt1xxyz=Tablesheetpublic::find()->select('subject_tt,faculty_namett,student_group,room_no')->distinct()->andWhere(['tt_day'=>'6','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id])->all();
$hr6="0";
foreach ($sqlt1xxyz as $key1 => $va1) {
  $hr6++;
  $ename=EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master.emp_master_user_id'=>$va1->faculty_namett])->one();
   if ($dayofweek=='6'){
$countme=Tablesheetfloormanager::find()->andWhere(['today_date'=>date('Y-m-d'),'tt_day'=>'6','timefrom'=>$classtimefrom,'timeto'=>$classtimeto,'course_tt'=>$model->tt_course_id, 'batch_tt'=>$model->tt_batch_id, 'semester_tt'=>$model->tt_semester, 'sectionhousetype_tt'=>$model->tt_section_house_type, 'sectionhousename_tt'=>$model->tt_section_house_id,'subject_tt'=>$va1->subject_tt,'student_group'=>$va1->student_group,'faculty_namett'=>$va1->faculty_namett,'room_no'=>$va1->room_no,'is_status'=>'0'])->count();
$s=Subjects::findOne($va1->subject_tt);
if ($countme==0)
{if(isset($s) AND isset($ename)){
if ($hr6>1){
    echo "<hr>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
  }
  else
    echo $s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:green'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:red'></i></a><font color='#FFFFFF'>".$classtimeto."</font>";
}}
else
{if(isset($s) AND isset($ename)){ 
  if ($hr6>1){
    echo "<hr><del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
  }
  else
    echo "<del><font color='#999999'>".$s->subject_alias." (".$va1->student_group.") (".$ename->emp_first_name." ".$ename->emp_middle_name." ".$ename->emp_last_name.") [".$va1->room_no."]<a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fvase&id=".$model->tt_id."&f=t&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-check-circle' style='font-size:16px;color:#999999'></i></a> <a target='_blank' href='/index.php?r=academics%2Ffloormanager%2Fviewu&id=".$model->tt_id."&f=u&tf=".$classtimefrom."&tt=".$classtimeto."&sub=".$va1->subject_tt."&gr=".$va1->student_group."&t=".$va1->faculty_namett."&ro=".$va1->room_no."'><i class='fa fa-times-circle' style='font-size:16px;color:#999999'></i></a><font color='#FFFFFF'>".$classtimeto."</font></font></del>";
}}
  }
  else
  {

echo "";

  }

}
echo "</td></tr>";
          }
        }
##########################################
 echo"</tbody></table>";
 ?>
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
  </body></html>
  <?php
}
else
{
echo "<font color='red'>A bunch of monkeys has jumped on the timetable. We have sent a rescue team. Please have patience.</font>";
}
  ?>
