<?php

use yii\helpers\Html;

use app\modules\course\models\Batches;
use app\modules\course\models\SectionMaster;

use app\modules\academics\models\UniversitySubjects;
use app\modules\academics\models\SemesterDefined;
use app\modules\academics\models\AutonomousMarks;
use app\modules\academics\models\UniversityMarks;

use app\modules\student\models\StuInfo;
use app\modules\student\models\StuMaster;

use aayushmhu\htmltocsv\ExportButton;


/*
|--------------------------------------------------------------------------
| FINAL RESULT DISPLAY / PUBLISH
|--------------------------------------------------------------------------
|
| CURRENT RESULT SOURCE:
| AutonomousMarks
|
| LAST PUBLISHED RESULT SOURCE:
| UniversityMarks
|
| UniversityMarks latest result:
|
| stu_regno
| + stu_semester
| + paper_code
| + status = 0
| + highest sl_no
|
| NO RESULT CALCULATION HERE.
|
|--------------------------------------------------------------------------
*/


$this->title = Yii::t(
    'fees',
    'Autonomous Examination Marks'
);

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('fees', 'Academics'),
    'url' => ['default/index']
];

$this->params['breadcrumbs'][] = $this->title;


/*
|--------------------------------------------------------------------------
| BATCH / EXAM DETAILS
|--------------------------------------------------------------------------
*/

$batchinfo = Batches::find()
    ->joinWith('batchCourse')
    ->andWhere([
        'batch_id' => $b
    ])
    ->one();


$examname = 'End Semester Examination';

if (
    $batchinfo &&
    isset($batchinfo->batchCourse) &&
    !empty($batchinfo->batchCourse->course_name)
) {
    $examname .= ' ' .
        $batchinfo->batchCourse->course_name;
}


$currentyear = date('Y');

$previousyear =
    $currentyear - 1;

$currentsession =
    $previousyear .
    '-' .
    $currentyear;


/*
|--------------------------------------------------------------------------
| SEMESTER CONFIG
|--------------------------------------------------------------------------
*/

$l = SemesterDefined::findOne([
    'sem_batch_master_id' => $b,
    'semester' => $s
]);

?>


<style>

.fcc-btn {
    background-color: #199319;
    color: white;
    padding: 15px 25px;
    text-decoration: none;
}

.fcc-btn:hover {
    background-color: #223094;
}


/*
|--------------------------------------------------------------------------
| MISMATCH
|--------------------------------------------------------------------------
*/

.result-mismatch {
    background-color: #f8d7da !important;
    color: #842029 !important;
    font-weight: 700;
}


/*
|--------------------------------------------------------------------------
| CURRENT VALUE
|--------------------------------------------------------------------------
*/

.current-result {
    font-weight: 700;
}


/*
|--------------------------------------------------------------------------
| LAST PUBLISHED
|--------------------------------------------------------------------------
*/

.last-published {
    display: block;
    margin-top: 4px;
    padding-top: 3px;
    border-top: 1px solid rgba(0,0,0,0.08);
    font-size: 11px;
    font-weight: 500;
    white-space: nowrap;
}


/*
|--------------------------------------------------------------------------
| MISMATCH LAST PUBLISHED TEXT
|--------------------------------------------------------------------------
*/

.result-mismatch .last-published {
    color: #842029 !important;
}


/*
|--------------------------------------------------------------------------
| NO PREVIOUS RESULT
|--------------------------------------------------------------------------
*/

.no-published-result {
    color: #777;
}


/*
|--------------------------------------------------------------------------
| MISSING CURRENT RESULT
|--------------------------------------------------------------------------
*/

.result-missing {
    color: #d9534f;
    font-weight: 600;
}

</style>


<?= Yii::$app->session->getFlash('msg') ?>

<?= Yii::$app->session->getFlash('msgsuccess') ?>

<?= Yii::$app->session->getFlash('msgfailure') ?>


<?php

