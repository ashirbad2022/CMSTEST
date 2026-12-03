<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\SectionhousesubjectteacherSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;

/**
 * SectionhousesubjectteacherController implements the CRUD actions for Sectionhousesubjectteacher model.
 */
class SectionhousesubjectteacherController extends Controller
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
        $searchModel = new SectionhousesubjectteacherSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Sectionhousesubjectteacher();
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
        $model = new Sectionhousesubjectteacher();
    $searchModel = new SectionhousesubjectteacherSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }

        $model->attributes = $_POST['SectionHouseSubjectTeacher'];
        $model->created_by = Yii::$app->getid->getId();
        $model->created_at= new \yii\db\Expression('NOW()');

        $aft_explode=explode(',',$model->shst_batch_id);
        $model->shst_batch_id= $aft_explode[2];
        $model->shst_semester= $aft_explode[3];
        $model->shst_section_house_type= $aft_explode[0];
        $model->shst_semester_master_id= $aft_explode[1];

        $ccaft_explode  = explode(',',$model->shst_section_house_id);
        $model->shst_section_house_id=$ccaft_explode[4];
        
      


        if($model->save())
        {
          
          $timetablebatchname = \app\modules\course\models\Batches::find()->where(['batch_id' =>$model->shst_batch_id])->one();

          if ($model->shst_section_house_type == 'S'){$timetablesectionhousename = \app\modules\course\models\SectionDefined::find()->where(['sid' =>$model->shst_section_house_id])->one();}
            if ($model->shst_section_house_type == 'H'){$timetablesectionhousename = \app\modules\academics\models\HouseDefined::find()->where(['id' =>$model->shst_section_house_id])->one();}

if ($model->shst_semester == '1'){$sem="one";}
if ($model->shst_semester == '2'){$sem="two";}
if ($model->shst_semester == '3'){$sem="three";}
if ($model->shst_semester == '4'){$sem="four";}
if ($model->shst_semester == '5'){$sem="five";}
if ($model->shst_semester == '6'){$sem="six";}
if ($model->shst_semester == '7'){$sem="seven";}
if ($model->shst_semester == '8'){$sem="eight";}


   Yii::$app->db->createCommand()->insert('coursefortimetable', ['course_id'=>$model->shst_id,'user_id' => 25,'course_name' => $timetablebatchname->batch_name.'_'.$timetablesectionhousename->section_name,'course_full_name' => $timetablebatchname->batch_name.'_'.$timetablesectionhousename->section_name,'semester' => $sem,'subject_id' => $model->shst_subject_id,'section'=>'a','faculty_id' => $model->shst_teacher_id,'grp' => $model->student_group])->execute();

   Yii::$app->db->createCommand()->insert('coursefortimetableproxy', ['course_id'=>$model->shst_id,'user_id' => 25,'course_name' => $timetablebatchname->batch_name.'_'.$timetablesectionhousename->section_name,'course_full_name' => $timetablebatchname->batch_name.'_'.$timetablesectionhousename->section_name,'semester' => $sem,'subject_id' => $model->shst_subject_id,'section'=>'a','faculty_id' => $model->shst_teacher_id,'grp' => $model->student_group])->execute();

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
    $searchModel = new SectionhousesubjectteacherSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
        $model->attributes = $_POST['SectionHouseSubjectTeacher'];
        $model->updated_by = Yii::$app->getid->getId();
        $model->updated_at= new \yii\db\Expression('NOW()');

        $aft_explode=explode(',',$model->shst_batch_id);
        $model->shst_batch_id= $aft_explode[2];
        $model->shst_semester= $aft_explode[3];
        $model->shst_section_house_type= $aft_explode[0];
        $model->shst_semester_master_id= $aft_explode[1];

        $ccaft_explode  = explode(',',$model->shst_section_house_id);
        $model->shst_section_house_id=$ccaft_explode[4];

        
        if($model->save()){
          $timetablebatchname = \app\modules\course\models\Batches::find()->where(['batch_id' =>$model->shst_batch_id])->one();

          if ($model->shst_section_house_type == 'S'){$timetablesectionhousename = \app\modules\course\models\SectionDefined::find()->where(['sid' =>$model->shst_section_house_id])->one();}
            if ($model->shst_section_house_type == 'H'){$timetablesectionhousename = \app\modules\academics\models\HouseDefined::find()->where(['id' =>$model->shst_section_house_id])->one();}

if ($model->shst_semester == '1'){$sem="one";}
if ($model->shst_semester == '2'){$sem="two";}
if ($model->shst_semester == '3'){$sem="three";}
if ($model->shst_semester == '4'){$sem="four";}
if ($model->shst_semester == '5'){$sem="five";}
if ($model->shst_semester == '6'){$sem="six";}
if ($model->shst_semester == '7'){$sem="seven";}
if ($model->shst_semester == '8'){$sem="eight";}


   Yii::$app->db->createCommand()->update('coursefortimetable', ['course_name' => $timetablebatchname->batch_name.'_'.$timetablesectionhousename->section_name,'course_full_name' => $timetablebatchname->batch_name.'_'.$timetablesectionhousename->section_name,'semester' => $sem,'subject_id' => $model->shst_subject_id,'section'=>'a','faculty_id' => $model->shst_teacher_id,'grp' => $model->student_group],['course_id'=>$id])->execute();

   Yii::$app->db->createCommand()->update('coursefortimetableproxy', ['course_name' => $timetablebatchname->batch_name.'_'.$timetablesectionhousename->section_name,'course_full_name' => $timetablebatchname->batch_name.'_'.$timetablesectionhousename->section_name,'semester' => $sem,'subject_id' => $model->shst_subject_id,'section'=>'a','faculty_id' => $model->shst_teacher_id,'grp' => $model->student_group],['course_id'=>$id])->execute();

      return $this->redirect(['index']);
        }
            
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
    $model = Sectionhousesubjectteacher::findOne($id);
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
        if (($model = Sectionhousesubjectteacher::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
