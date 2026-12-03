<?php

namespace app\modules\academics\controllers;

use app\modules\academics\models\FfQuestions;
use app\modules\academics\models\FfQuestionsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\db\Expression;
use Yii;


class FfQuestionsController extends Controller
{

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

    public function actionIndex()
    {
        $searchModel = new FfQuestionsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


public function actionCreate()
{
    $model = new FfQuestions();

    if ($this->request->isPost) {
        if ($model->load($this->request->post())) {

            $model->created_by = Yii::$app->user->id;
            $model->created_at = new Expression('NOW()');

            // keep update fields clean on create (optional)
            $model->updated_by = null;
            $model->updated_at = null;

            if ($model->save(false)) {
                return $this->redirect(['index']);
            }
        }
    } else {
        $model->loadDefaultValues();
    }

    return $this->render('create', ['model' => $model]);
}

public function actionUpdate($question_id)
{
    $model = $this->findModel($question_id);

    if ($this->request->isPost && $model->load($this->request->post())) {

        $model->updated_by = Yii::$app->user->id;
        $model->updated_at = new Expression('NOW()');

        if ($model->save(false)) {
            return $this->redirect(['index']);
        }
    }

    return $this->render('update', ['model' => $model]);
}

   
    public function actionDelete($question_id)
    {
        $this->findModel($question_id)->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($question_id)
    {
        if (($model = FfQuestions::findOne(['question_id' => $question_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
