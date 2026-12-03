<?php
namespace app\modules\academics\controllers;
use yii\web\Controller;
use Yii;
use app\modules\academics\models\UniversityMarks;
use app\modules\employee\models\EmpMasterSearch;
use app\modules\student\models\StuMasterSearch;
use app\modules\student\models\StuMaster;
use app\modules\sms\models\Sms;
use app\modules\sms\models\SmsSearch;
use app\modules\employee\models\EmpMaster;
use app\modules\student\models\StuMasterspecialforattendancereport;
use app\modules\student\models\StuInfo;
use app\modules\employee\models\EmpInfo;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\SectionDefined;
use app\modules\course\models\SectionMaster;
use app\modules\student\models\StuGuardians;
use app\modules\academics\models\AutonomousMarks;
use app\modules\academics\models\UniversitySubjects;
use app\models\City;
use yii\widgets\ActiveForm;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use kartik\grid\EditableColumnAction;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use yii\filters\VerbFilter;
use Mpdf\Mpdf;
use app\modules\academics\models\TabulationRegistrar;
class NewBulkTrsheetDownloadController extends Controller
{
     public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'tabulation-pdf' => ['post'],
                    'provisional-certificate' => ['post'],
                ],
            ],
        ];
    }
    
private function getTrGradeVerification($studentId)
{
    $stuMast = StuMaster::findOne($studentId);
    $stuInf = StuInfo::findOne(['stu_info_stu_master_id' => $studentId]);

    if (!$stuMast || !$stuInf) {
        return [];
    }

    $autonomousMarks = AutonomousMarks::find()
        ->where(['stu_id' => $studentId])
        ->andWhere(['IS NOT', 'subject_type', null])
        ->orderBy(['semester' => SORT_ASC, 'subject_code' => SORT_ASC])
        ->all();

    $result = [];

    foreach ($autonomousMarks as $mark) {

        $subjectCode = trim((string)$mark->subject_code);
        $semester = (int)$mark->semester;

        /*
         * EXACT SAME LOGIC USED IN STUDENT RESULT VIEW:
         * stu_regno, stu_semester, status = 0,
         * paper_code, latest sl_no
         */
        $studentMark = UniversityMarks::find()
            ->andWhere(['stu_regno' => $stuInf->stu_unique_id, 'stu_semester' => $semester, 'status' => '0', 'paper_code' => $subjectCode])
            ->orderBy(['sl_no' => SORT_DESC])
            ->one();

        $trGrade = trim(strtoupper((string)$mark->grade));
        $studentGrade = $studentMark ? trim(strtoupper((string)$studentMark->grade)) : null;
        $isMatch = ($studentGrade !== null && $trGrade === $studentGrade);

        $subject = UniversitySubjects::findOne(['subject_code' => $subjectCode]);

        $result[] = [
            'semester' => $semester,
            'subject_code' => $subjectCode,
            'subject_name' => $subject ? $subject->subject_name : ($mark->sub_name ?? '-'),
            'tr_grade' => $trGrade,
            'student_grade' => $studentGrade,
            'university_mark_id' => $studentMark ? $studentMark->sl_no : null,
            'match' => $isMatch,
        ];
    }

    return $result;
} 

private function getTrSgpaVerification($studentId)
{
    $stuInf = StuInfo::findOne(['stu_info_stu_master_id' => $studentId]);

    if (!$stuInf) {
        return [];
    }

    $semesters = AutonomousMarks::find()
        ->select('semester')
        ->distinct()
        ->where(['stu_id' => $studentId])
        ->orderBy(['semester' => SORT_ASC])
        ->all();

    $result = [];

    foreach ($semesters as $semRow) {

        $semester = (int)$semRow->semester;

        /*
         * SGPA used in TR sheet
         */
        $trSgpaRow = AutonomousMarks::find()
            ->where(['stu_id' => $studentId, 'semester' => $semester, 'subject_type' => null])
            ->one();

        $trSgpa = null;

        if ($trSgpaRow && is_numeric($trSgpaRow->sgpa)) {
            $trSgpa = round((float)$trSgpaRow->sgpa, 2);
        }

        /*
         * SGPA actually shown to student
         */
        $studentSgpaRow = UniversityMarks::find()
            ->where(['stu_regno' => $stuInf->stu_unique_id, 'stu_semester' => $semester, 'paper_code' => 'SGPA'])
            ->orderBy(['sl_no' => SORT_DESC])
            ->one();

        $studentSgpa = null;

        if ($studentSgpaRow && is_numeric($studentSgpaRow->grade)) {
            $studentSgpa = round((float)$studentSgpaRow->grade, 2);
        }

        $match = ($trSgpa !== null && $studentSgpa !== null && abs($trSgpa - $studentSgpa) < 0.001);

        $result[] = [
            'semester' => $semester,
            'tr_sgpa' => $trSgpa,
            'student_sgpa' => $studentSgpa,
            'match' => $match,
        ];
    }

    return $result;
}

