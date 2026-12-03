<?php

use yii\helpers\Html;
use app\modules\academics\models\ModularTestAttendance;
use \aayushmhu\htmltocsv\ExportButton;
/* @var $this yii\web\View */
/* @var $model app\modules\course\models\Courses */

$this->title = Yii::t('academics', 'Modular Test Attendance Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Modular Test Attendance'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="col-xs-12">
    <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-plus"></i> <?php echo Yii::t('academics', 'Modular Test Attendance') ?></h3></div>
    <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
        <div class="col-xs-4 edusecArLangHide"></div>
        <div class="col-xs-4 edusecArLangHide"></div>
        <div class="col-xs-4 left-padding">
             <?php
echo ExportButton::widget([
  'tableid'=>'tbl',
  'filename'=>'Student Attendance Report',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
        </div>
    </div>
</div>

<div class="student-attendance-create">
    <?
    $moduledata=ModularTestAttendance::find()->andWhere(['rand_str'=>$val])->all();
    if(isset($moduledata))
    {$sl=0;
     echo "<table class ='table-bordered table table-striped' id='tbl'>";
       	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Regd No.')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Student Name')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Status')."</th>";
       	echo "</tr>";
        foreach($moduledata as $mod)
        {
            if(isset($mod))
            {
            $sl++;
            echo "<tr>";
            echo "<td class='text-center'>".$sl."</td>"; 
            echo "<td class='text-center'>".$mod->studentBy->stu_unique_id."</td>"; 
            echo "<td class='text-center'>".$mod->studentBy->stu_first_name." ".$mod->studentBy->stu_middle_name." ".$mod->studentBy->stu_last_name."</td>"; 
            if($mod->student_attendance_present_absent==1)
            echo "<td class='text-center'><font color='blue'>Present</font></td>";
            else if($mod->student_attendance_present_absent==2)
            echo "<td class='text-center'><font color='red'>Absent</font></td>";
            else if($mod->student_attendance_present_absent==3)
            echo "<td class='text-center'><font color='orange'>Debarred</font></td>";
            else
            echo "<td class='text-center'>?</td>";
            echo "</tr>";
            }
        }
         echo "</table>";
       	
    }
    ?>
</div>
