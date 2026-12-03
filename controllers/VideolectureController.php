<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\Videolecture;
use app\modules\academics\models\VideolectureSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;

/**
 * CourseoutcomeController implements the CRUD actions for Courseoutcome model.
 */
class VideolectureController extends Controller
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
        $searchModel = new VideolectureSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Videolecture();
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
    public function actionView($id)
    {
       if (Yii::$app->request->isAjax) {
        return $this->renderAjax('view', [
            'model' => $this->findModel($id),
        ]);
    } else {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }
    }

    /**
     * Creates a new Courseoutcome model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
       if(Yii::$app->user->can('/academics/videolecture/create')) {
        $model = new Videolecture();
    $searchModel = new VideolectureSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }

        $model->attributes = $_POST['Videolecture'];
        $model->created_by = Yii::$app->getid->getId();
        $model->created_at= new \yii\db\Expression('NOW()');


        if($model->save())
        {
            Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Video uploaded.</div>'
  );
            return $this->redirect(['index']);
        }
        else
        {
            Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Something went wrong and Video uploading failed.</div>'
  );
            return $this->render('index', [
                      'model' => $model,'searchModel' => $searchModel,
                  'dataProvider' => $dataProvider,
                 ]);
        }

        } else {
            return $this->render('index', [
                'model' => $model,
            ]);
        }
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
        if(Yii::$app->user->can('/academics/videolecture/update')&& ($model->created_by == \Yii::$app->user->identity->id)) {
        //$model = $this->findModel($id);
    $searchModel = new VideolectureSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
        $model->attributes = $_POST['Videolecture'];
        $model->reviewed_by = Yii::$app->getid->getId();
        $model->reviewed_at= new \yii\db\Expression('NOW()');

                
        if($model->save())
        {
            Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Video updated.</div>'
  );
            return $this->redirect(['index']);
        }
        else
        {
            Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Something went wrong and Video update failed.</div>'
  );
            return $this->render('index', [
                'model' => $model,'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                ]);
        }
            
        } else {
            return $this->render('index', [
                'model' => $model,'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            ]);
        }
    }

    else
    {
        Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> You are not authorized to do so.</div>'
  );
        return $this->redirect(['index']);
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
         $model = Videolecture::findOne($id);
        if(Yii::$app->user->can('/academics/videolecture/delete') && ($model->created_by == \Yii::$app->user->identity->id)) {
    //$model = Videolecture::findOne($id);
    $model->is_status = 2;
    $model->reviewed_by = Yii::$app->getid->getId();
    $model->reviewed_at= new \yii\db\Expression('NOW()');
    $model->save();

        return $this->redirect(['index']);
    }
    else
    {
        Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> You are not authorized to do so.</div>'
  );
        return $this->redirect(['index']);
    }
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
        if (($model = Videolecture::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
