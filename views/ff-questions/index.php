<?php

use app\modules\academics\models\FfQuestions;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfQuestionsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Feedback Form Questions';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
:root{
  --bg:#f6f8ff;
  --card:#ffffff;
  --text:#1f2937;
  --muted:#6b7280;
  --border:#dbe3ff;
  --border2:#b8c6ff;
  --shadow:0 14px 40px rgba(15,23,42,.08);
  --radius:16px;
  --accent:#4f46e5;
  --accent2:#06b6d4;
}

body{ background:var(--bg); color:var(--text); font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; }

.ff-wrap{ padding: 12px 0 22px; }
.ff-shell{ max-width: 1800px; margin: 0 auto; }

.ff-hero{
  background: linear-gradient(135deg, rgba(79,70,229,.14), rgba(6,182,212,.12));
  border: 2px solid var(--border2);
  border-radius: var(--radius);
  box-shadow: 0 14px 32px rgba(79,70,229,.10);
  padding: 14px 16px;
  display:flex; align-items:center; justify-content:space-between; gap: 12px;
  margin-bottom: 12px;
}
.ff-ttl{ margin:0; font-size:18px; font-weight:900; letter-spacing:.2px; display:flex; gap:10px; align-items:center; }
.ff-sub{ margin:4px 0 0; color:var(--muted); font-size:12.5px; font-weight:700; }

