<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\Lessonplan;
use app\modules\academics\models\Subjectteacherdeleted;
use app\modules\academics\models\SubjectteacherdeletedSearch;
use app\modules\academics\models\SectionHouseSubjectTeacherdeleted;
use app\modules\academics\models\SectionHouseSubjectTeacherdeletedSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;

/**
 * SubjectteacherController implements the CRUD actions for Subjectteacher model.
 */
class UndeleteController extends Controller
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
     * Lists all Subjectteacher models.
     * @return mixed
     */
    public function actionSubjectteacher()
    {
        $searchModel = new SubjectteacherdeletedSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Subjectteacherdeleted();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

    public function actionTeacherallotment()
    {
        $searchModel = new SectionHouseSubjectTeacherdeletedSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new SectionHouseSubjectTeacherdeleted();
        return $this->render('view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

    

    /**
     * Deletes an existing Subjectteacher model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUndelete($id)
    {
    $model = Subjectteacherdeleted::findOne($id);
    $model->is_status = 0;
    $model->updated_by = Yii::$app->getid->getId();
    $model->updated_at= new \yii\db\Expression('NOW()');
    if ($model->save())
    {
        Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Teacher - Subject Allotment Restored.</div>'
  );
    }

        return $this->redirect(['subjectteacher']);
    }

     public function actionRestore($id)
    {
    $model = SectionHouseSubjectTeacherdeleted::findOne($id);
    $model->is_status = 0;
    $model->updated_by = Yii::$app->getid->getId();
    $model->updated_at= new \yii\db\Expression('NOW()');
    if ($model->save(false))
    {
        Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Teacher - Class Allotment Restored.</div>'
  );
    }
    else
    {
        Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Unable to Restore. Please try again.</div>'
  );
    }

        return $this->redirect(['teacherallotment']);
    }


}
