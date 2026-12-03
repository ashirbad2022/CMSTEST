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
use app\modules\academics\models\UniversitySubjects;
use app\modules\academics\models\SemesterDefined;
use app\modules\student\models\StuInfo;
use app\modules\student\models\StuMaster;
use aayushmhu\htmltocsv\ExportButton;
use app\modules\academics\models\StudentMarks;
use app\modules\academics\models\EodImprovementCart;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'Consolidated Autonomous Examination Marks');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
$tosend = ""; // keep as per your original

?>

<?= Yii::$app->session->getFlash('msg') ?>

<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss">
    <h3 class="box-title"><i class="fa fa-th-list"></i> <?= $this->title ?></h3>
  </div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-3 left-padding"></div>
    <div class="col-xs-6 left-padding edusecArLangHide">
      <?= ExportButton::widget([
          'tableid' => 'tblx',
          'filename' => 'Autonomous Semester Marks',
          'options' => [
              'id' => ExportButton::DEFAULT_BUTTON,
              'class' => 'btn btn-primary',
          ],
      ]) ?>
    </div>
    <div class="col-xs-1 left-padding"></div>
    <div class="col-xs-2 left-padding">
      <?= Html::a('<i class="fa fa-arrow-circle-left"></i> ' . Yii::t('hostel', "Back"), ['index'], ['class' => 'btn btn-back', 'style' => 'color:#fff']) ?>
    </div>
  </div>
</div>

<?php
/*
 * PERFORMANCE DATA IS PREPARED IN AutonomousMarkviewController.
 * The calculation / grading / EOD / recheck rules below are unchanged.
 */
?>


