<?php

use yii\helpers\Html;
use yii\widgets\LinkPager;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use app\modules\course\models\Batches;
use app\modules\academics\models\SemesterDefined;
use app\modules\course\models\SectionDefined;
use app\modules\academics\models\HouseDefined;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\academics\models\AutonomousStudentBatchSemesternSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $linkMap array */

$this->title = 'Student Result Management';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="result-index">
    <div class="box">
        <div class="box-header with-border">
            <h3><?= Html::encode($this->title) ?></h3>
        </div>

        <div class="box-body">
            <?php Pjax::begin(); ?>

            <div class="row" style="margin-bottom: 15px;">
                <?php $form = ActiveForm::begin([
                    'method' => 'get',
                    'action' => ['index'],
                    'options' => ['data-pjax' => 1]
                ]); ?>

                <div class="col-md-3">
                    <?= $form->field($searchModel, 'batch_id')->dropDownList(
                        ArrayHelper::map(
                            Batches::find()->orderBy(['batch_name' => SORT_ASC])->all(),
                            'batch_id',
                            'batch_name'
                        ),
                        [
                            'prompt' => 'Select Batch',
                            'onchange' => 'this.form.submit();',
                            'class' => 'form-control'
                        ]
                    )->label(false); ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>

            <!-- Page size dropdown -->
            <div style="margin-bottom: 10px;">
                <?= Html::dropDownList(
                    'per-page',
                    Yii::$app->request->get('per-page', 20),
                    [10 => 10, 20 => 20, 50 => 50, 100 => 100],
                    [
                        'class' => 'form-control',
                        'style' => 'width:auto; display:inline-block;',
                        'onchange' => 'window.location.href = "?per-page=" + this.value'
                    ]
                ) ?>
            </div>

            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Batch</th>
                    <th class="text-center">Semester</th>
                    <th class="text-center">Section / House</th>
                    <th class="text-left">Publish Status</th>
                    <th class="text-left">Formulae</th>
                    <th class="text-center">Calc Sheet</th>
                    <th class="text-center">Grade Sheet</th>
                </tr>
                </thead>
                <tbody>
                <?php $c = 0; foreach ($dataProvider->models as $d): $c++; ?>
                    <?php
                    $batchId      = $d->batch_id;
                    $semester     = $d->semester;
                    $secOrHouseId = $d->section_or_house_id;
                    $courseId     = $d->course_id;

                    // Semester label
                    $p_sem = match((int)$semester) {
                        1 => '1ST',
                        2 => '2ND',
                        3 => '3RD',
                        default => $semester . 'TH',
                    };

                    // SemesterDefined model
                    $l = SemesterDefined::findOne([
                        'sem_batch_master_id' => $batchId,
                        'semester'            => $semester
                    ]);

                    // Section/House name
                    if ($courseId == 1 && in_array((int)$semester, [1, 2])) {
                        $sectionName = HouseDefined::findOne($secOrHouseId)->section_name ?? '';
                    } else {
                        $sectionName = SectionDefined::findOne($secOrHouseId)->section_name ?? '';
                    }

                    // Publish status
                    if ($l && $l->publish_result == 1) {
                        $pub = "<font color='blue'>Published</font>";
                    } else {
                        $pub = "<font color='maroon'>Pending</font>";
                    }
                    if ($l && $l->reimprovement_open == 'Y') {
                        $pub = "<font color='maroon'>Improvement</font>";
                    }

                    // Formula text
                    $fpub = match($l->markcalcformulae ?? '') {
                        ''    => "<font color='blue'>Old Formulae</font>",
                        'f2'  => "<font color='blue'>New Formulae</font>",
                        'f3'  => "<font color='blue'>New Formulae (3Module+6Quiz)</font>",
                        'f4'  => "<font color='blue'>New Formulae (2Module+6Quiz/SSP)</font>",
                        'f5'  => "<font color='blue'>New Formulae (2Module+6Quiz+SSP/ST+ASS)</font>",
                        default => '',
                    };

                    // Key for linkMap
                    if ($courseId == 1 && in_array((int)$semester, [1, 2])) {
                        $key = "{$batchId}-{$semester}-house-{$secOrHouseId}";
                    } else {
                        $key = "{$batchId}-{$semester}-sec-{$secOrHouseId}";
                    }
                    ?>
                    <tr>
                        <!-- Serial number with pagination offset -->
                        <th class="text-center"><?= $dataProvider->pagination->offset + $c ?></th>
                        <td class="text-center"><?= Batches::findOne($batchId)->batch_name ?? '-' ?></td>
                        <td class="text-center"><?= $p_sem ?></td>
                        <td class="text-left"><?= $sectionName ?></td>

                        <!-- Publish Dropdown -->
                        <td class="text-left">
                            <div class="dropdown" style="width:100%">
                                <button class="btn-block btn-sm btn btn-default dropdown-toggle" type="button" data-toggle="dropdown">
                                    <?= Yii::t('stu', $pub) ?> <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu" role="menu">
                                    <?php if ($l && $l->publish_result == 1): ?>
                                        <?php if ($l->reimprovement_open == 'Y'): ?>
                                            <li><?= Html::a('Close Improvement', ['publish', 'b' => $batchId, 's' => $semester, 'd_status' => 'IMPREVOKE'], ['class' => 'btn btn-back btn-block']) ?></li>
                                        <?php else: ?>
                                            <li><?= Html::a('Un Publish', ['publish', 'b' => $batchId, 's' => $semester, 'd_status' => 'REVOKE'], ['class' => 'btn btn-danger btn-block']) ?></li>
                                            <li><?= Html::a('Open Improvement', ['publish', 'b' => $batchId, 's' => $semester, 'd_status' => 'IMP'], ['class' => 'btn btn-info btn-block']) ?></li>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <li><?= Html::a('Publish', ['publish', 'b' => $batchId, 's' => $semester, 'd_status' => 'PUBLISHED'], ['class' => 'btn btn-success btn-block']) ?></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>

                        <!-- Formula Dropdown -->
                        <td class="text-left">
                            <div class="dropdown" style="width:100%">
                                <button class="btn-block btn-sm btn btn-default dropdown-toggle" type="button" data-toggle="dropdown">
                                    <?= Yii::t('stu', $fpub) ?> <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu" role="menu">
                                    <li><?= Html::a('Old Formulae', ['formulaechange', 'b' => $batchId, 's' => $semester, 'd_status' => 'f1'], ['class' => 'btn btn-warning btn-block']) ?></li>
                                    <li><?= Html::a('New Formulae', ['formulaechange', 'b' => $batchId, 's' => $semester, 'd_status' => 'f2'], ['class' => 'btn btn-warning btn-block']) ?></li>
                                    <li><?= Html::a('New Formulae (3Module+6Quiz)', ['formulaechange', 'b' => $batchId, 's' => $semester, 'd_status' => 'f3'], ['class' => 'btn btn-warning btn-block']) ?></li>
                                    <li><?= Html::a('New Formulae (2Module+6Quiz/SSP)', ['formulaechange', 'b' => $batchId, 's' => $semester, 'd_status' => 'f4'], ['class' => 'btn btn-warning btn-block']) ?></li>
                                    <li><?= Html::a('New Formulae (2Module+6Quiz+SSP/ST+ASS)', ['formulaechange', 'b' => $batchId, 's' => $semester, 'd_status' => 'f5'], ['class' => 'btn btn-warning btn-block']) ?></li>
                                </ul>
                            </div>
                        </td>

                        <!-- Calc / Grade -->
                        <td class="text-center"><?= $key && isset($linkMap[$key]['calc']) ? $linkMap[$key]['calc'] : '' ?></td>
                        <td class="text-center"><?= $key && isset($linkMap[$key]['grade']) ? $linkMap[$key]['grade'] : '' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Pagination Links -->
            <div class="text-center">
                <?= LinkPager::widget([
                    'pagination' => $dataProvider->pagination,
                ]) ?>
            </div>

            <?php Pjax::end(); ?>
        </div>
    </div>
</div>
