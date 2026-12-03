<?php

namespace app\modules\academics\controllers;

use Yii;
use yii\base\Model;
use app\modules\academics\models\Examination;
use app\modules\academics\models\ExaminationSearch;
use app\modules\academics\models\ExaminationAllSearch;
use app\modules\academics\models\ExaminationactiveSearch;
use app\modules\academics\models\ImprovementMasterSearch;
use app\modules\academics\models\StudentMarks;
use app\modules\academics\models\StudentMarksSearch;
use app\modules\academics\models\ImprovementapplyDate;
use app\modules\academics\models\ImprovementapplyreqDate;
use app\modules\academics\models\ImprovementapplyDateSearch;
use app\modules\academics\models\ImprovementapplyreqDateSearch;
use app\modules\academics\models\StudentAttendanceInternship;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuMasterSearch;
use app\modules\academics\models\UniversityMarks;
use app\modules\academics\models\UniversityMarksSearch;
use app\modules\academics\models\ImprovementMaster;
use app\modules\fees\models\StudentDemandEntry;
use app\modules\student\models\ImprovementtestCart;
use app\modules\student\models\ImprovementtestCartSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use pheme\grid\actions\ToggleAction;
use kartik\grid\EditableColumnAction;
use yii\helpers\ArrayHelper;


/**
 * ExaminationController implements the CRUD actions for Examination model.
 */