/*
|--------------------------------------------------------------------------
| ALREADY PUBLISHED MESSAGE
|--------------------------------------------------------------------------
*/

if (
    isset($l) &&
    $l->publish_result == 1
) {

    echo '
    <div class="alert alert-danger alert-dismissable">
        <strong>NB: </strong>
        Result already published.
    </div>
    ';
}

?>


<div class="col-xs-12">


    <div
        class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"
    >

        <h3 class="box-title">

            <i class="fa fa-th-list"></i>

            <?= Html::encode($this->title) ?>

        </h3>

    </div>


    <div
        class="col-lg-4 col-sm-4 col-xs-12 no-padding"
        style="padding-top:20px !important;"
    >


        <div class="col-xs-4 left-padding">

            <?php

            if (
                isset($l) &&
                $l->publish_result == 0
            ) {

                echo Html::a(
                    '<i class="fa fa-unlock"></i> ' .
                    Yii::t(
                        'hostel',
                        'Publish'
                    ),
                    [
                        'publish',
                        'b' => $b,
                        's' => $s
                    ],
                    [
                        'class' => 'btn btn-danger',
                        'style' => 'color:#fff',
                        'target' => '_blank'
                    ]
                );
            }

            ?>

        </div>


        <div class="col-xs-4 left-padding edusecArLangHide">

            <?php

            echo ExportButton::widget([
                'tableid' => 'tblx',

                'filename' =>
                    'Autonomous Semester TR Sheet',

                'options' => [
                    'id' =>
                        ExportButton::DEFAULT_BUTTON,

                    'class' =>
                        'btn btn-primary',
                ],
            ]);

            ?>

        </div>


        <div class="col-xs-4 left-padding">

            <?= Html::a(
                '<i class="fa fa-arrow-circle-left"></i> ' .
                Yii::t(
                    'hostel',
                    'Back'
                ),
                ['index'],
                [
                    'class' => 'btn btn-back',
                    'style' => 'color:#fff'
                ]
            ) ?>

        </div>


    </div>

</div>


<?php


/*
|--------------------------------------------------------------------------
| STEP 1
| STUDENTS HAVING STORED AUTONOMOUS RESULT
|--------------------------------------------------------------------------
*/

$storedStudentIds = AutonomousMarks::find()

    ->select('stu_id')

    ->distinct()

    ->andWhere([
        'semester' => $s
    ])

    ->andWhere([
        'IS NOT',
        'subject_code',
        null
    ])

    ->column();


$storedStudentIds = array_values(
    array_unique(
        array_filter(
            array_map(
                'intval',
                $storedStudentIds
            )
        )
    )
);


if (empty($storedStudentIds)) {

    echo '
    <div class="col-xs-12" style="padding-top:10px;">
        <div class="alert alert-warning">
            No stored Autonomous Marks found for this semester.
        </div>
    </div>
    ';

    return;
}


/*
|--------------------------------------------------------------------------
| STEP 2
| CURRENT BATCH / SECTION / HOUSE
|--------------------------------------------------------------------------
*/

$studentMasterQuery = StuMaster::find()

    ->andWhere([
        'stu_master_id' =>
            $storedStudentIds
    ])

    ->andWhere([
        'stu_master_batch_id' =>
            $b
    ]);


/*
|--------------------------------------------------------------------------
| SECTION / HOUSE FILTER
|--------------------------------------------------------------------------
*/

if ((int)$sec !== 0) {

    if ($ty == 's') {

        $studentMasterQuery->andWhere([
            'stu_master_section_id' =>
                $sec
        ]);

    } elseif ($ty == 'h') {

        $studentMasterQuery->andWhere([
            'student_master_house_id' =>
                $sec
        ]);
    }
}


$studentMasters =
    $studentMasterQuery->all();


/*
|--------------------------------------------------------------------------
| STUDENT MASTER MAP
|--------------------------------------------------------------------------
*/

$studentMasterMap = [];

$eligibleStudentIds = [];


