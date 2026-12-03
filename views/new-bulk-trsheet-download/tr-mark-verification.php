<?php
use yii\helpers\Html;
use yii\helpers\Url;
$this->title = 'TR Mark Verification';
$studentName = trim(
    $stuInf->stu_first_name . ' ' .
    $stuInf->stu_middle_name . ' ' .
    $stuInf->stu_last_name
);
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
$batchId = (int)$stuMast->stu_master_batch_id;
$requiredSubjectCount = null;
if ($batchId === 73) {
    $requiredSubjectCount = 42;
} elseif ($batchId === 72) {
    $requiredSubjectCount = 39;
}
$subjectCountValid = ($requiredSubjectCount === null || $totalSubjects === $requiredSubjectCount);
?>
<style>
.tr-verification-page {
    padding: 15px;
}
.tr-panel {
    background: #fff;
    border: 1px solid #ddd;
    margin-bottom: 15px;
}
.tr-panel-heading {
    background: #f5f5f5;
    border-bottom: 1px solid #ddd;
    padding: 12px 15px;
    font-size: 15px;
    font-weight: 600;
}
.tr-panel-body {
    padding: 15px;
}
.student-table {
    margin-bottom: 10px !important;
}
.summary-area {
    margin-bottom: 15px;
}
.summary-area .label {
    font-size: 12px;
    display: inline-block;
    padding: 7px 10px;
    margin-right: 5px;
}
.semester-title {
    margin-top: 22px;
    margin-bottom: 7px;
    padding: 8px 10px;
    font-weight: 600;
    background: #f7f7f7;
    border: 1px solid #ddd;
}
.tr-mark-table {
    font-size: 12px;
    margin-bottom: 0;
}
.tr-mark-table th {
    background: #f5f5f5;
    text-align: center;
    vertical-align: middle !important;
    white-space: nowrap;
}
.tr-mark-table td {
    vertical-align: middle !important;
}
.tr-mark-table .subject-name {
    min-width: 190px;
}
.component-box {
    min-width: 520px;
}
.component-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 7px;
}
.component-item {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    white-space: nowrap;
}
.component-label {
    font-size: 11px;
    font-weight: 600;
}
.component-mark {
    width: 55px !important;
    height: 27px;
    padding: 3px 5px;
    text-align: center;
    border: 1px solid #aaa;
    border-radius: 3px;
}
.component-exceed {
    border: 2px solid #d9534f !important;
    background: #fff1f1 !important;
    color: #a94442 !important;
    font-weight: 700;
}
.head-error-note {
    margin-top: 5px;
    font-size: 10px;
    color: #a94442;
    font-weight: 600;
}
.readonly-value {
    display: inline-block;
    min-width: 28px;
    padding: 3px 5px;
    text-align: center;
    font-weight: 600;
}
.fixed-mark-box {
    display: inline-block;
    min-width: 45px;
    padding: 4px 6px;
    background: #eee;
    border: 1px solid #ccc;
    border-radius: 3px;
    text-align: center;
    font-weight: 600;
}
.live-result-box {
    margin-top: 8px;
    padding-top: 7px;
    border-top: 1px dashed #ccc;
}
.live-total {
    font-size: 14px;
    font-weight: 700;
    margin-right: 10px;
}
.live-status {
    margin-right: 8px;
}
.save-component-btn {
    margin-left: 5px;
}
.status-match {
    color: #2e7d32;
    font-weight: 700;
}
.status-mismatch {
    color: #c62828;
    font-weight: 700;
}
.status-locked {
    color: #555;
    font-weight: 700;
}
.exact-note {
    margin-top: 4px;
    color: #777;
    font-size: 10px;
}
.final-actions {
    text-align: right;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #ddd;
}
.final-actions form {
    display: inline-block;
    margin-left: 7px;
}
.table-responsive {
    overflow-x: auto;
}
</style>
<div class="tr-verification-page">
    <!-- ============================================
         STUDENT INFORMATION
         ============================================ -->
    <div class="tr-panel">
        <div class="tr-panel-heading">
            TR Mark Verification
        </div>
        <div class="tr-panel-body">
            <table class="table table-bordered student-table">
                <tr>
                    <th style="width:160px;">
                        Registration No.
                    </th>
                    <td>
                        <strong>
                            <?= Html::encode(
                                $stuInf->stu_unique_id
                            ) ?>
                        </strong>
                    </td>
                    <th style="width:140px;">
                        Student Name
                    </th>
                    <td>
                        <strong>
                            <?= Html::encode(
                                strtoupper($studentName)
                            ) ?>
                        </strong>
                    </td>
                </tr>
                <tr>
                    <th>
                        Course ID
                    </th>
                    <td>
                        <?= (int)$stuMast->stu_master_course_id ?>
                    </td>
                    <th>
                        Batch ID
                    </th>
                    <td>
                        <?= (int)$stuMast->stu_master_batch_id ?>
                    </td>
                </tr>
            </table>
            <!-- ============================================
                 SUMMARY
                 ============================================ -->
            <div class="summary-area">
                <span class="label label-default">
                    Total Subjects:
                    <?= $totalSubjects ?>
                </span>
                <span class="label label-success">
                    Matched:
                    <?= $matchedSubjects ?>
                </span>
                <span class="label label-danger">
                    Mismatch:
                    <?= $mismatchSubjects ?>
                </span>
            </div>
            <?php if ($locked): ?>
                <div class="alert alert-info" style="margin-bottom:0;">
                    <strong>Final TR Locked.</strong>
                    This student's TR has already been submitted as Final.
                    Component editing is disabled.
                </div>
            <?php elseif (!$subjectCountValid): ?>
                <div class="alert alert-danger" style="margin-bottom:0;">
                    <strong>Subject Count Verification Failed.</strong>
                  This  Batch requires exactly <strong><?= $requiredSubjectCount ?></strong> subjects, but <strong><?= $totalSubjects ?></strong> subjects were found. TR submission is blocked.
                </div>
            <?php elseif ($allMatched): ?>
                <div class="alert alert-success" style="margin-bottom:0;">
                    <strong>TR Mark Verification Successful.</strong>
                    All subject totals are within their respective grade ranges.
                    You can now submit this TR as Draft or Final.
                </div>
            <?php else: ?>
                <div class="alert alert-danger" style="margin-bottom:0;">
                    <strong>TR Mark Mismatch Found.</strong>
                    Edit the component marks only for the highlighted mismatch
                    subjects. The calculated total must fall within the displayed
                    grade range before the adjustment can be saved.
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- ============================================
         SEMESTER / SUBJECT TABLE
         ============================================ -->
    <?php
    $currentSemester = null;
    foreach ($rows as $row):
        if ($currentSemester !== $row['semester']):
            /*
             * Close previous semester table.
             */
            if ($currentSemester !== null):
    ?>
                </tbody>
                </table>
                </div>
                </div>
            <?php endif; ?>
            <?php
            $currentSemester = $row['semester'];
            ?>
            <div class="semester-title">
                Semester -
                <?= Html::encode($currentSemester) ?>
            </div>
            <div class="tr-panel">
                <div class="table-responsive">
                    <table class="
                        table
                        table-bordered
                        table-condensed
                        tr-mark-table
                    ">
                        <thead>
                        <tr>
                            <th style="width:40px;">
                                Sl.
                            </th>
                            <th>
                                Subject Code
                            </th>
                            <th>
                                Subject Name
                            </th>
                            <th>
                                CR
                            </th>
                            <th>
                                Type
                            </th>
                            <th>
                                Assessment Components
                            </th>
                            <th>
                                Total
                            </th>
                            <th>
                                TM
                            </th>
                            <th>
                                Grade
                            </th>
                            <th>
                                Grade Range
                            </th>
                            <th>
                                Status
                            </th>
                        </tr>
                        </thead>
                        <tbody>
        <?php endif; ?>
        <?php
        if (!isset($semesterSl[$currentSemester])) {
            $semesterSl[$currentSemester] = 0;
        }
        $semesterSl[$currentSemester]++;
        $rowClass = !empty($row['match'])
            ? 'success'
            : 'danger';
        ?>
        <tr class="<?= $rowClass ?>">
            <!-- SL -->
            <td class="text-center">
                <?= $semesterSl[$currentSemester] ?>
            </td>
            <!-- SUBJECT CODE -->
            <td>
                <strong>
                    <?= Html::encode(
                        $row['subject_code']
                    ) ?>
                </strong>
            </td>
            <!-- SUBJECT NAME -->
            <td class="subject-name">
                <?= Html::encode(
                    $row['subject_name']
                ) ?>
            </td>
            <!-- CREDIT -->
            <td class="text-center">
                <?= Html::encode(
                    $row['subject_credit']
                ) ?>
            </td>
            <!-- TYPE -->
            <td class="text-center">
                <?= Html::encode(
                    $row['display_type']
                ) ?>
            </td>
            <!-- ========================================
                 COMPONENTS
                 ======================================== -->
            <td class="component-box">
                <!-- ====================================
                     NORMAL THEORY
                     ==================================== -->
                <?php if ($row['display_type'] === 'T'): ?>
                    <?php if (
                        !$row['match'] &&
                        !$locked
                    ): ?>
                        <form
                            method="post"
                            action="<?= Url::to([
                                'save-tr-components'
                            ]) ?>"
                            class="tr-component-form"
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
                            <?= Html::hiddenInput(
                                'grade_min',
                                $row['grade_min'],
                                [
                                    'class' => 'grade-min'
                                ]
                            ) ?>
                            <?= Html::hiddenInput(
                                'grade_max',
                                $row['grade_max'],
                                [
                                    'class' => 'grade-max'
                                ]
                            ) ?>
                            <?= Html::hiddenInput(
                                'end_sem_fixed',
                                $row['end_sem'],
                                [
                                    'class' => 'fixed-mark'
                                ]
                            ) ?>
                            <div class="component-row">
                                <div class="component-item">
                                    <span class="component-label">
                                        MSE
                                    </span>
                                    <input
                                        type="number"
                                        name="mid_sem"
                                        value="<?= Html::encode(
                                            $row['mid_sem']
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['mid_sem']) ? 'component-exceed' : '' ?>" data-max="50" min="0" max="50"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        SSP
                                    </span>
                                    <input
                                        type="number"
                                        name="ssp"
                                        value="<?= Html::encode(
                                            $row['ssp']
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['ssp']) ? 'component-exceed' : '' ?>" data-max="15" min="0" max="15"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        QZ
                                    </span>
                                    <input
                                        type="number"
                                        name="quiz"
                                        value="<?= Html::encode(
                                            $row['quiz']
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['quiz']) ? 'component-exceed' : '' ?>" data-max="10" min="0" max="10"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        AS
                                    </span>
                                    <input
                                        type="number"
                                        name="assignment"
                                        value="<?= Html::encode(
                                            $row['assignment']
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['assignment']) ? 'component-exceed' : '' ?>" data-max="10" min="0" max="10"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        AT
                                    </span>
                                    <input
                                        type="number"
                                        name="attendance"
                                        value="<?= Html::encode(
                                            $row['attendance']
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['attendance']) ? 'component-exceed' : '' ?>" data-max="15" min="0" max="15"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        ESE
                                    </span>
                                    <span class="fixed-mark-box">
                                        <?= Html::encode(
                                            $row['end_sem']
                                        ) ?>
                                    </span>
                                </div>
                            </div>
                            <?php if (!empty($row['head_errors'])): ?>
                                <div class="head-error-note">
                                    <?= Html::encode(implode(' | ', array_values($row['head_errors']))) ?>
                                </div>
                            <?php endif; ?>
                            <div class="live-result-box">
                                Total:
                                <span class="live-total">
                                    <?= Html::encode(
                                        $row['total']
                                    ) ?>
                                </span>
                                <span class="live-status">
                                    <span class="label label-danger">
                                        MISMATCH
                                    </span>
                                </span>
                                <button
                                    type="submit"
                                    class="
                                        btn
                                        btn-xs
                                        btn-primary
                                        save-component-btn
                                    "
                                    disabled
                                >
                                    Save Adjustment
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="component-row">
                            <div class="component-item">
                                <span class="component-label">
                                    MSE
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row['mid_sem']
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    SSP
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row['ssp']
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    QZ
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row['quiz']
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    AS
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row['assignment']
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    AT
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row['attendance']
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    ESE
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row['end_sem']
                                    ) ?>
                                </span>
                            </div>
                        </div>
                    <?php endif; ?>
                <!-- ====================================
                     ONLY END SEM THEORY
                     ==================================== -->
                <?php elseif (
                    $row['display_type'] === 'T-ESE'
                ): ?>
                    <div class="component-row">
                        <div class="component-item">
                            <span class="component-label">
                                ESE
                            </span>
                            <span class="fixed-mark-box">
                                <?= Html::encode(
                                    $row['end_sem']
                                ) ?>
                            </span>
                        </div>
                    </div>
                <!-- ====================================
                     NORMAL LAB
                     ==================================== -->
                <?php elseif (
                    $row['display_type'] === 'LAB'
                ): ?>
                    <?php if (
                        !$row['match'] &&
                        !$locked
                    ): ?>
                        <form
                            method="post"
                            action="<?= Url::to([
                                'save-tr-components'
                            ]) ?>"
                            class="tr-component-form"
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
                            <?= Html::hiddenInput(
                                'grade_min',
                                $row['grade_min'],
                                [
                                    'class' => 'grade-min'
                                ]
                            ) ?>
                            <?= Html::hiddenInput(
                                'grade_max',
                                $row['grade_max'],
                                [
                                    'class' => 'grade-max'
                                ]
                            ) ?>
                            <div class="component-row">
                                <div class="component-item">
                                    <span class="component-label">
                                        DPVV
                                    </span>
                                    <input
                                        type="number"
                                        name="dpvv"
                                        value="<?= Html::encode(
                                            $row['dpvv']
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['dpvv']) ? 'component-exceed' : '' ?>" data-max="40" min="0" max="40"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        LR
                                    </span>
                                    <input
                                        type="number"
                                        name="lab_record"
                                        value="<?= Html::encode(
                                            $row['lab_record']
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['lab_record']) ? 'component-exceed' : '' ?>" data-max="20" min="0" max="20"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        ESLE
                                    </span>
                                    <input
                                        type="number"
                                        name="esle"
                                        value="<?= Html::encode(
                                            $row['esle']
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['esle']) ? 'component-exceed' : '' ?>" data-max="30" min="0" max="30"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        AT
                                    </span>
                                    <input
                                        type="number"
                                        name="lab_attendance"
                                        value="<?= Html::encode(
                                            $row['lab_attendance']
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['lab_attendance']) ? 'component-exceed' : '' ?>" data-max="10" min="0" max="10"
                                        step="1"
                                        required
                                    >
                                </div>
                            </div>
                            <?php if (!empty($row['head_errors'])): ?>
                                <div class="head-error-note">
                                    <?= Html::encode(implode(' | ', array_values($row['head_errors']))) ?>
                                </div>
                            <?php endif; ?>
                            <div class="live-result-box">
                                Total:
                                <span class="live-total">
                                    <?= Html::encode(
                                        $row['total']
                                    ) ?>
                                </span>
                                <span class="live-status">
                                    <span class="label label-danger">
                                        MISMATCH
                                    </span>
                                </span>
                                <button
                                    type="submit"
                                    class="
                                        btn
                                        btn-xs
                                        btn-primary
                                        save-component-btn
                                    "
                                    disabled
                                >
                                    Save Adjustment
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="component-row">
                            <div class="component-item">
                                <span class="component-label">
                                    DPVV
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row['dpvv']
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    LR
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row['lab_record']
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    ESLE
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row['esle']
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    AT
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row['lab_attendance']
                                    ) ?>
                                </span>
                            </div>
                        </div>
                    <?php endif; ?>
                <!-- ====================================
                     INTERNSHIP
                     ==================================== -->
                <?php elseif (
                    $row['display_type'] === 'INTERNSHIP'
                ): ?>
                    <?php if (
                        !$row['match'] &&
                        !$locked
                    ): ?>
                        <form
                            method="post"
                            action="<?= Url::to([
                                'save-tr-components'
                            ]) ?>"
                            class="tr-component-form"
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
                            <?= Html::hiddenInput(
                                'grade_min',
                                $row['grade_min'],
                                [
                                    'class' => 'grade-min'
                                ]
                            ) ?>
                            <?= Html::hiddenInput(
                                'grade_max',
                                $row['grade_max'],
                                [
                                    'class' => 'grade-max'
                                ]
                            ) ?>
                            <div class="component-row">
                                <div class="component-item">
                                    <span class="component-label">
                                        INT
                                    </span>
                                    <input
                                        type="number"
                                        name="internship_internal"
                                        value="<?= Html::encode(
                                            $row[
                                                'internship_internal'
                                            ]
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['internship_internal']) ? 'component-exceed' : '' ?>" data-max="55" min="0" max="55"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        EXT
                                    </span>
                                    <input
                                        type="number"
                                        name="internship_external"
                                        value="<?= Html::encode(
                                            $row[
                                                'internship_external'
                                            ]
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['internship_external']) ? 'component-exceed' : '' ?>" data-max="25" min="0" max="25"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        AT
                                    </span>
                                    <input
                                        type="number"
                                        name="internship_attendance"
                                        value="<?= Html::encode(
                                            $row[
                                                'internship_attendance'
                                            ]
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['internship_attendance']) ? 'component-exceed' : '' ?>" data-max="10" min="0" max="10"
                                        step="1"
                                        required
                                    >
                                </div>
                                <div class="component-item">
                                    <span class="component-label">
                                        QZ
                                    </span>
                                    <input
                                        type="number"
                                        name="internship_quiz"
                                        value="<?= Html::encode(
                                            $row[
                                                'internship_quiz'
                                            ]
                                        ) ?>"
                                        class="component-mark <?= isset($row['head_errors']['internship_quiz']) ? 'component-exceed' : '' ?>" data-max="10" min="0" max="10"
                                        step="1"
                                        required
                                    >
                                </div>
                            </div>
                            <?php if (!empty($row['head_errors'])): ?>
                                <div class="head-error-note">
                                    <?= Html::encode(implode(' | ', array_values($row['head_errors']))) ?>
                                </div>
                            <?php endif; ?>
                            <div class="live-result-box">
                                Total:
                                <span class="live-total">
                                    <?= Html::encode(
                                        $row['total']
                                    ) ?>
                                </span>
                                <span class="live-status">
                                    <span class="label label-danger">
                                        MISMATCH
                                    </span>
                                </span>
                                <button
                                    type="submit"
                                    class="
                                        btn
                                        btn-xs
                                        btn-primary
                                        save-component-btn
                                    "
                                    disabled
                                >
                                    Save Adjustment
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="component-row">
                            <div class="component-item">
                                <span class="component-label">
                                    INT
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row[
                                            'internship_internal'
                                        ]
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    EXT
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row[
                                            'internship_external'
                                        ]
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    AT
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row[
                                            'internship_attendance'
                                        ]
                                    ) ?>
                                </span>
                            </div>
                            <div class="component-item">
                                <span class="component-label">
                                    QZ
                                </span>
                                <span class="readonly-value">
                                    <?= Html::encode(
                                        $row[
                                            'internship_quiz'
                                        ]
                                    ) ?>
                                </span>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <!-- TOTAL -->
            <td class="text-center">
                <strong>
                    <?= Html::encode(
                        $row['total']
                    ) ?>
                </strong>
            </td>
            <!-- FULL MARK -->
            <td class="text-center">
                <?= Html::encode(
                    $row['full_mark']
                ) ?>
            </td>
            <!-- GRADE -->
            <td class="text-center">
                <strong>
                    <?= Html::encode(
                        $row['grade']
                    ) ?>
                </strong>
            </td>
            <!-- GRADE RANGE -->
            <td class="text-center">
                <?php if (
                    $row['grade_min'] !== null &&
                    $row['grade_max'] !== null
                ): ?>
                    <?= Html::encode(
                        $row['grade_min']
                    ) ?>
                    -
                    <?= Html::encode(
                        $row['grade_max']
                    ) ?>
                <?php else: ?>
                    <span class="label label-danger">
                        NOT MAPPED
                    </span>
                <?php endif; ?>
            </td>
            <!-- STATUS -->
            <td class="text-center">
                <?php if ($locked): ?>
                    <?php if ($row['match']): ?>
                        <span class="label label-success">
                            MATCH
                        </span>
                    <?php else: ?>
                        <span class="label label-danger">
                            MISMATCH
                        </span>
                    <?php endif; ?>
                <?php elseif ($row['match']): ?>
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
    <!-- CLOSE LAST SEMESTER -->
    <?php if ($currentSemester !== null): ?>
        </tbody>
        </table>
        </div>
        </div>
    <?php endif; ?>
    <!-- ============================================
         SUBMIT BUTTONS
         ============================================ -->
    <div class="tr-panel">
        <div class="tr-panel-body">
            <?php if ($locked): ?>
                <button
                    type="button"
                    class="btn btn-default"
                    disabled
                >
                    Final TR Locked
                </button>
