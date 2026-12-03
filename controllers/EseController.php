<?php

namespace app\modules\academics\controllers;

use Yii;
use yii\base\Model;
use app\modules\academics\models\Examinationsitting;
use app\modules\academics\models\ExaminationsittingSearch;
use app\modules\academics\models\ExamAttendance;
use app\modules\academics\models\ExamAttendanceSearch;
use app\modules\academics\models\EvaluatorMaster;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use pheme\grid\actions\ToggleAction;
use yii\data\ArrayDataProvider;
use yii\helpers\ArrayHelper;

/**
 * ExaminationController implements the CRUD actions for Examination model.
 */
class EseController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                    'batchinforeportexcel' => ['post'],
                ],
            ],
        ];
    }

    
    
    public function actionIndex()
    {
        $searchModel = new ExaminationsittingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Examinationsitting();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
public function actionAbstract($batchSemester = null)
{
    // 1. Fetch all batch-semester combinations
    $batchSemesterQuery = (new \yii\db\Query())
        ->select([
            "CONCAT(b.batch_name, ' | ', e.semester) AS batch_semester",
            'b.batch_id',
            'e.semester',
        ])
        ->from('evaluator_master e')
        ->leftJoin('stu_info s', 'e.stu_regd = s.stu_unique_id')
        ->leftJoin('stu_master m', 's.stu_info_stu_master_id = m.stu_master_id')
        ->leftJoin('batches b', 'm.stu_master_batch_id = b.batch_id')
        ->where(['or', ['e.stu_code' => null], ['e.stu_code' => 'MP']])
        ->andWhere(['<>', 'm.is_status', 2])
        ->andWhere(['<>', 'b.is_status', 2])
        ->groupBy(['b.batch_id', 'e.semester'])
        ->orderBy(['b.batch_name' => SORT_ASC, 'e.semester' => SORT_ASC])
        ->all();

    $batchSemesterList = [];
    foreach ($batchSemesterQuery as $row) {
        $key = $row['batch_id'] . '-' . $row['semester'];  // unique key
        $batchSemesterList[$key] = $row['batch_semester'];
    }

    // If no batchSemester selected, take first
    if ($batchSemester === null && !empty($batchSemesterList)) {
        $batchSemester = array_key_first($batchSemesterList);
    }

    // Split selected batchSemester
    list($batchId, $semester) = explode('-', $batchSemester);

    // 2. Fetch students & subjects for the selected batch-semester
    $query = (new \yii\db\Query())
        ->select([
            'e.stu_regd',
            's.stu_first_name',
            's.stu_middle_name',
            's.stu_last_name',
            'e.subject_code',
            'e.stu_code',
        ])
        ->from('evaluator_master e')
        ->leftJoin('stu_info s', 'e.stu_regd = s.stu_unique_id')
        ->leftJoin('stu_master m', 's.stu_info_stu_master_id = m.stu_master_id')
        ->leftJoin('batches b', 'm.stu_master_batch_id = b.batch_id')
        ->where(['b.batch_id' => $batchId, 'e.semester' => $semester])
        ->andWhere(['or', ['e.stu_code' => null], ['e.stu_code' => 'MP']])
        ->all();

    // 3. Build rows for GridView
    $rows = [];
    $subjects = [];
    foreach ($query as $rec) {
        $regd = $rec['stu_regd'];
        $name = trim($rec['stu_first_name'] . ' ' . $rec['stu_middle_name'] . ' ' . $rec['stu_last_name']);
        $status = ($rec['stu_code'] === null) 
    ? 'Absent' 
    : (($rec['stu_code'] === 'MP') ? 'MP' : 'Present');

        $subjects[$rec['subject_code']] = $rec['subject_code'];
        $rows[$regd]['registration_no'] = $regd;
        $rows[$regd]['student_name'] = $name;
        $rows[$regd][$rec['subject_code']] = $status;
    }

    return $this->render('report', [
        'rows' => $rows,
        'subjects' => $subjects,
        'batchSemesterList' => $batchSemesterList,
        'currentBatchSemester' => $batchSemester,
    ]);
}




    

   
    protected function findModel($id)
    {
        if (($model = Examinationsitting::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
