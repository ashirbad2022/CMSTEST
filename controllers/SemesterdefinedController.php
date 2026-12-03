<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\SemesterDefined;
use app\modules\academics\models\SemesterdefinedSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use pheme\grid\actions\ToggleAction;
/**
 * SemesterdefinedController implements the CRUD actions for Semesterdefined model.
 */
class SemesterdefinedController extends Controller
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

public function actions() 
    {
	    return [
		'toggle' => [
		    'class' => ToggleAction::className(),
		    'modelClass' => 'app\modules\academics\models\SemesterDefined',
		    'attribute' => 'is_markentry_active',
		    // Uncomment to enable flash messages
		    'setFlash' => true,
		],
	    ];
    }
    /**
     * Lists all Semesterdefined models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SemesterdefinedSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Semesterdefined();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
     public function actionMarkentryindex()
    {
        $searchModel = new SemesterdefinedSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination->pageSize = 0;
        $model = new Semesterdefined();
        return $this->render('markentryindex', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

    /**
     * Displays a single Semesterdefined model.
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
     * Creates a new Semesterdefined model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Semesterdefined();
        $searchModel = new SemesterdefinedSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }

        $model->attributes = $_POST['SemesterDefined'];
        $model->created_by = Yii::$app->getid->getId();
        $model->created_at= new \yii\db\Expression('NOW()');
        $model->bio= 2;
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
     * Updates an existing Semesterdefined model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
   public function actionUpdate($id)
    {
        $model = $this->findModel($id);
    $searchModel = new SemesterdefinedSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
        $model->attributes = $_POST['SemesterDefined'];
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
     * Deletes an existing Semesterdefined model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
       $model = Semesterdefined::findOne($id);
    $model->is_status = 2;
    $model->updated_by = Yii::$app->getid->getId();
    $model->updated_at= new \yii\db\Expression('NOW()');
    $model->save();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Semesterdefined model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Semesterdefined the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Semesterdefined::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
