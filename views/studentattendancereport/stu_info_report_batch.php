<?php
ini_set('max_execution_time', 0);

use yii\helpers\Html;
use app\modules\student\models\StuGuardians;
use app\modules\employee\models\EmpMaster;
use app\modules\employee\models\EmpInfo;
use app\modules\academics\models\StudentAttendance;
use \aayushmhu\htmltocsv\ExportButton;

$this->title = Yii::t('report', 'Student Attendance Report');
$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = "Batch-wise Attendance Summary";
$this->params['breadcrumbs'][] = $fromdate . " to " . $todate;
?>

<div class="row">
<div class="col-xs-12">

<div class="box box-primary">
<div class="box-header with-border">

<h3 class="box-title">
    <i class="fa fa-info-circle"></i> Batch-wise Attendance Summary
</h3>

<div class="box-tools pull-right">

<?= Html::a(
    '<i class="fa fa-arrow-circle-left"></i> Back',
    ['stuinforeportbatch'],
    ['class'=>'btn btn-default btn-sm']
); ?>

<?= ExportButton::widget([
    'tableid' => 'tbl',
    'filename' => 'Student_Attendance_Report',
    'options' => [
        'class' => 'btn btn-primary btn-sm',
    ],
]); ?>

</div>
</div>

<div class="box-body table-responsive no-padding">

<table class="table table-bordered table-striped" id="tbl">
<thead>
<tr>
    <th>Sl</th>
    <th>Registration No.</th>
    <th>Student Name</th>
    <th>Section</th>
    <th>House</th>
    <th>Hostel Room</th>
    <th>Group</th>
    <th>Student Mobile</th>
    <th>Email</th>
    <th>Father Mobile</th>
    <th>Mentor</th>
    <th>Mentor Mobile</th>
    <th>Total Classes</th>
    <th>Attended</th>
    <th style="cursor:pointer" id="sortAttendance">
    % Attendance ⬍
</th>

</tr>
</thead>
<tbody>
<?php if (!empty($student_data)): ?>

<?php $sl = 1; foreach ($student_data as $sd): ?>

<?php
// Father details
$guard = StuGuardians::find()
    ->where([
        'guardia_stu_master_id' => $sd['stu_master_id'],
        'guardian_relation' => 'Father'
    ])->one();

// Mentor
$mentorName   = '-';
$mentorMobile = '-';

if (!empty($sd['mentor_id'])) {
    $emp = EmpMaster::find()
        ->where(['emp_master_user_id' => $sd['mentor_id']])
        ->one();

    if ($emp) {
        $einfo = EmpInfo::find()
            ->where(['emp_info_emp_master_id' => $emp->emp_master_id])
            ->one();

        if ($einfo) {
            $mentorName = trim(
                $einfo->emp_first_name . ' ' .
                $einfo->emp_middle_name . ' ' .
                $einfo->emp_last_name
            );
            $mentorMobile = $einfo->emp_mobile_no ?: '-';
        }
    }
}
// Attendance
$totalClasses = StudentAttendance::find()
    ->where(['student_attendance_user_id' => $sd['stu_master_user_id']])
    ->andWhere(['between', 'student_attendance_date',
        Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd'),
        Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')
    ])->count();

$attended = StudentAttendance::find()
    ->where([
        'student_attendance_user_id' => $sd['stu_master_user_id'],
        'student_attendance_present_absent' => 0
    ])
    ->andWhere(['between', 'student_attendance_date',
        Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd'),
        Yii::$app->formatter->asDate($todate, 'yyyy-MM-dd')
    ])->count();

$percentage = ($totalClasses > 0)
    ? round(($attended / $totalClasses) * 100, 2) . '%'
    : '-';
    
$sectionName = '-';
if (!empty($sd['stu_master_section_id'])) {
    $section = \app\modules\course\models\SectionDefined::find()
        ->where(['sid' => $sd['stu_master_section_id']])
        ->one();
    if ($section) {
        $sectionName = $section->section_name;
    }
}

// House
$houseName = '-';
if (!empty($sd['student_master_house_id'])) {
    $house = \app\modules\academics\models\HouseDefined::find()
        ->where(['id' => $sd['student_master_house_id']])
        ->one();
    if ($house) {
        $houseName = $house->section_name;
    }
}

// Hostel Room
$hostelRoom = !empty($sd['hostel_room']) ? $sd['hostel_room'] : '-';
?>

<tr>
    <td><?= $sl++ ?></td>
    <td><?= Html::encode($sd['stu_unique_id']) ?></td>
    <td><?= Html::encode($sd['stu_first_name'] . ' ' . $sd['stu_middle_name'] . ' ' . $sd['stu_last_name']) ?></td>
    <td><?= Html::encode($sectionName) ?></td>
<td><?= Html::encode($houseName) ?></td>
<td><?= Html::encode($hostelRoom) ?></td>
    <td><?= 'GR-' . Html::encode($sd['grop']) ?></td>
    <td><?= Html::encode($sd['stu_mobile_no']) ?></td>
    <td><?= Html::encode($sd['stu_domain_email_id']) ?></td>
    <td><?= $guard ? Html::encode($guard->guardian_mobile_no) : '-' ?></td>
   <td><?= Html::encode($mentorName) ?></td>
<td><?= Html::encode($mentorMobile) ?></td>
    <td><?= $totalClasses ?></td>
    <td><?= $attended ?></td>
    <td data-percentage="<?= ($totalClasses > 0) ? round(($attended / $totalClasses) * 100, 2) : 0 ?>">
    <?= $percentage ?>
</td>

</tr>

<?php endforeach; ?>

<?php else: ?>
<tr>
    <td colspan="15" class="text-center text-danger">
        No data available
    </td>
</tr>
<?php endif; ?>
</tbody>
</table>

</div>
</div>
</div>
</div>
<?php
$js = <<<JS
let asc = true;
$('#sortAttendance').on('click', function () {
    let rows = $('#tbl tbody tr').get();

    rows.sort(function (a, b) {
        let A = parseFloat($(a).find('td[data-percentage]').data('percentage'));
        let B = parseFloat($(b).find('td[data-percentage]').data('percentage'));
        return asc ? A - B : B - A;
    });

    $.each(rows, function (index, row) {
        $('#tbl').append(row);
    });

    asc = !asc;
});
JS;
$this->registerJs($js);
?>
