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
}
else
{
echo "";
}
  ?>
