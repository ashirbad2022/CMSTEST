<?php
use yii\helpers\Html;

$this->title = "Batch & Semester – Absent/Debarred Summary";
?>

<h3><b>Absent & Debarred Summary – Batch & Semester Wise</b></h3>

<table class="table table-bordered table-striped">
    <tr>
        <th class="text-center">SI No.</th>
        <th class="text-center">Batch</th>
        <th class="text-center">Semester</th>
        <th class="text-center">Total Absent + Debarred</th>
        <th class="text-center">Action</th>
    </tr>

<?php
$sl = 1;
foreach ($list as $item) {

    // batch name
    $batchName = $item->batchBy->batch_name ?? $item->shst_batch_id;

    // COUNT absent + debarred for this batch+semester
    $count = \app\modules\academics\models\ModularTestAttendance::find()
        ->where([
            'shst_batch_id' => $item->shst_batch_id,
            'shst_semester' => $item->shst_semester,
            'student_attendance_present_absent' => [2, 3]  // absent + debarred
        ])
        ->count();
?>
    <tr>
        <td class="text-center"><?= $sl++ ?></td>
        <td class="text-center"><?= $batchName ?></td>
        <td class="text-center"><?= $item->shst_semester ?></td>

        <td class="text-center"><b><?= $count ?></b></td>

        <td class="text-center">
            <?= Html::a(
                'View Students',
                [
                    'absent-summary',
                    'batch' => $item->shst_batch_id,
                    'sem'   => $item->shst_semester
                ],
                ['class' => 'btn btn-warning btn-xs']
            ) ?>
        </td>
    </tr>

<?php } ?>

</table>
