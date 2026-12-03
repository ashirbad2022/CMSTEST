<?php

namespace app\modules\academics\controllers;

use app\modules\academics\models\LessonplanDetail;
use app\modules\academics\models\LessonplanDocs;
use Yii;
use app\modules\academics\models\Lessonplan;
use app\modules\academics\models\Lessonplans;
use app\modules\academics\models\LessonplanExcel;
use app\modules\academics\models\Lessonplansnew;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\web\UploadedFile;
use yii\widgets\ActiveForm;
use yii\widgets\FileInput;
use app\models\Page;
use himiklab\handsontable\actions\HandsontableActiveAction;
use yii\caching\DbDependency;
/**
 * ReceiptController implements the CRUD actions for Receipt model.
 */
class LessonplanController extends Controller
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
     * Lists all Receipt models.
     * @return mixed
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Lessonplan::find()->joinWith('subjectBy')->orderBy(['(subject_name)' => SORT_ASC]),
            //if any problem occured remove order by above
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionQuickView($id)
    {
        return $this->render('quick_view', [
            'id' => $id,
        ]);
    }

    /**
     * Displays a single Receipt model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $lessonplans = new Lessonplans();
        return $this->render('view', [
            'model' => $this->findModel($id), 'lessonplans' => $lessonplans,
        ]);
    }

    /**
     * Creates a new Receipt model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Lessonplan();
        $modelDetails = [];

        $formDetails = Yii::$app->request->post('LessonplanDetail', []);
        foreach ($formDetails as $i => $formDetail) {
            $modelDetail = new LessonplanDetail(['scenario' => LessonplanDetail::SCENARIO_BATCH_UPDATE]);
            $modelDetail->setAttributes($formDetail);
            $modelDetails[] = $modelDetail;
        }

        //handling if the addRow button has been pressed
        if (Yii::$app->request->post('addRow') == 'true') {
            $model->load(Yii::$app->request->post());
            $modelDetails[] = new LessonplanDetail(['scenario' => LessonplanDetail::SCENARIO_BATCH_UPDATE]);
            return $this->render('create', [
                'model' => $model,
                'modelDetails' => $modelDetails
            ]);
        }

        if ($model->load(Yii::$app->request->post())) {
            if (Model::validateMultiple($modelDetails) && $model->validate()) {
                $model->save();
                foreach($modelDetails as $modelDetail) {
                    $modelDetail->lessonplan_id = $model->id;
                    $modelDetail->save();
                }
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'modelDetails' => $modelDetails
        ]);
    }

    /**
     * Updates an existing Receipt model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $modelDetails = $model->lessonplanDetails;

        $formDetails = Yii::$app->request->post('LessonplanDetail', []);
        foreach ($formDetails as $i => $formDetail) {
            //loading the models if they are not new
            if (isset($formDetail['id']) && isset($formDetail['updateType']) && $formDetail['updateType'] != LessonplanDetail::UPDATE_TYPE_CREATE) {
                //making sure that it is actually a child of the main model
                $modelDetail = LessonplanDetail::findOne(['id' => $formDetail['id'], 'lessonplan_id' => $model->id]);
                $modelDetail->setScenario(LessonplanDetail::SCENARIO_BATCH_UPDATE);
                $modelDetail->setAttributes($formDetail);
                $modelDetails[$i] = $modelDetail;
                //validate here if the modelDetail loaded is valid, and if it can be updated or deleted
            } else {
                $modelDetail = new LessonplanDetail(['scenario' => LessonplanDetail::SCENARIO_BATCH_UPDATE]);
                $modelDetail->setAttributes($formDetail);
                $modelDetails[] = $modelDetail;
            }

        }

        //handling if the addRow button has been pressed
        if (Yii::$app->request->post('addRow') == 'true') {
            $modelDetails[] = new LessonplanDetail(['scenario' => LessonplanDetail::SCENARIO_BATCH_UPDATE]);
            return $this->render('update', [
                'model' => $model,
                'modelDetails' => $modelDetails
            ]);
        }

        if ($model->load(Yii::$app->request->post())) {
            if (Model::validateMultiple($modelDetails) && $model->validate()) {
                $model->save();
                foreach($modelDetails as $modelDetail) {
                    //details that has been flagged for deletion will be deleted
                    if ($modelDetail->updateType == LessonplanDetail::UPDATE_TYPE_DELETE) {
                        LessonplanDocs::deleteAll(['lessonplan_docs_lessonplan_detail_id' => $modelDetail->id]);
                       // $modelDetail->delete();

                $modelDetail->lplan_status = 2;
                $modelDetail->update();
                    } else {
                        //new or updated records go here
                        $modelDetail->lessonplan_id = $model->id;
                        if ($modelDetail->book_page == ''){

                            $modelDetail->book_page='0';
                        }
                        $modelDetail->save();
                    }
                }
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }


        return $this->render('update', [
            'model' => $model,
            'modelDetails' => $modelDetails
        ]);

    }

    /**
     * Deletes an existing Receipt model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        foreach ($model->lessonplanDetails as $modelDetail) {
            $modelDetail->delete();
        }

        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Receipt model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Receipt the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Lessonplan::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }



/**
     * Creates a new StuDocs model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreateppt()
    {
        $modelx = new LessonplanDocs();
        $model = new Lessonplan();

        if ($modelx->load(Yii::$app->request->post())) {

        //$modelx->attributes = $_POST['LessonplanDocs'];
        $modelx->created_by = Yii::$app->getid->getId();
        $modelx->lessonplan_docs_submited_at = new \yii\db\Expression('NOW()');
        $modelx->lessonplan_docs_path = UploadedFile::getInstance($modelx,'lessonplan_docs_path');
        if(!empty($modelx->lessonplan_docs_path))  {
                $ext= substr(strrchr($modelx->lessonplan_docs_path, '.'), 1);
                if($ext != null)
            {
                $newFName = $modelx->lessonplan_docs_lessonplan_detail_id.'-'.mt_rand(1, time()).'.'.$ext;
                
       
        $modelx->lessonplan_docs_path->saveAs(Yii::getAlias('@webroot').'/data/lessonplan_docs/' .$modelx->lessonplan_docs_path=$newFName);

         if($modelx->save()){
        
            $xpost = LessonplanDetail::findOne($modelx->lessonplan_docs_lessonplan_detail_id);
            $xpost->updateCounters(['ppt_status' => 1]);

        //\Yii::$app->db->createCommand()
             //->update('lessonplan_detail', updateCounters(['ppt_status' => 1]), ['id' => $modelx->lessonplan_docs_lessonplan_detail_id])
            // ->execute();
            
                return $this->redirect(['view', 'id' => $modelx->lessonplan_master_id, '#' => 'documents']);
            }
            else
                return $this->redirect(['view', 'id' => $modelx->lessonplan_master_id, '#' => 'documents']);
        }
    }
    else 
            return $this->redirect(['view', 'id' => $modelx->lessonplan_master_id, '#' => 'documents']);

        } else {
            return $this->redirect(['view', 'id' => $modelx->lessonplan_master_id, '#' => 'documents']);
        }
    }
 /**
     * Creates a new LessonplanDocs model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreatepptx()
    {
        $modelx = new LessonplanDocs();
        $model = new Lessonplan();

        $modelx->created_by = Yii::$app->getid->getId();
        $modelx->lessonplan_docs_submited_at= new \yii\db\Expression('NOW()');

        if ($modelx->load(Yii::$app->request->post()) && $modelx->save()) {
if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($modelx);
            }
            \Yii::$app->db->createCommand()
             ->update('lessonplan_detail', ['ppt_status' => 3], ['id' => $modelx->lessonplan_docs_lessonplan_detail_id])
             ->execute();
            
            return $this->redirect(['view', 'id' => $modelx->lessonplan_master_id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

     public function actionDocsDownload( $ppt_id )
    {
    $path = Yii::getAlias('@webroot') . '/data/lessonplan_docs/';
    $model = LessonplanDocs::find()->where(['lessonplan_docs_id' => $ppt_id])->one();
    $file = $path.$model->lessonplan_docs_path;
    $ext = substr(strrchr($model->lessonplan_docs_path,'.'),1);

    if(!empty($model) && file_exists($file)) {
        return Yii::$app->response->sendFile($file, date('Y-m-dHis').".".$ext);
    }
    else
        throw new NotFoundHttpException('The requested page does not exist.');

    }

     public function actionDeleteDoc($ppt_id,$l_id)
    {

    $stu_docs = LessonplanDocs::findOne($ppt_id);
    $path = Yii::getAlias('@webroot') . '/data/lessonplan_docs/';

    if($stu_docs !== NULL) {
        unlink($path.$stu_docs->lessonplan_docs_path);
            $stu_docs->delete();
            $xpost = LessonplanDetail::findOne($stu_docs->lessonplan_docs_lessonplan_detail_id);
            $xpost->updateCounters(['ppt_status' => -1]);
    }
    else
        throw new NotFoundHttpException('The requested page does not exist.');

        return $this->redirect(['view', 'id' => $l_id, '#' => 'documents']);
    }


public function actions() {
    
return [
    'exceltest' => [
        'class' => HandsontableActiveAction::className(),
        'model' => LessonplanExcel::className(),
        'isChangeable' => true,
        
    ],
];
} 

}
