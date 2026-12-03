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
$cour = $batchModel->batch_course_id;
/*
 * ============================================================
 * TEMP DEBUG - F2 / BTEC-T-PC-401 / 2201298325
 * REMOVE AFTER CHECKING
 * NO CALCULATION OR DATABASE DATA IS CHANGED
 * ============================================================
 */
$printF2Debug = function ($regd, $studentMasterId) use (
    $subjectMap,
    $universitySubjectMap,
    $attendanceMap,
    $eodMaxMarkFloatMap,
    $getEvalMax,
    $smSum,
    $smCount,
    $resway,
    $cour,
    $batchModel,
    $b,
    $s
) {

    if (
        (string)$regd !== '2201298325'
    ) {
        return;
    }

    $debugSubjectCode = 'BTEC-T-PC-401';

    $debugSubcode = $subjectMap[$debugSubjectCode] ?? null;
    $debugPaper   = $universitySubjectMap[$debugSubjectCode] ?? null;

    if (!$debugSubcode) {
        echo "
        <tr>
            <td colspan='100'
                style='background:#ffecec;color:#b91c1c;padding:12px;font-weight:bold;'>
                DEBUG: Subject {$debugSubjectCode} not found in subjectMap.
            </td>
        </tr>
        ";
        return;
    }

    $subjectId = $debugSubcode->subject_id;

    /*
     * ============================================================
     * EVALUATOR FETCH
     * ============================================================
     */

    $eseMain = $getEvalMax(
        'main',
        $regd,
        $debugSubjectCode,
        ['is_hide' => 'N']
    );

    $eseBackup = $getEvalMax(
        'backup',
        $regd,
        $debugSubjectCode,
        ['is_hide' => 'N']
    );

    $evalInternalMain = $getEvalMax(
        'main',
        $regd,
        $debugSubjectCode,
        [
            'is_hide' => 'Y',
            'mark_type' => 'T'
        ]
    );

    $evalInternalBackup = $getEvalMax(
        'backup',
        $regd,
        $debugSubjectCode,
        [
            'is_hide' => 'Y',
            'mark_type' => 'T'
        ]
    );


    /*
     * SAME HIGHER-MARK SELECTION AS CURRENT LOGIC
     */
    $effectiveEvaluatorInternal = $evalInternalMain;

    if (
        isset($evalInternalBackup) &&
        (
            !isset($effectiveEvaluatorInternal) ||
            $evalInternalBackup > $effectiveEvaluatorInternal
        )
    ) {
        $effectiveEvaluatorInternal = $evalInternalBackup;
    }


    /*
     * ============================================================
     * MODULAR TEST - EXAM 69 / 75
     * ============================================================
     */

    $modularBase = $smSum(
        $studentMasterId,
        $subjectId,
        'base_sum',
        [69, 75]
    );

    $modularI1 = $smSum(
        $studentMasterId,
        $subjectId,
        'i1_sum',
        [69, 75]
    );

    $modularSelected = max(
        (float)($modularBase ?? 0),
        (float)($modularI1 ?? 0)
    );

    if ($cour == 1) {
        $modularCalculated = $modularSelected / 2;
    } else {
        $modularCalculated = $modularSelected;
    }


    /*
     * ============================================================
     * SSP - EXAM 65
     * ============================================================
     */

    $sspBase = $smSum(
        $studentMasterId,
        $subjectId,
        'base_sum',
        65
    );

    $sspI1 = $smSum(
        $studentMasterId,
        $subjectId,
        'i1_sum',
        65
    );

    $sspSelected = max(
        (float)($sspBase ?? 0),
        (float)($sspI1 ?? 0)
    );

    if ($cour == 1) {
        $sspCalculated = $sspSelected * 0.15;
    } else {
        $sspCalculated = $sspSelected * 0.075;
    }


    /*
     * ============================================================
     * ASSIGNMENT - 48 / 52
     * ============================================================
     */

    $assignment48Base = $smSum(
        $studentMasterId,
        $subjectId,
        'base_sum',
        48
    );

    $assignment48I1 = $smSum(
        $studentMasterId,
        $subjectId,
        'i1_sum',
        48
    );

    $assignment52Base = $smSum(
        $studentMasterId,
        $subjectId,
        'base_sum',
        52
    );

    $assignment52I1 = $smSum(
        $studentMasterId,
        $subjectId,
        'i1_sum',
        52
    );

    $assignment48Selected = max(
        (float)($assignment48Base ?? 0),
        (float)($assignment48I1 ?? 0)
    );

    $assignment52Selected = max(
        (float)($assignment52Base ?? 0),
        (float)($assignment52I1 ?? 0)
    );

    if ($cour != 1) {
        $assignment48Selected /= 2;
        $assignment52Selected /= 2;
    }

    $assignmentCalculated =
        $assignment48Selected +
        $assignment52Selected;


    /*
     * ============================================================
     * QUIZ - 70 / 71 / 72 / 73
     * ============================================================
     */

    $quizIds = [70, 71, 72, 73];

    $quizDebug = [];
    $quizCalculated = 0;

    foreach ($quizIds as $quizId) {

        $qBase = $smSum(
            $studentMasterId,
            $subjectId,
            'base_sum',
            $quizId
        );

        $qI1 = $smSum(
            $studentMasterId,
            $subjectId,
            'i1_sum',
            $quizId
        );

        if ($cour == 1) {
            $qBaseCalculated = (float)($qBase ?? 0) / 4;
            $qI1Calculated   = (float)($qI1 ?? 0) / 4;
        } else {
            $qBaseCalculated = (float)($qBase ?? 0) / 8;
            $qI1Calculated   = (float)($qI1 ?? 0) / 8;
        }

        $qSelected = max(
            $qBaseCalculated,
            $qI1Calculated
        );

        $quizCalculated += $qSelected;

        $quizDebug[$quizId] = [
            'base' => $qBase,
            'i1' => $qI1,
            'selected' => $qSelected
        ];
    }


    /*
     * ============================================================
     * COUNTS
     * ============================================================
     */

    $modularCount = $smCount(
        $studentMasterId,
        $subjectId,
        [69,75]
    );

    $sspCount = $smCount(
        $studentMasterId,
        $subjectId,
        65
    );

    $assignmentCount = $smCount(
        $studentMasterId,
        $subjectId,
        [48,52]
    );

    $quizCount = $smCount(
        $studentMasterId,
        $subjectId,
        [70,71,72,73]
    );


    /*
     * ============================================================
     * ATTENDANCE
     * ============================================================
     */

    $attendanceKey = $studentMasterId.'|'.$subjectId;

    $attendanceTotal =
        $attendanceMap[$attendanceKey]['total'] ?? 0;

    $attendancePresent =
        $attendanceMap[$attendanceKey]['present'] ?? 0;

    if ($attendanceTotal == 0) {

        $attendanceCalculated = 0;

    } else {

        if ($cour == 1) {

            $attendanceCalculated = round(
                ($attendancePresent / $attendanceTotal) * 15,
                2
            );

        } else {

            $attendanceCalculated = round(
                ($attendancePresent / $attendanceTotal) * 7.5,
                2
            );
        }
    }


    /*
     * ============================================================
     * EOD
     * ============================================================
     */

    $eodValue =
        $eodMaxMarkFloatMap[$regd.'|'.$debugSubjectCode]
        ?? null;


    /*
     * ============================================================
     * DETERMINE ACTUAL PATH
     * ============================================================
     */

    if ((int)$resway->result_way === 1) {

        $fetchPath =
            'RESULT WAY = 1 : Normal theory internal is fetched from evaluator_master. StudentMarks component fallback is NOT used in this branch.';

        $fallbackStatus = 'NO';

    } else {

        $fetchPath =
            'RESULT WAY != 1 : Evaluator internal checked first. StudentMarks components are calculated only when evaluator internal is NULL.';

        $fallbackStatus =
            isset($effectiveEvaluatorInternal)
                ? 'NO - evaluator internal is already SET'
                : 'YES - evaluator internal is NULL';
    }


    /*
     * ============================================================
     * FORMAT NULL CLEARLY
     * ============================================================
     */

    $fmt = function ($value) {
        if ($value === null) {
            return 'NULL';
        }

        if ($value === '') {
            return "EMPTY STRING";
        }

        return (string)$value;
    };


    /*
     * ============================================================
     * PRINT DEBUG
     * ============================================================
     */

    echo "
    <tr>
        <td colspan='100'
            style='
                background:#fff7ed;
                border:2px solid #f97316;
                padding:12px;
                text-align:left;
                font-size:13px;
            '>

            <div style='font-size:16px;font-weight:bold;margin-bottom:8px;'>
                F2 DEBUG — {$regd} — {$debugSubjectCode}
            </div>

            <table
                style='
                    width:100%;
                    background:#ffffff;
                    border-collapse:collapse;
                '
                border='1'
                cellpadding='5'
            >

                <tr>
                    <th>Property</th>
                    <th>Fetched Value</th>
                </tr>

                <tr>
                    <td>Registration</td>
                    <td>{$regd}</td>
                </tr>

                <tr>
                    <td>Student Master ID</td>
                    <td>{$studentMasterId}</td>
                </tr>

                <tr>
                    <td>Subject Code</td>
                    <td>{$debugSubjectCode}</td>
                </tr>

                <tr>
                    <td>Subject ID</td>
                    <td>{$subjectId}</td>
                </tr>

                <tr>
                    <td>Course ID</td>
                    <td>{$cour}</td>
                </tr>

                <tr>
                    <td>Semester</td>
                    <td>{$s}</td>
                </tr>

                <tr>
                    <td>Result Way</td>
                    <td>".$fmt($resway->result_way)."</td>
                </tr>

                <tr>
                    <td>Exam Relation</td>
                    <td>".$fmt($batchModel->exam_relatin)."</td>
                </tr>

                <tr>
                    <td>Subject Type</td>
                    <td>".$fmt($debugPaper->subject_type ?? null)."</td>
                </tr>

                <tr>
                    <td>Special Type</td>
                    <td>".$fmt($debugPaper->special_type ?? null)."</td>
                </tr>

                <tr>
                    <td>Special Mark</td>
                    <td>".$fmt($debugPaper->special_mark ?? null)."</td>
                </tr>

                <tr>
                    <td>Credit</td>
                    <td>".$fmt($debugPaper->credit ?? null)."</td>
                </tr>


                <tr style='background:#e0f2fe;'>
                    <th colspan='2'>CURRENT FETCHING PATH</th>
                </tr>

                <tr>
                    <td>Path</td>
                    <td><b>{$fetchPath}</b></td>
                </tr>

                <tr>
                    <td>Will StudentMarks fallback execute?</td>
                    <td><b>{$fallbackStatus}</b></td>
                </tr>


                <tr style='background:#fef3c7;'>
                    <th colspan='2'>EVALUATOR VALUES</th>
                </tr>

                <tr>
                    <td>ESE Main</td>
                    <td>".$fmt($eseMain)."</td>
                </tr>

                <tr>
                    <td>ESE Backup</td>
                    <td>".$fmt($eseBackup)."</td>
                </tr>

                <tr>
                    <td>Internal Main</td>
                    <td>".$fmt($evalInternalMain)."</td>
                </tr>

                <tr>
                    <td>Internal Backup</td>
                    <td>".$fmt($evalInternalBackup)."</td>
                </tr>

                <tr>
                    <td>Effective Evaluator Internal</td>
                    <td><b>".$fmt($effectiveEvaluatorInternal)."</b></td>
                </tr>


                <tr style='background:#dcfce7;'>
                    <th colspan='2'>STUDENT MARKS / F2 COMPONENTS</th>
                </tr>

                <tr>
                    <td>Modular Count (69,75)</td>
                    <td>{$modularCount}</td>
                </tr>

                <tr>
                    <td>Modular base_sum</td>
                    <td>".$fmt($modularBase)."</td>
                </tr>

                <tr>
                    <td>Modular i1_sum</td>
                    <td>".$fmt($modularI1)."</td>
                </tr>

                <tr>
                    <td>Modular Selected Raw</td>
                    <td>{$modularSelected}</td>
                </tr>

                <tr>
                    <td>Modular Final F2</td>
                    <td><b>{$modularCalculated}</b></td>
                </tr>


                <tr>
                    <td>SSP Count (65)</td>
                    <td>{$sspCount}</td>
                </tr>

                <tr>
                    <td>SSP base_sum</td>
                    <td>".$fmt($sspBase)."</td>
                </tr>

                <tr>
                    <td>SSP i1_sum</td>
                    <td>".$fmt($sspI1)."</td>
                </tr>

                <tr>
                    <td>SSP Selected Raw</td>
                    <td>{$sspSelected}</td>
                </tr>

                <tr>
                    <td>SSP Final F2</td>
                    <td><b>{$sspCalculated}</b></td>
                </tr>


                <tr>
                    <td>Assignment Count (48,52)</td>
                    <td>{$assignmentCount}</td>
                </tr>

                <tr>
                    <td>Assignment 48 base / i1</td>
                    <td>".$fmt($assignment48Base)." / ".$fmt($assignment48I1)."</td>
                </tr>

                <tr>
                    <td>Assignment 52 base / i1</td>
                    <td>".$fmt($assignment52Base)." / ".$fmt($assignment52I1)."</td>
                </tr>

                <tr>
                    <td>Assignment Final F2</td>
                    <td><b>{$assignmentCalculated}</b></td>
                </tr>


                <tr>
                    <td>Quiz Count</td>
                    <td>{$quizCount}</td>
                </tr>

                <tr>
                    <td>Quiz 70 base / i1 / final</td>
                    <td>".
                        $fmt($quizDebug[70]['base'])." /
                        ".$fmt($quizDebug[70]['i1'])." /
                        ".$fmt($quizDebug[70]['selected'])."
                    </td>
                </tr>

                <tr>
                    <td>Quiz 71 base / i1 / final</td>
                    <td>".
                        $fmt($quizDebug[71]['base'])." /
                        ".$fmt($quizDebug[71]['i1'])." /
                        ".$fmt($quizDebug[71]['selected'])."
                    </td>
                </tr>

                <tr>
                    <td>Quiz 72 base / i1 / final</td>
                    <td>".
                        $fmt($quizDebug[72]['base'])." /
                        ".$fmt($quizDebug[72]['i1'])." /
                        ".$fmt($quizDebug[72]['selected'])."
                    </td>
                </tr>

                <tr>
                    <td>Quiz 73 base / i1 / final</td>
                    <td>".
                        $fmt($quizDebug[73]['base'])." /
                        ".$fmt($quizDebug[73]['i1'])." /
                        ".$fmt($quizDebug[73]['selected'])."
                    </td>
                </tr>

                <tr>
                    <td>Quiz Final F2</td>
                    <td><b>{$quizCalculated}</b></td>
                </tr>


                <tr>
                    <td>Attendance Total Classes</td>
                    <td>{$attendanceTotal}</td>
                </tr>

                <tr>
                    <td>Attendance Present</td>
                    <td>{$attendancePresent}</td>
                </tr>

                <tr>
                    <td>Attendance F2 Mark</td>
                    <td><b>{$attendanceCalculated}</b></td>
                </tr>

                <tr>
                    <td>EOD mark_float</td>
                    <td>".$fmt($eodValue)."</td>
                </tr>

            </table>

        </td>
    </tr>
    ";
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
// Subject list, student list and master data are preloaded by the controller.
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
	         if(isset($esecheck) && (!isset($ese) || $esecheck > $ese)){
    $ese = $esecheck;
}
	          
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N']);
	          $internal=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          
	            $internalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	         if(isset($internalcheck) && (!isset($internal) || $internalcheck > $internal)){
    $internal = $internalcheck;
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
	  
	  
	    if($cour==1)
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
	         if(isset($esecheck) && (!isset($ese) || $esecheck > $ese)){
    $ese = $esecheck;
}
	          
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
	          unset($internal);
	          unset($isexist);
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          $internal=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          
	           $internalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	         if(isset($internalcheck) && (!isset($internal) || $internalcheck > $internal)){
    $internal = $internalcheck;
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
	        if(isset($totalcheck) && (!isset($total) || $totalcheck > $total)){
    $total = $totalcheck;
}
	          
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
	          if(isset($esecheck) && (!isset($ese) || $esecheck > $ese)){
    $ese = $esecheck;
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
	          if(!isset($internal))
	          {
	          if($batchModel->exam_relatin=='AUTONOMOUS')
	              {
	               $internal1=0;
	               $internal2=0;
	         ##Modular Test   
	         if($cour==1)
        {
	              $modulartest=array(69,75);
	               
	          
	               $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', $modulartest);
	            
	          $temp2+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', $modulartest);
	          
	          if($temp1>$temp2)
	          {
	           $internal1+=$temp1;  
	          }
	          else
	          {
	          $internal1+=$temp2;    
	          }
	          
	          
	          $internal1=$internal1/2;
	          
	              }
	          else
	          {
	              $temp1=0;
	              $temp2=0;
	              $temp1=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', 74);
	            
	          $temp2=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', 74);
	          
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
	           $temp3=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', 65);
	            
	          $temp4=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', 65);
	           if($cour==1)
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
	          $quiz=array(70,71,72,73);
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
	           if($cour==1)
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
	          
	           if($cour==1)
        {
            $temp1=$temp1/4;
            $temp2=$temp2/4;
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
                                 if($cour==1)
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
	      if($attendance_marks>0){$total+=$attendance_marks;}
	      
	      $eodmarkexist=($eodMaxMarkFloatMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);
	           if(isset($eodmarkexist) AND $eodmarkexist>$total){
	               
	               if($papercheck->special_mark==100){$total=$eodmarkexist;}
	               if($papercheck->special_mark==50){$total=round($eodmarkexist/2);}
	               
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
	      $sub_cred=$universitySubjectMap[$d['subject_code']]->credit;
	      $cp=$ci*$sub_cred;
	      $totalcredits=$totalcredits+$sub_cred;
	      $totalgradepoint=$totalgradepoint+$cp;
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
	         if(isset($esecheck) && (!isset($ese) || $esecheck > $ese)){
    $ese = $esecheck;
}
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'N','__stu_code_not_null'=>true]);
	          $internal=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	          
	           $internalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'T']);
	        if(isset($internalcheck) && (!isset($internal) || $internalcheck > $internal)){
    $internal = $internalcheck;
}
	          
	          if(!isset($internal))
	          {
	          if($batchModel->exam_relatin=='AUTONOMOUS')
	              {
	               $internal1=0;
	               $internal2=0;
	               if($cour==1)
        {       
	              $modulartest=array(69,75);
	               
	          
	               $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', $modulartest);
	            
	          $temp2+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', $modulartest);
	          
	          if($temp1>$temp2)
	          {
	           $internal1+=$temp1/2;  
	          }
	          else
	          {
	          $internal1+=$temp2/2;    
	          }
	          ## EXISTING EOD MID-SEM LOGIC - KEPT UNCHANGED FOR ALL BATCHES EXCEPT BATCH 58 ##
	          ## Batch 58 EOD is handled only after the complete normal internal calculation below.
	          if($b!=58)
	          {
	              $eodmarkexist=($eodMaxMarkFloatMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);
	              if(isset($eodmarkexist) AND $eodmarkexist>$internal1){$internal1=$eodmarkexist;}
	          }
	         $above.="<td>".$internal1."</td>";
	         $tosend.="^mid_sem,".$internal1;
	          ## END EXISTING EOD MID-SEM LOGIC ###
	       
        }
        else
        {
             $temp1=0;
	              $temp2=0;
	              $temp1+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', 74);
	            
	          $temp2+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', 74);
	          
	        if($temp1>$temp2)
	          {
	           $internal1+=$temp1;  
	          }
	          else
	          {
	          $internal1+=$temp2;    
	          }
	          ## EXISTING EOD MID-SEM LOGIC - KEPT UNCHANGED FOR ALL BATCHES EXCEPT BATCH 58 ##
	          ## Batch 58 EOD is handled only after the complete normal internal calculation below.
	          if($b!=58)
	          {
	              $eodmarkexist=($eodMaxMarkFloatMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null);
	              if(isset($eodmarkexist) AND $eodmarkexist>$internal1){$internal1=$eodmarkexist;}
	          }
	         $above.="<td>".$internal1."</td>";
	         $tosend.="^mid_sem,".$internal1;
	          ## END EXISTING EOD MID-SEM LOGIC ###
	          
        }
	          
	          
	         
	              $temp3=0;
	              $temp4=0;
	         #Subject Specific Project 
	          
	           $temp3=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', 65);
	            
	          $temp4=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', 65);
	          if($cour==1)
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
	        $quiz=array(70,71,72,73);
	          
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
	          
	          if($cour==1)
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
	              $temp1+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'base_sum', $in);
	            
	          $temp2+=$smSum($thestuinfo->stu_info_stu_master_id, $subcode->subject_id, 'i1_sum', $in);
	          
	          if($cour==1)
        {
            $temp1=$temp1/4;
            $temp2=$temp2/4;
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
                             if($cour==1)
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

	          /*
	           * ================= BATCH 58 EOD THEORY INTERNAL OVERRIDE =================
	           * This block applies only to Batch 58 theory papers.
	           *
	           * 1. Existing normal / improvement / re-improvement / recheck logic above
	           *    remains unchanged.
	           * 2. If EOD mark_float exists, mark_float is the COMPLETE internal mark
	           *    (out of 100) for EOD and directly replaces the calculated internal.
	           * 3. No normal Mid-Sem / SSP / Assignment / Quiz / Attendance mark is added
	           *    again to the EOD mark_float.
	           * 4. EOD breakup is sent separately:
	           *       eod_mid_sem = eod_improvement_cart.mid_sem
	           *       eod_cie     = eod_improvement_cart.cie
	           * 5. LAB logic is intentionally NOT changed anywhere by this block.
	           * =========================================================================
	           */
	          if($b==58)
	          {
	              $batch58EodRow = $eodStorageMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null;

	              if(isset($batch58EodRow) && $batch58EodRow->mark_float!==NULL && $batch58EodRow->mark_float!=='')
	              {
	                  // EOD mark_float itself is the final complete internal mark out of 100.
	                  $internal=(float)$batch58EodRow->mark_float;

	                  // Store EOD breakup separately; do not mix these with normal components.
	                  $eodMidSem=($batch58EodRow->mid_sem!==NULL && $batch58EodRow->mid_sem!=='') ? $batch58EodRow->mid_sem : 0;
	                  $eodCie=($batch58EodRow->cie!==NULL && $batch58EodRow->cie!=='') ? $batch58EodRow->cie : 0;
	                  $tosend.="^eod_mid_sem,".$eodMidSem;
	                  $tosend.="^eod_cie,".$eodCie;
	              }
	          }
	          /* ================= END BATCH 58 EOD THEORY INTERNAL OVERRIDE ============== */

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

	   
	    if($cour==1)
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
	          $tosend="stu_id,".$thestuinfo->stu_info_stu_master_id."^stu_regd,".$d2['stu_regd']."^batch,".$b."^course,".$thestumaster->stu_master_course_id."^branch,".$thestumaster->stu_master_branch_id."^semester,".$s."^subject_code,".$d['subject_code']."^subject_type,L";
	          unset($total);
	           unset($isexist);
	          $total=$getEvalMax('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	           $totalcheck=$getEvalMax('backup', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	         if(isset($totalcheck) && (!isset($total) || $totalcheck > $total)){
    $total = $totalcheck;
}
	          
	          $isexist=$getEvalOne('main', $d2['stu_regd'], $d['subject_code'], ['is_hide'=>'Y','mark_type'=>'L']);
	          
	          if(isset($total)){$total=round($total);} 
	          
	  	   $eodmarkexist = $eodLabSumMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null;
	    if($eodmarkexist>$total){$total=$eodmarkexist;}
	  
	  if(!isset($isexist))
	  {
	      unset($checkdirectlyfromintmarkentry);
	      $checkdirectlyfromintmarkentry=($studentMarksFirstMap[$thestuinfo->stu_info_stu_master_id.'|'.$subcode->subject_id] ?? null);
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
    if(isset($total)){$total=$total+$attendance_marks;}
    
    //
	      }
	      
	      $eodmarkexist = $eodLabSumMap[$d2['stu_regd'].'|'.$d['subject_code']] ?? null;

if (!isset($total) || $total === null || $eodmarkexist > $total) {
    $total = $eodmarkexist;
}

    if(isset($total)){$total=round($total);echo "<td class='text-center'>".$total."</td>";$tosend.="^end_sem,".$total;} 
    else
    {
        echo "<td class='text-center'><font color='#EEA48E'>ABS</font></td>";
    }
	          
	          
	          
	          
	          $subjectcount++;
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