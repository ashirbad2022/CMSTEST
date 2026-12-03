<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\SubjectClass;
use app\modules\academics\models\ModularTestAttendance;
use app\modules\academics\models\SectionHouseSubjectTeacher;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\CoursesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Modular Test Attendance Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<style>
.truncate {
   max-width: 200px !important;
   overflow: hidden;
   white-space: nowrap;
   text-overflow: ellipsis;
}

.truncate:hover{
   overflow: visible;
   white-space: normal;
   width: auto;
}
</style>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', 'Modular Test Attendance') ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    
    <div class="col-xs-3 left-padding">
   
    </div>
    <div class="col-xs-3 left-padding">
    
    </div>
    <div class="col-xs-6 left-padding">
     
    </div>
  </div>
</div>
<?= Yii::$app->session->getFlash('msgg') ?>
<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
    <div class="student-attendance-index">
   <?php
   $modulars=ModularTestAttendance::find()->select('shst_master_id')->groupBy('shst_master_id ')->all();
   if(isset($modulars))
   {$c=0;
       echo "<table class ='table-bordered table table-striped'>";
       	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Batch')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Semester')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Section/ House')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Group')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Subject')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Faculty')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Module-1')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Module-2')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Module-3')."</th>";
       	echo "<th class='text-center'>".Yii::t('report', 'Module-4')."</th></tr>";
       foreach($modulars as $m)
       {
       $sh=SectionHouseSubjectTeacher::findOne($m->shst_master_id); 
       if(isset($sh))
       {$c++;
           echo "<tr>";
           echo "<td class='text-center'>".$c."</td>";
           
           echo "<td class='text-center'>".$sh->batchBy->batch_name."</td>";
           echo "<td class='text-center'>".$sh->shst_semester."</td>";
           if($sh->shst_section_house_type=='S')
           echo "<td class='text-center'>".$sh->onlyifsectionBy->section_name."</td>";
           else
           echo "<td class='text-center'>".$sh->onlyifhouseBy->section_name."</td>";
           echo "<td class='text-center'>".$sh->student_group."</td>";
           echo "<td class='text-center'>".$sh->subjectBy->subject_name."</td>";
           echo "<td class='text-center'>".$sh->facultyBy->emp_first_name.' '.$sh->facultyBy->emp_middle_name.' '.$sh->facultyBy->emp_last_name."</td>";
           
           $m1=ModularTestAttendance::find()->andWhere(['which_modul'=>1,'shst_batch_id'=>$sh->shst_batch_id,'shst_semester'=>$sh->shst_semester,'shst_section_house_type'=>$sh->shst_section_house_type,'shst_section_house_id'=>$sh->shst_section_house_id,'shst_subject_id'=>$sh->shst_subject_id])->One();
           if(isset($m1) AND $m1>0)
           echo "<td class='text-center'>".Html::a('View', ['attendancereport', 'val' => $m1->rand_str])."</td>";
           else
           echo "<td class='text-center'>-</td>";
           
           $m2=ModularTestAttendance::find()->andWhere(['which_modul'=>2,'shst_batch_id'=>$sh->shst_batch_id,'shst_semester'=>$sh->shst_semester,'shst_section_house_type'=>$sh->shst_section_house_type,'shst_section_house_id'=>$sh->shst_section_house_id,'shst_subject_id'=>$sh->shst_subject_id])->One();
           if(isset($m2) AND $m2>0)
           echo "<td class='text-center'>".Html::a('View', ['attendancereport', 'val' => $m2->rand_str])."</td>";
           else
           echo "<td class='text-center'>-</td>";
           
           $m3=ModularTestAttendance::find()->andWhere(['which_modul'=>3,'shst_batch_id'=>$sh->shst_batch_id,'shst_semester'=>$sh->shst_semester,'shst_section_house_type'=>$sh->shst_section_house_type,'shst_section_house_id'=>$sh->shst_section_house_id,'shst_subject_id'=>$sh->shst_subject_id])->One();
           if(isset($m3) AND $m3>0)
           echo "<td class='text-center'>".Html::a('View', ['attendancereport', 'val' => $m3->rand_str])."</td>";
           else
           echo "<td class='text-center'>-</td>"; 
          
            $m4=ModularTestAttendance::find()->andWhere(['which_modul'=>4,'shst_batch_id'=>$sh->shst_batch_id,'shst_semester'=>$sh->shst_semester,'shst_section_house_type'=>$sh->shst_section_house_type,'shst_section_house_id'=>$sh->shst_section_house_id,'shst_subject_id'=>$sh->shst_subject_id])->One();
           if(isset($m4) AND $m4>0)
           echo "<td class='text-center'>".Html::a('View', ['attendancereport', 'val' => $m4->rand_str])."</td>";
           else
           echo "<td class='text-center'>-</td>"; 
           
           echo "</tr>";
       }
       }
      echo "</table>"; 
   }
   ?>
        
  
       </div>
     </div>
   </div>
</div>
