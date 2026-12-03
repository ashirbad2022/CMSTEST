<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\widgets\TimePicker;

// ---------- Constant data (no database) ----------
$courseList = [
    'c1' => '2022-26-SEM-6-Sec A-Data Structures-ALL/CS301',
    'c2' => '2023-27-SEM-4-Sec B-DBMS-ALL/CS402',
    'c3' => '2024-28-SEM-2-Sec A-Python-ALL/CS201',
];

$topicsByCourse = [
    'c1' => ['Arrays and Linked Lists', 'Stacks and Queues', 'Trees', 'Graphs'],
    'c2' => ['ER Model', 'Normalization', 'SQL Joins', 'Transactions'],
    'c3' => ['Variables and Data Types', 'Loops', 'Functions', 'File Handling'],
];

// roll no, registration no, name
$studentsByCourse = [
    'c1' => [
        ['01', '2201298001', 'Aarav Das'],
        ['02', '2201298002', 'Riya Mishra'],
        ['03', '2201298003', 'Sourav Sahoo'],
        ['04', '2201298004', 'Ananya Nayak'],
        ['05', '2201298005', 'Rahul Behera'],
        ['06', '2201298006', 'Priya Patra'],
        ['07', '2201298007', 'Debasis Panda'],
        ['08', '2201298008', 'Sneha Swain'],
    ],
    'c2' => [
        ['01', '2301298101', 'Amit Jena'],
        ['02', '2301298102', 'Lipsa Rout'],
        ['03', '2301298103', 'Biswajit Das'],
        ['04', '2301298104', 'Pooja Mishra'],
        ['05', '2301298105', 'Kiran Sahoo'],
        ['06', '2301298106', 'Manas Nayak'],
    ],
    'c3' => [
        ['01', '2401298201', 'Swati Behera'],
        ['02', '2401298202', 'Rohit Patra'],
        ['03', '2401298203', 'Itishree Panda'],
        ['04', '2401298204', 'Ashutosh Swain'],
        ['05', '2401298205', 'Sasmita Jena'],
        ['06', '2401298206', 'Prakash Rout'],
        ['07', '2401298207', 'Smruti Das'],
    ],
];
?>

<div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
    <div class="student-attendance-form">

        <!-- Success message (shown after submit) -->
        <div id="attendance-success" class="alert alert-success alert-dismissable" style="display:none; margin-top:10px;">
            <button type="button" class="close" onclick="$('#attendance-success').hide();">&times;</button>
            <strong>Success!</strong> <span id="attendance-success-text"></span>
        </div>

        <?php $form = ActiveForm::begin(['id' => 'attendance-form', 'enableClientValidation' => false]);
        $model->student_attendance_date = date("d-m-Y");
        ?>

        <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">

            <div class="col-xs-12 col-sm-4 col-lg-2">
                <?= $form->field($model, 'student_attendance_date')->widget(yii\jui\DatePicker::className(), [
                    'model' => $model,
                    'attribute' => 'student_attendance_date',
                    'clientOptions' => [
                        'dateFormat' => 'dd-mm-yyyy',
                        'changeMonth' => true,
                        'yearRange' => '1900:' . date('Y'),
                        'changeYear' => false,
                        'readOnly' => true,
                        'autoSize' => true,
                        'minDate' => '-30d',
                        'maxDate' => 0,
                    ],
                    'options' => [
                        'class' => 'form-control',
                        'readonly' => 'readonly',
                    ],
                ]) ?>
            </div>

            <div class="col-xs-12 col-sm-4 col-lg-2">
                <?= $form->field($model, 'student_attendance_classstarttime')->widget(TimePicker::classname(), []); ?>
            </div>

            <div class="col-xs-12 col-sm-4 col-lg-2">
                <?= $form->field($model, 'student_attendance_classendtime')->widget(TimePicker::classname(), []); ?>
            </div>

            <div class="col-xs-12 col-sm-4 col-lg-6">
                <?= $form->field($model, 'shst_master_id', ['inputOptions' => ['class' => 'form-control']])->dropDownList($courseList, [
                    'prompt' => Yii::t('academics', '--- Select Course ---'),
                ]); ?>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
            <div class="col-xs-12 col-sm-4 col-lg-12">
                <?= $form->field($model, 'student_attendance_lessonplan_id', ['inputOptions' => ['class' => 'form-control']])
                    ->dropDownList(['' => Yii::t('academics', '- Select topic covered -')]); ?>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
            <fieldset>
                <div class="col-xs-12 col-sm-12 col-lg-12">
                    <div style="padding: 5px 5px 5px 10px;">
                        <input type="checkbox" class="checkall" id="check_all_id">
                        <label for="check_all_id"> <?= Yii::t('report', 'Mark All Students Present/Absent'); ?> </label>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="student-table">
                                <thead>
                                    <tr>
                                        <th style="width:60px;">Present</th>
                                        <th style="width:90px;">Roll No</th>
                                        <th style="width:160px;">Reg. No</th>
                                        <th>Student Name</th>
                                    </tr>
                                </thead>
                                <tbody id="student-list">
                                    <tr><td colspan="4" class="text-center text-muted">Select a course to see students.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>

        <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
            <div class="col-xs-6">
                <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'Take Attendance') : Yii::t('academics', 'Update'), [
                    'class' => $model->isNewRecord ? 'btn btn-block btn-success' : 'btn btn-block btn-info',
                ]) ?>
            </div>
            <div class="col-xs-6">
                <?= Html::a(Yii::t('academics', 'Cancel'), ['index'], ['class' => 'btn btn-default btn-block']) ?>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<script>
