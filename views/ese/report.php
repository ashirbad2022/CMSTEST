<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $rows array */
/* @var $subjects array */
/* @var $batchSemesterList array */
/* @var $currentBatchSemester string */

$this->title = 'Batch-Semester Attendance / MP Report';
?>

<h2><?= Html::encode($this->title) ?></h2>

<div class="batch-semester-filter" style="margin-bottom:20px;">
    <?= Html::beginForm(['abstract'], 'get') ?>
    <?= Html::dropDownList(
        'batchSemester',
        $currentBatchSemester,
        $batchSemesterList,
        ['class' => 'form-control', 'style'=>'width:300px; display:inline-block;', 'onchange' => 'this.form.submit()']
    ) ?>
    <?= Html::endForm() ?>
</div>

<div style="margin-bottom:10px;">
    <strong>Total Students:</strong> <?= count($rows) ?>
</div>

<div class="report-table" style="overflow-x:auto;">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Registration No.</th>
                <th>Student Name</th>
                <?php foreach ($subjects as $sub): ?>
                    <th><?= Html::encode($sub) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rows)): ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= Html::encode($row['registration_no']) ?></td>
                        <td><?= Html::encode($row['student_name']) ?></td>
                       <?php foreach ($subjects as $sub): ?>
    <td style="text-align:center;">
        <?php 
        if(isset($row[$sub])) {
            if($row[$sub] === 'Absent') {
                echo '<span style="color:red">Absent</span>';
            } elseif($row[$sub] === 'MP') {
                echo '<span style="color:purple">MP</span>';
            } else {
                echo Html::encode($row[$sub]);
            }
        }
        ?>
    </td>
<?php endforeach; ?>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= 2 + count($subjects) ?>" style="text-align:center;">No records found for this batch-semester.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
