<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
use app\modules\academics\models\EvaluatorMaster;
use app\modules\academics\models\EvaluatorMasterRecheckBackup;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use \app\modules\academics\models\UniversitySubjects;
use \app\modules\academics\models\SemesterDefined;
use \app\modules\student\models\StuInfo;
use \app\modules\student\models\StuMaster;
use \aayushmhu\htmltocsv\ExportButton;
use app\modules\academics\models\StudentMarks;
use app\modules\academics\models\EodImprovementCart;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$tosend="";
$this->title = Yii::t('fees', 'Consolidated Autonomous Examination Marks');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
$cour = $batchModel ? $batchModel->batch_course_id : null;

/*
 * PERFORMANCE OPTIMIZATION ONLY
 * All models below are preloaded by prepareF3DisplayData().
 * These helpers do NOT execute SQL.
 */
$getStuInfo = static function ($regd) use (&$stuInfoMap) {
    return $stuInfoMap[$regd] ?? null;
};

$getStuMaster = static function ($id) use (&$stuMasterMap) {
    return $stuMasterMap[$id] ?? null;
};

$getSectionMaster = static function ($id) use (&$sectionMasterMap) {
    return $sectionMasterMap[$id] ?? null;
};

$getSubject = static function ($subjectCode) use (&$subjectMap) {
    return $subjectMap[$subjectCode] ?? null;
};

$getUniversitySubject = static function ($subjectCode) use (&$universitySubjectMap) {
    return $universitySubjectMap[$subjectCode] ?? null;
};
?>

 <?= Yii::$app->session->getFlash('msg') ?>

<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?= $this->title ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
      <div class="col-xs-3 left-padding">
	
	</div>
	<div class="col-xs-6 left-padding edusecArLangHide">
	    <?php