<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
         <div class="bank-master-index">
            <?php if (count($data) > 0): ?>
               <table class="table-bordered table table-striped" id="tblx">
                  <form action="/index.php?r=academics%2Fautonomous-markview%2Fautonomouspublish" method="post">
                     <!-- Header Row 1: Subject Codes -->
                     <tr>
                        <th class="text-center">SL</th>
                        <th class="text-center">REGISTRATION NO.</th>
                        <th class="text-center">STUDENT NAME</th>
                        <?php foreach ($data as $d): 
                              $sub = ($universitySubjectMap[$d['subject_code']] ?? null);
                              $code = Html::encode($d['subject_code']);
                              if ($sub->subject_type === 'T') {
                                 if ($sub->special_type === 'EXT') {
                                    echo "<th class='text-center' colspan='3'>{$code}</th>";
                                 } elseif ($sub->special_type === 'INT') {
                                    echo "<th class='text-center' colspan='9'>{$code}</th>";
                                 } else {
                                    $colspan = ($b == 69 || $b == 74 || $b == 77) ? 5 : 11;
                                    echo "<th class='text-center' colspan='{$colspan}'>{$code}</th>";
                                 }
                              } else {
                                 echo "<th class='text-center' colspan='3'>{$code}</th>";
                              }
                        endforeach; ?>
                        <th class="text-center">SGPA</th>
                     </tr>

                     <!-- Header Row 2: Type (Theory/Lab) -->
                     <tr>
                        <th class="text-center" colspan="3"></th>
                        <?php foreach ($data as $d): 
                              $sub = ($universitySubjectMap[$d['subject_code']] ?? null);
                              if ($sub->subject_type === 'T') {
                                 if ($sub->special_type === 'EXT') {
                                    echo "<th class='text-center' colspan='3'>THEORY</th>";
                                 } elseif ($sub->special_type === 'INT') {
                                    echo "<th class='text-center' colspan='9'>THEORY</th>";
                                 } else {
                                    $colspan = ($b == 69 || $b == 74 || $b == 77) ? 5 : 11;
                                    echo "<th class='text-center' colspan='{$colspan}'>THEORY</th>";
                                 }
                              } else {
                                 echo "<th class='text-center' colspan='3'>LAB</th>";
                              }
                        endforeach; ?>
                     </tr>

                     <!-- Header Row 3: Subject Names -->
                     <tr>
                        <th class="text-center" colspan="3"></th>
                        <?php foreach ($data as $d): 
                              $sub = ($universitySubjectMap[$d['subject_code']] ?? null);
                              $name = Html::encode($sub->subject_name);
                              if ($sub->subject_type === 'T') {
                                 if ($sub->special_type === 'EXT') {
                                    echo "<th class='text-center' colspan='3'>{$name}</th>";
                                 } elseif ($sub->special_type === 'INT') {
                                    echo "<th class='text-center' colspan='9'>{$name}</th>";
                                 } else {
                                    $colspan = ($b == 69 || $b == 74 || $b == 77) ? 5 : 11;
                                    echo "<th class='text-center' colspan='{$colspan}'>{$name}</th>";
                                 }
                              } else {
                                 echo "<th class='text-center' colspan='3'>{$name}</th>";
                              }
                        endforeach; ?>
                     </tr>

                     <!-- Header Row 4: Sub-columns (Marks, Grade, etc.) -->
                     <tr>
                        <th class="text-center" colspan="3"></th>
                        <?php foreach ($data as $d): 
                              $sub = ($universitySubjectMap[$d['subject_code']] ?? null);
                              if ($sub->subject_type === 'T') {
                                 if ($sub->special_type === 'EXT') {
                                    echo "<th class='text-center'>ESE<br>Mark</th>";
                                    echo "<th class='text-center'>GRADE</th>";
                                    echo "<th class='text-center'>CREDIT<br>INDEX</th>";
                                 } elseif ($sub->special_type === 'INT') {
                                    echo "<th class='text-center' colspan='7'>Internal<br>Mark</th>";
                                    echo "<th class='text-center'>GRADE</th>";
                                    echo "<th class='text-center'>CREDIT<br>INDEX</th>";
                                 } else {
                                    if ($b == 69 || $b == 74 || $b == 77) {
                                       echo "<th class='text-center'>ESE<br>Mark</th>";
                                       echo "<th class='text-center'>Internal<br>Mark</th>";
                                       echo "<th class='text-center'>Total<br>Mark</th>";
                                       echo "<th class='text-center'>GRADE</th>";
                                       echo "<th class='text-center'>CREDIT<br>INDEX</th>";
                                    } else {
                                       echo "<th class='text-center'>ESE<br>Mark</th>";
                                       echo "<th class='text-center' colspan='7'>Internal<br>Mark</th>";
                                       echo "<th class='text-center'>Total<br>Mark</th>";
                                       echo "<th class='text-center'>GRADE</th>";
                                       echo "<th class='text-center'>CREDIT<br>INDEX</th>";
                                    }
                                 }
                              } else {
                                 echo "<th class='text-center'>Practical<br>Mark</th>";
                                 echo "<th class='text-center'>GRADE</th>";
                                 echo "<th class='text-center'>CREDIT<br>INDEX</th>";
                              }
                        endforeach; ?>
                     </tr>

                     <!-- Header Row 5: Internal Mark Components -->
                     <tr>
                        <th class="text-center" colspan="3"></th>
                        <?php foreach ($data as $d): 
                              $sub = ($universitySubjectMap[$d['subject_code']] ?? null);
                              if ($sub->subject_type === 'T') {
                                 if ($sub->special_type === 'EXT') {
                                    echo "<th class='text-center'></th>";
                                    echo "<th class='text-center' colspan='2'></th>";
                                 } elseif ($sub->special_type === 'INT') {
                                    echo "<th class='text-center'>Mid-Sem</th>";
                                    echo "<th class='text-center'>Mini project/ Subject Specific Project</th>";
                                    echo "<th class='text-center'>Assignment</th>";
                                    echo "<th class='text-center'>Surprise Test</th>";
                                    echo "<th class='text-center'>Quiz</th>";
                                    echo "<th class='text-center'>Attendance</th>";
                                    echo "<th class='text-center'>Total</th>";
                                    echo "<th class='text-center' colspan='2'></th>";
                                 } else {
                                    if ($b == 69 || $b == 74 || $b == 77) {
                                       echo "<th class='text-center'></th>";
                                       echo "<th class='text-center'>Modular Test</th>";
                                       echo "<th class='text-center' colspan='3'></th>";
                                    } else {
                                       echo "<th class='text-center'></th>";
                                       echo "<th class='text-center'>Mid-Sem</th>";
                                       echo "<th class='text-center'>Mini project/ Subject Specific Project</th>";
                                       echo "<th class='text-center'>Assignment</th>";
                                       echo "<th class='text-center'>Surprise Test</th>";
                                       echo "<th class='text-center'>Quiz</th>";
                                       echo "<th class='text-center'>Attendance</th>";
                                       echo "<th class='text-center'>Total</th>";
                                       echo "<th class='text-center' colspan='3'></th>";
                                    }
                                 }
                              } else {
                                 echo "<th class='text-center'>Practical<br>Mark</th>";
                                 echo "<th class='text-center'>GRADE</th>";
                                 echo "<th class='text-center'>CREDIT<br>INDEX</th>";
                              }
                        endforeach; ?>
                     </tr>
            <?php else: ?>
               <p>No data found!</p>
            <?php endif; ?>
         
	 <?php
	  
	  if(count($data)>0)
	  {
	      $sl=0;
          // $resway is preloaded by AutonomousMarkviewController.
	  if(isset($resway) AND $resway->result_way==1)
	  {
	      $sl=$off;
	  foreach($data2 as $d2)
	  {
       $thestuinfo=$stuInfoMap[$d2['stu_regd']];
	   $studentMasterId=$thestuinfo->stu_info_stu_master_id;
       $thestumaster=$stuMasterMap[$studentMasterId];
       $mastersection=$sectionMasterMap[$thestumaster->stu_master_branch_id];
	      
	  echo "<tr><th class='text-center'>".$mastersection->section_master_name."</th><th class='text-center'>".$d2['stu_regd']."</th><th class='text-center'>".$thestuinfo->stu_first_name." ".$thestuinfo->stu_middle_name." ".$thestuinfo->stu_last_name."</th>";
	  
	 
	  $sl++;
	  
	  $subjectcount=0;
	  $totalcredits=0;
	  $totalgradepoint=0;
	  foreach($data as $d)
	  {
	      $subcode=($subjectMap[$d['subject_code']] ?? null);
	      
	      $papercheck=($universitySubjectMap[$d['subject_code']] ?? null);
	      unset($eodStorageData,$eodKey);
	      
	      if ($papercheck->subject_type == 'T' && $papercheck->special_type == '') {
    unset($total, $ese, $internal, $isexist);

    // Prepare reusable conditions
    $baseCondition = [
        'stu_regd'      => $d2['stu_regd'],
        'subject_code'  => $d['subject_code'],
        'semester'      => $s
    ];

    // Fetch all EvaluatorMaster data in one go
    $evalRecords = $getEvalRecords('main', $d2['stu_regd'], $d['subject_code']);
    $evalBackupRecords = $getEvalRecords('backup', $d2['stu_regd'], $d['subject_code']);

    $ese = $internal = null;
    $isexist = false;

    foreach ($evalRecords as $record) {
        if ($record->is_hide === 'N') {
            if ($ese === null || $record->mark_secured > $ese) {
                $ese = $record->mark_secured;
            }
            $isexist = true; // If at least one record exists with is_hide = 'N'
        }
        if ($record->is_hide === 'Y' && $record->mark_type === 'T') {
            if ($internal === null || $record->mark_secured > $internal) {
                $internal = $record->mark_secured;
            }
        }
    }

    // Check for recheck values
    foreach ($evalBackupRecords as $record) {
        if ($record->is_hide === 'N') {
            if ($record->mark_secured > $ese) {
                $ese = $record->mark_secured;
            }
        }
        if ($record->is_hide === 'Y' && $record->mark_type === 'T') {
            if ($record->mark_secured > $internal) {
                $internal = $record->mark_secured;
            }
        }
    }

    if (isset($ese)) $ese = round($ese);
    if ($internal !== null && $internal !== '') $internal = round($internal);

    // Display ESE or ABS
    if (!isset($ese) && $isexist) {
        echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";
    } else {
        echo "<td class='text-center'>" . $ese . "</td>";
    }

    echo "<td class='text-center'>" . $internal . "</td>";

    // Total Calculation
    if (!isset($ese) && $internal === '') {
        $total = "";
    } else if (!isset($ese)) {
        $total = $internal;
    } else if ($internal === '') {
        $total = $ese;
    } else {
        $total = $ese + $internal;
    }

    echo "<td class='text-center'>" . $total . "</td>";

    if ($isexist) {
        $subjectcount++;

        // Grading logic
        if ($total >= 135) {
            $grade = "O"; $ci = 10;
        } else if ($total >= 120) {
            $grade = "E"; $ci = 9;
        } else if ($total >= 105) {
            $grade = "A"; $ci = 8;
        } else if ($total >= 90) {
            $grade = "B"; $ci = 7;
        } else if ($total >= 75) {
            $grade = "C"; $ci = 6;
        } else if ($total >= 60) {
            $grade = "D"; $ci = 5;
        } else if ($total < 60 && isset($ese)) {
            $grade = "F"; $ci = 2;
        } else {
            $grade = "S"; $ci = 0;
        }

        // Special F grade conditions
        if ($grade != "S") {
            if (isset($ese) && $ese < 40 && $internal !== '' && $internal < 25) {
                $grade = "F(EXT,INT)"; $ci = 2;
            } else if (isset($ese) && $ese < 40) {
                $grade = "F(EXT)"; $ci = 2;
            } else if (isset($ese) && $ese >= 40 && $internal !== '' && $internal < 25) {
                $grade = "F(INT)"; $ci = 2;
            }
        }

        echo "<td class='text-center'>" . $grade . "</td>";

        // Credit Points
        $sub_cred = $papercheck->credit;
        $cp = $ci * $sub_cred;
        $totalcredits += $sub_cred;
        $totalgradepoint += $cp;
        echo "<td class='text-center'>" . $cp . "</td>";

    } else {
        echo "<td class='text-center'></td>";
        echo "<td class='text-center'></td>";
    }
}

	      ##############
	      else if ($papercheck->subject_type == 'T' && $papercheck->special_type == 'EXT') {
    unset($total, $ese, $isexist);

    // Prepare base condition
    $baseCondition = [
        'stu_regd'     => $d2['stu_regd'],
        'subject_code' => $d['subject_code'],
        'semester'     => $s
    ];

    // Fetch all EvaluatorMaster and backup records
    $evalRecords = $getEvalRecords('main', $d2['stu_regd'], $d['subject_code']);
    $evalBackupRecords = $getEvalRecords('backup', $d2['stu_regd'], $d['subject_code']);

    $ese = null;
    $isexist = false;

    // From main records
    foreach ($evalRecords as $record) {
        if ($record->is_hide === 'N') {
            if ($ese === null || $record->mark_secured > $ese) {
                $ese = $record->mark_secured;
            }
            $isexist = true;
        }
    }

    // From backup records
    foreach ($evalBackupRecords as $record) {
        if ($record->is_hide === 'N') {
            if ($record->mark_secured > $ese) {
                $ese = $record->mark_secured;
            }
        }
    }

    if (isset($ese)) $ese = round($ese);

    // Display ESE or ABS
    if (!isset($ese) && $isexist) {
        echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";
    } else {
        echo "<td class='text-center'>" . $ese . "</td>";
    }

    // Total logic
    if (!isset($ese)) {
        $total = "";
    } else {
        $total = $ese;
    }

    // Grade & Credit
    if ($isexist) {
        $subjectcount++;

        if ($papercheck->special_mark == 100) {
            if ($total >= 90) {
                $grade = "O"; $ci = 10;
            } else if ($total >= 80) {
                $grade = "E"; $ci = 9;
            } else if ($total >= 70) {
                $grade = "A"; $ci = 8;
            } else if ($total >= 60) {
                $grade = "B"; $ci = 7;
            } else if ($total >= 50) {
                $grade = "C"; $ci = 6;
            } else if ($total >= 40) {
                $grade = "D"; $ci = 5;
            } else if ($total < 40 && isset($ese)) {
                $grade = "F(EXT)"; $ci = 2;
            } else {
                $grade = "S"; $ci = 0;
            }
        } else {
            $grade = "?"; $ci = 0;
        }

        echo "<td class='text-center'>" . $grade . "</td>";

        $sub_cred = $papercheck->credit;
        $cp = $ci * $sub_cred;
        $totalcredits += $sub_cred;
        $totalgradepoint += $cp;

        echo "<td class='text-center'>" . $cp . "</td>";
    } else {
        echo "<td class='text-center'></td>";
        echo "<td class='text-center'></td>";
    }
}

	      
	      ##############
	      #######&&&####
	else if ($papercheck->subject_type == 'T' && $papercheck->special_type == 'INT') {
    unset($total, $internal, $isexist);

    // Common filter
    $baseCondition = [
        'stu_regd'     => $d2['stu_regd'],
        'subject_code' => $d['subject_code'],
        'semester'     => $s,
        'is_hide'      => 'Y',
        'mark_type'    => 'T'
    ];

    // Fetch main and backup records once
    $evalRecords = $getEvalRecords('main', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'Y', 'mark_type' => 'T']);
    $evalBackupRecords = $getEvalRecords('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'Y', 'mark_type' => 'T']);

    $internal = null;
    $isexist  = false;

    // From main EvaluatorMaster
    foreach ($evalRecords as $record) {
        if ($internal === null || $record->mark_secured > $internal) {
            $internal = $record->mark_secured;
        }
        $isexist = true;
    }

    // From backup
    foreach ($evalBackupRecords as $record) {
        if ($record->mark_secured > $internal) {
            $internal = $record->mark_secured;
        }
    }

    if (isset($internal)) $internal = round($internal);

    // Output internal or ABS
    if (!isset($internal) && $isexist) {
        echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";
    } else {
        echo "<td class='text-center'>" . $internal . "</td>";
    }

    // Set total
    $total = ($internal === '' || $internal === null) ? "" : "$internal";

    // Grade & Credit
    if ($isexist) {
        $subjectcount++;

        if ($papercheck->special_mark == 100) {
            if ($total >= 90)           { $grade = "O"; $ci = 10; }
            else if ($total >= 80)      { $grade = "E"; $ci = 9; }
            else if ($total >= 70)      { $grade = "A"; $ci = 8; }
            else if ($total >= 60)      { $grade = "B"; $ci = 7; }
            else if ($total >= 50)      { $grade = "C"; $ci = 6; }
            else if ($total < 50 && $total !== "") { $grade = "F"; $ci = 2; }
            else                        { $grade = "S"; $ci = 0; }
        } elseif ($papercheck->special_mark == 50) {
            if ($total >= 45)           { $grade = "O"; $ci = 10; }
            else if ($total >= 40)      { $grade = "E"; $ci = 9; }
            else if ($total >= 35)      { $grade = "A"; $ci = 8; }
            else if ($total >= 30)      { $grade = "B"; $ci = 7; }
            else if ($total >= 25)      { $grade = "C"; $ci = 6; }
            else if ($total < 25 && $total !== "") { $grade = "F"; $ci = 2; }
            else                        { $grade = "S"; $ci = 0; }
        } else {
            $grade = "?"; $ci = 0;
        }

        echo "<td class='text-center'>" . $grade . "</td>";

        $sub_cred = $papercheck->credit;
        $cp = $ci * $sub_cred;
        $totalcredits += $sub_cred;
        $totalgradepoint += $cp;

        echo "<td class='text-center'>" . $cp . "</td>";
    } else {
        echo "<td class='text-center'></td>";
        echo "<td class='text-center'></td>";
    }
}
  
	      
	      ####&&###
	      else
	      {
	          unset($total, $isexist);

$filter = [
    'stu_regd'     => $d2['stu_regd'],
    'subject_code' => $d['subject_code'],
    'semester'     => $s,
    'is_hide'      => 'Y',
    'mark_type'    => 'L'
];

// Get max marks from main and backup
    $totalMain = $getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'Y', 'mark_type' => 'L']);
    $totalBackup = $getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'Y', 'mark_type' => 'L']);

// Use the higher of both
if (isset($totalMain) && isset($totalBackup)) {
    $total = max($totalMain, $totalBackup);
} elseif (isset($totalMain)) {
    $total = $totalMain;
} elseif (isset($totalBackup)) {
    $total = $totalBackup;
} else {
    $total = null;
}

// Check existence just once
    $isexist = $getEvalExists('main', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'Y', 'mark_type' => 'L']);