private function getTrMarkVerification($studentId)
{
    $studentId = (int)$studentId;
    $stuMast = StuMaster::findOne($studentId);

    if (!$stuMast) {
        return [];
    }

    $gradeRanges = [
        100 => [
            'O' => ['min' => 90, 'max' => 100],
            'E' => ['min' => 80, 'max' => 89],
            'A' => ['min' => 70, 'max' => 79],
            'B' => ['min' => 60, 'max' => 69],
            'C' => ['min' => 50, 'max' => 59],
            'D' => ['min' => 40, 'max' => 49],
            'F' => ['min' => 0, 'max' => 39],
        ],
        200 => [
            'O' => ['min' => 180, 'max' => 200],
            'E' => ['min' => 160, 'max' => 179],
            'A' => ['min' => 140, 'max' => 159],
            'B' => ['min' => 120, 'max' => 139],
            'C' => ['min' => 100, 'max' => 119],
            'D' => ['min' => 80, 'max' => 99],
            'F' => ['min' => 0, 'max' => 79],
        ],
    ];

    $onlyEndSemPaperCodes = [
        'MC-T-AE-107',
        'MC-T-OO-401', 'MC-T-OO-402', 'MC-T-OO-403', 'MC-T-OO-404', 'MC-T-OO-405',
        'MC-T-OO-406', 'MC-T-OO-407', 'MC-T-OO-408', 'MC-T-OO-409', 'MC-T-OO-410',
        'MC-T-OO-411', 'MC-T-OO-412', 'MC-T-OO-413', 'MC-T-OO-414', 'MC-T-OO-415',
        'MC-T-OO-416', 'MC-T-OO-417', 'MC-T-OO-418', 'MC-T-OO-419', 'MC-T-OO-420',
         'MB-T-OO-400', 'MB-T-OO-401', 'MB-T-OO-402', 'MB-T-OO-403', 'MB-T-OO-404',
    'MB-T-OO-405', 'MB-T-OO-406', 'MB-T-OO-407', 'MB-T-OO-408', 'MB-T-OO-409',
    'MB-T-OO-410', 'MB-T-OO-411', 'MB-T-OO-412', 'MB-T-OO-413', 'MB-T-OO-414',
    'MB-T-OO-415', 'MB-T-OO-416', 'MB-T-OO-417', 'MB-T-OO-418', 'MB-T-OO-419',
    'MB-T-OO-420', 'MB-T-OO-421', 'MB-T-OO-422', 'MB-T-OO-423', 'MB-T-OO-424',
    'MB-T-OO-425', 'MB-T-OO-426', 'MB-T-OO-427', 'MB-T-OO-428', 'MB-T-OO-429',
    'MB-T-OO-430', 'MB-T-OO-431', 'MB-T-OO-432', 'MB-T-OO-433', 'MB-T-OO-434',
    ];

    $internshipCodes = ['MC-P-SC-307', 'MC-P-PJ-404', 'MC-P-PS-401'];

    $marks = AutonomousMarks::find()
        ->where(['stu_id' => $studentId])
        ->andWhere(['IS NOT', 'subject_type', null])
        ->orderBy(['semester' => SORT_ASC, 'subject_code' => SORT_ASC])
        ->all();

    $result = [];

    foreach ($marks as $mark) {

        $semester = (int)$mark->semester;
        $subjectCode = trim((string)$mark->subject_code);
        $subjectType = strtoupper(trim((string)$mark->subject_type));
        $grade = strtoupper(trim((string)$mark->grade));

        $subject = UniversitySubjects::findOne(['subject_code' => $subjectCode]);
        $subjectName = $subject ? $subject->subject_name : ($mark->sub_name ?? $subjectCode);

        $saved = TabulationRegistrar::find()
            ->where(['tr_stu_master_id' => $studentId, 'tr_semester' => $semester, 'tr_subject_code' => $subjectCode, 'tr_is_status' => 0])
            ->one();

        $row = [
            'semester' => $semester,
            'subject_code' => $subjectCode,
            'subject_name' => $subjectName,
            'subject_credit' => is_numeric($mark->subject_credit) ? (float)$mark->subject_credit : 0,
            'subject_type' => $subjectType,
            'display_type' => $subjectType,
            'grade' => $grade,
            'full_mark' => 0,
            'grade_min' => null,
            'grade_max' => null,
            'original_exact_total' => 0,
            'adjustment_min' => 0,
            'adjustment_max' => 0,

            'mid_sem' => null,
            'ssp' => null,
            'quiz' => null,
            'assignment' => null,
            'attendance' => null,
            'end_sem' => null,
            'internal_total' => null,

            'dpvv' => null,
            'lab_record' => null,
            'esle' => null,
            'lab_attendance' => null,

            'internship_internal' => null,
            'internship_external' => null,
            'internship_attendance' => null,
            'internship_quiz' => null,

            'total' => 0,
            'match' => false,
        ];

        /*
         * THEORY
         */
        if ($subjectType === 'T') {

            $originalEndSem = is_numeric($mark->end_sem) ? (float)$mark->end_sem : 0;

            if (in_array($subjectCode, $onlyEndSemPaperCodes, true)) {

                $row['display_type'] = 'T-ESE';
                $row['end_sem'] = round($originalEndSem);
                $row['original_exact_total'] = $originalEndSem;
                $row['total'] = round($originalEndSem);
                $row['full_mark'] = 100;

            } else {

                $originalMidSem = is_numeric($mark->mid_sem) ? (float)$mark->mid_sem : 0;
                $originalSsp = is_numeric($mark->subject_specific_project) ? (float)$mark->subject_specific_project : 0;
                $originalQuiz = is_numeric($mark->quiz) ? (float)$mark->quiz : 0;
                $originalAssignment = is_numeric($mark->assignment) ? (float)$mark->assignment : 0;
                $originalAttendance = is_numeric($mark->attendance) ? (float)$mark->attendance : 0;

                $originalExact = $originalMidSem + $originalSsp + $originalQuiz + $originalAssignment + $originalAttendance + $originalEndSem;

                $row['original_exact_total'] = $originalExact;

                $row['mid_sem'] = ($saved && $saved->tr_mid_sem !== null) ? (float)$saved->tr_mid_sem : round($originalMidSem);
                $row['ssp'] = ($saved && $saved->tr_subject_specific_project !== null) ? (float)$saved->tr_subject_specific_project : round($originalSsp);
                $row['quiz'] = ($saved && $saved->tr_quiz !== null) ? (float)$saved->tr_quiz : round($originalQuiz);
                $row['assignment'] = ($saved && $saved->tr_assignment !== null) ? (float)$saved->tr_assignment : round($originalAssignment);
                $row['attendance'] = ($saved && $saved->tr_attendance !== null) ? (float)$saved->tr_attendance : round($originalAttendance);
                $row['end_sem'] = round($originalEndSem);

                $row['internal_total'] = $row['mid_sem'] + $row['ssp'] + $row['quiz'] + $row['assignment'] + $row['attendance'];
                $row['total'] = $row['internal_total'] + $row['end_sem'];
                $row['full_mark'] = 200;
            }
        }

        /*
         * LAB / INTERNSHIP
         */
        elseif ($subjectType === 'L') {

            $internshipPaperCodes = ['MC-P-SC-307', 'MB-P-SC-404', 'MB-P-SC-304'];

            $isInternshipPaper = ($subjectCode === 'MC-P-PJ-404' || in_array($subjectCode, $internshipPaperCodes, true));

            /*
             * INTERNSHIP / PROJECT
             */
            if ($isInternshipPaper) {

                $row['display_type'] = 'INTERNSHIP';

                $originalInternal = (isset($mark->internal) && is_numeric($mark->internal)) ? (float)$mark->internal : 0;
                $originalExternal = (isset($mark->external) && is_numeric($mark->external)) ? (float)$mark->external : 0;
                $originalAttendance = (isset($mark->attendance) && is_numeric($mark->attendance)) ? (float)$mark->attendance : 0;
                $originalQuiz = (isset($mark->quiz) && is_numeric($mark->quiz)) ? (float)$mark->quiz : 0;

                $originalExact = $originalInternal + $originalExternal + $originalAttendance + $originalQuiz;

                $row['original_exact_total'] = $originalExact;

                $row['internship_internal'] = ($saved && $saved->tr_internship_internal !== null) ? (float)$saved->tr_internship_internal : (int)round($originalInternal);
                $row['internship_external'] = ($saved && $saved->tr_internship_external !== null) ? (float)$saved->tr_internship_external : (int)round($originalExternal);
                $row['internship_attendance'] = ($saved && $saved->tr_internship_attendance !== null) ? (float)$saved->tr_internship_attendance : (int)round($originalAttendance);
                $row['internship_quiz'] = ($saved && $saved->tr_internship_quiz !== null) ? (float)$saved->tr_internship_quiz : (int)round($originalQuiz);

                $row['total'] = $row['internship_internal'] + $row['internship_external'] + $row['internship_attendance'] + $row['internship_quiz'];
                $row['full_mark'] = 100;
            }

            /*
             * NORMAL LAB
             */
            else {

                $row['display_type'] = 'LAB';

                $originalLabTotal = (isset($mark->end_sem) && is_numeric($mark->end_sem)) ? (float)$mark->end_sem : 0;
                $row['original_exact_total'] = $originalLabTotal;

                if ($saved && $saved->tr_dpvv !== null) {

                    $row['dpvv'] = (float)$saved->tr_dpvv;
                    $row['lab_record'] = (float)$saved->tr_lab_record;
                    $row['esle'] = (float)$saved->tr_esle;
                    $row['lab_attendance'] = (float)$saved->tr_lab_attendance;

                } else {

                    $labAttendance = round($originalLabTotal / 10);
                    $remaining = $originalLabTotal - $labAttendance;
                    $dpvv = round((40 / 90) * $remaining);
                    $labRecord = round((20 / 90) * $remaining);
                    $esle = $remaining - $dpvv - $labRecord;

                    $row['dpvv'] = $dpvv;
                    $row['lab_record'] = $labRecord;
                    $row['esle'] = $esle;
                    $row['lab_attendance'] = $labAttendance;
                }

                $row['total'] = $row['dpvv'] + $row['lab_record'] + $row['esle'] + $row['lab_attendance'];
                $row['full_mark'] = 100;
            }
        }

        /*
         * ORIGINAL EXACT ±2
         */
        $row['adjustment_min'] = $row['original_exact_total'] - 2;
        $row['adjustment_max'] = $row['original_exact_total'] + 2;

        /*
         * GRADE RANGE
         */
        if (isset($gradeRanges[$row['full_mark']][$grade])) {

            $row['grade_min'] = $gradeRanges[$row['full_mark']][$grade]['min'];
            $row['grade_max'] = $gradeRanges[$row['full_mark']][$grade]['max'];

            $gradeMatch = ($row['total'] >= $row['grade_min'] && $row['total'] <= $row['grade_max']);
            $withinAdjustment = ($row['total'] >= $row['adjustment_min'] && $row['total'] <= $row['adjustment_max']);

            $row['match'] = $gradeMatch && $withinAdjustment;
        }

        $result[] = $row;
    }

    return $result;
}
public function actionTrMarkVerification($studentId)
{
    $studentId = (int)$studentId;

    $stuMast = StuMaster::findOne($studentId);
    $stuInf = StuInfo::findOne(['stu_info_stu_master_id' => $studentId]);

    if (!$stuMast || !$stuInf) {
        throw new \yii\web\NotFoundHttpException('Student not found.');
    }

    /*
     * STEP 1 MUST STILL MATCH
     */
    $gradeVerification = $this->getTrGradeVerification($studentId);
    $sgpaVerification = $this->getTrSgpaVerification($studentId);

    foreach ($gradeVerification as $gradeRow) {
        if (!$gradeRow['match']) {
            throw new \yii\web\BadRequestHttpException('Subject grade verification is not complete.');
        }
    }

    foreach ($sgpaVerification as $sgpaRow) {
        if (!$sgpaRow['match']) {
            throw new \yii\web\BadRequestHttpException('SGPA verification is not complete.');
        }
    }

    /*
     * LOCK
     */
    $locked = TabulationRegistrar::find()
        ->where(['tr_stu_master_id' => $studentId, 'tr_is_status' => 0, 'tr_is_final' => 1, 'tr_is_locked' => 1])
        ->exists();

    /*
     * STEP 2
     */
    $rows = $this->getTrMarkVerification($studentId);
    $allMatched = true;

    foreach ($rows as $row) {
        if (!$row['match']) {
            $allMatched = false;
            break;
        }
    }

    return $this->render('tr-mark-verification', [
        'stuMast' => $stuMast,
        'stuInf' => $stuInf,
        'rows' => $rows,
        'allMatched' => $allMatched,
        'locked' => $locked,
        'instname' => Yii::$app->request->get('instname', ''),
        'pm' => Yii::$app->request->get('pm', ''),
    ]);
}


