<?php
use yii\helpers\Html;

$dates = [];
$start = strtotime($fromdate);
$end = strtotime($todate);

while ($start <= $end) {
    $dates[] = date('Y-m-d', $start);
    $start = strtotime("+1 day", $start);
}
?>

<h3>Student Biometric Attendance</h3>

<p>
    <span style="color:green;font-weight:bold;">P = Present</span> |
    <span style="color:red;">A = Absent</span>
</p>

<div style="overflow-x:auto;">
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Student Name</th>

            <?php foreach ($dates as $d): ?>
                <th><?= date('d-m', strtotime($d)) ?></th>
            <?php endforeach; ?>

            <th>Total P</th>
            <th>Total A</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($student_data as $stu): 

        $uid = $stu['stu_master_user_id'];
        $present = 0;
        $absent = 0;
    ?>

    <tr>
        <td>
            <?= $stu['stu_first_name'] . ' ' . $stu['stu_last_name'] ?>
        </td>

        <?php foreach ($dates as $d): ?>

            <?php if (isset($attendanceData[$uid][$d])): 
                $in  = $attendanceData[$uid][$d]['in'];
                $out = $attendanceData[$uid][$d]['out'];
            ?>
                <td style="text-align:center; font-size:11px; color:green;">
                    <b>P</b><br>
                    <?= date('h:i A', strtotime($in)) ?><br>
                    <?= $out ? date('h:i A', strtotime($out)) : '-' ?>
                </td>
                <?php $present++; ?>

            <?php else: ?>
                <td style="text-align:center; color:red;">
                    <b>A</b>
                </td>
                <?php $absent++; ?>
            <?php endif; ?>

        <?php endforeach; ?>

        <td><b><?= $present ?></b></td>
        <td><b><?= $absent ?></b></td>

    </tr>

    <?php endforeach; ?>
    </tbody>
</table>
</div>