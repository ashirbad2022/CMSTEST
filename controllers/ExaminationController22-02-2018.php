<?php

namespace app\modules\academics\controllers;

use Yii;
use yii\base\Model;
use app\modules\academics\models\Examination;
use app\modules\academics\models\ExaminationSearch;
use app\modules\academics\models\StudentMarks;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuMasterSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use pheme\grid\actions\ToggleAction;


/**
 * ExaminationController implements the CRUD actions for Examination model.
 */
class ExaminationController extends Controller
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
     * Lists all Examination models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ExaminationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

    /**
     * Displays a single Examination model.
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
     * Creates a new Examination model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Examination();
        $searchModel = new ExaminationSearch();
    
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }

        $model->attributes = $_POST['Examination'];
        $model->created_by = Yii::$app->getid->getId();
        $model->created_at= new \yii\db\Expression('NOW()');
        
        
        if($model->save())
        {
            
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
     * Updates an existing Examination model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->subjectexam_id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Examination model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }






    /**
     * Creates a new Examination model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionAddmarks()
    {
        $POST_VARIABLE=Yii::$app->request->post('Examination');
        //echo count($POST_VARIABLE).'Mainetenance mode is on. Please try after 30 minutes.';
        //exit;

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

        $iscorrectempcheck = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->where(['shst_id' =>$student_marks_subjectexam_shst_id, 'shst_teacher_id' => Yii::$app->getid->getId()])->one();
        if (count($iscorrectempcheck) > 0)
            {

        $examtype = \app\modules\academics\models\ExaminationDefined::find()->where(['exam_id' =>$student_marks_subjectexam_exam_id])->one();

        $empinformation = \app\modules\employee\models\EmpMaster::find()->where(['emp_master_user_id' =>Yii::$app->getid->getId()])->one();


       
        //$request=Yii::$app->request->post('Examination');
        
        //echo "$student_marks_shst_section_house_type,$student_marks_shst_section_house_id,$student_marks_shst_subject_id,$student_marks_shst_subject_type,$student_marks_student_group,$student_marks_subjectexam_id,$student_marks_subjectexam_exam_id,$student_marks_subjectexam_shst_id,$student_marks_shst_semester";    
        

        //$count = count(Yii::$app->request->post('StuMaster', []));
        
       $formDetails = Yii::$app->request->post('StuMaster', []);
//echo count($formDetails).'Mainetenance mode is on. Please try after 30 minutes.';
//exit;
       foreach ($formDetails as $i => $formDetail) {
        if (isset($formDetail['stu_master_id']))
        {
            $stuinformation = \app\modules\student\models\StuMaster::find()->where(['stu_master_id' =>$formDetail['stu_master_id']])->one();

            if ($examtype->exam_alias=='IN')
            {
                $savemodel=new StudentMarks();

        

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
        $savemodel->student_marks_shst_teacher_user_id=Yii::$app->getid->getId();
        $savemodel->student_marks_student_group=$student_marks_student_group;
        $savemodel->created_at=new \yii\db\Expression('NOW()');
        $savemodel->created_by=Yii::$app->getid->getId();
        $savemodel->is_status='0';

        if ($formDetail['intqonea']<>'')
        {
            $savemodel->intqonea=round($formDetail['intqonea']);

        }
        else{$savemodel->intqonea='0';}
        if ($formDetail['intqoneb']<>'')
        {
            $savemodel->intqoneb=round($formDetail['intqoneb']);
        }
        else{$savemodel->intqoneb='0';}
        if ($formDetail['intqonec']<>'')
        {
            $savemodel->intqonec=round($formDetail['intqonec']);
        }
        else{$savemodel->intqonec='0';}
        if ($formDetail['intqoned']<>'')
        {
            $savemodel->intqoned=round($formDetail['intqoned']);
        }
        else{$savemodel->intqoned='0';}
        if ($formDetail['intqonee']<>'')
        {
            $savemodel->intqonee=round($formDetail['intqonee']);
        }
        else{$savemodel->intqonee='0';}
        if ($formDetail['intqonef']<>'')
        {
            $savemodel->intqonef=round($formDetail['intqonef']);
        }
        else{$savemodel->intqonee='0';}
        if ($formDetail['intqtwoa']<>'')
        {
            $savemodel->intqtwoa=round($formDetail['intqtwoa']);
        }
        else{$savemodel->intqtwoa='0';}
         if ($formDetail['intqtwob']<>'')
        {
            $savemodel->intqtwob=round($formDetail['intqtwob']);
        }
        else{$savemodel->intqtwob='0';}
         if ($formDetail['intqthreea']<>'')
        {
            $savemodel->intqthreea=round($formDetail['intqthreea']);
        }
        else{$savemodel->intqthreea='0';}
        if ($formDetail['intqthreeb']<>'')
        {
            $savemodel->intqthreeb=round($formDetail['intqthreeb']);
        }
        else{$savemodel->intqthreeb='0';}
        if ($formDetail['intqfoura']<>'')
        {
            $savemodel->intqfoura=round($formDetail['intqfoura']);
        }
        else{$savemodel->intqfoura='0';}
        if ($formDetail['intqfourb']<>'')
        {
            $savemodel->intqfourb=round($formDetail['intqfourb']);
        }
        else{$savemodel->intqfourb='0';}

        $savemodel->surpriseqone='0';
        $savemodel->surpriseqtwo='0';
        $savemodel->surpriseqthree='0';
        $savemodel->surpriseqfour='0';
        $savemodel->surpriseqfive='0';
        $savemodel->quizqone='0';
        $savemodel->quizqtwo='0';
        $savemodel->quizqthree='0';
        $savemodel->quizqfour='0';
        $savemodel->quizqfive='0';
        $savemodel->quizqsix='0';
        $savemodel->quizqseven='0';
        $savemodel->quizqeight='0';
        $savemodel->quizqnine='0';
        $savemodel->quizqten='0';
        $savemodel->labperformance='0';
        $savemodel->labrecord='0';
        $savemodel->seminarmaterial='0';
        $savemodel->seminarpresentation='0';
        $savemodel->seminarqueans='0';
        $savemodel->entreprenurshipmaterial='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshipqueans='0';

        $savemodel->full_mark='30';

        if (($savemodel->intqonea+$savemodel->intqoneb+$savemodel->intqonec+$savemodel->intqoned+$savemodel->intqonee+$savemodel->intqtwoa+$savemodel->intqtwob+$savemodel->intqthreea+$savemodel->intqthreeb+$savemodel->intqfoura+$savemodel->intqfourb) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                $savemodel->save();
            }
        //
 if ($examtype->exam_alias=='QZ' OR $examtype->exam_alias=='AS')
            {
                $savemodel=new StudentMarks();

                


                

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
        $savemodel->student_marks_shst_teacher_user_id=Yii::$app->getid->getId();
        $savemodel->student_marks_student_group=$student_marks_student_group;
        $savemodel->created_at=new \yii\db\Expression('NOW()');
        $savemodel->created_by=Yii::$app->getid->getId();
        $savemodel->is_status='0';

        if ($formDetail['quizqone']<>'')
        {
            $savemodel->quizqone=round($formDetail['quizqone']);

        }
        else{$savemodel->quizqone='0';}
        if ($formDetail['quizqtwo']<>'')
        {
            $savemodel->quizqtwo=round($formDetail['quizqtwo']);
        }
        else{$savemodel->quizqtwo='0';}
        if ($formDetail['quizqthree']<>'')
        {
            $savemodel->quizqthree=round($formDetail['quizqthree']);
        }
        else{$savemodel->quizqthree='0';}
        if ($formDetail['quizqfour']<>'')
        {
            $savemodel->quizqfour=round($formDetail['quizqfour']);
        }
        else{$savemodel->quizqfour='0';}
        if ($formDetail['quizqfive']<>'')
        {
            $savemodel->quizqfive=round($formDetail['quizqfive']);
        }
        else{$savemodel->quizqfive='0';}
        if ($formDetail['quizqsix']<>'')
        {
            $savemodel->quizqsix=round($formDetail['quizqsix']);
        }
        else{$savemodel->quizqsix='0';}
         if ($formDetail['quizqseven']<>'')
        {
            $savemodel->quizqseven=round($formDetail['quizqseven']);
        }
        else{$savemodel->quizqseven='0';}
         if ($formDetail['quizqeight']<>'')
        {
            $savemodel->quizqeight=round($formDetail['quizqeight']);
        }
        else{$savemodel->quizqeight='0';}
        if ($formDetail['quizqnine']<>'')
        {
            $savemodel->quizqnine=round($formDetail['quizqnine']);
        }
        else{$savemodel->quizqnine='0';}
        if ($formDetail['quizqten']<>'')
        {
            $savemodel->quizqten=round($formDetail['quizqten']);
        }
        else{$savemodel->quizqten='0';}
       

        $savemodel->surpriseqone='0';
        $savemodel->surpriseqtwo='0';
        $savemodel->surpriseqthree='0';
        $savemodel->surpriseqfour='0';
        $savemodel->surpriseqfive='0';
        $savemodel->intqonea='0';
        $savemodel->intqoneb='0';
        $savemodel->intqonec='0';
        $savemodel->intqoned='0';
        $savemodel->intqonee='0';
        $savemodel->intqonef='0';
        $savemodel->intqtwoa='0';
        $savemodel->intqtwob='0';
        $savemodel->intqthreea='0';
        $savemodel->intqthreeb='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
        $savemodel->labperformance='0';
        $savemodel->labrecord='0';
        $savemodel->seminarmaterial='0';
        $savemodel->seminarpresentation='0';
        $savemodel->seminarqueans='0';
        $savemodel->entreprenurshipmaterial='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshipqueans='0';

        $savemodel->full_mark='10';
                
        if (($savemodel->quizqone+$savemodel->quizqtwo+$savemodel->quizqthree+$savemodel->quizqfour+$savemodel->quizqfive+$savemodel->quizqsix+$savemodel->quizqseven+$savemodel->quizqeight+$savemodel->quizqnine+$savemodel->quizqten) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }

                $savemodel->save();
            }
            //
    if ($examtype->exam_alias=='ST')
            {
                $savemodel=new StudentMarks();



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
        $savemodel->student_marks_shst_teacher_user_id=Yii::$app->getid->getId();
        $savemodel->student_marks_student_group=$student_marks_student_group;
        $savemodel->created_at=new \yii\db\Expression('NOW()');
        $savemodel->created_by=Yii::$app->getid->getId();
        $savemodel->is_status='0';

        if ($formDetail['surpriseqone']<>'')
        {
            $savemodel->surpriseqone=round($formDetail['surpriseqone']);

        }
        else{$savemodel->surpriseqone='0';}
        if ($formDetail['surpriseqtwo']<>'')
        {
            $savemodel->surpriseqtwo=round($formDetail['surpriseqtwo']);
        }
        else{$savemodel->surpriseqtwo='0';}
        if ($formDetail['surpriseqthree']<>'')
        {
            $savemodel->surpriseqthree=round($formDetail['surpriseqthree']);
        }
        else{$savemodel->surpriseqthree='0';}
        if ($formDetail['surpriseqfour']<>'')
        {
            $savemodel->surpriseqfour=round($formDetail['surpriseqfour']);
        }
        else{$savemodel->surpriseqfour='0';}
        if ($formDetail['surpriseqfive']<>'')
        {
            $savemodel->surpriseqfive=round($formDetail['surpriseqfive']);
        }
        else{$savemodel->surpriseqfive='0';}
        
       

        $savemodel->quizqone='0';
        $savemodel->quizqtwo='0';
        $savemodel->quizqthree='0';
        $savemodel->quizqfour='0';
        $savemodel->quizqfive='0';
        $savemodel->quizqsix='0';
        $savemodel->quizqseven='0';
        $savemodel->quizqeight='0';
        $savemodel->quizqnine='0';
        $savemodel->quizqten='0';
        $savemodel->intqonea='0';
        $savemodel->intqoneb='0';
        $savemodel->intqonec='0';
        $savemodel->intqoned='0';
        $savemodel->intqonee='0';
        $savemodel->intqonef='0';
        $savemodel->intqtwoa='0';
        $savemodel->intqtwob='0';
        $savemodel->intqthreea='0';
        $savemodel->intqthreeb='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
        $savemodel->labperformance='0';
        $savemodel->labrecord='0';
        $savemodel->seminarmaterial='0';
        $savemodel->seminarpresentation='0';
        $savemodel->seminarqueans='0';
        $savemodel->entreprenurshipmaterial='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshipqueans='0';

        $savemodel->full_mark='10';
                
        if (($savemodel->surpriseqone+$savemodel->surpriseqtwo+$savemodel->surpriseqthree+$savemodel->surpriseqfour+$savemodel->surpriseqfive) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                $savemodel->save();
            }
            //
            if ($examtype->exam_alias=='EX' OR $examtype->exam_alias=='BS' OR $examtype->exam_alias=='FE')
            {
                $savemodel=new StudentMarks();

                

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
        $savemodel->student_marks_shst_teacher_user_id=Yii::$app->getid->getId();
        $savemodel->student_marks_student_group=$student_marks_student_group;
        $savemodel->created_at=new \yii\db\Expression('NOW()');
        $savemodel->created_by=Yii::$app->getid->getId();
        $savemodel->is_status='0';

        if ($formDetail['labperformance']<>'')
        {
            $savemodel->labperformance=round($formDetail['labperformance']);

        }
        else{$savemodel->labperformance='0';}
        //if ($formDetail['labrecord']<>'')
        //{
          //  $savemodel->labrecord=$formDetail['labrecord'];
        //}
        //else{$savemodel->labrecord='0';}
        $savemodel->labrecord='0';
        
        
       

        $savemodel->quizqone='0';
        $savemodel->quizqtwo='0';
        $savemodel->quizqthree='0';
        $savemodel->quizqfour='0';
        $savemodel->quizqfive='0';
        $savemodel->quizqsix='0';
        $savemodel->quizqseven='0';
        $savemodel->quizqeight='0';
        $savemodel->quizqnine='0';
        $savemodel->quizqten='0';
        $savemodel->intqonea='0';
        $savemodel->intqoneb='0';
        $savemodel->intqonec='0';
        $savemodel->intqoned='0';
        $savemodel->intqonee='0';
        $savemodel->intqonef='0';
        $savemodel->intqtwoa='0';
        $savemodel->intqtwob='0';
        $savemodel->intqthreea='0';
        $savemodel->intqthreeb='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
        $savemodel->seminarmaterial='0';
        $savemodel->seminarpresentation='0';
        $savemodel->seminarqueans='0';
        $savemodel->entreprenurshipmaterial='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshipqueans='0';
        $savemodel->surpriseqone='0';
        $savemodel->surpriseqtwo='0';
        $savemodel->surpriseqthree='0';
        $savemodel->surpriseqfour='0';
        $savemodel->surpriseqfive='0';

        $savemodel->full_mark='10';
                
        if (($savemodel->labperformance+$savemodel->labrecord) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                $savemodel->save();
            }
            //
if ($examtype->exam_alias=='SM')
            {
                $savemodel=new StudentMarks();

                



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
        $savemodel->student_marks_shst_teacher_user_id=Yii::$app->getid->getId();
        $savemodel->student_marks_student_group=$student_marks_student_group;
        $savemodel->created_at=new \yii\db\Expression('NOW()');
        $savemodel->created_by=Yii::$app->getid->getId();
        $savemodel->is_status='0';

        if ($formDetail['seminarmaterial']<>'')
        {
            $savemodel->seminarmaterial=round($formDetail['seminarmaterial']);

        }
        else{$savemodel->seminarmaterial='0';}
        if ($formDetail['seminarpresentation']<>'')
        {
            $savemodel->seminarpresentation=round($formDetail['seminarpresentation']);

        }
        else{$savemodel->seminarpresentation='0';}
        if ($formDetail['seminarqueans']<>'')
        {
            $savemodel->seminarqueans=round($formDetail['seminarqueans']);
        }
        else{$savemodel->seminarqueans='0';}
        
        
       

        $savemodel->quizqone='0';
        $savemodel->quizqtwo='0';
        $savemodel->quizqthree='0';
        $savemodel->quizqfour='0';
        $savemodel->quizqfive='0';
        $savemodel->quizqsix='0';
        $savemodel->quizqseven='0';
        $savemodel->quizqeight='0';
        $savemodel->quizqnine='0';
        $savemodel->quizqten='0';
        $savemodel->intqonea='0';
        $savemodel->intqoneb='0';
        $savemodel->intqonec='0';
        $savemodel->intqoned='0';
        $savemodel->intqonee='0';
        $savemodel->intqonef='0';
        $savemodel->intqtwoa='0';
        $savemodel->intqtwob='0';
        $savemodel->intqthreea='0';
        $savemodel->intqthreeb='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
        $savemodel->labperformance='0';
        $savemodel->labrecord='0';
        $savemodel->entreprenurshipmaterial='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshipqueans='0';
        $savemodel->surpriseqone='0';
        $savemodel->surpriseqtwo='0';
        $savemodel->surpriseqthree='0';
        $savemodel->surpriseqfour='0';
        $savemodel->surpriseqfive='0';

        $savemodel->full_mark='100';
                if (($savemodel->seminarmaterial+$savemodel->seminarpresentation+$savemodel->seminarqueans) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
        
                $savemodel->save();
            }
            //
if ($examtype->exam_alias=='EN' or $examtype->exam_alias=='PR')
            {
                $savemodel=new StudentMarks();

               


              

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
        $savemodel->student_marks_shst_teacher_user_id=Yii::$app->getid->getId();
        $savemodel->student_marks_student_group=$student_marks_student_group;
        $savemodel->created_at=new \yii\db\Expression('NOW()');
        $savemodel->created_by=Yii::$app->getid->getId();
        $savemodel->is_status='0';

        if ($formDetail['entreprenurshipmaterial']<>'')
        {
            $savemodel->entreprenurshipmaterial=round($formDetail['entreprenurshipmaterial']);

        }
        else{$savemodel->entreprenurshipmaterial='0';}
        if ($formDetail['entreprenurshippresentation']<>'')
        {
            $savemodel->entreprenurshippresentation=round($formDetail['entreprenurshippresentation']);

        }
        else{$savemodel->entreprenurshippresentation='0';}
        if ($formDetail['entreprenurshipqueans']<>'')
        {
            $savemodel->entreprenurshipqueans=round($formDetail['entreprenurshipqueans']);
        }
        else{$savemodel->entreprenurshipqueans='0';}
        
        
       

        $savemodel->quizqone='0';
        $savemodel->quizqtwo='0';
        $savemodel->quizqthree='0';
        $savemodel->quizqfour='0';
        $savemodel->quizqfive='0';
        $savemodel->quizqsix='0';
        $savemodel->quizqseven='0';
        $savemodel->quizqeight='0';
        $savemodel->quizqnine='0';
        $savemodel->quizqten='0';
        $savemodel->intqonea='0';
        $savemodel->intqoneb='0';
        $savemodel->intqonec='0';
        $savemodel->intqoned='0';
        $savemodel->intqonee='0';
        $savemodel->intqonef='0';
        $savemodel->intqtwoa='0';
        $savemodel->intqtwob='0';
        $savemodel->intqthreea='0';
        $savemodel->intqthreeb='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
        $savemodel->labperformance='0';
        $savemodel->labrecord='0';
        $savemodel->seminarmaterial='0';
        $savemodel->seminarpresentation='0';
        $savemodel->seminarqueans='0';
        $savemodel->surpriseqone='0';
        $savemodel->surpriseqtwo='0';
        $savemodel->surpriseqthree='0';
        $savemodel->surpriseqfour='0';
        $savemodel->surpriseqfive='0';

        $savemodel->full_mark='100';
                
        if (($savemodel->entreprenurshipmaterial+$savemodel->entreprenurshippresentation+$savemodel->entreprenurshipqueans) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                $savemodel->save();
            }
            //
        }
       }

        
      $searchModel = new ExaminationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
          
        //$request=Yii::$app->request->post('Examination')['shst_section_house_type'];
     }
     else 
         $searchModel = new ExaminationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

//////////////////////////////////////////
    public function actionUpdatemarks()
{
$POST_VARIABLE=Yii::$app->request->post('Examination');
        $which_exam = $POST_VARIABLE['which_exam'];

        $shstid = \app\modules\academics\models\StudentMarks::find()->distinct('student_marks_subjectexam_shst_id')->where(['student_marks_subjectexam_id' =>$which_exam])->one();
        if (count($shstid)>0){
        $iscorrectempcheck = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->where(['shst_id' =>$shstid->student_marks_subjectexam_shst_id, 'shst_teacher_id' => Yii::$app->getid->getId()])->one();
        if (count($iscorrectempcheck) > 0)
            {
        
       
       // echo $which_exam;
    $sourceModel = new StudentMarks;
    $dataProvider = $sourceModel->search(Yii::$app->request->getQueryParams());
    $dataProvider->query->andWhere(['student_marks_subjectexam_id' => $which_exam]);
   // $dataProvider = $sourceModel->where(['student_marks_subjectexam_id' => $which_exam]);
    $models = $dataProvider->getModels();
    if (Model::loadMultiple($models, Yii::$app->request->post()) && Model::validateMultiple($models)) {



        $count = 0;
        foreach ($models as $index => $model) {
            //echo $model->student_marks_present_absent;
            //exit;
           
            $sumofmarks=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea+$model->intqthreeb+$model->intqfoura+$model->intqfourb+$model->surpriseqone+$model->surpriseqtwo+$model->surpriseqthree+$model->surpriseqfour+$model->surpriseqfive+$model->quizqone+$model->quizqtwo+$model->quizqthree+$model->quizqfour+$model->quizqfive+$model->quizqsix+$model->quizqseven+$model->quizqeight+$model->quizqnine+$model->quizqten+$model->labperformance+$model->labrecord+$model->seminarmaterial+$model->seminarpresentation+$model->seminarqueans+$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans;

            if ($sumofmarks>0){$model->student_marks_present_absent=1;}
            if ($model->save()) {
                $count++;
                Yii::$app->session->setFlash('success', "Your recent mark updates for this examination were saved successfully.");
                //echo $model->student_marks_id;
                //echo $sumofmarks;
                //echo "<br>";
           }
        }
        
        //return $this->redirect(['index']); // redirect to your next desired page
    } 
    else {
       $searchModel = new ExaminationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    }
    else {
       $searchModel = new ExaminationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

        }
    else {
       $searchModel = new ExaminationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
}
//


    /**
     * Finds the Examination model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Examination the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Examination::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