foreach ($studentMasters as $studentMaster) {

    $studentId =
        (int)$studentMaster->stu_master_id;

    $studentMasterMap[$studentId] =
        $studentMaster;

    $eligibleStudentIds[] =
        $studentId;
}


$eligibleStudentIds =
    array_values(
        array_unique(
            $eligibleStudentIds
        )
    );


if (empty($eligibleStudentIds)) {

    echo '
    <div class="col-xs-12" style="padding-top:10px;">
        <div class="alert alert-warning">
            No stored Autonomous Marks found for this batch / section.
        </div>
    </div>
    ';

    return;
}


/*
|--------------------------------------------------------------------------
| STEP 3
| STUDENT INFO
|--------------------------------------------------------------------------
*/

$studentInfoRows = StuInfo::find()

    ->andWhere([
        'stu_info_stu_master_id' =>
            $eligibleStudentIds
    ])

    ->all();


$students = [];


foreach ($studentInfoRows as $studentInfo) {

    $studentId =
        (int)$studentInfo
            ->stu_info_stu_master_id;


    if (
        !isset(
            $studentMasterMap[$studentId]
        )
    ) {
        continue;
    }


    $regd = trim(
        (string)$studentInfo->stu_unique_id
    );


    if ($regd === '') {
        continue;
    }


    /*
    |--------------------------------------------------------------------------
    | KEEP EXISTING BATCH 65 SEM 1 HOUSE EXCLUSION
    |--------------------------------------------------------------------------
    */

    if (
        (int)$b === 65 &&
        (int)$s === 1 &&
        $ty === 'h'
    ) {

        if (
            stripos(
                $regd,
                '2201298'
            ) !== false
            ||
            stripos(
                $regd,
                'T2024'
            ) !== false
        ) {

            continue;
        }
    }


    $students[] = [

        'student_id' =>
            $studentId,

        'info' =>
            $studentInfo,

        'master' =>
            $studentMasterMap[
                $studentId
            ],

        'regd' =>
            $regd,
    ];
}


/*
|--------------------------------------------------------------------------
| SORT REGISTRATION
|--------------------------------------------------------------------------
*/

usort(
    $students,
    function ($a, $b) {

        return strnatcasecmp(
            $a['regd'],
            $b['regd']
        );
    }
);


/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

$maxLimit =
    ((int)$off === 0)
        ? 26
        : 25;


$students = array_slice(
    $students,
    (int)$off,
    $maxLimit
);


if (empty($students)) {

    echo '
    <div class="col-xs-12" style="padding-top:10px;">
        <div class="alert alert-warning">
            No students found for this page.
        </div>
    </div>
    ';

    return;
}


/*
|--------------------------------------------------------------------------
| PAGE STUDENT IDS + REGISTRATION NUMBERS
|--------------------------------------------------------------------------
*/

$pageStudentIds = [];

$registrationNumbers = [];


foreach ($students as $student) {

    $pageStudentIds[] =
        (int)$student['student_id'];

    $registrationNumbers[] =
        trim(
            (string)$student['regd']
        );
}


$pageStudentIds =
    array_values(
        array_unique(
            $pageStudentIds
        )
    );


$registrationNumbers =
    array_values(
        array_unique(
            array_filter(
                $registrationNumbers
            )
        )
    );


/*
|--------------------------------------------------------------------------
| STEP 4
| CURRENT SUBJECT RESULTS FROM AUTONOMOUS MARKS
|--------------------------------------------------------------------------
*/

$storedSubjectRows = AutonomousMarks::find()

    ->andWhere([
        'stu_id' =>
            $eligibleStudentIds
    ])

    ->andWhere([
        'semester' =>
            $s
    ])

    ->andWhere([
        'IS NOT',
        'subject_code',
        null
    ])

    ->all();


$gradeMap = [];

$subjectCodeMap = [];

$subjectTypeMap = [];


