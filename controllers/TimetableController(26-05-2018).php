<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\Timetablemaster;
use app\modules\academics\models\TimetablemasterSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;

/**
 * SectionhousesubjectteacherController implements the CRUD actions for Sectionhousesubjectteacher model.
 */
class TimetableController extends Controller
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
        $searchModel = new TimetablemasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Timetablemaster();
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
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Sectionhousesubjectteacher model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Timetablemaster();
    $searchModel = new TimetablemasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }

        $model->attributes = $_POST['Timetablemaster'];
        $model->created_by = Yii::$app->getid->getId();
        $model->created_at= new \yii\db\Expression('NOW()');

        $aft_explode=explode(',',$model->tt_batch_id);
        $model->tt_batch_id= $aft_explode[2];
        $model->tt_semester= $aft_explode[3];
        $model->tt_section_house_type= $aft_explode[0];
        //$model->shst_semester_master_id= $aft_explode[1];

        $ccaft_explode  = explode(',',$model->tt_section_house_id);
        $model->tt_section_house_id=$ccaft_explode[4];
        
      if ($model->lunch_time_start==NULL)
        $model->lunch_time_end=NULL;
     if ($model->lunch_time_end==NULL)
        $model->lunch_time_start=NULL;
    if ($model->hobby_day==NULL)
        $model->hobby_day=0;
    if ($model->hobby_time_start==NULL)
        $model->hobby_time_start=NULL;
    if ($model->hobby_time_end==NULL)
        $model->hobby_time_end=NULL;

        if($model->save())
        {
          
           return $this->redirect(['index']);
        }
        else
            return $this->render('index', [
                      'model' => $model,'searchModel' => $searchModel,
                  'dataProvider' => $dataProvider,
                 ]);

        } else {
            return $this->render('index', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Sectionhousesubjectteacher model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */

 public function actionUpdate($id)
    {
     $model = $this->findModel($id);
    $searchModel = new TimetablemasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
        $model->attributes = $_POST['Timetablemaster'];
        $model->updated_by = Yii::$app->getid->getId();
        $model->updated_at= new \yii\db\Expression('NOW()');

        $aft_explode=explode(',',$model->tt_batch_id);
        $model->tt_batch_id= $aft_explode[2];
        $model->tt_semester= $aft_explode[3];
        $model->tt_section_house_type= $aft_explode[0];
        //$model->shst_semester_master_id= $aft_explode[1];

        $ccaft_explode  = explode(',',$model->tt_section_house_id);
        $model->tt_section_house_id=$ccaft_explode[4];
        
      if ($model->lunch_time_start==NULL)
        $model->lunch_time_end=NULL;
     if ($model->lunch_time_end==NULL)
        $model->lunch_time_start=NULL;
    if ($model->hobby_day==NULL)
        $model->hobby_day=0;
    if ($model->hobby_time_start==NULL)
        $model->hobby_time_start=NULL;
    if ($model->hobby_time_end==NULL)
        $model->hobby_time_end=NULL;
                
        if($model->save())
            return $this->redirect(['index']);
        else
            return $this->render('index', [
                'model' => $model,'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                ]);
            
        } else {
            return $this->render('index', [
                'model' => $model,'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            ]);
        }
    }
    /**
     * Deletes an existing Sectionhousesubjectteacher model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
    $model = Timetablemaster::findOne($id);
    $model->is_status = 2;
    $model->updated_by = Yii::$app->getid->getId();
    $model->updated_at= new \yii\db\Expression('NOW()');
    $model->save();

        return $this->redirect(['index']);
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
        if (($model = Timetablemaster::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
