<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'B.Tech TR Mark Checker';

$studentName = trim(
    $stuInf->stu_first_name . ' ' .
    $stuInf->stu_middle_name . ' ' .
    $stuInf->stu_last_name
);

$rowsBySemester = [];
foreach ($rows as $row) {
    $sem = (int)$row['semester'];

    if (!isset($rowsBySemester[$sem])) {
        $rowsBySemester[$sem] = [];
    }

    $rowsBySemester[$sem][] = $row;
}

$sgpaBySemester = [];
foreach ($sgpaVerification as $sgpaRow) {
    $sgpaBySemester[(int)$sgpaRow['semester']] = $sgpaRow;
}

$totalSubjects = count($rows);
$matchedSubjects = 0;
$mismatchSubjects = 0;

foreach ($rows as $row) {
    if (!empty($row['match'])) {
        $matchedSubjects++;
    } else {
        $mismatchSubjects++;
    }
}
?>

<style>
.btech-tr-page{padding:12px}
.btech-panel{background:#fff;border:1px solid #d9d9d9;margin-bottom:14px}
.btech-heading{background:#f5f5f5;border-bottom:1px solid #d9d9d9;padding:10px 12px;font-weight:600}
.btech-body{padding:12px}
.student-table{margin-bottom:10px!important}
.summary-area{margin-bottom:5px}
.summary-area .label{display:inline-block;font-size:12px;padding:6px 9px;margin-right:5px}
.sem-title{margin:18px 0 6px;padding:8px 10px;background:#f7f7f7;border:1px solid #ddd;font-weight:600}
.sem-summary{float:right;font-weight:400;font-size:12px}
.mark-table{font-size:11px;margin-bottom:0!important}
.mark-table th{background:#f5f5f5;text-align:center;vertical-align:middle!important;white-space:nowrap}
.mark-table td{vertical-align:middle!important}
.subject-name{min-width:180px}
.component-box{min-width:620px}
.component-row{display:flex;flex-wrap:wrap;align-items:center;gap:6px}
.component-item{display:inline-flex;align-items:center;gap:3px;white-space:nowrap}
.component-label{font-size:10px;font-weight:600}
.component-mark{width:52px!important;height:27px;padding:3px 4px;text-align:center;border:1px solid #aaa;border-radius:3px}
.component-exceed{border:2px solid #d9534f!important;background:#fff1f1!important;color:#a94442!important;font-weight:700}
.readonly-value{display:inline-block;min-width:27px;padding:3px 4px;text-align:center;font-weight:600}
.fixed-box{display:inline-block;min-width:42px;padding:4px 5px;background:#eee;border:1px solid #ccc;border-radius:3px;text-align:center;font-weight:600}
.calc-box{display:inline-block;min-width:40px;padding:4px 5px;background:#f8f8f8;border:1px solid #ddd;border-radius:3px;text-align:center;font-weight:600}
.head-error{margin-top:5px;font-size:10px;color:#a94442;font-weight:600}
.live-box{margin-top:7px;padding-top:6px;border-top:1px dashed #ccc}
.live-total{font-size:14px;font-weight:700;margin-right:7px}
.final-actions{text-align:right;margin-top:10px}
.final-actions form{display:inline-block;margin-left:6px}
.sem-empty{padding:12px;color:#777}
.table-responsive{overflow-x:auto}
.status-ok{font-weight:700;color:#2e7d32}
.status-bad{font-weight:700;color:#c62828}
@media(max-width:767px){
    .btech-tr-page{padding:5px}
    .component-box{min-width:560px}
}
</style>

<div class="btech-tr-page">

    <div class="btech-panel">
        <div class="btech-heading">
            B.Tech TR Mark Checker - Semester I to VIII
            <span style="float:right;font-weight:400;font-size:12px">
                Theory: /200 | Sem 1-3 CIE: 10+10+10+10+10 | Sem 4-8 CIE: 15+10+10+15
            </span>
            <div style="clear:both"></div>
        </div>
        <div class="btech-body">
            <table class="table table-bordered table-condensed student-table">
                <tr>
                    <th style="width:150px">Registration No.</th>
                    <td>
                        <strong><?= Html::encode($stuInf->stu_unique_id) ?></strong>
                    </td>
                    <th style="width:130px">Student Name</th>
                    <td>
                        <strong><?= Html::encode(strtoupper($studentName)) ?></strong>
                    </td>
                </tr>
                <tr>
                    <th>Course ID</th>
                    <td><?= (int)$stuMast->stu_master_course_id ?></td>
                    <th>Batch ID</th>
                    <td><?= (int)$stuMast->stu_master_batch_id ?></td>
                </tr>
            </table>

            <div class="summary-area">
                <span class="label label-default">
                    Total Subjects: <?= $totalSubjects ?>
                </span>
                <span class="label label-success">
                    Matched: <?= $matchedSubjects ?>
                </span>
                <span class="label label-danger">
                    Mismatch: <?= $mismatchSubjects ?>
                </span>
            </div>

            <div style="margin-top:10px">
                <?php if ($locked): ?>
                    <div class="alert alert-info" style="margin-bottom:0">
                        <strong>Final B.Tech TR Locked.</strong>
                        Component editing is disabled.
                    </div>
                <?php elseif ($allMatched): ?>
                    <div class="alert alert-success" style="margin-bottom:0">
                        <strong>Verification Successful.</strong>
                        All available Semester I-VIII subjects match their
                        grade range, head limits and original ±2 rule.
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger" style="margin-bottom:0">
                        <strong>Mismatch Found.</strong>
                        Edit only the highlighted rows. ESE is fixed from
                        AutonomousMarks and cannot be edited here.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php for ($semester = 1; $semester <= 8; $semester++): ?>
        <?php
        $semesterRows = $rowsBySemester[$semester] ?? [];
        $semesterMatched = 0;

        foreach ($semesterRows as $r) {
            if (!empty($r['match'])) {
                $semesterMatched++;
            }
        }

        $sgpa = $sgpaBySemester[$semester]['tr_sgpa'] ?? null;
        ?>

        <div class="sem-title">
            Semester - <?= $semester ?>

            <span class="sem-summary">
                Subjects: <?= count($semesterRows) ?>
                &nbsp; | &nbsp;
                Matched: <?= $semesterMatched ?>
                <?php if ($sgpa !== null): ?>
                    &nbsp; | &nbsp;
                    SGPA: <?= Html::encode($sgpa) ?>
                <?php endif; ?>
            </span>

            <div style="clear:both"></div>
        </div>

        <div class="btech-panel">
            <?php if (empty($semesterRows)): ?>
                <div class="sem-empty">
                    No AutonomousMarks subject row found for this semester.
                </div>
            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-condensed mark-table">
                        <thead>
                            <tr>
                                <th>Sl.</th>
                                <th>Code</th>
                                <th>Subject</th>
                                <th>CR</th>
                                <th>Type</th>
                                <th>All Mark Heads</th>
                                <th>Total</th>
                                <th>TM</th>
                                <th>Grade</th>
                                <th>Range</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php foreach ($semesterRows as $i => $row): ?>
                            <?php
                            $rowClass = !empty($row['match'])
                                ? 'success'
                                : 'danger';
                            ?>

                            <tr class="<?= $rowClass ?>">
                                <td class="text-center">
                                    <?= $i + 1 ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= Html::encode($row['subject_code']) ?>
                                    </strong>
                                </td>

                                <td class="subject-name">
                                    <?= Html::encode($row['subject_name']) ?>
                                </td>

                                <td class="text-center">
                                    <?= Html::encode($row['subject_credit']) ?>
                                </td>

                                <td class="text-center">
                                    <?= Html::encode($row['display_type']) ?>
                                </td>

                                <td class="component-box">

                                    <?php if ($row['display_type'] === 'THEORY'): ?>

                                        <?php if (!$row['match'] && !$locked): ?>
                                            <form
                                                method="post"
                                                action="<?= Url::to(['save-components']) ?>"
                                                class="btech-component-form"
                                                data-type="THEORY"
                                            >
                                                <?= Html::hiddenInput(
                                                    Yii::$app->request->csrfParam,
                                                    Yii::$app->request->csrfToken
                                                ) ?>

                                                <?= Html::hiddenInput(
                                                    'student_id',
                                                    $stuMast->stu_master_id
                                                ) ?>

                                                <?= Html::hiddenInput(
                                                    'semester',
                                                    $row['semester']
                                                ) ?>

                                                <?= Html::hiddenInput(
                                                    'subject_code',
                                                    $row['subject_code']
                                                ) ?>

                                                <?= Html::hiddenInput(
                                                    'instname',
                                                    $instname ?? ''
                                                ) ?>

                                                <?= Html::hiddenInput(
                                                    'pm',
                                                    $pm ?? ''
                                                ) ?>

                                                <input
                                                    type="hidden"
                                                    class="grade-min"
                                                    value="<?= Html::encode($row['grade_min']) ?>"
                                                >
                                                <input
                                                    type="hidden"
                                                    class="grade-max"
                                                    value="<?= Html::encode($row['grade_max']) ?>"
                                                >
                                                <input
                                                    type="hidden"
                                                    class="adjustment-min"
                                                    value="<?= Html::encode($row['adjustment_min']) ?>"
                                                >
                                                <input
                                                    type="hidden"
                                                    class="adjustment-max"
                                                    value="<?= Html::encode($row['adjustment_max']) ?>"
                                                >
                                                <input
                                                    type="hidden"
                                                    class="fixed-ese"
                                                    value="<?= Html::encode($row['end_sem']) ?>"
                                                >

                                                <div class="component-row">
                                                    <?php
                                                    if ((int)$row['semester'] <= 3) {
                                                        $theoryInputs = [
                                                            'mid_sem' => ['MSE(/50)', 50, '0.5'],
                                                            'ssp' => ['Mini Project(/10)', 10, '1'],
                                                            'quiz' => ['QZ(/10)', 10, '1'],
                                                            'surprise_test' => ['ST(/10)', 10, '1'],
                                                            'assignment' => ['AS(/10)', 10, '1'],
                                                            'attendance' => ['AT(/10)', 10, '1'],
                                                        ];
                                                    } else {
                                                        $theoryInputs = [
                                                            'mid_sem' => ['MSE(/50)', 50, '0.5'],
                                                            'ssp' => ['Mini Project(/15)', 15, '1'],
                                                            'quiz' => ['QZ(/10)', 10, '1'],
                                                            'assignment' => ['AS(/10)', 10, '1'],
                                                            'attendance' => ['AT(/15)', 15, '1'],
                                                        ];
                                                    }
                                                    ?>

                                                    <?php foreach ($theoryInputs as $field => $meta): ?>
                                                        <div class="component-item">
                                                            <span class="component-label">
                                                                <?= Html::encode($meta[0]) ?>
                                                            </span>
                                                            <input
                                                                type="number"
                                                                name="<?= Html::encode($field) ?>"
                                                                value="<?= Html::encode($row[$field]) ?>"
                                                                min="0"
                                                                max="<?= $meta[1] ?>"
                                                                step="<?= $meta[2] ?>"
                                                                data-max="<?= $meta[1] ?>"
                                                                class="component-mark <?= isset($row['head_errors'][$field]) ? 'component-exceed' : '' ?>"
                                                                required
                                                            >
                                                        </div>
                                                    <?php endforeach; ?>

                                                    <div class="component-item">
                                                        <span class="component-label">
                                                            MSE(/50)
                                                        </span>
                                                        <span class="calc-box live-mse">
                                                            <?= Html::encode($row['display_mse']) ?>
                                                        </span>
                                                    </div>

                                                    <div class="component-item">
                                                        <span class="component-label">
                                                            CIE(/50)
                                                        </span>
                                                        <span class="calc-box live-cie">
                                                            <?= Html::encode($row['display_cie']) ?>
                                                        </span>
                                                    </div>

                                                    <div class="component-item">
                                                        <span class="component-label">
                                                            ESE(/100)
                                                        </span>
                                                        <span class="fixed-box">
                                                            <?= Html::encode(round($row['end_sem'])) ?>
                                                        </span>
                                                    </div>
                                                </div>

                                                <?php if (!empty($row['head_errors'])): ?>
                                                    <div class="head-error">
                                                        <?= Html::encode(
                                                            implode(
                                                                ' | ',
                                                                array_values($row['head_errors'])
                                                            )
                                                        ) ?>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="live-box">
                                                    Total:
                                                    <span class="live-total">
                                                        <?= Html::encode($row['total']) ?>
                                                    </span>

                                                    <span class="live-status">
                                                        <span class="label label-danger">
                                                            MISMATCH
                                                        </span>
                                                    </span>

                                                    <button
                                                        type="submit"
                                                        class="btn btn-xs btn-primary save-component-btn"
                                                        disabled
                                                    >
                                                        Save Adjustment
                                                    </button>
                                                </div>
                                            </form>

                                        <?php else: ?>

                                            <div class="component-row">
                                                <?php
                                                if ((int)$row['semester'] <= 3) {
                                                    $theoryValues = [
                                                        ['MSE(/50)', 'mid_sem'],
                                                        ['Mini Project(/10)', 'ssp'],
                                                        ['QZ(/10)', 'quiz'],
                                                        ['ST(/10)', 'surprise_test'],
                                                        ['AS(/10)', 'assignment'],
                                                        ['AT(/10)', 'attendance'],
                                                    ];
                                                } else {
                                                    $theoryValues = [
                                                        ['MSE(/50)', 'mid_sem'],
                                                        ['Mini Project(/15)', 'ssp'],
                                                        ['QZ(/10)', 'quiz'],
                                                        ['AS(/10)', 'assignment'],
                                                        ['AT(/15)', 'attendance'],
                                                    ];
                                                }
                                                ?>

                                                <?php foreach ($theoryValues as $item): ?>
                                                    <div class="component-item">
                                                        <span class="component-label">
                                                            <?= Html::encode($item[0]) ?>
                                                        </span>
                                                        <span class="readonly-value">
                                                            <?= Html::encode($row[$item[1]]) ?>
                                                        </span>
                                                    </div>
                                                <?php endforeach; ?>

                                                <div class="component-item">
                                                    <span class="component-label">MSE(/50)</span>
                                                    <span class="calc-box">
                                                        <?= Html::encode($row['display_mse']) ?>
                                                    </span>
                                                </div>

                                                <div class="component-item">
                                                    <span class="component-label">CIE(/50)</span>
                                                    <span class="calc-box">
                                                        <?= Html::encode($row['display_cie']) ?>
                                                    </span>
                                                </div>

                                                <div class="component-item">
                                                    <span class="component-label">ESE(/100)</span>
                                                    <span class="fixed-box">
                                                        <?= Html::encode(round($row['end_sem'])) ?>
                                                    </span>
                                                </div>
                                            </div>

                                        <?php endif; ?>

                                    <?php elseif ($row['display_type'] === 'T-ESE'): ?>

                                        <div class="component-row">
                                            <div class="component-item">
                                                <span class="component-label">
                                                    ONLY ESE(/100)
                                                </span>
                                                <span class="fixed-box">
                                                    <?= Html::encode(round($row['end_sem'])) ?>
                                                </span>
                                            </div>

                                            <div class="component-item">
                                                <span class="component-label">
                                                    TOTAL(/100)
                                                </span>
                                                <span class="calc-box">
                                                    <?= Html::encode($row['total']) ?>
                                                </span>
                                            </div>
                                        </div>

                                        <div style="margin-top:5px;font-size:10px;color:#666">
                                            No MSE/CIE marks. ESE is taken directly from AutonomousMarks.
                                        </div>

                                    <?php elseif ($row['display_type'] === 'LAB'): ?>

                                        <?php if (!$row['match'] && !$locked): ?>
                                            <form
                                                method="post"
                                                action="<?= Url::to(['save-components']) ?>"
                                                class="btech-component-form"
                                                data-type="LAB"
                                            >
                                                <?= Html::hiddenInput(
                                                    Yii::$app->request->csrfParam,
                                                    Yii::$app->request->csrfToken
                                                ) ?>
                                                <?= Html::hiddenInput(
                                                    'student_id',
                                                    $stuMast->stu_master_id
                                                ) ?>
                                                <?= Html::hiddenInput(
                                                    'semester',
                                                    $row['semester']
                                                ) ?>
                                                <?= Html::hiddenInput(
                                                    'subject_code',
                                                    $row['subject_code']
                                                ) ?>
                                                <?= Html::hiddenInput(
                                                    'instname',
                                                    $instname ?? ''
                                                ) ?>
                                                <?= Html::hiddenInput(
                                                    'pm',
                                                    $pm ?? ''
                                                ) ?>

                                                <input type="hidden" class="grade-min" value="<?= Html::encode($row['grade_min']) ?>">
                                                <input type="hidden" class="grade-max" value="<?= Html::encode($row['grade_max']) ?>">
                                                <input type="hidden" class="adjustment-min" value="<?= Html::encode($row['adjustment_min']) ?>">
                                                <input type="hidden" class="adjustment-max" value="<?= Html::encode($row['adjustment_max']) ?>">

                                                <div class="component-row">
                                                    <?php
                                                    $labInputs = [
                                                        'dpvv' => ['DPVV', 40],
                                                        'lab_record' => ['LR', 20],
                                                        'esle' => ['ESLE', 30],
                                                        'lab_attendance' => ['AT', 10],
                                                    ];
                                                    ?>

                                                    <?php foreach ($labInputs as $field => $meta): ?>
                                                        <div class="component-item">
                                                            <span class="component-label">
                                                                <?= Html::encode($meta[0]) ?>
                                                            </span>
                                                            <input
                                                                type="number"
                                                                name="<?= Html::encode($field) ?>"
                                                                value="<?= Html::encode($row[$field]) ?>"
                                                                min="0"
                                                                max="<?= $meta[1] ?>"
                                                                step="1"
                                                                data-max="<?= $meta[1] ?>"
                                                                class="component-mark <?= isset($row['head_errors'][$field]) ? 'component-exceed' : '' ?>"
                                                                required
                                                            >
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>

                                                <?php if (!empty($row['head_errors'])): ?>
                                                    <div class="head-error">
                                                        <?= Html::encode(
                                                            implode(
                                                                ' | ',
                                                                array_values($row['head_errors'])
                                                            )
                                                        ) ?>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="live-box">
                                                    Total:
                                                    <span class="live-total">
                                                        <?= Html::encode($row['total']) ?>
                                                    </span>
                                                    <span class="live-status">
                                                        <span class="label label-danger">
                                                            MISMATCH
                                                        </span>
                                                    </span>
                                                    <button
                                                        type="submit"
                                                        class="btn btn-xs btn-primary save-component-btn"
                                                        disabled
                                                    >
                                                        Save Adjustment
                                                    </button>
                                                </div>
                                            </form>

                                        <?php else: ?>
                                            <div class="component-row">
                                                <?php
                                                $labValues = [
                                                    ['DPVV', 'dpvv'],
                                                    ['LR', 'lab_record'],
                                                    ['ESLE', 'esle'],
                                                    ['AT', 'lab_attendance'],
                                                ];
                                                ?>

                                                <?php foreach ($labValues as $item): ?>
                                                    <div class="component-item">
                                                        <span class="component-label">
                                                            <?= Html::encode($item[0]) ?>
                                                        </span>
                                                        <span class="readonly-value">
                                                            <?= Html::encode($row[$item[1]]) ?>
                                                        </span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>

                                    <?php elseif ($row['display_type'] === 'INTERNSHIP'): ?>

                                        <?php if (!$row['match'] && !$locked): ?>
                                            <form
                                                method="post"
                                                action="<?= Url::to(['save-components']) ?>"
                                                class="btech-component-form"
                                                data-type="INTERNSHIP"
                                            >
                                                <?= Html::hiddenInput(
                                                    Yii::$app->request->csrfParam,
                                                    Yii::$app->request->csrfToken
                                                ) ?>
                                                <?= Html::hiddenInput(
                                                    'student_id',
                                                    $stuMast->stu_master_id
                                                ) ?>
                                                <?= Html::hiddenInput(
                                                    'semester',
                                                    $row['semester']
                                                ) ?>
                                                <?= Html::hiddenInput(
                                                    'subject_code',
                                                    $row['subject_code']
                                                ) ?>
                                                <?= Html::hiddenInput(
                                                    'instname',
                                                    $instname ?? ''
                                                ) ?>
                                                <?= Html::hiddenInput(
                                                    'pm',
                                                    $pm ?? ''
                                                ) ?>

                                                <input type="hidden" class="grade-min" value="<?= Html::encode($row['grade_min']) ?>">
                                                <input type="hidden" class="grade-max" value="<?= Html::encode($row['grade_max']) ?>">
                                                <input type="hidden" class="adjustment-min" value="<?= Html::encode($row['adjustment_min']) ?>">
                                                <input type="hidden" class="adjustment-max" value="<?= Html::encode($row['adjustment_max']) ?>">

                                                <div class="component-row">
                                                    <?php
                                                    $internshipInputs = [
                                                        'internship_internal' => ['INT', 55],
                                                        'internship_external' => ['EXT', 25],
                                                        'internship_attendance' => ['AT', 10],
                                                        'internship_quiz' => ['QZ', 10],
                                                    ];
                                                    ?>

                                                    <?php foreach ($internshipInputs as $field => $meta): ?>
                                                        <div class="component-item">
                                                            <span class="component-label">
                                                                <?= Html::encode($meta[0]) ?>
                                                            </span>
                                                            <input
                                                                type="number"
                                                                name="<?= Html::encode($field) ?>"
                                                                value="<?= Html::encode($row[$field]) ?>"
                                                                min="0"
                                                                max="<?= $meta[1] ?>"
                                                                step="1"
                                                                data-max="<?= $meta[1] ?>"
                                                                class="component-mark <?= isset($row['head_errors'][$field]) ? 'component-exceed' : '' ?>"
                                                                required
                                                            >
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>

                                                <?php if (!empty($row['head_errors'])): ?>
                                                    <div class="head-error">
                                                        <?= Html::encode(
                                                            implode(
                                                                ' | ',
                                                                array_values($row['head_errors'])
                                                            )
                                                        ) ?>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="live-box">
                                                    Total:
                                                    <span class="live-total">
                                                        <?= Html::encode($row['total']) ?>
                                                    </span>
                                                    <span class="live-status">
                                                        <span class="label label-danger">
                                                            MISMATCH
                                                        </span>
                                                    </span>
                                                    <button
                                                        type="submit"
                                                        class="btn btn-xs btn-primary save-component-btn"
                                                        disabled
                                                    >
                                                        Save Adjustment
                                                    </button>
                                                </div>
                                            </form>

                                        <?php else: ?>
                                            <div class="component-row">
                                                <?php
                                                $internshipValues = [
                                                    ['INT', 'internship_internal'],
                                                    ['EXT', 'internship_external'],
                                                    ['AT', 'internship_attendance'],
                                                    ['QZ', 'internship_quiz'],
                                                ];
                                                ?>

                                                <?php foreach ($internshipValues as $item): ?>
                                                    <div class="component-item">
                                                        <span class="component-label">
                                                            <?= Html::encode($item[0]) ?>
                                                        </span>
                                                        <span class="readonly-value">
                                                            <?= Html::encode($row[$item[1]]) ?>
                                                        </span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>

                                    <?php else: ?>
                                        <span class="text-danger">
                                            Unsupported subject type
                                        </span>
                                    <?php endif; ?>

                                </td>

                                <td class="text-center">
                                    <strong><?= Html::encode($row['total']) ?></strong>
                                    <?php if ($row['display_type'] === 'THEORY'): ?>
                                        <small>/200</small>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <?= Html::encode($row['full_mark']) ?>
                                </td>

                                <td class="text-center">
                                    <strong><?= Html::encode($row['grade']) ?></strong>
                                </td>

                                <td class="text-center">
                                    <?php if (
                                        $row['grade_min'] !== null &&
                                        $row['grade_max'] !== null
                                    ): ?>
                                        <?= Html::encode($row['grade_min']) ?>
                                        -
                                        <?= Html::encode($row['grade_max']) ?>
                                    <?php else: ?>
                                        <span class="label label-danger">
                                            NOT MAPPED
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <?php if ($row['match']): ?>
                                        <span class="label label-success">
                                            MATCH
                                        </span>
                                    <?php else: ?>
                                        <span class="label label-danger">
                                            MISMATCH
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>

            <?php endif; ?>
        </div>
    <?php endfor; ?>

    <div class="btech-panel">
        <div class="btech-body">

            <?php if ($locked): ?>
                <button
                    type="button"
                    class="btn btn-default"
                    disabled
                >
                    Final B.Tech TR Locked
                </button>

            <?php elseif ($allMatched): ?>

                <div class="alert alert-success">
                    All available Semester I-VIII subject marks are verified.
                    Draft keeps the TR editable. Final locks it.
                </div>

                <div class="final-actions">
                    <?= Html::beginForm(['submit'], 'post') ?>

                    <?= Html::hiddenInput(
                        'student_id',
                        $stuMast->stu_master_id
                    ) ?>

                    <?= Html::hiddenInput(
                        'submit_type',
                        'draft'
                    ) ?>

                    <?= Html::hiddenInput(
                        'instname',
                        $instname ?? ''
                    ) ?>

                    <?= Html::hiddenInput(
                        'pm',
                        $pm ?? ''
                    ) ?>

                    <?= Html::submitButton(
                        'Submit as Draft',
                        ['class' => 'btn btn-default']
                    ) ?>

                    <?= Html::endForm() ?>

                    <?= Html::beginForm(
                        ['submit'],
                        'post',
                        [
                            'onsubmit' =>
                                "return confirm('Final submission will lock the B.Tech TR. Continue?');"
                        ]
                    ) ?>

                    <?= Html::hiddenInput(
                        'student_id',
                        $stuMast->stu_master_id
                    ) ?>

                    <?= Html::hiddenInput(
                        'submit_type',
                        'final'
                    ) ?>

                    <?= Html::hiddenInput(
                        'instname',
                        $instname ?? ''
                    ) ?>

                    <?= Html::hiddenInput(
                        'pm',
                        $pm ?? ''
                    ) ?>

                    <?= Html::submitButton(
                        'Submit as Final',
                        ['class' => 'btn btn-primary']
                    ) ?>

                    <?= Html::endForm() ?>
                </div>

            <?php else: ?>

                <button
                    type="button"
                    class="btn btn-danger"
                    disabled
                >
                    Submission Blocked
                </button>

                <span style="margin-left:8px;color:#a94442">
                    Resolve every mismatch first.
                </span>

            <?php endif; ?>

            &nbsp;

            <?= Html::a(
                'Back',
                ['/academics/new-bulk-trsheet-download/tabulation'],
                ['class' => 'btn btn-default']
            ) ?>

        </div>
    </div>
</div>

<?php
$js = <<<JS
$('.btech-component-form').each(function () {
    var form = $(this);

    function number(selector) {
        var v = parseFloat(form.find(selector).val());
        return isNaN(v) ? 0 : v;
    }

    function validateHeads() {
        var valid = true;

        form.find('.component-mark').each(function () {
            var input = $(this);
            var value = parseFloat(input.val());
            var max = parseFloat(input.data('max'));

            input.removeClass('component-exceed');

            if (
                isNaN(value) ||
                value < 0 ||
                (!isNaN(max) && value > max)
            ) {
                valid = false;
                input.addClass('component-exceed');
            }
        });

        return valid;
    }

    function calculate() {
        var type = form.data('type');
        var total = 0;
        var headValid = validateHeads();

        if (type === 'THEORY') {
            /*
             * B.Tech theory is always /200 in this checker.
             * Sem 1-3 values are already normalized by the controller.
             */
            var mse50 = number('[name="mid_sem"]');

            var cie50 =
                number('[name="ssp"]') +
                number('[name="quiz"]') +
                number('[name="surprise_test"]') +
                number('[name="assignment"]') +
                number('[name="attendance"]');

            var ese = number('.fixed-ese');

            total = Math.round(
                mse50 +
                cie50 +
                ese
            );

            form.find('.live-mse').text(mse50);
            form.find('.live-cie').text(cie50);
        } else {
            form.find('.component-mark').each(function () {
                var value = parseFloat($(this).val());

                if (!isNaN(value)) {
                    total += value;
                }
            });

            total = Math.round(total);
        }

        form.find('.live-total').text(total);

        var gradeMin = parseFloat(
            form.find('.grade-min').val()
        );
        var gradeMax = parseFloat(
            form.find('.grade-max').val()
        );
        var adjustmentMin = parseFloat(
            form.find('.adjustment-min').val()
        );
        var adjustmentMax = parseFloat(
            form.find('.adjustment-max').val()
        );

        var gradeValid =
            !isNaN(gradeMin) &&
            !isNaN(gradeMax) &&
            total >= gradeMin &&
            total <= gradeMax;

        var originalValid =
            !isNaN(adjustmentMin) &&
            !isNaN(adjustmentMax) &&
            total >= adjustmentMin &&
            total <= adjustmentMax;

        var ok =
            headValid &&
            gradeValid &&
            originalValid;

        var button = form.find('.save-component-btn');
        var status = form.find('.live-status');

        if (ok) {
            status.html(
                '<span class="label label-success">MATCH</span>'
            );
            button.prop('disabled', false);
        } else {
            var message = '';

            if (!headValid) {
                message = 'Head limit exceeded';
            } else if (!gradeValid) {
                message = 'Total outside grade range';
            } else if (!originalValid) {
                message = 'Total outside original ±2';
            }

            status.html(
                '<span class="label label-danger">MISMATCH</span> ' +
                '<small style="color:#a94442">' +
                message +
                '</small>'
            );

            button.prop('disabled', true);
        }
    }

    form.find('.component-mark').on(
        'input change',
        calculate
    );

    calculate();
});
JS;

$this->registerJs($js);
