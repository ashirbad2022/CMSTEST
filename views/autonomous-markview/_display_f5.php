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
use app\modules\ims\models\ImsFinalMark;
use app\modules\onlineexam\models\QuizCandidateEnrollment;
use app\modules\academics\models\EodImprovementCart;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$tosend="";
$this->title = Yii::t('fees', 'Consolidated Autonomous Examination Marks');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
$cour=$batchModel->batch_course_id;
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
// Subject list, student list, internship subject and preload maps are prepared by the controller.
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
	      if($universitySubjectMap[$d['subject_code']]->subject_type=='T')
	      {
	          if($universitySubjectMap[$d['subject_code']]->special_type!='')
	          {
	           
	          if($universitySubjectMap[$d['subject_code']]->special_type=='EXT')
	              {
	               echo "<th class='text-center' colspan='3'>".$d['subject_code']."</th>";   
	              }
	          if($universitySubjectMap[$d['subject_code']]->special_type=='INT')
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
	      if($universitySubjectMap[$d['subject_code']]->subject_type=='T')
	      {
	          if($universitySubjectMap[$d['subject_code']]->special_type!='')
	          {
	          
	          if($universitySubjectMap[$d['subject_code']]->special_type=='EXT')
	              {
	               echo "<th class='text-center' colspan='3'>THEORY</th>";   
	              }
	          if($universitySubjectMap[$d['subject_code']]->special_type=='INT')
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
	      if($universitySubjectMap[$d['subject_code']]->subject_type=='T')
	      {
	          if($universitySubjectMap[$d['subject_code']]->special_type!='')
	          {
	              if($universitySubjectMap[$d['subject_code']]->special_type=='EXT')
	              {
	               echo "<th class='text-center' colspan='3'>".$universitySubjectMap[$d['subject_code']]->subject_name."</th>";   
	              }
	          if($universitySubjectMap[$d['subject_code']]->special_type=='INT')
	              {
	               echo "<th class='text-center' colspan='8'>".$universitySubjectMap[$d['subject_code']]->subject_name."</th>";  
	              }
	          
	          }
	          else
	  echo "<th class='text-center' colspan='10'>".$universitySubjectMap[$d['subject_code']]->subject_name."</th>";
	      }
	      else
	      {
	    echo "<th class='text-center' colspan='3'>".$universitySubjectMap[$d['subject_code']]->subject_name."</th>";      
	      }
	  }
	  echo "</tr>";
	  }
	  if(count($data)>0)
	  {
	   echo "<tr><th class='text-center' colspan='3'></th>";
	    
	  foreach($data as $d)
	  {
	      if($universitySubjectMap[$d['subject_code']]->subject_type=='T')
	      {
	          if($universitySubjectMap[$d['subject_code']]->special_type!='')
	          {
	              if($universitySubjectMap[$d['subject_code']]->special_type=='EXT')
	              {
	               echo "<th class='text-center'>ESE<br>Mark</th>";   
	              }
	          if($universitySubjectMap[$d['subject_code']]->special_type=='INT')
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
	          if ($d['subject_code'] == 'BTPS-P-PS-801')
	          {
	              echo "<th class='text-center'>Practical<br>Mark<br><small>(Out of 100)</small></th>";
	          }
	          else
	          {
	              echo "<th class='text-center'>Practical<br>Mark</th>";
	          }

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
	      if($universitySubjectMap[$d['subject_code']]->subject_type=='T')
	      {
	          if($universitySubjectMap[$d['subject_code']]->special_type!='')
	          {
	              if($universitySubjectMap[$d['subject_code']]->special_type=='EXT')
	              {
	               echo "<th class='text-center'></th>";   
	              }
	          if($universitySubjectMap[$d['subject_code']]->special_type=='INT')
	              {
	                
	  echo "<th class='text-center'>Modular Test</th>";
	  echo "<th class='text-center'>SSP/ ST</th>";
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
	  
	 echo "<th class='text-center'>Modular Test</th>";
	  echo "<th class='text-center'>SSP/ ST</th>";
	   echo "<th class='text-center'>Assignment</th>";
	   echo "<th class='text-center'>Quiz</th>";  
	   echo "<th class='text-center'>Attendance</th>";
	   echo "<th class='text-center'>Total</th>";
	  echo "<th class='text-center' colspan='3'></th>";
	          }
	      }
	      else
	      {
	          if ($d['subject_code'] == 'BTPS-P-PS-801')
	          {
	              echo "<th class='text-center'>Practical<br>Mark<br><small>(Out of 100)</small></th>";
	          }
	          else
	          {
	              echo "<th class='text-center'>Practical<br>Mark</th>";
	          }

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
      $thestuinfo = $stuInfoMap[$d2['stu_regd']] ?? null;
      $studentMasterId = $thestuinfo ? $thestuinfo->stu_info_stu_master_id : null;
      $thestumaster = $stuMasterMap[$studentMasterId] ?? null;
      $mastersection = ($thestumaster && isset($sectionMasterMap[$thestumaster->stu_master_branch_id]))
          ? $sectionMasterMap[$thestumaster->stu_master_branch_id]
          : null;
	  echo "<tr><th class='text-center'>".$mastersection->section_master_name."</th><th class='text-center'>".$d2['stu_regd']."</th><th class='text-center'>".$thestuinfo->stu_first_name." ".$thestuinfo->stu_middle_name." ".$thestuinfo->stu_last_name."</th>";
	  $sl++;
	  
	  $subjectcount=0;
	  $totalcredits=0;
	  $totalgradepoint=0;
	  foreach($data as $d)
	  {
	      $subcode=($subjectMap[$d['subject_code']] ?? null);
	      $papercheck=($universitySubjectMap[$d['subject_code']] ?? null);
	      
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
	       $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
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
	       $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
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
	       $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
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
	       $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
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
      $thestuinfo = $stuInfoMap[$d2['stu_regd']] ?? null;
      $studentMasterId = $thestuinfo ? $thestuinfo->stu_info_stu_master_id : null;
      $thestumaster = $stuMasterMap[$studentMasterId] ?? null;
      $mastersection = ($thestumaster && isset($sectionMasterMap[$thestumaster->stu_master_branch_id]))
          ? $sectionMasterMap[$thestumaster->stu_master_branch_id]
          : null;
	  echo "<tr><th class='text-center'>".$mastersection->section_master_name."</th><th class='text-center'>".$d2['stu_regd']."</th><th class='text-center'>".$thestuinfo->stu_first_name." ".$thestuinfo->stu_middle_name." ".$thestuinfo->stu_last_name."</th>";
	  $sl++;
	  
	  $subjectcount=0;
	  $totalcredits=0;
	  $totalgradepoint=0;
	  foreach($data as $d)
	  {
	      $subcode=($subjectMap[$d['subject_code']] ?? null);
	      $papercheck=($universitySubjectMap[$d['subject_code']] ?? null);
	      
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

if ($esecheck !== null) {
    if ($ese === null) {
        $ese = $esecheck;
    } else {
        $ese = max((float)$ese, (float)$esecheck);
    }
}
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
	       $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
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
            
	              $modulartest=69;
	               
	          
	              $temp1=0;
	              $temp2=0;
	              
	              
	              $ismodulartaken=$smFirstExam($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, $modulartest);
	              if(isset($ismodulartaken))
	              {
	                  $ax=$ismodulartaken->module1;
	                  $bx=$ismodulartaken->module2;
	                  $cx=$ismodulartaken->module3;
	                  $dx=$ismodulartaken->module4;
	                  
	                  $largest = max($ax, $bx, $cx, $dx);
	                  $numbers = [$ax, $bx, $cx, $dx];
	                  $key = array_search($largest, $numbers);
                      unset($numbers[$key]);
                      // Find the second largest
                     $second_largest = max($numbers);
                     $temp1=$temp1+$largest+$second_largest;
	              }
	            
	          $temp2+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', $modulartest); 
	          
	          if($temp1>$temp2)
	          {
	           $internal1+=$temp1;  
	          }
	          else
	          {
	          $internal1+=$temp2;    
	          }
	          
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
	         
	         $isssp=$smFirstExam($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 65); 
	         
	         if(isset($isssp))
	         {
	         $temp3=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', 65); 
	            
	         $temp4=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', 65);     
	         
	         $temp3=round($temp3*0.15);
	         $temp4=round($temp4*0.15);
	         
	          if($temp3>$temp4)
	          {
	           $temp3=$temp3;  
	          }
	          else
	          {
	          $temp3=$temp4;    
	          }
	         
	         }
	         
	   
	         
	          
	           if(isset($isssp) AND $temp3>0)
	           {
	         $above.="<td>".$temp3."</td>";
	         $tosend.="^subject_specific_project,".$temp3;
	         $internal1+=$temp3; 
	           }
	         else
	         {
	         $above.="<td>-</td>";
	         $tosend.="^subject_specific_project,0";
	         $internal1+=$temp3; 
	         }
	          
	          ##
	          if(isset($isssp) AND $temp3>0)
	           {
	          $quiz=array(70,71,72,73,80,81);
	          $aie=6; 
	           }
	           else
	           {
	         $quiz=array(70,71,72,73,80,81,83,84,85,86,87,88); 
	         $aie=12; 
	           }
	          $assignment=array(48,52);
	          
	          $isquiz=$smCount($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, $quiz); 
	         
	          $isssignment=$smCount($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, $assignment); 
	          
	          if($isssignment>0)
	          {
	              $assignmentmark=0;
	              foreach($assignment as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', $in); 
	            
	          $temp2+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', $in); 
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
	           $temp1+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', $in); 
	            
	          $temp2+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', $in); 
	          
	          if($temp1>$temp2)
	          {
	           $quizmark+=$temp1;  
	          }
	          else
	          {
	          $quizmark+=$temp2;    
	          }
	               }
	            if($aie==6)
	           {
	            $quizmark=round(($quizmark/60)*10);   
	           }
	           else if($aie==12)
	           {
	            $quizmark=round(($quizmark/120)*25);   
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
	         $tosend.="^quiz,".$quizmark;
	         }
	          ##
	        
	          
	              }
	              else
	              {
	                
	          $internal1=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum'); 
	            
	          $internal2=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum'); 
	              }
	          if($internal1>$internal2){$internal=$internal1;}
	          else if($internal1<$internal2){$internal=$internal2;}
	          
	          
	          $cur_subtotal = ($attendanceMap[$thestuinfo->stu_info_stu_master_id.'|'.$subcode->subject_id]['total'] ?? 0);

    $cur_subtotalclassesattendedbystudentx = ($attendanceMap[$thestuinfo->stu_info_stu_master_id.'|'.$subcode->subject_id]['present'] ?? 0);
    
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
	      else if($total<35 AND $total!=''){$grade="F(CIE)"; $ci=2;}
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
	      else if($total<17.5 AND $total!=''){$grade="F(CIE)"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	         else
	         {
	      $grade="?"; $ci=0;
	         }
	      echo "<td class='text-center'>".$grade."</td>";
	      $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";

          // Store INT-only paper using the same autonomous publish payload.
          // Calculation above is unchanged.
          $tosend.="^internal,".$total;
          $tosend.="^grade,".$grade;
          $tosend.="^subject_credit,".$sub_cred;
          $tosend.="^credit_index,".$cp;
          echo '<input type="hidden" name="_dda[]" value="'.Html::encode($tosend).'">';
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
	          if ($esecheck !== null) {
    if ($ese === null) {
        $ese = $esecheck;
    } else {
        $ese = max((float)$ese, (float)$esecheck);
    }
}
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N','__stu_code_not_null'=>true]);
	          $internal=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          
	           $internalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	         if ($internalcheck !== null) {
    if ($internal === null) {
        $internal = $internalcheck;
    } else {
        $internal = max((float)$internal, (float)$internalcheck);
    }
}
	          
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
	              $modulartest=69;
	               
	          
	               $temp1=0;
	              $temp2=0;
	            $ismodulartaken=$smFirstExam($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, $modulartest);
	              if(isset($ismodulartaken))
	              {
	                  $ax=$ismodulartaken->module1;
	                  $bx=$ismodulartaken->module2;
	                  $cx=$ismodulartaken->module3;
	                  $dx=$ismodulartaken->module4;
	                  
	                  $largest = max($ax, $bx, $cx, $dx);
	                  $numbers = [$ax, $bx, $cx, $dx];
	                  $key = array_search($largest, $numbers);
                      unset($numbers[$key]);
                      // Find the second largest
                     $second_largest = max($numbers);
                     $temp1=$temp1+$largest+$second_largest;
	              }
	            
	            
	          $temp2+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', $modulartest); 
	          
	          
	          if($temp1>$temp2)
	          {
	            
	           $internal1+=$temp1;   
	         
	          }
	          else
	          {
	          
	           $internal1+=$temp2;   
	            
	          }
	          ##ADDED ON 29-07-2024 MODULAR TEST###
	          $eodmarkexist=($eodMaxMarkFloatMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);
	           if(isset($eodmarkexist) AND $eodmarkexist>$internal1){$internal1=$eodmarkexist;}
	         $above.="<td>".$internal1."</td>";
	         $tosend.="^mid_sem,".$internal1;
	           ##ADDED ABOVE###
	       
        }
     
	         
	          $temp3 = 0; // Will hold final converted mark out of 15

$studentMasterId = $thestuinfo->stu_info_stu_master_id;

// Subject Specific Project from exam ID 65 (out of 100)
$markFrom65_a = $smSum($studentMasterId, $subcode->subject_id, 'base_sum', 65);

$markFrom65_b = $smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 65);

$convertedFrom65 = max($markFrom65_a, $markFrom65_b); // pick higher of the two
$convertedFrom65 = round(($convertedFrom65 / 100) * 15); // Convert to 15

// Now calculate combined mark from 47 and 51 (each out of 5, total 10)
$markFrom47 = $smSum($studentMasterId, $subcode->subject_id, 'base_sum', 47);
    
    

$markFrom51 = $smSum($studentMasterId, $subcode->subject_id, 'base_sum', 51);

$combinedMark_47_51 = $markFrom47 + $markFrom51;
$convertedFrom47_51 = round(($combinedMark_47_51 / 10) * 15); // Convert to 15

// Now pick the best of the two
$temp3 = max($convertedFrom65, $convertedFrom47_51);

// Now $temp3 contains the final mark out of 15 based on the best scoring method.

	          
	    
	          
	           ##ADDED ON 29-07-2024 SUBJECT SPECIFIC PROJECT###
	           if($temp3>0)
	           {
	         $above.="<td>".$temp3."</td>";
	          $tosend.="^subject_specific_project,".$temp3;
	          $internal1+=$temp3; 
	           }
	         else
	         {
	         $above.="<td>-</td>";
	          $tosend.="^subject_specific_project,0";
	          $internal1+=$temp3; 
	         }
	           ##ADDED ABOVE###
	          
	          
	          
	          ##
	         
	          $assignment=array(48,52);
	          
	          
	         
	          $isssignment=$smCount($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, $assignment); 
	          
	          if($isssignment>0)
	          {
	              $assignmentmark=0;
	              foreach($assignment as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', $in); 
	            
	          $temp2+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', $in); 
	          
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
	            
	          
	        $quiz = array(70,71,72,73,80,81,83,84,85,86,87,88);

$studentMasterId = $thestuinfo->stu_info_stu_master_id;

$quizMarksArray = [];

foreach ($quiz as $quizId) {
    $mark1 = $smSum($studentMasterId, $subcode->subject_id, 'base_sum', $quizId);

    $mark2 = $smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $quizId);

    $finalMark = max($mark1, $mark2); // Take higher of the two
    if ($finalMark !== null) {
        $quizMarksArray[] = $finalMark;
    }
}

// Sort descending to get highest marks first
rsort($quizMarksArray);

// Take top 6 marks
$topSix = array_slice($quizMarksArray, 0, 6);

// If less than 6 marks, fill with 0
while (count($topSix) < 6) {
    $topSix[] = 0;
}

// Total and scale to 10
$totalQuizMark = array_sum($topSix);
$quizmark = round(($totalQuizMark / 60) * 10);

// Add to internal1
$internal1 += $quizmark;

	           ##ADDED ON 29-07-2024 QUIZ###
	                if(isset($quizmark))
	                {
	                    if($quizmark==0)
	                    {
	                        $stuMaster = $stuMasterMap[$studentMasterId] ?? null;
$userId = $stuMaster->stu_master_user_id;

$quizAgg = $quizCandidateMap[$userId.'|'.$d['subject_code']] ?? ['sum'=>null,'count'=>0];
$quizmark = $quizAgg['sum'];
$totalCount = $quizAgg['count'];

$average = ($totalCount > 0) ? ($quizmark / $totalCount) : 0;
$average=round($average,2);
$internal1 += $average;

     $above.="<td>".$average."</td>";
	         $tosend.="^quiz,".$average;
	                    }
	                    else
	                    {
	         $above.="<td>".$quizmark."</td>";
	         $tosend.="^quiz,".$quizmark;
	                    }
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
	                  
	          $internal1=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum'); 
	            
	          $internal2=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum'); 
	              }
	          if($internal1>$internal2){$internal=$internal1;}
	          else if($internal1<$internal2){$internal=$internal2;}
	          
	          
	          $cur_subtotal = ($attendanceMap[$thestuinfo->stu_info_stu_master_id.'|'.$subcode->subject_id]['total'] ?? 0);

    $cur_subtotalclassesattendedbystudentx = ($attendanceMap[$thestuinfo->stu_info_stu_master_id.'|'.$subcode->subject_id]['present'] ?? 0);
    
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
	      $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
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
	     else if($universitySubjectMap[$d['subject_code']]->subject_type=='L')
	      {
	           unset($tosend);
	       //      $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id
        // ."^stu_regd,".$d2['stu_regd']
        // ."^batch,".$b
        // ."^course,".$thestumaster->stu_master_course_id
        // ."^branch,".$thestumaster->stu_master_branch_id
        // ."^semester,".$s
        // ."^subject_code,".$d['subject_code']
        // ."^subject_type,L";
	          $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^subject_code,".$d['subject_code']."^subject_type,L";
	          unset($total);
	           unset($isexist);
	          $total=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	           $totalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	          if ($totalcheck !== null) {
    if ($total === null) {
        $total = $totalcheck;
    } else {
        $total = max((float)$total, (float)$totalcheck);
    }
}
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	          
	          if(isset($total)){$total=round($total);} 
	          
	   $eodmarkexist = ($eodLabSumMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);
	    if($eodmarkexist>$total){$total=$eodmarkexist;}
	    
	  if(!isset($isexist))
	  {
	      unset($checkdirectlyfromintmarkentry);
	      $checkdirectlyfromintmarkentry=($studentMarksFirstMap[$thestuinfo->stu_info_stu_master_id.'|'.$subcode->subject_id] ?? null);
	  }
	  
	  // Fetch internship record for this student & semester
//  $internshipMark = ImsFinalMark::find()
//     ->where([
//         'stu_semestar' => $s,
//         'sub_code' => $d['subject_code'], // make sure $d['subject_code'] is internship code
//         'ims_smi'=>$thestuinfo->stu_info_stu_master_id, 'is_status'=>0
//     ])->orderBy(['id' => SORT_DESC]) // max full_mark first
//     ->one();
// Fetch IMS internship marks for the current student and subject
$internshipMark = ($imsFinalMarkMap[$thestuinfo->stu_info_stu_master_id.'|'.$d['subject_code']] ?? null);
// if ($internshipMark) {
//     $subjectcount++;

//     $total = $internshipMark->full_mark ?? 0;
//     if($eodmarkexist>$total){$total=$eodmarkexist;}

//     echo "<td class='text-center'>".$total."</td>";
//     $tosend = "^end_sem,".$total;

//     // Grade logic
//     if ($total >= 90) { $grade = "O"; $ci = 10; }
//     else if ($total >= 80) { $grade = "E"; $ci = 9; }
//     else if ($total >= 70) { $grade = "A"; $ci = 8; }
//     else if ($total >= 60) { $grade = "B"; $ci = 7; }
//     else if ($total >= 50) { $grade = "C"; $ci = 6; }
//     else { $grade = "F"; $ci = 2; }

//     echo "<td class='text-center'>".$grade."</td>";
//     $tosend .= "^grade,".$grade;

//     // Fetch subject credit from UniversitySubjects
//     $sub_cred = \app\modules\academics\models\$universitySubjectMap[$d['subject_code']]->credit ?? 0;
//     $tosend .= "^subject_credit,".$sub_cred;

//     // Calculate credit points
//     $cp = $ci * $sub_cred;
//     $totalcredits += $sub_cred;
//     $totalgradepoint += $cp;

//     echo "<td class='text-center'>".$cp."</td>";
//     $tosend .= "^credit_index,".$cp;

//     echo "<input type=\"hidden\" name=\"_dda[]\" value=".$tosend.">";
//     unset($tosend);
// }
if ($internshipMark) {

    $subjectcount++;

    /*
    |--------------------------------------------------------------------------
    | Fetch IMS values
    |--------------------------------------------------------------------------
    */
    $external = is_numeric($internshipMark->external)
        ? round($internshipMark->external)
        : 0;

    $internal = is_numeric($internshipMark->internal)
        ? round($internshipMark->internal)
        : 0;

    $quiz = is_numeric($internshipMark->quiz)
        ? round($internshipMark->quiz)
        : 0;

    $attendance = is_numeric($internshipMark->attendance)
        ? round($internshipMark->attendance)
        : 0;

    $fullMark = is_numeric($internshipMark->full_mark)
        ? round($internshipMark->full_mark)
        : 0;

    /*
    |--------------------------------------------------------------------------
    | Display total
    |--------------------------------------------------------------------------
    */
    $total = $fullMark;

    if (
        is_numeric($eodmarkexist) &&
        $eodmarkexist > $total
    ) {
        $total = round($eodmarkexist);
    }

    /*
     * ONLY BTPS-P-PS-801: marks are on a 400-mark scale.
     * Convert the final selected IMS/EOD total to a 100-mark scale
     * before display, storage and grading. No other paper is affected.
     */
    if ($d['subject_code'] === 'BTPS-P-PS-801' && isset($total) && $total !== '') {
        $total = round(((float)$total) / 4, 2);
    }

    echo "<td class='text-center'>".$total."</td>";

    /*
    |--------------------------------------------------------------------------
    | Store IMS components
    |--------------------------------------------------------------------------
    | No end_sem is added.
    */
    $tosend .= "^external,".$external;
    $tosend .= "^internal,".$internal;
    $tosend .= "^quiz,".$quiz;
    $tosend .= "^attendance,".$attendance;
    $tosend .= "^full_mark,".$total;
$tosend .= "^end_sem,".$total;
    /*
    |--------------------------------------------------------------------------
    | Grade
    |--------------------------------------------------------------------------
    */
    if ($total >= 90) {
        $grade = "O";
        $ci = 10;

    } elseif ($total >= 80) {
        $grade = "E";
        $ci = 9;

    } elseif ($total >= 70) {
        $grade = "A";
        $ci = 8;

    } elseif ($total >= 60) {
        $grade = "B";
        $ci = 7;

    } elseif ($total >= 50) {
        $grade = "C";
        $ci = 6;

    } else {
        $grade = "F";
        $ci = 2;
    }

    echo "<td class='text-center'>".$grade."</td>";
    $tosend .= "^grade,".$grade;

    /*
    |--------------------------------------------------------------------------
    | Credit calculation
    |--------------------------------------------------------------------------
    */
    $sub_cred = is_numeric($papercheck->credit)
        ? (float)$papercheck->credit
        : 0;

    $cp = $ci * $sub_cred;

    $totalcredits += $sub_cred;
    $totalgradepoint += $cp;

    echo "<td class='text-center'>".$cp."</td>";

    $tosend .= "^subject_credit,".$sub_cred;
    $tosend .= "^credit_index,".$cp;

    /*
    |--------------------------------------------------------------------------
    | Send data to controller
    |--------------------------------------------------------------------------
    */
    echo Html::hiddenInput('_dda[]', $tosend);

    unset($tosend);
}
	  
	 else if(isset($isexist)){
	      $subjectcount++;

	      /*
	       * ONLY BTPS-P-PS-801: Evaluator LAB mark is on a 400-mark scale.
	       * Convert to out of 100 before display, publication and grading.
	       * All other LAB papers remain exactly unchanged.
	       */
	      if ($d['subject_code'] === 'BTPS-P-PS-801' && isset($total) && $total !== '') {
	          $total = round(((float)$total) / 4, 2);
	      }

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
	       $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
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
	          $isanexperiment+=$smCount($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, $exp); 
	          
	          if($isanexperiment>0)
	          {
	              $marktobe=0;
	              $gi=0;
	              foreach($exp as $e)
	              {
	                  $internalwo=0;
	                  $internalwi=0;
	               $internalwo+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', $e); 
	            
	          $internalwi+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', $e); 
	          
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
	          
	          $labexammark1+=$smMax($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'lab_exam_max', 45); 
	            
	          $labexammark2+=$smMax($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_max', 45); 
	          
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
	              
	               $internal1=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'full_sum'); 
	           //
	          $internal2=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum');  
	          }
	           
	          
	              }
	              else
	              {
	          $internal1=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'full_sum'); 
	            
	          $internal2=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum'); 
	              }
	          if($internal1>$internal2){$total=$internal1;}
	          else if($internal1<$internal2){$total=$internal2;}
	          
	      if($d['subject_code']!='MC-P-SC-307' AND $d['subject_code']!='MB-P-SIP-304' AND $d['subject_code']!='BTSC-P-SC-301' AND $d['subject_code']!='BTPS-P-PS-301')
	      {
	          //
	           $cur_subtotal = ($attendanceMap[$thestuinfo->stu_info_stu_master_id.'|'.$subcode->subject_id]['total'] ?? 0);

    $cur_subtotalclassesattendedbystudentx = ($attendanceMap[$thestuinfo->stu_info_stu_master_id.'|'.$subcode->subject_id]['present'] ?? 0);
    
    if($cur_subtotal==0)
                             {
                             $attendance_marks=0;    
                             }
                             else
                             {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*10,2);   
                             }
    if(isset($total)){
        if($d['subject_code']<>'BTCS-P-PS-401' AND $d['subject_code']<>'BTPS-P-PS-401' AND $d['subject_code']<>'BTCE-P-PS-401' AND $d['subject_code']<>'BTCS-P-PS-601' AND $d['subject_code']<>'BTCI-P-PS-601' AND $d['subject_code']<>'BTEE-P-PC-602' AND $d['subject_code']<>'BTPS-P-PS-601' AND $d['subject_code']<>'MC-P-PS-207')
        $total=$total+$attendance_marks;
        
    }
    
    $eodmarkexist = ($eodLabSumMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);

if (!isset($total) || $total === null || $eodmarkexist > $total) {
    $total = $eodmarkexist;
}
    //
	      }
	      
	      
	      
	      
	
    if(isset($total)){
        
        if($total>=100){$total=$total-$attendance_marks;}
        
	          
	          $subjectcount++;
	          if(($d['subject_code']=='MT-CC-P-PS-303' OR $d['subject_code']=='MC-P-PJ-404' OR $d['subject_code']=='MT-P-PS-401') AND isset($total)){$total=$total/5;}
	          
	          if($d['subject_code']=='BTPS-P-PS-801' OR  $d['subject_code']=='MC-P-PS-401'){$total=$total/4;}
	          
	         
	          
	            $eodmarkexist = ($eodLabSumMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);

            // 400-mark paper: compare EOD on the same out-of-100 scale.
            // Normal/IMS/EOD calculation logic otherwise remains unchanged.
            if (
                $eodmarkexist !== null &&
                (
                    $d['subject_code']=='BTPS-P-PS-801' OR
                    $d['subject_code']=='MC-P-PS-401'
                )
            ) {
                $eodmarkexist = $eodmarkexist / 4;
            }

	    if($eodmarkexist>$total){$total=$eodmarkexist;}
	          
	           $total=round($total);echo "<td class='text-center'>".$total."</td>";$tosend.="^end_sem,".$total;} 
    else
    {
        echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";
    }
	          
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
	       $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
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
	          $eodmarkexist = ($eodLabSumMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);

if (!isset($total) || $total === null || $eodmarkexist > $total) {
    $total = $eodmarkexist;
}
	   
	   if(isset($total))
	   {
	      if(isset($total) AND $total>=90){$grade="O"; $ci=10;}
	      else if(isset($total) AND $total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if(isset($total) AND $total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if(isset($total) AND $total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if(isset($total) AND $total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if(isset($total) AND $total<50){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      echo "<td class='text-center'>".$total."</td>";$tosend.="^end_sem,".$total;
	      echo "<td class='text-center'>".$grade."</td>";
	      $tosend.="^grade,".$grade;
	       $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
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