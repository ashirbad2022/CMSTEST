<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfFeedbacks $model */
/** @var array $answers */
/** @var string $evaluatedBy */

$this->title = 'GIFT Instructor/Faculty Development Feedback Form (View)';
$this->params['breadcrumbs'][] = ['label' => 'Faculty Feedback', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$logoFile = Yii::getAlias('@webroot') . '/internship/gift_logo.jpg';
$logoUrl  = Yii::getAlias('@web') . '/internship/gift_logo.jpg';

$full = (int)($model->full_score ?? 0);
$obt  = (int)($model->obtained_score ?? 0);
$pct  = $full > 0 ? round(($obt / $full) * 100, 2) : 0;

$this->registerCss(<<<CSS
/* (Keep your SAME create CSS here) */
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
body{ background:var(--bg); font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; color:var(--ink); }
.ff-wrap{ padding:10px 0 24px; }
.ff-sheet{ background:var(--card); border:1px solid var(--line); border-radius:var(--radius); box-shadow:var(--shadow); overflow:hidden; }

.ff-topbar{ padding:12px 14px; background:linear-gradient(135deg, rgba(59,130,246,.14), rgba(96,165,250,.08)); border-bottom:1px solid var(--line2); }
.ff-toprow{ width:100%; border-collapse:collapse; }
.ff-toprow td{ vertical-align:middle; }
.ff-logo{ width:72px;height:72px; border:1px solid var(--line); background:#fff; border-radius:12px; overflow:hidden; display:flex; align-items:center; justify-content:center; }
.ff-logo img{ width:100%; height:100%; object-fit:contain; display:block; }

.ff-college{ padding-left:12px; }
.ff-college .name{ margin:0; font-size:18px; font-weight:900; letter-spacing:.2px; }
.ff-college .sub{ margin:3px 0 0; font-size:12px; color:var(--muted); line-height:1.35; font-weight:600; }

.ff-box{ text-align:right; }
.ff-box .title{ margin:0; font-size:14px; font-weight:900; line-height:1.2; }
.ff-box .meta{ margin:4px 0 0; font-size:11px; color:var(--muted); font-weight:800; }

.ff-section{ margin:12px 14px; border:1px solid var(--line2); border-radius:14px; overflow:hidden; background:#fff; }
.ff-section .hd{ padding:10px 12px; background:linear-gradient(180deg, rgba(255,255,255,.92), rgba(238,244,255,.92)); border-bottom:1px solid var(--line2); font-weight:900; font-size:13px; display:flex; align-items:center; justify-content:space-between; gap:10px; }
.ff-section .bd{ padding:12px; }

.ff-grid{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
@media(max-width:900px){ .ff-grid{ grid-template-columns:1fr; } }

.ff-grid4{ display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; }
@media(max-width:1200px){ .ff-grid4{ grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:700px){ .ff-grid4{ grid-template-columns:1fr; } }

.ff-grid5{ display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:12px; margin-top:12px; }
@media(max-width:1400px){ .ff-grid5{ grid-template-columns:repeat(3,minmax(0,1fr)); } }
@media(max-width:900px){ .ff-grid5{ grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:700px){ .ff-grid5{ grid-template-columns:1fr; } }

.ff-field{
  border:1px solid var(--line);
  border-radius:12px;
  padding:10px 10px;
  background:#fff;
}
.ff-field .lbl{ font-size:12px; font-weight:900; color:#0b1220; margin-bottom:6px; }
.ff-field .val{
  min-height:18px;
  font-size:13px;
  font-weight:700;
  color:var(--ink);
  padding:8px 10px;
  border:1px solid var(--line2);
  border-radius:10px;
  background:linear-gradient(180deg,#fff,#fbfdff);
}

.ff-table{ width:100%; border-collapse:collapse; font-size:12px; }
.ff-table th,.ff-table td{ border:1px solid var(--line); padding:8px; vertical-align:top; }
.ff-table th{
  background:linear-gradient(180deg,#f2f7ff,#ecf4ff);
  font-weight:900;
  font-size:11px;
  letter-spacing:.3px;
  text-transform:uppercase;
}
.ff-qno{ width:50px; text-align:center; font-weight:900; }
.ff-qtext{ width:45%; }
.ff-score{ width:90px; text-align:center; font-weight:900; }
.ff-cmt{ width:30%; }

.ff-qhead{ font-weight:900; margin-bottom:4px; }
.ff-qsub{ color:var(--muted); font-weight:600; font-size:11.5px; line-height:1.35; }

.ff-comments{
  margin-top:8px;
  border-top:1.5px dashed #7c8aa5;
  padding-top:6px;
  color:var(--muted);
  font-size:11.5px;
  line-height:1.45;
}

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
/* ===== Report style rows (premium) ===== */
.ff-report{
  border:1px solid var(--line2);
  border-radius:14px;
  background:linear-gradient(180deg,#ffffff,#f8fbff);
  box-shadow:0 10px 24px rgba(15,23,42,.06);
  padding:10px 12px;
}

.ff-report-grid{
  display:grid;
  grid-template-columns:repeat(3, minmax(0,1fr));
  gap:10px 16px;
}
@media(max-width:1100px){ .ff-report-grid{ grid-template-columns:repeat(2,1fr);} }
@media(max-width:700px){ .ff-report-grid{ grid-template-columns:1fr;} }

.ff-item{
  display:flex;
  gap:10px;
  align-items:flex-start;
  padding:8px 10px;
  border-radius:12px;
  background:rgba(59,130,246,.05);
  border:1px solid rgba(59,130,246,.12);
}

.ff-item .k{
  min-width:130px;
  font-size:12px;
  font-weight:900;
  letter-spacing:.25px;
  text-transform:uppercase;
  color:#1e293b;
  opacity:.85;
}

.ff-item .v{
  font-size:13.5px;
  font-weight:800;
  color:var(--ink);
  line-height:1.35;
  word-break:break-word;
}

/* small pill for Yes/No */
.ff-pill{
  display:inline-block;
  padding:4px 10px;
  border-radius:999px;
  font-size:12px;
  font-weight:900;
  border:1px solid rgba(15,23,42,.12);
  background:#fff;
}
/* ===== Scoped Yes/No tick boxes (ONLY inside .ff-ynwrap) ===== */
.ff-ynwrap{
  border:1px solid var(--line2);
  border-radius:14px;
  background:linear-gradient(180deg,#fff,#f8fbff);
  padding:12px;
}

/* each line */
.ff-ynwrap .yn-line{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:16px;
  padding:10px 10px;
  border-radius:12px;
  border:1px dashed rgba(15,23,42,.14);
  background:rgba(59,130,246,.04);
  margin-bottom:10px;
}
.ff-ynwrap .yn-line:last-child{ margin-bottom:0; }

/* left side */
.ff-ynwrap .yn-left{
  display:flex;
  align-items:center;
  gap:10px;
  flex:1;
  min-width:0;
}
.ff-ynwrap .yn-bullet{
  width:22px; height:22px; flex:0 0 22px;
  border-radius:999px;
  background:rgba(59,130,246,.12);
  border:1px solid rgba(59,130,246,.22);
  display:flex; align-items:center; justify-content:center;
  font-weight:900; color:#2563eb; font-size:12px;
}
.ff-ynwrap .yn-text{
  font-size:13.5px;
  font-weight:800;
  color:var(--ink);
  line-height:1.4;
  word-break:break-word;
}

/* right side */
.ff-ynwrap .yn-right{
  display:flex;
  align-items:center;
  gap:18px;
  flex-wrap:wrap;
}

/* checkbox look */
.ff-ynwrap .yn-opt{
  display:flex;
  align-items:center;
  gap:6px;
  font-size:13px;
  font-weight:800;
  line-height:1; /* prevents baseline shift */
}
.ff-section .hd{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 16px;
}

.score-box{
    display:flex;
    flex-direction:column;
    align-items:flex-end;
    background:#f1f5ff;
    border:1px solid #dbe4ff;
    padding:6px 12px;
    border-radius:8px;
}

.score-label{
    font-size:11px;
    color:#5b6b86;
    font-weight:600;
}

.score-value{
    font-size:16px;
    font-weight:700;
    color:#0b5ed7;
}
.ff-ynwrap .yn-box{
  width:18px;
  height:18px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  border:2px solid rgba(15,23,42,.25);
  border-radius:4px;
  background:#fff;
  position:relative;
  top:1px; /* tiny visual fix */
}

.ff-ynwrap .yn-opt.checked .yn-box{
  background:rgba(34,197,94,.12);
  border-color:#22c55e;
}
.ff-ynwrap .yn-opt.no.checked .yn-box{
  background:rgba(239,68,68,.12);
  border-color:#ef4444;
}
.ff-ynwrap .yn-tick{
  font-size:13px;
  line-height:1;
  font-weight:900;
}
.ff-ynwrap .yn-opt.no .yn-tick{ color:#dc2626; }
.ff-ynwrap .yn-opt.yes .yn-tick{ color:#16a34a; }
.ff-pill.yes{ color:#166534; background:rgba(34,197,94,.10); border-color:rgba(34,197,94,.25); }
.ff-pill.no{  color:#b91c1c; background:rgba(239,68,68,.10); border-color:rgba(239,68,68,.25); }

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

          <td class="ff-box" style="width:320px;">
            <p class="title"><?= Html::encode($this->title) ?></p>
            <p class="meta">
              Evaluated By: <?= Html::encode($evaluatedBy) ?><br>
              Evaluate On: <?= Html::encode((string)$model->created_at) ?>
            </p>
          </td>
        </tr>
      </table>
    </div>
    <div class="score-box">
        <span class="score-label">Score Obtained</span>
        <span class="score-value"><?= Html::encode($model->obtained_score) ?>/<?= Html::encode($model->full_score) ?></span>
    </div>
  </div>
   <!-- Class Details (Report Premium) -->
<div class="ff-section">
  <div class="hd">
    <span><i class="fa fa-clipboard-list"></i> Class Details</span>
    <span style="color:#5b6b86; font-weight:800; font-size:12px;">View Only</span>
  </div>

  <div class="bd">
    <div class="ff-report">
      <div class="ff-report-grid">

        <div class="ff-item">
          <div class="k">Faculty Name :</div>
          <div class="v">
          <?= Html::encode($facultyName) ?></div>
        </div>

        <div class="ff-item">
          <div class="k">Batch :</div>
          <div class="v"><?= Html::encode($batchName) ?></div>
        </div>

        <div class="ff-item">
          <div class="k">Semester :</div>
          <div class="v"><?= Html::encode((string)$model->ff_semestar) ?></div>
        </div>

        <?php if (!empty($sectionName)): ?>
        <div class="ff-item">
          <div class="k">Section :</div>
          <div class="v"><?= Html::encode($sectionName) ?></div>
        </div>
        <?php endif; ?>

        <?php if (!empty($houseName)): ?>
        <div class="ff-item">
          <div class="k">House :</div>
          <div class="v"><?= Html::encode($houseName) ?></div>
        </div>
        <?php endif; ?>

        <div class="ff-item">
          <div class="k">Class Date :</div>
          <div class="v"><?= Html::encode((string)$model->class_date) ?></div>
        </div>

        <div class="ff-item">
          <div class="k">Start Time :</div>
          <div class="v"><?= Html::encode((string)$model->class_start_time) ?></div>
        </div>

        <div class="ff-item">
          <div class="k">End Time :</div>
          <div class="v"><?= Html::encode((string)$model->class_end_time) ?></div>
        </div>

        <div class="ff-item">
          <div class="k">Lecture No :</div>
          <div class="v"><?= Html::encode((string)$model->lecture_no) ?></div>
        </div>

        <div class="ff-item">
          <div class="k">Class Strength :</div>
          <div class="v"><?= Html::encode((string)$model->class_strength) ?></div>
        </div>

      </div>
    </div>
  </div>
</div>
<div class="ff-section">
  <div class="hd">
    <span><i class="fa fa-info-circle"></i> Lecture & Evaluation Details</span>
    <span style="color:#5b6b86; font-weight:800; font-size:12px;">View Only</span>
  </div>

  <div class="bd">
<div class="ff-ynwrap">

  <!-- 1: Topic -->
  <div class="yn-line">
    <div class="yn-left">
      <div class="yn-bullet">1</div>
      <div class="yn-text">
        <b>Topic Taught in the Class :</b> <?= Html::encode((string)$model->topic_name) ?>
      </div>
    </div>
    <div></div>
  </div>

  <!-- 2: Lecture plan -->
  <?php $yes1 = ((int)$model->is_lecture_plan === 0); ?>
  <div class="yn-line">
    <div class="yn-left">
      <div class="yn-bullet">2</div>
      <div class="yn-text">Lecture taught matches with the lecture plan uploaded in CMS</div>
    </div>
    <div class="yn-right">
      <div class="yn-opt yes <?= $yes1 ? 'checked' : '' ?>">
        <span class="yn-box"><?= $yes1 ? '<span class="yn-tick">✓</span>' : '' ?></span> Yes
      </div>
      <div class="yn-opt no <?= !$yes1 ? 'checked' : '' ?>">
        <span class="yn-box"><?= !$yes1 ? '<span class="yn-tick">✓</span>' : '' ?></span> No
      </div>
    </div>
  </div>

  <!-- 3: Interruptions -->
  <div class="yn-line">
    <div class="yn-left">
      <div class="yn-bullet">3</div>
      <div class="yn-text">Number of interruptions from outside occurred in class</div>
    </div>
    <div class="yn-right">
      <div style="font-size:13px;font-weight:900;">
        <?= Html::encode((string)$model->no_of_interuption) ?>
      </div>
    </div>
  </div>

  <!-- 4: First row -->
  <?php $yes2 = ((int)$model->is_first_row_occupied === 0); ?>
  <div class="yn-line">
    <div class="yn-left">
      <div class="yn-bullet">4</div>
      <div class="yn-text">The students have occupied first rows in the class</div>
    </div>
    <div class="yn-right">
      <div class="yn-opt yes <?= $yes2 ? 'checked' : '' ?>">
        <span class="yn-box"><?= $yes2 ? '<span class="yn-tick">✓</span>' : '' ?></span> Yes
      </div>
      <div class="yn-opt no <?= !$yes2 ? 'checked' : '' ?>">
        <span class="yn-box"><?= !$yes2 ? '<span class="yn-tick">✓</span>' : '' ?></span> No
      </div>
    </div>
  </div>

</div>
</div></div>
    <!-- Questions -->
    <div class="ff-section">
      <div class="hd">
        <span><i class="fa fa-tasks"></i> Questions for Evaluation</span>
        <span style="color:#5b6b86; font-weight:800; font-size:12px; text-align:right;">
          Kindly mention the score in the box on the scale of <b>5 to 1</b> (5 = Highest, 1 = Lowest)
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
          <?php $i=1; foreach ($answers as $a): ?>
            <?php
              $scoreComments = [
                1 => trim((string)($a['comment_one'] ?? '')),
                2 => trim((string)($a['comment_two'] ?? '')),
                3 => trim((string)($a['comment_three'] ?? '')),
                4 => trim((string)($a['comment_four'] ?? '')),
                5 => trim((string)($a['comment_five'] ?? '')),
              ];
              $hasAny = false;
              foreach ($scoreComments as $vv) { if ($vv !== '') { $hasAny = true; break; } }
            ?>
            <tr>
              <td class="ff-qno"><?= $i++ ?></td>

              <td class="ff-qtext">
                <div class="ff-qhead"><?= Html::encode($a['primary_heading'] ?? '-') ?></div>

                <?php if (!empty($a['secondary_heading'])): ?>
                  <div class="ff-qsub"><?= Html::encode($a['secondary_heading']) ?></div>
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

              <td class="ff-score"><?= Html::encode((string)($a['score'] ?? '')) ?></td>
              <td class="ff-cmt"><?= Html::encode((string)($a['assessor_comment'] ?? '')) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Overall Suggestion -->
    <div class="ff-section">
      <div class="hd">
        <span><i class="fa fa-comment-dots"></i> Overall Suggestion</span>
       
      </div>

      <div class="bd">
        <div class="ff-field" style="border:none; padding:0;">
          <div class="val" style="min-height:72px; white-space:pre-wrap;">
            <?= Html::encode((string)$model->any_suggestion) ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="ff-footer">
      <?= Html::a('<i class="fa fa-arrow-left"></i> Back', ['index'], ['class' => 'btn btn-default btn-ff']) ?>
      <?= Html::a('<i class="fa fa-print"></i> Print', ['print', 'feedback_id' => $model->feedback_id], ['class' => 'btn btn-primary btn-ff', 'target' => '_blank']) ?>
    </div>

  </div>
</div>