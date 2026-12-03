<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Faculty Feedback Assessment';

$printedAt = date('d-m-Y h:i A');
$logoSrc = Yii::getAlias('@webroot/internship/gift_logo.jpg');

$this->registerCss("
:root{
  --ink:#111;
  --muted:#333;
  --lite:#f5f7ff;
  --line:#111;
  --head:#f2f2f2;
}

body{
  background:#fff;
  font-family: 'DejaVu Sans', Arial, sans-serif;
  color: var(--ink);
}

.sheet{
  border:1px solid var(--line);
  padding:10px;
  margin: 10px 0;
}

.topbar{
  border-bottom:2px solid var(--line);
  padding: 8px 8px 10px;
}

.toprow{ width:100%; border-collapse:collapse; }
.toprow td{ vertical-align:middle; }

.logo{
  width:70px;height:70px;
  border:1px solid var(--line);
}
.logo img{ width:70px;height:70px; object-fit:contain; display:block; }

.college{ padding-left:10px; }
.college .name{ font-size:18px; font-weight:800; margin:0; }
.college .sub{ margin:2px 0 0; font-size:11px; color:var(--muted); line-height:1.3; }

.examBox{ text-align:right; padding-left:10px; }
.examBox .title{
  font-size:14px;
  font-weight:800;
  margin:0;
  max-width: 280px;
  word-break: break-word;
}
.examBox .meta{ margin:3px 0 0; font-size:11px; color:var(--muted); line-height:1.35; }

.block{
  margin-top:10px;
  border:1px solid var(--line);
  padding:8px;
}

.block table{ width:100%; border-collapse:collapse; }
.block td, .block th{
  border:1px solid var(--line);
  padding:6px 6px;
  vertical-align:top;
}

.lbl{ font-weight:800; width:18%; }
.val{ width:32%; }

.qwrap{ margin-top:10px; border:1px solid var(--line); padding:8px; }
.qwrap h3{
  margin:0 0 8px;
  font-size:13px;
  font-weight:900;
  border-bottom:1px solid var(--line);
  padding-bottom:6px;
}

.qtable{ width:100%; border-collapse:collapse; font-size:11.5px; }
.qtable th, .qtable td{ border:1px solid var(--line); padding:6px; vertical-align:top; }
.qtable th{ background:var(--head); font-weight:900; font-size:10.5px; text-transform:uppercase; letter-spacing:.3px; }

.w-no{ width:55px; text-align:center; font-weight:900; }
.w-score{ width:90px; text-align:center; }
.w-cmt{ width:260px; }

.form-control{
  width:100%;
  border:1px solid #000 !important;
  border-radius:8px !important;
  height:34px;
  font-size:12px;
  padding:6px 8px;
  box-shadow:none !important;
}
textarea.form-control{
  height:auto !important;
  min-height:60px !important;
}

.footerSign{
  margin-top:10px;
  border-top:2px solid var(--line);
  padding-top:8px;
  font-size:11px;
  color:var(--muted);
}
.signRow{ width:100%; border-collapse:collapse; }
.signRow td{ width:50%; padding-top:18px; vertical-align:bottom; }
.line{ border-top:1px solid var(--line); width:70%; margin-top:26px; }
.right{ text-align:right; }

.btnBar{
  margin-top: 10px;
  display:flex;
  justify-content:flex-end;
  gap:10px;
}
.btn{
  border-radius: 10px !important;
  font-weight: 800 !important;
}
");
?>

<div class="sheet">

  <div class="topbar">
    <table class="toprow">
      <tr>
        <td style="width:80px;">
          <div class="logo">
            <?php if (is_file($logoSrc)): ?>
              <img src="<?= $logoSrc ?>" alt="GIFT">
            <?php endif; ?>
          </div>
        </td>
        <td class="college">
          <p class="name">Gandhi Institute for Technology (Autonomous)</p>
          <p class="sub">Bhubaneswar, Odisha, India<br>Faculty Feedback Assessment Form</p>
        </td>
        <td class="examBox" style="width:280px;">
          <p class="title">Feedback Entry Sheet</p>
          <p class="meta">Printed: <?= Html::encode($printedAt) ?></p>
        </td>
      </tr>
    </table>
  </div>

  <?php $form = ActiveForm::begin(); ?>

  <!-- Header details (Master Table) -->
  <div class="block">
    <table>
      <tr>
        <td class="lbl">Faculty (Employee)</td>
        <td class="val">
          <?= Html::activeTextInput($feedback, 'ff_emp_master_id', ['class'=>'form-control', 'placeholder'=>'Emp Master ID']) ?>
        </td>

        <td class="lbl">Class Date</td>
        <td class="val">
          <?= Html::activeInput('date', $feedback, 'class_date', ['class'=>'form-control']) ?>
        </td>
      </tr>

      <tr>
        <td class="lbl">Start Time</td>
        <td class="val">
          <?= Html::activeInput('time', $feedback, 'class_start_time', ['class'=>'form-control']) ?>
        </td>

        <td class="lbl">End Time</td>
        <td class="val">
          <?= Html::activeInput('time', $feedback, 'class_end_time', ['class'=>'form-control']) ?>
        </td>
      </tr>

      <tr>
        <td class="lbl">Topic Name</td>
        <td class="val">
          <?= Html::activeTextInput($feedback, 'topic_name', ['class'=>'form-control', 'maxlength'=>true]) ?>
        </td>

        <td class="lbl">Lecture No</td>
        <td class="val">
          <?= Html::activeInput('number', $feedback, 'lecture_no', ['class'=>'form-control', 'min'=>1]) ?>
        </td>
      </tr>

      <tr>
        <td class="lbl">Semester</td>
        <td class="val">
          <?= Html::activeDropDownList($feedback, 'ff_semestar', [
              1=>'1',2=>'2',3=>'3',4=>'4',5=>'5',6=>'6',7=>'7',8=>'8'
          ], ['class'=>'form-control', 'prompt'=>'Select']) ?>
        </td>

        <td class="lbl">Strength</td>
        <td class="val">
          <?= Html::activeInput('number', $feedback, 'class_strength', ['class'=>'form-control', 'min'=>0]) ?>
        </td>
      </tr>

      <tr>
        <td class="lbl">Batch ID</td>
        <td class="val">
          <?= Html::activeTextInput($feedback, 'ff_batch_id', ['class'=>'form-control']) ?>
        </td>

        <td class="lbl">Section ID</td>
        <td class="val">
          <?= Html::activeTextInput($feedback, 'ff_section_id', ['class'=>'form-control']) ?>
        </td>
      </tr>

      <tr>
        <td class="lbl">House ID</td>
        <td class="val">
          <?= Html::activeTextInput($feedback, 'ff_house_id', ['class'=>'form-control']) ?>
        </td>

        <td class="lbl">Lecture Plan</td>
        <td class="val">
          <?= Html::activeDropDownList($feedback, 'is_lecture_plan', [
              0=>'Matched', 1=>'Not Matched'
          ], ['class'=>'form-control']) ?>
        </td>
      </tr>

      <tr>
        <td class="lbl">Interruptions</td>
        <td class="val">
          <?= Html::activeInput('number', $feedback, 'no_of_interuption', ['class'=>'form-control', 'min'=>0]) ?>
        </td>

        <td class="lbl">First Row</td>
        <td class="val">
          <?= Html::activeDropDownList($feedback, 'is_first_row_occupied', [
              0=>'Yes', 1=>'No'
          ], ['class'=>'form-control']) ?>
        </td>
      </tr>

      <tr>
        <td class="lbl">Any Suggestion</td>
        <td colspan="3">
          <?= Html::activeTextarea($feedback, 'any_suggestion', ['class'=>'form-control', 'rows'=>3]) ?>
        </td>
      </tr>
    </table>
  </div>

  <!-- Questions Section (Detail Table) -->
  <div class="qwrap">
    <h3>Evaluation Questions</h3>

    <table class="qtable">
      <thead>
        <tr>
          <th class="w-no">Q.No</th>
          <th>Question</th>
          <th style="width:140px;">Heading</th>
          <th class="w-score">Score</th>
          <th class="w-cmt">Assessor Comment</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; foreach ($questions as $q): ?>
          <tr>
            <td class="w-no"><?= $i++ ?></td>
            <td>
              <strong><?= Html::encode($q->primary_heading) ?></strong><br>
              <span style="color:#333;">
                <?= Html::encode($q->secondary_heading ?? '') ?>
              </span>

              <?php
                // optional: show your comment guide lines
                $guides = array_filter([
                  $q->comment_one,
                  $q->comment_two,
                  $q->comment_three,
                  $q->comment_four,
                  $q->comment_five,
                ]);
                if (!empty($guides)):
              ?>
                <div style="margin-top:6px; font-size:11px; color:#333;">
                  <strong>Guidelines:</strong>
                  <ul style="margin:4px 0 0 18px; padding:0;">
                    <?php foreach ($guides as $g): ?>
                      <li><?= Html::encode($g) ?></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>
            </td>

            <td style="text-align:center;">
              Render: <?= (int)$q->render_at ?><br>
              Status: <?= ((int)$q->is_status === 0) ? 'Active' : 'Inactive' ?>
            </td>

            <td class="w-score">
              <?= Html::input('number', "FfFeedbackAnswers[{$q->question_id}][score]", 0, [
                  'class'=>'form-control',
                  'min'=>0,
                  'max'=>5, // set max as per your rule
              ]) ?>
              <div style="font-size:10px;color:#333;margin-top:4px;">Max: 5</div>
            </td>

            <td class="w-cmt">
              <?= Html::textarea("FfFeedbackAnswers[{$q->question_id}][assessor_comment]", '', [
                  'class'=>'form-control',
                  'rows'=>3,
                  'placeholder'=>'Write short comment...',
              ]) ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="footerSign">
    <table class="signRow">
      <tr>
        <td>
          Verified By
          <div class="line"></div>
          Signature / Seal
        </td>
        <td class="right">
          Examiner
          <div class="line" style="margin-left:auto;"></div>
          Signature
        </td>
      </tr>
    </table>

    <div class="btnBar">
      <?= Html::a('Cancel', ['index'], ['class'=>'btn btn-default']) ?>
      <?= Html::submitButton('Save Assessment', ['class'=>'btn btn-primary']) ?>
    </div>
  </div>

  <?php ActiveForm::end(); ?>

</div>