public function actionSaveTrComponents()
{
    if (!Yii::$app->request->isPost) {
        throw new \yii\web\BadRequestHttpException('Invalid request.');
    }

    $studentId = (int)Yii::$app->request->post('student_id');
    $semester = (int)Yii::$app->request->post('semester');
    $subjectCode = trim((string)Yii::$app->request->post('subject_code'));

    /*
     * GET ORIGINAL SERVER-SIDE VERIFICATION
     */
    $verification = $this->getTrMarkVerification($studentId);
    $target = null;

    foreach ($verification as $row) {
        if ((int)$row['semester'] === $semester && $row['subject_code'] === $subjectCode) {
            $target = $row;
            break;
        }
    }

    if (!$target) {
        throw new \yii\web\NotFoundHttpException('Subject not found.');
    }

    /*
     * LOCK CHECK
     */
    $locked = TabulationRegistrar::find()
        ->where(['tr_stu_master_id' => $studentId, 'tr_is_final' => 1, 'tr_is_locked' => 1, 'tr_is_status' => 0])
        ->exists();

    if ($locked) {
        throw new \yii\web\BadRequestHttpException('TR is already finalized and locked.');
    }

    /*
     * FIND / CREATE
     */
    $model = TabulationRegistrar::find()
        ->where(['tr_stu_master_id' => $studentId, 'tr_semester' => $semester, 'tr_subject_code' => $subjectCode])
        ->one();

    if (!$model) {

        $stuMast = StuMaster::findOne($studentId);
        $stuInf = StuInfo::findOne(['stu_info_stu_master_id' => $studentId]);

        if (!$stuMast || !$stuInf) {
            throw new \yii\web\NotFoundHttpException('Student record not found.');
        }

        $model = new TabulationRegistrar();

        $model->tr_course_id = $stuMast->stu_master_course_id;
        $model->tr_batch_id = $stuMast->stu_master_batch_id;
        $model->tr_stu_master_id = $studentId;
        $model->tr_stu_regd_no = $stuInf->stu_unique_id;
        $model->tr_semester = $semester;
        $model->tr_subject_code = $subjectCode;
        $model->tr_created_by = Yii::$app->user->id;
        $model->tr_created_at = date('Y-m-d H:i:s');
    }

    /*
     * CALCULATE FROM POSTED COMPONENTS
     */
    $total = 0;

    /*
     * THEORY
     */
    if ($target['display_type'] === 'T') {

        $midSem = (float)Yii::$app->request->post('mid_sem');
        $ssp = (float)Yii::$app->request->post('ssp');
        $quiz = (float)Yii::$app->request->post('quiz');
        $assignment = (float)Yii::$app->request->post('assignment');
        $attendance = (float)Yii::$app->request->post('attendance');

        /*
         * NEVER take ESE from browser.
         * Use original server-side ESE.
         */
        $endSem = (float)$target['end_sem'];

        $total = $midSem + $ssp + $quiz + $assignment + $attendance + $endSem;

        $model->tr_mid_sem = $midSem;
        $model->tr_subject_specific_project = $ssp;
        $model->tr_quiz = $quiz;
        $model->tr_assignment = $assignment;
        $model->tr_attendance = $attendance;
        $model->tr_end_sem = $endSem;
        $model->tr_internal_total = $midSem + $ssp + $quiz + $assignment + $attendance;
    }

    /*
     * LAB
     */
    elseif ($target['display_type'] === 'LAB') {

        $dpvv = (float)Yii::$app->request->post('dpvv');
        $labRecord = (float)Yii::$app->request->post('lab_record');
        $esle = (float)Yii::$app->request->post('esle');
        $labAttendance = (float)Yii::$app->request->post('lab_attendance');

        $total = $dpvv + $labRecord + $esle + $labAttendance;

        $model->tr_dpvv = $dpvv;
        $model->tr_lab_record = $labRecord;
        $model->tr_esle = $esle;
        $model->tr_lab_attendance = $labAttendance;
    }

    /*
     * INTERNSHIP
     */
    elseif ($target['display_type'] === 'INTERNSHIP') {

        $internal = (float)Yii::$app->request->post('internship_internal');
        $external = (float)Yii::$app->request->post('internship_external');
        $attendance = (float)Yii::$app->request->post('internship_attendance');
        $quiz = (float)Yii::$app->request->post('internship_quiz');

        $total = $internal + $external + $attendance + $quiz;

        $model->tr_internship_internal = $internal;
        $model->tr_internship_external = $external;
        $model->tr_internship_attendance = $attendance;
        $model->tr_internship_quiz = $quiz;
    }

    else {
        throw new \yii\web\BadRequestHttpException('This subject type cannot be adjusted.');
    }

    /*
     * Final TR display mark
     */
    $finalTotal = (int)round($total);

    /*
     * ORIGINAL FLOAT ±2 SERVER-SIDE CHECK
     */
    $originalExact = (float)$target['original_exact_total'];
    $allowedMin = $originalExact - 2;
    $allowedMax = $originalExact + 2;

    if ($finalTotal < $allowedMin || $finalTotal > $allowedMax) {
        throw new \yii\web\BadRequestHttpException('Adjusted total must remain within ±2 marks of the original exact total.');
    }

    /*
     * GRADE RANGE SERVER-SIDE CHECK
     */
    $gradeMin = (float)$target['grade_min'];
    $gradeMax = (float)$target['grade_max'];

    if ($finalTotal < $gradeMin || $finalTotal > $gradeMax) {
        throw new \yii\web\BadRequestHttpException('Adjusted total does not match the grade range.');
    }

    /*
     * COMMON DATA
     */
    $model->tr_subject_name = $target['subject_name'];
    $model->tr_subject_type = $target['subject_type'];
    $model->tr_subject_credit = $target['subject_credit'];

    /*
     * Actual recalculated total before final integer round.
     */
    $model->tr_total_mark_exact = $total;

    /*
     * Final displayed TR total
     */
    $model->tr_total_mark = $finalTotal;
    $model->tr_full_mark = $target['full_mark'];
    $model->tr_grade = $target['grade'];
    $model->tr_grade_min_mark = $target['grade_min'];
    $model->tr_grade_max_mark = $target['grade_max'];
    $model->tr_grade_match = 1;

    /*
     * Adjustment information
     */
    $model->tr_adjustment = $finalTotal - round($originalExact);
    $model->tr_adjusted_total_mark = $finalTotal;
    $model->tr_adjusted_by = Yii::$app->user->id;
    $model->tr_adjusted_at = date('Y-m-d H:i:s');

    /*
     * Still draft until actual Draft/Final button.
     */
    $model->tr_is_draft = 1;
    $model->tr_is_final = 0;
    $model->tr_is_locked = 0;
    $model->tr_is_status = 0;
    $model->tr_updated_by = Yii::$app->user->id;
    $model->tr_updated_at = date('Y-m-d H:i:s');

    /*
     * SAVE
     */
    if (!$model->save(false)) {
        throw new \Exception('Unable to save adjusted TR components.');
    }

    Yii::$app->session->setFlash('success', 'TR component adjustment saved successfully.');

    return $this->redirect([
        'tr-mark-verification',
        'studentId' => $studentId,
        'instname' => Yii::$app->request->post('instname'),
        'pm' => Yii::$app->request->post('pm'),
    ]);
}

   public function actionTabulationPdf()
    {
        if (isset($_POST['stu']))
        {
              $studentId = (int) $_POST['stu'];
            $stuMast=StuMaster::findOne(['stu_master_id'=>$_POST['stu']]);
            $stuInf=StuInfo::findOne(['stu_info_stu_master_id'=>$_POST['stu']]);
        if ($stuMast === null || $stuInf === null) {
            throw new \yii\web\NotFoundHttpException('Student record not found.');}

        if ((int) $stuMast->stu_master_course_id === 1 &&(int) $stuMast->stu_master_batch_id === 58) {
            return $this->generateBtechBatch58TabulationPdf($studentId,$stuMast,$stuInf);}
            $title=$stuInf->stu_unique_id."_".$stuInf->stu_first_name."_".$stuInf->stu_middle_name."_".$stuInf->stu_last_name;

if ($stuMast &&in_array((int)$stuMast->stu_master_course_id, [2, 3], true) &&in_array((int)$stuMast->stu_master_batch_id, [72, 73], true)) {

    if (isset($_POST['maker_checked']) &&$_POST['maker_checked'] == '1') {
        return $this->actionTabulationPdfMcaMba7273();}

  $gradeVerification = $this->getTrGradeVerification($studentId);
$sgpaVerification  = $this->getTrSgpaVerification($studentId);

$hasMismatch = false;

/*
 * CHECK SUBJECT GRADES
 */
foreach ($gradeVerification as $row) {
    if (!$row['match']) {
        $hasMismatch = true;
        break;
    }
}

/*
 * CHECK SGPA ALSO
 */
if (!$hasMismatch) {
    foreach ($sgpaVerification as $row) {
        if (!$row['match']) {
            $hasMismatch = true;
            break;
        }
    }
}

// return $this->render('tr-grade-checker', [
//     'stuMast' => $stuMast,
//     'stuInf' => $stuInf,

//     'gradeVerification' => $gradeVerification,
//     'sgpaVerification' => $sgpaVerification,

//     'hasMismatch' => $hasMismatch,

//     'instname' => Yii::$app->request->post('instname'),
//     'pm' => Yii::$app->request->post('pm'),
// ]);
return $this->render('tr-grade-checker', [

    'stuMast' => $stuMast,

    'stuInf' => $stuInf,

    'gradeVerification' => $gradeVerification,

    'sgpaVerification' => $sgpaVerification,

    'hasMismatch' => $hasMismatch,

    'instname' => Yii::$app->request->post('instname'),

    'pm' => Yii::$app->request->post('pm'),

]);
  
}
        }
    }
 