echo ExportButton::widget([
  'tableid'=>'tblx',
  'filename'=>'Autonomous Semester Marks',
  'options' => [
    'id'=>\aayushmhu\htmltocsv\ExportButton::DEFAULT_BUTTON,
    'class'=>'btn btn-primary',
  ],
]);
?>
	</div>

	<div class="col-xs-1 left-padding">
	
	</div>
	<div class="col-xs-2 left-padding">
	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('hostel', "Back"), ['index'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	</div>
  </div>
</div>

<?php
// Subject list, student list and master data are preloaded once by prepareF3DisplayData().
// F3 calculation logic remains below unchanged.
?>

<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
	<div class="bank-master-index">
	  <?php
	  if(count($data)>0)
	  {
	   echo "<table class ='table-bordered table table-striped' id='tblx'>
	   <form action='/index.php?r=academics%2Fautonomous-markview%2Fautonomouspublish' method='post'>
	   <tr><th class='text-center'>SL</th><th class='text-center'>REGISTRATION NO.</th><th class='text-center'>STUDENT NAME</th>";
	   
	  foreach($data as $d)
	  {
	      if($getUniversitySubject($d['subject_code'])->subject_type=='T')
	      {
	          if($getUniversitySubject($d['subject_code'])->special_type!='')
	          {
	           
	          if($getUniversitySubject($d['subject_code'])->special_type=='EXT')
	              {
	               echo "<th class='text-center' colspan='3'>".$d['subject_code']."</th>";   
	              }
	          if($getUniversitySubject($d['subject_code'])->special_type=='INT')
	              {
	             echo "<th class='text-center' colspan='8'>".$d['subject_code']."</th>";    
	              }
	          }
	          else
	  echo "<th class='text-center' colspan='10'>".$d['subject_code']."</th>";
	      }
	      else
	      {
	          echo "<th class='text-center' colspan='3'>".$d['subject_code']."</th>";
	      }
	      
	  }
	  echo "<th class='text-center'>SGPA</th></tr>";
	  }
	  else
	  {
	      echo "No data found!";
	  }
	  
	  if(count($data)>0)
	  {
	   echo "<tr><th class='text-center' colspan='3'></th>";
	    
	  foreach($data as $d)
	  {
	      if($getUniversitySubject($d['subject_code'])->subject_type=='T')
	      {
	          if($getUniversitySubject($d['subject_code'])->special_type!='')
	          {
	          
	          if($getUniversitySubject($d['subject_code'])->special_type=='EXT')
	              {
	               echo "<th class='text-center' colspan='3'>THEORY</th>";   
	              }
	          if($getUniversitySubject($d['subject_code'])->special_type=='INT')
	              {
	             echo "<th class='text-center' colspan='8'>THEORY</th>";    
	              }
	              
	          }
	          else
	      echo "<th class='text-center' colspan='10'>THEORY</th>";    
	      }
	      else
	      {
	  echo "<th class='text-center' colspan='3'>LAB</th>";
	      }
	  }
	  echo "</tr>";
	  }
	  
	  if(count($data)>0)
	  {
	   echo "<tr><th class='text-center' colspan='3'></th>";
	    
	  foreach($data as $d)
	  {
	      if($getUniversitySubject($d['subject_code'])->subject_type=='T')
	      {
	          if($getUniversitySubject($d['subject_code'])->special_type!='')
	          {
	              if($getUniversitySubject($d['subject_code'])->special_type=='EXT')
	              {
	               echo "<th class='text-center' colspan='3'>".$getUniversitySubject($d['subject_code'])->subject_name."</th>";   
	              }
	          if($getUniversitySubject($d['subject_code'])->special_type=='INT')
	              {
	               echo "<th class='text-center' colspan='8'>".$getUniversitySubject($d['subject_code'])->subject_name."</th>";  
	              }
	          
	          }
	          else
	  echo "<th class='text-center' colspan='10'>".$getUniversitySubject($d['subject_code'])->subject_name."</th>";
	      }
	      else
	      {
	    echo "<th class='text-center' colspan='3'>".$getUniversitySubject($d['subject_code'])->subject_name."</th>";      
	      }
	  }
	  echo "</tr>";
	  }
	  if(count($data)>0)
	  {
	   echo "<tr><th class='text-center' colspan='3'></th>";
	    
	  foreach($data as $d)
	  {
	      if($getUniversitySubject($d['subject_code'])->subject_type=='T')
	      {
	          if($getUniversitySubject($d['subject_code'])->special_type!='')
	          {
	              if($getUniversitySubject($d['subject_code'])->special_type=='EXT')
	              {
	               echo "<th class='text-center'>ESE<br>Mark</th>";   
	              }
	          if($getUniversitySubject($d['subject_code'])->special_type=='INT')
	              {
	               echo "<th class='text-center' colspan='6'>Internal<br>Mark</th>";  
	              }
	  
	  echo "<th class='text-center'>GRADE</th>";
	  echo "<th class='text-center'>CREDIT<br>INDEX</th>";
	          }
	          else
	          {
	  echo "<th class='text-center'>ESE<br>Mark</th>";
	  echo "<th class='text-center' colspan='6'>Internal<br>Mark</th>";
	  echo "<th class='text-center'>Total<br>Mark</th>";
	  echo "<th class='text-center'>GRADE</th>";
	  echo "<th class='text-center'>CREDIT<br>INDEX</th>";
	          }
	      }
	      else
	      {
	    echo "<th class='text-center'>Practical<br>Mark</th>";
	    echo "<th class='text-center'>GRADE</th>";
	    echo "<th class='text-center'>CREDIT<br>INDEX</th>";
	      }
	  }
	  echo "</tr>";
	  }
	  
	  
	   if(count($data)>0)
	  {
	   echo "<tr><th class='text-center' colspan='3'></th>";
	    
	  foreach($data as $d)
	  {
	      if($getUniversitySubject($d['subject_code'])->subject_type=='T')
	      {
	          if($getUniversitySubject($d['subject_code'])->special_type!='')
	          {
	              if($getUniversitySubject($d['subject_code'])->special_type=='EXT')
	              {
	               echo "<th class='text-center'></th>";   
	              }
	          if($getUniversitySubject($d['subject_code'])->special_type=='INT')
	              {
	                
	  echo "<th class='text-center'>Modular Test/ Mid Semester</th>";
	  echo "<th class='text-center'>Subject Specific Project</th>";
	   echo "<th class='text-center'>Assignment</th>";
	   echo "<th class='text-center'>Quiz</th>";  
	   echo "<th class='text-center'>Attendance</th>";
	   echo "<th class='text-center'>Total</th>";
	              }
	  
	  echo "<th class='text-center' colspan='2'></th>";
	  
	          }
	          else
	          {
	  echo "<th class='text-center'></th>";
	  
	 echo "<th class='text-center'>Modular Test/ Mid Semester</th>";
	  echo "<th class='text-center'>Subject Specific Project</th>";
	   echo "<th class='text-center'>Assignment</th>";
	   echo "<th class='text-center'>Quiz</th>";  
	   echo "<th class='text-center'>Attendance</th>";
	   echo "<th class='text-center'>Total</th>";
	  echo "<th class='text-center' colspan='3'></th>";
	          }
	      }
	      else
	      {
	    echo "<th class='text-center'>Practical<br>Mark</th>";
	    echo "<th class='text-center'>GRADE</th>";
	    echo "<th class='text-center'>CREDIT<br>INDEX</th>";
	      }
	  }
	  echo "</tr>";
	  }
	  
	  
	  if(count($data)>0)
	  {
	      $sl=0;
	  if($resway->result_way==1)
	  {
	      $sl=$off;
	  foreach($data2 as $d2)
	  {
	      
	  
      $thestuinfo=$getStuInfo($d2['stu_regd']);
      $studentMasterId=$thestuinfo ? $thestuinfo->stu_info_stu_master_id : null;
      $thestumaster=$getStuMaster($studentMasterId);
      $mastersection=$thestumaster ? $getSectionMaster($thestumaster->stu_master_branch_id) : null;
echo "<tr><th class='text-center'>".$getSectionMaster($getStuMaster($studentMasterId)->stu_master_branch_id)->section_master_name."</th><th class='text-center'>".$d2['stu_regd']."</th><th class='text-center'>".$getStuInfo($d2['stu_regd'])->stu_first_name." ".$getStuInfo($d2['stu_regd'])->stu_middle_name." ".$getStuInfo($d2['stu_regd'])->stu_last_name."</th>";
	  $sl++;
	  
	  $subjectcount=0;
	  $totalcredits=0;
	  $totalgradepoint=0;
	  foreach($data as $d)
	  {
	      $thestuinfo=$getStuInfo($d2['stu_regd']);
	   $thestumaster=$getStuMaster($thestuinfo->stu_info_stu_master_id);
	   $mastersection=$getSectionMaster($thestumaster->stu_master_branch_id);
	   
	      $subcode=$getSubject($d['subject_code']);
	      $papercheck=$getUniversitySubject($d['subject_code']);
	      
	      if($papercheck->subject_type=='T' AND $papercheck->special_type=='')
	      {
	          unset($total);
	          unset($ese);
	          unset($internal);
	          unset($isexist);
	          $ese=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          
	           $esecheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          /* RECHECK LOGIC: keep the higher mark between existing/improvement/re-improvement and recheck */
	          if(isset($esecheck) && (!isset($ese) || $esecheck > $ese)){$ese=$esecheck;}
	          
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          $internal=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          
	            $internalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          /* RECHECK LOGIC: keep the higher internal mark */
	          if(isset($internalcheck) && (!isset($internal) || $internalcheck > $internal)){$internal=$internalcheck;}
	          /*
	           * ================= BATCH 58 EOD THEORY INTERNAL OVERRIDE =================
	           * EOD mark_float is the COMPLETE internal mark (out of 100).
	           * When it exists, normal internal / improvement / re-improvement / recheck
	           * internal is not used for the final internal mark.
	           * LAB logic is not changed by this block.
	           * ========================================================================
	           */
	          if((int)$b===58)
	          {
	              $batch58EodRow=($eodStorageMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);

	              if($batch58EodRow)
	              {
	                  $internal=round((float)$batch58EodRow->mark_float,2);
	              }
	          }
	          
	          
	          if(isset($ese)){$ese=round($ese);}    
	      if($internal!=''){$internal=round($internal);}    
	          
	          if(!isset($ese) AND isset($isexist))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	      echo "<td class='text-center'>".$ese."</td>";
	      echo "<td class='text-center'>".$internal."</td>";
	      
	      
	      if(!isset($ese) AND $internal==''){$total="";}
	      else if(!isset($ese) AND $internal!=''){$total="$internal";}
	      else if(isset($ese) AND $internal==''){$total="$ese";}
	      else
	      {
	       $total=$ese+$internal;   
	      }
	      echo "<td class='text-center'>".$total."</td>";
	      if(isset($isexist)){
	          $subjectcount++;
	  
	  
	    //if($cour==1)
	    if(1==1)
	    {
	        
	      if($total>=180){$grade="O"; $ci=10;}
	      else if($total>=160 AND $total<180){$grade="E"; $ci=9;}
	      else if($total>=140 AND $total<160){$grade="A"; $ci=8;}
	      else if($total>=120 AND $total<140){$grade="B"; $ci=7;}
	      else if($total>=100 AND $total<120){$grade="C"; $ci=6;}
	      else if($total>=80 AND $total<100){$grade="D"; $ci=5;}
	      else if($total<80 AND isset($ese)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	       if($grade!="S")
	     {
	      if(isset($ese) AND $ese<35 AND $internal!='' AND $internal<45)
	      {$grade="F(ESE,CIE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal!='' AND $internal>=45){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal==''){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese>=35 AND $internal!='' AND $internal<45)
	      {$grade="F(CIE)"; $ci=2;}
	     }
	    } 
	    
	    else
	    {
	        
	      if($total>=135){$grade="O"; $ci=10;}
	      else if($total>=120 AND $total<135){$grade="E"; $ci=9;}
	      else if($total>=105 AND $total<120){$grade="A"; $ci=8;}
	      else if($total>=90 AND $total<105){$grade="B"; $ci=7;}
	      else if($total>=75 AND $total<90){$grade="C"; $ci=6;}
	      else if($total>=60 AND $total<75){$grade="D"; $ci=5;}
	      else if($total<60 AND isset($ese)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	       if($grade!="S")
	     {
	      if(isset($ese) AND $ese<35 AND $internal!='' AND $internal<22.5)
	      {$grade="F(ESE,CIE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal!='' AND $internal>=22.5){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal==''){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese>=35 AND $internal!='' AND $internal<22.5)
	      {$grade="F(CIE)"; $ci=2;}
	     }
	    } 
	     
	      echo "<td class='text-center'>".$grade."</td>";
	       $sub_cred=$getUniversitySubject($d['subject_code'])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>"; 
	  echo "<td class='text-center'></td>"; 
	  }
	      
	      }
	      ##############
	       else if($papercheck->subject_type=='T' AND $papercheck->special_type=='EXT')
	      {
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          $ese=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          
	           $esecheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          /* RECHECK LOGIC: keep the higher mark between existing/improvement/re-improvement and recheck */
	          if(isset($esecheck) && (!isset($ese) || $esecheck > $ese)){$ese=$esecheck;}
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          if(isset($ese)){$ese=round($ese);} 
	          if(!isset($ese) AND isset($isexist))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	      echo "<td class='text-center'>".$ese."</td>";
	      
	      if(!isset($ese)){$total="";}
	      else if(isset($ese)){$total="$ese";}
	      if(isset($isexist)){
	          $subjectcount++;
	         
	         if($papercheck->special_mark==100)
	         {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total>=35 AND $total<50){$grade="D"; $ci=5;}
	      else if($total<35 AND isset($ese)){$grade="F(ESE)"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	         else
	         {
	      $grade="?"; $ci=0;
	         }
	      
	      echo "<td class='text-center'>".$grade."</td>";
	       $sub_cred=$getUniversitySubject($d['subject_code'])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>"; 
	  echo "<td class='text-center'></td>"; 
	  }
	      
	      }
	      
	      ##############
	      #######&&&####
	else if($papercheck->subject_type=='T' AND $papercheck->special_type=='INT')
	      {
	          unset($total);
	          unset($internal);
	          unset($isexist);
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          $internal=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          
	           $internalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          /* RECHECK LOGIC: keep the higher internal mark */
	          if(isset($internalcheck) && (!isset($internal) || $internalcheck > $internal)){$internal=$internalcheck;}
	          /*
	           * ================= BATCH 58 EOD THEORY INTERNAL OVERRIDE =================
	           * EOD mark_float is the COMPLETE internal mark (out of 100).
	           * When it exists, normal internal / improvement / re-improvement / recheck
	           * internal is not used for the final internal mark.
	           * LAB logic is not changed by this block.
	           * ========================================================================
	           */
	          if((int)$b===58)
	          {
	              $batch58EodRow=($eodStorageMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);

	              if($batch58EodRow)
	              {
	                  $internal=round((float)$batch58EodRow->mark_float,2);
	              }
	          }
	          
	          if($internal!=''){$internal=round($internal);} 
	          if($internal=='' AND isset($isexist))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	      echo "<td class='text-center'>".$internal."</td>";
	      
	      if($internal==''){$total="";}
	      else if($internal!=''){$total="$internal";}
	      
	      
	      if(isset($isexist)){
	          $subjectcount++;
	  if($papercheck->special_mark==100)
	         {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total>=35 AND $total<50){$grade="D"; $ci=5;}
	      else if($total<35 AND $total!=''){$grade="F"; $ci=2;}
	      
	      else 
	      {$grade="S"; $ci=0;}
	         }
	   else if($papercheck->special_mark==50)
	         {
	      if($total>=45){$grade="O"; $ci=10;}
	      else if($total>=40 AND $total<45){$grade="E"; $ci=9;}
	      else if($total>=35 AND $total<40){$grade="A"; $ci=8;}
	      else if($total>=30 AND $total<35){$grade="B"; $ci=7;}
	      else if($total>=25 AND $total<30){$grade="C"; $ci=6;}
	      else if($total>=17.5 AND $total<25){$grade="D"; $ci=5;}
	      else if($total<17.5 AND $total!=''){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	         else
	         {
	      $grade="?"; $ci=0;
	         }
	      echo "<td class='text-center'>".$grade."</td>";
	       $sub_cred=$getUniversitySubject($d['subject_code'])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>"; 
	  echo "<td class='text-center'></td>"; 
	  }
	      
	      }      
	      
	      ####&&###
	      else
	      {
	          unset($total);
	           unset($isexist);
	          $total=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	          $totalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	          /* RECHECK LOGIC: keep the higher lab mark */
	          if(isset($totalcheck) && (!isset($total) || $totalcheck > $total)){$total=$totalcheck;}
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	          
	          if($total!=''){$total=round($total);} 
	          
	  echo "<td class='text-center'>".$total."</td>";
	  
	  if(isset($isexist)){$subjectcount++;
	  
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total<50 AND $total!=''){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      echo "<td class='text-center'>".$grade."</td>";
	       $sub_cred=$getUniversitySubject($d['subject_code'])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>";    
	  echo "<td class='text-center'></td>"; 
	  }
	      }
	  }
	  
	  if($totalcredits==0)
	  {
	  echo "<th class='text-center'>-</th></tr>";     
	  }
	  else
	  {
	       if($totalgradepoint==''){$totalgradepoint=0;}
	  $gradeobtained=round(($totalgradepoint/$totalcredits),2);
	  echo "<th class='text-center'>".$gradeobtained."</th></tr>"; 
	  }
	  
	  }
	  }
	  
	  else
	  {
	      
	      $sl=$off;
	  foreach($data2 as $d2)
	  {
	      
      $thestuinfo=$getStuInfo($d2['stu_regd']);
      $studentMasterId=$thestuinfo ? $thestuinfo->stu_info_stu_master_id : null;
      $thestumaster=$getStuMaster($studentMasterId);
      $mastersection=$thestumaster ? $getSectionMaster($thestumaster->stu_master_branch_id) : null;
$thestuinfo=$getStuInfo($d2['stu_regd']);
	   $thestumaster=$getStuMaster($thestuinfo->stu_info_stu_master_id);
	   $mastersection=$getSectionMaster($thestumaster->stu_master_branch_id);
	      
	  echo "<tr><th class='text-center'>".$getSectionMaster($getStuMaster($studentMasterId)->stu_master_branch_id)->section_master_name."</th><th class='text-center'>".$d2['stu_regd']."</th><th class='text-center'>".$getStuInfo($d2['stu_regd'])->stu_first_name." ".$getStuInfo($d2['stu_regd'])->stu_middle_name." ".$getStuInfo($d2['stu_regd'])->stu_last_name."</th>";
	  $sl++;
	  
	  $subjectcount=0;
	  $totalcredits=0;
	  $totalgradepoint=0;
	  foreach($data as $d)
	  {
	      $subcode=$getSubject($d['subject_code']);
	      $papercheck=$getUniversitySubject($d['subject_code']);
	      
	      if($papercheck->special_type!='EXT')
	      {
	      if(!isset($subcode)){echo "<font color='red'> The Subjcet Code ".$d['subject_code']." don't exist in <a href='https://cms.gift.edu.in/index.php?r=course%2Fsubjects%2Findex' target='_blank'>Subject List</a>. The Mark will be fetched after updating the Subject Code against the proper Subject in the Subject List.";exit;}
	      }
	      
	      if($papercheck->subject_type=='T' AND $papercheck->special_type=='EXT')
	      {
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          unset($tosend);
	          $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^subject_code,".$d['subject_code']."^subject_type,T";
	          $ese=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	           $esecheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          /* RECHECK LOGIC: keep the higher mark between existing/improvement/re-improvement and recheck */
	          if(isset($esecheck) && (!isset($ese) || $esecheck > $ese)){$ese=$esecheck;}
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          if(isset($ese)){$ese=round($ese);} 
	          if(!isset($ese))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	      echo "<td class='text-center'>".$ese."</td>";
	      $tosend.="^end_sem,".$ese;
	      if(!isset($ese)){$total=0;}
	      else if(isset($ese)){$total="$ese";}
	      if(isset($isexist)){
	          $subjectcount++;
	         
	         if($papercheck->special_mark==100)
	         {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total>=35 AND $total<50){$grade="D"; $ci=5;}
	      else if($total<35 AND isset($ese)){$grade="F(ESE)"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	         else
	         {
	      $grade="?"; $ci=0;
	         }
	      
	      echo "<td class='text-center'>".$grade."</td>";
	      $tosend.="^grade,".$grade;
	       $sub_cred=$getUniversitySubject($d['subject_code'])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      $tosend.="^subject_credit,".$sub_cred;
	      echo "<td class='text-center'>".$cp."</td>";
	      $tosend.="^credit_index,".$cp;
	      echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>"; 
	  echo "<td class='text-center'></td>"; 
	  }
	      
	      }
	      
	############################# BELOW INTERNAL ONLY###########
	
	else if($papercheck->subject_type=='T' AND $papercheck->special_type=='INT')
	      {
	         $tosend =
    "stu_id,".$thestuinfo->stu_info_stu_master_id.
    "^stu_regd,".$d2['stu_regd'].
    "^batch,".$b.
    "^course,".$thestumaster->stu_master_course_id.
    "^branch,".$thestumaster->stu_master_branch_id.
    "^semester,".$s.
    "^subject_code,".$d['subject_code'].
    "^subject_type,T";
	            $above="";
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          
	          unset($internal);
	          /*
	           * ================= BATCH 58 EOD THEORY INTERNAL OVERRIDE =================
	           * EOD mark_float is the COMPLETE internal mark (out of 100).
	           * If EOD exists, skip the normal component calculation for the final mark.
	           * EOD breakup is stored separately:
	           *   eod_mid_sem = eod_improvement_cart.mid_sem
	           *   eod_cie     = eod_improvement_cart.cie
	           * Normal component fields are sent as 0 so they are not considered as EOD.
	           * LAB logic is intentionally unchanged.
	           * ========================================================================
	           */
	          $batch58EodRow=NULL;
	          if((int)$b===58)
	          {
	              $batch58EodRow=($eodStorageMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);

	              if($batch58EodRow)
	              {
	                  $eodMidSem=is_numeric($batch58EodRow->mid_sem)?round((float)$batch58EodRow->mid_sem,2):0;
	                  $eodCie=is_numeric($batch58EodRow->cie)?round((float)$batch58EodRow->cie,2):0;

	                  /* Final theory internal comes only from EOD mark_float */
	                  $internal=round((float)$batch58EodRow->mark_float,2);

	                  /* Keep table alignment; show EOD breakup instead of normal components */
	                  $above="<td>".$eodMidSem."</td><td colspan='4' class='text-center'>EOD CIE: ".$eodCie."</td>";

	                  /* Do not store normal components as part of EOD */
	                  $tosend.="^mid_sem,0";
	                  $tosend.="^subject_specific_project,0";
	                  $tosend.="^assignment,0";
	                  $tosend.="^quiz,0";
	                  $tosend.="^attendance,0";

	                  /* Store EOD breakup in dedicated columns */
	                  $tosend.="^eod_mid_sem,".$eodMidSem;
	                  $tosend.="^eod_cie,".$eodCie;
	              }
	          }
	          if(!isset($internal))
	          {
	          if($batchModel->exam_relatin=='AUTONOMOUS')
	              {
	               $internal1=0;
	               $internal2=0;
	         ##Modular Test   
	         //if($cour==1)
	         if(1==1)
        {
	              $modulartest=array(69,75);
	               
	          
	               $temp1=0;
	              $temp2=0;
	              $temp1+=(float)($smSum($studentMasterId, $subcode->subject_id, 'base_sum', $modulartest) ?? 0);
	            
	          $temp2+=(float)($smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $modulartest) ?? 0);
	          
	          if($temp1>$temp2)
	          {
	           $internal1+=$temp1;  
	          }
	          else
	          {
	          $internal1+=$temp2;    
	          }
	          
	           if($b==76)
	          {
	           $internal1=$internal1;   
	          }
	          else if($b==58 && (int)$subcode->subject_id === 1171)
{
    if($internal1>75){
        $internal1=75;
    }

    $internal1=round((($internal1/75)*50),2);
}

else if($b==58)
{
    if($internal1>150){
        $internal1=149;
    }

    $internal1=round((($internal1/150)*50),2);
}

	          else
	          {
	          if($internal1>75){$internal1=74;}
	           $internal1=round((($internal1/75)*50),2);
	          }
	         
	          
	              }
	          else
	          {
	              $temp1=0;
	              $temp2=0;
	              $temp1=$smSum($studentMasterId, $subcode->subject_id, 'base_sum', 74);
	            
	          $temp2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 74);
	          
	          if($temp1>$temp2)
	          {
	           $temp1=$temp1;  
	          }
	          else
	          {
	          $temp1=$temp2;    
	          }
	          
	          
	          $internal1+=$temp1; 
	          }
	          
	          if(isset($internal1))
	          {
	         $above.="<td>".$internal1."</td>";
	         $tosend.="^mid_sem,".$internal1;
	          }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^mid_sem,0";
	         }
	          
	              $temp3=0;
	              $temp4=0;
	         
	         #Subject Specific Project 
	           $temp3=$smSum($studentMasterId, $subcode->subject_id, 'base_sum', 65);
	            
	          $temp4=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 65);
	           //if($cour==1)
	           if(1==1)
        {
	         $temp3=$temp3*0.15;
	          $temp4=$temp4*0.15;
        }
        else
        {
           $temp3=$temp3*0.075;
	          $temp4=$temp4*0.075; 
        }
	          if($temp3>$temp4)
	          {
	           $temp3=$temp3;  
	          }
	          else
	          {
	          $temp3=$temp4;    
	          }
	          
	           if(isset($temp3))
	           {
	         $above.="<td>".$temp3."</td>";
	         $tosend.="^subject_specific_project,".$temp3;
	           }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^subject_specific_project,0";
	         }
	          $internal1+=$temp3; 
	          ##
	          unset($quizmark);
	          $quiz=array(70,71,72,73,80,81);
	          /*
 * FIX: reset assignment mark for each subject.
 * Prevent previous subject's assignment mark from carrying forward.
 */
unset($assignmentmark);
$assignment=array(48,52);
	          
	          $isquiz=$smCount($studentMasterId, $subcode->subject_id, $quiz);
	         
	          $isssignment=$smCount($studentMasterId, $subcode->subject_id, $assignment);
	          
	          if($isssignment>0)
	          {
	              $assignmentmark=0;
	              foreach($assignment as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=(float)($smSum($studentMasterId, $subcode->subject_id, 'base_sum', $in) ?? 0);
	            
	          $temp2+=(float)($smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $in) ?? 0);
	           //if($cour==1)
	           if(1==1)
        {
        }
        else
        {
         $temp1=$temp1/2;
         $temp2=$temp2/2;   
        }
	          
	          if($temp1>$temp2)
	          {
	           $assignmentmark+=$temp1;  
	          }
	          else
	          {
	          $assignmentmark+=$temp2;    
	          }
	               }
	           $internal1+=$assignmentmark;   
	          }
	          
	           if(isset($assignmentmark))
	           {
	         $above.="<td>".$assignmentmark."</td>";
	         $tosend.="^assignment,".$assignmentmark;
	           }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^assignment,0";
	         }
	          if($isquiz>0)
	          {
	              $quizmark=0;
	              foreach($quiz as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=(float)($smSum($studentMasterId, $subcode->subject_id, 'base_sum', $in) ?? 0);
	            
	          $temp2+=(float)($smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $in) ?? 0);
	          
	           //if($cour==1)
	           if(1==1)
        {
            $temp1=round(($temp1/6),2);
            $temp2=round(($temp2/6),2);
        }
        else
        {
            $temp1=$temp1/8;
            $temp2=$temp2/8;
        }
	          
	          if($temp1>$temp2)
	          {
	           $quizmark+=$temp1;  
	          }
	          else
	          {
	          $quizmark+=$temp2;    
	          }
	               }
	           $internal1+=$quizmark;   
	          }
	          
	         if(isset($quizmark))
{
    $above.="<td>".$quizmark."</td>";
    $tosend.="^quiz,".$quizmark;
}
else
{
    $above.="<td>0</td>";
    $tosend.="^quiz,0";
}
	          ##
	        
	          
	              }
	              else
	              {
	                
	          $internal1=$smSum($studentMasterId, $subcode->subject_id, 'base_sum');
	            
	          $internal2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum');
	              }
	          if($internal1>$internal2){
                  $internal=$internal1;
              }
              else if($internal1<$internal2){
                  $internal=$internal2;
              }
              else
              {
                  /*
                   * FIX: if both calculated internal values are equal,
                   * keep that value instead of leaving $internal undefined.
                   */
                  if($internal1 !== null && $internal1 !== ''){
                      $internal=$internal1;
                  }
                  else if($internal2 !== null && $internal2 !== ''){
                      $internal=$internal2;
                  }
              }
	          
	          
	          $cur_subtotal = ($attendanceMap[$studentMasterId.'|'.$subcode->subject_id]['total'] ?? 0);

    $cur_subtotalclassesattendedbystudentx = ($attendanceMap[$studentMasterId.'|'.$subcode->subject_id]['present'] ?? 0);
    
    if($cur_subtotal==0)
                             {
                             $attendance_marks=0;    
                             }
                             else
                             {
                                // if($cour==1)
                                if(1==1)
        {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*15,2); 
                             
                             if($papercheck->special_mark==100 && isset($internal) && is_numeric($internal))
             {
                 /*
                  * Existing attendance cap retained.
                  * Apply it only when an internal mark exists.
                  */
                 $attendance_marks = min(
                     $attendance_marks,
                     15,
                     max(0, 99 - (float)$internal)
                 );
             }
                             
                             
        }
        else
        {
            $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*7.5,2); 
        }
                             }
    if(isset($internal)){$internal=$internal+$attendance_marks;}
    if(isset($internal)){$internal=round($internal);}
	          ######### 5 Mark added for attendance for MTech student####
	          if($b==62)
	          {$attendance_marks=5;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	          else if($b==61)
	          {
	              $attendance_marks=4;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	           else if($b==76)
	          {
	              $attendance_marks=12;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	           else if($b==68)
	          {
	              $attendance_marks=12;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	           if(isset($attendance_marks))
	           {
	         $above.="<td>".$attendance_marks."</td>";
	         $tosend.="^attendance,".$attendance_marks;
	           }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^attendance,0";
	         }
	          #########
	          }
	          $total=0;
	          if(!isset($internal))
	          {
	          // echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else
	     
	      $total+=$internal;
	      
	      if(!isset($internal) AND $attendance_marks>0){$total+=$attendance_marks;}
	      
	      /*
	       * Existing EOD comparison is retained for all batches except 58.
	       * Batch 58 EOD was already applied above as the complete internal mark.
	       */
	      if((int)$b!==58)
	      {
	          $eodmarkexist=($eodMaxMarkFloatMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);
	          if(isset($eodmarkexist) AND ($eodmarkexist>$total || !isset($total))){
	              if($papercheck->special_mark==100){$total=$eodmarkexist;}
	              if($papercheck->special_mark==50){$total=round($eodmarkexist/2);}
	          }
	      }
	      
	      
	       echo $above."<td class='text-center'>".$total."</td>";
	      unset($above);
	      if($total!=''){
	             $subjectcount++;
	  if($papercheck->special_mark==100)
	         {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total>=35 AND $total<50){$grade="D"; $ci=5;}
	      else if($total<35 AND $total!=''){$grade="F(INT)"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	  else if($papercheck->special_mark==50)
	         {
	      if($total>=45){$grade="O"; $ci=10;}
	      else if($total>=40 AND $total<45){$grade="E"; $ci=9;}
	      else if($total>=35 AND $total<40){$grade="A"; $ci=8;}
	      else if($total>=30 AND $total<35){$grade="B"; $ci=7;}
	      else if($total>=25 AND $total<30){$grade="C"; $ci=6;}
	      else if($total>=17.5 AND $total<25){$grade="D"; $ci=5;}
	      else if($total<17.5 AND $total!=''){$grade="F(INT)"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	         else
	         {
	      $grade="?"; $ci=0;
	         }
	      echo "<td class='text-center'>".$grade."</td>";
	      $sub_cred=$getUniversitySubject($d['subject_code'])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      $tosend .= "^internal,".$total;
$tosend .= "^grade,".$grade;
$tosend .= "^subject_credit,".$sub_cred;
$tosend .= "^credit_index,".$cp;

echo '<input type="hidden" name="_dda[]" value="' .
    Html::encode($tosend) .
    '">';

unset($tosend);
	  }
	  else
	  {
	  echo "<td class='text-center'></td>";  
	  echo "<td class='text-center'></td>"; 
	  }
	  
	  
	      }
	
	
	
	
	################## ABOVE INTERNAL ONLY ###############
	      
	      else if($papercheck->subject_type=='T' AND $papercheck->special_type=='')
	      {
	        unset($tosend);
	      $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^subject_code,".$d['subject_code']."^subject_type,T";
	           unset($above);
	         $above="";
	           
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          $ese=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          
	           $esecheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          /* RECHECK LOGIC: keep the higher mark between existing/improvement/re-improvement and recheck */
	          if(isset($esecheck) && (!isset($ese) || $esecheck > $ese)){$ese=$esecheck;}
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N','__stu_code_not_null'=>true]);
	          $internal=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          
	           $internalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          /* RECHECK LOGIC: keep the higher internal mark */
	          if(isset($internalcheck) && (!isset($internal) || $internalcheck > $internal)){$internal=$internalcheck;}
	          /*
	           * ================= BATCH 58 EOD THEORY INTERNAL OVERRIDE =================
	           * EOD mark_float is the COMPLETE internal mark (out of 100).
	           * If EOD exists, skip the normal component calculation for the final mark.
	           * EOD breakup is stored separately:
	           *   eod_mid_sem = eod_improvement_cart.mid_sem
	           *   eod_cie     = eod_improvement_cart.cie
	           * Normal component fields are sent as 0 so they are not considered as EOD.
	           * LAB logic is intentionally unchanged.
	           * ========================================================================
	           */
	          $batch58EodRow=NULL;
	          if((int)$b===58)
	          {
	              $batch58EodRow=($eodStorageMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);

	              if($batch58EodRow)
	              {
	                  $eodMidSem=is_numeric($batch58EodRow->mid_sem)?round((float)$batch58EodRow->mid_sem,2):0;
	                  $eodCie=is_numeric($batch58EodRow->cie)?round((float)$batch58EodRow->cie,2):0;

	                  /* Final theory internal comes only from EOD mark_float */
	                  $internal=round((float)$batch58EodRow->mark_float,2);

	                  /* Keep table alignment; show EOD breakup instead of normal components */
	                  $above="<td>".$eodMidSem."</td><td colspan='4' class='text-center'>EOD CIE: ".$eodCie."</td>";

	                  /* Do not store normal components as part of EOD */
	                  $tosend.="^mid_sem,0";
	                  $tosend.="^subject_specific_project,0";
	                  $tosend.="^assignment,0";
	                  $tosend.="^quiz,0";
	                  $tosend.="^attendance,0";

	                  /* Store EOD breakup in dedicated columns */
	                  $tosend.="^eod_mid_sem,".$eodMidSem;
	                  $tosend.="^eod_cie,".$eodCie;
	              }
	          }
	          
	          if(!isset($internal))
	          {
	          if($batchModel->exam_relatin=='AUTONOMOUS')
	              {
	               $internal1=0;
	               $internal2=0;
	               //($cour==1)
	               if(1==1)
        {       
	              $modulartest=array(69,75);
	               
	          
	               $temp1=0;
	              $temp2=0;
	              $temp1+=(float)($smSum($studentMasterId, $subcode->subject_id, 'base_sum', $modulartest) ?? 0);
	            
	          $temp2+=(float)($smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $modulartest) ?? 0);
	          
	          
	          if($temp1>$temp2)
	          {
	               if($b==76)
	          {
	           $internal1+=$temp1;   
	          }
	          else
	           $internal1+=round((($temp1/75)*50),2);  
	          }
	          else
	          {
	                  if($b==76)
	          {
	           $internal1+=$temp2;   
	          }
	          else
	          $internal1+=round((($temp2/75)*50),2);    
	          }
	          ##ADDED ON 29-07-2024 MODULAR TEST###
	           $eodmarkexist=($eodMaxMarkFloatMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);
	           if(isset($eodmarkexist) AND $eodmarkexist>$internal1){$internal1=$eodmarkexist;}
	         $above.="<td>".$internal1."</td>";
	         $tosend.="^mid_sem,".$internal1;
	           ##ADDED ABOVE###
	       
        }
        else
        {
             $temp1=0;
	              $temp2=0;
	              $temp1+=(float)($smSum($studentMasterId, $subcode->subject_id, 'base_sum', 74) ?? 0);
	            
	          $temp2+=(float)($smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 74) ?? 0);
	          
	        if($temp1>$temp2)
	          {
	           $internal1+=$temp1;  
	          }
	          else
	          {
	          $internal1+=$temp2;    
	          }
	           ##ADDED ON 29-07-2024 MID SEM###
	            $eodmarkexist=($eodMaxMarkFloatMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);
	           if(isset($eodmarkexist) AND $eodmarkexist>$internal1){$internal1=$eodmarkexist;}
	         $above.="<td>".$internal1."</td>";
	         $tosend.="^mid_sem,".$internal1;
	           ##ADDED ABOVE###
	          
        }
	          
	          
	         
	              $temp3=0;
	              $temp4=0;
	         #Subject Specific Project 
	          
	           $temp3=$smSum($studentMasterId, $subcode->subject_id, 'base_sum', 65);
	            
	          $temp4=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 65);
	          //if($cour==1)
	          if(1==1)
        {
	         $temp3=$temp3*0.15;
	          $temp4=$temp4*0.15;
        }
        else
        {
           $temp3=$temp3*0.075;
	          $temp4=$temp4*0.075; 
        }
	          if($temp3>$temp4)
	          {
	           $temp3=$temp3;  
	          }
	          else
	          {
	          $temp3=$temp4;    
	          }
	           ##ADDED ON 29-07-2024 SUBJECT SPECIFIC PROJECT###
	           if(isset($temp3))
	           {
	         $above.="<td>".$temp3."</td>";
	          $tosend.="^subject_specific_project,".$temp3;
	           }
	         else
	         {
	         $above.="<td>0</td>";
	          $tosend.="^subject_specific_project,0";
	         }
	           ##ADDED ABOVE###
	          
	          
	          $internal1+=$temp3; 
	          ##
	        $quiz=array(70,71,72,73,80,81);
	          
	          /*
 * FIX: reset assignment mark for each subject.
 * Prevent previous subject's assignment mark from carrying forward.
 */
unset($assignmentmark);
$assignment=array(48,52);
	          $isquiz=$smCount($studentMasterId, $subcode->subject_id, $quiz);
	         
	          $isssignment=$smCount($studentMasterId, $subcode->subject_id, $assignment);
	          
	          if($isssignment>0)
	          {
	              $assignmentmark=0;
	              foreach($assignment as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=(float)($smSum($studentMasterId, $subcode->subject_id, 'base_sum', $in) ?? 0);
	            
	          $temp2+=(float)($smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $in) ?? 0);
	          
	        //  if($cour==1)
	        if(1==1)
        {
        }
        else
        {
         $temp1=$temp1/2;
         $temp2=$temp2/2;   
        }
	          
	          if($temp1>$temp2)
	          {
	           $assignmentmark+=$temp1;  
	          }
	          else
	          {
	          $assignmentmark+=$temp2;    
	          }
	               }
	               
	           
	           $internal1+=$assignmentmark;  
	           
	          }
	           ##ADDED ON 29-07-2024 ASSIGNMENT###
	                if(isset($assignmentmark))
	                {
	         $above.="<td>".$assignmentmark."</td>";
	         $tosend.="^assignment,".$assignmentmark;
	                }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^assignment,0";
	         }
	           ##ADDED ABOVE###
	     
	          if($isquiz>0)
	          {
	              $quizmark=0;
	              foreach($quiz as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=(float)($smSum($studentMasterId, $subcode->subject_id, 'base_sum', $in) ?? 0);
	            
	          $temp2+=(float)($smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $in) ?? 0);
	          
	          //if($cour==1)
	          if(1==1)
        {
            $temp1=round(($temp1/6),2);
            $temp2=round(($temp2/6),2);
        }
        else
        {
            $temp1=$temp1/8;
            $temp2=$temp2/8;
        }
	          
	          if($temp1>$temp2)
	          {
	           $quizmark+=$temp1;  
	          }
	          else
	          {
	          $quizmark+=$temp2;    
	          }
	               }
	               
	           $internal1+=$quizmark;   
	           
	          }
	           ##ADDED ON 29-07-2024 QUIZ###
	                if(isset($quizmark))
	                {
	         $above.="<td>".$quizmark."</td>";
	         $tosend.="^quiz,".$quizmark;
	                }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^quiz,0";
	         }
	           ##ADDED ABOVE###
	          ##
	          
	          
	              }
	              else
	              {
	                  
	          $internal1=$smSum($studentMasterId, $subcode->subject_id, 'base_sum');
	            
	          $internal2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum');
	              }
	          if($internal1>$internal2){
                  $internal=$internal1;
              }
              else if($internal1<$internal2){
                  $internal=$internal2;
              }
              else
              {
                  /*
                   * FIX: if both calculated internal values are equal,
                   * keep that value instead of leaving $internal undefined.
                   */
                  if($internal1 !== null && $internal1 !== ''){
                      $internal=$internal1;
                  }
                  else if($internal2 !== null && $internal2 !== ''){
                      $internal=$internal2;
                  }
              }
	          
	          
	          $cur_subtotal = ($attendanceMap[$studentMasterId.'|'.$subcode->subject_id]['total'] ?? 0);

    $cur_subtotalclassesattendedbystudentx = ($attendanceMap[$studentMasterId.'|'.$subcode->subject_id]['present'] ?? 0);
    
    if($cur_subtotal==0)
                             {
                             $attendance_marks=0;    
                             }
                             else
                             {
                            // if($cour==1)
                            if(1==1)
        {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*15,2);   
        }
        else
        {
            $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*7.5,2); 
        }  
                             }
    if(isset($internal)){$internal=$internal+$attendance_marks;}
    if(isset($internal)){$internal=round($internal);}
	          ######### 5 Mark added for attendance for MTech student####
	          if($b==62)
	          {
	              $attendance_marks=5;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	          else if($b==61)
	          {
	              $attendance_marks=4;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	          else if($b==76)
	          {
	              $attendance_marks=12;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	           else if($b==68)
	          {
	              $attendance_marks=12;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	           ##ADDED ON 29-07-2024 ATTENDANCE###
	           if(isset($attendance_marks))
	           {
	         $above.="<td>".$attendance_marks."</td>";
	         $tosend.="^attendance,".$attendance_marks;
	           }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^attendance,0";
	         }
	           ##ADDED ABOVE###
	          
	          #########
	          }
	          unset($p);
	          $p='';
	          if(!isset($ese) AND isset($isexist))
	          {
	           
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>".$above; 
	           $p="S";
	          }
	          else
	          {
	      echo "<td class='text-center'>".$ese."</td>".$above;
	      $tosend.="^end_sem,".$ese;
	          }
	      
	 
	      echo "<td class='text-center'>".$internal."</td>";
	      
	      if(!isset($ese) AND $internal==''){$total="";}
	      else if(!isset($ese) AND $internal!=''){$total="$internal";}
	      else if(isset($ese) AND $internal==''){$total="$ese";}
	      else
	      {
	       $total=$ese+$internal;   
	      }
	      echo "<td class='text-center'>".$total."</td>";
	      
	      if(isset($isexist)){$subjectcount++;

	   
	    //if($cour==1)
	    if(1==1)
	    {
	        
	      if($total>=180){$grade="O"; $ci=10;}
	      else if($total>=160 AND $total<180){$grade="E"; $ci=9;}
	      else if($total>=140 AND $total<160){$grade="A"; $ci=8;}
	      else if($total>=120 AND $total<140){$grade="B"; $ci=7;}
	      else if($total>=100 AND $total<120){$grade="C"; $ci=6;}
	      else if($total>=80 AND $total<100){$grade="D"; $ci=5;}
	      else if($total<80 AND isset($ese)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      if($p=='S'){$grade="S"; $ci=0;}
	      unset($p);
	       if($grade!="S")
	     {
	      if(isset($ese) AND $ese<35 AND $internal!='' AND $internal<45)
	      {$grade="F(ESE,CIE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal!='' AND $internal>=45){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal==''){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese>=35 AND $internal!='' AND $internal<45)
	      {$grade="F(CIE)"; $ci=2;}
	     }
	    } 
	    
	    else
	    {
	        
	      if($total>=135){$grade="O"; $ci=10;}
	      else if($total>=120 AND $total<135){$grade="E"; $ci=9;}
	      else if($total>=105 AND $total<120){$grade="A"; $ci=8;}
	      else if($total>=90 AND $total<105){$grade="B"; $ci=7;}
	      else if($total>=75 AND $total<90){$grade="C"; $ci=6;}
	      else if($total>=60 AND $total<75){$grade="D"; $ci=5;}
	      else if($total<60 AND isset($ese)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      if($p=='S'){$grade="S"; $ci=0;}
	      unset($p);
	       if($grade!="S")
	     {
	      if(isset($ese) AND $ese<35 AND $internal!='' AND $internal<22.5)
	      {$grade="F(ESE,CIE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal!='' AND $internal>=22.5){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese<35 AND $internal==''){$grade="F(ESE)"; $ci=2;}
	      else if(isset($ese) AND $ese>=35 AND $internal!='' AND $internal<22.5)
	      {$grade="F(CIE)"; $ci=2;}
	     }
	    } 
	     
	      echo "<td class='text-center'>".$grade."</td>";
	      $tosend.="^grade,".$grade;
	      $sub_cred=$getUniversitySubject($d['subject_code'])->credit;
	      $tosend.="^subject_credit,".$sub_cred;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      $tosend.="^credit_index,".$cp;
	       echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
	      unset($tosend);
	      
	  }
	  else
	  {
	  echo "<td class='text-center'></td>";  
	  echo "<td class='text-center'></td>"; 
	  }
	  
	  
	      }
	     else if($getUniversitySubject($d['subject_code'])->subject_type=='L')
	      {
	           unset($tosend);
	          $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^subject_code,".$d['subject_code']."^subject_type,L";
	          unset($total);
	           unset($isexist);
	          $total=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	           $totalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	          /* RECHECK LOGIC: keep the higher lab mark */
	          if(isset($totalcheck) && (!isset($total) || $totalcheck > $total)){$total=$totalcheck;}
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	          
	          if(isset($total)){$total=round($total);} 
	          
	  	   $eodmarkexist = ($eodLabSumMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);
	    if(isset($eodmarkexist) && $eodmarkexist>0 && (!isset($total) || $eodmarkexist>$total)){$total=$eodmarkexist;$isexist=TRUE;}
	  
	  if(!isset($isexist))
	  {
	      unset($checkdirectlyfromintmarkentry);
	      $checkdirectlyfromintmarkentry=$studentMarksFirstMap[$studentMasterId.'|'.$subcode->subject_id] ?? null;
	  }
	  
	  if(isset($isexist)){$subjectcount++;
	      echo "<td class='text-center'>".$total."</td>";
	      $tosend.="^end_sem,".$total;
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total<50 AND isset($total)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      echo "<td class='text-center'>".$grade."</td>";
	       $tosend.="^grade,".$grade;
	       $sub_cred=$getUniversitySubject($d['subject_code'])->credit;
	       $tosend.="^subject_credit,".$sub_cred;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      $tosend.="^credit_index,".$cp;
	      echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
	      unset($tosend);
	      
	  }
	  else if(isset($checkdirectlyfromintmarkentry))
	  {
	      unset($total);
	           
	          if($batchModel->exam_relatin=='AUTONOMOUS')
	              {
	             
	          $exp=array(53,54,55,56,57,58,59,60,61,62);
	          $isanexperiment=0;
	          $isanexperiment+=(float)($smCount($studentMasterId, $subcode->subject_id, $exp) ?? 0);
	          
	          if($isanexperiment>0)
	          {
	              $marktobe=0;
	              $gi=0;
	              foreach($exp as $e)
	              {
	                  $internalwo=0;
	                  $internalwi=0;
	               $internalwo+=(float)($smSum($studentMasterId, $subcode->subject_id, 'base_sum', $e) ?? 0);
	            
	          $internalwi+=(float)($smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $e) ?? 0);
	          
	          if($internalwi>$internalwo)
	          {
	              $gi++;
	              $marktobe+=$internalwi;
	               $tosend.="^exp".$gi.",".$internalwi;
	          }
	          else
	          {
	               $gi++;
	             $marktobe+=$internalwo; 
	             $tosend.="^exp".$gi.",".$internalwo;
	          }
	          
	              }
	          $internal2=0;
	          $internal1=0;
	          $internal1+=round($marktobe/$isanexperiment);
	          if($isanexperiment>0){$tosend.="^exptotal,".$isanexperiment;}
	          $labexammark1=0;
	          $labexammark2=0;
	          
	          $labexammark1+=(float)($smMax($studentMasterId, $subcode->subject_id, 'lab_exam_max', '45') ?? 0);
	            
	          $labexammark2+=(float)($smMax($studentMasterId, $subcode->subject_id, 'i1_max', '45') ?? 0);
	          
	          if($labexammark2>$labexammark1)
	          {
	           $internal1+=$labexammark2;
	           $tosend.="^labexam,".$labexammark2;
	          }
	          else
	          {
	           $internal1+=$labexammark1;   
	           $tosend.="^labexam,".$labexammark1;
	          }
	          
	              
	          }
	          else
	          {
	              
	               $internal1=$smSum($studentMasterId, $subcode->subject_id, 'full_sum');
	           //
	          $internal2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum');
	          }
	           
	          
	              }
	              else
	              {
	          $internal1=$smSum($studentMasterId, $subcode->subject_id, 'full_sum');
	            
	          $internal2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum');
	              }
	          if($internal1>$internal2){$total=$internal1;}
	          else if($internal1<$internal2){$total=$internal2;}
	          
	      if($d['subject_code']!='MC-P-SC-307' AND $d['subject_code']!='MB-P-SIP-304' AND $d['subject_code']!='BTSC-P-SC-301' AND $d['subject_code']!='BTPS-P-PS-301')
	      {
	          //
	           $cur_subtotal = ($attendanceMap[$studentMasterId.'|'.$subcode->subject_id]['total'] ?? 0);

    $cur_subtotalclassesattendedbystudentx = ($attendanceMap[$studentMasterId.'|'.$subcode->subject_id]['present'] ?? 0);
    
    if($cur_subtotal==0)
                             {
                             $attendance_marks=0;    
                             }
                             else
                             {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*10,2);   
                             }
    if(isset($total)){$total=$total+$attendance_marks;}
    
    //
	      }
    if(isset($total)){
        
        if($total>=100){$total=$total-$attendance_marks;}
        $total=round($total);echo "<td class='text-center'>".$total."</td>";$tosend.="^end_sem,".$total;} 
    else
    {
        echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";
    }
	          
	          $subjectcount++;
	          if($d['subject_code']=='MT-CC-P-PS-303' AND isset($total)){$total=$total/5;}
	  if(isset($total) AND $total>=90){$grade="O"; $ci=10;}
	      else if(isset($total) AND $total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if(isset($total) AND $total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if(isset($total) AND $total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if(isset($total) AND $total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if(isset($total) AND $total<50){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      echo "<td class='text-center'>".$grade."</td>";
	      $tosend.="^grade,".$grade;
	       $sub_cred=$getUniversitySubject($d['subject_code'])->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;   
	      echo "<td class='text-center'>".$cp."</td>";
	      $tosend.="^subject_credit,".$sub_cred;
	      $tosend.="^credit_index,".$cp;
	      echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
	      unset($tosend);
	  }
	  else
	  {
	  echo "<td class='text-center'></td>";
	  echo "<td class='text-center'></td>";    
	  echo "<td class='text-center'></td>"; 
	  }
	      }  
	      else
	      {
	    echo "<td class='text-center'>NA</td>"; 
	    
	      }
	  }
	  
	  if($totalcredits==0)
	  {
	  echo "<th class='text-center'>-</th></tr>";     
	  }
	  else
	  {
	      if($totalgradepoint==''){$totalgradepoint=0;}
	  $gradeobtained=round(($totalgradepoint/$totalcredits),2);
	  echo "<th class='text-center'>".$gradeobtained."</th></tr>"; 
	  unset($tosend);
	   $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^sgpa,".$gradeobtained;
	      echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
	   unset($tosend);  
	  }
	  echo "</tr>"; 
	  
	  }    
	  }
	    
	  
	  
	  }
	  
	  
	  if(count($data)>0)
	  {
	       echo "<tr><th>
	  <input type=\"hidden\" name=\"_csrf\" value=".Yii::$app->request->getCsrfToken()."><input type=\"submit\" name=\"autono\" value=\"Store/Update Result\"></th></tr>";

                    echo "</div></form>";
	  echo "</table>";
	  }
	  ?>
        </div>
     </div>
   </div>
</div>
