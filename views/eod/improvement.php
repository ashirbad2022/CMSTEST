
<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'EOD Improvement Application';

$cartCount = isset($cartCount) ? $cartCount : 0;
$cartTotal = isset($cartTotal) ? $cartTotal : 0;

$eseSelectedCount = Yii::$app->db->createCommand("
    SELECT COUNT(*)
    FROM eod_improvement_cart
    WHERE stu_regno = :regno
    AND component = 'ESE'
    AND is_status = 0
")
->bindValue(':regno', $regno)
->queryScalar();

$internalLabSelectedCount = Yii::$app->db->createCommand("
    SELECT COUNT(*)
    FROM eod_improvement_cart
    WHERE stu_regno = :regno
    AND component IN ('INT','LAB')
    AND is_status = 0
")
->bindValue(':regno', $regno)
->queryScalar();
?>

<style>
.eod-page {
    background: #f5f7fb;
    padding: 18px;
    border-radius: 12px;
}

.eod-topbar {
    background: #ffffff;
    border-radius: 12px;
    padding: 16px 20px;
    margin-bottom: 18px;
    box-shadow: 0 4px 18px rgba(0,0,0,.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.eod-title h3 {
    margin: 0;
    font-weight: 700;
    color: #1f2937;
}

.eod-title small {
    color: #6b7280;
}

.eod-summary {
    background: #2874f0;
    color: #fff;
    padding: 10px 18px;
    border-radius: 30px;
    font-weight: 600;
}

.eod-note {
    border-radius: 10px;
}

.eod-semester-box {
    border: 2px solid #2874f0;
    border-radius: 12px;
    padding: 14px;
    margin-bottom: 22px;
    background: #fff;
}

.eod-semester-box legend {
    width: auto;
    border: none;
    padding: 0 10px;
    margin-bottom: 10px;
    color: #2874f0;
    font-size: 18px;
    font-weight: 800;
}

.eod-section-title {
    padding: 10px 14px;
    border-radius: 8px;
    margin: 14px 0 8px;
    font-weight: 800;
}

.eod-section-ese {
    background: #fee2e2;
    color: #991b1b;
}

.eod-section-int {
    background: #dbeafe;
    color: #1e40af;
}

.eod-section-lab {
    background: #dcfce7;
    color: #166534;
}

.eod-sub-title {
    font-weight: 700;
    color: #374151;
    margin: 10px 0 6px;
}

.eod-list {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #eef0f4;
}

.eod-list-head {
    display: grid;
    grid-template-columns: 70px 160px 1fr 90px 150px 120px 120px;
    background: #f1f5f9;
    padding: 12px 16px;
    font-weight: 700;
    color: #374151;
    border-bottom: 1px solid #e5e7eb;
}

.eod-list-row {
    display: grid;
    grid-template-columns: 70px 160px 1fr 90px 150px 120px 120px;
    padding: 14px 16px;
    align-items: center;
    border-bottom: 1px solid #eef0f4;
}

.eod-list-row:hover {
    background: #f9fafb;
}

.paper-code {
    font-weight: 700;
    color: #111827;
}

.paper-name {
    color: #4b5563;
    font-size: 14px;
}

.badge-type {
    background: #fef3c7;
    color: #92400e;
    padding: 5px 10px;
    border-radius: 20px;
    font-weight: 700;
    display: inline-block;
}

.badge-component {
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 700;
    display: inline-block;
    text-align: center;
}

.badge-external {
    background: #fee2e2;
    color: #991b1b;
}

.badge-internal {
    background: #dbeafe;
    color: #1e40af;
}

.badge-lab {
    background: #dcfce7;
    color: #166534;
}

.fee-text {
    font-size: 16px;
    font-weight: 800;
    color: #16a34a;
}

.btn-eod-add {
    background: #2874f0;
    color: #fff;
    border: none;
    padding: 7px 18px;
    border-radius: 6px;
    font-weight: 700;
}

.btn-eod-remove {
    background: #dc2626;
    color: #fff;
    border: none;
    padding: 7px 18px;
    border-radius: 6px;
    font-weight: 700;
}

.btn-eod-add:disabled {
    background: #9ca3af;
    cursor: not-allowed;
}

#cartMsg {
    display: none;
    margin-bottom: 15px;
}

@media (max-width: 768px) {
    .eod-topbar {
        display: block;
    }

    .eod-summary {
        margin-top: 12px;
        display: block;
        text-align: center;
    }

    .eod-list-head {
        display: none;
    }

    .eod-list-row {
        display: block;
        padding: 15px;
    }

    .eod-list-row div {
        margin-bottom: 8px;
    }

    .eod-list-row div:before {
        font-weight: 700;
        color: #6b7280;
        display: inline-block;
        min-width: 140px;
    }

    .col-sem:before { content: "Semester: "; }
    .col-code:before { content: "Paper Code: "; }
    .col-name:before { content: "Paper Name: "; }
    .col-type:before { content: "Subject Type: "; }
    .col-component:before { content: "Registration Type: "; }
    .col-fee:before { content: "Fee: "; }
    .col-action:before { content: "Action: "; }

    .btn-eod-add,
    .btn-eod-remove {
        width: 100%;
        margin-top: 8px;
    }
}
</style>

<div class="container eod-page">

    <div class="eod-topbar">
        <div class="eod-title">
            <h3>EOD Improvement Application</h3>
            <small>
                Registration No:
                <strong><?= Html::encode($regno) ?></strong>
            </small>
        </div>

        <div class="eod-summary">
            🛒 Selected:
            <span id="cartCount"><?= $cartCount ?></span>
            |
            Total: ₹<span id="cartTotal"><?= number_format($cartTotal) ?></span>
        </div>
    </div>

    <div class="alert alert-info eod-note">
        <strong>Note:</strong>
        External / End Semester maximum 5 papers.
        Internal / CIE and Laboratory Exam combined maximum 10 papers.
    </div>

    <div id="cartMsg" class="alert alert-success"></div>

    <?php if (!empty($results)) { ?>

        <?php
        $semesterData = [];

        foreach ($results as $row) {

            $subjectData = Yii::$app->db->createCommand("
                    SELECT subject_name, subject_type
                    FROM university_subjects
                    WHERE subject_code = :subject_code
                    LIMIT 1
                ")
                ->bindValue(':subject_code', $row->paper_code)
                ->queryOne();

            $paperName = '';
            $subjectType = '';
            $isLab = false;

            if (!empty($subjectData)) {

                $paperName = $subjectData['subject_name'];

                if (strtoupper($subjectData['subject_type']) == 'T') {
                    $subjectType = 'Theory';
                }

                if (strtoupper($subjectData['subject_type']) == 'L') {
                    $subjectType = 'Lab';
                    $isLab = true;
                }
            }

            $components = [];
            $grade = strtoupper(trim($row->grade));

            if ($isLab) {

                $components[] = 'LAB';

            } else {

                if (preg_match('/F\((.*?)\)/', $grade, $match)) {

                    $rawComponents = explode(',', $match[1]);

                    foreach ($rawComponents as $rawComponent) {

                        $rawComponent = strtoupper(trim($rawComponent));

                        if (
                            $rawComponent == 'ESE' ||
                            $rawComponent == 'EXT' ||
                            $rawComponent == 'S' ||
                            $rawComponent == 'M' ||
                            $rawComponent == 'F'
                        ) {
                            $components[] = 'ESE';
                        }

                        if (
                            $rawComponent == 'CIE' ||
                            $rawComponent == 'INT'
                        ) {
                            $components[] = 'INT';
                        }
                    }

                } else {

                    if (
                        $grade == 'S' ||
                        $grade == 'M' ||
                        $grade == 'F'
                    ) {
                        $components[] = 'ESE';
                    }
                }
            }

            $components = array_unique($components);

            foreach ($components as $component) {

                $component = strtoupper(trim($component));

                $fee = 0;
                $displayComponent = '';
                $storeComponent = '';
                $mainSection = '';
                $subSection = '';

                if ($isLab) {

                    $fee = 1000;
                    $displayComponent = 'Laboratory Exam';
                    $storeComponent = 'LAB';
                    $mainSection = 'LAB';
                    $subSection = 'Lab Subjects';

                } else {

                    if ($component == 'ESE') {
                        $fee = 2000;
                        $displayComponent = 'External / End Semester';
                        $storeComponent = 'ESE';
                        $mainSection = 'ESE';
                        $subSection = 'Theory Subjects';
                    }

                    if ($component == 'INT') {
                        $fee = 1000;
                        $displayComponent = 'Internal / CIE';
                        $storeComponent = 'INT';
                        $mainSection = 'INT';
                        $subSection = 'Theory Subjects';
                    }
                }

                $isAdded = Yii::$app->db->createCommand("
                    SELECT COUNT(*)
                    FROM eod_improvement_cart
                    WHERE stu_regno = :regno
                    AND paper_code = :paper_code
                    AND component = :component
                    AND is_status = 0
                ")
                ->bindValue(':regno', $regno)
                ->bindValue(':paper_code', $row->paper_code)
                ->bindValue(':component', $storeComponent)
                ->queryScalar();

                $isLimitReached = false;

                if (!$isAdded && $storeComponent == 'ESE' && $eseSelectedCount >= 5) {
                    $isLimitReached = true;
                }

                if (
                    !$isAdded &&
                    ($storeComponent == 'INT' || $storeComponent == 'LAB') &&
                    $internalLabSelectedCount >= 10
                ) {
                    $isLimitReached = true;
                }

                $semesterData[$row->stu_semester][$mainSection][$subSection][] = [
                    'semester' => $row->stu_semester,
                    'paper_code' => $row->paper_code,
                    'paper_name' => $paperName,
                    'subject_type' => $subjectType,
                    'display_component' => $displayComponent,
                    'store_component' => $storeComponent,
                    'fee' => $fee,
                    'grade' => $row->grade,
                    'is_added' => $isAdded,
                    'is_limit_reached' => $isLimitReached,
                ];
            }
        }
        ?>

        <?php
        $sectionLabels = [
            'ESE' => 'External / End Semester',
            'INT' => 'Internal / CIE',
            'LAB' => 'Laboratory Exam',
        ];

        $sectionClasses = [
            'ESE' => 'eod-section-ese',
            'INT' => 'eod-section-int',
            'LAB' => 'eod-section-lab',
        ];

        $sectionOrder = ['ESE', 'INT', 'LAB'];
        ?>

        <?php foreach ($semesterData as $semester => $sections) { ?>

            <fieldset class="eod-semester-box">
                <legend>Semester <?= Html::encode($semester) ?></legend>

                <?php foreach ($sectionOrder as $sectionKey) { ?>

                    <?php if (!empty($sections[$sectionKey])) { ?>

                        <div class="eod-section-title <?= $sectionClasses[$sectionKey] ?>">
                            <?= Html::encode($sectionLabels[$sectionKey]) ?>
                        </div>

                        <?php foreach ($sections[$sectionKey] as $subTitle => $items) { ?>

                            <?php if (!empty($items)) { ?>

                                <div class="eod-sub-title">
                                    <?= Html::encode($subTitle) ?>
                                </div>

                                <div class="eod-list">

                                    <div class="eod-list-head">
                                        <div>Semester</div>
                                        <div>Paper Code</div>
                                        <div>Paper Name</div>
                                        <div>Subject Type</div>
                                        <div>Registration Type</div>
                                        <div>Fee</div>
                                        <div>Action</div>
                                    </div>

                                    <?php foreach ($items as $item) { ?>

                                        <div class="eod-list-row">
                                            <div class="col-sem">
                                                <?= Html::encode($item['semester']) ?>
                                            </div>

                                            <div class="col-code paper-code">
                                                <?= Html::encode($item['paper_code']) ?>
                                            </div>

                                            <div class="col-name paper-name">
                                                <?= Html::encode($item['paper_name']) ?>
                                            </div>

                                            <div class="col-type">
                                                <span class="badge-type">
                                                    <?= Html::encode($item['subject_type']) ?>
                                                </span>
                                            </div>

                                            <div class="col-component">
                                                <span class="badge-component
                                                    <?= $item['store_component'] == 'ESE' ? 'badge-external' : '' ?>
                                                    <?= $item['store_component'] == 'INT' ? 'badge-internal' : '' ?>
                                                    <?= $item['store_component'] == 'LAB' ? 'badge-lab' : '' ?>">
                                                    <?= Html::encode($item['display_component']) ?>
                                                </span>
                                            </div>

                                            <div class="col-fee fee-text">
                                                ₹<?= number_format($item['fee']) ?>
                                            </div>

                                            <div class="col-action">
                                                <button type="button"
                                                        class="<?= $item['is_added'] ? 'btn-eod-remove' : 'btn-eod-add' ?> addToCartBtn"
                                                        data-semester="<?= Html::encode($item['semester']) ?>"
                                                        data-paper-code="<?= Html::encode($item['paper_code']) ?>"
                                                        data-paper-name="<?= Html::encode($item['paper_name']) ?>"
                                                        data-grade="<?= Html::encode($item['grade']) ?>"
                                                        data-component="<?= Html::encode($item['store_component']) ?>"
                                                        <?= (!$item['is_added'] && $item['is_limit_reached']) ? 'disabled' : '' ?>>

                                                    <?php if ($item['is_added']) { ?>
                                                        Remove
                                                    <?php } elseif ($item['is_limit_reached']) { ?>
                                                        Limit Reached
                                                    <?php } else { ?>
                                                        Add
                                                    <?php } ?>

                                                </button>
                                            </div>
                                        </div>

                                    <?php } ?>

                                </div>

                            <?php } ?>

                        <?php } ?>

                    <?php } ?>

                <?php } ?>

            </fieldset>

        <?php } ?>

    <?php } else { ?>

        <div class="alert alert-warning">
            No failed subject found for EOD Improvement.
        </div>

    <?php } ?>

</div>

<?php
$toggleUrl = Url::to(['/academics/eod/toggle-registration']);
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;

$js = <<<JS

$('.addToCartBtn').on('click', function() {

    var btn = $(this);

    $.ajax({
        url: '$toggleUrl',
        type: 'POST',
        dataType: 'json',
        data: {
            '$csrfParam': '$csrfToken',
            semester: btn.data('semester'),
            paper_code: btn.data('paper-code'),
            paper_name: btn.data('paper-name'),
            grade: btn.data('grade'),
            component: btn.data('component')
        },
        success: function(response) {

            if (response.success) {

                $('#cartCount').text(response.count);
                $('#cartTotal').text(response.total);

                if (response.action === 'added') {
                    btn.removeClass('btn-eod-add')
                       .addClass('btn-eod-remove')
                       .text('Remove');
                }

                if (response.action === 'removed') {
                    btn.removeClass('btn-eod-remove')
                       .addClass('btn-eod-add')
                       .text('Add');
                }

                $('#cartMsg')
                    .removeClass('alert-danger')
                    .addClass('alert-success')
                    .text(response.message)
                    .fadeIn();

                setTimeout(function() {
                    location.reload();
                }, 700);

            } else {

                $('#cartMsg')
                    .removeClass('alert-success')
                    .addClass('alert-danger')
                    .text(response.message)
                    .fadeIn();

                setTimeout(function() {
                    $('#cartMsg').fadeOut();
                }, 1500);
            }
        },
        error: function() {
            $('#cartMsg')
                .removeClass('alert-success')
                .addClass('alert-danger')
                .text('Something went wrong.')
                .fadeIn();
        }
    });

});

JS;

$this->registerJs($js);
?>