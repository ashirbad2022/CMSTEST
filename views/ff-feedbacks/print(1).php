<?php
use yii\helpers\Html;

/** @var $this yii\web\View */
/** @var $model app\modules\academics\models\FfFeedbacks */
/** @var $answers array */
/** @var $facultyName string */
/** @var $evaluatedBy string */
/** @var $batchName string */
/** @var $sectionName string|null */
/** @var $houseName string|null */

$logoFile = Yii::getAlias('@webroot') . '/internship/gift_logo.jpg';
$logoUrl  = Yii::getAlias('@web') . '/internship/gift_logo.jpg';
$intr = (int)$model->no_of_interuption;
$full = (int)($model->full_score ?? 0);
$obt  = (int)($model->obtained_score ?? 0);
$pct  = $full > 0 ? round(($obt / $full) * 100, 2) : 0;

// mapping: 0=Yes 1=No
$planYes = ((int)$model->is_lecture_plan === 0);
$firstRowYes = ((int)$model->is_first_row_occupied === 0);

function box($checked){ return $checked ? '☑' : '☐'; }

$classTiming = trim((string)$model->class_start_time) . ' - ' . trim((string)$model->class_end_time);
$semSec =  (string)$model->ff_semestar;
if (!empty($sectionName)) $semSec .= ' / ' . $sectionName;
if (!empty($houseName))   $semSec .= ' / ' . $houseName;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Faculty Development Feedback Form</title>
  <style>
    body{ font-family: dejavusans, sans-serif; font-size:12px; color:#111; }
   .page{
  background:#fff;
  padding:12px;
  position:relative;   /* important */
}
    .center{ text-align:center; }
    table{ border-collapse:collapse; }
    .top{ width:1200px; margin:0 auto; }
    .logo{ width:89px; }
    h2{ margin:10; font-size:16px; }
    .boxTbl{ width:600px; height:120px; border:1px solid #000; margin:0 auto; }
    .boxTbl td{ padding:10px; vertical-align:top; }
    .mt{ margin-top:18px; }
    .note{ font-style:italic; font-size:11px; margin-top:4px; }
    .qTbl{
  width:800px;
  margin:20px auto;
  border:1px solid #000;
}

.qTbl th,
.qTbl td{
  border:1px solid #000;
  padding:8px;
  text-align:center;        /* horizontal center */
  vertical-align:middle;    /* vertical center */
}

.qTbl th{
  background:#f3f3f3;
  font-weight:700;
  font-size:12px;
}
    .small{ font-size:11px; }
    .strong{ font-weight:700; }
    .right{ text-align:right; }
/* bullets */
.lrow{ margin:10px 0; }
.bul{ font-weight:700; font-size:13px; }
.note{ font-style:italic; font-size:11px; margin-left:24px; margin-top:3px; }
.red{ color:#c00000; font-weight:900; }

.cb{
  display:inline-block;
  width:24px; height:24px;
  border:2px solid #000;
  text-align:center;
  line-height:24px;
  margin-right:6px;
  font-size:18px;
  font-weight:900;
}
.chk{ margin-left:15px; font-weight:900; }
.lblock{
  width:800px;
  margin-left:50px;
}
/* marks card + circle */
.mcard{
  border:1px solid #999;
  padding:8px 6px;
  width:140px;
  height:120px;
  box-sizing:border-box;
}

.scoreCircle{
  width:92px;
  height:92px;
  border:3px solid #c00000;
  border-radius:50%;
  text-align:center;
  color:#c00000;
  font-weight:900;
  margin:0 auto;
}
.scoreCircle .m{ font-size:16px; margin-top:22px; line-height:1.1; }
.scoreCircle .p{ font-size:12px; margin-top:4px; }
.mcap{ text-align:center; font-size:10px; font-weight:900; margin-top:6px; color:#111; }
  </style>
</head>

<body bgcolor="#e5e5e5">
<div class="page">

<div style="text-align:center;">

<table align="center">
<tr>

<td valign="middle" style="padding-right:10px;">

<?php if (file_exists($logoFile)): ?>
    <img src="<?= $logoUrl ?>" width="70" alt="GIFT Logo">
<?php else: ?>
    <div style="
        width:70px;
        height:60px;
        border:1px solid #000;
        display:table-cell;
        vertical-align:middle;
        text-align:center;
        font-weight:bold;
    ">
    LOGO
    </div>
<?php endif; ?>

</td>

<td valign="middle">

<h2 style="margin:0;font-size:18px;">
GIFT Instructor/Faculty Development Feedback Form
</h2>

<div style="font-size:11px;margin-top:6px;text-align:center;">
Evaluated By: <?= Html::encode($evaluatedBy) ?> |
Evaluated On: <?= date('d-m-Y h:i A', strtotime($model->created_at)) ?>
</div>

</td>

</tr>
</table>

</div>
  <br>
<?php
$classDate = date('d-m-Y', strtotime($model->class_date));
$startTime = date('h:i A', strtotime($model->class_start_time));
$endTime   = date('h:i A', strtotime($model->class_end_time));
?>

<table border="1" width="100%" cellpadding="12" cellspacing="0" style="table-layout:fixed;">

<tr>
<td width="34%">
Faculty Name : <b><?= Html::encode($facultyName) ?></b>
</td>

<td width="33%">
Date : <b><?= $classDate ?></b>
</td>

<td width="33%">
Class Timing : <b><?= $startTime ?> - <?= $endTime ?></b>
</td>
</tr>

<tr>
<td>
Lecture Number : <b><?= Html::encode((string)$model->lecture_no) ?></b>
</td>

<td>
Semester/ Section/ Batch : <br><b><?= Html::encode($semSec) ?></b>/ <b><?= Html::encode($batchName) ?></b>
</td>

<td>
Class Strength : <b><?= Html::encode((string)$model->class_strength) ?></b>
</td>
</tr>

</table>

<br><br>


<div class="lblock">

<div class="lrow">
<span class="bul">• Lecture taught matches with the lecture plan uploaded in CMS</span>

<span class="chk">
<span class="cb">✓</span>
<?= $planYes ? 'Yes' : 'No' ?>
</span>

</div>

<div class="lrow">
<span class="bul">• Number of interruptions from outside occurred in class :</span>

<span class="<?= ($intr > 0) ? 'red' : '' ?>">
<?= Html::encode((string)$intr) ?>
</span>

<div class="note">(Example: student coming late or student leaving class in between)</div>
</div>

<div class="lrow">
<span class="bul">• The students have occupied first rows in the class</span>

<span class="chk">
<span class="cb">✓</span>
<?= $firstRowYes ? 'Yes' : 'No' ?>
</span>

</div>

</div>

<br><br>


  <div class="center">
    <strong>Kindly mention the score on the Scale of 5 to 1 (5 Highest, 1 Lowest)</strong>
  </div>
 <div class="center small">
    (5- Excellent, 4-Very Good, 3- Good, 2-Average, 1-Below Average)
  </div>
  <br>

 <table class="qTbl" cellpadding="6" cellspacing="0" style="margin:20px auto;">
    <tr>
      <th width="40">S#</th>
      <th width="420">Heading</th>
      <th width="120">Score (1-5)</th>
      <th width="220">Comments</th>
    </tr>

    <?php $i=1; foreach ($answers as $a): ?>
      <tr>
        <td class="center"><?= $i++ ?></td>
        <td>
          <?= Html::encode($a['primary_heading'] ?? '-') ?>
          <?php if (!empty($a['secondary_heading'])): ?>
            <div class="small"><i><?= Html::encode($a['secondary_heading']) ?></i></div>
          <?php endif; ?>
        </td>
        <td class="center"><b><?= Html::encode((string)($a['score'] ?? '-')) ?></b></td>
        <td><?= Html::encode((string)($a['assessor_comment'] ?? '')) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>

  <br>

  <table class="top" style="width:800px;margin:0 auto;">
    
    <tr>
      <td colspan="2" style="border:1px solid #000; padding:8px; min-height:50px;">
        <?= nl2br(Html::encode((string)$model->any_suggestion)) ?>
      </td>
    </tr>
  </table>

</div>
</body>
</html>