.ff-actions{ display:flex; gap:10px; flex-wrap:wrap; justify-content:flex-end; }
.ff-actions .btn{ border-radius: 14px !important; padding: 9px 12px !important; font-weight: 900 !important; }
.btn-ff-primary{
  background: linear-gradient(135deg, var(--accent), #4338ca) !important;
  color:#fff !important; border:none !important;
}
.btn-ff-primary:hover{ opacity:.94; transform: translateY(-1px); }
.btn-ff-ghost{
  background:#fff !important; color:#0f172a !important;
  border: 2px solid var(--border2) !important;
}

.ff-card{
  background:var(--card);
  border: 2px solid var(--border2);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow:hidden;
}
.ff-card .ff-body{ padding: 12px; }

.grid-view .table{
  margin-bottom:0;
  border: 2px solid var(--border2);
}
.grid-view .table thead th{
  background: linear-gradient(180deg, #ffffff, #eef2ff);
  color:#0f172a;
  font-weight:900;
  border-bottom: 2px solid var(--border2) !important;
}
.grid-view .table td{
  vertical-align: top !important;
  border-top: 1px solid var(--border) !important;
}

.grid-view .filters td{ background:#fbfcff; }
.grid-view .filters input, .grid-view .filters select{
  height: 36px;
  border-radius: 12px;
  border: 1.8px solid var(--border2);
  box-shadow:none;
  font-weight:700;
}
.grid-view .filters input:focus, .grid-view .filters select:focus{
  outline:none;
  border-color: var(--accent);
}
.grid-view table{
    border-collapse: collapse !important;
}

.grid-view table th,
.grid-view table td{
    border: 1px solid #cbd5f5 !important;
}

/* header */
.grid-view table thead th{
    border: 1px solid #a5b4fc !important;
    background: linear-gradient(180deg,#ffffff,#eef2ff);
    font-weight: 900;
}

/* vertical column border stronger */
.grid-view table td + td,
.grid-view table th + th{
    border-left: 1.5px solid #a5b4fc !important;
}

/* filter row */
.grid-view .filters td{
    border: 1px solid #c7d2fe !important;
    background:#f8fafc;
}

.ff-pill{
  display:inline-flex; align-items:center; gap:8px;
  padding: 6px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 900;
  border: 1px solid rgba(0,0,0,.06);
}
.ff-pill.active{ background: rgba(34,197,94,.14); color:#166534; }
.ff-pill.inactive{ background: rgba(239,68,68,.12); color:#991b1b; }

.ff-hblock .p{ font-weight:900; font-size: 13px; margin:0; color:#0f172a; }
.ff-hblock .s{ margin:4px 0 0; font-size:12px; color: var(--muted); font-weight:700; line-height:1.35; }

.ff-comments{
  border: 1.8px solid var(--border2);
  border-radius: 14px;
  background: linear-gradient(145deg,#ffffff,#f4f7ff);
  padding: 10px 10px;
}
.ff-comments .c{
  padding: 5px 0;
  border-bottom: 1px dashed rgba(99,102,241,.25);
  font-size: 12.5px;
  color:#0f172a;
}
.ff-comments .c:last-child{ border-bottom:none; }
.ff-comments .c small{ color:var(--muted); font-weight:900; }

.ff-actions-col a.btn{
  border-radius: 12px !important;
  padding: 6px 10px !important;
  font-weight: 900 !important;
  border: 1.8px solid var(--border2) !important;
}
.ff-actions-col .btn-view{ background:#eef2ff !important; color:#1d4ed8 !important; }
.ff-actions-col .btn-update{ background:#fff7ed !important; color:#c2410c !important; }
.ff-actions-col .btn-delete{ background:#fef2f2 !important; color:#b91c1c !important; }
");

?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<div class="ff-wrap">
  <div class="ff-shell">

    <div class="ff-hero">
      <div>
        <h3 class="ff-ttl">
          <i class="fa fa-list-alt" aria-hidden="true"></i>
          <?= Html::encode($this->title) ?>
        </h3>
        <div class="ff-sub">Search headings, comments, status and ordering.</div>
      </div>

      <div class="ff-actions">
        <?= Html::a('<i class="fa fa-plus"></i> Create', ['create'], ['class' => 'btn btn-ff-primary']) ?>
        <?= Html::a('<i class="fa fa-sync"></i> Reset', ['index'], ['class' => 'btn btn-ff-ghost']) ?>
      </div>
    </div>

    <div class="ff-card">
      <div class="ff-body">

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-hover'],
            'summaryOptions' => ['class' => 'text-muted', 'style' => 'margin:8px 0 10px; font-weight:800;'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn', 'headerOptions' => ['style' => 'width:60px;']],

               
                [
                    'attribute' => 'primary_heading',
                    'label' => 'Heading',
                    'format' => 'raw',
                    'value' => function ($m) {
                        $p = Html::encode($m->primary_heading);
                        $s = trim((string)$m->secondary_heading);
                        $sHtml = $s !== '' ? '<div class="s">'.Html::encode($s).'</div>' : '<div class="s"><em class="text-muted">No subheading</em></div>';
                        return '<div class="ff-hblock"><p class="p">'.$p.'</p>'.$sHtml.'</div>';
                    },
                ],

              
                [
                    'attribute' => 'comment_search',
                    'label' => 'Comments',
                    'format' => 'raw',
                    'value' => function ($m) {
                        $items = [
                            ['One', $m->comment_one],
                            ['Two', $m->comment_two],
                            ['Three', $m->comment_three],
                            ['Four', $m->comment_four],
                            ['Five', $m->comment_five],
                        ];

                        $html = '<div class="ff-comments">';
                        foreach ($items as [$k, $val]) {
                            $val = trim((string)$val);
                            $val = $val !== '' ? Html::encode($val) : '<em class="text-muted">—</em>';
                            $html .= '<div class="c"><small>'.$k.':</small> '.$val.'</div>';
                        }
                        $html .= '</div>';
                        return $html;
                    },
                ],

                [
                    'attribute' => 'render_at',
                    'headerOptions' => ['style' => 'width:110px;'],
                    'contentOptions' => ['style' => 'font-weight:900;'],
                ],

                [
                    'attribute' => 'is_status',
                    'label' => 'Status',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width:120px;'],
                    'value' => function ($m) {
                        return ((int)$m->is_status === 0)
                            ? '<span class="ff-pill active"><i class="fa fa-check-circle"></i> Active</span>'
                            : '<span class="ff-pill inactive"><i class="fa fa-times-circle"></i> Inactive</span>';
                    },
                    'filter' => [0 => 'Active', 1 => 'Inactive'],
                ],

                [
                    'class' => ActionColumn::class,
                    'header' => 'Actions',
                    'headerOptions' => ['style' => 'width:160px;'],
                    'contentOptions' => ['class' => 'ff-actions-col'],
                    'template' => ' {update} ',
                    'buttons' => [
                        'view' => fn($url,$m) => Html::a('<i class="fa fa-eye"></i>', $url, [
                            'class' => 'btn btn-view btn-sm', 'title' => 'View'
                        ]),
                        'update' => fn($url,$m) => Html::a('<i class="fa fa-pen"></i>', $url, [
                            'class' => 'btn btn-update btn-sm', 'title' => 'Update'
                        ]),
                        'delete' => fn($url,$m) => Html::a('<i class="fa fa-trash"></i>', $url, [
                            'class' => 'btn btn-delete btn-sm',
                            'title' => 'Delete',
                            'data' => ['confirm' => 'Are you sure you want to delete this question?', 'method' => 'post'],
                        ]),
                    ],
                    'urlCreator' => function ($action, FfQuestions $m) {
                        return Url::toRoute([$action, 'question_id' => $m->question_id]);
                    },
                ],
            ],
        ]); ?>

      </div>
    </div>

  </div>
</div>