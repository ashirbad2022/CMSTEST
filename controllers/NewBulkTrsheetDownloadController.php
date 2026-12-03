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
use app\modules\academics\models\TrBatchConfig;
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
            'D' => ['min' => 35, 'max' => 49],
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
    'MT-MB-T-OO-301','MT-MB-T-ES-301'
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
            'head_match' => true,
'head_errors' => [],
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
 * HEAD-WISE MAXIMUM CHECK
 */
$headErrors=[];

if($row['display_type']==='T'){
    $limits=[
        'mid_sem'=>['name'=>'MSE','max'=>50],
        'ssp'=>['name'=>'SSP','max'=>15],
        'quiz'=>['name'=>'QZ','max'=>10],
        'assignment'=>['name'=>'AS','max'=>10],
        'attendance'=>['name'=>'AT','max'=>15],
    ];
}elseif($row['display_type']==='LAB'){
    $limits=[
        'dpvv'=>['name'=>'DPVV','max'=>40],
        'lab_record'=>['name'=>'LR','max'=>20],
        'esle'=>['name'=>'ESLE','max'=>30],
        'lab_attendance'=>['name'=>'AT','max'=>10],
    ];
}elseif($row['display_type']==='INTERNSHIP'){
    $limits=[
        'internship_internal'=>['name'=>'INT','max'=>55],
        'internship_external'=>['name'=>'EXT','max'=>25],
        'internship_attendance'=>['name'=>'AT','max'=>10],
        'internship_quiz'=>['name'=>'QZ','max'=>10],
    ];
}else{
    $limits=[];
}

foreach($limits as $key=>$limit){
    $value=(float)$row[$key];

    if($value<0 || $value>$limit['max']){
        $headErrors[$key]=$limit['name'].' must be between 0 and '.$limit['max'];
    }
}

$row['head_errors']=$headErrors;
$row['head_match']=empty($headErrors);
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

        //     $gradeMatch = ($row['total'] >= $row['grade_min'] && $row['total'] <= $row['grade_max']);
        //   // $withinAdjustment = ($row['total'] >= $row['adjustment_min'] && $row['total'] <= $row['adjustment_max']);

        //     $row['match'] = $gradeMatch && $withinAdjustment && $row['head_match'];
        $gradeMatch = (
    $row['total'] >= $row['grade_min'] &&
    $row['total'] <= $row['grade_max']
);

/*
 * TEMPORARY:
 * ±2 adjustment restriction disabled.
 */