class InternshipAttendanceController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                    'batchinforeportexcel' => ['post'],
                    
                ],
            ],
        ];
    }

    /**
     * Lists all Examination models.
     * @return mixed
     */
     
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    } 
     
    public function actionIndex()
    {
       $searchModel = new ExaminationAllSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['subjectexam_exam_id'=>64])->orderBy(['created_at'=>SORT_DESC]);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionAddmarks()
    {
        $POST_VARIABLE=Yii::$app->request->post('Examination');
        $howmanysaved="0";
       
      

        $student_marks_shst_section_house_type = $POST_VARIABLE['shst_section_house_type'];
        $student_marks_shst_section_house_id = $POST_VARIABLE['shst_section_house_id'];
        $student_marks_shst_subject_id = $POST_VARIABLE['shst_subject_id'];
        $student_marks_shst_subject_type = $POST_VARIABLE['subject_type'];
        $student_marks_student_group = $POST_VARIABLE['student_group'];
        $student_marks_subjectexam_id = $POST_VARIABLE['exam_id'];
        $student_marks_subjectexam_exam_id = $POST_VARIABLE['subject_exam_id'];
        $student_marks_subjectexam_shst_id = $POST_VARIABLE['shst_id'];
        $student_marks_shst_semester = $POST_VARIABLE['semester'];
        $student_marks_shst_course_id = $POST_VARIABLE['course'];
        $student_marks_shst_batch_id = $POST_VARIABLE['batch'];
        
        
        
       if(Yii::$app->user->can('/academics/studentattendance/create') AND \app\modules\employee\models\EmpMaster::findOne(['emp_master_user_id'=>Yii::$app->getid->getId()])->is_internship_coordinator==0) 
            {

        $examtype = \app\modules\academics\models\ExaminationDefined::find()->where(['exam_id' =>$student_marks_subjectexam_exam_id])->one();

        $empinformation = \app\modules\employee\models\EmpMaster::find()->where(['emp_master_user_id' =>$POST_VARIABLE['facultyis']])->one();


        
       $formDetails = Yii::$app->request->post('StuMaster', []);

       foreach ($formDetails as $i => $formDetail) {
        if (isset($formDetail['stu_master_id']))
        {
            $stuinformation = \app\modules\student\models\StuMaster::find()->where(['stu_master_id' =>$formDetail['stu_master_id']])->one();

            if ($examtype->exam_alias=='IE')
            {
               
                $savemodel=new StudentAttendanceInternship();

        

        $savemodel->student_marks_subjectexam_id=$student_marks_subjectexam_id;
       
        $savemodel->student_marks_subjectexam_shst_id=$student_marks_subjectexam_shst_id;
        $savemodel->student_marks_subjectexam_exam_id=$student_marks_subjectexam_exam_id;
        $savemodel->student_marks_student_info_id=$stuinformation->stu_master_user_id;
        $savemodel->student_marks_student_master_id=$formDetail['stu_master_id'];
        $savemodel->student_marks_student_user_id=$stuinformation->stu_master_user_id;
        $savemodel->student_marks_shst_course_id=$student_marks_shst_course_id;
        $savemodel->student_marks_shst_batch_id=$student_marks_shst_batch_id;
        $savemodel->student_marks_shst_semester=$student_marks_shst_semester;
        $savemodel->student_marks_shst_section_house_type=$student_marks_shst_section_house_type;
        $savemodel->student_marks_shst_section_house_id=$student_marks_shst_section_house_id;
        $savemodel->student_marks_shst_subject_id=$student_marks_shst_subject_id;
        $savemodel->student_marks_shst_subject_type=$student_marks_shst_subject_type;
        $savemodel->student_marks_shst_teacher_emp_info_id=$empinformation->emp_master_emp_info_id;
        $savemodel->student_marks_shst_teacher_emp_master_id=$empinformation->emp_master_id;
        //Yii::$app->getid->getId()
        $savemodel->student_marks_shst_teacher_user_id=$POST_VARIABLE['facultyis'];
        $savemodel->student_marks_student_group=$student_marks_student_group;
        $savemodel->created_at=new \yii\db\Expression('NOW()');
        $savemodel->created_by=$POST_VARIABLE['facultyis'];
        $savemodel->is_status='0';
 
        if ($formDetail['lab_attendance']<>'')
        {
            $savemodel->lab_attendance=round($formDetail['lab_attendance']);

        }
        else{$savemodel->lab_attendance='0';}
        
        if($savemodel->lab_attendance>0)
        {
        $savemodel->student_marks_present_absent=1;    
        }
        
        
                if($savemodel->save(false)){$howmanysaved++;}
            }
        }
       }
if($howmanysaved>0)
{
 Yii::$app->session->setFlash('success', "Marks were saved successfully.");   
}
else
{
Yii::$app->session->setFlash('danger', "Marks not saved! Please try again.");
}
        
     $searchModel = new ExaminationAllSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['subjectexam_exam_id'=>64])->orderBy(['created_at'=>SORT_DESC]);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
          
        
     }
     else 
       $searchModel = new ExaminationAllSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['subjectexam_exam_id'=>64])->orderBy(['created_at'=>SORT_DESC]);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionUpdatemarks()
{
$POST_VARIABLE=Yii::$app->request->post('Examination');
        $which_exam = $POST_VARIABLE['which_exam'];

        $shstid = \app\modules\academics\models\StudentMarks::find()->distinct('student_marks_subjectexam_shst_id')->where(['student_marks_subjectexam_id' =>$which_exam])->one();
        if (!is_null($shstid)){
        
        if(Yii::$app->user->can('/academics/studentattendance/create') AND \app\modules\employee\models\EmpMaster::findOne(['emp_master_user_id'=>Yii::$app->getid->getId()])->is_internship_coordinator==0) 
            {
        
       
       // echo $which_exam;
    $sourceModel = new StudentAttendanceInternship;
    $dataProvider = $sourceModel->search(Yii::$app->request->getQueryParams());
    $dataProvider->query->andWhere(['student_marks_subjectexam_id' => $which_exam]);
   // $dataProvider = $sourceModel->where(['student_marks_subjectexam_id' => $which_exam]);
   $dataProvider->setPagination(false);
$dataProvider->prepare(true);
    $models = $dataProvider->getModels();
    if (Model::loadMultiple($models, Yii::$app->request->post()) && Model::validateMultiple($models)) {
        $count = 0;
        foreach ($models as $index => $model) {
            //echo $model->student_marks_present_absent;
            //exit;
            $sumofmarks=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea+$model->intqthreeb+$model->intqfoura+$model->intqfourb+$model->surpriseqone+$model->surpriseqtwo+$model->surpriseqthree+$model->surpriseqfour+$model->surpriseqfive+$model->quizqone+$model->quizqtwo+$model->quizqthree+$model->quizqfour+$model->quizqfive+$model->quizqsix+$model->quizqseven+$model->quizqeight+$model->quizqnine+$model->quizqten+$model->labperformance+$model->labrecord+$model->seminarmaterial+$model->seminarpresentation+$model->seminarqueans+$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans+$model->int_1+$model->int_2+$model->int_3+$model->int_4+$model->int_5+$model->int_6+$model->int_7+$model->int_8+$model->int_9+$model->int_10+$model->int_11+$model->int_12+$model->int_13+$model->int_14+$model->int_15+$model->int_16+$model->int_17+$model->int_18+$model->int_19+$model->int_20+$model->int_21+$model->int_22+$model->int_23+$model->int_24+$model->int_25+$model->int_26+$model->int_27+$model->int_28+$model->int_29+$model->int_30+$model->ent_1+$model->ent_2+$model->ent_3+$model->ent_4+$model->ent_5+$model->ent_6+$model->ent_7+$model->ent_8+$model->ent_9+$model->ent_10+$model->ent_11+$model->ent_12+$model->lab_exam_marks+$model->lab_attendance+$model->assignment+$model->miniproject;



            if ($sumofmarks>0 or $model->student_marks_present_absent=='1'){
                
                $model->student_marks_present_absent=1;
                
               
        ###
                
            }
          
            if ($model->save()) {
                $count++;
                
                //echo $model->student_marks_id;
                //echo $sumofmarks;
                //echo "<br>";
           }
        }
        Yii::$app->session->setFlash('success', "Your recent mark updates were saved successfully.");
        return $this->redirect(['index']); // redirect to your next desired page
    } 
    else {
       $searchModel = new ExaminationAllSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['subjectexam_exam_id'=>64])->orderBy(['created_at'=>SORT_DESC]);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    }
    else {
        $searchModel = new ExaminationAllSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['subjectexam_exam_id'=>64])->orderBy(['created_at'=>SORT_DESC]);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

        }
    else {
       $searchModel = new ExaminationactiveSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
}
    
     protected function findModel($id)
    {
        if (($model = Examination::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
    
}
