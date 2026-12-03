<?php

namespace app\modules\academics\controllers;

use app\modules\academics\models\FfFeedbackAnswers;
use app\modules\academics\models\FfFeedbackAnswersSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * FfFeedbackAnswersController implements the CRUD actions for FfFeedbackAnswers model.
 */
class FfFeedbackAnswersController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all FfFeedbackAnswers models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FfFeedbackAnswersSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single FfFeedbackAnswers model.
     * @param int $answer_id Answer ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($answer_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($answer_id),
        ]);
    }

    /**
     * Creates a new FfFeedbackAnswers model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new FfFeedbackAnswers();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'answer_id' => $model->answer_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing FfFeedbackAnswers model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $answer_id Answer ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($answer_id)
    {
        $model = $this->findModel($answer_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'answer_id' => $model->answer_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing FfFeedbackAnswers model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $answer_id Answer ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($answer_id)
    {
        $this->findModel($answer_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the FfFeedbackAnswers model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $answer_id Answer ID
     * @return FfFeedbackAnswers the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($answer_id)
    {
        if (($model = FfFeedbackAnswers::findOne(['answer_id' => $answer_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
