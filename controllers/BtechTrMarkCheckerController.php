<?php
namespace app\modules\academics\controllers;
use Yii;
use yii\web\Controller;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use kartik\grid\EditableColumnAction;
use Mpdf\Mpdf;
use app\models\City;
use app\models\User;
use app\modules\academics\models\AutonomousMarks;
use app\modules\academics\models\TabulationRegistrar;
use app\modules\academics\models\TrBatchConfig;
use app\modules\academics\models\UniversityMarks;
use app\modules\academics\models\UniversitySubjects;
use app\modules\course\models\Batches;
use app\modules\course\models\Courses;
use app\modules\course\models\SectionDefined;
use app\modules\course\models\SectionMaster;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
use app\modules\employee\models\EmpMasterSearch;
use app\modules\sms\models\Sms;
use app\modules\sms\models\SmsSearch;
use app\modules\student\models\StuGuardians;
use app\modules\student\models\StuInfo;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuMasterSearch;
use app\modules\student\models\StuMasterspecialforattendancereport;
class BtechTrMarkCheckerController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'save-components' => ['post'],
                    'submit' => ['post'],
                ],
            ],
        ];
    }

    /**
     * B.Tech Batch 58 mark checker.
     *
     * URL:
     * /academics/btech-tr-mark-checker/index?studentId=123
     */
    public function actionIndex($studentId)
    {
        $studentId = (int)$studentId;

        [$stuMast, $stuInf] = $this->getBtechStudent($studentId);

        /*
         * Keep the same Step-1 protection:
         * Published subject grade and SGPA must already match.
         */
        $gradeVerification = $this->getGradeVerification($studentId, $stuInf);
        $sgpaVerification = $this->getSgpaVerification($studentId, $stuInf);

        foreach ($gradeVerification as $row) {
            if (!$row['match']) {
                throw new BadRequestHttpException(
                    'Subject grade verification is not complete.'
                );
            }
        }

        foreach ($sgpaVerification as $row) {
            if (!$row['match']) {
                throw new BadRequestHttpException(
                    'SGPA verification is not complete.'
                );
            }
        }

        $locked = TabulationRegistrar::find()
            ->where([
                'tr_stu_master_id' => $studentId,
                'tr_is_status' => 0,
                'tr_is_final' => 1,
                'tr_is_locked' => 1,
            ])
            ->exists();

        $rows = $this->getMarkRows($studentId);

        $allMatched = !empty($rows);
        foreach ($rows as $row) {
            if (!$row['match']) {
                $allMatched = false;
                break;
            }
        }

        return $this->render('index', [
            'stuMast' => $stuMast,
            'stuInf' => $stuInf,
            'rows' => $rows,
            'sgpaVerification' => $sgpaVerification,
            'allMatched' => $allMatched,
            'locked' => $locked,
            'instname' => Yii::$app->request->get('instname', ''),
            'pm' => Yii::$app->request->get('pm', ''),
        ]);
    }

    /**
     * Save one mismatch adjustment.
     * AutonomousMarks is NEVER modified.
     */
    public function actionSaveComponents()
    {
        $request = Yii::$app->request;

        $studentId = (int)$request->post('student_id');
        $semester = (int)$request->post('semester');
        $subjectCode = trim((string)$request->post('subject_code'));

        [$stuMast, $stuInf] = $this->getBtechStudent($studentId);

        $locked = TabulationRegistrar::find()
            ->where([
                'tr_stu_master_id' => $studentId,
                'tr_is_status' => 0,
                'tr_is_final' => 1,
                'tr_is_locked' => 1,
            ])
            ->exists();

        if ($locked) {
            throw new BadRequestHttpException(
                'This B.Tech TR is already finalized and locked.'
            );
        }

        $rows = $this->getMarkRows($studentId);
        $target = null;

        foreach ($rows as $row) {
            if (
                (int)$row['semester'] === $semester &&
                $row['subject_code'] === $subjectCode
            ) {
                $target = $row;
                break;
            }
        }

        if (!$target) {
            throw new NotFoundHttpException('Subject not found.');
        }

        $candidate = $target;

        if ($target['display_type'] === 'THEORY') {
            $candidate['mid_sem'] = $this->postNumber('mid_sem');
            $candidate['ssp'] = $this->postNumber('ssp');
            $candidate['quiz'] = $this->postNumber('quiz');
          $surpriseTest = Yii::$app->request->post('surprise_test');

$candidate['surprise_test'] =
    ($surpriseTest === null || $surpriseTest === '')
        ? 0
        : $this->postNumber('surprise_test');
            $candidate['assignment'] = $this->postNumber('assignment');
            $candidate['attendance'] = $this->postNumber('attendance');

            $this->validateRange($candidate['mid_sem'], 0, 50, 'MSE');

            if ($semester <= 3) {
                $this->validateRange($candidate['ssp'], 0, 10, 'SSP');
                $this->validateRange($candidate['quiz'], 0, 10, 'QZ');
                $this->validateRange(
                    $candidate['surprise_test'],
                    0,
                    10,
                    'ST'
                );
                $this->validateRange(
                    $candidate['assignment'],
                    0,
                    10,
                    'AS'
                );
                $this->validateRange(
                    $candidate['attendance'],
                    0,
                    10,
                    'AT'
                );
            } else {
                $this->validateRange($candidate['ssp'], 0, 15, 'SSP');
                $this->validateRange($candidate['quiz'], 0, 10, 'QZ');
                $this->validateRange(
                    $candidate['assignment'],
                    0,
                    10,
                    'AS'
                );
                $this->validateRange(
                    $candidate['attendance'],
                    0,
                    15,
                    'AT'
                );

                /*
                 * Sem 4-8 do not use Surprise Test in CIE.
                 */
                $candidate['surprise_test'] = 0;
            }

            /*
             * ESE is server-side only. Never accept ESE from browser.
             */
            $candidate = $this->calculateTheoryRow(
                $candidate,
                $semester
            );
        } elseif ($target['display_type'] === 'LAB') {
            $candidate['dpvv'] = $this->postNumber('dpvv');
            $candidate['lab_record'] = $this->postNumber('lab_record');
            $candidate['esle'] = $this->postNumber('esle');
            $candidate['lab_attendance'] = $this->postNumber('lab_attendance');

            $this->validateRange($candidate['dpvv'], 0, 40, 'DPVV');
            $this->validateRange($candidate['lab_record'], 0, 20, 'LR');
            $this->validateRange($candidate['esle'], 0, 30, 'ESLE');
            $this->validateRange($candidate['lab_attendance'], 0, 10, 'AT');

            $candidate = $this->calculateLabRow($candidate);
        } elseif ($target['display_type'] === 'INTERNSHIP') {
            $candidate['internship_internal'] =
                $this->postNumber('internship_internal');
            $candidate['internship_external'] =
                $this->postNumber('internship_external');
            $candidate['internship_attendance'] =
                $this->postNumber('internship_attendance');
            $candidate['internship_quiz'] =
                $this->postNumber('internship_quiz');

            $this->validateRange(
                $candidate['internship_internal'],
                0,
                55,
                'INT'
            );
            $this->validateRange(
                $candidate['internship_external'],
                0,
                25,
                'EXT'
            );
            $this->validateRange(
                $candidate['internship_attendance'],
                0,
                10,
                'AT'
            );
            $this->validateRange(
                $candidate['internship_quiz'],
                0,
                10,
                'QZ'
            );

            $candidate = $this->calculateInternshipRow($candidate);
        } elseif ($target['display_type'] === 'T-ESE') {
            throw new BadRequestHttpException(
                'Only-End-Sem paper uses fixed ESE from AutonomousMarks and cannot be adjusted here.'
            );
        } else {
            throw new BadRequestHttpException(
                'This subject type cannot be adjusted.'
            );
        }

        $candidate = $this->applyVerification($candidate);

        if (!$candidate['match']) {
            // throw new BadRequestHttpException(
            //     'Adjusted heads do not satisfy the published grade and original ±2 rule.'
            // );
            throw new BadRequestHttpException(
    'Adjusted heads do not satisfy the published grade or allowed component limits.'
);
        }

        $model = TabulationRegistrar::find()
            ->where([
                'tr_stu_master_id' => $studentId,
                'tr_semester' => $semester,
                'tr_subject_code' => $subjectCode,
            ])
            ->one();

        if (!$model) {
            $model = new TabulationRegistrar();
            $model->tr_created_by = Yii::$app->user->id;
            $model->tr_created_at = date('Y-m-d H:i:s');
        }

        $this->fillCommonSubjectFields(
            $model,
            $candidate,
            $stuMast,
            $stuInf
        );

        $this->resetComponentFields($model);
        $this->fillComponentFields($model, $candidate);

        $finalTotal = (int)round($candidate['total']);
        $sourceRounded = (int)round($candidate['source_exact_total']);

        $model->tr_total_mark_exact = $candidate['exact_total'];
        $model->tr_total_mark = $finalTotal;
        $model->tr_full_mark = $candidate['full_mark'];
        $model->tr_grade = $candidate['grade'];
        $model->tr_grade_point = $candidate['grade_point'];
        $model->tr_credit_point = $candidate['credit_point'];
        $model->tr_grade_min_mark = $candidate['grade_min'];
        $model->tr_grade_max_mark = $candidate['grade_max'];
        $model->tr_grade_match = 1;

        $model->tr_adjustment = $finalTotal - $sourceRounded;
        $model->tr_adjusted_total_mark =
            ($finalTotal !== $sourceRounded) ? $finalTotal : null;

        if ($finalTotal !== $sourceRounded) {
            $model->tr_adjustment_reason =
                'B.Tech TR component verification adjustment';
            $model->tr_adjusted_by = Yii::$app->user->id;
            $model->tr_adjusted_at = date('Y-m-d H:i:s');
        } else {
            $model->tr_adjustment_reason = null;
            $model->tr_adjusted_by = null;
            $model->tr_adjusted_at = null;
        }

        $model->tr_sgpa = null;
        $model->tr_cgpa = null;
        $model->tr_semester_total_credit = null;
        $model->tr_semester_total_mark = null;
        $model->tr_semester_full_mark = null;

        $model->tr_is_draft = 1;
        $model->tr_is_final = 0;
        $model->tr_is_locked = 0;
        $model->tr_is_status = 0;
        $model->tr_updated_by = Yii::$app->user->id;
        $model->tr_updated_at = date('Y-m-d H:i:s');

        if (!$model->save(false)) {
            throw new \RuntimeException(
                'Unable to save B.Tech TR component adjustment.'
            );
        }

        Yii::$app->session->setFlash(
            'success',
            'B.Tech TR component adjustment saved successfully.'
        );

        return $this->redirect([
            'index',
            'studentId' => $studentId,
            'instname' => $request->post('instname', ''),
            'pm' => $request->post('pm', ''),
        ]);
    }

    /**
     * Save all Sem I-VIII subject rows plus one SGPA/CGPA summary row
     * per semester.
     */
    public function actionSubmit()
    {
        $request = Yii::$app->request;

        $studentId = (int)$request->post('student_id');
        $submitType = trim((string)$request->post('submit_type'));

        if (!in_array($submitType, ['draft', 'final'], true)) {
            throw new BadRequestHttpException('Invalid submission type.');
        }

        [$stuMast, $stuInf] = $this->getBtechStudent($studentId);

        $alreadyLocked = TabulationRegistrar::find()
            ->where([
                'tr_stu_master_id' => $studentId,
                'tr_is_status' => 0,
                'tr_is_final' => 1,
                'tr_is_locked' => 1,
            ])
            ->exists();

        if ($alreadyLocked) {
            throw new BadRequestHttpException(
                'This B.Tech TR has already been finalized and locked.'
            );
        }

        /*
         * Re-run published Grade + SGPA verification.
         */
        $gradeVerification = $this->getGradeVerification(
            $studentId,
            $stuInf
        );
        $sgpaVerification = $this->getSgpaVerification(
            $studentId,
            $stuInf
        );

        foreach ($gradeVerification as $row) {
            if (!$row['match']) {
                throw new BadRequestHttpException(
                    'Published grade verification is not complete.'
                );
            }
        }

        foreach ($sgpaVerification as $row) {
            if (!$row['match']) {
                throw new BadRequestHttpException(
                    'Published SGPA verification is not complete.'
                );
            }
        }

        $rows = $this->getMarkRows($studentId);

        if (empty($rows)) {
            throw new BadRequestHttpException(
                'No B.Tech marks found for Semester I to VIII.'
            );
        }

        foreach ($rows as $row) {
            if (!$row['match']) {
                throw new BadRequestHttpException(
                    'All B.Tech mark heads must match their published grade before submission.'
                );
            }
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            /*
             * The supplied table comment defines:
             * 0 = Active, 1 = Inactive.
             */
            TabulationRegistrar::updateAll(
                [
                    'tr_is_status' => 1,
                    'tr_updated_by' => Yii::$app->user->id,
                    'tr_updated_at' => date('Y-m-d H:i:s'),
                ],
                [
                    'tr_stu_master_id' => $studentId,
                    'tr_is_locked' => 0,
                ]
            );

            foreach ($rows as $row) {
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

                $this->fillCommonSubjectFields(
                    $model,
                    $row,
                    $stuMast,
                    $stuInf
                );

                $this->resetComponentFields($model);
                $this->fillComponentFields($model, $row);

                $finalTotal = (int)round($row['total']);
                $sourceRounded = (int)round($row['source_exact_total']);

                $model->tr_total_mark_exact = $row['exact_total'];
                $model->tr_total_mark = $finalTotal;
                $model->tr_full_mark = $row['full_mark'];
                $model->tr_grade = $row['grade'];
                $model->tr_grade_point = $row['grade_point'];
                $model->tr_credit_point = $row['credit_point'];
                $model->tr_grade_min_mark = $row['grade_min'];
                $model->tr_grade_max_mark = $row['grade_max'];
                $model->tr_grade_match = 1;

                $model->tr_adjustment = $finalTotal - $sourceRounded;
                $model->tr_adjusted_total_mark =
                    ($finalTotal !== $sourceRounded) ? $finalTotal : null;

                if ($finalTotal !== $sourceRounded) {
                    if (!$model->tr_adjustment_reason) {
                        $model->tr_adjustment_reason =
                            'B.Tech TR component verification adjustment';
                    }

                    if (!$model->tr_adjusted_by) {
                        $model->tr_adjusted_by = Yii::$app->user->id;
                    }

                    if (!$model->tr_adjusted_at) {
                        $model->tr_adjusted_at = date('Y-m-d H:i:s');
                    }
                } else {
                    $model->tr_adjustment_reason = null;
                    $model->tr_adjusted_by = null;
                    $model->tr_adjusted_at = null;
                }

                /*
                 * Semester summary belongs only to SGPA row.
                 */
                $model->tr_sgpa = null;
                $model->tr_cgpa = null;
                $model->tr_semester_total_credit = null;
                $model->tr_semester_total_mark = null;
                $model->tr_semester_full_mark = null;

                $this->applySubmissionState($model, $submitType);

                $model->tr_is_status = 0;
                $model->tr_updated_by = Yii::$app->user->id;
                $model->tr_updated_at = date('Y-m-d H:i:s');

                if (!$model->save(false)) {
                    throw new \RuntimeException(
                        'Unable to save subject: ' . $row['subject_code']
                    );
                }
            }

            $this->saveSemesterSummaryRows(
                $studentId,
                $stuMast,
                $stuInf,
                $rows,
                $sgpaVerification,
                $submitType
            );

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }

        Yii::$app->session->setFlash(
            'success',
            $submitType === 'final'
                ? 'B.Tech TR submitted as Final and locked.'
                : 'B.Tech TR saved as Draft.'
        );

        return $this->redirect([
            'index',
            'studentId' => $studentId,
            'instname' => $request->post('instname', ''),
            'pm' => $request->post('pm', ''),
        ]);
    }

    /**
     * ------------------------------------------------------------
     * STUDENT / STEP-1 VERIFICATION
     * ------------------------------------------------------------
     */
    private function getBtechStudent($studentId)
    {
        $stuMast = StuMaster::findOne((int)$studentId);
        $stuInf = StuInfo::findOne([
            'stu_info_stu_master_id' => (int)$studentId,
        ]);

        if (!$stuMast || !$stuInf) {
            throw new NotFoundHttpException('Student record not found.');
        }

        /*
         * Separate controller only for B.Tech Batch 58.
         */
        if (
            (int)$stuMast->stu_master_course_id !== 1 ||
            (int)$stuMast->stu_master_batch_id !== 58
        ) {
            throw new BadRequestHttpException(
                'This mark checker is only for B.Tech Batch 58.'
            );
        }

        return [$stuMast, $stuInf];
    }

    private function getGradeVerification($studentId, StuInfo $stuInf)
    {
        $marks = AutonomousMarks::find()
            ->where(['stu_id' => (int)$studentId])
            ->andWhere(['between', 'semester', 1, 8])
            ->andWhere(['IS NOT', 'subject_type', null])
            ->orderBy([
                'semester' => SORT_ASC,
                'subject_code' => SORT_ASC,
            ])
            ->all();

        $result = [];

        foreach ($marks as $mark) {
            $semester = (int)$mark->semester;
            $subjectCode = trim((string)$mark->subject_code);

            $published = UniversityMarks::find()
                ->where([
                    'stu_regno' => $stuInf->stu_unique_id,
                    'stu_semester' => $semester,
                    'paper_code' => $subjectCode,
                    'status' => '0',
                ])
                ->orderBy(['sl_no' => SORT_DESC])
                ->one();

            $trGrade = strtoupper(trim((string)$mark->grade));
            $studentGrade = $published
                ? strtoupper(trim((string)$published->grade))
                : null;

            $result[] = [
                'semester' => $semester,
                'subject_code' => $subjectCode,
                'tr_grade' => $trGrade,
                'student_grade' => $studentGrade,
                'match' => (
                    $studentGrade !== null &&
                    $studentGrade === $trGrade
                ),
            ];
        }

        return $result;
    }

    private function getSgpaVerification($studentId, StuInfo $stuInf)
    {
        $result = [];

        for ($semester = 1; $semester <= 8; $semester++) {
            $source = AutonomousMarks::find()
                ->where([
                    'stu_id' => (int)$studentId,
                    'semester' => $semester,
                    'subject_type' => null,
                ])
                ->one();

            /*
             * A semester may legitimately have no source row yet.
             * Do not create a fake summary row for it.
             */
            if (!$source) {
                continue;
            }

            $trSgpa = is_numeric($source->sgpa)
                ? round((float)$source->sgpa, 2)
                : null;

            $published = UniversityMarks::find()
                ->where([
                    'stu_regno' => $stuInf->stu_unique_id,
                    'stu_semester' => $semester,
                    'paper_code' => 'SGPA',
                    'status' => '0',
                ])
                ->orderBy(['sl_no' => SORT_DESC])
                ->one();

            $studentSgpa = (
                $published &&
                is_numeric($published->grade)
            )
                ? round((float)$published->grade, 2)
                : null;

            $sourceCgpa = $this->numericAttribute(
                $source,
                ['cgpa']
            );

            $result[] = [
                'semester' => $semester,
                'tr_sgpa' => $trSgpa,
                'student_sgpa' => $studentSgpa,
                'source_cgpa' => $sourceCgpa,
                'match' => (
                    $trSgpa !== null &&
                    $studentSgpa !== null &&
                    abs($trSgpa - $studentSgpa) < 0.001
                ),
            ];
        }

        return $result;
    }

    /**
     * ------------------------------------------------------------
     * MARK FETCH + CALCULATION
     * ------------------------------------------------------------
     *
     * Theory Batch 58:
     *
     * ALL THEORY SUBJECTS ARE VERIFIED OUT OF 200:
     * MSE /50 + CIE /50 + ESE /100 = TOTAL /200.
     *
     * Semester 1 to 3 source conversion:
     * mid_sem /20              -> MSE /50  = source * 2.5
     * subject_specific_project /10 -> /10   = same
     * quiz /5                  -> /10       = source * 2
     * surprise_test /5         -> /10       = source * 2
     * assignment /5            -> /10       = source * 2
     * attendance /5            -> /10       = source * 2
     *
     * Semester 4 to 8:
     * source heads are already on the required /50 and /10 scales,
     * so they are used directly.
     */
    private function getMarkRows($studentId)
    {
        $marks = AutonomousMarks::find()
            ->where(['stu_id' => (int)$studentId])
            ->andWhere(['between', 'semester', 1, 8])
            ->andWhere(['IS NOT', 'subject_type', null])
            ->orderBy([
                'semester' => SORT_ASC,
                'subject_code' => SORT_ASC,
            ])
            ->all();

        $rows = [];

        foreach ($marks as $mark) {
            $semester = (int)$mark->semester;
            $subjectCode = trim((string)$mark->subject_code);
            $subjectType = strtoupper(
                trim((string)$mark->subject_type)
            );
            $grade = strtoupper(trim((string)$mark->grade));

            $subject = UniversitySubjects::findOne([
                'subject_code' => $subjectCode,
            ]);

            $subjectName = $subject
                ? $subject->subject_name
                : (
                    isset($mark->sub_name)
                        ? $mark->sub_name
                        : $subjectCode
                );

            $saved = TabulationRegistrar::find()
                ->where([
                    'tr_stu_master_id' => (int)$studentId,
                    'tr_semester' => $semester,
                    'tr_subject_code' => $subjectCode,
                    'tr_is_status' => 0,
                ])
                ->one();

            $gradePoint = $this->numericAttribute(
                $mark,
                ['grade_point']
            );

            $creditPoint = $this->numericAttribute(
                $mark,
                ['credit_point']
            );

            $subjectCredit = is_numeric($mark->subject_credit)
                ? (float)$mark->subject_credit
                : 0.0;

            if (
                $creditPoint === null &&
                $gradePoint !== null
            ) {
                $creditPoint = $subjectCredit * $gradePoint;
            }

            $row = [
                'semester' => $semester,
                'subject_code' => $subjectCode,
                'subject_name' => $subjectName,
                'subject_type' => $subjectType,
                'display_type' => $subjectType,
                'subject_credit' => $subjectCredit,
                'grade' => $grade,
                'grade_point' => $gradePoint,
                'credit_point' => $creditPoint,
                'is_internal_only' => false,
                'is_eod_internal' => false,
'eod_mid_sem' => null,
'eod_cie' => null,
'eod_total' => null,
                'mid_sem' => null,
                'ssp' => null,
                'quiz' => null,
                'surprise_test' => null,
                'assignment' => null,
                'attendance' => null,
                'display_mse' => null,
                'cie_source' => null,
                'display_cie' => null,
                'internal_total' => null,
                'end_sem' => null,

                'dpvv' => null,
                'lab_record' => null,
                'esle' => null,
                'lab_attendance' => null,

                'internship_internal' => null,
                'internship_external' => null,
                'internship_attendance' => null,
                'internship_quiz' => null,

                'full_mark' => 0,
                'source_exact_total' => 0,
                'exact_total' => 0,
                'total' => 0,

                'grade_min' => null,
                'grade_max' => null,
                'adjustment_min' => null,
                'adjustment_max' => null,

                'head_errors' => [],
                'head_match' => true,
                'match' => false,
            ];

            if ($subjectType === 'T') {
                /*
                 * ========================================================
                 * B.TECH THEORY
                 * ========================================================
                 *
                 * Case A: ONLY END-SEMESTER PAPER
                 *   Internal heads = none / zero
                 *   ESE exists
                 *   Total = ESE /100
                 *
                 * Case B: NORMAL THEORY
                 *   MSE /50 + CIE /50 + ESE /100 = /200
                 */

                $rawMid = $mark->mid_sem ?? null;
                $rawSsp = $mark->subject_specific_project ?? null;
                $rawQuiz = $mark->quiz ?? null;
                $rawSt = $mark->surprise_test ?? null;
                $rawAssignment = $mark->assignment ?? null;
                $rawAttendance = $mark->attendance ?? null;
                $rawEse = $mark->end_sem ?? null;

                $sourceMid = $this->num($rawMid) ?? 0;
                $sourceSsp = $this->num($rawSsp) ?? 0;
                $sourceQuiz = $this->num($rawQuiz) ?? 0;
                $sourceSt = $this->num($rawSt) ?? 0;
                $sourceAssignment = $this->num($rawAssignment) ?? 0;
                $sourceAttendance = $this->num($rawAttendance) ?? 0;
                $sourceEse = $this->num($rawEse) ?? 0;

                /*
                 * Existing B.Tech PDF logic:
                 * a theory paper is automatically Only-End-Sem when
                 * MSE/SSP/QZ/ST/AS/AT are all zero/empty and ESE exists.
                 *
                 * Keep a configured list also, so a paper can be forced
                 * to ESE-only later even if old internal data exists.
                 */
         /*
 * ========================================================
 * THEORY PAPER TYPE DETECTION
 * ========================================================
 *
 * 1. Only ESE      = /100
 * 2. Only Internal = /100
 * 3. Internal+ESE  = /200
 */

$onlyEndSemPaperCodes = ['BTBS-T-SC-101','BTSC-T-SC-301','BTSC-T-SC-401','BTAG-T-AE-501','BTAG-T-AE-601','BTAG-T-OO-808','BTBS-T-SC-201','BTAG-T-OO-801','BTAG-T-OO-802','BTAG-T-OO-803','BTAG-T-OO-804','BTAG-T-OO-805'
,'BTAG-T-OO-806','BTAG-T-OO-807','BTAG-T-OO-808','BTAG-T-OO-809','BTAG-T-OO-810','BTAG-T-OO-811','BTAG-T-OO-812','BTCE-T-AE-601'];


$onlyInternalPaperCodes = ['BTMC-T-MC-501','BTMC-T-MC-601','BTMC-T-MC-301','BTMC-T-MC-302','BTMC-T-MC-302'];

$hasAnyInternalMark =
    $sourceMid != 0 ||
    $sourceSsp != 0 ||
    $sourceQuiz != 0 ||
    $sourceSt != 0 ||
    $sourceAssignment != 0 ||
    $sourceAttendance != 0;

/*
 * Check whether internal fields actually exist.
 * This is different from checking > 0 because
 * a valid internal component may contain 0.
 */
$hasAnyInternalValue =
    is_numeric($rawMid) ||
    is_numeric($rawSsp) ||
    is_numeric($rawQuiz) ||
    is_numeric($rawSt) ||
    is_numeric($rawAssignment) ||
    is_numeric($rawAttendance);

$hasEseValue = is_numeric($rawEse);


/*
 * ========================================================
 * ONLY ESE PAPER
 * ========================================================
 */

$isConfiguredEndSemOnly = in_array(
    $subjectCode,
    $onlyEndSemPaperCodes,
    true
);

$isAutoDetectedEndSemOnly = false;
$isOnlyEndSemPaper =
    $isConfiguredEndSemOnly ||
    $isAutoDetectedEndSemOnly;


/*
 * ========================================================
 * ONLY INTERNAL PAPER
 * ========================================================
 *
 * Internal exists
 * ESE does not exist
 *
 * Internal = MSE /50 + CIE /50 = /100
 */

$isConfiguredInternalOnly = in_array(
    $subjectCode,
    $onlyInternalPaperCodes,
    true
);

$isAutoDetectedInternalOnly =
    $hasAnyInternalValue &&
    !$hasEseValue;

$isOnlyInternalPaper =
    $isConfiguredInternalOnly ||
    $isAutoDetectedInternalOnly;

                /*
                 * ========================================================
                 * ONLY END-SEMESTER THEORY
                 * ========================================================
                 * ESE /100
                 * Total /100
                 * No MSE/CIE heads are stored.
                 */
                if ($isOnlyEndSemPaper) {
                    $row['display_type'] = 'T-ESE';

                    $row['end_sem'] = round($sourceEse);
                    $row['source_exact_total'] = $sourceEse;
                    $row['exact_total'] = $sourceEse;
                    $row['total'] = round($sourceEse);
                    $row['full_mark'] = 100;

                    $errors = [];

                    $this->appendRangeError(
                        $errors,
                        'end_sem',
                        'ESE',
                        $row['end_sem'],
                        0,
                        100
                    );

                    $row['head_errors'] = $errors;
                    $row['head_match'] = empty($errors);
                } else {
                    /*
                     * ====================================================
                     * NORMAL B.TECH THEORY = /200
                     * ====================================================
                     *
                     * Sem 1-3 source scales:
                     * MSE /20, SSP /10, QZ /5, ST /5, AS /5, AT /5.
                     *
                     * Convert to:
                     * MSE /50, SSP /10, QZ /10, ST /10, AS /10, AT /10.
                     *
                     * Sem 4-8 are already on the required scale.
                     */
                    $row['display_type'] = 'THEORY';

                    if ($semester <= 3) {
                        /*
                         * Semester 1-3:
                         * source MSE /20 -> /50
                         * source QZ/ST/AS/AT /5 -> /10
                         * Mini Project/SSP remains /10.
                         */
                        $trMid = $sourceMid * 2.5;
                        $trSsp = $sourceSsp;
                        $trQuiz = $sourceQuiz * 2;
                        $trSt = $sourceSt * 2;
                        $trAssignment = $sourceAssignment * 2;
                        $trAttendance = $sourceAttendance * 2;

                        $sourceCie =
                            $trSsp +
                            $trQuiz +
                            $trSt +
                            $trAssignment +
                            $trAttendance;
                    } else {
                        /*
                         * Semester 4-8:
                         * values are already stored on final scale.
                         *
                         * SSP /15 + QZ /10 + AS /10 + AT /15 = CIE /50.
                         * Surprise Test is not part of Sem 4-8 CIE.
                         */
                        $trMid = $sourceMid;
                        $trSsp = $sourceSsp;
                        $trQuiz = $sourceQuiz;
                        $trSt = 0;
                        $trAssignment = $sourceAssignment;
                        $trAttendance = $sourceAttendance;

                        $sourceCie =
                            $trSsp +
                            $trQuiz +
                            $trAssignment +
                            $trAttendance;
                    }
/*
|--------------------------------------------------------------------------
| EOD INTERNAL MARK LOGIC
|--------------------------------------------------------------------------
| If EOD MSE exists and it is greater than/equal to the normal MSE:
|
| 1. Use eod_mid_sem as MSE /50.
| 2. Use eod_cie as the complete CIE /50.
| 3. Distribute eod_cie safely into the existing component heads.
| 4. User can adjust those normal component heads afterward.
|--------------------------------------------------------------------------
*/

$eodMid = $this->numericAttribute(
    $mark,
    ['eod_mid_sem']
);

$eodCie = $this->numericAttribute(
    $mark,
    ['eod_cie']
);

/*
 * EOD data is valid only on the expected /50 scale.
 */
$useEodInternal = (
    $eodMid !== null &&
    $eodCie !== null &&
    $eodMid >= 0 &&
    $eodMid <= 50 &&
    $eodCie >= 0 &&
    $eodCie <= 50 &&
    $eodMid >= $trMid
);

if ($useEodInternal) {

    /*
     * Keep exact EOD values for source-total verification.
     */
    $sourceExactMid = (float)$eodMid;
    $sourceExactCie = (float)$eodCie;

    /*
     * Displayed/adjustable MSE remains integer like your
     * existing B.Tech checker.
     */
    $trMid = round((float)$eodMid);

    /*
     * Safely distribute EOD CIE into the normal heads.
     */
    $distributedCie = $this->distributeEodCie(
        $eodCie,
        $semester,
        [
            'ssp' => $trSsp,
            'quiz' => $trQuiz,
            'surprise_test' => $trSt,
            'assignment' => $trAssignment,
            'attendance' => $trAttendance,
        ]
    );

    $trSsp = $distributedCie['ssp'];
    $trQuiz = $distributedCie['quiz'];
    $trSt = $distributedCie['surprise_test'];
    $trAssignment = $distributedCie['assignment'];
    $trAttendance = $distributedCie['attendance'];

    /*
     * The distributed heads always total the rounded EOD CIE.
     */
    $sourceCie =
        $trSsp +
        $trQuiz +
        $trSt +
        $trAssignment +
        $trAttendance;

} else {

    /*
     * Normal existing theory source.
     */
    $sourceExactMid = (float)$trMid;
    $sourceExactCie = (float)$sourceCie;
}
                    /*
                     * Normalize the original source total to /200 so
                     * the existing ±2 verification is on the same scale.
                     */
                   $row['source_exact_total'] =
    $sourceExactMid +
    $sourceExactCie +
    $sourceEse;

                    /*
                     * Use previously saved normalized TR heads when present.
                     * FETCH / DISPLAY VALUES ARE ROUNDED TO NEAREST INTEGER.
                     * source_exact_total above remains unrounded for ±2 verification.
                     */
                    $row['mid_sem'] = (
                        $saved &&
                        $saved->tr_mid_sem !== null
                    )
                        ? round((float)$saved->tr_mid_sem)
                        : round((float)$trMid);

                    $row['ssp'] = (
                        $saved &&
                        $saved->tr_subject_specific_project !== null
                    )
                        ? round((float)$saved->tr_subject_specific_project)
                        : round((float)$trSsp);

                    $row['quiz'] = (
                        $saved &&
                        $saved->tr_quiz !== null
                    )
                        ? round((float)$saved->tr_quiz)
                        : round((float)$trQuiz);

                    $row['surprise_test'] = (
                        $saved &&
                        $saved->tr_surprise_test !== null
                    )
                        ? round((float)$saved->tr_surprise_test)
                        : round((float)$trSt);

                    $row['assignment'] = (
                        $saved &&
                        $saved->tr_assignment !== null
                    )
                        ? round((float)$saved->tr_assignment)
                        : round((float)$trAssignment);

                    $row['attendance'] = (
                        $saved &&
                        $saved->tr_attendance !== null
                    )
                        ? round((float)$saved->tr_attendance)
                        : round((float)$trAttendance);

                    /*
                     * ESE always comes from AutonomousMarks.
                     */
                    $row['is_internal_only'] = $isOnlyInternalPaper;

if ($isOnlyInternalPaper) {
    $row['end_sem'] = null;
} else {
    /*
     * ESE always comes from AutonomousMarks.
     */
    $row['end_sem'] = round($sourceEse);
}

$row = $this->calculateTheoryRow(
    $row,
    $semester
);
                }
            } elseif (
                $subjectType === 'L' &&
                $this->isBtechInternshipPaper($subjectCode)
            ) {
                $row['display_type'] = 'INTERNSHIP';

                $sourceInternal =
                    $this->numericAttribute($mark, ['internal']) ?? 0;
                $sourceExternal =
                    $this->numericAttribute($mark, ['external']) ?? 0;
                $sourceAttendance =
                    $this->numericAttribute($mark, ['attendance']) ?? 0;
                $sourceQuiz =
                    $this->numericAttribute($mark, ['quiz']) ?? 0;

                $row['source_exact_total'] =
                    $sourceInternal +
                    $sourceExternal +
                    $sourceAttendance +
                    $sourceQuiz;

                $row['internship_internal'] = (
                    $saved &&
                    $saved->tr_internship_internal !== null
                )
                    ? round((float)$saved->tr_internship_internal)
                    : round($sourceInternal);

                $row['internship_external'] = (
                    $saved &&
                    $saved->tr_internship_external !== null
                )
                    ? round((float)$saved->tr_internship_external)
                    : round($sourceExternal);

                $row['internship_attendance'] = (
                    $saved &&
                    $saved->tr_internship_attendance !== null
                )
                    ? round((float)$saved->tr_internship_attendance)
                    : round($sourceAttendance);

                $row['internship_quiz'] = (
                    $saved &&
                    $saved->tr_internship_quiz !== null
                )
                    ? round((float)$saved->tr_internship_quiz)
                    : round($sourceQuiz);

                $row = $this->calculateInternshipRow($row);
            } elseif ($subjectType === 'L') {
                $row['display_type'] = 'LAB';

                /*
                 * First preference: actual lab heads if AutonomousMarks
                 * contains them.
                 */
                $srcDpvv = $this->numericAttribute(
                    $mark,
                    ['dpvv', 'daily_performance_viva', 'daily_performance']
                );
                $srcLabRecord = $this->numericAttribute(
                    $mark,
                    ['lab_record', 'laboratory_record']
                );
                $srcEsle = $this->numericAttribute(
                    $mark,
                    ['esle']
                );
                $srcLabAttendance = $this->numericAttribute(
                    $mark,
                    ['lab_attendance']
                );

                $hasAllDirectLabHeads = (
                    $srcDpvv !== null &&
                    $srcLabRecord !== null &&
                    $srcEsle !== null &&
                    $srcLabAttendance !== null
                );

                if ($hasAllDirectLabHeads) {
                    $row['source_exact_total'] =
                        $srcDpvv +
                        $srcLabRecord +
                        $srcEsle +
                        $srcLabAttendance;

                    $defaultDpvv = round($srcDpvv);
                    $defaultLabRecord = round($srcLabRecord);
                    $defaultEsle = round($srcEsle);
                    $defaultLabAttendance = round($srcLabAttendance);
                } else {
                    /*
                     * Fallback kept from existing checker:
                     * take lab total from end_sem and distribute
                     * DPVV 40 / LR 20 / ESLE 30 / AT 10.
                     */
                    $sourceTotal = $this->num($mark->end_sem ?? null) ?? 0;

                    $row['source_exact_total'] = $sourceTotal;

                    $defaultLabAttendance = round($sourceTotal / 10);
                    $remaining =
                        $sourceTotal - $defaultLabAttendance;

                    $defaultDpvv = round((40 / 90) * $remaining);
                    $defaultLabRecord = round(
                        (20 / 90) * $remaining
                    );
                    $defaultEsle =
                        $remaining -
                        $defaultDpvv -
                        $defaultLabRecord;
                }

                $row['dpvv'] = (
                    $saved &&
                    $saved->tr_dpvv !== null
                )
                    ? round((float)$saved->tr_dpvv)
                    : round($defaultDpvv);

                $row['lab_record'] = (
                    $saved &&
                    $saved->tr_lab_record !== null
                )
                    ? round((float)$saved->tr_lab_record)
                    : round($defaultLabRecord);

                $row['esle'] = (
                    $saved &&
                    $saved->tr_esle !== null
                )
                    ? round((float)$saved->tr_esle)
                    : round($defaultEsle);

                $row['lab_attendance'] = (
                    $saved &&
                    $saved->tr_lab_attendance !== null
                )
                    ? round((float)$saved->tr_lab_attendance)
                    : round($defaultLabAttendance);

                $row = $this->calculateLabRow($row);
            } else {
                /*
                 * Unknown subject type: keep visible and block submission.
                 */
                $row['display_type'] = $subjectType ?: 'UNKNOWN';
                $row['head_errors']['subject_type'] =
                    'Unsupported subject type';
                $row['head_match'] = false;
            }

            $row = $this->applyVerification($row);
            $rows[] = $row;
        }

        return $rows;
    }

    private function calculateTheoryRow(array $row, $semester)
    {
        /*
         * ============================================================
         * B.TECH THEORY = /200
         * ============================================================
         * MSE /50 + CIE /50 + ESE /100
         *
         * At this stage Sem 1-3 marks have already been normalized
         * inside getMarkRows(). Sem 4-8 are already on this scale.
         */
        $row['display_mse'] = (float)$row['mid_sem'];

        /*
         * Semester-wise CIE structure:
         *
         * Sem 1-3:
         * SSP 10 + QZ 10 + ST 10 + AS 10 + AT 10 = 50
         *
         * Sem 4-8:
         * SSP 15 + QZ 10 + AS 10 + AT 15 = 50
         * ST is not included.
         */
        if ((int)$semester <= 3) {
            $row['cie_source'] =
                (float)$row['ssp'] +
                (float)$row['quiz'] +
                (float)$row['surprise_test'] +
                (float)$row['assignment'] +
                (float)$row['attendance'];
        } else {
            $row['cie_source'] =
                (float)$row['ssp'] +
                (float)$row['quiz'] +
                (float)$row['assignment'] +
                (float)$row['attendance'];

            $row['surprise_test'] = 0;
        }

        $row['display_cie'] = $row['cie_source'];
/*
 * Internal = MSE /50 + CIE /50 = /100.
 */
$row['internal_total'] =
    $row['display_mse'] +
    $row['display_cie'];


/*
 * ========================================================
 * ONLY INTERNAL THEORY = /100
 * ========================================================
 */
if (!empty($row['is_internal_only'])) {

    $row['end_sem'] = null;

    $row['exact_total'] =
        $row['internal_total'];

    $row['total'] =
        round($row['exact_total']);

    $row['full_mark'] = 100;

} else {

    /*
     * ====================================================
     * NORMAL THEORY = /200
     * ====================================================
     *
     * Internal /100 + ESE /100
     */
    $row['end_sem'] =
        (float)$row['end_sem'];

    $row['exact_total'] =
        $row['internal_total'] +
        $row['end_sem'];

    $row['total'] =
        round($row['exact_total']);

    $row['full_mark'] = 200;
}

        $errors = [];

        $this->appendRangeError(
            $errors,
            'mid_sem',
            'MSE',
            $row['mid_sem'],
            0,
            50
        );
        $sspMax = ((int)$semester <= 3) ? 10 : 15;
        $attendanceMax = ((int)$semester <= 3) ? 10 : 15;

        $this->appendRangeError(
            $errors,
            'ssp',
            'Mini Project / SSP',
            $row['ssp'],
            0,
            $sspMax
        );
        $this->appendRangeError(
            $errors,
            'quiz',
            'QZ',
            $row['quiz'],
            0,
            10
        );

        if ((int)$semester <= 3) {
            $this->appendRangeError(
                $errors,
                'surprise_test',
                'ST',
                $row['surprise_test'],
                0,
                10
            );
        }

        $this->appendRangeError(
            $errors,
            'assignment',
            'AS',
            $row['assignment'],
            0,
            10
        );
        $this->appendRangeError(
            $errors,
            'attendance',
            'AT',
            $row['attendance'],
            0,
            $attendanceMax
        );
      /*
 * ESE validation only for papers having ESE.
 */
if (empty($row['is_internal_only'])) {
    $this->appendRangeError(
        $errors,
        'end_sem',
        'ESE',
        $row['end_sem'],
        0,
        100
    );
}

        /*
         * CIE consists of five /10 heads, therefore it must be <= 50.
         */
        if ($row['display_cie'] < 0 || $row['display_cie'] > 50) {
            $errors['cie'] =
                'CIE must be between 0 and 50.';
        }

        $row['head_errors'] = $errors;
        $row['head_match'] = empty($errors);

        return $row;
    }

    private function calculateLabRow(array $row)
    {
        $row['exact_total'] =
            (float)$row['dpvv'] +
            (float)$row['lab_record'] +
            (float)$row['esle'] +
            (float)$row['lab_attendance'];

        $row['total'] = round($row['exact_total']);
        $row['full_mark'] = 100;

        $errors = [];

        $this->appendRangeError(
            $errors,
            'dpvv',
            'DPVV',
            $row['dpvv'],
            0,
            40
        );
        $this->appendRangeError(
            $errors,
            'lab_record',
            'LR',
            $row['lab_record'],
            0,
            20
        );
        $this->appendRangeError(
            $errors,
            'esle',
            'ESLE',
            $row['esle'],
            0,
            30
        );
        $this->appendRangeError(
            $errors,
            'lab_attendance',
            'AT',
            $row['lab_attendance'],
            0,
            10
        );

        $row['head_errors'] = $errors;
        $row['head_match'] = empty($errors);

        return $row;
    }

    private function calculateInternshipRow(array $row)
    {
        $row['exact_total'] =
            (float)$row['internship_internal'] +
            (float)$row['internship_external'] +
            (float)$row['internship_attendance'] +
            (float)$row['internship_quiz'];

        $row['total'] = round($row['exact_total']);
        $row['full_mark'] = 100;

        $errors = [];

        $this->appendRangeError(
            $errors,
            'internship_internal',
            'INT',
            $row['internship_internal'],
            0,
            55
        );
        $this->appendRangeError(
            $errors,
            'internship_external',
            'EXT',
            $row['internship_external'],
            0,
            25
        );
        $this->appendRangeError(
            $errors,
            'internship_attendance',
            'AT',
            $row['internship_attendance'],
            0,
            10
        );
        $this->appendRangeError(
            $errors,
            'internship_quiz',
            'QZ',
            $row['internship_quiz'],
            0,
            10
        );

        $row['head_errors'] = $errors;
        $row['head_match'] = empty($errors);

        return $row;
    }

    // private function applyVerification(array $row)
    // {
    //     $range = $this->getGradeRange(
    //         (int)$row['full_mark'],
    //         $row['grade']
    //     );

    //     $row['grade_min'] = $range['min'] ?? null;
    //     $row['grade_max'] = $range['max'] ?? null;

    //     $row['adjustment_min'] =
    //         (float)$row['source_exact_total'] - 2;

    //     $row['adjustment_max'] =
    //         (float)$row['source_exact_total'] + 2;

    //     if (
    //         $row['grade_min'] === null ||
    //         $row['grade_max'] === null
    //     ) {
    //         $row['match'] = false;
    //         return $row;
    //     }

    //     $gradeMatch = (
    //         $row['total'] >= $row['grade_min'] &&
    //         $row['total'] <= $row['grade_max']
    //     );

    //     $withinOriginal = (
    //         $row['total'] >= $row['adjustment_min'] &&
    //         $row['total'] <= $row['adjustment_max']
    //     );

    //     $row['match'] = (
    //         $gradeMatch &&
    //         $withinOriginal &&
    //         $row['head_match']
    //     );

    //     return $row;
    // }
    private function applyVerification(array $row)
{
    $range = $this->getGradeRange(
        (int)$row['full_mark'],
        $row['grade']
    );

    $row['grade_min'] = $range['min'] ?? null;
    $row['grade_max'] = $range['max'] ?? null;

    /*
     * ±2 VERIFICATION TEMPORARILY DISABLED
     *
     * Keep these NULL because adjustment range
     * is currently not being checked.
     */
    $row['adjustment_min'] = null;
    $row['adjustment_max'] = null;

    if (
        $row['grade_min'] === null ||
        $row['grade_max'] === null
    ) {
        $row['match'] = false;
        return $row;
    }

    /*
     * Total must still satisfy the published grade.
     */
    $gradeMatch = (
        $row['total'] >= $row['grade_min'] &&
        $row['total'] <= $row['grade_max']
    );

    /*
     * TEMPORARILY SKIP ORIGINAL ±2 CHECK.
     *
     * Match now depends only on:
     * 1. Published grade range
     * 2. Individual component/head limits
     */
    $row['match'] = (
        $gradeMatch &&
        $row['head_match']
    );

    return $row;
}

    /**
     * B.Tech theory uses /200.
     * LAB / Internship use their existing /100 structure.
     */
    private function getGradeRange($fullMark, $grade)
    {
        $grade = strtoupper(trim((string)$grade));

        $ranges = [
            /*
             * B.Tech theory /200 range.
             * Same mapping already used by the existing TR checker.
             */
            200 => [
                'O' => ['min' => 180, 'max' => 200],
                'E' => ['min' => 160, 'max' => 179],
                'A' => ['min' => 140, 'max' => 159],
                'B' => ['min' => 120, 'max' => 139],
                'C' => ['min' => 100, 'max' => 119],
                'D' => ['min' => 80, 'max' => 99],
                'F' => ['min' => 0, 'max' => 79],
            ],
            /*
             * LAB / Internship remain on their native /100 structure.
             */
            100 => [
                'O' => ['min' => 90, 'max' => 100],
                'E' => ['min' => 80, 'max' => 89],
                'A' => ['min' => 70, 'max' => 79],
                'B' => ['min' => 60, 'max' => 69],
                'C' => ['min' => 50, 'max' => 59],
                'D' => ['min' => 35, 'max' => 49],
                'F' => ['min' => 0, 'max' => 39],
            ],
        ];

        return $ranges[$fullMark][$grade] ?? [
            'min' => null,
            'max' => null,
        ];
    }

    /**
     * ------------------------------------------------------------
     * TABULATION_REGISTRAR STORAGE
     * ------------------------------------------------------------
     */
    private function fillCommonSubjectFields(
        TabulationRegistrar $model,
        array $row,
        StuMaster $stuMast,
        StuInfo $stuInf
    ) {
        $model->tr_course_id = $stuMast->stu_master_course_id;
        $model->tr_batch_id = $stuMast->stu_master_batch_id;
        $model->tr_semester = $row['semester'];
        $model->tr_subject_code = $row['subject_code'];
        $model->tr_subject_name = $row['subject_name'];
        $model->tr_subject_type = $row['subject_type'];
        $model->tr_stu_master_id = $stuMast->stu_master_id;
        $model->tr_stu_regd_no = $stuInf->stu_unique_id;
        $model->tr_subject_credit = $row['subject_credit'];
    }

    private function resetComponentFields(TabulationRegistrar $model)
    {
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
    }

    private function fillComponentFields(
        TabulationRegistrar $model,
        array $row
    ) {
        if ($row['display_type'] === 'THEORY') {
            /*
             * Store ALL NORMALIZED B.Tech theory heads individually.
             * Sem 1-3 have already been converted to the /50 and /10
             * scales before reaching this method.
             */
            $model->tr_mid_sem = $row['mid_sem'];
            $model->tr_subject_specific_project = $row['ssp'];
            $model->tr_quiz = $row['quiz'];
            $model->tr_surprise_test = $row['surprise_test'];
            $model->tr_assignment = $row['assignment'];
            $model->tr_attendance = $row['attendance'];

            /*
             * B.Tech theory internal:
             * MSE(/50) + CIE(/50) = /100.
             */
            $model->tr_internal_total = $row['internal_total'];

         if (!empty($row['is_internal_only'])) {
    /*
     * Internal-only paper has no ESE.
     */
    $model->tr_end_sem = null;
} else {
    $model->tr_end_sem =
        round((float)$row['end_sem']);
}
        } elseif ($row['display_type'] === 'T-ESE') {
            /*
             * Only-End-Sem theory:
             * store only ESE. All internal fields remain NULL.
             */
            $model->tr_end_sem = round((float)$row['end_sem']);
        } elseif ($row['display_type'] === 'LAB') {
            $model->tr_dpvv = $row['dpvv'];
            $model->tr_lab_record = $row['lab_record'];
            $model->tr_esle = $row['esle'];
            $model->tr_lab_attendance = $row['lab_attendance'];
        } elseif ($row['display_type'] === 'INTERNSHIP') {
            $model->tr_internship_internal =
                $row['internship_internal'];
            $model->tr_internship_external =
                $row['internship_external'];
            $model->tr_internship_attendance =
                $row['internship_attendance'];
            $model->tr_internship_quiz =
                $row['internship_quiz'];
        }
    }

    private function saveSemesterSummaryRows(
        $studentId,
        StuMaster $stuMast,
        StuInfo $stuInf,
        array $rows,
        array $sgpaVerification,
        $submitType
    ) {
        $sgpaBySemester = [];
        foreach ($sgpaVerification as $row) {
            $sgpaBySemester[(int)$row['semester']] = $row;
        }

        $rowsBySemester = [];
        foreach ($rows as $row) {
    $eodRows = AutonomousMarks::find()->select(['semester','subject_code','eod_mid_sem','eod_cie',])->where(['stu_id' => $stuMast->stu_master_id,])->andWhere(['between', 'semester', 1, 8])->andWhere([
        'or',
        ['IS NOT', 'eod_mid_sem', null],
        ['IS NOT', 'eod_cie', null],
    ])
    ->asArray()
    ->all();

$eodMap = [];

foreach ($eodRows as $eodRow) {

    $key =(int)$eodRow['semester']. '|'. trim((string)$eodRow['subject_code']);
    $eodMap[$key] = $eodRow;
}
            $sem = (int)$row['semester'];

            if (!isset($rowsBySemester[$sem])) {
                $rowsBySemester[$sem] = [];
            }

            $rowsBySemester[$sem][] = $row;
        }

        $cumulativeCredit = 0.0;
        $cumulativeSgpaCredit = 0.0;

        for ($semester = 1; $semester <= 8; $semester++) {
            if (!isset($sgpaBySemester[$semester])) {
                continue;
            }

            $semesterRows = $rowsBySemester[$semester] ?? [];

            $semesterCredit = 0.0;
            $semesterMark = 0;
            $semesterFullMark = 0;

            foreach ($semesterRows as $row) {
                $semesterCredit += (float)$row['subject_credit'];
                $semesterMark += (int)round($row['total']);
                $semesterFullMark += (int)$row['full_mark'];
            }

            $sgpa = (float)$sgpaBySemester[$semester]['tr_sgpa'];

            $cumulativeCredit += $semesterCredit;
            $cumulativeSgpaCredit += ($sgpa * $semesterCredit);

            /*
             * Prefer source CGPA when AutonomousMarks contains it.
             * Otherwise calculate cumulative weighted SGPA.
             */
            $sourceCgpa =
                $sgpaBySemester[$semester]['source_cgpa'];

            if ($sourceCgpa !== null) {
                $cgpa = round((float)$sourceCgpa, 4);
            } else {
                $cgpa = ($cumulativeCredit > 0)
                    ? round(
                        $cumulativeSgpaCredit / $cumulativeCredit,
                        4
                    )
                    : null;
            }

            $model = TabulationRegistrar::find()
                ->where([
                    'tr_stu_master_id' => (int)$studentId,
                    'tr_semester' => $semester,
                    'tr_subject_code' => 'SGPA',
                ])
                ->one();

            if (!$model) {
                $model = new TabulationRegistrar();
                $model->tr_created_by = Yii::$app->user->id;
                $model->tr_created_at = date('Y-m-d H:i:s');
            }

            $model->tr_course_id = $stuMast->stu_master_course_id;
            $model->tr_batch_id = $stuMast->stu_master_batch_id;
            $model->tr_semester = $semester;
            $model->tr_subject_code = 'SGPA';
            $model->tr_subject_name = 'SGPA / CGPA';
            $model->tr_subject_type = 'SGPA';
            $model->tr_stu_master_id = $stuMast->stu_master_id;
            $model->tr_stu_regd_no = $stuInf->stu_unique_id;
            $model->tr_subject_credit = 0;

            $this->resetComponentFields($model);

            $model->tr_total_mark_exact = null;
            $model->tr_total_mark = null;
            $model->tr_full_mark = null;
            $model->tr_grade = null;
            $model->tr_grade_point = null;
            $model->tr_credit_point = null;
            $model->tr_grade_min_mark = null;
            $model->tr_grade_max_mark = null;
            $model->tr_grade_match = null;
            $model->tr_adjustment = null;
            $model->tr_adjusted_total_mark = null;
            $model->tr_adjustment_reason = null;
            $model->tr_adjusted_by = null;
            $model->tr_adjusted_at = null;

            $model->tr_sgpa = round($sgpa, 4);
            $model->tr_cgpa = $cgpa;
            $model->tr_semester_total_credit =
                round($semesterCredit, 2);
            $model->tr_semester_total_mark = $semesterMark;
            $model->tr_semester_full_mark = $semesterFullMark;

            $this->applySubmissionState($model, $submitType);

            $model->tr_is_status = 0;
            $model->tr_updated_by = Yii::$app->user->id;
            $model->tr_updated_at = date('Y-m-d H:i:s');

            if (!$model->save(false)) {
                throw new \RuntimeException(
                    'Unable to save Semester ' .
                    $semester .
                    ' SGPA/CGPA summary.'
                );
            }
        }
    }

    private function applySubmissionState(
        TabulationRegistrar $model,
        $submitType
    ) {
        if ($submitType === 'draft') {
            $model->tr_is_draft = 1;
            $model->tr_is_final = 0;
            $model->tr_is_locked = 0;
            $model->tr_finalized_by = null;
            $model->tr_finalized_at = null;
            $model->tr_locked_by = null;
            $model->tr_locked_at = null;
        } else {
            $model->tr_is_draft = 0;
            $model->tr_is_final = 1;
            $model->tr_is_locked = 1;
            $model->tr_finalized_by = Yii::$app->user->id;
            $model->tr_finalized_at = date('Y-m-d H:i:s');
            $model->tr_locked_by = Yii::$app->user->id;
            $model->tr_locked_at = date('Y-m-d H:i:s');
        }
    }

    /**
     * ------------------------------------------------------------
     * SMALL HELPERS
     * ------------------------------------------------------------
     */
    /**
     * B.Tech Batch 58 Internship / Project papers.
     *
     * Existing B.Tech TR source currently defines these in Semester VIII.
     */
    /**
     * B.Tech Batch 58 Internship / Project papers.
     *
     * IMPORTANT:
     * Internship detection is ONLY by exact subject code.
     * No subject-name check, LIKE, prefix/suffix, PS/PJ pattern,
     * or internal/external-column detection is used.
     */
    private function isBtechInternshipPaper($subjectCode)
    {
        $internshipPaperCodes = [
           
        ];

        $subjectCode = trim((string)$subjectCode);

        return in_array(
            $subjectCode,
            $internshipPaperCodes,
            true
        );
    }
