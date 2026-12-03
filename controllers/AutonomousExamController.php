<?php

namespace app\modules\academics\controllers;

use Yii;
use yii\base\Model;
use app\modules\academics\models\Examinationsitting;
use app\modules\academics\models\ExaminationsittingSearch;
use app\modules\academics\models\ExamAttendance;
use app\modules\academics\models\ExamAttendanceSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use pheme\grid\actions\ToggleAction;


/**
 * ExaminationController implements the CRUD actions for Examination model.
 */
class AutonomousExamController extends Controller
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

    /**
     * Lists all Examination models.
     * @return mixed
     */
     
    public function actionSaveattendance()
    {
        $howmanysaved=0;
        if(!is_null($_POST['Examinationsitting']['paper_exam_id']))
        {
         $am_name=$_POST['Examinationsitting']['paper_exam_id'];
         $formDetails = Yii::$app->request->post('StuMaster', []);
         foreach ($formDetails as $i => $formDetail) {
              if (isset($formDetail['stu_master_id']))
        {
            $saveModel=new ExamAttendance();
            $saveModel->xam_name=$am_name;
            $saveModel->stu_id=$formDetail['stu_master_id'];
            $saveModel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
            if(!empty($formDetail['rem'])){$saveModel->rem=$formDetail['rem'];}
            $saveModel->created_at=new \yii\db\Expression('NOW()');
            $saveModel->created_by=Yii::$app->getid->getId();
            if($saveModel->save())
            {
                $howmanysaved++;
            }
        }
        
         }
         if($howmanysaved>0)
{
 Yii::$app->session->setFlash('success', "Examination Attendance were saved successfully.");   
}
else
{
Yii::$app->session->setFlash('danger', "Examination Attendance not saved! Please try again.");
}
        }
        
         return $this->redirect(['index']);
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
    

    /**
     * Displays a single Examination model.
     * @param integer $id
     * @return mixed
     */
    public function actionAttendance($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
            'id' => $id,
        ]);
    }
    
    public function actionReport()
    {
       $searchModel = new ExamAttendanceSearch();
    $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
    $dataProvider->query->joinWith('stuInfos')->andWhere(['xam_name'=>$_GET['d']])->orderBy(['stu_info.stu_unique_id'=>SORT_ASC]);
    $dataProvider->setPagination(false);
    $model = new ExamAttendance();
        return $this->render('_view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'id'=>$_GET['d']
        ]);
    }
    
    public function actionUpdateattendance($id)
    {
    $model = new ExamAttendance();
    return $this->render('update', [
            'model'=>$model,
            'id'=>$id,
        ]);
    }
    
    public function actionBatchUpdate()
{
    
    $which_exam = $_POST['ExamAttendance']['paper_exam_id'];
    $sourceModel = new ExamAttendanceSearch;
    $dataProvider = $sourceModel->search(Yii::$app->request->getQueryParams());
    $dataProvider->query->andWhere(['xam_name'=>$which_exam]);
    $dataProvider->setPagination(false);
    $dataProvider->prepare(true);
    $models = $dataProvider->getModels();
 
    if (Model::loadMultiple($models, Yii::$app->request->post()) && Model::validateMultiple($models)) {
           
        $count = 0;
        foreach ($models as $index => $model) {
            // populate and save records for each model
            if ($model->save()) {
                $count++;
            }
        }
        Yii::$app->session->setFlash('success', "Processed {$count} records successfully.");
        return $this->redirect(['index']); // redirect to your next desired page
    } else {
        Yii::$app->session->setFlash('danger', "Unable to save records.");
        return $this->redirect(['index']);
    }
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
