<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\FfQuestions $model */
/** @var yii\widgets\ActiveForm $form */

$this->registerCss("
:root{
  --bg:#f8fafc;
  --card:#ffffff;

  --text:#334155;
  --muted:#64748b;

  --border:#cbd5f5;
  --accent:#818cf8;
  --accent-light:#eef2ff;

  --shadow:0 10px 30px rgba(0,0,0,.05);
  --radius:16px;
}

body{
  background: var(--bg);
  font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
  color: var(--text);
}

.ff-wrap{ padding: 12px 0 24px; }
.ff-shell{ max-width: 1800px; margin: 0 auto; padding: 0 10px; }

.ff-hero{
  background: #fff;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 14px 16px;
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap: 12px;
  margin-bottom: 12px;
}
.ff-hero .ttl{ margin:0; font-size:18px; font-weight:900; letter-spacing:.2px; }
.ff-hero .sub{ margin:4px 0 0; color: var(--muted); font-size:12.5px; }

.ff-actions{ display:flex; gap:10px; flex-wrap:wrap; justify-content:flex-end; }
.ff-actions .btn{
  border-radius: 14px !important;
  padding: 9px 12px !important;
  font-weight: 900 !important;
  border: 1px solid var(--border) !important;
}
.ff-actions .btn:hover{ transform: translateY(-1px); }

.ff-card{
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow:hidden;
}
.ff-card .head{
  padding: 12px 14px;
  border-bottom: 1px solid var(--border);
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:10px;
  background: #fff;
}
.ff-card .head .h{ margin:0; font-size:13.5px; font-weight:900; }
.ff-card .head .hint{ margin:4px 0 0; color: var(--muted); font-size:12px; }
.ff-card .body{ padding: 14px; }

.ff-grid{
  display:grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;
}
@media(max-width: 900px){ .ff-grid{ grid-template-columns: 1fr; } }

.span-2{ grid-column: span 2; }
@media(max-width: 900px){ .span-2{ grid-column: span 1; } }

.control-label{
  font-weight: 900;
  font-size: 12.5px;
  color:#111;
  margin-bottom: 6px;
}
.help-block{ font-size: 12px; color: var(--muted); }

.form-control{
  height: 40px !important;
  border-radius: 12px !important;
  border:1px solid #6366f1 !important;
  box-shadow:none !important;
  font-size: 13px !important;
  padding: 8px 10px !important;
  background:#fff !important;
}
textarea.form-control{
  height:auto !important;
  min-height: 90px !important;
  resize: vertical;
}
.form-control:focus{
  border:2px solid #4f46e5 !important;
  box-shadow:0 0 6px rgba(99,102,241,.35);
}

.ff-footer{
  padding: 12px 14px;
  border-top: 1px solid var(--border);
  display:flex;
  justify-content:flex-end;
  gap: 10px;
  background:#fff;
}
.q-head{
background:linear-gradient(135deg,#4f46e5,#06b6d4);
color:white;
}
.btn-save{
  border-radius: 14px !important;
  font-weight: 900 !important;
  padding: 10px 16px !important;
  border: 1px solid var(--border) !important;
}
.btn-save:hover{ transform: translateY(-1px); }
");

$isUpdate = !$model->isNewRecord;
$pageTitle = $isUpdate ? 'Update Form Question' : 'Create Form Question';
$subTitle  = $isUpdate
    ? 'Edit headings, comments and order. Fields with * are required.'
    : 'Add headings, comments and order. Fields with * are required.';
?>

<div class="ff-wrap">
  <div class="ff-shell">

    <div class="ff-hero">
      <div>
        <h3 class="ttl"><i class="fa fa-file-text-o"></i> <?= Html::encode($pageTitle) ?></h3>
        <div class="sub"><?= Html::encode($subTitle) ?></div>
      </div>

      <div class="ff-actions">
        <?= Html::a('<i class="fa fa-arrow-left"></i> Back', ['index'], ['class' => 'btn btn-default']) ?>
      </div>
    </div>

    <div class="ff-card">
      <div class="head">
        <div>
          <div class="h"><i class="fa fa-edit"></i> Question Details</div>
          <div class="hint">Keep headings short; comments are optional helper texts.</div>
        </div>
      </div>

      <div class="body">
        <?php $form = ActiveForm::begin(); ?>

        <div class="ff-grid">
          <div class="span-2">
            <?= $form->field($model, 'primary_heading')
              ->textInput(['maxlength' => true, 'placeholder' => 'Primary heading (required)']) ?>
          </div>

          <div class="span-2">
            <?= $form->field($model, 'secondary_heading')
              ->textInput(['maxlength' => true, 'placeholder' => 'Secondary heading (optional)']) ?>
          </div>

          <div>
            <?= $form->field($model, 'render_at')
              ->input('number', ['min' => 0, 'placeholder' => 'Order number (0,1,2...)']) ?>
          </div>

          <div>
            <?= $form->field($model, 'is_status')->dropDownList(
              [0 => 'Active', 1 => 'Inactive'],
              ['prompt' => 'Select status']
            ) ?>
          </div>

          <div>
            <?= $form->field($model, 'comment_one')
              ->textInput(['maxlength' => true, 'placeholder' => 'Comment 1 (optional)']) ?>
          </div>

          <div>
            <?= $form->field($model, 'comment_two')
              ->textInput(['maxlength' => true, 'placeholder' => 'Comment 2 (optional)']) ?>
          </div>

          <div>
            <?= $form->field($model, 'comment_three')
              ->textInput(['maxlength' => true, 'placeholder' => 'Comment 3 (optional)']) ?>
          </div>

          <div>
            <?= $form->field($model, 'comment_four')
              ->textInput(['maxlength' => true, 'placeholder' => 'Comment 4 (optional)']) ?>
          </div>

          <div class="span-2">
            <?= $form->field($model, 'comment_five')
              ->textInput(['maxlength' => true, 'placeholder' => 'Comment 5 (optional)']) ?>
          </div>
        </div>

        <div class="ff-footer">
          <?= Html::a('<i class="fa fa-times"></i> Cancel', ['index'], ['class' => 'btn btn-default']) ?>
          <?= Html::submitButton(
              $isUpdate ? '<i class="fa fa-save"></i> Update' : '<i class="fa fa-save"></i> Save',
              ['class' => 'btn btn-success btn-save']
          ) ?>
        </div>

        <?php ActiveForm::end(); ?>
      </div>
    </div>

  </div>
</div>