/**
 * Safely distribute an EOD CIE total into the existing
 * B.Tech CIE component heads.
 *
 * It first keeps as much of the existing breakup as possible.
 * Then it increases/decreases values until their exact sum
 * equals the EOD CIE.
 *
 * No component can exceed its permitted maximum.
 */
private function distributeEodCie(
    $eodCie,
    $semester,
    array $current
) {
    $semester = (int)$semester;

    /*
     * EOD CIE is displayed/stored using integer marks
     * in this checker.
     */
    $target = (int)round((float)$eodCie);

    if ($target < 0) {
        $target = 0;
    }

    if ($target > 50) {
        $target = 50;
    }

    /*
     * ============================================================
     * COMPONENT MAXIMUMS
     * ============================================================
     */
    if ($semester <= 3) {

        // CIE = 10 + 10 + 10 + 10 + 10 = 50
        $max = [
            'ssp' => 10,
            'quiz' => 10,
            'surprise_test' => 10,
            'assignment' => 10,
            'attendance' => 10,
        ];

    } else {

        // CIE = 15 + 10 + 10 + 15 = 50
        // Surprise Test is not applicable.
        $max = [
            'ssp' => 15,
            'quiz' => 10,
            'surprise_test' => 0,
            'assignment' => 10,
            'attendance' => 15,
        ];
    }

    /*
     * ============================================================
     * START FROM EXISTING COMPONENT BREAKUP
     * ============================================================
     *
     * This avoids unnecessarily changing the original component
     * distribution.
     */
    $result = [];

    foreach ($max as $field => $fieldMax) {

        $value = isset($current[$field]) && is_numeric($current[$field])
            ? (int)round((float)$current[$field])
            : 0;

        if ($value < 0) {
            $value = 0;
        }

        if ($value > $fieldMax) {
            $value = $fieldMax;
        }

        $result[$field] = $value;
    }

    $currentTotal = array_sum($result);

    /*
     * ============================================================
     * EOD CIE IS HIGHER THAN CURRENT BREAKUP
     * ============================================================
     *
     * Increase heads one-by-one without crossing their maximums.
     */
    if ($currentTotal < $target) {

        $remaining = $target - $currentTotal;

        while ($remaining > 0) {

            $changed = false;

            foreach ($max as $field => $fieldMax) {

                if ($result[$field] < $fieldMax) {

                    $result[$field]++;
                    $remaining--;
                    $changed = true;

                    if ($remaining <= 0) {
                        break;
                    }
                }
            }

            /*
             * Safety protection against infinite loop.
             */
            if (!$changed) {
                break;
            }
        }
    }

    /*
     * ============================================================
     * EOD CIE IS LOWER THAN CURRENT BREAKUP
     * ============================================================
     *
     * Reduce heads carefully until exact EOD CIE is reached.
     */
    elseif ($currentTotal > $target) {

        $remove = $currentTotal - $target;

        /*
         * Reduce from the later heads first so MSE/SSP/QZ structure
         * is disturbed as little as possible.
         */
        $reverseFields = array_reverse(array_keys($max));

        while ($remove > 0) {

            $changed = false;

            foreach ($reverseFields as $field) {

                if ($result[$field] > 0) {

                    $result[$field]--;
                    $remove--;
                    $changed = true;

                    if ($remove <= 0) {
                        break;
                    }
                }
            }

            if (!$changed) {
                break;
            }
        }
    }

    /*
     * Sem 4-8 never use ST.
     */
    if ($semester >= 4) {
        $result['surprise_test'] = 0;
    }

    return $result;
}
    private function numericAttribute($model, array $names)
    {
        foreach ($names as $name) {
            if (
                method_exists($model, 'hasAttribute') &&
                $model->hasAttribute($name)
            ) {
                $value = $model->getAttribute($name);

                if ($value !== null && is_numeric($value)) {
                    return (float)$value;
                }
            }
        }

        return null;
    }

    private function num($value)
    {
        return ($value !== null && is_numeric($value))
            ? (float)$value
            : null;
    }

    private function postNumber($name)
    {
        $value = Yii::$app->request->post($name);

        if ($value === null || $value === '' || !is_numeric($value)) {
            throw new BadRequestHttpException(
                strtoupper($name) . ' is required.'
            );
        }

        return (float)$value;
    }

    private function validateRange(
        $value,
        $min,
        $max,
        $label
    ) {
        if ($value < $min || $value > $max) {
            throw new BadRequestHttpException(
                $label .
                ' must be between ' .
                $min .
                ' and ' .
                $max .
                '.'
            );
        }
    }

    private function appendRangeError(
        array &$errors,
        $key,
        $label,
        $value,
        $min,
        $max
    ) {
        if (
            !is_numeric($value) ||
            $value < $min ||
            $value > $max
        ) {
            $errors[$key] =
                $label .
                ' must be between ' .
                $min .
                ' and ' .
                $max;
        }
    }
    public function actionGenerateBtechBatch58TabulationPdf($studentId)
{
    $studentId = (int)$studentId;

    $stuMast = StuMaster::findOne($studentId);

    $stuInf = StuInfo::findOne([
        'stu_info_stu_master_id' => $studentId
    ]);

    if (!$stuMast || !$stuInf) {
        throw new \yii\web\NotFoundHttpException(
            'Student record not found.'
        );
    }

    return $this->generateBtechBatch58TabulationPdf(
        $studentId,
        $stuMast,
        $stuInf
    );
}
    private function generateBtechBatch58TabulationPdf(int $studentId,$stuMast,$stuInf) {
  
    if ($stuMast === null) {
        throw new \yii\web\NotFoundHttpException('Student master record not found.');
    }

    if ($stuInf === null) {
        throw new \yii\web\NotFoundHttpException('Student information record not found.');
    }

    if ((int) $stuMast->stu_master_course_id !== 1 ||(int) $stuMast->stu_master_batch_id !== 58) {throw new \yii\web\BadRequestHttpException('This tabulation function is only available for BTech Batch 58.');}

    $batch = Batches::findOne($stuMast->stu_master_batch_id);
if ($batch === null) {throw new \yii\web\NotFoundHttpException('Batch record not found.');}

    $course = Courses::findOne($stuMast->stu_master_course_id);

    if ($course === null) {throw new \yii\web\NotFoundHttpException('Course record not found.');}

    $branch = SectionMaster::findOne($stuMast->stu_master_branch_id);

    $numericValue = static function ($value): float {return is_numeric($value)? (float) $value: 0;};

    $displayMark = static function ($value): string {
        if ($value === null ||$value === '' ||!is_numeric($value)) {return '-';}
        $number = (float) $value;
        if (floor($number) == $number) {return (string) (int) $number;}

return rtrim(rtrim(number_format($number, 2, '.', ''),'0'),'.');};

    $escape = static function ($value): string {return htmlspecialchars((string) $value,ENT_QUOTES,'UTF-8');};

    $getAttribute = static function ($model,string $attribute) {
        if ($model !== null &&method_exists($model, 'hasAttribute') &&$model->hasAttribute($attribute)) {return $model->getAttribute($attribute);}
        return null;
    };

    $getSubjectName = static function ($subject): string {
        if (method_exists($subject, 'hasAttribute') &&$subject->hasAttribute('sub_name') && trim((string) $subject->getAttribute('sub_name')) !== '') {
            return trim((string) $subject->getAttribute('sub_name'));}

        $universitySubject = UniversitySubjects::find()->where(['subject_code' => trim((string) $subject->subject_code)])->one();

        if ($universitySubject !== null &&trim((string) $universitySubject->subject_name) !== '') {return trim((string) $universitySubject->subject_name);}

        return trim((string) $subject->subject_code) !== ''? trim((string) $subject->subject_code): '-';};

    /*
    |--------------------------------------------------------------------------
    | REPORT DETAILS
    |--------------------------------------------------------------------------
    */

    $courseName = strtoupper(trim((string) $course->course_name));
    $branchName = $branch !== null ? trim((string) $branch->section_master_name): '-';
    $collegeName = Yii::$app->request->post('instname','GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR');
    $passingStartYear = date('Y',strtotime($batch->end_date . ' -1 year'));
    $passingEndYear = date('Y',strtotime($batch->end_date));
    $studentName = trim(strtoupper(trim((string) $stuInf->stu_first_name) . ' ' .trim((string) $stuInf->stu_middle_name) . ' ' .trim((string) $stuInf->stu_last_name)));

    $title =$stuInf->stu_unique_id . '_' .$stuInf->stu_first_name . '_' .$stuInf->stu_middle_name . '_' .$stuInf->stu_last_name;
    $title = preg_replace('/[^A-Za-z0-9_-]/','_',$title);

    $imgSrc = 'gift-college-logo.png';
    $imgSrcOpacity = 'output-opacity.png';

   
 /*
    |--------------------------------------------------------------------------
    | TABULATION_REGISTRAR DATA - KEEP EXISTING PDF FORMAT
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | This PDF reads verified marks only from tabulation_registrar.
    |
    | After B.Tech mark verification is finalized, all component marks,
    | totals, grades, SGPA and CGPA are taken directly from
    | tabulation_registrar.
    |
    | The HTML/PDF format below remains unchanged.
    |
    */

    $semesterRoman = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
    ];

    /*
     * Internship / Project detection is ONLY by exact subject code.
     * No LIKE, no regex, no subject-name matching.
     */
    $internshipPaperCodes = [
      
    ];

    /*
     * PDF should be generated only from finalized/locked B.Tech TR data.
     */
    $hasFinalTr = TabulationRegistrar::find()
        ->where([
            'tr_stu_master_id' => $studentId,
            'tr_course_id' => 1,
            'tr_batch_id' => 58,
            'tr_is_status' => 0,
            'tr_is_final' => 1,
            'tr_is_locked' => 1,
        ])
        ->exists();

    if (!$hasFinalTr) {
        throw new \yii\web\BadRequestHttpException(
            'B.Tech TR must be finalized before generating the Tabulation Register.'
        );
    }

    /*
     * Fetch all CURRENT ACTIVE finalized rows once.
     *
     * Subject rows and SGPA summary rows are both included.
     */
    $trRows = TabulationRegistrar::find()
        ->where([
            'tr_stu_master_id' => $studentId,
            'tr_course_id' => 1,
            'tr_batch_id' => 58,
            'tr_is_status' => 0,
            'tr_is_final' => 1,
            'tr_is_locked' => 1,
        ])
        ->andWhere(['between', 'tr_semester', 1, 8])
        ->orderBy([
            'tr_semester' => SORT_ASC,
            'tr_subject_code' => SORT_ASC,
        ])
        ->all();

    if (empty($trRows)) {
        throw new \yii\web\BadRequestHttpException(
            'No finalized B.Tech Tabulation Register data found.'
        );
    }

    /*
     * Group stored rows semester-wise.
     */
    $subjectRowsBySemester = [];
    $summaryRowsBySemester = [];

    for ($semester = 1; $semester <= 8; $semester++) {
        $subjectRowsBySemester[$semester] = [];
        $summaryRowsBySemester[$semester] = null;
    }

    foreach ($trRows as $trRow) {

        $semester = (int)$trRow->tr_semester;

        if ($semester < 1 || $semester > 8) {
            continue;
        }

        $subjectCode = trim((string)$trRow->tr_subject_code);
        $subjectType = strtoupper(trim((string)$trRow->tr_subject_type));

        /*
         * Separate semester summary row.
         */
        if (
            $subjectType === 'SGPA' ||
            strtoupper($subjectCode) === 'SGPA'
        ) {
            $summaryRowsBySemester[$semester] = $trRow;
            continue;
        }

        $subjectRowsBySemester[$semester][] = $trRow;
    }

    $semesterData = [];

    /*
     * Build the SAME arrays expected by the existing PDF HTML.
     */
    for ($semester = 1; $semester <= 8; $semester++) {

        $normalTheoryRows = [];
        $endSemOnlyRows = [];
        $laboratoryRows = [];
        $internshipRows = [];

        $serialNumber = 0;

        foreach ($subjectRowsBySemester[$semester] as $trRow) {

            $serialNumber++;

            $subjectCode = trim((string)$trRow->tr_subject_code);
            $subjectName = trim((string)$trRow->tr_subject_name);
            $subjectType = strtoupper(
                trim((string)$trRow->tr_subject_type)
            );

            $subjectCredit = is_numeric($trRow->tr_subject_credit)
                ? (float)$trRow->tr_subject_credit
                : 0;

            $grade = trim((string)$trRow->tr_grade);

            $storedTotal = is_numeric($trRow->tr_total_mark)
                ? (int)round((float)$trRow->tr_total_mark)
                : 0;

            $storedFullMark = is_numeric($trRow->tr_full_mark)
                ? (int)round((float)$trRow->tr_full_mark)
                : 0;

            /*
             * ============================================================
             * THEORY
             * ============================================================
             */
            if ($subjectType === 'T') {

                $mse = is_numeric($trRow->tr_mid_sem)
                    ? (int)round((float)$trRow->tr_mid_sem)
                    : null;

                $internalTotal = is_numeric($trRow->tr_internal_total)
                    ? (int)round((float)$trRow->tr_internal_total)
                    : null;

                $ese = is_numeric($trRow->tr_end_sem)
                    ? (int)round((float)$trRow->tr_end_sem)
                    : null;

                /*
                 * Only-End-Sem papers are stored with:
                 *   tr_mid_sem       = NULL
                 *   tr_internal_total = NULL
                 *   tr_end_sem        = ESE
                 *   tr_full_mark      = 100
                 */
                $isOnlyEndSemPaper = (
                    $storedFullMark === 100 &&
                    $mse === null &&
                    $internalTotal === null &&
                    $ese !== null
                );

                if ($isOnlyEndSemPaper) {

                    $endSemOnlyRows[] = [
                        'sl' => $serialNumber,
                        'subject_name' => $subjectName,
                        'subject_code' => $subjectCode,
                        'credit' => $subjectCredit,
                        'type' => 'T',
                        'mse' => null,
                        'cie' => null,
                        'internal_total' => null,
                        'ese' => $ese,
                        'total' => $storedTotal,
                        'maximum' => 100,
                        'grade' => $grade,
                    ];

                } else {

                    /*
                     * CIE is obtained from the STORED internal total:
                     *
                     * Internal Total = MSE + CIE
                     *
                     * This avoids recalculating the verified CIE again.
                     */
                    if (
                        $internalTotal !== null &&
                        $mse !== null
                    ) {
                        $cie = $internalTotal - $mse;
                    } else {
                        $cie = null;
                    }

                    $normalTheoryRows[] = [
                        'sl' => $serialNumber,
                        'subject_name' => $subjectName,
                        'subject_code' => $subjectCode,
                        'credit' => $subjectCredit,
                        'type' => 'T',
                        'mse' => $mse,
                        'cie' => $cie,
                        'internal_total' => $internalTotal,
                        'ese' => $ese,
                        'total' => $storedTotal,
                        'maximum' => $storedFullMark > 0
                            ? $storedFullMark
                            : 200,
                        'grade' => $grade,
                    ];
                }

                continue;
            }

            /*
             * ============================================================
             * INTERNSHIP / PROJECT
             * ============================================================
             *
             * Exact subject-code match only.
             */
            if (
                in_array(
                    $subjectCode,
                    $internshipPaperCodes,
                    true
                )
            ) {

                $internal = is_numeric(
                    $trRow->tr_internship_internal
                )
                    ? (int)round(
                        (float)$trRow->tr_internship_internal
                    )
                    : 0;

                $external = is_numeric(
                    $trRow->tr_internship_external
                )
                    ? (int)round(
                        (float)$trRow->tr_internship_external
                    )
                    : 0;

                $attendance = is_numeric(
                    $trRow->tr_internship_attendance
                )
                    ? (int)round(
                        (float)$trRow->tr_internship_attendance
                    )
                    : 0;

                $quiz = is_numeric(
                    $trRow->tr_internship_quiz
                )
                    ? (int)round(
                        (float)$trRow->tr_internship_quiz
                    )
                    : 0;

                $internshipRows[] = [
                    'sl' => $serialNumber,
                    'subject_name' => $subjectName,
                    'subject_code' => $subjectCode,
                    'credit' => $subjectCredit,
                    'type' => 'P',
                    'internal' => $internal,
                    'external' => $external,
                    'attendance' => $attendance,
                    'quiz' => $quiz,
                    'total' => $storedTotal,
                    'maximum' => $storedFullMark > 0
                        ? $storedFullMark
                        : 100,
                    'grade' => $grade,
                ];

                continue;
            }

            /*
             * ============================================================
             * NORMAL LAB
             * ============================================================
             */
            if ($subjectType === 'L') {

                $dpvv = is_numeric($trRow->tr_dpvv)
                    ? (int)round((float)$trRow->tr_dpvv)
                    : 0;

                $labRecord = is_numeric($trRow->tr_lab_record)
                    ? (int)round((float)$trRow->tr_lab_record)
                    : 0;

                $esle = is_numeric($trRow->tr_esle)
                    ? (int)round((float)$trRow->tr_esle)
                    : 0;

                $attendance = is_numeric(
                    $trRow->tr_lab_attendance
                )
                    ? (int)round(
                        (float)$trRow->tr_lab_attendance
                    )
                    : 0;

                $laboratoryRows[] = [
                    'sl' => $serialNumber,
                    'subject_name' => $subjectName,
                    'subject_code' => $subjectCode,
                    'credit' => $subjectCredit,
                    'type' => 'P',
                    'dpvv' => $dpvv,
                    'lr' => $labRecord,
                    'esle' => $esle,
                    'attendance' => $attendance,
                    'total' => $storedTotal,
                    'maximum' => $storedFullMark > 0
                        ? $storedFullMark
                        : 100,
                    'grade' => $grade,
                ];

                continue;
            }
        }

        /*
         * ================================================================
         * SEMESTER SUMMARY
         * ================================================================
         *
         * Read the SGPA / CGPA / semester totals directly from the
         * tabulation_registrar summary row created during final submission.
         */
         $displaySerial = 1;

foreach ($normalTheoryRows as &$item) {
    $item['sl'] = $displaySerial++;
}
unset($item);

foreach ($endSemOnlyRows as &$item) {
    $item['sl'] = $displaySerial++;
}
unset($item);

foreach ($laboratoryRows as &$item) {
    $item['sl'] = $displaySerial++;
}
unset($item);

foreach ($internshipRows as &$item) {
    $item['sl'] = $displaySerial++;
}
unset($item);
        $summaryRow = $summaryRowsBySemester[$semester];

        $semesterCredit = (
            $summaryRow &&
            is_numeric($summaryRow->tr_semester_total_credit)
        )
            ? (float)$summaryRow->tr_semester_total_credit
            : 0;

        $sgpa = (
            $summaryRow &&
            is_numeric($summaryRow->tr_sgpa)
        )
            ? (float)$summaryRow->tr_sgpa
            : 0;

        $cgpa = (
            $summaryRow &&
            is_numeric($summaryRow->tr_cgpa)
        )
            ? (float)$summaryRow->tr_cgpa
            : 0;

        $semesterMarks = (
            $summaryRow &&
            is_numeric($summaryRow->tr_semester_total_mark)
        )
            ? (int)round(
                (float)$summaryRow->tr_semester_total_mark
            )
            : 0;

        $semesterFullMarks = (
            $summaryRow &&
            is_numeric($summaryRow->tr_semester_full_mark)
        )
            ? (int)round(
                (float)$summaryRow->tr_semester_full_mark
            )
            : 0;

        /*
         * Fallback only for old stored rows where summary totals
         * may not yet be populated.
         *
         * This does not recalculate subject marks. It only sums the
         * already stored final subject totals.
         */
        if ($semesterCredit == 0) {
            foreach ($subjectRowsBySemester[$semester] as $trRow) {
                if (is_numeric($trRow->tr_subject_credit)) {
                    $semesterCredit +=
                        (float)$trRow->tr_subject_credit;
                }
            }
        }

        if (
            $semesterMarks == 0 &&
            !empty($subjectRowsBySemester[$semester])
        ) {
            foreach ($subjectRowsBySemester[$semester] as $trRow) {
                if (is_numeric($trRow->tr_total_mark)) {
                    $semesterMarks +=
                        (int)round((float)$trRow->tr_total_mark);
                }
            }
        }

        if (
            $semesterFullMarks == 0 &&
            !empty($subjectRowsBySemester[$semester])
        ) {
            foreach ($subjectRowsBySemester[$semester] as $trRow) {
                if (is_numeric($trRow->tr_full_mark)) {
                    $semesterFullMarks +=
                        (int)round((float)$trRow->tr_full_mark);
                }
            }
        }

        $semesterData[$semester] = [
            'roman' => $semesterRoman[$semester] ?? (string)$semester,
            'normal_theory' => $normalTheoryRows,
            'end_sem_only' => $endSemOnlyRows,
            'laboratory' => $laboratoryRows,
            'internship' => $internshipRows,
            'total_credit' => $semesterCredit,
            'sgpa' => $sgpa,
            'cgpa' => $cgpa,
            'marks_secured' => $semesterMarks,
            'full_marks' => $semesterFullMarks,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | BUILD ONE COMPLETE SEMESTER BLOCK
    |--------------------------------------------------------------------------
    |
    | This closure is also inside this same function.
    |
    */

    $buildSemesterBlock = function (
        int $semester,
        array $semesterInfo
    ) use (
        $displayMark,
        $escape
    ): string {
        $normalTheoryRows =
            $semesterInfo['normal_theory'] ?? [];

        $endSemOnlyRows =
            $semesterInfo['end_sem_only'] ?? [];

        $laboratoryRows =
            $semesterInfo['laboratory'] ?? [];

        $internshipRows =
            $semesterInfo['internship'] ?? [];

        $semesterRoman =
            $semesterInfo['roman'] ?? (string) $semester;

        $hasAnyRecord =
            !empty($normalTheoryRows) ||
            !empty($endSemOnlyRows) ||
            !empty($laboratoryRows) ||
            !empty($internshipRows);

        /*
        |--------------------------------------------------------------------------
        | MCA/MBA STYLE COMMON SEMESTER TABLE
        |--------------------------------------------------------------------------
        |
        | One common heading is printed for the complete semester.
        | Separate THEORY SUBJECTS / LABORATORY SUBJECTS title rows are not used.
        | Only the required component heading is inserted before laboratory or
        | internship rows, exactly like the MCA/MBA structure.
        |
        */

        $blockHtml = '
<div class="semester-block semester-block-' .
    $semester .
'">

    <div class="semester-title">
        Semester - ' .
        $escape($semesterRoman) .
    '</div>

    <table class="semester-table">

        <colgroup>
                    <col style="width:4%;">
                    <col style="width:24%;">
                    <col style="width:15%;">
                    <col style="width:4%;">
                    <col style="width:4%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                    <col style="width:6%;">
                </colgroup>

              

';

        if ($semester == 1) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 2) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 3) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 4) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 5) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 6) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 7) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>
            MSE<br>(50)
        </th>

        <th colspan="4">
            CIE<br>(50)
        </th>

        <th>
            TO<br>(100)
        </th>
    </tr>
            ';
        }

        else if ($semester == 8) {
            $blockHtml .= '
    <tr class="main-heading">
        <th rowspan="2">Sr.<br>No.</th>
        <th rowspan="2">Subject</th>
        <th rowspan="2">Subject Code</th>
        <th rowspan="2">CR</th>
        <th rowspan="2">T/P</th>

        <th colspan="6">
            Assessment Parameters
        </th>

        <th rowspan="2">
            ESE<br>(100)
        </th>

        <th rowspan="2">TO</th>
        <th rowspan="2">TM</th>
        <th rowspan="2">GRADE</th>
    </tr>

    <tr class="sub-heading theory-heading">
        <th>MSE<br>(50)</th>
        <th colspan="4">CIE<br>(50)</th>
        <th>TO<br>(100)</th>
    </tr>
            ';
        }

        /*
        |--------------------------------------------------------------------------
        | NORMAL THEORY ROWS
        |--------------------------------------------------------------------------
        */

        foreach ($normalTheoryRows as $row) {
            $blockHtml .= '
            <tr>
                <td>' .
                    $displayMark($row['sl'] ?? null) .
                '</td>

                <td class="subject-name">' .
                    $escape($row['subject_name'] ?? '-') .
                '</td>

                <td>' .
                    $escape($row['subject_code'] ?? '-') .
                '</td>

                <td>' .
                    $displayMark($row['credit'] ?? null) .
                '</td>

                <td>T</td>

                <td>' .
                    $displayMark($row['mse'] ?? null) .
                '</td>

                <td colspan="4">' .
                    $displayMark($row['cie'] ?? null) .
                '</td>

                <td>' .
                    $displayMark(
                        $row['internal_total'] ?? null
                    ) .
                '</td>

                <td>' .
                    $displayMark($row['ese'] ?? null) .
                '</td>

                <td>' .
                    $displayMark($row['total'] ?? null) .
                '</td>

                <td>' .
                    $displayMark($row['maximum'] ?? null) .
                '</td>

                <td>' .
                    $escape($row['grade'] ?? '-') .
                '</td>
            </tr>';
        }

        /*
        |--------------------------------------------------------------------------
        | END-SEMESTER-ONLY THEORY ROWS
        |--------------------------------------------------------------------------
        |
        | No separate heading is printed.
        | Internal columns display dash, ESE is shown and TM remains 100.
        |
        */

        foreach ($endSemOnlyRows as $row) {
            $blockHtml .= '
            <tr>
                <td>' .
                    $displayMark($row['sl'] ?? null) .
                '</td>

                <td class="subject-name">' .
                    $escape($row['subject_name'] ?? '-') .
                '</td>

                <td>' .
                    $escape($row['subject_code'] ?? '-') .
                '</td>

                <td>' .
                    $displayMark($row['credit'] ?? null) .
                '</td>

                <td>T</td>

                <td>-</td>
                <td colspan="4">-</td>
                <td>-</td>

                <td>' .
                    $displayMark($row['ese'] ?? null) .
                '</td>

                <td>' .
                    $displayMark($row['total'] ?? null) .
                '</td>

                <td>100</td>

                <td>' .
                    $escape($row['grade'] ?? '-') .
                '</td>
            </tr>';
        }

        /*
        |--------------------------------------------------------------------------
        | NORMAL LABORATORY ROWS
        |--------------------------------------------------------------------------
        |
        | Print the laboratory component heading only when laboratory rows exist.
        |
        */

        if (!empty($laboratoryRows)) {
            $blockHtml .= '
            <tr class="component-heading lab-heading">
                <th colspan="5"></th>

                <th>
                    DPVV<br>(40)
                </th>

                <th>
                    LR<br>(20)
                </th>

                <th>
                    ESLE<br>(30)
                </th>

                <th>
    AT<br>(10)
</th>

<th colspan="3">
    TO<br>(100)
</th>

<th>TO</th>
<th>TM</th>
<th>GRADE</th>
            </tr>';

            foreach ($laboratoryRows as $row) {
                $blockHtml .= '
                <tr>
                    <td>' .
                        $displayMark($row['sl'] ?? null) .
                    '</td>

                    <td class="subject-name">' .
                        $escape($row['subject_name'] ?? '-') .
                    '</td>

                    <td>' .
                        $escape($row['subject_code'] ?? '-') .
                    '</td>

                    <td>' .
                        $displayMark($row['credit'] ?? null) .
                    '</td>

                    <td>P</td>

                    <td>' .
                        $displayMark($row['dpvv'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['lr'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['esle'] ?? null) .
                    '</td>

<td>' .
    $displayMark($row['attendance'] ?? null) .
'</td>

<td colspan="3">' .
    $displayMark($row['total'] ?? null) .
'</td>

<td>' .
    $displayMark($row['total'] ?? null) .
'</td>

                    <td>100</td>

                    <td>' .
                        $escape($row['grade'] ?? '-') .
                    '</td>
                </tr>';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | INTERNSHIP / PROJECT ROWS
        |--------------------------------------------------------------------------
        |
        | Print the internship component heading only when internship rows exist.
        |
        */

        if (!empty($internshipRows)) {
            $blockHtml .= '
            <tr class="component-heading internship-heading">
                <th colspan="5"></th>

                <th>
                    INT<br>(55)
                </th>

                <th>
                    EXT<br>(25)
                </th>

                <th>
                    AT<br>(10)
                </th>

                <th>
                    QZ<br>(10)
                </th>

                <th>-</th>

                <th>
                    TO<br>(100)
                </th>

                <th>-</th>
                <th>TO</th>
                <th>TM</th>
                <th>GRADE</th>
            </tr>';

            foreach ($internshipRows as $row) {
                $blockHtml .= '
                <tr>
                    <td>' .
                        $displayMark($row['sl'] ?? null) .
                    '</td>

                    <td class="subject-name">' .
                        $escape($row['subject_name'] ?? '-') .
                    '</td>

                    <td>' .
                        $escape($row['subject_code'] ?? '-') .
                    '</td>

                    <td>' .
                        $displayMark($row['credit'] ?? null) .
                    '</td>

                    <td>P</td>

                    <td>' .
                        $displayMark($row['internal'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['external'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['attendance'] ?? null) .
                    '</td>

                    <td>' .
                        $displayMark($row['quiz'] ?? null) .
                    '</td>

                    <td>-</td>

                    <td>' .
                        $displayMark($row['total'] ?? null) .
                    '</td>

                    <td>-</td>

                    <td>' .
                        $displayMark($row['total'] ?? null) .
                    '</td>

                    <td>100</td>

                    <td>' .
                        $escape($row['grade'] ?? '-') .
                    '</td>
                </tr>';
            }
        }

        if (!$hasAnyRecord) {
            $blockHtml .= '
            <tr>
                <td colspan="15"
                    class="no-record">
                    No records
                </td>
            </tr>';
        }

        $blockHtml .= '
            <tr class="semester-total">
                <th colspan="3">
                    Total Credit: ' .
                    $displayMark(
                        $semesterInfo['total_credit'] ?? 0
                    ) .
                '</th>

                <th colspan="3">
                    SGPA: ' .
                    $displayMark(
                        $semesterInfo['sgpa'] ?? 0
                    ) .
                '</th>

                <th colspan="3">
                    CGPA: ' .
                    $displayMark(
                        $semesterInfo['cgpa'] ?? 0
                    ) .
                '</th>

                <th colspan="3">
                    Total: ' .
                    $displayMark(
                        $semesterInfo['marks_secured'] ?? 0
                    ) .
                '</th>

                <th colspan="3">' .
                    $displayMark(
                        $semesterInfo['full_marks'] ?? 0
                    ) .
                '</th>
            </tr>

            </table>

        </div>';

        return $blockHtml;
    };

    /*
    |--------------------------------------------------------------------------
    | MAIN HTML
    |--------------------------------------------------------------------------
    */

    $html = '
    <style>
        @page {
            size: A3 portrait;
            margin: 7mm 3mm 2mm 7mm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            color: #000;
        }

        .tabulation-wrapper {
            width: 100%;
        }

      .main-header {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1mm;
}

.main-header td {
    border: none;
    vertical-align: middle;
    padding: 0;
}

.college-logo {
    width: 10%;
    text-align: center;
}

.college-heading {
    width: 90%;
    text-align: center;
}

.college-heading h1 {
    margin: 0;
    padding: 0;
    font-size: 11px;
    line-height: 1;
    white-space: nowrap;
}

.college-heading p {
    margin: 0.3mm 0 0;
    padding: 0;
    font-size: 6.5px;
    line-height: 1;
}

.report-title {
    margin-top: 0.7mm !important;
    font-size: 7.5px !important;
    line-height: 1 !important;
    font-weight: bold;
}


        .student-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2mm;
        }

        .student-info td {
            border: none;
            padding: 0.5mm 0.7mm;
            font-size: 8px;
            text-align: left;
        }

        .student-label {
            width: 18%;
            font-weight: bold;
        }

        /*
         * Two-sided layout:
         *
         * Semester I    | Semester II
         * Semester III  | Semester IV
         * Semester V    | Semester VI
         * Semester VII  | Semester VIII
         */
        .semester-pair {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            table-layout: fixed;
            margin: 0 0 2mm 0;
        }

        .semester-pair > tbody > tr > td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .semester-left,
        .semester-right {
            width: 49.5%;
            vertical-align: top;
        }

        .semester-gap {
            width: 2mm;
            min-width: 2mm;
            max-width: 2mm;
            background: #fff;
            border: none;
        }

        /*
         * Every semester is an independent block.
         */
        .semester-block {
            width: 100%;
            margin: 0;
            padding: 0;
            border: none;
        }

        .semester-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin: 0;
            padding: 0;
        }

.semester-table th,
.semester-table td {
    border: 0.18mm solid #000;
    padding: 0.50mm 0.35mm;
    font-size: 5.9px;
    line-height: 1.10;
    text-align: center;
    vertical-align: middle;
}
.semester-title {
    font-size: 8.5px;
    font-weight: bold;
    text-align: left;
    margin: 0 0 0.8mm 0;
    padding: 0;
    border: none;
}

        .block-heading th {
            font-size: 5.8px;
            font-weight: bold;
            text-align: center;
            padding: 0.5mm 0.35mm;
            background: #f2f2f2;
        }

.main-heading th,
.sub-heading th,
.component-heading th {
    font-size: 5.6px;
    font-weight: bold;
    padding: 0.50mm 0.35mm;
}
        .component-heading th {
            background: #f7f7f7;
        }

       .semester-table td.subject-name {
    text-align: left !important;
    padding-left: 1mm !important;
}

        .no-record {
            height: 7mm;
            font-size: 6px !important;
        }

        .semester-total th {
            font-size: 5.6px;
            padding: 0.45mm 0.25mm;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3mm;
        }

       .signature-table td {
    width: 50%;
    border: none;
    font-size: 8px;
    font-weight: bold;
    padding-top: 5mm;
}

.signature-left {
    text-align: left;
    padding-left: 8mm;
}

.signature-right {
    text-align: right;
    padding-right: 8mm;
}

        .signature-left {
            text-align: left;
        }

        .signature-right {
            text-align: right;
        }

        .abbreviation {
            margin-top: 2mm;
            font-size: 5.5px;
            line-height: 1.25;
            text-align: left;
        }
    </style>

    <div class="tabulation-wrapper">

        <table class="main-header">
            <tr>
                <td class="college-logo">
                    <img src="' .
                        $escape($imgSrc) .
                    '" width="70">
                </td>

     <td class="college-heading" nowrap="nowrap">

    <div style="
        font-family: Arial, sans-serif;
        font-size: 13px;
        font-weight: bold;
        line-height: 1;
        margin: 0;
        padding: 0;
        white-space: nowrap;
        text-align: center;
    ">' .
        $escape($collegeName) .
    '</div>

    <p>
        (Affiliated to Biju Patnaik University of Technology, Odisha)
    </p>

    <p class="report-title">
        Tabulation Register (Student Wise) for passing out year ' .
        $escape($passingStartYear) .
        ' - ' .
        $escape($passingEndYear) .
    '</p>

</td>
            </tr>
        </table>

        <table class="student-info"><tr><td class="student-label">College Code:</td>  <td>298</td>

        <td class="student-label">College Name:</td>

        <td style="font-size:7px; white-space:nowrap;">
    GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR
</td></tr>

    <tr><td class="student-label">Course:</td><td>'.$escape($courseName).'</td>

        <td class="student-label">Branch/Specialisation:</td>

        <td>'.$escape($branchName).'</td></tr>

    <tr><td class="student-label">Name of the Student:</td>

        <td>'.$escape($studentName).'</td>

        <td class="student-label">Registration Number:</td>

        <td>'.$escape($stuInf->stu_unique_id).'</td></tr>
</table>';

    /*
    |--------------------------------------------------------------------------
    | EACH SEMESTER IS EXPLICITLY PRINTED
    |--------------------------------------------------------------------------
    */

    /*
     * Semester I and Semester II
     */
    $html .= '
    <table class="semester-pair">
        <tr>
            <td class="semester-left">' .
                $buildSemesterBlock(
                    1,
                    $semesterData[1]
                ) .
            '</td>

            <td class="semester-gap">&nbsp;</td>

            <td class="semester-right">' .
                $buildSemesterBlock(
                    2,
                    $semesterData[2]
                ) .
            '</td>
        </tr>
    </table>';

    /*
     * Semester III and Semester IV
     */
    $html .= '
    <table class="semester-pair">
        <tr>
            <td class="semester-left">' .
                $buildSemesterBlock(
                    3,
                    $semesterData[3]
                ) .
            '</td>

            <td class="semester-gap">&nbsp;</td>

            <td class="semester-right">' .
                $buildSemesterBlock(
                    4,
                    $semesterData[4]
                ) .
            '</td>
        </tr>
    </table>';

    /*
     * Semester V and Semester VI
     */
    $html .= '
    <table class="semester-pair">
        <tr>
            <td class="semester-left">' .
                $buildSemesterBlock(
                    5,
                    $semesterData[5]
                ) .
            '</td>

            <td class="semester-gap">&nbsp;</td>

            <td class="semester-right">' .
                $buildSemesterBlock(
                    6,
                    $semesterData[6]
                ) .
            '</td>
        </tr>
    </table>';

    /*
     * Semester VII and Semester VIII
     */
    $html .= '
    <table class="semester-pair">
        <tr><td class="semester-left">' .$buildSemesterBlock(7,$semesterData[7]) . '</td>

            <td class="semester-gap">&nbsp;</td>

            <td class="semester-right">' .
                $buildSemesterBlock(
                    8,
                    $semesterData[8]
                ) .
            '</td>
        </tr>
    </table>';

    $html .= '
        <table class="signature-table">
            <tr>
                <td class="signature-left">
                    Controller of Examinations
                </td>

                <td class="signature-right">
                    Principal
                </td>
            </tr>
        </table>
<br>
        <div class="abbreviation">
            <strong>Abbreviations used:</strong><br>

            CR- Subject Credit,
            T- Theory,
            P- Practical,
            MSE- Mid Semester Examination,
            CIE- Continuous Internal Evaluation,
            ESE- End Semester Examination,
            TO- Total Obtained Mark,
            TM- Total Maximum Mark,
            DPVV- Daily Performance &amp; Viva Voce,
            LR- Laboratory Record,
            ESLE- End Semester Laboratory Examination,
            AT- Attendance,
            INT- Internal,
            EXT- External,
            QZ- Quiz,
            CGPA- Cumulative Grade Point Average,
            SGPA- Semester Grade Point Average.
        </div>

    </div>';

    /*
    |--------------------------------------------------------------------------
    | PDF GENERATION
    |--------------------------------------------------------------------------
    */

    $mpdf = new mPDF(['utf-8','A3', 0,'',15,15,25,16,4,9,'P']);

    $mpdf->autoScriptToLang = true;
    $mpdf->autoLangToFont = true;

    $mpdf->AddPageByArray([
        'margin-left' => '7',
        'margin-right' => '3',
        'margin-top' => '10',
        'margin-bottom' => '2'
    ]);

    $mpdf->WriteHTML(
        '<watermarkimage src="' .
        $imgSrcOpacity .
        '" alpha="0.2" size="50,50"/>'
    );

    $mpdf->showWatermarkImage = true;

    $mpdf->WriteHTML($html);

    $mpdf->Output(
        $title . '.pdf',
        'I'
    );

    Yii::$app->end();
}
}
