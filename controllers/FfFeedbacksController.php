<?php

namespace app\modules\academics\controllers;

use app\modules\academics\models\FfFeedbacks;
use app\modules\employee\models\EmpMaster;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpDepartment;
use app\modules\academics\models\FfFeedbacksSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use Yii;
use yii\web\Response;
use app\modules\academics\models\FfQuestions;
use app\modules\course\models\Batches;
use yii\helpers\ArrayHelper;
use app\modules\course\models\SectionDefined; 
use app\modules\academics\models\HouseDefined;  

use yii\helpers\Html;
use yii\web\BadRequestHttpException;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

class FfFeedbacksController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                        'get-rubric-comment' => ['POST'],
                    ],
                ],
            ]
        );
    }
   
    public function actionPrint($feedback_id)
{
    $model = $this->findModel($feedback_id);

   $evaluatedBy = (new \yii\db\Query())
        ->from(['em' => \app\modules\employee\models\EmpMaster::tableName()])
        ->leftJoin(['ei' => \app\modules\employee\models\EmpInfo::tableName()], 'ei.emp_info_emp_master_id = em.emp_master_id')
        ->where(['em.emp_master_user_id' => (int)$model->created_by])
        ->select([
            new \yii\db\Expression("
                TRIM(CONCAT(
                    COALESCE(ei.emp_title,''),' ',
                    COALESCE(ei.emp_first_name,''),' ',
                    COALESCE(ei.emp_middle_name,''),' ',
                    COALESCE(ei.emp_last_name,'')
                ))
            ")
        ])->scalar();

    $evaluatedBy = $evaluatedBy ?: '—';
       $evaluatedBy = $evaluatedBy ?: '—';


    $facultyName = (new \yii\db\Query())
        ->from(['em' => \app\modules\employee\models\EmpMaster::tableName()])
        ->leftJoin(['ei' => \app\modules\employee\models\EmpInfo::tableName()], 'ei.emp_info_emp_master_id = em.emp_master_id')
        ->where(['em.emp_master_id' => (int)$model->ff_emp_master_id])
        ->select([
            new \yii\db\Expression("
                TRIM(CONCAT(
                    COALESCE(ei.emp_title,''),' ',
                    COALESCE(ei.emp_first_name,''),' ',
                    COALESCE(ei.emp_middle_name,''),' ',
                    COALESCE(ei.emp_last_name,'')
                ))
            ")
        ])->scalar();

    $facultyName = $facultyName ?: ('ID: ' . (string)$model->ff_emp_master_id);
  $batchName = (new \yii\db\Query())
        ->from(['b' => Batches::tableName()])
        ->where(['b.batch_id' => (int)$model->ff_batch_id])
        ->select(['b.batch_name'])
        ->scalar();

    $batchName = $batchName ?: ('ID: ' . (string)$model->ff_batch_id);

    $sectionName = null;
    if (!empty($model->ff_section_id)) {
        $sectionName = (new \yii\db\Query())
            ->from(['s' =>SectionDefined::tableName()])
            ->where(['s.sid' => (int)$model->ff_section_id])
            ->select(['s.section_name'])
            ->scalar();
    }

    $houseName = null;
    if (!empty($model->ff_house_id)) {
        $houseName = (new \yii\db\Query())
            ->from(['h' => HouseDefined::tableName()])
            ->where(['h.id' => (int)$model->ff_house_id])
            ->select(['h.house_name'])
            ->scalar();
    }

    $answers = (new \yii\db\Query())
        ->from(['a' => \app\modules\academics\models\FfFeedbackAnswers::tableName()])
        ->leftJoin(['q' => \app\modules\academics\models\FfQuestions::tableName()], 'q.question_id = a.question_id')
        ->where(['a.ref_feedback_id' => (int)$model->feedback_id, 'a.is_status' => 0])
        ->orderBy(['q.render_at' => SORT_ASC, 'q.question_id' => SORT_ASC])
        ->select([
            'a.question_id','a.score','a.assessor_comment',
            'q.primary_heading','q.secondary_heading',
        ])->all();

    $html = $this->renderPartial('print', [
        'model' => $model,
        'answers' => $answers,
        'evaluatedBy' => $evaluatedBy,
        'facultyName' => $facultyName,
        'batchName' => $batchName,
        'sectionName' => $sectionName,
        'houseName' => $houseName,
    ]);

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 10,
        'margin_bottom' => 10,
        'default_font' => 'dejavusans',
    ]);
$mpdf->shrink_tables_to_fit = 1;
    $mpdf->WriteHTML($html);
    return $mpdf->Output('Faculty_Feedback_'.$model->feedback_id.'.pdf', \Mpdf\Output\Destination::INLINE);
}
public function actionGetRubricComment()
{
    \Yii::$app->response->format = Response::FORMAT_JSON;

    $qid   = (int)\Yii::$app->request->post('question_id', 0);
    $score = (int)\Yii::$app->request->post('score', 0);

    if ($qid <= 0 || $score < 1 || $score > 5) {
        throw new BadRequestHttpException('Invalid request.');
    }

    $q = FfQuestions::find()
        ->select(['question_id', 'comment_one', 'comment_two', 'comment_three', 'comment_four', 'comment_five'])
        ->where(['question_id' => $qid, 'is_status' => 0])
        ->asArray()
        ->one();

    if (!$q) {
        return ['success' => false, 'comment' => ''];
    }

    $map = [
        1 => (string)($q['comment_one'] ?? ''),
        2 => (string)($q['comment_two'] ?? ''),
        3 => (string)($q['comment_three'] ?? ''),
        4 => (string)($q['comment_four'] ?? ''),
        5 => (string)($q['comment_five'] ?? ''),
    ];

    return [
        'success' => true,
        'comment' => trim($map[$score] ?? ''),
    ];
}
    public function actionIndex()
    {
        $searchModel = new FfFeedbacksSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

 public function actionView($feedback_id)
{
    $model = $this->findModel($feedback_id);

    // ===== Evaluated By (created_by -> emp_master_user_id -> emp_info) =====
    $evaluatedBy = (new \yii\db\Query())
        ->from(['em' => \app\modules\employee\models\EmpMaster::tableName()])
        ->leftJoin(['ei' => \app\modules\employee\models\EmpInfo::tableName()], 'ei.emp_info_emp_master_id = em.emp_master_id')
        ->where(['em.emp_master_user_id' => (int)$model->created_by])
        ->select([
            new \yii\db\Expression("
                TRIM(CONCAT(
                    COALESCE(ei.emp_title,''),' ',
                    COALESCE(ei.emp_first_name,''),' ',
                    COALESCE(ei.emp_middle_name,''),' ',
                    COALESCE(ei.emp_last_name,'')
                ))
            ")
        ])->scalar();

    $evaluatedBy = $evaluatedBy ?: '—';

    // ===== Faculty Name (ff_emp_master_id -> emp_info) =====
    $facultyName = (new \yii\db\Query())
        ->from(['em' => \app\modules\employee\models\EmpMaster::tableName()])
        ->leftJoin(['ei' => \app\modules\employee\models\EmpInfo::tableName()], 'ei.emp_info_emp_master_id = em.emp_master_id')
        ->where(['em.emp_master_id' => (int)$model->ff_emp_master_id])
        ->select([
            new \yii\db\Expression("
                TRIM(CONCAT(
                    COALESCE(ei.emp_title,''),' ',
                    COALESCE(ei.emp_first_name,''),' ',
                    COALESCE(ei.emp_middle_name,''),' ',
                    COALESCE(ei.emp_last_name,'')
                ))
            ")
        ])->scalar();

    $facultyName = $facultyName ?: ('ID: ' . (string)$model->ff_emp_master_id);

    // ===== Batch Name =====
    $batchName = (new \yii\db\Query())
        ->from(['b' => Batches::tableName()])
        ->where(['b.batch_id' => (int)$model->ff_batch_id])
        ->select(['b.batch_name'])
        ->scalar();

    $batchName = $batchName ?: ('ID: ' . (string)$model->ff_batch_id);

    // ===== Section Name (only if section_id not null) =====
    $sectionName = null;
    if (!empty($model->ff_section_id)) {
        $sectionName = (new \yii\db\Query())
            ->from(['s' =>SectionDefined::tableName()])
            ->where(['s.sid' => (int)$model->ff_section_id])
            ->select(['s.section_name'])
            ->scalar();
    }

    // ===== House Name (only if house_id not null) =====
    $houseName = null;
    if (!empty($model->ff_house_id)) {
        $houseName = (new \yii\db\Query())
            ->from(['h' => HouseDefined::tableName()])
            ->where(['h.id' => (int)$model->ff_house_id])
            ->select(['h.house_name'])
            ->scalar();
    }

    // ===== Answers + Questions (no relation needed) =====
    $answers = (new \yii\db\Query())
        ->from(['a' => \app\modules\academics\models\FfFeedbackAnswers::tableName()])
        ->leftJoin(['q' => \app\modules\academics\models\FfQuestions::tableName()], 'q.question_id = a.question_id')
        ->where(['a.ref_feedback_id' => (int)$model->feedback_id, 'a.is_status' => 0])
        ->orderBy(['q.render_at' => SORT_ASC, 'q.question_id' => SORT_ASC])
        ->select([
            'a.question_id',
            'a.score',
            'a.assessor_comment',
            'q.primary_heading',
            'q.secondary_heading',
            'q.comment_one',
            'q.comment_two',
            'q.comment_three',
            'q.comment_four',
            'q.comment_five',
        ])
        ->all();

    return $this->render('view', [
        'model' => $model,
        'answers' => $answers,
        'evaluatedBy' => $evaluatedBy,
        'facultyName' => $facultyName,
        'batchName' => $batchName,
        'sectionName' => $sectionName, // can be null
        'houseName' => $houseName,     // can be null
    ]);
}

public function actionCreate()
{
    $model = new \app\modules\academics\models\FfFeedbacks();

    // ===== Employees (grouped) =====
    $empRows = EmpMaster::find()->alias('em')
        ->select([
            'em.emp_master_id',
            'em.emp_master_department_id',
            'd.emp_department_name',
            'ei.emp_title',
            'ei.emp_first_name',
            'ei.emp_middle_name',
            'ei.emp_last_name',
        ])
        ->leftJoin(['ei' => EmpInfo::tableName()], 'ei.emp_info_emp_master_id = em.emp_master_id')
        ->leftJoin(['d' => EmpDepartment::tableName()], 'd.emp_department_id = em.emp_master_department_id')
        ->where(['em.is_status' => 0])
        ->andWhere(['NOT IN', 'em.emp_master_status_id', [2, 3]])
        ->orderBy([
            'd.emp_department_name' => SORT_ASC,
            'ei.emp_first_name' => SORT_ASC,
            'ei.emp_middle_name' => SORT_ASC,
            'ei.emp_last_name' => SORT_ASC,
        ])
        ->asArray()
        ->all();

    $groupedEmployees = [];
    foreach ($empRows as $r) {
        $dept = $r['emp_department_name'] ?: 'No Department';
        $fullName = trim(
            ($r['emp_title'] ? $r['emp_title'] . ' ' : '') .
            ($r['emp_first_name'] ?? '') . ' ' .
            ($r['emp_middle_name'] ?? '') . ' ' .
            ($r['emp_last_name'] ?? '')
        );
        $groupedEmployees[$dept][$r['emp_master_id']] = $fullName;
    }

    // ===== Sections / Batches / Houses =====
    $sections = SectionDefined::find()
        ->orderBy(['section_name' => SORT_ASC])
        ->all();

    $batches = Batches::find()
        ->select(['batch_id','batch_name'])
        ->where(['is_status' => 0])
        ->orderBy(['batch_name' => SORT_DESC])
        ->asArray()
        ->all();
    $batchList = ArrayHelper::map($batches, 'batch_id', 'batch_name');

    $houses = HouseDefined::find()
        ->orderBy(['house_name' => SORT_ASC])
        ->all();

    $secHouseData = [
        'Sections' => ArrayHelper::map($sections, function($m){ return 'S:' . $m->sid; }, 'section_name'),
        'Houses'   => ArrayHelper::map($houses, function($m){ return 'H:' . $m->id; }, 'house_name'),
    ];

    // ===== Questions =====
    $questions = \app\modules\academics\models\FfQuestions::find()
        ->where(['is_status' => 0])
        ->orderBy(['render_at' => SORT_ASC, 'question_id' => SORT_ASC])
        ->all();

    $post = Yii::$app->request->post();

    if ($model->load($post)) {

        $answersPost = $post['answers'] ?? [];
        $userId = Yii::$app->user->id ?? null;
        $now = new \yii\db\Expression('NOW()');

        // ===== Parse Section / House (sec_house_select) =====
        $model->ff_section_id = null;
        $model->ff_house_id   = null;

        $secHouse = trim((string)$model->sec_house_select);
        if ($secHouse !== '') {
            if (strpos($secHouse, 'S:') === 0) {
                $model->ff_section_id = (int)substr($secHouse, 2);
            } elseif (strpos($secHouse, 'H:') === 0) {
                $model->ff_house_id = (int)substr($secHouse, 2);
            }
        }

        // ===== Calculate Full / Obtained =====
        $fullScore = count($questions) * 5;
        $obtainedScore = 0;

        foreach ($questions as $q) {
            $qid = (int)$q->question_id;
            $row = $answersPost[$qid] ?? [];
            $score = (isset($row['score']) && $row['score'] !== '') ? (int)$row['score'] : 0;
            $obtainedScore += $score;
        }

        $model->full_score     = $fullScore;
        $model->obtained_score = $obtainedScore;

        // ===== Audit fields (master) =====
        $model->created_by = $model->isNewRecord ? $userId : ($model->created_by ?? $userId);
        $model->updated_by = $userId;
        $model->created_at = $model->isNewRecord ? $now : ($model->created_at ?? $now);
        $model->updated_at = $now;

        $tx = Yii::$app->db->beginTransaction();
        try {
            if (!$model->save()) {
                $err = json_encode($model->getFirstErrors(), JSON_UNESCAPED_UNICODE);
                throw new \Exception('Feedback master not saved. ' . $err);
            }

            // remove old answers (if you reuse create for re-submit)
            \app\modules\academics\models\FfFeedbackAnswers::deleteAll([
                'ref_feedback_id' => $model->feedback_id
            ]);

            foreach ($questions as $q) {
                $qid = (int)$q->question_id;
                $row = $answersPost[$qid] ?? [];

                $ans = new \app\modules\academics\models\FfFeedbackAnswers();
                $ans->ref_feedback_id   = $model->feedback_id;
                $ans->question_id       = $qid;
                $ans->score             = (isset($row['score']) && $row['score'] !== '') ? (int)$row['score'] : null;
                $ans->assessor_comment  = isset($row['assessor_comment']) ? trim((string)$row['assessor_comment']) : null;
                $ans->is_status         = 0;

                // Audit fields (answers)
                $ans->created_by = $userId;
                $ans->updated_by = $userId;
                $ans->created_at = $now;
                $ans->updated_at = $now;

                if (!$ans->save()) {
                    $err = json_encode($ans->getFirstErrors(), JSON_UNESCAPED_UNICODE);
                    throw new \Exception('Answer not saved for question_id=' . $qid . '. ' . $err);
                }
            }

            $tx->commit();
            try {
    $this->sendFacultyDevelopmentFeedbackEmail($model);
} catch (\Throwable $e) {
    Yii::error("FD Feedback email failed: " . $e->getMessage(), __METHOD__);
}
            return $this->redirect(['view', 'feedback_id' => $model->feedback_id]);

        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
    }

    return $this->render('create', [
        'model' => $model,
        'questions' => $questions,
        'groupedEmployees' => $groupedEmployees,
        'secHouseData' => $secHouseData,
        'batchList' => $batchList,
    ]);
}
    public function actionUpdate($feedback_id)
    {
        $model = $this->findModel($feedback_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'feedback_id' => $model->feedback_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }


    public function actionDelete($feedback_id)
    {
        $this->findModel($feedback_id)->delete();

        return $this->redirect(['index']);
    }

private function sendFacultyDevelopmentFeedbackEmail($model): bool
{
    $db = Yii::$app->db;


    $smtp = (new \yii\db\Query())
        ->from('all_email_settings')
        ->where(['id' => 2, 'status' => 'active'])
        ->one($db);

    if (empty($smtp)) {
        throw new \Exception("SMTP settings not found or inactive (all_email_settings.id=1).");
    }

    $cfg = (new \yii\db\Query())
        ->from('email_configuration')
        ->where(['name' => 'Faculty Development User Intimation'])
        ->one($db);

    $facultyEmail = $this->getEmpEmailByEmpMasterId((int)$model->ff_emp_master_id);
    if (!$facultyEmail) {
        throw new \Exception("Faculty email not found for emp_master_id=".(int)$model->ff_emp_master_id);
    }

    $evaluatorEmail = null;
    if (!empty($model->created_by)) {
        $evaluatorEmail = $this->getEmpEmailByUserId((int)$model->created_by);
    }


    $facultyName = $this->getEmpNameByEmpMasterId((int)$model->ff_emp_master_id) ?: 'Faculty';
    $reviewedByName = $this->getEmpNameByUserId((int)$model->created_by) ?: 'Reviewer';

    $to  = [];
    $cc  = [];
    $bcc = [];

  
    $to[] = $facultyEmail;


    if ($evaluatorEmail) {
        $cc[] = $evaluatorEmail;
    }

  
    if (!empty($cfg)) {
        $to  = array_merge($to,  $this->splitEmails($cfg['to']  ?? ''));
        $cc  = array_merge($cc,  $this->splitEmails($cfg['cc']  ?? ''));
        $bcc = array_merge($bcc, $this->splitEmails($cfg['bcc'] ?? ''));
    }


    $to  = $this->uniqueValidEmails($to);
    $cc  = $this->uniqueValidEmails($cc);
    $bcc = $this->uniqueValidEmails($bcc);

    $cc  = array_values(array_diff($cc, $to));
    $bcc = array_values(array_diff($bcc, $to, $cc));

    $items = $this->getBelowFiveObservations((int)$model->feedback_id);

    $full = (int)($model->full_score ?? 0);
    $obt  = (int)($model->obtained_score ?? 0);
    $pct  = ($full > 0) ? round(($obt / $full) * 100, 2) : 0;

    $subject = 'Faculty Development Feedback Evaluation Report - ' . $facultyName;
    $htmlBody = $this->buildFacultyEmailHtml($facultyName, $reviewedByName, $pct, $items);

 
    return $this->sendMailWithDbSmtp($smtp, $to, $cc, $bcc, $subject, $htmlBody);
}

private function getEmpEmailByEmpMasterId(int $empMasterId): ?string
{
    $row = (new \yii\db\Query())
        ->from(['ei' => \app\modules\employee\models\EmpInfo::tableName()])
        ->select(['ei.emp_email_id'])
        ->where(['ei.emp_info_emp_master_id' => $empMasterId])
        ->andWhere(['IS NOT', 'ei.emp_email_id', null])
        ->one();

    $email = trim((string)($row['emp_email_id'] ?? ''));
    return $email !== '' ? $email : null;
}

private function getEmpEmailByUserId(int $userId): ?string
{
    $emp = (new \yii\db\Query())
        ->from(['em' => \app\modules\employee\models\EmpMaster::tableName()])
        ->select(['em.emp_master_id'])
        ->where(['em.emp_master_user_id' => $userId])
        ->andWhere(['em.is_status' => 0])
        ->limit(1)
        ->one();

    if (empty($emp['emp_master_id'])) return null;
    return $this->getEmpEmailByEmpMasterId((int)$emp['emp_master_id']);
}


private function getEmpNameByEmpMasterId(int $empMasterId): ?string
{
    $row = (new \yii\db\Query())
        ->from(['ei' => \app\modules\employee\models\EmpInfo::tableName()])
        ->select([
            'ei.emp_title',
            'ei.emp_first_name',
            'ei.emp_middle_name',
            'ei.emp_last_name',
        ])
        ->where(['ei.emp_info_emp_master_id' => $empMasterId])
        ->limit(1)
        ->one();

    if (!$row) return null;

    $name = trim(
        (($row['emp_title'] ?? '') !== '' ? $row['emp_title'].' ' : '') .
        ($row['emp_first_name'] ?? '') . ' ' .
        ($row['emp_middle_name'] ?? '') . ' ' .
        ($row['emp_last_name'] ?? '')
    );

    return $name !== '' ? preg_replace('/\s+/', ' ', $name) : null;
}

private function getBelowFiveObservations(int $feedbackId): array
{
    return (new \yii\db\Query())
        ->from(['a' => \app\modules\academics\models\FfFeedbackAnswers::tableName()])
        ->innerJoin(['q' => \app\modules\academics\models\FfQuestions::tableName()], 'q.question_id = a.question_id')
        ->select([
            'q.primary_heading',
            'q.secondary_heading',
            'a.score',
            'a.assessor_comment',
        ])
        ->where(['a.ref_feedback_id' => $feedbackId, 'a.is_status' => 0])
        ->andWhere(['<', 'a.score', 5])
        ->orderBy(['q.render_at' => SORT_ASC, 'q.question_id' => SORT_ASC])
        ->all();
}

private function buildFacultyEmailHtml(string $facultyName, string $reviewedByName, float $pct, array $items): string
{
    $safeName = Html::encode($facultyName);

    $rowsHtml = '';
    if (empty($items)) {
        $rowsHtml = '<p style="margin:0;">No improvement observations were recorded (all parameters were rated 5/5).</p>';
    } else {
        $sr = 1;
        foreach ($items as $it) {
            $heading = Html::encode((string)($it['primary_heading'] ?? '-'));
            $comment = trim((string)($it['assessor_comment'] ?? ''));
            $comment = $comment !== '' ? Html::encode($comment) : 'No comment provided';

            $rowsHtml .= '
              <tr>
                <td style="padding:8px;border:1px solid #e5e7eb;text-align:center;width:60px;">
                  '.$sr.'
                </td>
                <td style="padding:8px;border:1px solid #e5e7eb;vertical-align:top;">
                  <div style="font-weight:700;">'.$heading.'</div>
                </td>
                <td style="padding:8px;border:1px solid #e5e7eb;">
                  '.$comment.'
                </td>
              </tr>
            ';
            $sr++;
        }

        $rowsHtml = '
          <table style="width:100%;border-collapse:collapse;margin-top:10px;font-size:13px;">
            <thead>
              <tr>
                <th style="padding:8px;border:1px solid #e5e7eb;background:#f9fafb;text-align:center;width:60px;">Sr. No.</th>
                <th style="padding:8px;border:1px solid #e5e7eb;background:#f9fafb;text-align:left;">Observation Parameter</th>
                <th style="padding:8px;border:1px solid #e5e7eb;background:#f9fafb;text-align:left;">Comment</th>
              </tr>
            </thead>
            <tbody>'.$rowsHtml.'</tbody>
          </table>
        ';
    }

    return '
    <div style="font-family:Arial,Helvetica,sans-serif;color:#111;font-size:14px;line-height:1.5;">
      <p>Dear Sir/Madam,</p>

      <p>We hope this message finds you well.</p>

      <p>
     The Instructor/Faculty Development Feedback for your recent lecture session has been successfully completed and reviewed by <b>' . Html::encode($reviewedByName) . '</b>.
        As part of our continuous academic quality improvement process, the evaluation highlights certain areas that may benefit from further attention.
      </p>

      <p style="margin:0;"><b>Overall Evaluation Summary</b></p>
      <p style="margin:6px 0 0 0;">Evaluation Score: <b>'.Html::encode((string)$pct).'%</b></p>

      <p style="margin-top:12px;margin-bottom:6px;"><b>Observations that may require improvement:</b></p>

      '.$rowsHtml.'

      <p style="margin-top:14px;">
        We encourage you to review the above feedback and consider it as constructive input aimed at strengthening the teaching and learning environment.
      </p>

      <p>
        Your dedication and commitment to delivering quality education are highly appreciated, and we value your continuous efforts toward academic excellence.
      </p>

      <p>
        If you require any clarification or wish to discuss the feedback in detail, please feel free to reach out.
      </p>



<p style="font-size:12px;color:#dc2626;font-style:italic;">
    This is an autogenerated Email from GIFT-Academics Management system.
</p>
    </div>
    ';
}
private function splitEmails(string $str): array
{
    $str = trim($str);
    if ($str === '') return [];
    $parts = preg_split('/[\s,;]+/', $str);
    return array_values(array_filter(array_map('trim', $parts)));
}
private function getEmpNameByUserId(int $userId): ?string
{
    $emp = (new \yii\db\Query())
        ->from(['em' => \app\modules\employee\models\EmpMaster::tableName()])
        ->select(['em.emp_master_id'])
        ->where(['em.emp_master_user_id' => $userId])
        ->andWhere(['em.is_status' => 0])
        ->limit(1)
        ->one();

    if (empty($emp['emp_master_id'])) return null;

    return $this->getEmpNameByEmpMasterId((int)$emp['emp_master_id']);
}

private function uniqueValidEmails(array $emails): array
{
    $out = [];
    foreach ($emails as $e) {
        $e = strtolower(trim((string)$e));
        if ($e === '') continue;
        if (!filter_var($e, FILTER_VALIDATE_EMAIL)) continue;
        $out[$e] = true;
    }
    return array_keys($out);
}
private function sendMailWithDbSmtp(array $smtp, array $to, array $cc, array $bcc, string $subject, string $htmlBody): bool
{
    if (empty($to)) {
        throw new \Exception("No TO recipients found.");
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = (string)$smtp['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = (string)$smtp['username'];
        $mail->Password   = (string)$smtp['password'];
        $mail->Port       = (int)$smtp['port'];

        $enc = strtolower((string)($smtp['encryption'] ?? 'tls'));
        if ($enc === 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }

        $fromEmail = (string)$smtp['from_email'];
        $fromName  = (string)($smtp['email_name'] ?? 'Academic Evaluation System');

        $mail->setFrom($fromEmail, $fromName);

        foreach ($to as $e) {
            $mail->addAddress($e);
        }
        foreach ($cc as $e) {
            $mail->addCC($e);
        }
        foreach ($bcc as $e) {
            $mail->addBCC($e);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = strip_tags(preg_replace('/\s+/', ' ', $htmlBody));

        // Debugging (temporary)
        // 0 = off, 2 = client/server messages
        $mail->SMTPDebug = 0;

        return $mail->send();

    } catch (\Throwable $e) {
        Yii::error("Mail send error: " . $e->getMessage(), __METHOD__);
        Yii::error("PHPMailer ErrorInfo: " . ($mail->ErrorInfo ?? 'N/A'), __METHOD__);
        throw new \Exception("Mail send failed: " . $e->getMessage() . ' | ' . ($mail->ErrorInfo ?? ''));
    }
}
    protected function findModel($feedback_id)
    {
        if (($model = FfFeedbacks::findOne(['feedback_id' => $feedback_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
