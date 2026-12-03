<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\StudentAttendance;
use app\modules\academics\models\StudentattendancedwbwSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;

/**
 * SectionhousesubjectteacherController implements the CRUD actions for Sectionhousesubjectteacher model.
 */
class DaywisebatchattendancereportController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Sectionhousesubjectteacher models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new StudentattendancedwbwSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new StudentAttendance();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

    /**
     * Displays a single Sectionhousesubjectteacher model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($b,$s,$d)
    {
        return $this->render('view', [
            'b'=>$b,
            's'=>$s,
            'd'=>$d
        ]);
    }

    

    /**
     * Finds the Sectionhousesubjectteacher model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Sectionhousesubjectteacher the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = StudentAttendance::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
