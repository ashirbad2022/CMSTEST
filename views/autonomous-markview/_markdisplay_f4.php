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
| CONSOLIDATED AUTONOMOUS EXAMINATION MARKS
|--------------------------------------------------------------------------
|
| FINAL RESULT SOURCE:
|
| AutonomousMarks
|
| This page does NOT calculate:
|
| - Internal
| - External
| - EOD
| - Recheck
| - Grade
| - SGPA
|
| It only:
|
| 1. Fetches stored Grade / SGPA from AutonomousMarks
| 2. Checks latest published result in UniversityMarks
| 3. Highlights mismatch in RED
| 4. Publishes AutonomousMarks value through resultpublish
|
|--------------------------------------------------------------------------
*/


$this->title = Yii::t(
    'fees',
    'Consolidated Autonomous Examination Marks'
);

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('fees', 'Academics'),
    'url' => ['default/index']
];

$this->params['breadcrumbs'][] = $this->title;


/*
|--------------------------------------------------------------------------
| BATCH INFORMATION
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


/*
|--------------------------------------------------------------------------
| SESSION
|--------------------------------------------------------------------------
*/

$currentyear = date('Y');

$previousyear =
    $currentyear - 1;

$currentsession =
    $previousyear .
    '-' .
    $currentyear;


/*
|--------------------------------------------------------------------------
| SEMESTER CONFIGURATION
|--------------------------------------------------------------------------
*/

