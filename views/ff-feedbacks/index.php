<?php

use app\modules\academics\models\FfFeedbacks;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfFeedbacksSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Faculty Development Feedbacks';
$this->params['breadcrumbs'][] = $this->title;

// Faculty filter
$facultyList = [];
$empInfos = \app\modules\employee\models\EmpInfo::find()->all();
foreach ($empInfos as $emp) {
    $name = trim(
        ($emp->emp_title ? $emp->emp_title . ' ' : '') .
        ($emp->emp_first_name ?? '') . ' ' .
        ($emp->emp_middle_name ?? '') . ' ' .
        ($emp->emp_last_name ?? '')
    );
    $facultyList[$emp->emp_info_emp_master_id] = preg_replace('/\s+/', ' ', $name);
}

// Batch filter
$batchList = ArrayHelper::map(
    \app\modules\course\models\Batches::find()->where(['is_status' => 0])->all(),
    'batch_id',
    'batch_name'
);
?>
<?php
$this->registerCss("
.ff-page-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
    margin-bottom:18px;
    padding:18px 20px;
    border-radius:16px;
    background:linear-gradient(135deg, #f8fbff 0%, #eef4ff 100%);
    border:1px solid #dbe7ff;
    box-shadow:0 10px 24px rgba(15,23,42,.06);
}
.ff-page-head-left{
    display:flex;
    align-items:flex-start;
    gap:14px;
}
.ff-page-icon{
    width:54px;
    height:54px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#2563eb,#60a5fa);
    color:#fff;
    font-size:22px;
    box-shadow:0 10px 20px rgba(37,99,235,.22);
}
.ff-page-title{
    margin:0;
    font-size:24px;
    font-weight:800;
    color:#0f172a;
    line-height:1.2;
}
.ff-page-subtitle{
    margin:4px 0 0;
    font-size:13px;
    color:#64748b;
    font-weight:500;
}
.ff-page-head-right{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}
.ff-btn-create{
    border:none !important;
    border-radius:12px !important;
    padding:10px 18px !important;
    font-weight:700 !important;
    background:linear-gradient(135deg,#16a34a,#22c55e) !important;
    box-shadow:0 10px 20px rgba(34,197,94,.20);
}
.ff-stat-chip{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:9px 14px;
    border-radius:999px;
    background:#fff;
    border:1px solid #dbe7ff;
    color:#334155;
    font-size:12px;
    font-weight:700;
}
");
?>
<div class="ff-feedbacks-index">

<div class="ff-page-head">
    <div class="ff-page-head-left">
        <div class="ff-page-icon">
            <i class="glyphicon glyphicon-list-alt"></i>
        </div>
        <div>
            <h1 class="ff-page-title"><?= Html::encode($this->title) ?></h1>
            <p class="ff-page-subtitle">
                View, manage, and review all faculty development feedback records in one place.
            </p>
        </div>
    </div>

    <div class="ff-page-head-right">
        <div class="ff-stat-chip">
            <i class="glyphicon glyphicon-folder-open"></i>
            Feedback Records
        </div>

        <?= Html::a(
            '<i class="glyphicon glyphicon-plus"></i> Create Faculty Feedback',
            ['create'],
            ['class' => 'btn btn-success ff-btn-create']
        ) ?>
    </div>
</div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => ['class' => 'table table-bordered table-striped table-hover'],
        'columns' => [

            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'ff_emp_master_id',
                'label' => 'Faculty Name',
                'filter' => $facultyList,
                'value' => function ($model) {
                    $emp = \app\modules\employee\models\EmpInfo::find()
                        ->where(['emp_info_emp_master_id' => $model->ff_emp_master_id])
                        ->one();

                    if (!$emp) {
                        return '-';
                    }

                    $name = trim(
                        ($emp->emp_title ? $emp->emp_title . ' ' : '') .
                        ($emp->emp_first_name ?? '') . ' ' .
                        ($emp->emp_middle_name ?? '') . ' ' .
                        ($emp->emp_last_name ?? '')
                    );

                    return preg_replace('/\s+/', ' ', $name);
                },
            ],

            [
                'attribute' => 'class_date',
                'label' => 'Class Date',
                'format' => ['date', 'php:d-m-Y'],
            ],

            [
                'label' => 'Class Time',
                'value' => function ($model) {
                    $start = !empty($model->class_start_time) ? date('h:i A', strtotime($model->class_start_time)) : '-';
                    $end   = !empty($model->class_end_time) ? date('h:i A', strtotime($model->class_end_time)) : '-';
                    return $start . ' - ' . $end;
                },
            ],

            [
                'attribute' => 'topic_name',
                'label' => 'Lecture Topic',
                'value' => function ($model) {
                    return $model->topic_name ?: '-';
                },
            ],

            [
                'attribute' => 'lecture_no',
                'label' => 'Lecture No',
                'value' => function ($model) {
                    return $model->lecture_no ?: '-';
                },
            ],

            [
                'attribute' => 'ff_semestar',
                'label' => 'Semester',
                'value' => function ($model) {
                    return $model->ff_semestar ?: '-';
                },
            ],

            [
                'attribute' => 'ff_batch_id',
                'label' => 'Batch',
                'filter' => $batchList,
                'value' => function ($model) {
                    $batch = \app\modules\course\models\Batches::findOne($model->ff_batch_id);
                    return $batch->batch_name ?? '-';
                },
            ],

            [
                'label' => 'Section / House',
                'value' => function ($model) {
                    if (!empty($model->ff_section_id)) {
                        $section = \app\modules\course\models\SectionDefined::findOne(['sid' => $model->ff_section_id]);
                        return $section->section_name ?? '-';
                    }

                    if (!empty($model->ff_house_id)) {
                        $house = \app\modules\academics\models\HouseDefined::findOne(['id' => $model->ff_house_id]);
                        return $house->house_name ?? '-';
                    }

                    return '-';
                },
            ],

            [
                'label' => 'Score',
                'value' => function ($model) {
                    $obt = (int)($model->obtained_score ?? 0);
                    $full = (int)($model->full_score ?? 0);
                    return $obt . ' / ' . $full;
                },
            ],

            [
                'label' => 'Percentage',
                'format' => 'raw',
                'value' => function ($model) {
                    $obt = (int)($model->obtained_score ?? 0);
                    $full = (int)($model->full_score ?? 0);

                    if ($full <= 0) {
                        return '-';
                    }

                    $pct = round(($obt / $full) * 100, 2);

                    if ($pct >= 90) {
                        $class = 'label label-success';
                    } elseif ($pct >= 75) {
                        $class = 'label label-primary';
                    } elseif ($pct >= 60) {
                        $class = 'label label-warning';
                    } else {
                        $class = 'label label-danger';
                    }

                    return Html::tag('span', $pct . ' %', ['class' => $class]);
                },
            ],

            [
                'class' => ActionColumn::className(),
                'header' => 'Action',
                'template' => '{view} {print}',
                'buttons' => [
                    'print' => function ($url, $model) {
                        return Html::a(
                            '<span class="glyphicon glyphicon-print"></span>',
                            ['print', 'feedback_id' => $model->feedback_id],
                            [
                                'title' => 'Print',
                                'target' => '_blank',
                                'data-pjax' => '0',
                            ]
                        );
                    },
                ],
                'urlCreator' => function ($action, FfFeedbacks $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'feedback_id' => $model->feedback_id]);
                },
            ],
        ],
    ]); ?>

</div>