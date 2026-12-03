<?php

namespace app\modules\academics\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;

use app\modules\academics\models\EodImprovementCart;
use app\modules\academics\models\EodImprovementCartSearch;
use app\modules\employee\models\EmpMaster;

class EodImprovementAssignController extends Controller
{
    public function actionIndex()
    {
        $searchModel = new EodImprovementCartSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
$dataProvider->query->andWhere(['<>', 'component', 'ESE']);
 $dataProvider->pagination->pageSize = 100;
        $employeeList = $this->getEmployeeList();

        if (Yii::$app->request->isPost) {
            $selectedIds = Yii::$app->request->post('selection', []);
            $employeeId = Yii::$app->request->post('employee_id');

            if (empty($selectedIds)) {
                Yii::$app->session->setFlash('error', 'Please select at least one record.');
                return $this->redirect(['index']);
            }

            if (empty($employeeId)) {
                Yii::$app->session->setFlash('error', 'Please select employee.');
                return $this->redirect(['index']);
            }

            EodImprovementCart::updateAll(
                [
                    'assigned_to' => $employeeId,
                    'assigned_on' => date('Y-m-d H:i:s'),
                    'updated_by' => Yii::$app->user->id,
                    'updated_at' => date('Y-m-d H:i:s'),
                ],
                ['id' => $selectedIds]
            );

            Yii::$app->session->setFlash('success', 'Selected records assigned successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'employeeList' => $employeeList,
        ]);
    }

    public function actionAssignSingle($id)
    {
        $model = $this->findModel($id);
        $employeeList = $this->getEmployeeList();

        if (Yii::$app->request->isPost) {
            $employeeId = Yii::$app->request->post('employee_id');

            if (empty($employeeId)) {
                Yii::$app->session->setFlash('error', 'Please select employee.');
                return $this->redirect(['assign-single', 'id' => $id]);
            }

            $model->assigned_to = $employeeId;
            $model->assigned_on = date('Y-m-d H:i:s');
            $model->updated_by = Yii::$app->user->id;
            $model->updated_at = date('Y-m-d H:i:s');

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Record assigned successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('assign-single', [
            'model' => $model,
            'employeeList' => $employeeList,
        ]);
    }

    protected function getEmployeeList()
    {
        $employees = EmpMaster::find()
            ->alias('em')
            ->innerJoin('emp_info ei', 'ei.emp_info_emp_master_id = em.emp_master_id')
            ->where(['em.is_status' => 0])
            ->select([
                'em.emp_master_id',
                "CONCAT_WS(' ', ei.emp_first_name, ei.emp_middle_name, ei.emp_last_name) AS emp_name"
            ])
            ->orderBy(['ei.emp_first_name' => SORT_ASC])
            ->asArray()
            ->all();

        return ArrayHelper::map($employees, 'emp_master_id', 'emp_name');
    }
    public function actionMarkEntry()
{
    $userId = Yii::$app->user->id;

    $empMaster = EmpMaster::find()
        ->where([
            'emp_master_user_id' => $userId,
            'is_status' => 0
        ])
        ->one();

    if (!$empMaster) {
        Yii::$app->session->setFlash('error', 'Employee record not found for this login user.');
        return $this->redirect(['index']);
    }

    $empMasterId = $empMaster->emp_master_id;

    $models = EodImprovementCart::find()
        ->where(['assigned_to' => $empMasterId])
        ->andWhere(['payment_status' => 1])
        ->orderBy(['id' => SORT_DESC])
        ->all();

    if (Yii::$app->request->isPost) {
        $marks = Yii::$app->request->post('marks', []);

   foreach ($marks as $id => $data) {

    $model = EodImprovementCart::findOne($id);

    if (!$model) {
        continue;
    }

    if ($model->assigned_to != $empMasterId) {
        continue;
    }

    if (strtoupper(trim($model->component)) == 'LAB') {

        $model->mark_float = $data['mark_float'] ?? null; // Out of 60
        $model->lab_mark = $data['lab_mark'] ?? null;     // Out of 30

    } else {

        $model->mark_float = $data['mark_float'] ?? null;
    }

    $model->evaluated_at = date('Y-m-d H:i:s');
    $model->updated_by = $userId;
    $model->updated_at = date('Y-m-d H:i:s');

    $model->save(false);
}

        Yii::$app->session->setFlash('success', 'Marks saved successfully.');
        return $this->redirect(['mark-entry']);
    }

    return $this->render('mark-entry', [
        'models' => $models,
    ]);
}

    protected function findModel($id)
    {
        $model = EodImprovementCart::findOne($id);

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Record not found.');
    }
}