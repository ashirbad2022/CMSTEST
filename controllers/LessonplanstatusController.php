<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\Lessonplan;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\CoursecoverageSearch;
use app\modules\academics\models\CoursecoverageadminSearch;
use app\modules\academics\models\StudymaterialAcademic;
use app\modules\academics\models\StudymaterialAcademicSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;

/**
 * SectionhousesubjectteacherController implements the CRUD actions for Sectionhousesubjectteacher model.
 */
class LessonplanstatusController extends Controller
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
        if(Yii::$app->user->can('Course Coverage Report')) {
        $searchModel = new CoursecoverageadminSearch();
        }
        else
            {
                $searchModel = new CoursecoverageSearch();
            }
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Sectionhousesubjectteacher();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
     public function actionViewall()
    {
        
        $searchModel = new StudymaterialAcademicSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['lessonplan_exempted'=>0]);
        $dataProvider->pagination->pageSize = 0;
        $model = new StudymaterialAcademic();
        return $this->render('lesson_p', [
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
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }
    
    public function actionExcel($id)
    {
        
        $file = $this->renderPartial('l_view_excel',['lid'=>$id]);
            $fileName = "Lesson_Plane".date('YmdHis').'.xls';
            $options = ['mimeType'=>'application/vnd.ms-excel'];
            return Yii::$app->excel->exportExcel($file, $fileName, $options);
            
    }
    
     public function actionDownload($id)
    {
        $x=Lessonplan::find()->andWhere(['title'=>$id])->one(); 
        
        return $this->render('l_view', [
            'lid' => $x->id,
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
        if (($model = Sectionhousesubjectteacher::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
