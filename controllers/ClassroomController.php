<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\Classroom;
use app\modules\academics\models\ClassroomSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;

/**
 * CourseoutcomeController implements the CRUD actions for Courseoutcome model.
 */
class ClassroomController extends Controller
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
     * Lists all Courseoutcome models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ClassroomSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination->pageSize=0;
        $model = new Classroom();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

    /**
     * Displays a single Courseoutcome model.
     * @param integer $id
     * @return mixed
     */
    public function actionView()
    {
        $searchModel = new ClassroomSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Classroom();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
       
    }

    /**
     * Creates a new Courseoutcome model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Classroom();
    $searchModel = new ClassroomSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }

        $model->attributes = $_POST['Classroom'];
        $model->created_by = Yii::$app->getid->getId();
        $model->created_at= new \yii\db\Expression('NOW()');
        if($model->save())
            return $this->redirect(['index']);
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
     * Updates an existing Courseoutcome model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
   public function actionUpdate($id)
    {
        $model = $this->findModel($id);
    $searchModel = new ClassroomSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
        $model->attributes = $_POST['Classroom'];
        $model->updated_by = Yii::$app->getid->getId();
        $model->updated_at= new \yii\db\Expression('NOW()');

                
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
     * Deletes an existing Courseoutcome model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
    $model = Classroom::findOne($id);
    $model->is_status = 2;
    $model->updated_by = Yii::$app->getid->getId();
    $model->updated_at= new \yii\db\Expression('NOW()');
    $model->save();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Courseoutcome model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Courseoutcome the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Classroom::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
