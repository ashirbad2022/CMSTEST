<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\NoteInfo;
use app\modules\student\models\StuMaster;
use app\modules\academics\models\SemesterDefined;
use app\modules\academics\models\NoteInfoSearch;
use app\modules\academics\models\SectionhousesubjectteacherSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use yii\web\UploadedFile;
/**
 * SectionhousesubjectteacherController implements the CRUD actions for Sectionhousesubjectteacher model.
 */
class LecturenotesController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                    'docs-download' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Sectionhousesubjectteacher models.
     * @return mixed
     */
    public function actionDocsDownload( $doc_id )
    {
	$path = Yii::getAlias('@webroot') . '/data/lecture_notedocs/';
	$model = NoteInfo::find()->where(['id' => $doc_id])->one();
	$file = $path.$model->attachment;
	$ext = substr(strrchr($model->attachment,'.'),1);

	if(!empty($model) && file_exists($file)) {
		return Yii::$app->response->sendFile($file, date('Y-m-dHis').".".$ext);
	}
	else
		throw new NotFoundHttpException('The requested page does not exist.');

    }
    public function actionIndex()
    {
       if(Yii::$app->user->can('/academics/lecturenotes/create'))
       {
       $searchModel = new SectionhousesubjectteacherSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if(Yii::$app->user->can('/academics/lecturenotes/createforall'))
       {
       }
       else{
        $dataProvider->query->andWhere(['shst_teacher_id' => Yii::$app->getid->getId()]);   
       }
        
        $model = new Sectionhousesubjectteacher();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);    
       }
       else
       {
           
        $stu_info=StuMaster::findOne(['stu_master_user_id'=>Yii::$app->getid->getId()]);   
        if(isset($stu_info))
        {
            
         $currentsemdata=SemesterDefined::findOne(['sem_batch_master_id'=>$stu_info->stu_master_batch_id,'is_active'=>0]);
         if(isset($currentsemdata))
         {
             if($currentsemdata->sem_section_house_type=='S')
             {
              $mysh=$stu_info->stu_master_section_id;   
             }
             if($currentsemdata->sem_section_house_type=='H')
             {
              $mysh=$stu_info->student_master_house_id;   
             }
             
             return $this->render('index', [
            'mysemester' => $currentsemdata->semester,
            'myshtype' => $currentsemdata->sem_section_house_type,
            'mysh' => $mysh,
            'mybatch'=>$stu_info->stu_master_batch_id,
        ]); 
             
         }
        }
        
       }
        
    }

    /**
     * Displays a single Sectionhousesubjectteacher model.
     * @param integer $id
     * @return mixed
     */
    
    public function actionReport()
    {
        return $this->render('_report');
    }
    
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
   public function actionCreate($sem,$tea,$sub)
    {
    
        
       $model = new NoteInfo();
        //$searchModel = new MajorHeadSearch();
        //$dataProvider = $searchModel->search(Yii::$app->request->queryParams);

	if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
                \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
       	}
        if ($model->load(Yii::$app->request->post())) {

		$model->attributes = $_POST['NoteInfo'];
		$model->created_by = Yii::$app->getid->getId();
		$model->created_at= new \yii\db\Expression('NOW()');
		$model->attachment = UploadedFile::getInstance($model,'attachment');   
        if ($model->attachment<>'')
        {
        $ext= substr(strrchr($model->attachment, '.'), 1);
        $file=mt_rand(1, time()).'-'.$model->teacher.'-'.$model->subject.'-'.$model->sem.'.'.$ext;
        $model->attachment->saveAs(Yii::getAlias('@webroot').'/data/lecture_notedocs/'.$file);
        $model->attachment=$file;
        }
        if($model->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Lecture Note Uploaded.</div>'
  );
            return $this->redirect(['index']);

           }
           else
           {
            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Uploading Failed.</div>'
  );
            return $this->redirect(['index']);    
           }
        }
        
        if (Yii::$app->request->isAjax) {
        return $this->renderAjax('note_info',['noteModel'=>new NoteInfo(),'sem'=>$sem,'tea'=>$tea,'sub'=>$sub]);
    } else {
        return $this->render('note_info',['noteModel'=>new NoteInfo(),'sem'=>$sem,'tea'=>$tea,'sub'=>$sub]);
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