public function actionSaveTrMarkAdjustment()
{
    if (!Yii::$app->request->isPost) {
        throw new \yii\web\BadRequestHttpException('Invalid request.');
    }

    $studentId = (int)Yii::$app->request->post('student_id');
    $semester = (int)Yii::$app->request->post('semester');
    $subjectCode = trim((string)Yii::$app->request->post('subject_code'));
    $adjustedMark = (int)Yii::$app->request->post('adjusted_mark');

    /*
     * Recalculate server-side.
     * Never trust HTML form values.
     */
    $verification = $this->getTrMarkVerification($studentId);
    $target = null;

    foreach ($verification as $row) {
        if ((int)$row['semester'] === $semester && $row['subject_code'] === $subjectCode) {
            $target = $row;
            break;
        }
    }

    if (!$target) {
        throw new \yii\web\NotFoundHttpException('Subject not found.');
    }

    /*
     * Must be one of allowed valid marks.
     */
    if (!in_array($adjustedMark, $target['valid_marks'], true)) {
        throw new \yii\web\BadRequestHttpException('Selected mark is not allowed.');
    }

    /*
     * Check final lock.
     */
    $locked = TabulationRegistrar::find()
        ->where(['tr_stu_master_id' => $studentId, 'tr_is_final' => 1, 'tr_is_locked' => 1, 'tr_is_status' => 0])
        ->exists();

    if ($locked) {
        throw new \yii\web\BadRequestHttpException('Final TR is locked.');
    }

    /*
     * Find existing row.
     */
    $model = TabulationRegistrar::find()
        ->where(['tr_stu_master_id' => $studentId, 'tr_semester' => $semester, 'tr_subject_code' => $subjectCode])
        ->one();

    if (!$model) {
        $stuMast = StuMaster::findOne($studentId);
        $stuInf = StuInfo::findOne(['stu_info_stu_master_id' => $studentId]);

        $model = new TabulationRegistrar();
        $model->tr_course_id = $stuMast->stu_master_course_id;
        $model->tr_batch_id = $stuMast->stu_master_batch_id;
        $model->tr_stu_master_id = $studentId;
        $model->tr_stu_regd_no = $stuInf->stu_unique_id;
        $model->tr_semester = $semester;
        $model->tr_subject_code = $subjectCode;
        $model->tr_created_by = Yii::$app->user->id;
        $model->tr_created_at = date('Y-m-d H:i:s');
    }

    /*
     * Save verification adjustment only.
     * Do NOT modify AutonomousMarks.
     */
    $model->tr_subject_name = $target['subject_name'];
    $model->tr_subject_type = $target['subject_type'];
    $model->tr_subject_credit = $target['credit'];
    $model->tr_total_mark_exact = $target['exact_total'];
    $model->tr_total_mark = $target['printed_total'];
    $model->tr_full_mark = $target['full_mark'];
    $model->tr_grade = $target['grade'];
    $model->tr_grade_min_mark = $target['grade_min'];
    $model->tr_grade_max_mark = $target['grade_max'];
    $model->tr_adjusted_total_mark = $adjustedMark;
    $model->tr_adjustment = $adjustedMark - $target['printed_total'];
    $model->tr_grade_match = 1;
    $model->tr_adjusted_by = Yii::$app->user->id;
    $model->tr_adjusted_at = date('Y-m-d H:i:s');
    $model->tr_is_draft = 1;
    $model->tr_is_final = 0;
    $model->tr_is_locked = 0;
    $model->tr_is_status = 0;
    $model->tr_updated_by = Yii::$app->user->id;
    $model->tr_updated_at = date('Y-m-d H:i:s');

    $model->save(false);

    Yii::$app->session->setFlash('success', 'Mark adjustment saved successfully.');

    return $this->redirect([
        'tr-mark-verification',
        'studentId' => $studentId,
    ]);
}