if ($total !== null && $total !== '') {
    $total = round($total);
    echo "<td class='text-center'>{$total}</td>";
} else {
    echo "<td class='text-center'></td>";
}

if ($isexist) {
    $subjectcount++;

    if ($total >= 90) {
        $grade = "O"; $ci = 10;
    } else if ($total >= 80) {
        $grade = "E"; $ci = 9;
    } else if ($total >= 70) {
        $grade = "A"; $ci = 8;
    } else if ($total >= 60) {
        $grade = "B"; $ci = 7;
    } else if ($total >= 50) {
        $grade = "C"; $ci = 6;
    } else if ($total < 50 && $total !== '') {
        $grade = "F"; $ci = 2;
    } else {
        $grade = "S"; $ci = 0;
    }

    echo "<td class='text-center'>{$grade}</td>";

    $sub_cred = $papercheck->credit;
    $cp = $ci * $sub_cred;

    $totalcredits    += $sub_cred;
    $totalgradepoint += $cp;

    echo "<td class='text-center'>{$cp}</td>";
} else {
    echo "<td class='text-center'></td>";
    echo "<td class='text-center'></td>";
}

	      }
	  }
	  
	 if ($totalcredits == 0) {
    echo "<th class='text-center'>-</th></tr>";
} else {
    if ($totalgradepoint == '') {
        $totalgradepoint = 0;
    }
    $gradeobtained = round(($totalgradepoint / $totalcredits), 2);
    echo "<th class='text-center'>{$gradeobtained}</th></tr>";
	  
	  }
	  }}
	  
	  else
	  {
	      
	      $sl=$off;
	  foreach($data2 as $d2)
	  {
	      
      $thestuinfo=$stuInfoMap[$d2['stu_regd']];
	   $studentMasterId=$thestuinfo->stu_info_stu_master_id;
       $thestumaster=$stuMasterMap[$studentMasterId];
       $mastersection=$sectionMasterMap[$thestumaster->stu_master_branch_id];
	      
	  echo "<tr><th class='text-center'>".$mastersection->section_master_name."</th><th class='text-center'>".$d2['stu_regd']."</th><th class='text-center'>".$thestuinfo->stu_first_name." ".$thestuinfo->stu_middle_name." ".$thestuinfo->stu_last_name."</th>";
	  $sl++;
	  
	   
	  
	  $subjectcount=0;
	  $totalcredits=0;
	  $totalgradepoint=0;
	  foreach($data as $d)
	  { 
	     
	      $subcode=($subjectMap[$d['subject_code']] ?? null);
	      $papercheck=($universitySubjectMap[$d['subject_code']] ?? null);
	      unset($eodStorageData,$eodKey);
	      if($papercheck->special_type!='EXT')
	      {
	      if(!isset($subcode)){echo $d['subject_code'];exit;}
	      }
	      
	      
	     if ($papercheck->subject_type == 'T' && $papercheck->special_type == 'EXT') {
    // Prepare data string to send
    unset($tosend);
    $tosend = "stu_id," . $thestuinfo->stu_info_stu_master_id .
              "^stu_regd," . $d2['stu_regd'] .
              "^batch," . $b .
              "^course," . $thestumaster->stu_master_course_id .
              "^branch," . $thestumaster->stu_master_branch_id .
              "^semester," . $s .
              "^subject_code," . $d['subject_code'] .
              "^subject_type,T";

    unset($total, $ese, $isexist);

    // Get max marks secured (external)
    $eseMain = $getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'N']);

    $eseBackup = $getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'N']);

    // Take higher of main and recheck marks
    if (isset($eseMain) && isset($eseBackup) && $eseBackup > $eseMain) {
        $ese = $eseBackup;
    } elseif (isset($eseMain)) {
        $ese = $eseMain;
    } else {
        $ese = null;
    }

    // Check if any marks exist
    $isexist = $getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'N']);

    if (isset($ese)) {
        $ese = round($ese);
    }

    // Display ABS if no marks but record exists
    if (!isset($ese) && isset($isexist)) {
        echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";
    } else {
        echo "<td class='text-center'>" . ($ese ?? '') . "</td>";
    }

    $tosend .= "^end_sem," . ($ese ?? '');

    // Set total to $ese or blank
    $total = isset($ese) ? $ese : "";

    if (isset($isexist)) {
        $subjectcount++;

        if ($papercheck->special_mark == 100) {
            if ($b == 63) {
                // Batch 63 grading scheme
                if ($total >= 90) { $grade = "O"; $ci = 10; }
                elseif ($total >= 80) { $grade = "E"; $ci = 9; }
                elseif ($total >= 70) { $grade = "A"; $ci = 8; }
                elseif ($total >= 60) { $grade = "B"; $ci = 7; }
                elseif ($total < 60)  { $grade = "F"; $ci = 2; }
                else { $grade = "S"; $ci = 0; }
            } else {
                // Other batches grading scheme
                if ($total >= 90) { $grade = "O"; $ci = 10; }
                elseif ($total >= 80) { $grade = "E"; $ci = 9; }
                elseif ($total >= 70) { $grade = "A"; $ci = 8; }
                elseif ($total >= 60) { $grade = "B"; $ci = 7; }
                elseif ($total >= 50) { $grade = "C"; $ci = 6; }
                elseif ($total >= 40) { $grade = "D"; $ci = 5; }
                elseif ($total < 40 && isset($ese)) { $grade = "F(EXT)"; $ci = 2; }
                else { $grade = "S"; $ci = 0; }
            }
        } else {
            $grade = "?";
            $ci = 0;
        }

        echo "<td class='text-center'>{$grade}</td>";
        $tosend .= "^grade," . $grade;

        // Get subject credit and calculate credit points
        $sub_cred = $papercheck->credit;
        $cp = $ci * $sub_cred;

        $totalcredits += $sub_cred;
        $totalgradepoint += $cp;

        echo "<td class='text-center'>{$cp}</td>";
        $tosend .= "^subject_credit," . $sub_cred;
        $tosend .= "^credit_index," . $cp;

        // Hidden input for form submission
        echo "<input type=\"hidden\" name=\"_dda[]\" value=\"$tosend\">";
    } else {
        echo "<td class='text-center'></td><td class='text-center'></td>";
    }
}

	      
	############################# BELOW INTERNAL ONLY###########
	
	else if($papercheck->subject_type=='T' AND $papercheck->special_type=='INT')
	      {
	          
	          $above=""; 
	       $tosend =
    "stu_id,".$thestuinfo->stu_info_stu_master_id.
    "^stu_regd,".$d2['stu_regd'].
    "^batch,".$b.
    "^course,".$thestumaster->stu_master_course_id.
    "^branch,".$thestumaster->stu_master_branch_id.
    "^semester,".$s.
    "^subject_code,".$d['subject_code'].
    "^subject_type,T";
	          unset($total);
	          unset($ese);
	          unset($isexist);
	          
	          unset($internal);
	          if(!isset($internal))
	          {
	          if($batchModel->exam_relatin=='AUTONOMOUS')
	              {
	               $internal1=0;
	               $internal2=0;
	                  
	              // $int1=array(43,49);
	               
	          
	               $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', 43);
	            
	          $temp2+=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 43);
	          
	          if(isset($temp1) AND $temp1>$temp2)
	          {
	           $internal1+=$temp1;
	         $above.="<td>".$temp1."</td>";
	         $tosend.="^mid_sem,".$temp1;
	          }
	          else if(isset($temp1) AND $temp1<$temp2)
	          {
	          $internal1+=$temp2;  
	          $above.="<td>".$temp2."</td>";
	         $tosend.="^mid_sem,".$temp2;
	          }
	          else
	          {
	          $above.="<td>0</td>";
	         $tosend.="^mid_sem,0";   
	          }
	          
	          
	          
	          
	          $temp1=0;
	              $temp2=0;
	              $temp3=0;
	              $temp4=0;
	          $temp1=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', 49);
	            
	          $temp2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 49);
	          
	          if(isset($temp1) AND $temp1>$temp2)
	          {
	           $temp1=$temp1;  
	            $above.="<td>".$temp1."</td>";
	         $tosend.="^mini_project,".$temp1;
	          }
	          else if(isset($temp1) AND $temp1<$temp2)
	          {
	          $temp1=$temp2;  
	           $above.="<td>".$temp1."</td>";
	         $tosend.="^mini_project,".$temp1;
	          }
	          
	           $temp3=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', 65);
	            
	          $temp4=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 65);
	          $temp3=$temp3/10;
	          $temp4=$temp4/10;
	          if($temp3>$temp4)
	          {
	           $temp3=$temp3;  
	          }
	          else
	          {
	          $temp3=$temp4;    
	          }
	          
	           if($temp1>$temp3)
	          {
	           $temp1=$temp1;  
	            $above.="<td>".$temp1."</td>";
	         $tosend.="^subject_specific_project,".$temp1;
	          }
	          else
	          {
	          $temp1=$temp3;  
	          $above.="<td>".$temp1."</td>";
	         $tosend.="^subject_specific_project,".$temp1;
	          }
	          
	          $internal1+=$temp1; 
	          
	          ##
	          $quiz=array(46,50);
	          $surprise=array(47,51);
	          $assignment=array(48,52);
	          $isquiz=$smCount($studentMasterId, $subcode->subject_id, $quiz);
	          $issurprise=$smCount($studentMasterId, $subcode->subject_id, $surprise);
	          $isssignment=$smCount($studentMasterId, $subcode->subject_id, $assignment);
	          
	          if($isssignment>0)
	          {
	              $assignmentmark=0;
	              foreach($assignment as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', $in);
	            
	          $temp2+=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $in);
	          
	          if($temp1>$temp2)
	          {
	           $assignmentmark+=$temp1;  
	          }
	          else
	          {
	          $assignmentmark+=$temp2;    
	          }
	               }
	           $internal1+=$assignmentmark/$isssignment; 
	            $above.="<td>".$assignmentmark/$isssignment."</td>";
	         $tosend.="^assignment,".$assignmentmark/$isssignment;
	          }
	          else
	          {
	               $above.="<td>0</td>";
	          }
	          
	          ###
	          if($issurprise>0)
	          {
	              $surprisemark=0;
	              foreach($surprise as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', $in);
	            
	          $temp2+=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $in);
	          
	          if($temp1>$temp2)
	          {
	           $surprisemark+=$temp1;  
	          }
	          else
	          {
	          $surprisemark+=$temp2;    
	          }
	               }
	           $internal1+=$surprisemark/$issurprise;  
	            $above.="<td>".$surprisemark/$issurprise."</td>";
	         $tosend.="^surprise_test,".$surprisemark/$issurprise;
	          }
	          else
	          {
	           $above.="<td>0</td>";   
	          }
	          ###
	          if($isquiz>0)
	          {
	              $quizmark=0;
	              foreach($quiz as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', $in);
	            
	          $temp2+=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $in);
	          
	          if($temp1>$temp2)
	          {
	           $quizmark+=$temp1;  
	          }
	          else
	          {
	          $quizmark+=$temp2;    
	          }
	               }
	           $internal1+=$quizmark/$isquiz;   
	            $above.="<td>".$quizmark/$isquiz."</td>";
	         $tosend.="^quiz,".$quizmark/$isquiz;
	          }
	          else
	          {
	           $above.="<td>0</td>";   
	          }
	          ##
	          
	          
	              }
	              else
	              {
	          $internal1=$smSum($studentMasterId, $subcode->subject_id, 'big_sum');
	            
	          $internal2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum');
	          if($internal1>$internal2){$internal=$internal1;}
	          else if($internal1<$internal2){$internal=$internal2;}
	              }
	          
	          
	          
	          $attendanceKey=$studentMasterId.'|'.$subcode->subject_id;
	          
	          
	          
	          $attendanceCached=$attendanceMap[$attendanceKey] ?? ['total'=>0,'present'=>0];
	          
	          
	          
	          $cur_subtotal=$attendanceCached['total'];
	          
	          
	          
	          $cur_subtotalclassesattendedbystudentx=$attendanceCached['present'];
    
    if($cur_subtotal==0)
                             {
                             $attendance_marks=0;   
                              $above.="<td>".$attendance_marks."</td>";
	         $tosend.="^attendance,".$attendance_marks;
                             }
                             else
                             {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*5,2);   
                              $above.="<td>".$attendance_marks."</td>";
	         $tosend.="^attendance,".$attendance_marks;
                             }
    if(isset($internal)){$internal=$internal+$attendance_marks;}
    if(isset($internal)){$internal=round($internal);}
	          ######### 5 Mark added for attendance for MTech student####
	          if($b==62)
	          {
	               if(isset($internal))
	           $internal=$internal+5;   
	          }
	          else if($b==61)
	          {
	               if(isset($internal))
	           $internal=$internal+4;   
	          }
	          #########
	          }
	          $total='';
	          if(isset($internal1))
	          $total=$internal1;
	          else
	          {
	           if(!isset($internal))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";   
	          }
	          else   
	          $total=$internal;
	          }
	          
	          
	          
	          
	            
	      if($attendance_marks>0 AND !isset($total)){$total=$attendance_marks;}
	      else if($attendance_marks>0 AND isset($total)){$total+=$attendance_marks;}
	      
	       echo $above."<td class='text-center'>".$total."</td>";
	       
	      if(isset($total)){
	             $subjectcount++;
	  if($papercheck->special_mark==100)
	         {
	      if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total<50 AND $total!=''){$grade="F"; $ci=2;}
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
	      else if($total<25 AND $total!=''){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	         }
	         else
	         {
	      $grade="?"; $ci=0;
	         }
echo "<td class='text-center'>".$grade."</td>";

$sub_cred = $papercheck->credit;
$cp = $ci * $sub_cred;

$totalcredits = $totalcredits + $sub_cred;
$totalgradepoint = $totalgradepoint + $cp;

echo "<td class='text-center'>".$cp."</td>";

/*
 * STORE INTERNAL-ONLY PAPER
 * 0 CREDIT IS ALSO VALID
 */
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
	          
	           $above="";
	          unset($total);
	          unset($ese);
	          unset($isexist);
          $ese=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'N']);
	          
           $esecheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'N']);
	          if(isset($ese) AND isset($esecheck) AND $esecheck>$ese){$ese=$esecheck;}
	          
          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'N', '__stu_code_not_null' => true]);
          $internal=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'Y', 'mark_type' => 'T']);
	          
           $internalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'Y', 'mark_type' => 'T']);
	          if(isset($internal) AND isset($internalcheck) AND $internalcheck>$internal){$internal=$internalcheck;}
	          
	          /*
	           * BATCH 58 EOD INTERNAL
	           * If EOD exists, it completely replaces normal internal calculation.
	           * mark_float is capped at 50.
	           * <= 50: store actual EOD mid_sem/cie.
	           * > 50 : store eod_mid_sem=25 and eod_cie=25.
	           */
	          $isEodInternal=false;
	          $eodMidSem='';
	          $eodCie='';
	          
	          if((int)$b===58)
	          {
	              $eodKey=$d2['stu_regd'].'|'.$d['subject_code'];
	              $eodStorageData=isset($eodStorageMap[$eodKey]) ? (object)$eodStorageMap[$eodKey] : null;
	              
	              if($eodStorageData && is_numeric($eodStorageData->mark_float))
	              {
	                  $isEodInternal=true;
	                  $eodMark=(float)$eodStorageData->mark_float;
	                  
	                  if($eodMark>50)
	                  {
	                      $internal=50;
	                      $eodMidSem=25;
	                      $eodCie=25;
	                  }
	                  else
	                  {
	                      $internal=$eodMark;
	                      $eodMidSem=is_numeric($eodStorageData->mid_sem) ? $eodStorageData->mid_sem : '';
	                      $eodCie=is_numeric($eodStorageData->cie) ? $eodStorageData->cie : '';
	                  }
	                  
	                  /*
	                   * Normal internal component calculation is skipped for EOD.
	                   * Keep the six internal component columns aligned.
	                   */
	                  $above="<td></td><td></td><td></td><td></td><td></td><td></td>";
	              }
	          }
	          
	          if(!isset($internal))
	          {
	          if($batchModel->exam_relatin=='AUTONOMOUS')
	              {
	               $internal1=0;
	               $internal2=0;
	                  
	              // $int1=array(43,49);
	               
	          
	               $temp1=0;
	              $temp2=0;
	              
	              $eodKey=$d2['stu_regd'].'|'.$d['subject_code'];
	              $eodmarkexist=$eodMaxMarkFloatMap[$eodKey] ?? null;
	              $eodStorageData=((int)$b===58 && isset($eodStorageMap[$eodKey])) ? (object)$eodStorageMap[$eodKey] : null;
	              
	              if($b==61 AND $s==2)
	              {
	               $temp1+=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', 74);
	            
	          $temp2+=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 74);
	              }
	              else
	              {
	              $temp1+=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', 43);
	            
	          $temp2+=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 43);
	              }
	          if($temp1>$temp2)
	          {
	           $internal1+=$temp1;  
	          }
	          else
	          {
	          $internal1+=$temp2;    
	          }
	          if(isset($eodmarkexist) AND $eodmarkexist>$internal1){$internal1=$eodmarkexist;}
	          ##ADDED ON 29-07-2024 MID SEM(20)###
	         if($b!=69 AND $b!=74 AND $b!=77)
	         {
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
	         }
	          
	           ##ADDED ABOVE###
	          
	          
	          $temp1=0;
	              $temp2=0;
	              $temp3=0;
	              $temp4=0;
	          $temp1=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', 49);
	            
	          $temp2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 49);
	          
	          if($temp1>$temp2)
	          {
	           $temp1=$temp1;  
	          }
	          else
	          {
	          $temp1=$temp2;    
	          }
	          
	          ##ADDED ON 29-07-2024 MINI PROJECT(10)###
	          //echo "<td>MINIP".$temp1."</td>";
	           ##ADDED ABOVE###
	          
	           $temp3=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', 65);
	            
	          $temp4=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', 65);
	          $temp3=$temp3/10;
	          $temp4=$temp4/10;
	          if($temp3>$temp4)
	          {
	           $temp3=$temp3;  
	          }
	          else
	          {
	          $temp3=$temp4;    
	          }
	          
	           if($temp1>$temp3)
	          {
	           $temp1=$temp1;  
	          }
	          else
	          {
	          $temp1=$temp3;    
	          }
	          
	          ##ADDED ON 29-07-2024 MINI PROJECT/SUBJECT SPECIFIC PROJECT(10)###
	          if($b!=69 AND $b!=74 AND $b!=77)
	         {
	         if(isset($temp1))
	         {
	         $above.="<td>".$temp1."</td>";
	         $tosend.="^subject_specific_project,".$temp1;
	         }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^subject_specific_project,0";
	         }
	         }
	           ##ADDED ABOVE###
	          
	          $internal1+=$temp1; 
	          ##
	          $quiz=array(46,50);
	          $surprise=array(47,51);
	          $assignment=array(48,52);
	          $isquiz=$smCount($studentMasterId, $subcode->subject_id, $quiz);
	          $issurprise=$smCount($studentMasterId, $subcode->subject_id, $surprise);
	          $isssignment=$smCount($studentMasterId, $subcode->subject_id, $assignment);
	          
	          if($isssignment>0)
	          {
	              $assignmentmark=0;
	              foreach($assignment as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', $in);
	            
	          $temp2+=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $in);
	          
	          if($temp1>$temp2)
	          {
	           $assignmentmark+=$temp1;  
	          }
	          else
	          {
	          $assignmentmark+=$temp2;    
	          }
	               }
	            
	           $internal1+=$assignmentmark/$isssignment;   
	          }
	             ##ADDED ON 29-07-2024 ASSIGNMENT(10)###
	                if($b!=69 AND $b!=74 AND $b!=77)
	         {
	         if($isssignment>0)
	         {
	             unset($assignmentmarknew);
	             $assignmentmarknew=$assignmentmark/$isssignment;
	         $above.="<td>".$assignmentmarknew."</td>";
	         $tosend.="^assignment,".$assignmentmarknew;
	         unset($assignmentmarknew);
	         }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^assignment,0";
	         }
	         }
	          ##ADDED ABOVE###
	          ###
	          if($issurprise>0)
	          {
	              $surprisemark=0;
	              foreach($surprise as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', $in);
	            
	          $temp2+=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $in);
	          
	          if($temp1>$temp2)
	          {
	           $surprisemark+=$temp1;  
	          }
	          else
	          {
	          $surprisemark+=$temp2;    
	          }
	               }
	             
	           $internal1+=$surprisemark/$issurprise;   
	          }
	            ##ADDED ON 29-07-2024 SURPRISE TEST(10)###
	             if($b!=69 AND $b!=74 AND $b!=77)
	         {
	                if($issurprise>0)
	                {
	                    unset($surprisemarknew);
	                    $surprisemarknew=$surprisemark/$issurprise;
	         $above.="<td>".$surprisemarknew."</td>";
	         $tosend.="^surprise_test,".$surprisemarknew;
	         unset($surprisemarknew);
	                }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^surprise_test,0";
	         }
	         }
	          ##ADDED ABOVE###
	          ###
	          if($isquiz>0)
	          {
	              $quizmark=0;
	              foreach($quiz as $in)
	               {
	              $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', $in);
	            
	          $temp2+=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $in);
	          
	          if($temp1>$temp2)
	          {
	           $quizmark+=$temp1;  
	          }
	          else
	          {
	          $quizmark+=$temp2;    
	          }
	               }
	               
	       
	          
	           $internal1+=$quizmark/$isquiz;   
	          }
	                   ##ADDED ON 29-07-2024 QUIZ(10)###
	                    if($b!=69 AND $b!=74 AND $b!=77)
	         {
	                 if($isquiz>0)
	                 {
	                     unset($quiza);
	                     $quiza=$quizmark/$isquiz;
	         $above.="<td>".$quiza."</td>";
	         $tosend.="^quiz,".$quiza;
	         unset($quiza);
	                 }
	         else
	         {
	         $above.="<td>0</td>";
	         $tosend.="^quiz,0";
	         }
	         }
	          ##ADDED ABOVE###
	          ##
	          
	          
	              }
	              else
	              {
	          $internal1=$smSum($studentMasterId, $subcode->subject_id, 'big_sum');
	            
	          $internal2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum');
	              }
	          if($internal1>$internal2){$internal=$internal1;}
	          else if($internal1<$internal2){$internal=$internal2;}
	          
	          
	          $attendanceKey=$studentMasterId.'|'.$subcode->subject_id;
	          
	          
	          $attendanceCached=$attendanceMap[$attendanceKey] ?? ['total'=>0,'present'=>0];
	          
	          
	          $cur_subtotal=$attendanceCached['total'];
	          
	          
	          $cur_subtotalclassesattendedbystudentx=$attendanceCached['present'];
    
    if($cur_subtotal==0)
                             {
                             $attendance_marks=0;    
                             }
                             else
                             {
                             $attendance_marks=round(($cur_subtotalclassesattendedbystudentx/$cur_subtotal)*5,2);   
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
	          {$attendance_marks=4;
	               if(isset($internal))
	           $internal=$internal+$attendance_marks;   
	          }
	   ##ADDED ON 29-07-2024 QUIZ(10)###
	    if($b!=69 AND $b!=74 AND $b!=77)
	         {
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
	         }
	          ##ADDED ABOVE###
	          #########
	          }
	          
	          if(!isset($ese) AND isset($isexist))
	          {
	           echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>".$above;   
	          }
	          else
	          {
	      echo "<td class='text-center'>".$ese."</td>".$above;
	      $tosend.="^end_sem,".$ese;
	          }
	      unset($above);
	      if(!$isEodInternal && ($batchModel->batch_course_id=='8' OR $batchModel->batch_course_id=='10' OR $batchModel->batch_course_id=='5')){
	          
	          $intexamsmodular=array(69,75);
	          $isgivenintmodular=$smCount($studentMasterId, $subcode->subject_id, $intexamsmodular);
	          if($isgivenintmodular>0)
	          {
	                 
	          $internal1=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', 69);
	          
	          $internal2=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', 75);
	          if($internal1>$internal2){$internal=$internal1;}
	          else {$internal=$internal2;}
	          
	          }
	      }
	     if(isset($internal))
{
    echo "<td class='text-center'>".$internal."</td>";

    /*
     * For Batch 58:
     * Do NOT overwrite mid_sem with complete internal total.
     *
     * The actual mid_sem has already been added earlier.
     */
    if((int)$b!==58)
    {
        $tosend.="^mid_sem,".$internal;
    }
}
else
{
    echo "<td class='text-center'>0</td>";

    /*
     * Existing behavior for all other batches.
     */
    if((int)$b!==58)
    {
        $tosend.="^mid_sem,0";
    }
}


