<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\SemesterDefined;
use app\modules\academics\models\SemesterdefinedSearch;
use app\modules\academics\models\Timetablemaster;
use app\modules\academics\models\TimetablemasterSearch;
use app\modules\academics\models\OnlineInfo;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use yii\helpers\ArrayHelper;
use kartik\grid\EditableColumnAction;
/**
 * SemesterdefinedController implements the CRUD actions for Semesterdefined model.
 */
class OnlinetimetableController extends Controller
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
     * Lists all Semesterdefined models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SemesterdefinedSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['is_active'=>'0']);
        $model = new Semesterdefined();
        return $this->render('index', [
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
        $model = OnlineInfo::findOne($id);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
        $model->attributes = $_POST['OnlineInfo'];
        $model->updated_by = Yii::$app->getid->getId();
        $model->updated_at= new \yii\db\Expression('NOW()');
        $model->ot_from=date("H:i", strtotime($model->ot_from));
		$model->ot_to=date("H:i", strtotime($model->ot_to));

                
        if($model->save())
        {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Updated.</div>'
  );
            return $this->redirect(['index']);
        }
            
        else
            return $this->render('update', [
                'model' => $model
                ]);
            
        } else {
            return $this->render('update', [
                'model' => $model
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
       $model = OnlineInfo::findOne($id);
    $model->is_status = 2;
    $model->updated_by = Yii::$app->getid->getId();
    $model->updated_at= new \yii\db\Expression('NOW()');
    if($model->save())
    {
        Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Period Removed from Timetable.</div>'
  );
            return $this->redirect(['index']);
    }

        return $this->redirect(['index']);
    }


public function actionOnlinett($id)
    {
       $model = new OnlineInfo();
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
                \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
       	}
       	if ($model->load(Yii::$app->request->post())) {

		$model->attributes = $_POST['OnlineInfo'];
		
		if($_POST['OnlineInfo']['cl_no']=='1')
		{
		  $model1 = new OnlineInfo();
		  $model1->tt_id=$model->tt_id;
		  $model1->ot_day=1;
		  $model1->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id1'];
		  $model1->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id1'];
		  $model1->created_by = Yii::$app->getid->getId();
		  $model1->created_at= new \yii\db\Expression('NOW()');
		  $model1->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model1->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model2 = new OnlineInfo();
		  $model2->tt_id=$model->tt_id;
		  $model2->ot_day=2;
		  $model2->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id2'];
		  $model2->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id2'];
		  $model2->created_by = Yii::$app->getid->getId();
		  $model2->created_at= new \yii\db\Expression('NOW()');
		  $model2->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model2->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model3 = new OnlineInfo();
		  $model3->tt_id=$model->tt_id;
		  $model3->ot_day=3;
		  $model3->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id3'];
		  $model3->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id3'];
		  $model3->created_by = Yii::$app->getid->getId();
		  $model3->created_at= new \yii\db\Expression('NOW()');
		  $model3->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model3->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model4 = new OnlineInfo();
		  $model4->tt_id=$model->tt_id;
		  $model4->ot_day=4;
		  $model4->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id4'];
		  $model4->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id4'];
		  $model4->created_by = Yii::$app->getid->getId();
		  $model4->created_at= new \yii\db\Expression('NOW()');
		  $model4->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model4->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model5 = new OnlineInfo();
		  $model5->tt_id=$model->tt_id;
		  $model5->ot_day=5;
		  $model5->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id5'];
		  $model5->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id5'];
		  $model5->created_by = Yii::$app->getid->getId();
		  $model5->created_at= new \yii\db\Expression('NOW()');
		  $model5->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model5->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model6 = new OnlineInfo();
		  $model6->tt_id=$model->tt_id;
		  $model6->ot_day=6;
		  $model6->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id6'];
		  $model6->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id6'];
		  $model6->created_by = Yii::$app->getid->getId();
		  $model6->created_at= new \yii\db\Expression('NOW()');
		  $model6->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model6->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  
		  $model1->ot_from=date("H:i", strtotime($model1->ot_from));
		$model1->ot_to=date("H:i", strtotime($model1->ot_to));
		$model2->ot_from=date("H:i", strtotime($model2->ot_from));
		$model2->ot_to=date("H:i", strtotime($model2->ot_to));
		$model3->ot_from=date("H:i", strtotime($model3->ot_from));
		$model3->ot_to=date("H:i", strtotime($model3->ot_to));
		$model4->ot_from=date("H:i", strtotime($model4->ot_from));
		$model4->ot_to=date("H:i", strtotime($model4->ot_to));
		$model5->ot_from=date("H:i", strtotime($model5->ot_from));
		$model5->ot_to=date("H:i", strtotime($model5->ot_to));
		$model6->ot_from=date("H:i", strtotime($model6->ot_from));
		$model6->ot_to=date("H:i", strtotime($model6->ot_to));
		  
		$valid=$model1->validate();
		$valid=$model2->validate() && $valid;
		$valid=$model3->validate() && $valid;
		$valid=$model4->validate() && $valid;
		$valid=$model5->validate() && $valid;
		$valid=$model6->validate() && $valid;
		  
		  if($valid)
		{
		  if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['index']);

           }
           else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Authorization Failed!</div>'
  );
            return $this->redirect(['index']);    
           }
		}
		 else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Validation Failed!</div>'
  );
            return $this->redirect(['index']);    
           }
           
		}
		if($_POST['OnlineInfo']['cl_no']=='2')
		{
		  $model1 = new OnlineInfo();
		  $model1->tt_id=$model->tt_id;
		  $model1->ot_day=1;
		  $model1->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id1'];
		  $model1->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id1'];
		  $model1->created_by = Yii::$app->getid->getId();
		  $model1->created_at= new \yii\db\Expression('NOW()');
		  $model1->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model1->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model2 = new OnlineInfo();
		  $model2->tt_id=$model->tt_id;
		  $model2->ot_day=2;
		  $model2->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id2'];
		  $model2->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id2'];
		  $model2->created_by = Yii::$app->getid->getId();
		  $model2->created_at= new \yii\db\Expression('NOW()');
		  $model2->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model2->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model3 = new OnlineInfo();
		  $model3->tt_id=$model->tt_id;
		  $model3->ot_day=3;
		  $model3->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id3'];
		  $model3->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id3'];
		  $model3->created_by = Yii::$app->getid->getId();
		  $model3->created_at= new \yii\db\Expression('NOW()');
		  $model3->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model3->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model4 = new OnlineInfo();
		  $model4->tt_id=$model->tt_id;
		  $model4->ot_day=4;
		  $model4->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id4'];
		  $model4->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id4'];
		  $model4->created_by = Yii::$app->getid->getId();
		  $model4->created_at= new \yii\db\Expression('NOW()');
		  $model4->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model4->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model5 = new OnlineInfo();
		  $model5->tt_id=$model->tt_id;
		  $model5->ot_day=5;
		  $model5->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id5'];
		  $model5->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id5'];
		  $model5->created_by = Yii::$app->getid->getId();
		  $model5->created_at= new \yii\db\Expression('NOW()');
		  $model5->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model5->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model6 = new OnlineInfo();
		  $model6->tt_id=$model->tt_id;
		  $model6->ot_day=6;
		  $model6->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id6'];
		  $model6->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id6'];
		  $model6->created_by = Yii::$app->getid->getId();
		  $model6->created_at= new \yii\db\Expression('NOW()');
		  $model6->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model6->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  
		  $model7 = new OnlineInfo();
		  $model7->tt_id=$model->tt_id;
		  $model7->ot_day=1;
		  $model7->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id12'];
		  $model7->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id12'];
		  $model7->created_by = Yii::$app->getid->getId();
		  $model7->created_at= new \yii\db\Expression('NOW()');
		  $model7->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model7->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model8 = new OnlineInfo();
		  $model8->tt_id=$model->tt_id;
		  $model8->ot_day=2;
		  $model8->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id22'];
		  $model8->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id22'];
		  $model8->created_by = Yii::$app->getid->getId();
		  $model8->created_at= new \yii\db\Expression('NOW()');
		  $model8->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model8->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model9 = new OnlineInfo();
		  $model9->tt_id=$model->tt_id;
		  $model9->ot_day=3;
		  $model9->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id32'];
		  $model9->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id32'];
		  $model9->created_by = Yii::$app->getid->getId();
		  $model9->created_at= new \yii\db\Expression('NOW()');
		  $model9->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model9->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model10 = new OnlineInfo();
		  $model10->tt_id=$model->tt_id;
		  $model10->ot_day=4;
		  $model10->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id42'];
		  $model10->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id42'];
		  $model10->created_by = Yii::$app->getid->getId();
		  $model10->created_at= new \yii\db\Expression('NOW()');
		  $model10->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model10->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model11 = new OnlineInfo();
		  $model11->tt_id=$model->tt_id;
		  $model11->ot_day=5;
		  $model11->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id52'];
		  $model11->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id52'];
		  $model11->created_by = Yii::$app->getid->getId();
		  $model11->created_at= new \yii\db\Expression('NOW()');
		  $model11->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model11->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model12 = new OnlineInfo();
		  $model12->tt_id=$model->tt_id;
		  $model12->ot_day=6;
		  $model12->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id62'];
		  $model12->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id62'];
		  $model12->created_by = Yii::$app->getid->getId();
		  $model12->created_at= new \yii\db\Expression('NOW()');
		  $model12->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model12->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  
		  $model1->ot_from=date("H:i", strtotime($model1->ot_from));
		$model1->ot_to=date("H:i", strtotime($model1->ot_to));
		$model2->ot_from=date("H:i", strtotime($model2->ot_from));
		$model2->ot_to=date("H:i", strtotime($model2->ot_to));
		$model3->ot_from=date("H:i", strtotime($model3->ot_from));
		$model3->ot_to=date("H:i", strtotime($model3->ot_to));
		$model4->ot_from=date("H:i", strtotime($model4->ot_from));
		$model4->ot_to=date("H:i", strtotime($model4->ot_to));
		$model5->ot_from=date("H:i", strtotime($model5->ot_from));
		$model5->ot_to=date("H:i", strtotime($model5->ot_to));
		$model6->ot_from=date("H:i", strtotime($model6->ot_from));
		$model6->ot_to=date("H:i", strtotime($model6->ot_to));
		$model7->ot_from=date("H:i", strtotime($model7->ot_from));
		$model7->ot_to=date("H:i", strtotime($model7->ot_to));
		$model8->ot_from=date("H:i", strtotime($model8->ot_from));
		$model8->ot_to=date("H:i", strtotime($model8->ot_to));
		$model9->ot_from=date("H:i", strtotime($model9->ot_from));
		$model9->ot_to=date("H:i", strtotime($model9->ot_to));
		$model10->ot_from=date("H:i", strtotime($model10->ot_from));
		$model10->ot_to=date("H:i", strtotime($model10->ot_to));
		$model11->ot_from=date("H:i", strtotime($model11->ot_from));
		$model11->ot_to=date("H:i", strtotime($model11->ot_to));
		$model12->ot_from=date("H:i", strtotime($model12->ot_from));
		$model12->ot_to=date("H:i", strtotime($model12->ot_to));
		
		  
		  $valid=$model1->validate();
		$valid=$model2->validate() && $valid;
		$valid=$model3->validate() && $valid;
		$valid=$model4->validate() && $valid;
		$valid=$model5->validate() && $valid;
		$valid=$model6->validate() && $valid;
		$valid=$model7->validate() && $valid;
		$valid=$model8->validate() && $valid;
		$valid=$model9->validate() && $valid;
		$valid=$model10->validate() && $valid;
		$valid=$model11->validate() && $valid;
		$valid=$model12->validate() && $valid;
		  
		  if($valid)
		{
		  if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['index']);

           }
           else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Authorization Failed!</div>'
  );
            return $this->redirect(['index']);    
           }
		}
		 else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Validation Failed!</div>'
  );
            return $this->redirect(['index']);    
           }
		}
		
		if($_POST['OnlineInfo']['cl_no']=='3')
		{
		  $model1 = new OnlineInfo();
		  $model1->tt_id=$model->tt_id;
		  $model1->ot_day=1;
		  $model1->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id1'];
		  $model1->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id1'];
		  $model1->created_by = Yii::$app->getid->getId();
		  $model1->created_at= new \yii\db\Expression('NOW()');
		  $model1->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model1->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model2 = new OnlineInfo();
		  $model2->tt_id=$model->tt_id;
		  $model2->ot_day=2;
		  $model2->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id2'];
		  $model2->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id2'];
		  $model2->created_by = Yii::$app->getid->getId();
		  $model2->created_at= new \yii\db\Expression('NOW()');
		  $model2->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model2->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model3 = new OnlineInfo();
		  $model3->tt_id=$model->tt_id;
		  $model3->ot_day=3;
		  $model3->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id3'];
		  $model3->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id3'];
		  $model3->created_by = Yii::$app->getid->getId();
		  $model3->created_at= new \yii\db\Expression('NOW()');
		  $model3->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model3->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model4 = new OnlineInfo();
		  $model4->tt_id=$model->tt_id;
		  $model4->ot_day=4;
		  $model4->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id4'];
		  $model4->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id4'];
		  $model4->created_by = Yii::$app->getid->getId();
		  $model4->created_at= new \yii\db\Expression('NOW()');
		  $model4->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model4->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model5 = new OnlineInfo();
		  $model5->tt_id=$model->tt_id;
		  $model5->ot_day=5;
		  $model5->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id5'];
		  $model5->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id5'];
		  $model5->created_by = Yii::$app->getid->getId();
		  $model5->created_at= new \yii\db\Expression('NOW()');
		  $model5->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model5->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model6 = new OnlineInfo();
		  $model6->tt_id=$model->tt_id;
		  $model6->ot_day=6;
		  $model6->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id6'];
		  $model6->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id6'];
		  $model6->created_by = Yii::$app->getid->getId();
		  $model6->created_at= new \yii\db\Expression('NOW()');
		  $model6->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model6->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  
		  $model7 = new OnlineInfo();
		  $model7->tt_id=$model->tt_id;
		  $model7->ot_day=1;
		  $model7->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id12'];
		  $model7->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id12'];
		  $model7->created_by = Yii::$app->getid->getId();
		  $model7->created_at= new \yii\db\Expression('NOW()');
		  $model7->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model7->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model8 = new OnlineInfo();
		  $model8->tt_id=$model->tt_id;
		  $model8->ot_day=2;
		  $model8->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id22'];
		  $model8->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id22'];
		  $model8->created_by = Yii::$app->getid->getId();
		  $model8->created_at= new \yii\db\Expression('NOW()');
		  $model8->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model8->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model9 = new OnlineInfo();
		  $model9->tt_id=$model->tt_id;
		  $model9->ot_day=3;
		  $model9->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id32'];
		  $model9->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id32'];
		  $model9->created_by = Yii::$app->getid->getId();
		  $model9->created_at= new \yii\db\Expression('NOW()');
		  $model9->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model9->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model10 = new OnlineInfo();
		  $model10->tt_id=$model->tt_id;
		  $model10->ot_day=4;
		  $model10->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id42'];
		  $model10->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id42'];
		  $model10->created_by = Yii::$app->getid->getId();
		  $model10->created_at= new \yii\db\Expression('NOW()');
		  $model10->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model10->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model11 = new OnlineInfo();
		  $model11->tt_id=$model->tt_id;
		  $model11->ot_day=5;
		  $model11->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id52'];
		  $model11->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id52'];
		  $model11->created_by = Yii::$app->getid->getId();
		  $model11->created_at= new \yii\db\Expression('NOW()');
		  $model11->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model11->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model12 = new OnlineInfo();
		  $model12->tt_id=$model->tt_id;
		  $model12->ot_day=6;
		  $model12->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id62'];
		  $model12->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id62'];
		  $model12->created_by = Yii::$app->getid->getId();
		  $model12->created_at= new \yii\db\Expression('NOW()');
		  $model12->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model12->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  
		  
		  $model13 = new OnlineInfo();
		  $model13->tt_id=$model->tt_id;
		  $model13->ot_day=1;
		  $model13->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id13'];
		  $model13->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id13'];
		  $model13->created_by = Yii::$app->getid->getId();
		  $model13->created_at= new \yii\db\Expression('NOW()');
		  $model13->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model13->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model14 = new OnlineInfo();
		  $model14->tt_id=$model->tt_id;
		  $model14->ot_day=2;
		  $model14->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id23'];
		  $model14->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id23'];
		  $model14->created_by = Yii::$app->getid->getId();
		  $model14->created_at= new \yii\db\Expression('NOW()');
		  $model14->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model14->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model15 = new OnlineInfo();
		  $model15->tt_id=$model->tt_id;
		  $model15->ot_day=3;
		  $model15->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id33'];
		  $model15->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id33'];
		  $model15->created_by = Yii::$app->getid->getId();
		  $model15->created_at= new \yii\db\Expression('NOW()');
		  $model15->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model15->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model16 = new OnlineInfo();
		  $model16->tt_id=$model->tt_id;
		  $model16->ot_day=4;
		  $model16->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id43'];
		  $model16->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id43'];
		  $model16->created_by = Yii::$app->getid->getId();
		  $model16->created_at= new \yii\db\Expression('NOW()');
		  $model16->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model16->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model17 = new OnlineInfo();
		  $model17->tt_id=$model->tt_id;
		  $model17->ot_day=5;
		  $model17->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id53'];
		  $model17->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id53'];
		  $model17->created_by = Yii::$app->getid->getId();
		  $model17->created_at= new \yii\db\Expression('NOW()');
		  $model17->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model17->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model18 = new OnlineInfo();
		  $model18->tt_id=$model->tt_id;
		  $model18->ot_day=6;
		  $model18->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id63'];
		  $model18->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id63'];
		  $model18->created_by = Yii::$app->getid->getId();
		  $model18->created_at= new \yii\db\Expression('NOW()');
		  $model18->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model18->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  
		  $model1->ot_from=date("H:i", strtotime($model1->ot_from));
		$model1->ot_to=date("H:i", strtotime($model1->ot_to));
		$model2->ot_from=date("H:i", strtotime($model2->ot_from));
		$model2->ot_to=date("H:i", strtotime($model2->ot_to));
		$model3->ot_from=date("H:i", strtotime($model3->ot_from));
		$model3->ot_to=date("H:i", strtotime($model3->ot_to));
		$model4->ot_from=date("H:i", strtotime($model4->ot_from));
		$model4->ot_to=date("H:i", strtotime($model4->ot_to));
		$model5->ot_from=date("H:i", strtotime($model5->ot_from));
		$model5->ot_to=date("H:i", strtotime($model5->ot_to));
		$model6->ot_from=date("H:i", strtotime($model6->ot_from));
		$model6->ot_to=date("H:i", strtotime($model6->ot_to));
		$model7->ot_from=date("H:i", strtotime($model7->ot_from));
		$model7->ot_to=date("H:i", strtotime($model7->ot_to));
		$model8->ot_from=date("H:i", strtotime($model8->ot_from));
		$model8->ot_to=date("H:i", strtotime($model8->ot_to));
		$model9->ot_from=date("H:i", strtotime($model9->ot_from));
		$model9->ot_to=date("H:i", strtotime($model9->ot_to));
		$model10->ot_from=date("H:i", strtotime($model10->ot_from));
		$model10->ot_to=date("H:i", strtotime($model10->ot_to));
		$model11->ot_from=date("H:i", strtotime($model11->ot_from));
		$model11->ot_to=date("H:i", strtotime($model11->ot_to));
		$model12->ot_from=date("H:i", strtotime($model12->ot_from));
		$model12->ot_to=date("H:i", strtotime($model12->ot_to));
		$model13->ot_from=date("H:i", strtotime($model13->ot_from));
		$model13->ot_to=date("H:i", strtotime($model13->ot_to));
		$model14->ot_from=date("H:i", strtotime($model14->ot_from));
		$model14->ot_to=date("H:i", strtotime($model14->ot_to));
		$model15->ot_from=date("H:i", strtotime($model15->ot_from));
		$model15->ot_to=date("H:i", strtotime($model15->ot_to));
		$model16->ot_from=date("H:i", strtotime($model16->ot_from));
		$model16->ot_to=date("H:i", strtotime($model16->ot_to));
		$model17->ot_from=date("H:i", strtotime($model17->ot_from));
		$model17->ot_to=date("H:i", strtotime($model17->ot_to));
		$model18->ot_from=date("H:i", strtotime($model18->ot_from));
		$model18->ot_to=date("H:i", strtotime($model18->ot_to));
		
		
		  
		  $valid=$model1->validate();
		$valid=$model2->validate() && $valid;
		$valid=$model3->validate() && $valid;
		$valid=$model4->validate() && $valid;
		$valid=$model5->validate() && $valid;
		$valid=$model6->validate() && $valid;
		$valid=$model7->validate() && $valid;
		$valid=$model8->validate() && $valid;
		$valid=$model9->validate() && $valid;
		$valid=$model10->validate() && $valid;
		$valid=$model11->validate() && $valid;
		$valid=$model12->validate() && $valid;
		$valid=$model13->validate() && $valid;
		$valid=$model14->validate() && $valid;
		$valid=$model15->validate() && $valid;
		$valid=$model16->validate() && $valid;
		$valid=$model17->validate() && $valid;
		$valid=$model18->validate() && $valid;
		
		 if($valid)
		{
		    
		  if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['index']);

           }
           else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Authorization Failed!</div>'
  );
            return $this->redirect(['index']);    
           }
		}
		else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Validation Failed!</div>'
  );
            return $this->redirect(['index']);    
           }
		}
		
		if($_POST['OnlineInfo']['cl_no']=='4')
		{
		  $model1 = new OnlineInfo();
		  $model1->tt_id=$model->tt_id;
		  $model1->ot_day=1;
		  $model1->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id1'];
		  $model1->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id1'];
		  $model1->created_by = Yii::$app->getid->getId();
		  $model1->created_at= new \yii\db\Expression('NOW()');
		  $model1->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model1->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model2 = new OnlineInfo();
		  $model2->tt_id=$model->tt_id;
		  $model2->ot_day=2;
		  $model2->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id2'];
		  $model2->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id2'];
		  $model2->created_by = Yii::$app->getid->getId();
		  $model2->created_at= new \yii\db\Expression('NOW()');
		  $model2->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model2->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model3 = new OnlineInfo();
		  $model3->tt_id=$model->tt_id;
		  $model3->ot_day=3;
		  $model3->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id3'];
		  $model3->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id3'];
		  $model3->created_by = Yii::$app->getid->getId();
		  $model3->created_at= new \yii\db\Expression('NOW()');
		  $model3->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model3->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model4 = new OnlineInfo();
		  $model4->tt_id=$model->tt_id;
		  $model4->ot_day=4;
		  $model4->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id4'];
		  $model4->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id4'];
		  $model4->created_by = Yii::$app->getid->getId();
		  $model4->created_at= new \yii\db\Expression('NOW()');
		  $model4->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model4->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model5 = new OnlineInfo();
		  $model5->tt_id=$model->tt_id;
		  $model5->ot_day=5;
		  $model5->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id5'];
		  $model5->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id5'];
		  $model5->created_by = Yii::$app->getid->getId();
		  $model5->created_at= new \yii\db\Expression('NOW()');
		  $model5->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model5->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model6 = new OnlineInfo();
		  $model6->tt_id=$model->tt_id;
		  $model6->ot_day=6;
		  $model6->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id6'];
		  $model6->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id6'];
		  $model6->created_by = Yii::$app->getid->getId();
		  $model6->created_at= new \yii\db\Expression('NOW()');
		  $model6->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model6->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  
		  $model7 = new OnlineInfo();
		  $model7->tt_id=$model->tt_id;
		  $model7->ot_day=1;
		  $model7->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id12'];
		  $model7->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id12'];
		  $model7->created_by = Yii::$app->getid->getId();
		  $model7->created_at= new \yii\db\Expression('NOW()');
		  $model7->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model7->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model8 = new OnlineInfo();
		  $model8->tt_id=$model->tt_id;
		  $model8->ot_day=2;
		  $model8->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id22'];
		  $model8->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id22'];
		  $model8->created_by = Yii::$app->getid->getId();
		  $model8->created_at= new \yii\db\Expression('NOW()');
		  $model8->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model8->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model9 = new OnlineInfo();
		  $model9->tt_id=$model->tt_id;
		  $model9->ot_day=3;
		  $model9->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id32'];
		  $model9->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id32'];
		  $model9->created_by = Yii::$app->getid->getId();
		  $model9->created_at= new \yii\db\Expression('NOW()');
		  $model9->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model9->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model10 = new OnlineInfo();
		  $model10->tt_id=$model->tt_id;
		  $model10->ot_day=4;
		  $model10->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id42'];
		  $model10->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id42'];
		  $model10->created_by = Yii::$app->getid->getId();
		  $model10->created_at= new \yii\db\Expression('NOW()');
		  $model10->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model10->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model11 = new OnlineInfo();
		  $model11->tt_id=$model->tt_id;
		  $model11->ot_day=5;
		  $model11->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id52'];
		  $model11->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id52'];
		  $model11->created_by = Yii::$app->getid->getId();
		  $model11->created_at= new \yii\db\Expression('NOW()');
		  $model11->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model11->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model12 = new OnlineInfo();
		  $model12->tt_id=$model->tt_id;
		  $model12->ot_day=6;
		  $model12->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id62'];
		  $model12->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id62'];
		  $model12->created_by = Yii::$app->getid->getId();
		  $model12->created_at= new \yii\db\Expression('NOW()');
		  $model12->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model12->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  
		  
		  $model13 = new OnlineInfo();
		  $model13->tt_id=$model->tt_id;
		  $model13->ot_day=1;
		  $model13->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id13'];
		  $model13->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id13'];
		  $model13->created_by = Yii::$app->getid->getId();
		  $model13->created_at= new \yii\db\Expression('NOW()');
		  $model13->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model13->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model14 = new OnlineInfo();
		  $model14->tt_id=$model->tt_id;
		  $model14->ot_day=2;
		  $model14->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id23'];
		  $model14->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id23'];
		  $model14->created_by = Yii::$app->getid->getId();
		  $model14->created_at= new \yii\db\Expression('NOW()');
		  $model14->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model14->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model15 = new OnlineInfo();
		  $model15->tt_id=$model->tt_id;
		  $model15->ot_day=3;
		  $model15->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id33'];
		  $model15->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id33'];
		  $model15->created_by = Yii::$app->getid->getId();
		  $model15->created_at= new \yii\db\Expression('NOW()');
		  $model15->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model15->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model16 = new OnlineInfo();
		  $model16->tt_id=$model->tt_id;
		  $model16->ot_day=4;
		  $model16->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id43'];
		  $model16->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id43'];
		  $model16->created_by = Yii::$app->getid->getId();
		  $model16->created_at= new \yii\db\Expression('NOW()');
		  $model16->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model16->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model17 = new OnlineInfo();
		  $model17->tt_id=$model->tt_id;
		  $model17->ot_day=5;
		  $model17->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id53'];
		  $model17->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id53'];
		  $model17->created_by = Yii::$app->getid->getId();
		  $model17->created_at= new \yii\db\Expression('NOW()');
		  $model17->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model17->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model18 = new OnlineInfo();
		  $model18->tt_id=$model->tt_id;
		  $model18->ot_day=6;
		  $model18->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id63'];
		  $model18->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id63'];
		  $model18->created_by = Yii::$app->getid->getId();
		  $model18->created_at= new \yii\db\Expression('NOW()');
		  $model18->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model18->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  
		  $model19 = new OnlineInfo();
		  $model19->tt_id=$model->tt_id;
		  $model19->ot_day=1;
		  $model19->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id14'];
		  $model19->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id14'];
		  $model19->created_by = Yii::$app->getid->getId();
		  $model19->created_at= new \yii\db\Expression('NOW()');
		  $model19->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model19->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  $model20 = new OnlineInfo();
		  $model20->tt_id=$model->tt_id;
		  $model20->ot_day=2;
		  $model20->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id24'];
		  $model20->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id24'];
		  $model20->created_by = Yii::$app->getid->getId();
		  $model20->created_at= new \yii\db\Expression('NOW()');
		  $model20->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model20->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  $model21 = new OnlineInfo();
		  $model21->tt_id=$model->tt_id;
		  $model21->ot_day=3;
		  $model21->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id34'];
		  $model21->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id34'];
		  $model21->created_by = Yii::$app->getid->getId();
		  $model21->created_at= new \yii\db\Expression('NOW()');
		  $model21->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model21->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  $model22 = new OnlineInfo();
		  $model22->tt_id=$model->tt_id;
		  $model22->ot_day=4;
		  $model22->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id44'];
		  $model22->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id44'];
		  $model22->created_by = Yii::$app->getid->getId();
		  $model22->created_at= new \yii\db\Expression('NOW()');
		  $model22->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model22->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  $model23 = new OnlineInfo();
		  $model23->tt_id=$model->tt_id;
		  $model23->ot_day=5;
		  $model23->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id54'];
		  $model23->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id54'];
		  $model23->created_by = Yii::$app->getid->getId();
		  $model23->created_at= new \yii\db\Expression('NOW()');
		  $model23->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model23->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  $model24 = new OnlineInfo();
		  $model24->tt_id=$model->tt_id;
		  $model24->ot_day=6;
		  $model24->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id64'];
		  $model24->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id64'];
		  $model24->created_by = Yii::$app->getid->getId();
		  $model24->created_at= new \yii\db\Expression('NOW()');
		  $model24->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model24->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  
		  $model1->ot_from=date("H:i", strtotime($model1->ot_from));
		$model1->ot_to=date("H:i", strtotime($model1->ot_to));
		$model2->ot_from=date("H:i", strtotime($model2->ot_from));
		$model2->ot_to=date("H:i", strtotime($model2->ot_to));
		$model3->ot_from=date("H:i", strtotime($model3->ot_from));
		$model3->ot_to=date("H:i", strtotime($model3->ot_to));
		$model4->ot_from=date("H:i", strtotime($model4->ot_from));
		$model4->ot_to=date("H:i", strtotime($model4->ot_to));
		$model5->ot_from=date("H:i", strtotime($model5->ot_from));
		$model5->ot_to=date("H:i", strtotime($model5->ot_to));
		$model6->ot_from=date("H:i", strtotime($model6->ot_from));
		$model6->ot_to=date("H:i", strtotime($model6->ot_to));
		$model7->ot_from=date("H:i", strtotime($model7->ot_from));
		$model7->ot_to=date("H:i", strtotime($model7->ot_to));
		$model8->ot_from=date("H:i", strtotime($model8->ot_from));
		$model8->ot_to=date("H:i", strtotime($model8->ot_to));
		$model9->ot_from=date("H:i", strtotime($model9->ot_from));
		$model9->ot_to=date("H:i", strtotime($model9->ot_to));
		$model10->ot_from=date("H:i", strtotime($model10->ot_from));
		$model10->ot_to=date("H:i", strtotime($model10->ot_to));
		$model11->ot_from=date("H:i", strtotime($model11->ot_from));
		$model11->ot_to=date("H:i", strtotime($model11->ot_to));
		$model12->ot_from=date("H:i", strtotime($model12->ot_from));
		$model12->ot_to=date("H:i", strtotime($model12->ot_to));
		$model13->ot_from=date("H:i", strtotime($model13->ot_from));
		$model13->ot_to=date("H:i", strtotime($model13->ot_to));
		$model14->ot_from=date("H:i", strtotime($model14->ot_from));
		$model14->ot_to=date("H:i", strtotime($model14->ot_to));
		$model15->ot_from=date("H:i", strtotime($model15->ot_from));
		$model15->ot_to=date("H:i", strtotime($model15->ot_to));
		$model16->ot_from=date("H:i", strtotime($model16->ot_from));
		$model16->ot_to=date("H:i", strtotime($model16->ot_to));
		$model17->ot_from=date("H:i", strtotime($model17->ot_from));
		$model17->ot_to=date("H:i", strtotime($model17->ot_to));
		$model18->ot_from=date("H:i", strtotime($model18->ot_from));
		$model18->ot_to=date("H:i", strtotime($model18->ot_to));
		$model19->ot_from=date("H:i", strtotime($model19->ot_from));
		$model19->ot_to=date("H:i", strtotime($model19->ot_to));
		$model20->ot_from=date("H:i", strtotime($model20->ot_from));
		$model20->ot_to=date("H:i", strtotime($model20->ot_to));
		$model21->ot_from=date("H:i", strtotime($model21->ot_from));
		$model21->ot_to=date("H:i", strtotime($model21->ot_to));
		$model22->ot_from=date("H:i", strtotime($model22->ot_from));
		$model22->ot_to=date("H:i", strtotime($model22->ot_to));
		$model23->ot_from=date("H:i", strtotime($model23->ot_from));
		$model23->ot_to=date("H:i", strtotime($model23->ot_to));
		$model24->ot_from=date("H:i", strtotime($model24->ot_from));
		$model24->ot_to=date("H:i", strtotime($model24->ot_to));
		
		
		  
		  $valid=$model1->validate();
		$valid=$model2->validate() && $valid;
		$valid=$model3->validate() && $valid;
		$valid=$model4->validate() && $valid;
		$valid=$model5->validate() && $valid;
		$valid=$model6->validate() && $valid;
		$valid=$model7->validate() && $valid;
		$valid=$model8->validate() && $valid;
		$valid=$model9->validate() && $valid;
		$valid=$model10->validate() && $valid;
		$valid=$model11->validate() && $valid;
		$valid=$model12->validate() && $valid;
		$valid=$model13->validate() && $valid;
		$valid=$model14->validate() && $valid;
		$valid=$model15->validate() && $valid;
		$valid=$model16->validate() && $valid;
		$valid=$model17->validate() && $valid;
		$valid=$model18->validate() && $valid;
		$valid=$model19->validate() && $valid;
		$valid=$model20->validate() && $valid;
		$valid=$model21->validate() && $valid;
		$valid=$model22->validate() && $valid;
		$valid=$model23->validate() && $valid;
		$valid=$model24->validate() && $valid;
		
		
		 if($valid)
		{
		  
		  if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save() AND $model19->save() AND $model20->save() AND $model21->save() AND $model22->save() AND $model23->save() AND $model24->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['index']);

           }
           else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Authorization Failed!</div>'
  );
            return $this->redirect(['index']);    
           }
		}
		else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Validation Failed!</div>'
  );
            return $this->redirect(['index']);    
           }
		}
		
		
		if($_POST['OnlineInfo']['cl_no']=='5')
		{
		  $model1 = new OnlineInfo();
		  $model1->tt_id=$model->tt_id;
		  $model1->ot_day=1;
		  $model1->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id1'];
		  $model1->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id1'];
		  $model1->created_by = Yii::$app->getid->getId();
		  $model1->created_at= new \yii\db\Expression('NOW()');
		  $model1->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model1->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model2 = new OnlineInfo();
		  $model2->tt_id=$model->tt_id;
		  $model2->ot_day=2;
		  $model2->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id2'];
		  $model2->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id2'];
		  $model2->created_by = Yii::$app->getid->getId();
		  $model2->created_at= new \yii\db\Expression('NOW()');
		  $model2->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model2->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model3 = new OnlineInfo();
		  $model3->tt_id=$model->tt_id;
		  $model3->ot_day=3;
		  $model3->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id3'];
		  $model3->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id3'];
		  $model3->created_by = Yii::$app->getid->getId();
		  $model3->created_at= new \yii\db\Expression('NOW()');
		  $model3->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model3->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model4 = new OnlineInfo();
		  $model4->tt_id=$model->tt_id;
		  $model4->ot_day=4;
		  $model4->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id4'];
		  $model4->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id4'];
		  $model4->created_by = Yii::$app->getid->getId();
		  $model4->created_at= new \yii\db\Expression('NOW()');
		  $model4->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model4->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model5 = new OnlineInfo();
		  $model5->tt_id=$model->tt_id;
		  $model5->ot_day=5;
		  $model5->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id5'];
		  $model5->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id5'];
		  $model5->created_by = Yii::$app->getid->getId();
		  $model5->created_at= new \yii\db\Expression('NOW()');
		  $model5->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model5->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  $model6 = new OnlineInfo();
		  $model6->tt_id=$model->tt_id;
		  $model6->ot_day=6;
		  $model6->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id6'];
		  $model6->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id6'];
		  $model6->created_by = Yii::$app->getid->getId();
		  $model6->created_at= new \yii\db\Expression('NOW()');
		  $model6->ot_from=$_POST['OnlineInfo']['ot_from1'];
		  $model6->ot_to=$_POST['OnlineInfo']['ot_to1'];
		  
		  $model7 = new OnlineInfo();
		  $model7->tt_id=$model->tt_id;
		  $model7->ot_day=1;
		  $model7->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id12'];
		  $model7->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id12'];
		  $model7->created_by = Yii::$app->getid->getId();
		  $model7->created_at= new \yii\db\Expression('NOW()');
		  $model7->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model7->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model8 = new OnlineInfo();
		  $model8->tt_id=$model->tt_id;
		  $model8->ot_day=2;
		  $model8->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id22'];
		  $model8->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id22'];
		  $model8->created_by = Yii::$app->getid->getId();
		  $model8->created_at= new \yii\db\Expression('NOW()');
		  $model8->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model8->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model9 = new OnlineInfo();
		  $model9->tt_id=$model->tt_id;
		  $model9->ot_day=3;
		  $model9->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id32'];
		  $model9->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id32'];
		  $model9->created_by = Yii::$app->getid->getId();
		  $model9->created_at= new \yii\db\Expression('NOW()');
		  $model9->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model9->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model10 = new OnlineInfo();
		  $model10->tt_id=$model->tt_id;
		  $model10->ot_day=4;
		  $model10->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id42'];
		  $model10->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id42'];
		  $model10->created_by = Yii::$app->getid->getId();
		  $model10->created_at= new \yii\db\Expression('NOW()');
		  $model10->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model10->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model11 = new OnlineInfo();
		  $model11->tt_id=$model->tt_id;
		  $model11->ot_day=5;
		  $model11->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id52'];
		  $model11->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id52'];
		  $model11->created_by = Yii::$app->getid->getId();
		  $model11->created_at= new \yii\db\Expression('NOW()');
		  $model11->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model11->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  $model12 = new OnlineInfo();
		  $model12->tt_id=$model->tt_id;
		  $model12->ot_day=6;
		  $model12->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id62'];
		  $model12->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id62'];
		  $model12->created_by = Yii::$app->getid->getId();
		  $model12->created_at= new \yii\db\Expression('NOW()');
		  $model12->ot_from=$_POST['OnlineInfo']['ot_from2'];
		  $model12->ot_to=$_POST['OnlineInfo']['ot_to2'];
		  
		  
		  $model13 = new OnlineInfo();
		  $model13->tt_id=$model->tt_id;
		  $model13->ot_day=1;
		  $model13->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id13'];
		  $model13->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id13'];
		  $model13->created_by = Yii::$app->getid->getId();
		  $model13->created_at= new \yii\db\Expression('NOW()');
		  $model13->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model13->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model14 = new OnlineInfo();
		  $model14->tt_id=$model->tt_id;
		  $model14->ot_day=2;
		  $model14->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id23'];
		  $model14->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id23'];
		  $model14->created_by = Yii::$app->getid->getId();
		  $model14->created_at= new \yii\db\Expression('NOW()');
		  $model14->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model14->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model15 = new OnlineInfo();
		  $model15->tt_id=$model->tt_id;
		  $model15->ot_day=3;
		  $model15->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id33'];
		  $model15->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id33'];
		  $model15->created_by = Yii::$app->getid->getId();
		  $model15->created_at= new \yii\db\Expression('NOW()');
		  $model15->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model15->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model16 = new OnlineInfo();
		  $model16->tt_id=$model->tt_id;
		  $model16->ot_day=4;
		  $model16->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id43'];
		  $model16->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id43'];
		  $model16->created_by = Yii::$app->getid->getId();
		  $model16->created_at= new \yii\db\Expression('NOW()');
		  $model16->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model16->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model17 = new OnlineInfo();
		  $model17->tt_id=$model->tt_id;
		  $model17->ot_day=5;
		  $model17->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id53'];
		  $model17->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id53'];
		  $model17->created_by = Yii::$app->getid->getId();
		  $model17->created_at= new \yii\db\Expression('NOW()');
		  $model17->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model17->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  $model18 = new OnlineInfo();
		  $model18->tt_id=$model->tt_id;
		  $model18->ot_day=6;
		  $model18->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id63'];
		  $model18->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id63'];
		  $model18->created_by = Yii::$app->getid->getId();
		  $model18->created_at= new \yii\db\Expression('NOW()');
		  $model18->ot_from=$_POST['OnlineInfo']['ot_from3'];
		  $model18->ot_to=$_POST['OnlineInfo']['ot_to3'];
		  
		  $model19 = new OnlineInfo();
		  $model19->tt_id=$model->tt_id;
		  $model19->ot_day=1;
		  $model19->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id14'];
		  $model19->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id14'];
		  $model19->created_by = Yii::$app->getid->getId();
		  $model19->created_at= new \yii\db\Expression('NOW()');
		  $model19->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model19->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  $model20 = new OnlineInfo();
		  $model20->tt_id=$model->tt_id;
		  $model20->ot_day=2;
		  $model20->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id24'];
		  $model20->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id24'];
		  $model20->created_by = Yii::$app->getid->getId();
		  $model20->created_at= new \yii\db\Expression('NOW()');
		  $model20->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model20->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  $model21 = new OnlineInfo();
		  $model21->tt_id=$model->tt_id;
		  $model21->ot_day=3;
		  $model21->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id34'];
		  $model21->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id34'];
		  $model21->created_by = Yii::$app->getid->getId();
		  $model21->created_at= new \yii\db\Expression('NOW()');
		  $model21->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model21->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  $model22 = new OnlineInfo();
		  $model22->tt_id=$model->tt_id;
		  $model22->ot_day=4;
		  $model22->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id44'];
		  $model22->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id44'];
		  $model22->created_by = Yii::$app->getid->getId();
		  $model22->created_at= new \yii\db\Expression('NOW()');
		  $model22->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model22->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  $model23 = new OnlineInfo();
		  $model23->tt_id=$model->tt_id;
		  $model23->ot_day=5;
		  $model23->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id54'];
		  $model23->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id54'];
		  $model23->created_by = Yii::$app->getid->getId();
		  $model23->created_at= new \yii\db\Expression('NOW()');
		  $model23->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model23->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  $model24 = new OnlineInfo();
		  $model24->tt_id=$model->tt_id;
		  $model24->ot_day=6;
		  $model24->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id64'];
		  $model24->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id64'];
		  $model24->created_by = Yii::$app->getid->getId();
		  $model24->created_at= new \yii\db\Expression('NOW()');
		  $model24->ot_from=$_POST['OnlineInfo']['ot_from4'];
		  $model24->ot_to=$_POST['OnlineInfo']['ot_to4'];
		  
		  
		  $model25 = new OnlineInfo();
		  $model25->tt_id=$model->tt_id;
		  $model25->ot_day=1;
		  $model25->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id15'];
		  $model25->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id15'];
		  $model25->created_by = Yii::$app->getid->getId();
		  $model25->created_at= new \yii\db\Expression('NOW()');
		  $model25->ot_from=$_POST['OnlineInfo']['ot_from5'];
		  $model25->ot_to=$_POST['OnlineInfo']['ot_to5'];
		  $model26 = new OnlineInfo();
		  $model26->tt_id=$model->tt_id;
		  $model26->ot_day=2;
		  $model26->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id25'];
		  $model26->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id25'];
		  $model26->created_by = Yii::$app->getid->getId();
		  $model26->created_at= new \yii\db\Expression('NOW()');
		  $model26->ot_from=$_POST['OnlineInfo']['ot_from5'];
		  $model26->ot_to=$_POST['OnlineInfo']['ot_to5'];
		  $model27 = new OnlineInfo();
		  $model27->tt_id=$model->tt_id;
		  $model27->ot_day=3;
		  $model27->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id35'];
		  $model27->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id35'];
		  $model27->created_by = Yii::$app->getid->getId();
		  $model27->created_at= new \yii\db\Expression('NOW()');
		  $model27->ot_from=$_POST['OnlineInfo']['ot_from5'];
		  $model27->ot_to=$_POST['OnlineInfo']['ot_to5'];
		  $model28 = new OnlineInfo();
		  $model28->tt_id=$model->tt_id;
		  $model28->ot_day=4;
		  $model28->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id45'];
		  $model28->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id45'];
		  $model28->created_by = Yii::$app->getid->getId();
		  $model28->created_at= new \yii\db\Expression('NOW()');
		  $model28->ot_from=$_POST['OnlineInfo']['ot_from5'];
		  $model28->ot_to=$_POST['OnlineInfo']['ot_to5'];
		  $model29 = new OnlineInfo();
		  $model29->tt_id=$model->tt_id;
		  $model29->ot_day=5;
		  $model29->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id55'];
		  $model29->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id55'];
		  $model29->created_by = Yii::$app->getid->getId();
		  $model29->created_at= new \yii\db\Expression('NOW()');
		  $model29->ot_from=$_POST['OnlineInfo']['ot_from5'];
		  $model29->ot_to=$_POST['OnlineInfo']['ot_to5'];
		  $model30 = new OnlineInfo();
		  $model30->tt_id=$model->tt_id;
		  $model30->ot_day=6;
		  $model30->ot_subject_id=$_POST['OnlineInfo']['ot_subject_id65'];
		  $model30->ot_teacher_id=$_POST['OnlineInfo']['ot_teacher_id65'];
		  $model30->created_by = Yii::$app->getid->getId();
		  $model30->created_at= new \yii\db\Expression('NOW()');
		  $model30->ot_from=$_POST['OnlineInfo']['ot_from5'];
		  $model30->ot_to=$_POST['OnlineInfo']['ot_to5'];
		  
		  $model1->ot_from=date("H:i", strtotime($model1->ot_from));
		$model1->ot_to=date("H:i", strtotime($model1->ot_to));
		$model2->ot_from=date("H:i", strtotime($model2->ot_from));
		$model2->ot_to=date("H:i", strtotime($model2->ot_to));
		$model3->ot_from=date("H:i", strtotime($model3->ot_from));
		$model3->ot_to=date("H:i", strtotime($model3->ot_to));
		$model4->ot_from=date("H:i", strtotime($model4->ot_from));
		$model4->ot_to=date("H:i", strtotime($model4->ot_to));
		$model5->ot_from=date("H:i", strtotime($model5->ot_from));
		$model5->ot_to=date("H:i", strtotime($model5->ot_to));
		$model6->ot_from=date("H:i", strtotime($model6->ot_from));
		$model6->ot_to=date("H:i", strtotime($model6->ot_to));
		$model7->ot_from=date("H:i", strtotime($model7->ot_from));
		$model7->ot_to=date("H:i", strtotime($model7->ot_to));
		$model8->ot_from=date("H:i", strtotime($model8->ot_from));
		$model8->ot_to=date("H:i", strtotime($model8->ot_to));
		$model9->ot_from=date("H:i", strtotime($model9->ot_from));
		$model9->ot_to=date("H:i", strtotime($model9->ot_to));
		$model10->ot_from=date("H:i", strtotime($model10->ot_from));
		$model10->ot_to=date("H:i", strtotime($model10->ot_to));
		$model11->ot_from=date("H:i", strtotime($model11->ot_from));
		$model11->ot_to=date("H:i", strtotime($model11->ot_to));
		$model12->ot_from=date("H:i", strtotime($model12->ot_from));
		$model12->ot_to=date("H:i", strtotime($model12->ot_to));
		$model13->ot_from=date("H:i", strtotime($model13->ot_from));
		$model13->ot_to=date("H:i", strtotime($model13->ot_to));
		$model14->ot_from=date("H:i", strtotime($model14->ot_from));
		$model14->ot_to=date("H:i", strtotime($model14->ot_to));
		$model15->ot_from=date("H:i", strtotime($model15->ot_from));
		$model15->ot_to=date("H:i", strtotime($model15->ot_to));
		$model16->ot_from=date("H:i", strtotime($model16->ot_from));
		$model16->ot_to=date("H:i", strtotime($model16->ot_to));
		$model17->ot_from=date("H:i", strtotime($model17->ot_from));
		$model17->ot_to=date("H:i", strtotime($model17->ot_to));
		$model18->ot_from=date("H:i", strtotime($model18->ot_from));
		$model18->ot_to=date("H:i", strtotime($model18->ot_to));
		$model19->ot_from=date("H:i", strtotime($model19->ot_from));
		$model19->ot_to=date("H:i", strtotime($model19->ot_to));
		$model20->ot_from=date("H:i", strtotime($model20->ot_from));
		$model20->ot_to=date("H:i", strtotime($model20->ot_to));
		$model21->ot_from=date("H:i", strtotime($model21->ot_from));
		$model21->ot_to=date("H:i", strtotime($model21->ot_to));
		$model22->ot_from=date("H:i", strtotime($model22->ot_from));
		$model22->ot_to=date("H:i", strtotime($model22->ot_to));
		$model23->ot_from=date("H:i", strtotime($model23->ot_from));
		$model23->ot_to=date("H:i", strtotime($model23->ot_to));
		$model24->ot_from=date("H:i", strtotime($model24->ot_from));
		$model24->ot_to=date("H:i", strtotime($model24->ot_to));
		$model25->ot_from=date("H:i", strtotime($model25->ot_from));
		$model25->ot_to=date("H:i", strtotime($model25->ot_to));
		$model26->ot_from=date("H:i", strtotime($model26->ot_from));
		$model26->ot_to=date("H:i", strtotime($model26->ot_to));
		$model27->ot_from=date("H:i", strtotime($model27->ot_from));
		$model27->ot_to=date("H:i", strtotime($model27->ot_to));
		$model28->ot_from=date("H:i", strtotime($model28->ot_from));
		$model28->ot_to=date("H:i", strtotime($model28->ot_to));
		$model29->ot_from=date("H:i", strtotime($model29->ot_from));
		$model29->ot_to=date("H:i", strtotime($model29->ot_to));
		$model30->ot_from=date("H:i", strtotime($model30->ot_from));
		$model30->ot_to=date("H:i", strtotime($model30->ot_to));
		  
		  $valid=$model1->validate();
		$valid=$model2->validate() && $valid;
		$valid=$model3->validate() && $valid;
		$valid=$model4->validate() && $valid;
		$valid=$model5->validate() && $valid;
		$valid=$model6->validate() && $valid;
		$valid=$model7->validate() && $valid;
		$valid=$model8->validate() && $valid;
		$valid=$model9->validate() && $valid;
		$valid=$model10->validate() && $valid;
		$valid=$model11->validate() && $valid;
		$valid=$model12->validate() && $valid;
		$valid=$model13->validate() && $valid;
		$valid=$model14->validate() && $valid;
		$valid=$model15->validate() && $valid;
		$valid=$model16->validate() && $valid;
		$valid=$model17->validate() && $valid;
		$valid=$model18->validate() && $valid;
		$valid=$model19->validate() && $valid;
		$valid=$model20->validate() && $valid;
		$valid=$model21->validate() && $valid;
		$valid=$model22->validate() && $valid;
		$valid=$model23->validate() && $valid;
		$valid=$model24->validate() && $valid;
		$valid=$model25->validate() && $valid;
		$valid=$model26->validate() && $valid;
		$valid=$model27->validate() && $valid;
		$valid=$model28->validate() && $valid;
		$valid=$model29->validate() && $valid;
		$valid=$model30->validate() && $valid;
		
		
		
		 if($valid)
		{
		  
		  
		  if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save() AND $model19->save() AND $model20->save() AND $model21->save() AND $model22->save() AND $model23->save() AND $model24->save() AND $model25->save() AND $model26->save() AND $model27->save() AND $model28->save() AND $model29->save() AND $model30->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['index']);

           }
           else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Authorization Failed!</div>'
  );
            return $this->redirect(['index']);    
           }
		}
		else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Validation Failed!</div>'
  );
            return $this->redirect(['index']);    
           }
           
		}
		
		
       	}
       	
         if (Yii::$app->request->isAjax) {
        return $this->renderAjax('online_classes',['itemModel'=>new OnlineInfo(),'iid'=>$id]);
    } else {
        return $this->render('online_classes',['itemModel'=>new OnlineInfo(),'iid'=>$id]);
    }
    }
    /**
     * Finds the Semesterdefined model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Semesterdefined the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
     public function actions()
   {
       return ArrayHelper::merge(parent::actions(), [
           'onlineclassupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => Timetablemaster::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'onlineclasses') {           // selective validation by attribute
                     if ($value>0){
                        return $value;
                    }
                    else
                    {return '<font color="red"><b>0</b></font>'; }        // return formatted value if desired
                    }
                     //elseif ($attribute === 'publish_date') {   // selective validation by attribute
                       // return $fmt->asDate($value, 'php:Y-m-d');// return formatted value if desired
                    //}
                    return '';                                   // empty is same as $value
               },
               'outputMessage' => function($model, $attribute, $key, $index) {
                     return '';                                  // any custom error after model save
               },
               // 'showModelErrors' => true,                     // show model errors after save
               // 'errorOptions' => ['header' => '']             // error summary HTML options
               // 'postOnly' => true,
               // 'ajaxOnly' => true,
               // 'findModel' => function($id, $action) {},
               // 'checkAccess' => function($action, $model) {}
           ],
           
           

       ]);
   }
   
    protected function findModel($id)
    {
        if (($model = Semesterdefined::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