foreach ($storedSubjectRows as $storedRow) {

    $studentId =
        (int)$storedRow->stu_id;


    $subjectCode = trim(
        (string)$storedRow
            ->subject_code
    );


    if ($subjectCode === '') {
        continue;
    }


    /*
    |--------------------------------------------------------------------------
    | CURRENT GRADE
    |--------------------------------------------------------------------------
    */

    $gradeMap[
        $studentId
    ][
        $subjectCode
    ] =
        $storedRow->grade;


    $subjectCodeMap[
        $subjectCode
    ] =
        $subjectCode;


    if (
        isset($storedRow->subject_type) &&
        $storedRow->subject_type !== ''
    ) {

        $subjectTypeMap[
            $subjectCode
        ] =
            $storedRow->subject_type;
    }
}


$subjectCodes =
    array_values(
        $subjectCodeMap
    );


/*
|--------------------------------------------------------------------------
| STEP 5
| SUBJECT DETAILS
|--------------------------------------------------------------------------
*/

$subjectDetails = [];


if (!empty($subjectCodes)) {

    $subjectModels =
        UniversitySubjects::find()

        ->andWhere([
            'subject_code' =>
                $subjectCodes
        ])

        ->all();


    foreach ($subjectModels as $subjectModel) {

        $subjectDetails[
            $subjectModel->subject_code
        ] =
            $subjectModel;


        if (
            !empty(
                $subjectModel->subject_type
            )
        ) {

            $subjectTypeMap[
                $subjectModel->subject_code
            ] =
                $subjectModel->subject_type;
        }
    }
}


/*
|--------------------------------------------------------------------------
| SORT SUBJECTS
|--------------------------------------------------------------------------
*/

usort(
    $subjectCodes,

    function ($a, $b)
        use ($subjectTypeMap) {


        $typeA =
            strtoupper(
                trim(
                    (string)(
                        $subjectTypeMap[$a]
                        ?? ''
                    )
                )
            );


        $typeB =
            strtoupper(
                trim(
                    (string)(
                        $subjectTypeMap[$b]
                        ?? ''
                    )
                )
            );


        if ($typeA !== $typeB) {

            if ($typeA === 'T') {
                return -1;
            }

            if ($typeB === 'T') {
                return 1;
            }

            if ($typeA === 'L') {
                return -1;
            }

            if ($typeB === 'L') {
                return 1;
            }
        }


        return strnatcasecmp(
            $a,
            $b
        );
    }
);


/*
|--------------------------------------------------------------------------
| STEP 6
| CURRENT STORED SGPA
|--------------------------------------------------------------------------
*/

$storedSgpaRows = AutonomousMarks::find()

    ->andWhere([
        'stu_id' =>
            $pageStudentIds
    ])

    ->andWhere([
        'semester' =>
            $s
    ])

    ->andWhere([
        'IS NOT',
        'sgpa',
        null
    ])

    ->all();


$sgpaMap = [];


foreach ($storedSgpaRows as $sgpaRow) {

    if (
        $sgpaRow->sgpa !== null &&
        $sgpaRow->sgpa !== ''
    ) {

        $sgpaMap[
            (int)$sgpaRow->stu_id
        ] =
            $sgpaRow->sgpa;
    }
}


/*
|--------------------------------------------------------------------------
| STEP 7
| LATEST PUBLISHED UNIVERSITY MARKS
|--------------------------------------------------------------------------
|
| RULE:
|
| stu_regno
| stu_semester
| paper_code
| status = 0
|
| ORDER BY sl_no DESC
|
| First row = latest result.
|
|--------------------------------------------------------------------------
*/

$latestUniversityMap = [];


$universityPaperCodes =
    $subjectCodes;


/*
|--------------------------------------------------------------------------
| ALSO CHECK SGPA
|--------------------------------------------------------------------------
*/

$universityPaperCodes[] =
    'SGPA';


$universityPaperCodes =
    array_values(
        array_unique(
            $universityPaperCodes
        )
    );