/*
|--------------------------------------------------------------------------
| BATCH 58 EOD STORAGE
|--------------------------------------------------------------------------
| EOD replaces normal internal only when an EOD mark_float exists.
| <= 50 keeps actual EOD mid_sem/cie.
| > 50 stores 25/25 while internal is capped at 50.
|--------------------------------------------------------------------------
*/
if((int)$b===58 && $isEodInternal)
{
    $tosend.="^eod_mid_sem,".$eodMidSem;
    $tosend.="^eod_cie,".$eodCie;
}
	      if(!isset($ese) AND $internal==''){$total="";}
	      else if(!isset($ese) AND $internal!=''){$total="$internal";}
	      else if(isset($ese) AND $internal==''){$total="$ese";}
	      else
	      {
	       $total=$ese+$internal;   
	      }
	      if($total!='')
	      echo "<td class='text-center'>".$total."</td>";
	      else
	      echo "<td class='text-center'>0</td>";
	      
	      if(isset($total)){$subjectcount++;
	    if($batchModel->batch_course_id=='8' OR $batchModel->batch_course_id=='10' OR $batchModel->batch_course_id=='5'){
	        if($total>=180){$grade="O"; $ci=10;}
	      else if($total>=160 AND $total<185){$grade="E"; $ci=9;}
	      else if($total>=140 AND $total<160){$grade="A"; $ci=8;}
	      else if($total>=120 AND $total<140){$grade="B"; $ci=7;}
	      else if($total>=100 AND $total<120){$grade="C"; $ci=6;}
	      else if($total>=80 AND $total<100){$grade="D"; $ci=5;}
	      else if($total<80 AND isset($ese)){$grade="F"; $ci=2;}
	      else 
	      {$grade="S"; $ci=0;}
	      
	      if($grade!="S")
	     {
	      if(isset($ese) AND $ese<40 AND $internal!='' AND $internal<50)
	      {$grade="F(EXT,INT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal!='' AND $internal>=50){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal==''){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese>=40 AND $internal!='' AND $internal<50)
	      {$grade="F(INT)"; $ci=2;}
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
	      if(isset($ese) AND $ese<40 AND $internal!='' AND $internal<25)
	      {$grade="F(EXT,INT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal!='' AND $internal>=25){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal==''){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese>=40 AND $internal!='' AND $internal<25)
	      {$grade="F(INT)"; $ci=2;}
	     }
	     
	    }
	      
	      
	       if($grade!="S")
	     {
	      if(isset($ese) AND $ese<40 AND $internal!='' AND $internal<25)
	      {$grade="F(EXT,INT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal!='' AND $internal>=25){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese<40 AND $internal==''){$grade="F(EXT)"; $ci=2;}
	      else if(isset($ese) AND $ese>=40 AND $internal!='' AND $internal<25)
	      {$grade="F(INT)"; $ci=2;}
	     }
	      echo "<td class='text-center'>".$grade."</td>";
	      $tosend.="^grade,".$grade;
	      $sub_cred=$papercheck->credit;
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
	     else if($papercheck->subject_type=='L')
	      {
	          unset($tosend);
	          $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^subject_code,".$d['subject_code']."^subject_type,L";
	          unset($total);
	           unset($isexist);
	           
	           
	         
    
	          
	           
          $total=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'Y', 'mark_type' => 'L']);
	          
           $totalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'Y', 'mark_type' => 'L']);
	          if(isset($total) AND isset($totalcheck) AND $totalcheck>$total){$total=$totalcheck;}
	          
          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide' => 'Y', 'mark_type' => 'L']);
	          
	          if(isset($total)){$total=round($total);} 
	          
	                    $eodKey=$d2['stu_regd'].'|'.$d['subject_code'];
	       //   $eodmarkexist=$eodLabSumMap[$eodKey] ?? null;
    
	       //   if($eodmarkexist>$total){$total=$eodmarkexist;}
	  $eodmarkexist = $eodLabSumMap[$eodKey] ?? null;

if ($eodmarkexist !== null) {
    $total = $eodmarkexist;
    $isexist = TRUE;
}
	  
	  if(!isset($isexist))
	  {
	      unset($checkdirectlyfromintmarkentry);
	      $checkdirectlyfromintmarkentry=(!empty($studentMarksExistsMap[$studentMasterId.'|'.$subcode->subject_id]) ? true : null);
	  }
	   $eodKey=$d2['stu_regd'].'|'.$d['subject_code'];
	          $eodmarkexist=$eodLabSumMap[$eodKey] ?? null;
    
	          if($eodmarkexist>$total){$total=$eodmarkexist;$isexist=TRUE;}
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
	       $sub_cred=$papercheck->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
	      echo "<td class='text-center'>".$cp."</td>";
	      $tosend.="^subject_credit,".$sub_cred;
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
	          $isanexperiment+=$smCount($studentMasterId, $subcode->subject_id, $exp);
	          
	          if($isanexperiment>0)
	          {
	              $marktobe=0;
	              $gi=0;
	              foreach($exp as $e)
	              {
	                  $internalwo=0;
	                  $internalwi=0;
	               $internalwo+=$smSum($studentMasterId, $subcode->subject_id, 'big_sum', $e);
	            
	          $internalwi+=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum', $e);
	          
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
	          
	          $labexammark1+=$smMax($studentMasterId, $subcode->subject_id, 'lab_exam_max', '45');
	            
	          $labexammark2+=$smMax($studentMasterId, $subcode->subject_id, 'i1_max', '45');
	          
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
	              
	               $internal1=$smSum($studentMasterId, $subcode->subject_id, 'big_sum');
	           //
	          $internal2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum');
	          
	          
	          if($d['subject_code']=='MT-CC-P-PS-303')
	          {
	              $markforstoringautonomous=($studentMarksFirstMap[$studentMasterId.'|'.$subcode->subject_id] ?? null);
	              unset($presentationsend);
	              $presentationsend=$markforstoringautonomous->entreprenurshipmaterial+$markforstoringautonomous->entreprenurshippresentation+$markforstoringautonomous->entreprenurshipqueans;
	              
	              $tosend.="^presentation,".$presentationsend;
	              $tosend.="^projectreport,".$markforstoringautonomous->seminarmaterial;
	              $tosend.="^viva,".$markforstoringautonomous->seminarpresentation;
	              unset($presentationsend);
	             
	          }
	          }
	           
	          
	              }
	              else
	              {
	                  
	          $internal1=$smSum($studentMasterId, $subcode->subject_id, 'big_sum');
	            
	          $internal2=$smSum($studentMasterId, $subcode->subject_id, 'i1_sum');
	              }
	          if($internal1>$internal2){$total=$internal1;}
	          else if($internal1<$internal2){$total=$internal2;}
	          
	      if($d['subject_code']!='MC-P-SC-307' AND $d['subject_code']!='MB-P-SIP-304' AND $d['subject_code']!='BTSC-P-SC-301' AND $d['subject_code']!='BTPS-P-PS-301')
	      {
	          //
	           $attendanceKey=$studentMasterId.'|'.$subcode->subject_id;
	           $attendanceCached=$attendanceMap[$attendanceKey] ?? ['total'=>0,'present'=>0];
	           $cur_subtotal=$attendanceCached['total'];
	           $cur_subtotalclassesattendedbystudentx=$attendanceCached['present'];
    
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
        if($d['subject_code']=='MT-P-PS-401')
	          {
	              
	          $total=$smSum($studentMasterId, $subcode->subject_id, 'mtech_assess_report_sum');
	           
	           $markforstoringautonomous=($studentMarksFirstMap[$studentMasterId.'|'.$subcode->subject_id] ?? null);
	           
	           $tosend.="^presentation,".$markforstoringautonomous->mtechp_assessment;
	           $tosend.="^projectreport,".$markforstoringautonomous->mtechp_report;
	             
	          }
	          if($d['subject_code']=='MT-P-PS-402')
	          {
	              
	          $total=$smSum($studentMasterId, $subcode->subject_id, 'mtech_viva_sum');
	          $markforstoringautonomous=($studentMarksFirstMap[$studentMasterId.'|'.$subcode->subject_id] ?? null);
	           $tosend.="^viva,".$markforstoringautonomous->mtechp_viva;
	           
	          }
        
        $total=round($total);} 
	          if(isset($total)){$total=round($total);echo "<td class='text-center'>".$total."</td>";
	              
	              $tosend.="^end_sem,".$total;
	          } 
    else
    {
        echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";
    }
	          $subjectcount++;
	          if(isset($total))
	          {
	          if($d['subject_code']=='MT-P-PS-401')
	          {
	          $total=$total/4;    
	          }
	          
	  if($total>=90){$grade="O"; $ci=10;}
	      else if($total>=80 AND $total<90){$grade="E"; $ci=9;}
	      else if($total>=70 AND $total<80){$grade="A"; $ci=8;}
	      else if($total>=60 AND $total<70){$grade="B"; $ci=7;}
	      else if($total>=50 AND $total<60){$grade="C"; $ci=6;}
	      else if($total<50){$grade="F"; $ci=2;}
	          }
	      else 
	      {$grade="S"; $ci=0;}
	      if($d['subject_code']=='MT-P-PS-401')
	          {
	          if($grade=="F")
	          {
	          $grade="S"; $ci=0;    
	          }
	          }
	      echo "<td class='text-center'>".$grade."</td>";
	      $tosend.="^grade,".$grade;
	       $sub_cred=$papercheck->credit;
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
