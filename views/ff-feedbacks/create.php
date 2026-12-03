<?php
use yii\helpers\Html;
use kartik\select2\Select2;
/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfFeedbacks $model */
/** @var app\modules\academics\models\FfQuestions[] $questions */

$this->title = 'GIFT Instructor/Faculty Development Feedback Form';
$this->params['breadcrumbs'][] = ['label' => 'Faculty Feedback', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$rubricUrl = \yii\helpers\Url::to(['get-rubric-comment']);
$csrfParam = \Yii::$app->request->csrfParam;
$csrfToken = \Yii::$app->request->csrfToken;
$logoFile = Yii::getAlias('@webroot') . '/internship/gift_logo.jpg';
$logoUrl  = Yii::getAlias('@web') . '/internship/gift_logo.jpg';
$this->registerCss(<<<CSS
:root{
  --bg:#f6f8ff;
  --card:#ffffff;
  --ink:#0f172a;
  --muted:#5b6b86;
  --line:rgba(15,23,42,.20);
  --line2:rgba(15,23,42,.12);
  --primary:#3b82f6;
  --primary2:#60a5fa;
  --soft:#eef4ff;
  --soft2:#f7fbff;
  --radius:16px;
  --shadow:0 18px 40px rgba(15,23,42,.08);
}

body{
  background:var(--bg);
  font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
  color:var(--ink);
}

.ff-wrap{ padding:10px 0 24px; }
.ff-sheet{
  background:var(--card);
  border:1px solid var(--line);
  border-radius:var(--radius);
  box-shadow:var(--shadow);
  overflow:hidden;
}

/* ===== Header ===== */
.ff-topbar{
  padding:12px 14px;
  background:linear-gradient(135deg, rgba(59,130,246,.14), rgba(96,165,250,.08));
  border-bottom:1px solid var(--line2);
}
.ff-toprow{ width:100%; border-collapse:collapse; }
.ff-toprow td{ vertical-align:middle; }

.ff-logo{
  width:72px;height:72px;
  border:1px solid var(--line);
  background:#fff;
  border-radius:12px;
  overflow:hidden;
  display:flex;
  align-items:center;
  justify-content:center;
}
.ff-logo img{
  width:100%;
  height:100%;
  object-fit:contain;
  display:block;
}

.ff-college{ padding-left:12px; }
.ff-college .name{ margin:0; font-size:18px; font-weight:900; letter-spacing:.2px; }
.ff-college .sub{ margin:3px 0 0; font-size:12px; color:var(--muted); line-height:1.35; font-weight:600; }

.ff-box{ text-align:right; }
.ff-box .title{ margin:0; font-size:14px; font-weight:900; line-height:1.2; }
.ff-box .meta{ margin:4px 0 0; font-size:11px; color:var(--muted); font-weight:700; }

/* ===== Cards ===== */
.ff-section{
  margin:12px 14px;
  border:1px solid var(--line2);
  border-radius:14px;
  overflow:hidden;
  background:#fff;
}
.ff-section .hd{
  padding:10px 12px;
  background:linear-gradient(180deg, rgba(255,255,255,.92), rgba(238,244,255,.92));
  border-bottom:1px solid var(--line2);
  font-weight:900;
  font-size:13px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:10px;
}
.ff-section .bd{ padding:12px; }

/* ===== Labels / Help ===== */
.control-label{ font-weight:900; font-size:12.5px; color:#0b1220; margin-bottom:6px; }
.help-block{ font-size:12px; color:var(--muted); }

/* Remove extra spacing differences between input and select2 */
.form-group{ margin-bottom: 12px !important; }
.form-group .help-block{ margin:4px 0 0 !important; }
/* ===== Premium Progress Summary ===== */
.ff-progress-card{
  margin-top:14px;
  border:1px solid var(--line2);
  border-radius:18px;
  padding:14px 14px 12px;
  background:linear-gradient(180deg,#ffffff, #f7fbff);
  box-shadow:0 16px 36px rgba(15,23,42,.08);
}

.ff-progress-top{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap:12px;
}

.ff-progress-title{
  font-weight:900;
  font-size:14px;
  display:flex;
  align-items:center;
  gap:8px;
}

.ff-progress-sub{
  margin-top:4px;
  color:var(--muted);
  font-size:12px;
  font-weight:700;
  display:flex;
  align-items:center;
  gap:8px;
  flex-wrap:wrap;
}
.ff-progress-sub .dot{ opacity:.6; }

.ff-progress-right{
  text-align:right;
  display:flex;
  flex-direction:column;
  align-items:flex-end;
  gap:8px;
}

.ff-percent{
  font-size:24px;
  font-weight:900;
  line-height:1;
  color:var(--ink);
}

.ff-badge{
  padding:6px 10px;
  border-radius:999px;
  font-size:12px;
  font-weight:900;
  border:1px solid rgba(15,23,42,.12);
  background:#fff;
}

/* Progress bar */
.ff-bar{
  margin-top:12px;
  height:12px;
  border-radius:999px;
  background:rgba(15,23,42,.08);
  overflow:hidden;
  position:relative;
}
.ff-bar-fill{
  height:100%;
  width:0%;
  border-radius:999px;
  transition:width .25s ease;
  background:linear-gradient(135deg,#dc2626,#fb7185); /* default */
}

.ff-bar-foot{
  margin-top:8px;
  display:flex;
  justify-content:space-between;
  font-size:11px;
  font-weight:800;
  color:var(--muted);
}

/* Rating color states */
.ff-progress-card.rate-excellent .ff-bar-fill{ background:linear-gradient(135deg,#16a34a,#4ade80); }
.ff-progress-card.rate-verygood  .ff-bar-fill{ background:linear-gradient(135deg,#2563eb,#60a5fa); }
.ff-progress-card.rate-average   .ff-bar-fill{ background:linear-gradient(135deg,#f59e0b,#fbbf24); }
.ff-progress-card.rate-poor      .ff-bar-fill{ background:linear-gradient(135deg,#dc2626,#fb7185); }

.ff-progress-card.rate-excellent .ff-badge{ color:#166534; background:rgba(34,197,94,.12); border-color:rgba(34,197,94,.28); }
.ff-progress-card.rate-verygood  .ff-badge{ color:#1d4ed8; background:rgba(59,130,246,.12); border-color:rgba(59,130,246,.28); }
.ff-progress-card.rate-average   .ff-badge{ color:#b45309; background:rgba(245,158,11,.14); border-color:rgba(245,158,11,.28); }
.ff-progress-card.rate-poor      .ff-badge{ color:#b91c1c; background:rgba(239,68,68,.12); border-color:rgba(239,68,68,.28); }

/* ===== Inputs ===== */
.form-control{
  height:40px !important;
  border-radius:12px !important;
  border:1px solid var(--line) !important;
  box-shadow:none !important;
  background:#fff !important;
  font-size:13px !important;
  padding:8px 10px !important;
  color:var(--ink) !important;
  transition:border .15s ease, background .15s ease;
}
textarea.form-control{ height:auto !important; min-height:72px !important; resize:vertical; }
.form-control:focus{
  border:2px solid rgba(59,130,246,.65) !important;
  box-shadow:0 0 0 3px rgba(59,130,246,.12) !important;
  outline:none !important;
}

/* ============================
   SELECT2: EXACT INPUT LOOK
   ============================ */

/* Container must be full width and align like input */
.form-group .select2-container{
  width:100% !important;
  display:block !important;
  margin:0 !important;
}

/* The selection box = same as .form-control */
.form-group .select2-container--default .select2-selection--single{
  height:40px !important;
  min-height:40px !important;
  border-radius:12px !important;
  border:1px solid var(--line) !important;
  background:#fff !important;
  box-shadow:none !important;
  padding:0 !important;
  display:flex !important;
  align-items:center !important;
  box-sizing:border-box !important;
}

/* Text/placeholder = same font & vertical alignment */
.form-group .select2-container--default .select2-selection--single .select2-selection__rendered{
  line-height:40px !important;
  padding:0 42px 0 10px !important; /* same left as input, right for arrow/clear */
  font-size:13px !important;
  font-weight:600 !important;
  color:var(--ink) !important;
  width:100% !important;
  box-sizing:border-box !important;
}
.form-group .select2-container--default .select2-selection--single .select2-selection__placeholder{
  color:rgba(91,107,134,.85) !important;
  font-weight:600 !important;
}

/* Arrow: perfectly centered */
.form-group .select2-container--default .select2-selection--single .select2-selection__arrow{
  height:40px !important;
  top:0 !important;
  right:10px !important;
  width:26px !important;
  display:flex !important;
  align-items:center !important;
  justify-content:center !important;
}

/* Clear (x) aligned like input */
.form-group .select2-container--default .select2-selection--single .select2-selection__clear{
  height:40px !important;
  line-height:40px !important;
  margin-right:36px !important;
}

/* Focus exactly like input focus */
.form-group .select2-container--default.select2-container--focus .select2-selection--single,
.form-group .select2-container--default.select2-container--open .select2-selection--single{
  border:2px solid rgba(59,130,246,.65) !important;
  box-shadow:0 0 0 3px rgba(59,130,246,.12) !important;
}

/* Dropdown */
.select2-dropdown{
  border:1px solid var(--line) !important;
  border-radius:12px !important;
  overflow:hidden !important;
  box-shadow:0 14px 30px rgba(15,23,42,.10) !important;
}

/* Search input inside dropdown should look like input */
.select2-search--dropdown .select2-search__field{
  height:40px !important;
  border-radius:12px !important;
  border:1px solid var(--line) !important;
  padding:8px 10px !important;
  font-size:13px !important;
  box-shadow:none !important;
}

/* Option styles */
.select2-container--default .select2-results__option{
  font-size:13px !important;
  padding:10px 12px !important;
}
.select2-container--default .select2-results__option--highlighted[aria-selected]{
  background:rgba(59,130,246,.14) !important;
  color:var(--ink) !important;
}
.select2-container--default .select2-results__group{
  font-weight:900 !important;
  padding:10px 12px !important;
  background:var(--soft2) !important;
  border-top:1px solid var(--line2) !important;
}

/* ===== Grids ===== */
.ff-grid{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
@media(max-width:900px){ .ff-grid{ grid-template-columns:1fr; } }

.ff-grid4{ display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; }
@media(max-width:1200px){ .ff-grid4{ grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:700px){ .ff-grid4{ grid-template-columns:1fr; } }

.ff-grid5{ display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:12px; margin-top:12px; }
@media(max-width:1400px){ .ff-grid5{ grid-template-columns:repeat(3,minmax(0,1fr)); } }
@media(max-width:900px){ .ff-grid5{ grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:700px){ .ff-grid5{ grid-template-columns:1fr; } }

.ff-span2{ grid-column:span 2; }
@media(max-width:900px){ .ff-span2{ grid-column:span 1; } }

/* ===== Table ===== */
.ff-table{ width:100%; border-collapse:collapse; font-size:12px; }
.ff-table th,.ff-table td{ border:1px solid var(--line); padding:8px; vertical-align:top; }
.ff-table th{
  background:linear-gradient(180deg,#f2f7ff,#ecf4ff);
  font-weight:900;
  font-size:11px;
  letter-spacing:.3px;
  text-transform:uppercase;
}
.ff-cmt-text{
  display:block;
  font-size:13px;
  color:#0f172a;
  font-weight:600;
  min-height:22px;
}
.ff-qno{ width:50px; text-align:center; font-weight:900; }
.ff-qtext{ width:45%; }
.ff-score{ width:130px; }
.ff-qhead{ font-weight:900; margin-bottom:4px; }
.ff-qsub{ color:var(--muted); font-weight:600; font-size:11.5px; line-height:1.35; }
.ff-comments{
  margin-top:8px;
  border-top:1.5px dashed #7c8aa5; /* strong visible dotted divider */
  padding-top:6px;
  color:var(--muted);
  font-size:11.5px;
  line-height:1.45;
}

/* ===== Footer Buttons ===== */
.ff-footer{
  padding:12px 14px 16px;
  border-top:1px solid var(--line2);
  background:linear-gradient(180deg, rgba(255,255,255,.6), rgba(238,244,255,.85));
  display:flex;
  justify-content:flex-end;
  gap:10px;
}
.btn-ff{
  border-radius:14px !important;
  font-weight:900 !important;
  padding:10px 16px !important;
  border:1px solid rgba(15,23,42,.16) !important;
}
.btn-ff.btn-primary{
  background:linear-gradient(135deg, var(--primary), var(--primary2)) !important;
  border:none !important;
}
.btn-ff.btn-primary:hover{ filter:brightness(.98); }
/* ===== FORCE Select2 (Bootstrap theme) to look EXACTLY like .form-control ===== */
.ff-section .select2-container--bootstrap .select2-selection{
  height: 40px !important;
  min-height: 40px !important;
  border-radius: 12px !important;
  border: 1px solid var(--line) !important;
  background: #fff !important;
  box-shadow: none !important;
  padding: 0 !important;
  display: flex !important;
  align-items: center !important;
}

.ff-section .select2-container--bootstrap .select2-selection__rendered{
  padding: 0 42px 0 10px !important;  /* same as input padding */
  line-height: 40px !important;
  font-size: 13px !important;
  font-weight: 600 !important;
  color: var(--ink) !important;
}

.ff-section .select2-container--bootstrap .select2-selection__placeholder{
  color: rgba(91,107,134,.85) !important;
  font-weight: 600 !important;
}

.ff-section .select2-container--bootstrap .select2-selection__arrow{
  height: 40px !important;
  right: 10px !important;
  width: 26px !important;
  top: 0 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
}

.ff-section .select2-container--bootstrap.select2-container--focus .select2-selection,
.ff-section .select2-container--bootstrap.select2-container--open .select2-selection{
  border: 2px solid rgba(59,130,246,.65) !important;
  box-shadow: 0 0 0 3px rgba(59,130,246,.12) !important;
}
.select2-selection__clear{
    display:none !important;
}
CSS);
?>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="ff-wrap">
  <div class="ff-sheet">

<div class="ff-topbar">
  <table class="ff-toprow">
    <tr>
      <td style="width:86px;">
        <div class="ff-logo">
          <?php if (file_exists($logoFile)): ?>
            <img src="<?= $logoUrl ?>" alt="GIFT Logo" style="width:70px;height:70px;object-fit:contain;">
          <?php endif; ?>
        </div>
      </td>

          <td class="ff-college">
            <p class="name">Gandhi Institute for Technology (Autonomous)</p>
            <p class="sub">
              Bhubaneswar, Odisha, India<br>
            Faculty Development Feedback Form
            </p>
          </td>

          <td class="ff-box" style="width:280px;">
            <p class="title"><?= Html::encode($this->title) ?></p>
          
          </td>
        </tr>
      </table>
    </div>

    <?php $form = \yii\widgets\ActiveForm::begin(['id' => 'ff-form']); ?>

 
<div class="ff-section">
  <div class="hd">
    <span><i class="fa fa-clipboard-list"></i> Class Details</span>
    <span style="color:#5b6b86; font-weight:800; font-size:12px;">Fields marked * are required</span>
  </div>

  <div class="bd">

  <!-- ROW 1 : 4 columns -->
  <div class="ff-grid4">

    <?= $form->field($model, 'ff_emp_master_id')->widget(Select2::class, [
        'data' => $groupedEmployees,
             
        'options' => ['placeholder' => 'Search Faculty by name / department...'],
        'pluginOptions' => ['allowClear' => true, 'width' => '100%'],
    ])->label('Faculty Name') ?>

    <?= $form->field($model, 'ff_batch_id')->widget(Select2::class, [
        'data' => $batchList,
        
        'options' => ['placeholder' => 'Select Batch...'],
        'pluginOptions' => ['allowClear' => true, 'width' => '100%'],
    ])->label('Batch') ?>

    <?= $form->field($model, 'sec_house_select')->widget(Select2::class, [
        'data' => $secHouseData,
        
        'options' => ['placeholder' => 'Select Section or House...'],
        'pluginOptions' => ['allowClear' => true, 'width' => '100%'],
    ])->label('Section / House') ?>

<?= $form->field($model, 'ff_semestar')->widget(Select2::class, [
    'data' => [
        1 => 'Semester 1',
        2 => 'Semester 2',
        3 => 'Semester 3',
        4 => 'Semester 4',
        5 => 'Semester 5',
        6 => 'Semester 6',
        7 => 'Semester 7',
        8 => 'Semester 8',
    ],
      
    'options' => [
        'placeholder' => 'Select Semester...',
    ],
    'pluginOptions' => [
        'allowClear' => true,
        'width' => '100%',
    ],
])->label('Semester') ?>

  </div>

  <!-- ROW 2 : 5 columns -->
  <div class="ff-grid5">

    <?= $form->field($model, 'class_date')->input('date')->label('Class Date') ?>

    <?= $form->field($model, 'class_start_time')->input('time')->label('Start Time') ?>

    <?= $form->field($model, 'class_end_time')->input('time')->label('End Time') ?>

    <?= $form->field($model, 'lecture_no')->textInput([
        'type' => 'number', 'min' => 1, 'placeholder' => 'Lecture No'
    ])->label('Lecture Number') ?>

    <?= $form->field($model, 'class_strength')->textInput([
        'type' => 'number', 'min' => 0, 'placeholder' => 'Total students'
    ])->label('Class Strength') ?>

  </div>
</div>
</div>
<div class="ff-section">
  <div class="hd">
    <span><i class="fa fa-info-circle"></i> Lecture & Evaluation Details</span>
    <span style="color:#5b6b86; font-weight:800; font-size:12px;">Additional details</span>
  </div>

  <div class="bd">
    <div class="ff-grid">

      <?= $form->field($model, 'topic_name')
          ->textInput([
              'maxlength' => true,
              'placeholder' => 'Enter lecture topic / unit name'
          ])
          ->label('Lecture Name / Topic') ?>

      <?= $form->field($model, 'is_lecture_plan')
          ->dropDownList([
              0 => 'Yes - Lecture taught matches with the lecture plan uploaded in CMS',
              1 => 'No - Lecture does not match the lecture plan uploaded in CMS',
          ], ['prompt' => 'Select'])
          ->label('Lecture Taught Matches With Lecture Plan (CMS)') ?>

      <?= $form->field($model, 'no_of_interuption')
          ->textInput([
              'type' => 'number',
              'min' => 0,
              'placeholder' => 'Example: 2'
          ])
          ->label('Number of Interruptions From Outside During Class')
          ->hint('Example: student coming late, student leaving class in between, outsiders entering class, etc.') ?>

      <?= $form->field($model, 'is_first_row_occupied')
          ->dropDownList([
              0 => 'Yes',
              1 => 'No',
          ], ['prompt' => 'Select'])
          ->label('The Students Have Occupied First Rows in the Class') ?>

  
    </div>
  </div>
</div>
    <!-- QUESTIONS FOR EVALUATION -->
 <div class="ff-section">
<div class="hd">
  <span><i class="fa fa-tasks"></i> Questions for Evaluation</span>

  <span style="color:#5b6b86; font-weight:800; font-size:12px; text-align:right;">
    Kindly mention the score in the box on the scale of <b>5 to 1</b>
    <span style="font-weight:600;">(5 = Highest, 1 = Lowest)</span>
  </span>
</div>

  <div class="bd" style="padding-top:10px;">
    <table class="ff-table">
      <thead>
        <tr>
          <th class="ff-qno">Q.No</th>
          <th class="ff-qtext">Question</th>
          <th class="ff-score">Score</th>
          <th class="ff-cmt">Assessor Comment</th>
        </tr>
      </thead>

      <tbody>
      <?php $i=1; foreach ($questions as $q): ?>
        <?php
$scoreComments = [
  '1' => trim((string)($q->comment_one ?? '')),
  '2' => trim((string)($q->comment_two ?? '')),
  '3' => trim((string)($q->comment_three ?? '')),
  '4' => trim((string)($q->comment_four ?? '')),
  '5' => trim((string)($q->comment_five ?? '')),
];
          // show numbered comments only if not empty
          $hasAny = false;
          foreach ($scoreComments as $vv) {
            if ($vv !== '') { $hasAny = true; break; }
          }
        ?>

        <tr>
          <td class="ff-qno"><?= $i++ ?></td>

          <td class="ff-qtext">
            <div class="ff-qhead"><?= Html::encode($q->primary_heading) ?></div>

            <?php if (!empty($q->secondary_heading)): ?>
              <div class="ff-qsub"><?= Html::encode($q->secondary_heading) ?></div>
            <?php endif; ?>

            <?php if ($hasAny): ?>
              <div class="ff-comments">
                <?php foreach ($scoreComments as $k => $c): ?>
                  <?php if ($c !== ''): ?>
                    <div><b><?= $k ?>.</b> <?= Html::encode($c) ?></div>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </td>

          <td class="ff-score">
            <?= Html::dropDownList(
                  "answers[{$q->question_id}][score]",
                  null,
                  [
                    '' => 'Select',
                    1 => '1',
                    2 => '2',
                    3 => '3',
                    4 => '4',
                    5 => '5',
                  ],
                  [
                    'data-qid' => $q->question_id,
                   'class' => 'form-control ff-score-dd',
'data-comments' => htmlspecialchars(json_encode($scoreComments, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'),
                  ]
            ) ?>
          </td>

<td class="ff-cmt">
  <span class="ff-cmt-text"></span>

  <?= Html::hiddenInput(
      "answers[{$q->question_id}][assessor_comment]",
      '',
      ['class' => 'ff-cmt-hidden']
  ) ?>
</td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="ff-section">
  <div class="hd">
    <span><i class="fa fa-comment-dots"></i> Overall Suggestion</span>
    <span style="color:#5b6b86; font-weight:800; font-size:12px;">
      Optional remarks from assessor
    </span>
  </div>

  <div class="bd">
    <?= $form->field($model, 'any_suggestion')
        ->textarea([
          'rows' => 4,
          'placeholder' => 'Write any suggestion or remarks about the lecture, teaching quality, classroom environment, student engagement etc.'
        ])
        ->label('Any Suggestion / Remarks') ?>
  </div>
</div>
<div class="ff-progress-card" id="ffProgressCard">
  <div class="ff-progress-top">
    <div class="ff-progress-left">
      <div class="ff-progress-title">
        <i class="fa fa-chart-line"></i> Evaluation Summary
      </div>
      <div class="ff-progress-sub">
        <span><b>Obtained Marks:</b> <span id="ffObtainedScore">0</span></span>
        <span class="dot">•</span>
        <span><b>FullMarks:</b> <span id="ffFullScore">0</span></span>
      </div>
    </div>

    <div class="ff-progress-right">
      <div class="ff-percent" id="ffPercentageText">0%</div>
      <div class="ff-badge" id="ffRating">--</div>
    </div>
  </div>

  <div class="ff-bar">
    <div class="ff-bar-fill" id="ffBarFill" style="width:0%"></div>
  </div>

  <div class="ff-bar-foot">
    <span>0%</span>
    <span>100%</span>
  </div>
</div>

</div>
    <!-- FOOTER BUTTONS -->
    <div class="ff-footer">
      <?= Html::a('<i class="fa fa-arrow-left"></i> Back', ['index'], ['class' => 'btn btn-default btn-ff']) ?>
     <?= Html::submitButton('<i class="fa fa-save"></i> Save Feedback', [
    'class' => 'btn btn-primary btn-ff',
    'id' => 'submitBtn'
]) ?>
    </div>

    <?php \yii\widgets\ActiveForm::end(); ?>

  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

  const rubricUrl  = "<?= $rubricUrl ?>";
  const csrfParam  = "<?= $csrfParam ?>";
  const csrfToken  = "<?= $csrfToken ?>";

  // cache: qid|score => comment
  const cache = {};

  async function fetchRubric(qid, score) {
    const key = qid + '|' + score;
    if (cache[key] !== undefined) return cache[key];

    const formData = new URLSearchParams();
    formData.append('question_id', qid);
    formData.append('score', score);
    formData.append(csrfParam, csrfToken);

    const res = await fetch(rubricUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body: formData.toString()
    });

    const json = await res.json();
    const comment = (json && json.success) ? String(json.comment || '') : '';
    cache[key] = comment;
    return comment;
  }

  document.querySelectorAll('.ff-score-dd').forEach(function(dropdown){

    async function fill() {
      const row = dropdown.closest('tr');
      if (!row) return;

      // visible span + hidden input
      const textEl   = row.querySelector('.ff-cmt-text');
      const hiddenEl = row.querySelector('.ff-cmt-hidden');

      if (!textEl || !hiddenEl) return;

      const qid = dropdown.getAttribute('data-qid');
      const score = String(dropdown.value || '');

      if (!qid || !score) {
        textEl.textContent = '';
        hiddenEl.value = '';
        return;
      }

      textEl.textContent = 'Loading...';
      hiddenEl.value = '';

      try {
        const comment = await fetchRubric(qid, score);
        textEl.textContent = comment;
        hiddenEl.value = comment;
      } catch (e) {
        console.error(e);
        textEl.textContent = '';
        hiddenEl.value = '';
      }
    }

    dropdown.addEventListener('change', fill);

    // run on load also (edit mode / preselected)
    fill();
  });

});
</script>
<script>
(function () {

  function calc() {
    const dds = document.querySelectorAll('.ff-score-dd');
    const totalQ = dds.length;
    const full = totalQ * 5;

    let obtained = 0;
    dds.forEach(dd => {
      const n = parseInt(dd.value, 10);
      if (!isNaN(n)) obtained += n;
    });

    const pct = full > 0 ? (obtained / full) * 100 : 0;
    const pctTxt = pct.toFixed(2) + '%';

    // update text
    const fullEl = document.getElementById('ffFullScore');
    const obtEl  = document.getElementById('ffObtainedScore');
    const pctEl  = document.getElementById('ffPercentageText');
    const fillEl = document.getElementById('ffBarFill');
    const ratEl  = document.getElementById('ffRating');
    const card   = document.getElementById('ffProgressCard');

    if (fullEl) fullEl.textContent = String(full);
    if (obtEl)  obtEl.textContent  = String(obtained);
    if (pctEl)  pctEl.textContent  = pctTxt;
    if (fillEl) fillEl.style.width = Math.max(0, Math.min(100, pct)) + '%';

    // rating
    let rating = 'Poor', cls = 'rate-poor';
    if (pct >= 90) { rating = 'Excellent'; cls = 'rate-excellent'; }
    else if (pct >= 75) { rating = 'Very Good'; cls = 'rate-verygood'; }
    else if (pct >= 60) { rating = 'Average'; cls = 'rate-average'; }

    if (ratEl) ratEl.textContent = rating;

    if (card) {
      card.classList.remove('rate-excellent','rate-verygood','rate-average','rate-poor');
      card.classList.add(cls);
    }
  }

  // event delegation
  document.addEventListener('change', function (e) {
    if (e.target && e.target.classList && e.target.classList.contains('ff-score-dd')) {
      calc();
    }
  });

  document.addEventListener('DOMContentLoaded', function(){
    calc();
    setTimeout(calc, 300);
  });

})();
</script>
<script>
document.getElementById('ff-form').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');

    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
    }
});
</script>