if (
    !empty($registrationNumbers) &&
    !empty($universityPaperCodes)
) {

    $universityRows =
        UniversityMarks::find()

        ->andWhere([
            'stu_regno' =>
                $registrationNumbers
        ])

        ->andWhere([
            'stu_semester' =>
                $s
        ])

        ->andWhere([
            'status' =>
                '0'
        ])

        ->andWhere([
            'paper_code' =>
                $universityPaperCodes
        ])

        ->orderBy([
            'sl_no' =>
                SORT_DESC
        ])

        ->all();


    foreach (
        $universityRows
        as $universityRow
    ) {

        $regno = trim(
            (string)$universityRow
                ->stu_regno
        );


        $paperCode = trim(
            (string)$universityRow
                ->paper_code
        );


        if (
            $regno === '' ||
            $paperCode === ''
        ) {
            continue;
        }


        /*
        |--------------------------------------------------------------------------
        | DO NOT OVERWRITE
        |--------------------------------------------------------------------------
        |
        | First occurrence is latest because sl_no DESC.
        |
        |--------------------------------------------------------------------------
        */

        if (
            !isset(
                $latestUniversityMap[
                    $regno
                ][
                    $paperCode
                ]
            )
        ) {

            $latestUniversityMap[
                $regno
            ][
                $paperCode
            ] = [

                'grade' =>
                    $universityRow->grade,

                'sl_no' =>
                    $universityRow->sl_no,
            ];
        }
    }
}


/*
|--------------------------------------------------------------------------
| STEP 8
| BRANCH / SECTION MASTER MAP
|--------------------------------------------------------------------------
*/

$branchIds = [];


foreach ($students as $student) {

    $branchId =
        (int)$student[
            'master'
        ]->stu_master_branch_id;


    if ($branchId > 0) {

        $branchIds[] =
            $branchId;
    }
}


$branchIds =
    array_values(
        array_unique(
            $branchIds
        )
    );


$branchMap = [];


if (!empty($branchIds)) {

    $branchRows =
        SectionMaster::find()

        ->andWhere([
            'section_master_id' =>
                $branchIds
        ])

        ->all();


    foreach ($branchRows as $branchRow) {

        $branchMap[
            $branchRow->section_master_id
        ] =
            $branchRow->section_master_name;
    }
}

?>


<div
    class="col-xs-12"
    style="padding-top:10px;"