$semesterConfig = SemesterDefined::findOne([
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

.result-mismatch small {
    display: block;
    margin-top: 4px;
    color: #842029 !important;
    font-size: 11px;
    font-weight: 600;
    line-height: 15px;
}


/*
|--------------------------------------------------------------------------
| MISSING VALUE
|--------------------------------------------------------------------------
*/

.result-missing {
    color: #d9534f;
    font-weight: 600;
}


/*
|--------------------------------------------------------------------------
| MATCHED PUBLISHED VALUE
|--------------------------------------------------------------------------
*/

.result-match {
    font-weight: 600;
}

</style>


<?= Yii::$app->session->getFlash('msg') ?>

<?= Yii::$app->session->getFlash('msgsuccess') ?>

<?= Yii::$app->session->getFlash('msgfailure') ?>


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


        <div class="col-xs-3 left-padding">
        </div>


        <div
            class="col-xs-6 left-padding edusecArLangHide"
        >

            <?php

            echo ExportButton::widget([

                'tableid' =>
                    'tblx',

                'filename' =>
                    'Autonomous Semester Marks',

                'options' => [

                    'id' =>
                        ExportButton::DEFAULT_BUTTON,

                    'class' =>
                        'btn btn-primary',
                ],
            ]);

            ?>

        </div>


        <div class="col-xs-1 left-padding">
        </div>


        <div class="col-xs-2 left-padding">

            <?= Html::a(

                '<i class="fa fa-arrow-circle-left"></i> ' .
                Yii::t(
                    'hostel',
                    'Back'
                ),

                ['index'],

                [
                    'class' =>
                        'btn btn-back',

                    'style' =>
                        'color:#fff'
                ]

            ) ?>

        </div>

    </div>

</div>


<?php


/*
|--------------------------------------------------------------------------
| STEP 1
| GET STUDENTS WHO HAVE STORED AUTONOMOUS SUBJECT RESULT
|--------------------------------------------------------------------------
|
| AutonomousMarks MODEL ONLY.
|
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


/*
|--------------------------------------------------------------------------
| NORMALIZE STUDENT IDS
|--------------------------------------------------------------------------
*/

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


/*
|--------------------------------------------------------------------------
| NO RESULT
|--------------------------------------------------------------------------
*/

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
| FILTER CURRENT BATCH STUDENTS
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


    /*
    |--------------------------------------------------------------------------
    | SECTION
    |--------------------------------------------------------------------------
    */

    if ($ty == 's') {

        $studentMasterQuery->andWhere([
            'stu_master_section_id' =>
                $sec
        ]);

    }


    /*
    |--------------------------------------------------------------------------
    | HOUSE
    |--------------------------------------------------------------------------
    */

    elseif ($ty == 'h') {

        $studentMasterQuery->andWhere([
            'student_master_house_id' =>
                $sec
        ]);

    }

}


$studentMasterRows =
    $studentMasterQuery->all();


/*
|--------------------------------------------------------------------------
| STUDENT MASTER MAP
|--------------------------------------------------------------------------
*/

$studentMasterMap = [];

$eligibleStudentIds = [];


foreach (
    $studentMasterRows
    as $studentMaster
) {

    $studentId =
        (int)$studentMaster
            ->stu_master_id;


    $studentMasterMap[
        $studentId
    ] =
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
| FETCH STUDENT INFORMATION
|--------------------------------------------------------------------------
*/

$studentInfoRows = StuInfo::find()

    ->andWhere([
        'stu_info_stu_master_id' =>
            $eligibleStudentIds
    ])

    ->all();


/*
|--------------------------------------------------------------------------
| CREATE STUDENT ARRAY
|--------------------------------------------------------------------------
*/

$students = [];


foreach (
    $studentInfoRows
    as $studentInfo
) {

    $studentId =
        (int)$studentInfo
            ->stu_info_stu_master_id;


    if (
        !isset(
            $studentMasterMap[
                $studentId
            ]
        )
    ) {
        continue;
    }


    $registrationNo =
        trim(
            (string)$studentInfo
                ->stu_unique_id
        );


    if ($registrationNo === '') {
        continue;
    }


    $students[] = [

        'student_id' =>
            $studentId,

        'regd' =>
            $registrationNo,

        'info' =>
            $studentInfo,

        'master' =>
            $studentMasterMap[
                $studentId
            ],
    ];
}


/*
|--------------------------------------------------------------------------
| SORT REGISTRATION NUMBER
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
|
| Existing:
|
| First page  = 26
| Other page  = 25
|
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
| CURRENT PAGE STUDENT IDS
|--------------------------------------------------------------------------
*/

$pageStudentIds = [];

$registrationNumbers = [];


foreach ($students as $student) {

    $pageStudentIds[] =
        (int)$student[
            'student_id'
        ];


    $registrationNumbers[] =
        trim(
            (string)$student[
                'regd'
            ]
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
| FETCH STORED SUBJECT RESULT FROM AUTONOMOUS MARKS
|--------------------------------------------------------------------------
|
| No calculation.
|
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


/*
|--------------------------------------------------------------------------
| BUILD MAPS
|--------------------------------------------------------------------------
*/

$gradeMap = [];

$subjectCodeMap = [];

$subjectTypeMap = [];

$storedSubjectNameMap = [];


foreach (
    $storedSubjectRows
    as $storedRow
) {

    $studentId =
        (int)$storedRow->stu_id;


    $subjectCode =
        trim(
            (string)$storedRow
                ->subject_code
        );


    if ($subjectCode === '') {
        continue;
    }


    /*
    |--------------------------------------------------------------------------
    | STORED FINAL GRADE
    |--------------------------------------------------------------------------
    */

    $gradeMap[
        $studentId
    ][
        $subjectCode
    ] =
        $storedRow->grade;


    /*
    |--------------------------------------------------------------------------
    | SUBJECT LIST
    |--------------------------------------------------------------------------
    */

    $subjectCodeMap[
        $subjectCode
    ] =
        $subjectCode;


    /*
    |--------------------------------------------------------------------------
    | SUBJECT TYPE
    |--------------------------------------------------------------------------
    */

    if (
        isset(
            $storedRow->subject_type
        ) &&
        $storedRow->subject_type !== ''
    ) {

        $subjectTypeMap[
            $subjectCode
        ] =
            $storedRow
                ->subject_type;
    }


    /*
    |--------------------------------------------------------------------------
    | SUBJECT NAME
    |--------------------------------------------------------------------------
    */

    if (
        isset(
            $storedRow->subject_name
        ) &&
        trim(
            (string)$storedRow
                ->subject_name
        ) !== ''
    ) {

        $storedSubjectNameMap[
            $subjectCode
        ] =
            $storedRow
                ->subject_name;

    }

}


$subjectCodes =
    array_values(
        $subjectCodeMap
    );


/*
|--------------------------------------------------------------------------
| STEP 5
| UNIVERSITY SUBJECT DETAILS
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


    foreach (
        $subjectModels
        as $subjectModel
    ) {


        $subjectDetails[
            $subjectModel->subject_code
        ] =
            $subjectModel;


        if (
            !empty(
                $subjectModel
                    ->subject_type
            )
        ) {

            $subjectTypeMap[
                $subjectModel
                    ->subject_code
            ] =
                $subjectModel
                    ->subject_type;

        }

    }

}


/*
|--------------------------------------------------------------------------
| SUBJECT SORTING
|--------------------------------------------------------------------------
|
| Theory first, then Lab, then subject code.
|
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
| FETCH STORED SGPA FROM AUTONOMOUS MARKS
|--------------------------------------------------------------------------
|
| NO CALCULATION.
|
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


foreach (
    $storedSgpaRows
    as $sgpaRow
) {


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
| FETCH LATEST UNIVERSITY MARKS
|--------------------------------------------------------------------------
|
| Comparison rule:
|
| stu_regno
| + stu_semester
| + paper_code
| + status = 0
|
| Highest sl_no = latest active result
|
|--------------------------------------------------------------------------
*/

$latestUniversityMap = [];


/*
|--------------------------------------------------------------------------
| SUBJECT + SGPA
|--------------------------------------------------------------------------
*/

$universityPaperCodes =
    $subjectCodes;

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


    /*
    |--------------------------------------------------------------------------
    | ORDER DESC
    |--------------------------------------------------------------------------
    |
    | The first row encountered for same:
    |
    | registration + paper
    |
    | is therefore the latest row.
    |
    |--------------------------------------------------------------------------
    */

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


        $regno =
            trim(
                (string)$universityRow
                    ->stu_regno
            );


        $paperCode =
            trim(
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
        | First one = latest because sl_no DESC.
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
                    $universityRow
                        ->grade,

                'sl_no' =>
                    $universityRow
                        ->sl_no,

            ];

        }

    }

}


/*
|--------------------------------------------------------------------------
| STEP 8
| BRANCH / SECTION MASTER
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


    foreach (
        $branchRows
        as $branchRow
    ) {


        $branchMap[
            $branchRow
                ->section_master_id
        ] =
            $branchRow
                ->section_master_name;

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
                        No stored subject result found.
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


                        <!-- ==================================================
                             HEADER 1
                             ================================================== -->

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


                        <!-- ==================================================
                             HEADER 2 : SUBJECT NAME
                             ================================================== -->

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


                                /*
                                |--------------------------------------------------------------------------
                                | SUBJECT NAME
                                |--------------------------------------------------------------------------
                                */

                                if (
                                    isset(
                                        $storedSubjectNameMap[
                                            $subjectCode
                                        ]
                                    )
                                ) {


                                    $subjectName =
                                        $storedSubjectNameMap[
                                            $subjectCode
                                        ];


                                } elseif (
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


                                } else {


                                    $subjectName =
                                        $subjectCode;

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


                        /*
                        |--------------------------------------------------------------------------
                        | STUDENT ROWS
                        |--------------------------------------------------------------------------
                        */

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


                            $registrationNo =
                                trim(
                                    (string)$student[
                                        'regd'
                                    ]
                                );


                            $studentInfo =
                                $student[
                                    'info'
                                ];


                            $studentMaster =
                                $student[
                                    'master'
                                ];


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
                            | BRANCH NAME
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
                            | PUBLISH CONTENT
                            |--------------------------------------------------------------------------
                            |
                            | resultpublish format:
                            |
                            | regd
                            | ^semester
                            | ^examname
                            | ^session
                            | ^paper*grade
                            | ...
                            | ^SGPA*value
                            |
                            |--------------------------------------------------------------------------
                            */

                            $content =

                                $registrationNo

                                . '^' .

                                $s

                                . '^' .

                                $examname

                                . '^' .

                                $currentsession;

                        ?>


                        <tr>


                            <!-- =================================================
                                 EXISTING FIRST COLUMN
                                 ================================================= -->

                            <th class="text-center">

                                <?= Html::encode(
                                    $branchName
                                ) ?>

                            </th>


                            <!-- =================================================
                                 REGISTRATION
                                 ================================================= -->

                            <th class="text-center">

                                <?= Html::encode(
                                    $registrationNo
                                ) ?>

                            </th>


                            <!-- =================================================
                                 STUDENT NAME
                                 ================================================= -->

                            <th class="text-center">

                                <?= Html::encode(
                                    $studentName
                                ) ?>

                            </th>


                            <?php


                            /*
                            |--------------------------------------------------------------------------
                            | SUBJECTS
                            |--------------------------------------------------------------------------
                            */

                            foreach (
                                $subjectCodes
                                as $subjectCode
                            ) {


                                /*
                                |--------------------------------------------------------------------------
                                | AUTONOMOUS FINAL GRADE
                                |--------------------------------------------------------------------------
                                */

                                $storedGrade =

                                    $gradeMap[
                                        $studentId
                                    ][
                                        $subjectCode
                                    ]

                                    ?? null;


                                /*
                                |--------------------------------------------------------------------------
                                | LATEST UNIVERSITY MARKS GRADE
                                |--------------------------------------------------------------------------
                                */

                                $publishedGrade =
                                    null;


                                $publishedSlNo =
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


                                    $publishedGrade =

                                        $latestUniversityMap[
                                            $registrationNo
                                        ][
                                            $subjectCode
                                        ][
                                            'grade'
                                        ];


                                    $publishedSlNo =

                                        $latestUniversityMap[
                                            $registrationNo
                                        ][
                                            $subjectCode
                                        ][
                                            'sl_no'
                                        ];

                                }


                                /*
                                |--------------------------------------------------------------------------
                                | COMPARE
                                |--------------------------------------------------------------------------
                                */

                                $isMismatch =
                                    false;


                                if (
                                    $storedGrade !== null &&
                                    $storedGrade !== '' &&
                                    $publishedGrade !== null &&
                                    $publishedGrade !== ''
                                ) {


                                    $autonomousGradeCompare =
                                        strtoupper(
                                            trim(
                                                (string)$storedGrade
                                            )
                                        );


                                    $universityGradeCompare =
                                        strtoupper(
                                            trim(
                                                (string)$publishedGrade
                                            )
                                        );


                                    if (
                                        $autonomousGradeCompare !==
                                        $universityGradeCompare
                                    ) {


                                        $isMismatch =
                                            true;

                                    }

                                }


                                /*
                                |--------------------------------------------------------------------------
                                | CSS
                                |--------------------------------------------------------------------------
                                */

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
                                | AUTONOMOUS RESULT EXISTS
                                |--------------------------------------------------------------------------
                                */

                                if (
                                    $storedGrade !== null &&
                                    $storedGrade !== ''
                                ) {


                                    /*
                                    |--------------------------------------------------------------------------
                                    | CURRENT FINAL GRADE
                                    |--------------------------------------------------------------------------
                                    */

                                    echo Html::encode(
                                        $storedGrade
                                    );


                                    /*
                                    |--------------------------------------------------------------------------
                                    | MISMATCH
                                    |--------------------------------------------------------------------------
                                    */

                                    if ($isMismatch) {


                                        echo "<small>";

                                        echo "Published: ";

                                        echo Html::encode(
                                            $publishedGrade
                                        );

                                        echo "</small>";

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | PUBLISH AUTONOMOUS GRADE
                                    |--------------------------------------------------------------------------
                                    |
                                    | IMPORTANT:
                                    |
                                    | Even when UniversityMarks is different,
                                    | we post AutonomousMarks grade.
                                    |
                                    |--------------------------------------------------------------------------
                                    */

                                    $content .=

                                        '^' .

                                        $subjectCode .

                                        '*' .

                                        $storedGrade;


                                } else {


                                    echo '-';

                                }


                                echo "</td>";

                            }


                            /*
                            |--------------------------------------------------------------------------
                            | AUTONOMOUS SGPA
                            |--------------------------------------------------------------------------
                            */

                            $storedSgpa =

                                $sgpaMap[
                                    $studentId
                                ]

                                ?? null;


                            /*
                            |--------------------------------------------------------------------------
                            | UNIVERSITY MARKS LATEST SGPA
                            |--------------------------------------------------------------------------
                            */

                            $publishedSgpa =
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


                                $publishedSgpa =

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
                            | SGPA COMPARE
                            |--------------------------------------------------------------------------
                            |
                            | Numeric:
                            |
                            | 8.2 == 8.20
                            |
                            |--------------------------------------------------------------------------
                            */

                            $isSgpaMismatch =
                                false;


                            if (
                                $storedSgpa !== null &&
                                $storedSgpa !== '' &&
                                $publishedSgpa !== null &&
                                $publishedSgpa !== ''
                            ) {


                                if (
                                    is_numeric(
                                        $storedSgpa
                                    ) &&
                                    is_numeric(
                                        $publishedSgpa
                                    )
                                ) {


                                    $isSgpaMismatch =

                                        abs(

                                            (float)$storedSgpa

                                            -

                                            (float)$publishedSgpa

                                        ) > 0.001;


                                } else {


                                    $isSgpaMismatch =

                                        trim(
                                            (string)$storedSgpa
                                        )

                                        !==

                                        trim(
                                            (string)$publishedSgpa
                                        );

                                }

                            }

                            ?>


                            <!-- =================================================
                                 SGPA
                                 ================================================= -->

                            <th
                                class="text-center <?= $isSgpaMismatch ? 'result-mismatch' : '' ?>"
                            >


                                <?php


                                if (
                                    $storedSgpa !== null &&
                                    $storedSgpa !== ''
                                ) {


                                    /*
                                    |--------------------------------------------------------------------------
                                    | AUTONOMOUS SGPA
                                    |--------------------------------------------------------------------------
                                    */

                                    echo Html::encode(
                                        $storedSgpa
                                    );


                                    /*
                                    |--------------------------------------------------------------------------
                                    | SGPA MISMATCH
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        $isSgpaMismatch
                                    ) {


                                        echo "<small>";

                                        echo "Published: ";

                                        echo Html::encode(
                                            $publishedSgpa
                                        );

                                        echo "</small>";

                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | PUBLISH STORED AUTONOMOUS SGPA
                                    |--------------------------------------------------------------------------
                                    */

                                    $content .=

                                        '^SGPA*' .

                                        $storedSgpa;


                                } else {


                                    echo
                                        '<span class="result-missing">' .
                                        'NOT STORED' .
                                        '</span>';

                                }


                                ?>


                            </th>


                            <!-- =================================================
                                 PUBLISH CHECKBOX
                                 ================================================= -->

                            <td class="text-center">


                                <?php


                                /*
                                |--------------------------------------------------------------------------
                                | ONLY IF SGPA EXISTS
                                |--------------------------------------------------------------------------
                                */

                                if (
                                    $storedSgpa !== null &&
                                    $storedSgpa !== ''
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


                        <!-- ==================================================
                             PUBLISH BUTTON
                             ================================================== -->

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
    | VALIDATE BEFORE PUBLISH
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