<?php
use yii\helpers\Html;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\course\models\Batches;
use \aayushmhu\htmltocsv\ExportButton;

$this->title = "Absent / Debarred Students Summary";
?>

<h3><b>Absent / Debarred Students Summary</b></h3>

<p>
    <b>Batch:</b> <?= Batches::findOne($batch)->batch_name ?><br>
    <b>Semester:</b> <?= $semester ?>
</p>

<?php
if (!$data) {
    echo "<div class='alert alert-info'>No absent or debarred students.</div>";
    return;
}

// Group by section/house
$grouped = [];
foreach ($data as $d) {
    $grouped[$d->shst_section_house_id][] = $d;
}

foreach ($grouped as $sec => $records):

    $sh = SectionHouseSubjectTeacher::find()
        ->where([
            'shst_batch_id' => $batch,
            'shst_semester' => $semester,
            'shst_section_house_id' => $sec
        ])->one();
?>

<h4 style="margin-top:25px;">
    <b>Section / House:</b> <?= $sh ? $sh->onlyifsectionBy->section_name : $sec ?>
</h4>

<?php
// Build student list and subject-module list
$students = [];   
$columns = [];    

foreach ($records as $rec) {
    $sid = $rec->student_attendance_master_id;
    if (!isset($students[$sid])) {
        $students[$sid] = $rec->studentBy;
    }

    $colKey = $rec->subjectBy->subject_name . "_M" . $rec->which_modul;
    $columns[$colKey] = [
        'subject' => $rec->subjectBy->subject_name,
        'module' => $rec->which_modul
    ];

    // store status
    $studentStatus[$sid][$colKey] = $rec->student_attendance_present_absent;
}

ksort($columns);

// Generate unique table ID for ExportButton
$tableId = 'table_' . $sec;
?>

<!-- Export Button -->
<div style="margin-bottom:10px;">
<?= ExportButton::widget([
    'tableid' => $tableId,
    'filename' => 'Absent_Debarred_' . ($sh ? $sh->onlyifsectionBy->section_name : $sec),
    'options' => [
        'class' => 'btn btn-primary btn-sm',
    ]
]); ?>
</div>

<!-- Scrollable Table -->
<div class="table-responsive" style="overflow-x:auto;">
<table id="<?= $tableId ?>" class="table table-bordered table-striped">

    <!-- First header row: SI No., Regd No., Student Name + Subjects -->
    <tr>
        <th rowspan="2" class="text-center">SI No.</th>
        <th rowspan="2" class="text-center">Regd No.</th>
        <th rowspan="2" class="text-center">Student Name</th>

        <?php
        // Prepare mapping: subject => list of modules
        $subjectModules = [];
        foreach ($columns as $colKey => $info) {
            $subjectModules[$info['subject']][] = $info['module'];
        }

        foreach ($subjectModules as $subject => $modules):
            $colspan = count($modules);
        ?>
            <th class="text-center" colspan="<?= $colspan ?>"><?= $subject ?></th>
        <?php endforeach; ?>
    </tr>

    <!-- Second header row: Modules -->
    <tr>
        <?php
        foreach ($subjectModules as $subject => $modules):
            foreach ($modules as $m):
        ?>
                <th class="text-center">M<?= $m ?></th>
        <?php
            endforeach;
        endforeach;
        ?>
    </tr>

    <!-- Table body -->
    <?php
    $sl = 1;
    foreach ($students as $sid => $stu):
    ?>
    <tr>
        <td class="text-center"><?= $sl++ ?></td>
        <td class="text-center"><?= $stu->stu_unique_id ?></td>
        <td class="text-center"><?= $stu->stu_first_name ?> <?= $stu->stu_middle_name ?> <?= $stu->stu_last_name ?></td>

        <?php
        // Render status for each subject-module
        foreach ($subjectModules as $subject => $modules):
            foreach ($modules as $m):
                $colKey = $subject . "_M" . $m;
                $status = isset($studentStatus[$sid][$colKey]) ? $studentStatus[$sid][$colKey] : null;
        ?>
                <td class="text-center">
                    <?php
                    if ($status == 2) echo "<span style='color:red;'>A</span>";      // Absent
                    elseif ($status == 3) echo "<span style='color:orange;'>D</span>"; // Debarred
                    else echo "-";
                    ?>
                </td>
        <?php
            endforeach;
        endforeach;
        ?>
    </tr>
    <?php endforeach; ?>

</table>
</div>


<?php endforeach; ?>