>

    <div class="box">

        <div class="box-body table-responsive">

            <div class="bank-master-index">


                <?php

                if (empty($subjectCodes)) {

                    echo '
                    <div class="alert alert-warning">
                        No stored subject results found.
                    </div>
                    ';

                } else {

                ?>


                <fieldset>


                    <form
                        action="/index.php?r=academics%2Fautonomous-markview%2Fresultpublish"
                        method="post"
                    >


                        <?= Html::hiddenInput(
                            '_csrf',
                            Yii::$app->request
                                ->getCsrfToken()
                        ) ?>


                        <table
                            class="table-bordered table table-striped"
                            id="tblx"
                        >


                            <!-- ==============================================
                                 HEADER
                                 ============================================== -->

                            <tr>


                                <th class="text-center">
                                    SL
                                </th>


                                <th class="text-center">
                                    REGISTRATION NO.
                                </th>


                                <th class="text-center">
                                    STUDENT NAME
                                </th>


                                <?php

                                foreach (
                                    $subjectCodes
                                    as $subjectCode
                                ) {

                                    echo
                                        "<th class='text-center'>" .
                                        Html::encode(
                                            $subjectCode
                                        ) .
                                        "</th>";
                                }

                                ?>


                                <th class="text-center">
                                    SGPA
                                </th>


                                <th>

                                    <input
                                        type="checkbox"
                                        class="checkall"
                                        id="check_all_id"
                                    >

                                    <label for="check_all_id">
                                        Select/Deselect All
                                    </label>

                                </th>


                            </tr>


                            <!-- ==============================================
                                 SUBJECT NAME
                                 ============================================== -->

                            <tr>


                                <th
                                    class="text-center"
                                    colspan="3"
                                >
                                </th>


                                <?php

                                foreach (
                                    $subjectCodes
                                    as $subjectCode
                                ) {


                                    $subjectName =
                                        $subjectCode;


                                    if (
                                        isset(
                                            $subjectDetails[
                                                $subjectCode
                                            ]
                                        )
                                    ) {

                                        $subjectName =
                                            $subjectDetails[
                                                $subjectCode
                                            ]->subject_name;
                                    }


                                    echo
                                        "<th class='text-center'>" .
                                        Html::encode(
                                            $subjectName
                                        ) .
                                        "</th>";
                                }

                                ?>


                                <th></th>

                                <th></th>


                            </tr>


                            <?php


                            $sl =
                                (int)$off;


                            foreach (
                                $students
                                as $student
                            ) {


                                $sl++;


                                $studentId =
                                    (int)$student[
                                        'student_id'
                                    ];


                                $studentInfo =
                                    $student[
                                        'info'
                                    ];


                                $studentMaster =
                                    $student[
                                        'master'
                                    ];


                                $registrationNo =
                                    trim(
                                        (string)$student[
                                            'regd'
                                        ]
                                    );


                                /*
                                |--------------------------------------------------------------------------
                                | STUDENT NAME
                                |--------------------------------------------------------------------------
                                */

                                $studentName = trim(

                                    (string)$studentInfo
                                        ->stu_first_name

                                    . ' ' .

                                    (string)$studentInfo
                                        ->stu_middle_name

                                    . ' ' .

                                    (string)$studentInfo
                                        ->stu_last_name
                                );


                                /*
                                |--------------------------------------------------------------------------
                                | BRANCH
                                |--------------------------------------------------------------------------
                                */

                                $branchName =
                                    '';


                                $branchId =
                                    (int)$studentMaster
                                        ->stu_master_branch_id;


                                if (
                                    isset(
                                        $branchMap[
                                            $branchId
                                        ]
                                    )
                                ) {

                                    $branchName =
                                        $branchMap[
                                            $branchId
                                        ];
                                }


                                /*
                                |--------------------------------------------------------------------------
                                | RESULT PUBLISH PAYLOAD
                                |--------------------------------------------------------------------------
                                */

                                $content =
                                    $registrationNo .
                                    '^' .
                                    $s .
                                    '^' .
                                    $examname .
                                    '^' .
                                    $currentsession;

                            ?>


                            <tr>


                                <th class="text-center">

                                    <?= Html::encode(
                                        $branchName
                                    ) ?>

                                </th>


                                <th class="text-center">

                                    <?= Html::encode(
                                        $registrationNo
                                    ) ?>

                                </th>


                                <th class="text-center">

                                    <?= Html::encode(
                                        $studentName
                                    ) ?>

                                </th>


                                <?php


                                /*
                                |--------------------------------------------------------------------------
                                | SUBJECT RESULTS
                                |--------------------------------------------------------------------------
                                */

                                foreach (
                                    $subjectCodes
                                    as $subjectCode
                                ) {


                                    /*
                                    |--------------------------------------------------------------------------
                                    | CURRENT AUTONOMOUS GRADE
                                    |--------------------------------------------------------------------------
                                    */

                                    $currentGrade =

                                        $gradeMap[
                                            $studentId
                                        ][
                                            $subjectCode
                                        ]

                                        ?? null;


                                    /*
                                    |--------------------------------------------------------------------------
                                    | LAST PUBLISHED GRADE
                                    |--------------------------------------------------------------------------
                                    */

                                    $lastPublishedGrade =
                                        null;


                                    if (
                                        isset(
                                            $latestUniversityMap[
                                                $registrationNo
                                            ][
                                                $subjectCode
                                            ]
                                        )
                                    ) {

                                        $lastPublishedGrade =

                                            $latestUniversityMap[
                                                $registrationNo
                                            ][
                                                $subjectCode
                                            ][
                                                'grade'
                                            ];
                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | MISMATCH CHECK
                                    |--------------------------------------------------------------------------
                                    */

                                    $isMismatch =
                                        false;


                                    if (
                                        $currentGrade !== null &&
                                        $currentGrade !== '' &&
                                        $lastPublishedGrade !== null &&
                                        $lastPublishedGrade !== ''
                                    ) {


                                        $currentCompare =
                                            strtoupper(
                                                trim(
                                                    (string)$currentGrade
                                                )
                                            );


                                        $publishedCompare =
                                            strtoupper(
                                                trim(
                                                    (string)$lastPublishedGrade
                                                )
                                            );


                                        if (
                                            $currentCompare !==
                                            $publishedCompare
                                        ) {

                                            $isMismatch =
                                                true;
                                        }
                                    }


                                    $cellClass =
                                        'text-center';


                                    if ($isMismatch) {

                                        $cellClass .=
                                            ' result-mismatch';
                                    }


                                    echo
                                        "<td class='" .
                                        $cellClass .
                                        "'>";


                                    /*
                                    |--------------------------------------------------------------------------
                                    | CURRENT RESULT
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        $currentGrade !== null &&
                                        $currentGrade !== ''
                                    ) {

                                        echo
                                            "<span class='current-result'>";

                                        echo
                                            "Current: " .
                                            Html::encode(
                                                $currentGrade
                                            );

                                        echo
                                            "</span>";


                                        /*
                                        |--------------------------------------------------------------------------
                                        | STILL PUBLISH CURRENT AUTONOMOUS GRADE
                                        |--------------------------------------------------------------------------
                                        */

                                        $content .=
                                            '^' .
                                            $subjectCode .
                                            '*' .
                                            $currentGrade;

                                    } else {

                                        echo
                                            "<span class='result-missing'>" .
                                            "Current: -" .
                                            "</span>";
                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | LAST PUBLISHED RESULT
                                    |--------------------------------------------------------------------------
                                    */

                                    echo
                                        "<span class='last-published'>";


                                    if (
                                        $lastPublishedGrade !== null &&
                                        $lastPublishedGrade !== ''
                                    ) {

                                        echo
                                            "Last Published: " .
                                            Html::encode(
                                                $lastPublishedGrade
                                            );

                                    } else {

                                        echo
                                            "<span class='no-published-result'>" .
                                            "Last Published: -" .
                                            "</span>";
                                    }


                                    echo
                                        "</span>";


                                    echo
                                        "</td>";
                                }


                                /*
                                |--------------------------------------------------------------------------
                                | CURRENT AUTONOMOUS SGPA
                                |--------------------------------------------------------------------------
                                */

                                $currentSgpa =

                                    $sgpaMap[
                                        $studentId
                                    ]

                                    ?? null;


                                /*
                                |--------------------------------------------------------------------------
                                | LAST PUBLISHED SGPA
                                |--------------------------------------------------------------------------
                                */

                                $lastPublishedSgpa =
                                    null;


                                if (
                                    isset(
                                        $latestUniversityMap[
                                            $registrationNo
                                        ][
                                            'SGPA'
                                        ]
                                    )
                                ) {

                                    $lastPublishedSgpa =

                                        $latestUniversityMap[
                                            $registrationNo
                                        ][
                                            'SGPA'
                                        ][
                                            'grade'
                                        ];
                                }


                                /*
                                |--------------------------------------------------------------------------
                                | SGPA MISMATCH
                                |--------------------------------------------------------------------------
                                |
                                | 8.20 and 8.2 are SAME.
                                |
                                |--------------------------------------------------------------------------
                                */

                                $isSgpaMismatch =
                                    false;


                                if (
                                    $currentSgpa !== null &&
                                    $currentSgpa !== '' &&
                                    $lastPublishedSgpa !== null &&
                                    $lastPublishedSgpa !== ''
                                ) {


                                    if (
                                        is_numeric(
                                            $currentSgpa
                                        ) &&
                                        is_numeric(
                                            $lastPublishedSgpa
                                        )
                                    ) {


                                        $isSgpaMismatch =

                                            abs(

                                                (float)$currentSgpa

                                                -

                                                (float)$lastPublishedSgpa

                                            ) > 0.001;


                                    } else {


                                        $isSgpaMismatch =

                                            trim(
                                                (string)$currentSgpa
                                            )

                                            !==

                                            trim(
                                                (string)$lastPublishedSgpa
                                            );
                                    }
                                }


                                $sgpaClass =
                                    'text-center';


                                if ($isSgpaMismatch) {

                                    $sgpaClass .=
                                        ' result-mismatch';
                                }

                                ?>


                                <!-- ==========================================
                                     SGPA
                                     ========================================== -->

                                <th class="<?= $sgpaClass ?>">


                                    <?php


                                    if (
                                        $currentSgpa !== null &&
                                        $currentSgpa !== ''
                                    ) {


                                        echo
                                            "<span class='current-result'>";

                                        echo
                                            "Current: " .
                                            Html::encode(
                                                $currentSgpa
                                            );

                                        echo
                                            "</span>";


                                        /*
                                        |--------------------------------------------------------------------------
                                        | PUBLISH CURRENT AUTONOMOUS SGPA
                                        |--------------------------------------------------------------------------
                                        */

                                        $content .=
                                            '^SGPA*' .
                                            $currentSgpa;


                                    } else {


                                        echo
                                            "<span class='result-missing'>" .
                                            "Current: NOT STORED" .
                                            "</span>";
                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | LAST PUBLISHED SGPA
                                    |--------------------------------------------------------------------------
                                    */

                                    echo
                                        "<span class='last-published'>";


                                    if (
                                        $lastPublishedSgpa !== null &&
                                        $lastPublishedSgpa !== ''
                                    ) {


                                        echo
                                            "Last Published: " .
                                            Html::encode(
                                                $lastPublishedSgpa
                                            );


                                    } else {


                                        echo
                                            "<span class='no-published-result'>" .
                                            "Last Published: -" .
                                            "</span>";
                                    }


                                    echo
                                        "</span>";


                                    ?>


                                </th>


                                <!-- ==========================================
                                     PUBLISH
                                     ========================================== -->

                                <td class="text-center">


                                    <?php


                                    if (
                                        $currentSgpa !== null &&
                                        $currentSgpa !== ''
                                    ) {

                                    ?>


                                        <input
                                            type="checkbox"
                                            class="student-result-checkbox"
                                            name="dem_id[]"
                                            value="<?= Html::encode(
                                                $content
                                            ) ?>"
                                            checked="checked"
                                        >


                                    <?php


                                    } else {


                                        echo '-';
                                    }


                                    ?>


                                </td>


                            </tr>


                            <?php

                            }

                            ?>


                            <!-- ==============================================
                                 PUBLISH RESULT
                                 ============================================== -->

                            <tr>


                                <th
                                    colspan="<?= count(
                                        $subjectCodes
                                    ) + 5 ?>"
                                >


                                    <input
                                        type="submit"
                                        name="demand"
                                        value="Publish Result"
                                        class="btn btn-danger generate"
                                    >


                                </th>


                            </tr>


                        </table>


                    </form>


                </fieldset>


                <?php

                }

                ?>


            </div>

        </div>

    </div>

</div>


<script>

$(function () {


    /*
    |--------------------------------------------------------------------------
    | SELECT / DESELECT ALL
    |--------------------------------------------------------------------------
    */

    $('.checkall').on(
        'change',
        function () {

            $('.student-result-checkbox')
                .prop(
                    'checked',
                    this.checked
                );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | BEFORE PUBLISH
    |--------------------------------------------------------------------------
    */

    $('.btn.generate').on(
        'click',
        function (e) {


            if (
                $('.student-result-checkbox:checked')
                    .length === 0
            ) {


                e.preventDefault();


                alert(
                    'Please select atleast one checkbox'
                );


                return false;
            }
        }
    );

});

</script>