var topicsByCourse   = <?= json_encode($topicsByCourse, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
var studentsByCourse = <?= json_encode($studentsByCourse, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
var courseSel = "#<?= Html::getInputId($model, 'shst_master_id') ?>";
var lessonSel = "#<?= Html::getInputId($model, 'student_attendance_lessonplan_id') ?>";

function esc(s) {
    return $('<div>').text(s).html();
}

function loadCourseData(courseKey) {
    // Topics
    var topicHtml = '<option value="">- Select topic covered -</option>';
    $.each(topicsByCourse[courseKey] || [], function (i, t) {
        topicHtml += '<option value="' + esc(t) + '">' + esc(t) + '</option>';
    });
    $(lessonSel).html(topicHtml);

    // Students
    var rows = '';
    $.each(studentsByCourse[courseKey] || [], function (i, s) {
        rows += '<tr>' +
            '<td class="text-center"><input type="checkbox" class="student-checkbox" name="student_ids[]" value="' + esc(s[1]) + '"></td>' +
            '<td>' + esc(s[0]) + '</td>' +
            '<td>' + esc(s[1]) + '</td>' +
            '<td>' + esc(s[2]) + '</td>' +
            '</tr>';
    });
    if (!rows) {
        rows = '<tr><td colspan="4" class="text-center text-muted">Select a course to see students.</td></tr>';
    }
    $('#student-list').html(rows);
    $('#check_all_id').prop('checked', false);
}

$(function () {
    $(courseSel).on('change', function () {
        loadCourseData($(this).val());
    });

    // Mark all present / absent
    $('#check_all_id').on('click', function () {
        $('.student-checkbox').prop('checked', this.checked);
    });

    // Keep "check all" in sync
    $(document).on('change', '.student-checkbox', function () {
        var total = $('.student-checkbox').length;
        $('#check_all_id').prop('checked', total > 0 && total === $('.student-checkbox:checked').length);
    });

    // Submit: no server call, just validate and show success
    $('#attendance-form').on('submit', function (e) {
        e.preventDefault();

        if (!$(courseSel).val()) {
            alert('Please select a course.');
            return false;
        }
        var total = $('.student-checkbox').length;
        if (total === 0) {
            alert('No students to mark attendance for.');
            return false;
        }

        var present = $('.student-checkbox:checked').length;
        $('#attendance-success-text').text(
            'Attendance taken successfully. Present: ' + present + ', Absent: ' + (total - present) + '.'
        );
        $('#attendance-success').show();
        $('html, body').animate({ scrollTop: 0 }, 300);

        // Reset the student list for the next entry
        $('.student-checkbox, #check_all_id').prop('checked', false);
        return false;
    });
});
</script>