public function actionSubmitTrVerification()
{
    if (!Yii::$app->request->isPost) {
        throw new \yii\web\BadRequestHttpException('Invalid request.');
    }

    $studentId = (int)Yii::$app->request->post('student_id');
    $submitType = trim((string)Yii::$app->request->post('submit_type'));

    /*
     * VALID SUBMISSION TYPE
     */
    if (!in_array($submitType, ['draft', 'final'], true)) {
        throw new \yii\web\BadRequestHttpException('Invalid submission type.');
    }

    /*
     * STUDENT
     */
    $stuMast = StuMaster::findOne($studentId);
    $stuInf = StuInfo::findOne(['stu_info_stu_master_id' => $studentId]);

    if (!$stuMast || !$stuInf) {
        throw new \yii\web\NotFoundHttpException('Student record not found.');
    }

    /*
     * FINAL LOCK CHECK
     */
    $alreadyLocked = TabulationRegistrar::find()
        ->where(['tr_stu_master_id' => $studentId, 'tr_is_final' => 1, 'tr_is_locked' => 1, 'tr_is_status' => 0])
        ->exists();

    if ($alreadyLocked) {
        throw new \yii\web\BadRequestHttpException('This TR has already been finalized and locked.');
    }

    /*
     * STEP 1 RE-CHECK
     */
    $gradeVerification = $this->getTrGradeVerification($studentId);
    $sgpaVerification = $this->getTrSgpaVerification($studentId);

    foreach ($gradeVerification as $gradeRow) {
        if (!$gradeRow['match']) {
            throw new \yii\web\BadRequestHttpException('Grade verification is not complete.');
        }
    }

    foreach ($sgpaVerification as $sgpaRow) {
        if (!$sgpaRow['match']) {
            throw new \yii\web\BadRequestHttpException('SGPA verification is not complete.');
        }
    }

    /*
     * STEP 2 RE-CHECK
     */
    $marks = $this->getTrMarkVerification($studentId);

    if (empty($marks)) {
        throw new \yii\web\BadRequestHttpException('No TR marks found for this student.');
    }

    foreach ($marks as $row) {
        if (empty($row['match'])) {
            throw new \yii\web\BadRequestHttpException('All TR marks must match their grade before submission.');
        }
    }

    /*
     * TRANSACTION
     */
    $transaction = Yii::$app->db->beginTransaction();

    try {

        /*
         * MARK PREVIOUS UNLOCKED ROWS AS REMOVED
         */
        TabulationRegistrar::updateAll(
            [
                'tr_is_status' => 2,
                'tr_updated_by' => Yii::$app->user->id,
                'tr_updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tr_stu_master_id' => $studentId,
                'tr_is_locked' => 0,
            ]
        );

        /*
         * SAVE EACH SUBJECT
         */
        foreach ($marks as $row) {

            $model = TabulationRegistrar::find()
                ->where(['tr_stu_master_id' => $studentId, 'tr_semester' => $row['semester'], 'tr_subject_code' => $row['subject_code']])
                ->one();

            if (!$model) {
                $model = new TabulationRegistrar();
                $model->tr_created_by = Yii::$app->user->id;
                $model->tr_created_at = date('Y-m-d H:i:s');
            }

            /*
             * STUDENT / COURSE
             */
            $model->tr_course_id = $stuMast->stu_master_course_id;
            $model->tr_batch_id = $stuMast->stu_master_batch_id;
            $model->tr_stu_master_id = $studentId;
            $model->tr_stu_regd_no = $stuInf->stu_unique_id;

            /*
             * SUBJECT
             */
            $model->tr_semester = $row['semester'];
            $model->tr_subject_code = $row['subject_code'];
            $model->tr_subject_name = $row['subject_name'];
            $model->tr_subject_type = $row['subject_type'];
            $model->tr_subject_credit = $row['subject_credit'];

            /*
             * RESET COMPONENTS FIRST
             */
            $model->tr_mid_sem = null;
            $model->tr_subject_specific_project = null;
            $model->tr_quiz = null;
            $model->tr_assignment = null;
            $model->tr_surprise_test = null;
            $model->tr_attendance = null;
            $model->tr_internal_total = null;
            $model->tr_end_sem = null;

            $model->tr_dpvv = null;
            $model->tr_lab_record = null;
            $model->tr_esle = null;
            $model->tr_lab_attendance = null;

            $model->tr_internship_internal = null;
            $model->tr_internship_external = null;
            $model->tr_internship_attendance = null;
            $model->tr_internship_quiz = null;

            /*
             * NORMAL THEORY
             */
            if ($row['display_type'] === 'T') {
                $model->tr_mid_sem = $row['mid_sem'];
                $model->tr_subject_specific_project = $row['ssp'];
                $model->tr_quiz = $row['quiz'];
                $model->tr_assignment = $row['assignment'];
                $model->tr_attendance = $row['attendance'];
                $model->tr_internal_total = $row['internal_total'];
                $model->tr_end_sem = $row['end_sem'];
            }

            /*
             * ONLY ESE THEORY
             */
            elseif ($row['display_type'] === 'T-ESE') {
                $model->tr_end_sem = $row['end_sem'];
            }

            /*
             * NORMAL LAB
             */
            elseif ($row['display_type'] === 'LAB') {
                $model->tr_dpvv = $row['dpvv'];
                $model->tr_lab_record = $row['lab_record'];
                $model->tr_esle = $row['esle'];
                $model->tr_lab_attendance = $row['lab_attendance'];
            }

            /*
             * INTERNSHIP / PROJECT
             */
            elseif ($row['display_type'] === 'INTERNSHIP') {
                $model->tr_internship_internal = $row['internship_internal'];
                $model->tr_internship_external = $row['internship_external'];
                $model->tr_internship_attendance = $row['internship_attendance'];
                $model->tr_internship_quiz = $row['internship_quiz'];
            }

            /*
             * TOTAL / GRADE
             */
            $model->tr_total_mark_exact = $row['total'];
            $model->tr_total_mark = (int)round($row['total']);
            $model->tr_full_mark = $row['full_mark'];
            $model->tr_grade = $row['grade'];
            $model->tr_grade_min_mark = $row['grade_min'];
            $model->tr_grade_max_mark = $row['grade_max'];
            $model->tr_grade_match = 1;

            /*
             * ADJUSTMENT INFORMATION
             */
            $originalExact = isset($row['original_exact_total']) ? (float)$row['original_exact_total'] : (float)$row['total'];

            $model->tr_adjustment = (int)round($row['total']) - (int)round($originalExact);

            if (abs((float)$row['total'] - $originalExact) > 0.001) {
                $model->tr_adjusted_total_mark = (int)round($row['total']);
            } else {
                $model->tr_adjusted_total_mark = null;
                $model->tr_adjustment = 0;
            }

            /*
             * ACTIVE RECORD
             */
            $model->tr_is_status = 0;

            /*
             * DRAFT
             */
            if ($submitType === 'draft') {
                $model->tr_is_draft = 1;
                $model->tr_is_final = 0;
                $model->tr_is_locked = 0;
                $model->tr_finalized_by = null;
                $model->tr_finalized_at = null;
                $model->tr_locked_by = null;
                $model->tr_locked_at = null;
            }

            /*
             * FINAL
             */
            else {
                $model->tr_is_draft = 0;
                $model->tr_is_final = 1;
                $model->tr_is_locked = 1;
                $model->tr_finalized_by = Yii::$app->user->id;
                $model->tr_finalized_at = date('Y-m-d H:i:s');
                $model->tr_locked_by = Yii::$app->user->id;
                $model->tr_locked_at = date('Y-m-d H:i:s');
            }

            /*
             * AUDIT
             */
            $model->tr_updated_by = Yii::$app->user->id;
            $model->tr_updated_at = date('Y-m-d H:i:s');

            /*
             * SAVE
             */
            if (!$model->save(false)) {
                throw new \Exception('Unable to save subject: ' . $row['subject_code']);
            }
        }

        $transaction->commit();

        if ($submitType === 'draft') {
            Yii::$app->session->setFlash('success', 'TR saved successfully as Draft.');
        } else {
            Yii::$app->session->setFlash('success', 'TR finalized and locked successfully.');
        }

        return $this->redirect([
            'tr-mark-verification',
            'studentId' => $studentId,
            'instname' => Yii::$app->request->post('instname', ''),
            'pm' => Yii::$app->request->post('pm', ''),
        ]);

    } catch (\Throwable $e) {
        $transaction->rollBack();
        throw $e;
    }
}
public function actionTabulation()
{
    $student_data = $selected_list = [];

    $model = new StuMasterspecialforattendancereport();
    $info = new StuInfo();


    /*
     * ============================================================
     * FORM SUBMIT
     * ============================================================
     */
    if($model->load(Yii::$app->request->post()))
    {
        if(empty($model->report_batch_id))
        {
            Yii::$app->getSession()->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b> "
                .Yii::t(
                    'report',
                    'Select Course, Batch and Section/House.'
                )
                ."</b>"
            );

            return $this->redirect(['tabulation']);
        }


        if(empty($model->report_section_id))
        {
            Yii::$app->getSession()->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b> "
                .Yii::t(
                    'report',
                    'Select Course, Batch and Section/House.'
                )
                ."</b>"
            );

            return $this->redirect(['tabulation']);
        }


        if(Yii::$app->request->isAjax)
        {
            Yii::$app->response->format =
                \yii\web\Response::FORMAT_JSON;

            return ActiveForm::validateMultiple([
                $model,
                $info
            ]);
        }


        $selected_list = isset($_POST['s_info'])
            ? $_POST['s_info']
            : [];


        /*
         * ========================================================
         * STUDENT QUERY
         * ========================================================
         */
        $query1 = new \yii\db\Query();

        $query1
            ->select('*')
            ->from('stu_master stu')
            ->join(
                'join',
                'stu_info s_info',
                's_info.stu_info_id = stu.stu_master_stu_info_id'
            )
            ->where([
                'stu.is_status' => 0
            ])
            ->andWhere([
                'stu.stu_master_stu_status_id' => 0
            ])
            ->andFilterWhere([
                'stu.stu_master_course_id' =>
                    $model->stu_master_course_id,

                'stu.stu_master_batch_id' =>
                    $model->report_batch_id,

                'stu.stu_master_section_id' =>
                    $model->report_section_id
            ]);


        $student_data =
            $query1
                ->createCommand()
                ->queryAll();


        /*
         * ========================================================
         * STORE EVERYTHING NEEDED FOR TAB/PAGINATION GET REQUESTS
         * ========================================================
         */

        Yii::$app->session->set(
            'data["stuData"]',
            $student_data
        );

        Yii::$app->session->set(
            'data["selection"]',
            $selected_list
        );

        Yii::$app->session->set(
            'data["section"]',
            $model->report_section_id
        );

        Yii::$app->session->set(
            'data["batch"]',
            $model->report_batch_id
        );

        Yii::$app->session->set(
            'data["course"]',
            $model->stu_master_course_id
        );

        /*
         * IMPORTANT:
         * These were previously not stored.
         * Tab/page GET requests need them too.
         */
        Yii::$app->session->set(
            'data["prov"]',
            $model->prov
        );

        Yii::$app->session->set(
            'data["marksheet"]',
            $model->marksheet
        );

        Yii::$app->session->set(
            'data["instname"]',
            $model->institute_name
        );


        if(empty($student_data))
        {
            Yii::$app->getSession()->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b> "
                .Yii::t(
                    'report',
                    'No Record Found For This Criteria.'
                )
                ."</b>"
            );

            return $this->redirect(['tabulation']);
        }


        /*
         * ========================================================
         * INITIAL REPORT VIEW
         * ========================================================
         */
        return $this->render(
            'tabulation_stu_info_report',
            [
                'student_data' => $student_data,
                'selected_list' => $selected_list,
                'batch' => $model->report_batch_id,
                'course' => $model->stu_master_course_id,
                'section' => $model->report_section_id,
                'prov' => $model->prov,
                'maskr' => $model->marksheet,
                'instname' => $model->institute_name,
            ]
        );
    }


    /*
     * ============================================================
     * TAB / PAGINATION GET REQUEST
     *
     * Example:
     * ?tab=normal&page=2
     * ?tab=backlog&page=1
     * ============================================================
     */
    else if(
        Yii::$app->request->get('tab') !== null
        ||
        Yii::$app->request->get('page') !== null
    )
    {
        $student_data =
            Yii::$app->session->get(
                'data["stuData"]'
            );

        $selected_list =
            Yii::$app->session->get(
                'data["selection"]'
            );

        $batch =
            Yii::$app->session->get(
                'data["batch"]'
            );

        $course =
            Yii::$app->session->get(
                'data["course"]'
            );

        $section =
            Yii::$app->session->get(
                'data["section"]'
            );

        $prov =
            Yii::$app->session->get(
                'data["prov"]'
            );

        $maskr =
            Yii::$app->session->get(
                'data["marksheet"]'
            );

        $instname =
            Yii::$app->session->get(
                'data["instname"]'
            );


        /*
         * Session expired / report not generated yet
         */
        if(
            empty($student_data)
            ||
            empty($batch)
            ||
            empty($section)
        )
        {
            Yii::$app->getSession()->setFlash(
                'studerror',
                "<i class='fa fa-exclamation-triangle'></i> <b>
                Please generate the report first.
                </b>"
            );

            return $this->redirect([
                'tabulation'
            ]);
        }


        /*
         * Render same report.
         *
         * The view itself reads:
         * ?tab=...
         * ?page=...
         */
        return $this->render(
            'tabulation_stu_info_report',
            [
                'student_data' => $student_data,
                'selected_list' => $selected_list,
                'batch' => $batch,
                'course' => $course,
                'section' => $section,
                'prov' => $prov,
                'maskr' => $maskr,
                'instname' => $instname,
            ]
        );
    }


    /*
     * ============================================================
     * EXCEL
     * ============================================================
     */
    else if(Yii::$app->request->get('exportExcel'))
    {
        $file = $this->renderPartial(
            'stu_info_report_excel',
            [
                'student_data' =>
                    Yii::$app->session->get(
                        'data["stuData"]'
                    ),

                'selected_list' =>
                    Yii::$app->session->get(
                        'data["selection"]'
                    ),

                'semester' =>
                    Yii::$app->session->get(
                        'data["semester"]'
                    ),

                'sectionorhouse' =>
                    Yii::$app->session->get(
                        'data["sectionorhouse"]'
                    ),

                'sectionorhouseid' =>
                    Yii::$app->session->get(
                        'data["sectionorhouseid"]'
                    ),

                'batch' =>
                    Yii::$app->session->get(
                        'data["batch"]'
                    ),

                'course' =>
                    Yii::$app->session->get(
                        'data["course"]'
                    ),
            ]
        );


        $fileName =
            "Student_absent_report"
            .date('YmdHis')
            .'.xls';


        $options = [
            'mimeType' =>
                'application/vnd.ms-excel'
        ];


        return Yii::$app->excel->exportExcel(
            $file,
            $fileName,
            $options
        );
    }


    /*
     * ============================================================
     * PDF
     * ============================================================
     */
    else if(Yii::$app->request->get('exportPDF'))
    {
        $html = $this->renderPartial(
            'stu_info_report_pdf',
            [
                'student_data' =>
                    Yii::$app->session->get(
                        'data["stuData"]'
                    ),

                'selected_list' =>
                    Yii::$app->session->get(
                        'data["selection"]'
                    ),

                'semester' =>
                    Yii::$app->session->get(
                        'data["semester"]'
                    ),

                'sectionorhouse' =>
                    Yii::$app->session->get(
                        'data["sectionorhouse"]'
                    ),

                'sectionorhouseid' =>
                    Yii::$app->session->get(
                        'data["sectionorhouseid"]'
                    ),

                'batch' =>
                    Yii::$app->session->get(
                        'data["batch"]'
                    ),

                'course' =>
                    Yii::$app->session->get(
                        'data["course"]'
                    ),
            ]
        );


        ob_clean();


        return Yii::$app->pdf->exportData(
            'Student Absent Report',
            'Student_absent_report',
            $html
        );
    }


    /*
     * ============================================================
     * FIRST PAGE / SEARCH FORM
     * ============================================================
     */
    return $this->render(
        'tabulation_stu_report_view',
        [
            'model' => $model,
            'info' => $info,
            'selected_list' => $selected_list,
        ]
    );
}
    
    public function actionIndex()
    {
        $student_data = $selected_list = [];
    	$model = new StuMasterspecialforattendancereport();
    	$info = new StuInfo();

        if($model->load(Yii::$app->request->post()))
        {
       
        $thebatch=explode(',',$model->report_batch_id);
        $thesectionhouse=explode(',',$model->report_section_id);
        
        

            if (Yii::$app->request->isAjax) {
    			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    			return ActiveForm::validateMultiple([$model,$info]);
            }


    		$selected_list = $_POST['s_info'];



            

           
    		$query1 = new \yii\db\Query();

    		$query1->select('*')
                ->from('stu_master stu')
                ->join('join','stu_info s_info','s_info.stu_info_id = stu.stu_master_stu_info_id')
                ->where(['stu.is_status' => 0])
                ->andWhere(['stu.stu_master_stu_status_id' => 0])
                //->andWhere(['<>','s_info.stu_thumb','0'])
                ->andFilterWhere(['stu.stu_master_course_id' => $model->stu_master_course_id]);
            if ($model->report_batch_id<>''){
            $query1->andFilterWhere(['stu.stu_master_batch_id' => $thebatch[2]]);
            }
            else
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
                    return $this->redirect(['index']);
            }

            if(empty($model->report_section_id))
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
                    return $this->redirect(['index']);
            }
            else
            {   
            if ($thesectionhouse[0]=='S'){
            $query1->andFilterWhere(['stu.stu_master_section_id' => $thesectionhouse[4]]);
            }
            if ($thesectionhouse[0]=='H'){
            $query1->andFilterWhere(['stu.student_master_house_id' => $thesectionhouse[4]]);
            }
            }  
            //$query1->limit(10);
           

    		$command=$query1->createCommand();
    		$student_data=$command->queryAll();


            

            Yii::$app->session->set('data["stuData"]',$student_data);
            Yii::$app->session->set('data["selection"]',$selected_list);
           
			Yii::$app->session->set('data["semester"]',$thesectionhouse[3]);
            Yii::$app->session->set('data["sectionorhouse"]',$thesectionhouse[0]);
            Yii::$app->session->set('data["sectionorhouseid"]',$thesectionhouse[4]);

			Yii::$app->session->set('data["batch"]',$thebatch[2]);
            Yii::$app->session->set('data["course"]',$model->stu_master_course_id);
            
           
            

    		if(empty($student_data)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    				return $this->redirect(['index']);
    		}
    		
    	return $this->render('stu_info_report',[
    		'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            
            'semester'=>$thesectionhouse[3],
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'course'=>$model->stu_master_course_id,
            
            'prov'=>$model->prov,
            'marksh'=>$model->marksheet,
           
    	]);

    	} else if(Yii::$app->request->get('exportExcel')) {
            $file = $this->renderPartial('stu_info_report_excel', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				
				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				
                
                
            ));
            $fileName = "Student_absent_report".date('YmdHis').'.xls';
            $options = ['mimeType'=>'application/vnd.ms-excel'];
            return Yii::$app->excel->exportExcel($file, $fileName, $options);

        } else if(Yii::$app->request->get('exportPDF')) {
            $html = $this->renderPartial('stu_info_report_pdf', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				

				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				
                
                
            ));
            ob_clean();
            return Yii::$app->pdf->exportData('Student Absent Report','Student_absent_report',$html);
        }


    	return $this->render('stu_report_view',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }
    
    

}