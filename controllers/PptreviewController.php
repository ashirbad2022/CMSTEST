<?php

/**
 * @package EduSec.modules.course.controllers 
 */

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\Pptreview;
use app\modules\academics\models\PptreviewSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\components\GetUserId;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use yii\web\HttpException;
use pheme\grid\actions\ToggleAction;


class PptreviewController extends Controller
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
		    'modelClass' => 'app\modules\academics\models\Pptreview',
		    'attribute' => 'lessonplan_docs_status',
		    // Uncomment to enable flash messages
		    'setFlash' => true,
		],
	    ];
    }
     public function actionChangeStatus( $ppt_doc_id)
    {
    $model = \app\modules\academics\models\LessonplanDocs::find()->where(['lessonplan_docs_id' => $ppt_doc_id])->one();
    if($_REQUEST['d_status'] == 'APPROVED' && !empty($model))
        $model->lessonplan_docs_status = 1;
    else if($_REQUEST['d_status'] == 'DISAPPROVED' && !empty($model))
        $model->lessonplan_docs_status = 2;
    else
        $model->lessonplan_docs_status = 0;
        $model->reviewed_at = new \yii\db\Expression('NOW()');
        $model->reviewed_by = Yii::$app->getid->getId();
        $model->save(false);

        return $this->redirect(['pptreview/index']);
    }
    /**
     * Lists all Courses models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new PptreviewSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Courses model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

	if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
              	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
         }
        if ($model->load(Yii::$app->request->post())) {

		$model->attributes = $_POST['Pptreview'];
		$model->reviewed_at = new \yii\db\Expression('NOW()');
		$model->reviewed_by = Yii::$app->getid->getId();
		$model->save();
		return $this->redirect(['view', 'id' => $model->lessonplan_docs_id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

   
    /**
     * Finds the Courses model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Courses the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Pptreview::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
    public function actionDocsDownload( $ppt_doc_id )
    {
    $path = Yii::getAlias('@webroot') . '/data/lessonplan_docs/';
    $model = \app\modules\academics\models\LessonplanDocs::find()->where(['lessonplan_docs_id' => $ppt_doc_id])->one();
    $file = $path.$model->lessonplan_docs_path;
    $ext = substr(strrchr($model->lessonplan_docs_path,'.'),1);

    if(!empty($model) && file_exists($file)) {
        return Yii::$app->response->sendFile($file, date('Y-m-dHis').".".$ext);
    }
    else
        throw new NotFoundHttpException('The requested page does not exist.');

    }
}
