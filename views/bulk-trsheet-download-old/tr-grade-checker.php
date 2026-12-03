<?php

use yii\helpers\Html;

$this->title = 'TR Sheet Grade Verification';

$studentName = trim(
    $stuInf->stu_first_name . ' ' .
    $stuInf->stu_middle_name . ' ' .
    $stuInf->stu_last_name
);

$total = count($gradeVerification);
$matched = 0;
$mismatched = 0;

foreach ($gradeVerification as $row) {
    if ($row['match']) {
        $matched++;
    } else {
        $mismatched++;
    }
}

/*
 * SGPA COUNT
 */
$totalSgpa = count($sgpaVerification);
$matchedSgpa = 0;
$mismatchedSgpa = 0;

foreach ($sgpaVerification as $row) {
    if ($row['match']) {
        $matchedSgpa++;
    } else {
        $mismatchedSgpa++;
    }
}
?>

<div class="container-fluid">

    <div class="panel panel-default">

        <div class="panel-heading">
            <strong>TR Sheet Maker-Checker</strong>
        </div>

        <div class="panel-body">

            <table class="table table-bordered" style="margin-bottom:15px;">
                <tr>
                    <th style="width:180px;">Registration No.</th>
                    <td>
                        <?= Html::encode($stuInf->stu_unique_id) ?>
                    </td>

                    <th style="width:150px;">Student Name</th>
                    <td>
                        <?= Html::encode(strtoupper($studentName)) ?>
                    </td>
                </tr>
            </table>


          <?php if (!$hasMismatch): ?>

    <div class="alert alert-success">
        <strong>Verification Successful.</strong>
        All subject grades and semester SGPA values match
        the results currently visible to the student.
    </div>

<?php else: ?>

    <div class="alert alert-danger">
        <strong>Verification Mismatch Found.</strong>

        <?php if ($mismatched > 0): ?>
            <?= $mismatched ?> subject grade(s) mismatch.
        <?php endif; ?>

        <?php if ($mismatchedSgpa > 0): ?>
            <?= $mismatchedSgpa ?> semester SGPA value(s) mismatch.
        <?php endif; ?>

        Please verify the highlighted records before generating the TR Sheet.
    </div>

<?php endif; ?>


          <div style="margin-bottom:15px;">

    <span class="label label-success">
        Grade Matched: <?= $matched ?>
    </span>

    &nbsp;

    <span class="label label-danger">
        Grade Mismatch: <?= $mismatched ?>
    </span>

    &nbsp;

    <span class="label label-success">
        SGPA Matched: <?= $matchedSgpa ?>
    </span>

    &nbsp;

    <span class="label label-danger">
        SGPA Mismatch: <?= $mismatchedSgpa ?>
    </span>

</div>

<h4 style="margin-top:0;">
    SGPA Verification
</h4>

<div class="table-responsive">

<table class="table table-bordered table-condensed">

    <thead>
        <tr style="background:#f5f5f5;">
            <th style="width:100px;">Semester</th>
            <th style="width:150px;">TR Sheet SGPA</th>
            <th style="width:180px;">Student Visible SGPA</th>
            <th style="width:120px;">Status</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($sgpaVerification as $row): ?>

        <tr style="
            background:
            <?= $row['match'] ? '#e8f5e9' : '#ffebee' ?>;
        ">

            <td class="text-center">
                <?= Html::encode($row['semester']) ?>
            </td>

            <td class="text-center">

                <strong>
                    <?php
                    if ($row['tr_sgpa'] !== null) {
                        echo number_format(
                            $row['tr_sgpa'],
                            2
                        );
                    } else {
                        echo '<span style="color:red;">NOT FOUND</span>';
                    }
                    ?>
                </strong>

            </td>

            <td class="text-center">

                <strong>
                    <?php
                    if ($row['student_sgpa'] !== null) {
                        echo number_format(
                            $row['student_sgpa'],
                            2
                        );
                    } else {
                        echo '<span style="color:red;">NOT FOUND</span>';
                    }
                    ?>
                </strong>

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
            <div class="table-responsive">

                <table class="table table-bordered table-condensed">

                    <thead>
                        <tr style="background:#f5f5f5;">
                            <th style="width:60px;">Sl.</th>
                            <th style="width:90px;">Semester</th>
                            <th style="width:150px;">Subject Code</th>
                            <th>Subject Name</th>
                            <th style="width:130px;">
                                TR Sheet Grade
                            </th>
                            <th style="width:150px;">
                                Student Visible Grade
                            </th>
                            <th style="width:110px;">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $sl = 1;

                    foreach ($gradeVerification as $row):
                        $background = $row['match']
                            ? '#e8f5e9'
                            : '#ffebee';
                    ?>

                        <tr style="background:<?= $background ?>;">

                            <td class="text-center">
                                <?= $sl++ ?>
                            </td>

                            <td class="text-center">
                                <?= Html::encode($row['semester']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= Html::encode($row['subject_code']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= Html::encode($row['subject_name']) ?>
                            </td>

                            <td class="text-center">
                                <strong>
                                    <?= Html::encode(
                                        $row['tr_grade'] ?: '-'
                                    ) ?>
                                </strong>
                            </td>

                            <td class="text-center">
                                <strong>
                                    <?php
                                    if ($row['student_grade'] === null) {
                                        echo '<span style="color:#c00;">NOT FOUND</span>';
                                    } else {
                                        echo Html::encode(
                                            $row['student_grade']
                                        );
                                    }
                                    ?>
                                </strong>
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


            <hr>


            <?php if (!$hasMismatch): ?>

                <?= Html::beginForm(
                    ['tabulation-pdf'],
                    'post',
                    [
                        'target' => '_blank',
                        'style' => 'display:inline-block;'
                    ]
                ) ?>

                <?= Html::hiddenInput(
                    'stu',
                    $stuMast->stu_master_id
                ) ?>

                <?= Html::hiddenInput(
                    'instname',
                    $instname
                ) ?>

                <?= Html::hiddenInput(
                    'pm',
                    $pm
                ) ?>

                <?= Html::hiddenInput(
                    'maker_checked',
                    '1'
                ) ?>

                <?= Html::submitButton(
                    '<span class="glyphicon glyphicon-download-alt"></span> Generate TR Sheet',
                    [
                        'class' => 'btn btn-success',
                    ]
                ) ?>

                <?= Html::endForm() ?>

            <?php else: ?>

                <button
                    type="button"
                    class="btn btn-danger"
                    disabled
                >
                    TR Sheet Generation Blocked
                </button>

                <span style="margin-left:10px;color:#a94442;">
                    Resolve the grade mismatch first.
                </span>

            <?php endif; ?>


            &nbsp;

            <?= Html::a(
                'Back',
                ['tabulation'],
                [
                    'class' => 'btn btn-default'
                ]
            ) ?>

        </div>

    </div>

</div>