$row['match'] = $gradeMatch && $row['head_match'];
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
   if (
        (int)$stuMast->stu_master_course_id === 1 &&
        (int)$stuMast->stu_master_batch_id === 58
    ) {
        return $this->redirect([
            '/academics/btech-tr-mark-checker/index',
            'studentId' => $studentId,
            'instname' => Yii::$app->request->get('instname', ''),
            'pm' => Yii::$app->request->get('pm', ''),
        ]);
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
if($midSem<0 || $midSem>50) throw new \yii\web\BadRequestHttpException('MSE must be between 0 and 50.');
if($ssp<0 || $ssp>15) throw new \yii\web\BadRequestHttpException('SSP must be between 0 and 15.');
if($quiz<0 || $quiz>10) throw new \yii\web\BadRequestHttpException('QZ must be between 0 and 10.');
if($assignment<0 || $assignment>10) throw new \yii\web\BadRequestHttpException('AS must be between 0 and 10.');
if($attendance<0 || $attendance>15) throw new \yii\web\BadRequestHttpException('AT must be between 0 and 15.');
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
if($dpvv<0 || $dpvv>40) throw new \yii\web\BadRequestHttpException('DPVV must be between 0 and 40.');
if($labRecord<0 || $labRecord>20) throw new \yii\web\BadRequestHttpException('LR must be between 0 and 20.');
if($esle<0 || $esle>30) throw new \yii\web\BadRequestHttpException('ESLE must be between 0 and 30.');
if($labAttendance<0 || $labAttendance>10) throw new \yii\web\BadRequestHttpException('AT must be between 0 and 10.');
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
if($internal<0 || $internal>55) throw new \yii\web\BadRequestHttpException('INT must be between 0 and 55.');
if($external<0 || $external>25) throw new \yii\web\BadRequestHttpException('EXT must be between 0 and 25.');
if($attendance<0 || $attendance>10) throw new \yii\web\BadRequestHttpException('AT must be between 0 and 10.');
if($quiz<0 || $quiz>10) throw new \yii\web\BadRequestHttpException('QZ must be between 0 and 10.');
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
    // $allowedMin = $originalExact - 2;
    // $allowedMax = $originalExact + 2;

    // if ($finalTotal < $allowedMin || $finalTotal > $allowedMax) {
    //     throw new \yii\web\BadRequestHttpException('Adjusted total must remain within ±2 marks of the original exact total.');
    // }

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

//  public function actionTabulationPdf()
// {
//     if(!isset($_POST['stu'])) throw new \yii\web\BadRequestHttpException('Student is required.');

//     $studentId=(int)$_POST['stu'];
//     $stuMast=StuMaster::findOne($studentId);
//     $stuInf=StuInfo::findOne(['stu_info_stu_master_id'=>$studentId]);

//     if(!$stuMast || !$stuInf) throw new \yii\web\NotFoundHttpException('Student record not found.');

//     // B.Tech Batch 58
//     if((int)$stuMast->stu_master_course_id===1 && (int)$stuMast->stu_master_batch_id===58)
//         return $this->generateBtechBatch58TabulationPdf($studentId,$stuMast,$stuInf);

//     // MCA 73, MBA 72, M.Tech 74, M.Sc 76
//     $allowedPairs=[2=>73,3=>72,4=>76,8=>74];
//     $courseId=(int)$stuMast->stu_master_course_id;
//     $batchId=(int)$stuMast->stu_master_batch_id;

//     if(!isset($allowedPairs[$courseId]) || $allowedPairs[$courseId]!==$batchId)
//         throw new \yii\web\BadRequestHttpException('Tabulation Register is not configured for this course and batch.');

//     $gradeVerification=$this->getTrGradeVerification($studentId);
//     $sgpaVerification=$this->getTrSgpaVerification($studentId);
//     $hasMismatch=false;

//     foreach($gradeVerification as $row){
//         if(!$row['match']){$hasMismatch=true;break;}
//     }

//     if(!$hasMismatch){
//         foreach($sgpaVerification as $row){
//             if(!$row['match']){$hasMismatch=true;break;}
//         }
//     }

//     return $this->render('tr-grade-checker',[
//         'stuMast'=>$stuMast,
//         'stuInf'=>$stuInf,
//         'gradeVerification'=>$gradeVerification,
//         'sgpaVerification'=>$sgpaVerification,
//         'hasMismatch'=>$hasMismatch,
//         'instname'=>Yii::$app->request->post('instname'),
//         'pm'=>Yii::$app->request->post('pm'),
//     ]);
// }
public function actionTabulationPdf()
{
    if (!isset($_POST['stu'])) {
        throw new \yii\web\BadRequestHttpException(
            'Student is required.'
        );
    }

    $studentId = (int)$_POST['stu'];

    $stuMast = StuMaster::findOne($studentId);

    $stuInf = StuInfo::findOne([
        'stu_info_stu_master_id' => $studentId
    ]);

    if (!$stuMast || !$stuInf) {
        throw new \yii\web\NotFoundHttpException(
            'Student record not found.'
        );
    }

    /*
     * ============================================================
     * ALLOWED COURSE / BATCH
     * ============================================================
     *
     * B.Tech  = Course 1, Batch 58
     * MCA     = Course 2, Batch 73
     * MBA     = Course 3, Batch 72
     * M.Sc    = Course 4, Batch 76
     * M.Tech  = Course 8, Batch 74
     */

    $allowedPairs = [
        1 => 58,
        2 => 73,
        3 => 72,
        4 => 76,
        8 => 74,
    ];

    $courseId = (int)$stuMast->stu_master_course_id;
    $batchId = (int)$stuMast->stu_master_batch_id;

    if (
        !isset($allowedPairs[$courseId]) ||
        $allowedPairs[$courseId] !== $batchId
    ) {
        throw new \yii\web\BadRequestHttpException(
            'Tabulation Register is not configured for this course and batch.'
        );
    }

    /*
     * ============================================================
     * STEP 1
     * SUBJECT GRADE VERIFICATION
     * ============================================================
     */

    $gradeVerification =
        $this->getTrGradeVerification($studentId);

    /*
     * ============================================================
     * SGPA VERIFICATION
     * ============================================================
     */

    $sgpaVerification =
        $this->getTrSgpaVerification($studentId);

    /*
     * Check whether any Grade / SGPA mismatch exists.
     */

    $hasMismatch = false;

    foreach ($gradeVerification as $row) {

        if (!$row['match']) {

            $hasMismatch = true;
            break;
        }
    }

    /*
     * Only check SGPA if subject grades are matched.
     */

    if (!$hasMismatch) {

        foreach ($sgpaVerification as $row) {

            if (!$row['match']) {

                $hasMismatch = true;
                break;
            }
        }
    }

    /*
     * ============================================================
     * SHOW SAME GRADE CHECKER FOR
     * B.TECH / MCA / MBA / M.TECH / M.SC
     * ============================================================
     */

    return $this->render('tr-grade-checker', [

        'stuMast' => $stuMast,

        'stuInf' => $stuInf,

        'gradeVerification' =>
            $gradeVerification,

        'sgpaVerification' =>
            $sgpaVerification,

        'hasMismatch' =>
            $hasMismatch,

        'instname' =>
            Yii::$app->request->post(
                'instname',
                ''
            ),

        'pm' =>
            Yii::$app->request->post(
                'pm',
                ''
            ),
    ]);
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

    if (!in_array($submitType, ['draft', 'final'], true)) {
        throw new \yii\web\BadRequestHttpException('Invalid submission type.');
    }

    /*
     * ============================================================
     * STUDENT
     * ============================================================
     */
    $stuMast = StuMaster::findOne($studentId);
    $stuInf = StuInfo::findOne([
        'stu_info_stu_master_id' => $studentId
    ]);

    if (!$stuMast || !$stuInf) {
        throw new \yii\web\NotFoundHttpException('Student record not found.');
    }

    /*
     * ============================================================
     * ALREADY FINAL LOCKED?
     * ============================================================
     */
    $alreadyLocked = TabulationRegistrar::find()
        ->where([
            'tr_stu_master_id' => $studentId,
            'tr_is_final' => 1,
            'tr_is_locked' => 1,
            'tr_is_status' => 0,
        ])
        ->exists();

    if ($alreadyLocked) {
        throw new \yii\web\BadRequestHttpException(
            'This TR has already been finalized and locked.'
        );
    }

    /*
     * ============================================================
     * STEP 1 - GRADE + SGPA VERIFICATION
     * ============================================================
     */
    $gradeVerification = $this->getTrGradeVerification($studentId);
    $sgpaVerification = $this->getTrSgpaVerification($studentId);

    foreach ($gradeVerification as $row) {
        if (!$row['match']) {
            throw new \yii\web\BadRequestHttpException(
                'Grade verification is not complete.'
            );
        }
    }

    foreach ($sgpaVerification as $row) {
        if (!$row['match']) {
            throw new \yii\web\BadRequestHttpException(
                'SGPA verification is not complete.'
            );
        }
    }

    /*
     * ============================================================
     * STEP 2 - MARK / GRADE RANGE VERIFICATION
     * ============================================================
     */
    $marks = $this->getTrMarkVerification($studentId);

    if (empty($marks)) {
        throw new \yii\web\BadRequestHttpException(
            'No TR marks found for this student.'
        );
    }

    foreach ($marks as $row) {
        if (!$row['match']) {
            throw new \yii\web\BadRequestHttpException(
                'All TR marks must match their grade before submission.'
            );
        }
    }

    /*
     * ============================================================
     * TRANSACTION
     * ============================================================
     */
    $transaction = Yii::$app->db->beginTransaction();

    try {

        /*
         * ========================================================
         * MARK ALL PREVIOUS UNLOCKED ROWS AS INACTIVE
         *
         * Current subjects + SGPA rows will again become status 0.
         * If a subject was removed, it remains status 2.
         * ========================================================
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
         * ========================================================
         * SAVE SUBJECT ROWS
         * ========================================================
         */
        foreach ($marks as $row) {

            $model = TabulationRegistrar::find()
                ->where([
                    'tr_stu_master_id' => $studentId,
                    'tr_semester' => $row['semester'],
                    'tr_subject_code' => $row['subject_code'],
                ])
                ->one();

            if (!$model) {
                $model = new TabulationRegistrar();
                $model->tr_created_by = Yii::$app->user->id;
                $model->tr_created_at = date('Y-m-d H:i:s');
            }

            /*
             * Student / Course
             */
            $model->tr_course_id = $stuMast->stu_master_course_id;
            $model->tr_batch_id = $stuMast->stu_master_batch_id;
            $model->tr_stu_master_id = $studentId;
            $model->tr_stu_regd_no = $stuInf->stu_unique_id;

            /*
             * Subject
             */
            $model->tr_semester = $row['semester'];
            $model->tr_subject_code = $row['subject_code'];
            $model->tr_subject_name = $row['subject_name'];
            $model->tr_subject_type = $row['subject_type'];
            $model->tr_subject_credit = $row['subject_credit'];

            /*
             * SGPA should exist only in separate SGPA row.
             */
            $model->tr_sgpa = null;

            /*
             * Reset component fields.
             * Prevent old values remaining if record type/data changes.
             */
            $model->tr_mid_sem = null;
            $model->tr_subject_specific_project = null;
            $model->tr_quiz = null;
            $model->tr_assignment = null;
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
             * ====================================================
             * THEORY
             * ====================================================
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
             * ====================================================
             * ONLY ESE THEORY
             * ====================================================
             */
            elseif ($row['display_type'] === 'T-ESE') {

                $model->tr_end_sem = $row['end_sem'];
            }

            /*
             * ====================================================
             * NORMAL LAB
             * ====================================================
             */
            elseif ($row['display_type'] === 'LAB') {

                $model->tr_dpvv = $row['dpvv'];
                $model->tr_lab_record = $row['lab_record'];
                $model->tr_esle = $row['esle'];
                $model->tr_lab_attendance = $row['lab_attendance'];
            }

            /*
             * ====================================================
             * INTERNSHIP / PROJECT
             * ====================================================
             */
            elseif ($row['display_type'] === 'INTERNSHIP') {

                $model->tr_internship_internal =
                    $row['internship_internal'];

                $model->tr_internship_external =
                    $row['internship_external'];

                $model->tr_internship_attendance =
                    $row['internship_attendance'];

                $model->tr_internship_quiz =
                    $row['internship_quiz'];
            }

            /*
             * ====================================================
             * TOTAL / GRADE
             * ====================================================
             */
            $model->tr_total_mark_exact = $row['total'];
            $model->tr_total_mark = (int)round($row['total']);
            $model->tr_full_mark = $row['full_mark'];
            $model->tr_grade = $row['grade'];

            $model->tr_grade_min_mark = $row['grade_min'];
            $model->tr_grade_max_mark = $row['grade_max'];
            $model->tr_grade_match = 1;

            /*
             * ====================================================
             * ADJUSTMENT
             * ====================================================
             */
            $originalExact = isset($row['original_exact_total'])
                ? (float)$row['original_exact_total']
                : (float)$row['total'];

            $finalTotal = (int)round($row['total']);

            $model->tr_adjustment =
                $finalTotal - (int)round($originalExact);

            /*
             * Store adjusted total only if actual saved TR total
             * differs from rounded original exact value.
             */
            if ($finalTotal !== (int)round($originalExact)) {

                $model->tr_adjusted_total_mark = $finalTotal;

            } else {

                $model->tr_adjusted_total_mark = null;
                $model->tr_adjustment = 0;
            }

            /*
             * Active current subject
             */
            $model->tr_is_status = 0;

            /*
             * ====================================================
             * DRAFT
             * ====================================================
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
             * ====================================================
             * FINAL
             * ====================================================
             */
            else {

                $model->tr_is_draft = 0;
                $model->tr_is_final = 1;
                $model->tr_is_locked = 1;

                $model->tr_finalized_by =
                    Yii::$app->user->id;

                $model->tr_finalized_at =
                    date('Y-m-d H:i:s');

                $model->tr_locked_by =
                    Yii::$app->user->id;

                $model->tr_locked_at =
                    date('Y-m-d H:i:s');
            }

            /*
             * Audit
             */
            $model->tr_updated_by = Yii::$app->user->id;
            $model->tr_updated_at = date('Y-m-d H:i:s');

            if (!$model->save(false)) {
                throw new \Exception(
                    'Unable to save subject: ' .
                    $row['subject_code']
                );
            }
        }

        /*
         * ========================================================
         * SAVE SGPA
         *
         * ONE SEPARATE ROW FOR EACH SEMESTER.
         *
         * Example:
         * semester = 1
         * subject_code = NULL
         * subject_name = NULL
         * subject_type = SGPA
         * tr_sgpa = 8.42
         * ========================================================
         */
        foreach ($sgpaVerification as $sgpaRow) {

            $semester = (int)$sgpaRow['semester'];
            $sgpa = $sgpaRow['tr_sgpa'];

            if ($sgpa === null || !is_numeric($sgpa)) {
                throw new \yii\web\BadRequestHttpException(
                    'Invalid SGPA for semester ' . $semester . '.'
                );
            }

            /*
             * Find existing semester SGPA row.
             */
            $sgpaModel = TabulationRegistrar::find()
                ->where([
                    'tr_stu_master_id' => $studentId,
                    'tr_semester' => $semester,
                    'tr_subject_type' => 'SGPA',
                ])
                ->one();

            if (!$sgpaModel) {

                $sgpaModel = new TabulationRegistrar();

                $sgpaModel->tr_created_by =
                    Yii::$app->user->id;

                $sgpaModel->tr_created_at =
                    date('Y-m-d H:i:s');
            }

            /*
             * Student
             */
            $sgpaModel->tr_course_id =
                $stuMast->stu_master_course_id;

            $sgpaModel->tr_batch_id =
                $stuMast->stu_master_batch_id;

            $sgpaModel->tr_stu_master_id =
                $studentId;

            $sgpaModel->tr_stu_regd_no =
                $stuInf->stu_unique_id;

            /*
             * Semester
             */
            $sgpaModel->tr_semester =
                $semester;

            /*
             * No subject for SGPA row
             */
         $sgpaModel->tr_subject_code = 'SGPA';
$sgpaModel->tr_subject_name = 'SGPA';
$sgpaModel->tr_subject_type = 'SGPA';
$sgpaModel->tr_subject_credit = 0;

            /*
             * SGPA ONLY
             */
            $sgpaModel->tr_sgpa =
                round((float)$sgpa, 2);

            /*
             * Clear mark-related values.
             */
            $sgpaModel->tr_mid_sem = null;
            $sgpaModel->tr_subject_specific_project = null;
            $sgpaModel->tr_quiz = null;
            $sgpaModel->tr_assignment = null;
            $sgpaModel->tr_attendance = null;
            $sgpaModel->tr_internal_total = null;
            $sgpaModel->tr_end_sem = null;

            $sgpaModel->tr_dpvv = null;
            $sgpaModel->tr_lab_record = null;
            $sgpaModel->tr_esle = null;
            $sgpaModel->tr_lab_attendance = null;

            $sgpaModel->tr_internship_internal = null;
            $sgpaModel->tr_internship_external = null;
            $sgpaModel->tr_internship_attendance = null;
            $sgpaModel->tr_internship_quiz = null;

            $sgpaModel->tr_total_mark_exact = null;
            $sgpaModel->tr_total_mark = null;
            $sgpaModel->tr_full_mark = null;
            $sgpaModel->tr_grade = null;
            $sgpaModel->tr_grade_min_mark = null;
            $sgpaModel->tr_grade_max_mark = null;
            $sgpaModel->tr_grade_match = null;

            $sgpaModel->tr_adjustment = null;
            $sgpaModel->tr_adjusted_total_mark = null;

            /*
             * Active
             */
            $sgpaModel->tr_is_status = 0;

            /*
             * ====================================================
             * SGPA DRAFT
             * ====================================================
             */
            if ($submitType === 'draft') {

                $sgpaModel->tr_is_draft = 1;
                $sgpaModel->tr_is_final = 0;
                $sgpaModel->tr_is_locked = 0;

                $sgpaModel->tr_finalized_by = null;
                $sgpaModel->tr_finalized_at = null;

                $sgpaModel->tr_locked_by = null;
                $sgpaModel->tr_locked_at = null;
            }

            /*
             * ====================================================
             * SGPA FINAL
             * ====================================================
             */
            else {

                $sgpaModel->tr_is_draft = 0;
                $sgpaModel->tr_is_final = 1;
                $sgpaModel->tr_is_locked = 1;

                $sgpaModel->tr_finalized_by =
                    Yii::$app->user->id;

                $sgpaModel->tr_finalized_at =
                    date('Y-m-d H:i:s');

                $sgpaModel->tr_locked_by =
                    Yii::$app->user->id;

                $sgpaModel->tr_locked_at =
                    date('Y-m-d H:i:s');
            }

            /*
             * Audit
             */
            $sgpaModel->tr_updated_by =
                Yii::$app->user->id;

            $sgpaModel->tr_updated_at =
                date('Y-m-d H:i:s');

            if (!$sgpaModel->save(false)) {
                throw new \Exception(
                    'Unable to save SGPA for semester ' .
                    $semester
                );
            }
        }

        /*
         * ========================================================
         * COMMIT SUBJECTS + SGPA TOGETHER
         * ========================================================
         */
        $transaction->commit();

        /*
         * SUCCESS
         */
        if ($submitType === 'draft') {

            Yii::$app->session->setFlash(
                'success',
                'TR saved successfully as Draft.'
            );

        } else {

            Yii::$app->session->setFlash(
                'success',
                'TR finalized and locked successfully.'
            );
        }

        /*
         * RETURN TO STEP 2
         */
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
  public function actionDownloadRegistrarTr($studentId)
{
    $studentId=(int)$studentId;
    $stuMast=StuMaster::findOne($studentId);
    $stuInf=StuInfo::findOne(['stu_info_stu_master_id'=>$studentId]);

    if(!$stuMast || !$stuInf){
        throw new \yii\web\NotFoundHttpException('Student record not found.');
    }

    if (!$stuMast || !$stuInf) {
        throw new \yii\web\NotFoundHttpException(
            'Student record not found.'
        );
    }


    /*
     * ============================================================
     * B.TECH BATCH 58
     * Redirect to B.Tech TR Mark Checker
     * ============================================================
     */
if (
    (int)$stuMast->stu_master_course_id === 1 &&
    (int)$stuMast->stu_master_batch_id === 58
) {
    return $this->redirect([
        '/academics/btech-tr-mark-checker/generate-btech-batch58-tabulation-pdf',
        'studentId' => $studentId,
    ]);
}
    // if(!in_array((int)$stuMast->stu_master_course_id,[2,3],true) || !in_array((int)$stuMast->stu_master_batch_id,[72,73],true)){
    //     throw new \yii\web\BadRequestHttpException('This TR is only for MCA/MBA batch 72/73.');
    // }
$subjectCheck=$this->validateFinalTrSubjects($studentId);

if(!$subjectCheck['ok']){

    $message='Final TR subjects do not match the latest published result.';

    if(!empty($subjectCheck['missing'])){
        $message.=' Missing in TR: '.implode(', ',$subjectCheck['missing']).'.';
    }

    if(!empty($subjectCheck['extra'])){
        $message.=' Extra in TR: '.implode(', ',$subjectCheck['extra']).'.';
    }

    throw new \yii\web\BadRequestHttpException($message);
}
    /*
     * ==========================================================
     * ONLY ACTIVE SAVED TR SUBJECT RECORDS
     * ==========================================================
     */
    $allRows=TabulationRegistrar::find()
        ->where(['tr_stu_master_id'=>$studentId,'tr_is_status'=>0])
        ->orderBy(['tr_semester'=>SORT_ASC,'tr_subject_code'=>SORT_ASC])
        ->all();

    if(empty($allRows)){
        throw new \yii\web\BadRequestHttpException('No saved TR record found.');
    }

    /*
     * At least Draft/Final must exist.
     */
    $isFinal=TabulationRegistrar::find()
        ->where([
            'tr_stu_master_id'=>$studentId,
            'tr_is_status'=>0,
            'tr_is_final'=>1,
            'tr_is_locked'=>1
        ])
        ->exists();

    $batch=Batches::findOne($stuMast->stu_master_batch_id);

    if(!$batch){
        throw new \yii\web\NotFoundHttpException('Batch not found.');
    }

    $lastyear=date('Y',strtotime($batch->end_date.' -1 year'));
    $endyear=date('Y',strtotime($batch->end_date));

    $course=Courses::findOne($stuMast->stu_master_course_id);
    $courseName=$course?strtoupper($course->course_name):'-';

    $section=SectionDefined::findOne($stuMast->stu_master_section_id);
    $specialization=$section?$section->section_name:'-';

    $studentName=strtoupper(trim(
        $stuInf->stu_first_name.' '.
        $stuInf->stu_middle_name.' '.
        $stuInf->stu_last_name
    ));

    $title=$stuInf->stu_unique_id.'_'.$stuInf->stu_first_name.'_'.$stuInf->stu_middle_name.'_'.$stuInf->stu_last_name;
    $title=preg_replace('/[^A-Za-z0-9_-]/','_',$title);

    $trConfig=TrBatchConfig::findOne([
    'tr_batch_id'=>$stuMast->stu_master_batch_id,
    'tr_is_status'=>0
]);

$colname=$trConfig?$trConfig->tr_institute_name:'GANDHI INSTITUTE FOR TECHNOLOGY';
$collegeCode=$trConfig && $trConfig->tr_college_code?$trConfig->tr_college_code:'432';
$collegeName=$trConfig && $trConfig->tr_college_name?$trConfig->tr_college_name:'GIFT Autonomous, Bhubaneswar';

    /*
     * ==========================================================
     * PREPARE SEMESTERS
     * ==========================================================
     */
    $semesterRows=[];

    foreach($allRows as $r){
        $sem=(int)$r->tr_semester;

        if(!isset($semesterRows[$sem])){
            $semesterRows[$sem]=[];
        }

        $semesterRows[$sem][]=$r;
    }

    ksort($semesterRows);

    /*
     * Common border style - keeps code compact.
     */
    $b="border-top:0.04% solid #000;border-left:0.04% solid #000;";
    $br=$b."border-right:0.04% solid #000;";

    $html="<style>table,table td,table th{font-size:8.5px;line-height:0.90em;text-align:center;}</style>";
    $html.="<div class='content-box'><table style='border-collapse:collapse;font-family:Arial' autosize='1'>";

    $imgSrc="gift-college-logo.png";
    $imgSrcOpacity="output-opacity.png";

    /*
     * ==========================================================
     * SAME HEADER
     * ==========================================================
     */
    $html.="<tr><td colspan='2' rowspan='7' style='border:none;'><img src='".$imgSrc."' width='70'></td><td colspan='13' style='text-align:left;border:none;'>&nbsp;<br><h1 style='font-size:1.7em;'>".$colname."</h1><br><p style='font-size:1em;'>(Affiliated to Biju Patnaik University of Technology, Odisha)</p><br><br><p style='font-size:12px;'><strong>Tabulation Register (Student Wise) for passing out year ".$lastyear." - ".$endyear."</strong></p></td></tr>";

    $html.="<tr><th colspan='14' style='text-align:left;border:none;'>&nbsp;</th></tr>";

    $html.="<tr><th colspan='2' style='border:none;text-align:left;'>College Code:</th><th colspan='12' style='border:none;text-align:left;'><table width='100%'><tr><th style='border:none;text-align:left;'>432</th><th style='border:none;text-align:center;'>College Name: GIFT Autonomous, Bhubaneswar</th></tr></table></th></tr>";

    $html.="<tr><th colspan='2' style='border:none;text-align:left;'>Course:</th><th colspan='12' style='border:none;text-align:left;'>".$courseName."</th></tr>";

    $html.="<tr><th colspan='2' style='border:none;text-align:left;'>Specialization:</th><th colspan='12' style='border:none;text-align:left;'>".strtoupper($specialization)."</th></tr>";

    $html.="<tr><th colspan='2' style='border:none;text-align:left;'>Name of the Student:</th><th colspan='12' style='border:none;text-align:left;'>".$studentName."</th></tr>";

    $html.="<tr><th colspan='2' style='border:none;text-align:left;'>Registration No.:</th><th colspan='12' style='border:none;text-align:left;'>".$stuInf->stu_unique_id."</th></tr>";

    if(!$isFinal){
        $html.="<tr><th colspan='15' style='border:none;font-size:11px;'>DRAFT TR</th></tr>";
    }

    /*
     * ==========================================================
     * CUMULATIVE CALCULATION
     * ==========================================================
     */
    $creditallsum=0;
    $sgpasum=0;
    $cgpa=0;

    $roman=[
        1=>'I',2=>'II',3=>'III',4=>'IV',
        5=>'V',6=>'VI',7=>'VII',8=>'VIII'
    ];

    /*
     * ==========================================================
     * SEMESTER LOOP
     * ==========================================================
     */
    foreach($semesterRows as $semester=>$rows){

        /*
         * SGPA is separate row.
         * Subjects exclude SGPA.
         */
        $subjects=[];
        $sgpa=0;

        foreach($rows as $r){

            if($r->tr_subject_type==='SGPA'){

                if(is_numeric($r->tr_sgpa)){
                    $sgpa=(float)$r->tr_sgpa;
                }

                continue;
            }

            $subjects[]=$r;
        }

        if(empty($subjects)){
            continue;
        }

        $semprint=$roman[$semester]??$semester;

        $marksecured=0;
        $totalcredit=0;
        $fullmark=0;
        $sl=0;

        /*
         * Separate Theory / Normal Lab / Internship.
         */
        $theory=[];
        $normalLabs=[];
        $internships=[];

        foreach($subjects as $r){

            if(strtoupper((string)$r->tr_subject_type)==='T'){
                $theory[]=$r;
                continue;
            }

            $isInternship=(
                $r->tr_internship_internal!==null ||
                $r->tr_internship_external!==null ||
                $r->tr_internship_attendance!==null ||
                $r->tr_internship_quiz!==null
            );

            if($isInternship){
                $internships[]=$r;
            }else{
                $normalLabs[]=$r;
            }
        }
$formatCredit=function($credit){
    if($credit===null || $credit==='') return '-';
    return rtrim(rtrim(number_format((float)$credit,2,'.',''),'0'),'.');
};
        /*
         * ======================================================
         * SEMESTER HEADING
         * ======================================================
         */
        $html.="<tr><th colspan='17' style='text-align:left;border-left:0px;'><br>&nbsp;&nbsp;Semester - ".$semprint."<br>&nbsp;</th></tr>";

        /*
         * ======================================================
         * THEORY
         * SAME HEADER ONCE
         * ======================================================
         */
        if(!empty($theory)){

            $html.="<tr><th rowspan='2' style='".$b."'>Sr. No</th><th rowspan='2' style='".$b."'>Subject</th><th rowspan='2' style='".$b."'>Subject Code</th><th rowspan='2' style='".$b."'>CR</th><th rowspan='2' style='".$b."'>T/P</th><th colspan='6' style='".$b."'>Assessment Parameters</th><th rowspan='2' style='".$b."'>ESE<br>(100)</th><th rowspan='2' style='".$b."'>TO</th><th rowspan='2' style='".$b."'>TM</th><th rowspan='2' style='".$br."'>GRADE</th></tr>";

            $html.="<tr><th style='".$b."'>MSE<br>(50)</th><th style='".$b."'>SSP<br>(15)</th><th style='".$b."'>QZ<br>(10)</th><th style='".$b."'>AS<br>(10)</th><th style='".$b."'>AT<br>(15)</th><th style='".$b."'>TO<br>(100)</th></tr>";

            foreach($theory as $t){

                $sl++;

                $hasInternal=(
                    $t->tr_mid_sem!==null ||
                    $t->tr_subject_specific_project!==null ||
                    $t->tr_quiz!==null ||
                    $t->tr_assignment!==null ||
                    $t->tr_attendance!==null
                );

                $mse=$hasInternal && is_numeric($t->tr_mid_sem)?round($t->tr_mid_sem):'-';
                $ssp=$hasInternal && is_numeric($t->tr_subject_specific_project)?round($t->tr_subject_specific_project):'-';
                $qz=$hasInternal && is_numeric($t->tr_quiz)?round($t->tr_quiz):'-';
                $as=$hasInternal && is_numeric($t->tr_assignment)?round($t->tr_assignment):'-';
                $at=$hasInternal && is_numeric($t->tr_attendance)?round($t->tr_attendance):'-';

                $internal=$hasInternal
                    ? (
                        (is_numeric($t->tr_mid_sem)?round($t->tr_mid_sem):0)+
                        (is_numeric($t->tr_subject_specific_project)?round($t->tr_subject_specific_project):0)+
                        (is_numeric($t->tr_quiz)?round($t->tr_quiz):0)+
                        (is_numeric($t->tr_assignment)?round($t->tr_assignment):0)+
                        (is_numeric($t->tr_attendance)?round($t->tr_attendance):0)
                    )
                    : 0;

                $internalPrint=$internal>0?$internal:'-';
                $ese=is_numeric($t->tr_end_sem)?round($t->tr_end_sem):'-';
                $to=is_numeric($t->tr_total_mark)?round($t->tr_total_mark):0;
                $tm=is_numeric($t->tr_full_mark)?round($t->tr_full_mark):0;

                $html.="<tr><td style='".$b."'>".$sl."</td><td style='".$b."text-align:left;'>".$t->tr_subject_name."</td><td style='".$b."'>".$t->tr_subject_code."</td><td style='".$b."'>".$formatCredit($t->tr_subject_credit)."</td><td style='".$b."'>T</td><td style='".$b."'>".$mse."</td><td style='".$b."'>".$ssp."</td><td style='".$b."'>".$qz."</td><td style='".$b."'>".$as."</td><td style='".$b."'>".$at."</td><td style='".$b."'>".$internalPrint."</td><td style='".$b."'>".$ese."</td><td style='".$b."'>".$to."</td><td style='".$b."'>".$tm."</td><td style='".$br."'>".$t->tr_grade."</td></tr>";

                $totalcredit+=(float)$formatCredit($t->tr_subject_credit);
                $marksecured+=(float)$t->tr_total_mark;
                $fullmark+=(float)$t->tr_full_mark;
            }
        }

        /*
         * ======================================================
         * NORMAL LABS
         *
         * ONE HEADER ONLY FOR ALL NORMAL LABS
         * ======================================================
         */
        // if(!empty($normalLabs)){

        //     $html.="<tr><th rowspan='2' style='".$b."'>Sr. No</th><th rowspan='2' style='".$b."'>Subject</th><th rowspan='2' style='".$b."'>Subject Code</th><th rowspan='2' style='".$b."'>CR</th><th rowspan='2' style='".$b."'>T/P</th><th colspan='6' style='".$b."'>Assessment Parameters</th><th rowspan='2' style='".$b."'>ESE<br>(100)</th><th rowspan='2' style='".$b."'>TO</th><th rowspan='2' style='".$b."'>TM</th><th rowspan='2' style='".$br."'>GRADE</th></tr>";

        //     $html.="<tr><th style='".$b."'>DPVV<br>(40)</th><th style='".$b."'>LR<br>(20)</th><th style='".$b."'>ESLE<br>(30)</th><th style='".$b."'>AT<br>(10)</th><th style='".$b."'>-</th><th style='".$b."'>TO<br>(100)</th></tr>";

        //     foreach($normalLabs as $l){

        //         $sl++;

        //         $dpvv=is_numeric($l->tr_dpvv)?round($l->tr_dpvv):0;
        //         $lr=is_numeric($l->tr_lab_record)?round($l->tr_lab_record):0;
        //         $esle=is_numeric($l->tr_esle)?round($l->tr_esle):0;
        //         $at=is_numeric($l->tr_lab_attendance)?round($l->tr_lab_attendance):0;

        //         $to=is_numeric($l->tr_total_mark)?round($l->tr_total_mark):($dpvv+$lr+$esle+$at);
        //         $tm=is_numeric($l->tr_full_mark)?round($l->tr_full_mark):100;

        //         $html.="<tr><td style='".$b."'>".$sl."</td><td style='".$b."text-align:left;'>".$l->tr_subject_name."</td><td style='".$b."'>".$l->tr_subject_code."</td><td style='".$b."'>".$formatCredit($l->tr_subject_credit)."</td><td style='".$b."'>P</td><td style='".$b."'>".$dpvv."</td><td style='".$b."'>".$lr."</td><td style='".$b."'>".$esle."</td><td style='".$b."'>".$at."</td><td style='".$b."'>-</td><td style='".$b."'>".$to."</td><td style='".$b."'>-</td><td style='".$b."'>".$to."</td><td style='".$b."'>".$tm."</td><td style='".$br."'>".$l->tr_grade."</td></tr>";

        //         $totalcredit+=(float)$formatCredit($formatCredit($l->tr_subject_credit));
        //         $marksecured+=(float)$l->tr_total_mark;
        //         $fullmark+=(float)$l->tr_full_mark;
        //     }
        // }
if(!empty($normalLabs)){

    $lastLabHeaderType=null;

    foreach($normalLabs as $l){

        $sl++;

        $subjectCode=trim((string)$l->tr_subject_code);

        /*
         * ======================================================
         * M.TECH BATCH 76 ONLY
         * ======================================================
         */
        $isMtechBatch76=(
            (int)$stuMast->stu_master_course_id===4 &&
            (int)$stuMast->stu_master_batch_id===76
        );


        /*
         * MT-CC-P-PS-303
         * TOTAL /300
         */
        $isMt303=(
            $isMtechBatch76 &&
            $subjectCode==='MT-CC-P-PS-303'
        );


        /*
         * MT-P-PS-401
         * SEMESTER 4 ONLY
         * TOTAL /400
         */
        $isMt401=(
            $isMtechBatch76 &&
            (int)$semester===4 &&
            $subjectCode==='MT-P-PS-401'
        );


        /*
         * ======================================================
         * HEADER TYPE
         * ======================================================
         */
        if($isMt303)
        {
            $currentLabHeaderType='MT303';
        }
        elseif($isMt401)
        {
            $currentLabHeaderType='MT401';
        }
        else
        {
            $currentLabHeaderType='NORMAL';
        }


        /*
         * ======================================================
         * PRINT COMPLETE HEADER WHEN LAB TYPE CHANGES
         *
         * THIS FIXES ALIGNMENT AFTER SPECIAL PAPER
         * ======================================================
         */
        if($lastLabHeaderType!==$currentLabHeaderType)
        {

            /*
             * MAIN HEADER
             */
            $html.="<tr>
                <th rowspan='2' style='".$b."'>Sr. No</th>
                <th rowspan='2' style='".$b."'>Subject</th>
                <th rowspan='2' style='".$b."'>Subject Code</th>
                <th rowspan='2' style='".$b."'>CR</th>
                <th rowspan='2' style='".$b."'>T/P</th>

                <th colspan='6' style='".$b."'>
                    Assessment Parameters
                </th>

                <th rowspan='2' style='".$b."'>ESE<br>(100)</th>
                <th rowspan='2' style='".$b."'>TO</th>
                <th rowspan='2' style='".$b."'>TM</th>
                <th rowspan='2' style='".$br."'>GRADE</th>
            </tr>";


            /*
             * ==============================================
             * MT-CC-P-PS-303 HEADER
             * ==============================================
             */
            if($isMt303)
            {
                $html.="<tr>

                    <th colspan='2' style='".$b."'>
                        DPVV+LR<br>(180)
                    </th>

                    <th colspan='2' style='".$b."'>
                        PR &amp; VV<br>(120)
                    </th>

                    <th colspan='2' style='".$b."'>
                        TO<br>(300)
                    </th>

                </tr>";
            }


            /*
             * ==============================================
             * MT-P-PS-401 HEADER
             * ==============================================
             */
            elseif($isMt401)
            {
                $html.="<tr>

                    <th colspan='2' style='".$b."'>
                        PA<br>(200)
                    </th>

                    <th colspan='2' style='".$b."'>
                        PR<br>(200)
                    </th>

                    <th colspan='2' style='".$b."'>
                        TO<br>(400)
                    </th>

                </tr>";
            }


            /*
             * ==============================================
             * NORMAL LAB HEADER
             * ==============================================
             */
            else
            {
                $html.="<tr>

                    <th style='".$b."'>
                        DPVV<br>(40)
                    </th>

                    <th style='".$b."'>
                        LR<br>(20)
                    </th>

                    <th style='".$b."'>
                        ESLE<br>(30)
                    </th>

                    <th style='".$b."'>
                        AT<br>(10)
                    </th>

                    <th style='".$b."'>
                        -
                    </th>

                    <th style='".$b."'>
                        TO<br>(100)
                    </th>

                </tr>";
            }


            $lastLabHeaderType=$currentLabHeaderType;
        }


        /*
         * ======================================================
         * SAVED LAB MARKS
         * ======================================================
         */
        $dpvv=is_numeric($l->tr_dpvv)
            ? round($l->tr_dpvv)
            : 0;

        $lr=is_numeric($l->tr_lab_record)
            ? round($l->tr_lab_record)
            : 0;

        $esle=is_numeric($l->tr_esle)
            ? round($l->tr_esle)
            : 0;

        $at=is_numeric($l->tr_lab_attendance)
            ? round($l->tr_lab_attendance)
            : 0;


        /*
         * NORMAL BASE TOTAL /100
         */
        $baseTo=is_numeric($l->tr_total_mark)
            ? round($l->tr_total_mark)
            : ($dpvv+$lr+$esle+$at);

        $baseTm=is_numeric($l->tr_full_mark)
            ? round($l->tr_full_mark)
            : 100;


        /*
         * ======================================================
         * MT-CC-P-PS-303
         * ======================================================
         */
        if($isMt303)
        {
            /*
             * DPVV + LR
             * /60 ×3 = /180
             */
            $dpvvLrMark=($dpvv+$lr)*3;


            /*
             * ESLE + AT
             * /40 ×3 = /120
             */
            $prVvMark=($esle+$at)*3;


            /*
             * TOTAL /300
             */
            $to=$baseTo*3;
            $tm=$baseTm*3;


            $html.="<tr>

                <td style='".$b."'>
                    ".$sl."
                </td>

                <td style='".$b."text-align:left;'>
                    ".$l->tr_subject_name."
                </td>

                <td style='".$b."'>
                    ".$l->tr_subject_code."
                </td>

                <td style='".$b."'>
                    ".$formatCredit($l->tr_subject_credit)."
                </td>

                <td style='".$b."'>
                    P
                </td>


                <td colspan='2' style='".$b."'>
                    ".$dpvvLrMark."
                </td>

                <td colspan='2' style='".$b."'>
                    ".$prVvMark."
                </td>

                <td colspan='2' style='".$b."'>
                    ".$to."
                </td>


                <td style='".$b."'>
                    -
                </td>

                <td style='".$b."'>
                    ".$to."
                </td>

                <td style='".$b."'>
                    ".$tm."
                </td>

                <td style='".$br."'>
                    ".$l->tr_grade."
                </td>

            </tr>";


            $markToAdd=$baseTo*3;
            $fullToAdd=$baseTm*3;
        }


        /*
         * ======================================================
         * MT-P-PS-401
         * SEMESTER 4
         * ======================================================
         */
        elseif($isMt401)
        {
            /*
             * PA
             *
             * DPVV /40 + AT /10
             * = /50
             *
             * ×4 = /200
             */
            $paMark=($dpvv+$at)*4;


            /*
             * PR
             *
             * LR /20 + ESLE /30
             * = /50
             *
             * ×4 = /200
             */
            $prMark=($lr+$esle)*4;


            /*
             * TOTAL /400
             */
            $to=$baseTo*4;
            $tm=$baseTm*4;


            $html.="<tr>

                <td style='".$b."'>
                    ".$sl."
                </td>

                <td style='".$b."text-align:left;'>
                    ".$l->tr_subject_name."
                </td>

                <td style='".$b."'>
                    ".$l->tr_subject_code."
                </td>

                <td style='".$b."'>
                    ".$formatCredit($l->tr_subject_credit)."
                </td>

                <td style='".$b."'>
                    P
                </td>


                <td colspan='2' style='".$b."'>
                    ".$paMark."
                </td>

                <td colspan='2' style='".$b."'>
                    ".$prMark."
                </td>

                <td colspan='2' style='".$b."'>
                    ".$to."
                </td>


                <td style='".$b."'>
                    -
                </td>

                <td style='".$b."'>
                    ".$to."
                </td>

                <td style='".$b."'>
                    ".$tm."
                </td>

                <td style='".$br."'>
                    ".$l->tr_grade."
                </td>

            </tr>";


            $markToAdd=$baseTo*4;
            $fullToAdd=$baseTm*4;
        }


        /*
         * ======================================================
         * ALL OTHER NORMAL LABS
         * ORIGINAL LOGIC
         * ======================================================
         */
        else
        {
            $to=$baseTo;
            $tm=$baseTm;


            $html.="<tr>

                <td style='".$b."'>
                    ".$sl."
                </td>

                <td style='".$b."text-align:left;'>
                    ".$l->tr_subject_name."
                </td>

                <td style='".$b."'>
                    ".$l->tr_subject_code."
                </td>

                <td style='".$b."'>
                    ".$formatCredit($l->tr_subject_credit)."
                </td>

                <td style='".$b."'>
                    P
                </td>


                <td style='".$b."'>
                    ".$dpvv."
                </td>

                <td style='".$b."'>
                    ".$lr."
                </td>

                <td style='".$b."'>
                    ".$esle."
                </td>

                <td style='".$b."'>
                    ".$at."
                </td>

                <td style='".$b."'>
                    -
                </td>

                <td style='".$b."'>
                    ".$to."
                </td>


                <td style='".$b."'>
                    -
                </td>

                <td style='".$b."'>
                    ".$to."
                </td>

                <td style='".$b."'>
                    ".$tm."
                </td>

                <td style='".$br."'>
                    ".$l->tr_grade."
                </td>

            </tr>";


            $markToAdd=$baseTo;
            $fullToAdd=$baseTm;
        }


        /*
         * ======================================================
         * CREDIT / SEMESTER TOTAL
         * ======================================================
         */
        $totalcredit+=(float)$formatCredit(
            $l->tr_subject_credit
        );

        $marksecured+=(float)$markToAdd;

        $fullmark+=(float)$fullToAdd;
    }
}
        /*
         * ======================================================
         * INTERNSHIP / PROJECT
         *
         * ONE INTERNSHIP HEADER ONLY.
         *
         * INT 55 + EXT 25 + AT 10 + QZ 10
         * ======================================================
         */
        if(!empty($internships)){

            $html.="<tr><th rowspan='2' style='".$b."'>Sr. No</th><th rowspan='2' style='".$b."'>Subject</th><th rowspan='2' style='".$b."'>Subject Code</th><th rowspan='2' style='".$b."'>CR</th><th rowspan='2' style='".$b."'>T/P</th><th colspan='6' style='".$b."'>Assessment Parameters</th><th rowspan='2' style='".$b."'>ESE<br>(100)</th><th rowspan='2' style='".$b."'>TO</th><th rowspan='2' style='".$b."'>TM</th><th rowspan='2' style='".$br."'>GRADE</th></tr>";

            $html.="<tr><th style='".$b."'>INT<br>(55)</th><th style='".$b."'>EXT<br>(25)</th><th style='".$b."'>AT<br>(10)</th><th style='".$b."'>QZ<br>(10)</th><th style='".$b."'>-</th><th style='".$b."'>TO<br>(100)</th></tr>";

            foreach($internships as $l){

                $sl++;

                $int=is_numeric($l->tr_internship_internal)?round($l->tr_internship_internal):0;
                $ext=is_numeric($l->tr_internship_external)?round($l->tr_internship_external):0;
                $at=is_numeric($l->tr_internship_attendance)?round($l->tr_internship_attendance):0;
                $qz=is_numeric($l->tr_internship_quiz)?round($l->tr_internship_quiz):0;

                $to=is_numeric($l->tr_total_mark)?round($l->tr_total_mark):($int+$ext+$at+$qz);
                $tm=is_numeric($l->tr_full_mark)?round($l->tr_full_mark):100;

                $html.="<tr><td style='".$b."'>".$sl."</td><td style='".$b."text-align:left;'>".$l->tr_subject_name."</td><td style='".$b."'>".$l->tr_subject_code."</td><td style='".$b."'>".$formatCredit($l->tr_subject_credit)."</td><td style='".$b."'>P</td><td style='".$b."'>".$int."</td><td style='".$b."'>".$ext."</td><td style='".$b."'>".$at."</td><td style='".$b."'>".$qz."</td><td style='".$b."'>-</td><td style='".$b."'>".$to."</td><td style='".$b."'>-</td><td style='".$b."'>".$to."</td><td style='".$b."'>".$tm."</td><td style='".$br."'>".$l->tr_grade."</td></tr>";

                $totalcredit+=(float)$l->tr_subject_credit;
                $marksecured+=(float)$l->tr_total_mark;
                $fullmark+=(float)$l->tr_full_mark;
            }
        }

        /*
         * ======================================================
         * SGPA / CGPA
         *
         * SGPA comes ONLY from saved SGPA row.
         * ======================================================
         */
        $creditallsum+=$totalcredit;
        $sgpasum+=($sgpa*$totalcredit);

        if($creditallsum>0){
            $cgpa=round($sgpasum/$creditallsum,2);
        }

        /*
         * SAME SEMESTER SUMMARY FORMAT
         */
        $html.="<tr><th colspan='2' style='border-top:0.04% solid #000;'>Total Credit:&nbsp;".$totalcredit."</th><th colspan='4' style='border-top:0.04% solid #000;'>SGPA:&nbsp;".$sgpa."</th><th colspan='3' style='border-top:0.04% solid #000;'>CGPA:&nbsp;".$cgpa."</th><th colspan='4' style='text-align:right;border-top:0.04% solid #000;'>Total:&nbsp;&nbsp;".round($marksecured)."</th><th colspan='2' style='text-align:left;border-top:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".round($fullmark)."</th></tr>";
    }

    /*
     * ==========================================================
     * SAME BOTTOM AREA
     * ==========================================================
     */
    $html.="<tr><td colspan='16' style='text-align:left;'>&nbsp;</td></tr>";
    $html.="<tr><td colspan='16' style='text-align:left;'>&nbsp;</td></tr>";
    $html.="<tr><td colspan='16' style='text-align:left;'>&nbsp;</td></tr>";

    $html.="<tr><th colspan='16' style='text-align:center;'><br><table width='100%' align='center'><tr><th align='left'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Controller of Examinations</th><th style='text-align:right;'>Principal&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th></tr></table></th></tr>";

    $html.="<tr><td colspan='17' style='text-align:left;'>&nbsp;</td></tr>";

    $html.="<tr><td colspan='17' style='text-align:left;'><br><br><i><b>Abbreviations:-</b><br>CR- Subject Credit, T- Theory, P- Practical, MSE- Mid Semester Examination, ESE- End Semester Examination, SSP- Subject Specific Project, QZ- Quiz Test, AS- Assignment Test, AT- Attendance, TO- Total Obtained Mark, TM- Total Maximum Mark, DPVV- Daily Performance & Viva Voce, LR- Laboratory Record, ESLE- End Semester Laboratory Examination, INT- Internal, EXT- External, CGPA- Cummulative Grade Point Average, SGPA- Semester Grade Point Average.</i></td></tr>";

    $html.="</table></div></pagebreak>";

    /*
     * ==========================================================
     * PDF
     * SAME SETTINGS
     * ==========================================================
     */
    $mpdf=new mPDF(['utf-8','A3',0,'',15,15,25,16,4,9,'P']);
    $mpdf->autoScriptToLang=true;
    $mpdf->autoLangToFont=true;

    $mpdf->AddPageByArray([
        'margin-left'=>'7',
        'margin-right'=>'3',
        'margin-top'=>'10',
        'margin-bottom'=>'2',
    ]);

    $mpdf->WriteHTML('<watermarkimage src='.$imgSrcOpacity.' alpha="0.2" size="50,50"/>');
    $mpdf->showWatermarkImage=true;

    if(!$isFinal){
        $mpdf->SetWatermarkText('DRAFT',0.08);
        $mpdf->showWatermarkText=true;
    }

    $mpdf->WriteHTML($html);
    $mpdf->Output($title.'.pdf','I');
    exit;
}
private function validateFinalTrSubjects($studentId)
{
    $stuInf=StuInfo::findOne(['stu_info_stu_master_id'=>$studentId]);
    if(!$stuInf) return ['ok'=>false,'message'=>'Student not found.'];

    $regno=trim((string)$stuInf->stu_unique_id);

    /* Latest published UniversityMarks subjects */
  $sql="
    SELECT
        um.stu_semester,
        TRIM(um.paper_code) AS paper_code
    FROM university_marks um

    INNER JOIN(
        SELECT
            stu_regno,
            stu_semester,
            paper_code,
            MAX(sl_no) AS last_sl
        FROM university_marks
        WHERE stu_regno=:regno
        AND status='0'
        AND paper_code NOT IN('SGPA','CGPA')
        GROUP BY
            stu_regno,
            stu_semester,
            paper_code
    ) x

    ON x.stu_regno=um.stu_regno
    AND x.stu_semester=um.stu_semester
    AND x.paper_code=um.paper_code
    AND x.last_sl=um.sl_no

    WHERE um.status='0'

    ORDER BY
        um.stu_semester,
        um.paper_code
";

    $universityRows=Yii::$app->db->createCommand($sql,[':regno'=>$regno])->queryAll();

    /* Final TR subjects */
    $trRows=TabulationRegistrar::find()
        ->select(['tr_semester','tr_subject_code'])
        ->where([
            'tr_stu_master_id'=>$studentId,
            'tr_is_status'=>0,
            'tr_is_final'=>1,
            'tr_is_locked'=>1
        ])
        ->andWhere(['<>','tr_subject_code','SGPA'])
        ->orderBy(['tr_semester'=>SORT_ASC,'tr_subject_code'=>SORT_ASC])
        ->asArray()
        ->all();

    $university=[];
    foreach($universityRows as $r){
        $university[(int)$r['stu_semester'].'|'.trim($r['paper_code'])]=true;
    }

    $tr=[];
    foreach($trRows as $r){
        $tr[(int)$r['tr_semester'].'|'.trim($r['tr_subject_code'])]=true;
    }

    $missingInTr=array_diff_key($university,$tr);
    $extraInTr=array_diff_key($tr,$university);

    if(empty($missingInTr) && empty($extraInTr)){
        return ['ok'=>true];
    }

    return [
        'ok'=>false,
        'missing'=>array_keys($missingInTr),
        'extra'=>array_keys($extraInTr)
    ];
}
}