<?php if ($locked): ?>
    <?= Html::a(
        '<span class="glyphicon glyphicon-download-alt"></span> Download Final TR',
        [
            'download-registrar-tr',
            'studentId' => $stuMast->stu_master_id,
            'instname' => $instname ?? '',
        ],
        [
            'class' => 'btn btn-success',
            'target' => '_blank',
        ]
    ) ?>
<?php endif; ?>
            <?php elseif ($allMatched && $subjectCountValid): ?>
                <div class="alert alert-success">
                    All active subject marks are verified.
                    Choose Draft if you want to edit/refresh this TR later,
                    or Final to permanently lock it.
                </div>
                <div class="final-actions">
                    <!-- DRAFT -->
                    <?= Html::beginForm(
                        ['submit-tr-verification'],
                        'post',
                        [
                            'style' =>
                                'display:inline-block;'
                        ]
                    ) ?>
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
                        '<span class="glyphicon glyphicon-floppy-disk"></span> Submit as Draft',
                        [
                            'class' =>
                                'btn btn-default'
                        ]
                    ) ?>
                    <?= Html::endForm() ?>
                    <!-- FINAL -->
                    <?= Html::beginForm(
                        ['submit-tr-verification'],
                        'post',
                        [
                            'style' =>
                                'display:inline-block;',
                            'onsubmit' =>
                                "return confirm('Final submission will lock this TR and editing will no longer be allowed. Continue?');"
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
                        '<span class="glyphicon glyphicon-lock"></span> Submit as Final',
                        [
                            'class' =>
                                'btn btn-primary'
                        ]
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
                <span style="margin-left:10px;color:#a94442;">
                    <?php if (!$subjectCountValid): ?>
                      This  Batch  requires exactly <?= $requiredSubjectCount ?> subjects. Currently <?= $totalSubjects ?> subjects found.
                    <?php else: ?>
                        Resolve all mark/grade mismatches first.
                    <?php endif; ?>
                </span>
            <?php endif; ?>
            &nbsp;
            <?= Html::a(
                'Back',
                ['tabulation'],
                [
                    'class' =>
                        'btn btn-default'
                ]
            ) ?>
        </div>
    </div>
</div>
<?php
/*
 * ==============================================================
 * LIVE COMPONENT TOTAL CALCULATION
 * ==============================================================
 *
 * Theory:
 * MSE + SSP + QZ + AS + AT + fixed ESE
 *
 * Lab:
 * DPVV + LR + ESLE + AT
 *
 * Internship:
 * INT + EXT + AT + QZ
 *
 * Save button becomes active ONLY when total
 * belongs to the stored grade range.
 */
$js = <<<JS
$('.tr-component-form').each(function () {
    var form = $(this);
    function calculateTrTotal()
    {
        var total = 0;
        var headValid = true;
        var headMessage = '';

        form.find('.component-mark').each(function () {
            var input = $(this);
            var value = parseFloat(input.val());
            var max = parseFloat(input.data('max'));

            input.removeClass('component-exceed');

            if (!isNaN(value)) {
                total += value;
            }

            if (isNaN(value) || value < 0 || (!isNaN(max) && value > max)) {
                headValid = false;
                input.addClass('component-exceed');
                if (headMessage === '') {
                    headMessage = 'One or more component marks exceed the allowed maximum';
                }
            }
        });

        var fixedMark = parseFloat(form.find('.fixed-mark').val());
        if (!isNaN(fixedMark)) {
            total += fixedMark;
        }

        total = Math.round(total);
        form.find('.live-total').text(total);

        var gradeMin = parseFloat(form.find('.grade-min').val());
        var gradeMax = parseFloat(form.find('.grade-max').val());
        var gradeValid = !isNaN(gradeMin) && !isNaN(gradeMax) && total >= gradeMin && total <= gradeMax;
        var button = form.find('.save-component-btn');
        var status = form.find('.live-status');

        if (gradeValid && headValid) {
            status.html('<span class="label label-success">MATCH</span>');
            button.prop('disabled', false);
        } else {
            var msg = !headValid ? headMessage : 'Total does not match grade range';
            status.html('<span class="label label-danger">MISMATCH</span> <small style="color:#a94442;">' + msg + '</small>');
            button.prop('disabled', true);
        }
    }

    form.find('.component-mark').on('input change', calculateTrTotal);
    calculateTrTotal();
});
JS;
$this->registerJs($js);
?>