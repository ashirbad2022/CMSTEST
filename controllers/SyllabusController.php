<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\Timetablemaster;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\SubjectClass;
use app\modules\academics\models\SubjectClassSearch;
use app\modules\academics\models\SectionhousesubjectteacherSearch;
use app\modules\academics\models\SectionhousesubjectteacherPreviousSearch;
use app\modules\course\models\SubjectsSearch;
use app\modules\course\models\Subjects;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use kartik\grid\EditableColumnAction;
use yii\helpers\ArrayHelper;
/**
 * SectionhousesubjectteacherController implements the CRUD actions for Sectionhousesubjectteacher model.
 */
class SyllabusController extends Controller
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


public function actionSubjectClass()
    {
          $searchModel = new SubjectClassSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
       // $dataProvider->query->joinWith(activesemBy)->andWhere(['is_active'=>0]);
        $model = new SubjectClass();
        return $this->render('_subject_class', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

 public function actionRelevant()
    {
        $searchModel = new SubjectsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination->pageSize=0;
        return $this->render('_relevant', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

public function actionHoursAssignedReport()
    {

    	
    	$model = new Timetablemaster();
    	
        if($model->load(Yii::$app->request->post()))
        {
         $selected_list = $_POST['s_info'];
         Yii::$app->session->set('data["selection"]',$selected_list);
         	return $this->render('load_info_report',[
    		'selected_list'=>$selected_list,
    	]);
    	
    	}
    	return $this->render('load_report_view',[
            'model'=>$model,
            ]);
    }
    
    /**
     * Lists all Sectionhousesubjectteacher models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SubjectClassSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination->pageSize=200;
       // $dataProvider->query->joinWith(activesemBy)->andWhere(['is_active'=>0]);
        $model = new SubjectClass();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionIndexdept()
    {
        $searchModel = new SubjectClassSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['>','cs_teaching_hours',0]);
        $dataProvider->pagination->pageSize=100;
       // $dataProvider->query->joinWith(activesemBy)->andWhere(['is_active'=>0]);
        $model = new SubjectClass();
        return $this->render('indexdept', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
     public function actionAll()
    {
        $searchModel = new SectionhousesubjectteacherPreviousSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        //$dataProvider->query->joinWith(activesemBy)->andWhere(['is_active'=>0]);
        $model = new Sectionhousesubjectteacher();
        return $this->render('_all', [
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
    
    
    public function actionCreateSubjectClass()
    {
        $model = new SubjectClass();
    $searchModel = new SubjectClassSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }

        $model->attributes = $_POST['SubjectClass'];
        $model->created_by = Yii::$app->getid->getId();
        $model->created_at= new \yii\db\Expression('NOW()');

        $aft_explode=explode(',',$model->cs_batch_id);
        $model->cs_batch_id= $aft_explode[2];
        $model->cs_semester= $aft_explode[3];
        $model->cs_section_house_type= $aft_explode[0];
        

        $ccaft_explode  = explode(',',$model->cs_section_house_id);
        $model->cs_section_house_id=$ccaft_explode[4];
        
      


        if($model->save())
        {
            return $this->redirect(['subject-class']);
        }
        else
            return $this->render('_subject_class', [
                      'model' => $model,'searchModel' => $searchModel,
                  'dataProvider' => $dataProvider,
                 ]);

        } else {
            return $this->render('_subject_class', [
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
    if ($model->save(false))
{
    return $this->redirect(['index']);
}
        
    }
    
    
    public function actionDeletele($id)
    {
    $model = SubjectClass::findOne($id);
    $model->is_status = 2;
    $model->updated_by = Yii::$app->getid->getId();
    $model->updated_at= new \yii\db\Expression('NOW()');
    if ($model->save(false))
{
    return $this->redirect(['subject-class']);
}
        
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
    
     public function actions()
   {
       return ArrayHelper::merge(parent::actions(), [
           'loaddeptupdate' => [
    'class' => EditableColumnAction::className(),
    'modelClass' => SubjectClass::className(),
    'outputValue' => function ($model, $attribute, $key, $index) {
        if ($attribute === 'rel_dept') {
            return $model->deptLoadBy ? $model->deptLoadBy->emp_department_name : '<font color="red"><b>-</b></font>';
        }
        return $model->$attribute;
    },
    'outputMessage' => function ($model, $attribute, $key, $index) {
        return ''; // no error
    },
],
'loaddeptaltupdate' => [
    'class' => EditableColumnAction::className(),
    'modelClass' => SubjectClass::className(),
    'outputValue' => function ($model, $attribute, $key, $index) {
        if ($attribute === 'rel_deptalt') {
            return $model->deptLoadaltBy ? $model->deptLoadaltBy->emp_department_name : '<font color="red"><b>-</b></font>';
        }
        return $model->$attribute;
    },
    'outputMessage' => function ($model, $attribute, $key, $index) {
        return ''; // no error
    },
],
           'loadupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => SubjectClass::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'cs_teaching_hours') {           // selective validation by attribute
                     if ($value>0){
                        return $value;
                    }
                    else
                    {return '<font color="red"><b>???</b></font>'; }        // return formatted value if desired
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
           
           
           'relevantsetup' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => Subjects::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'is_relevant') {           // selective validation by attribute
                     if ($value>=0){
                        return $value;
                    }
                    else
                    {return '<font color="red"><b>???</b></font>'; }        // return formatted value if desired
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
}
