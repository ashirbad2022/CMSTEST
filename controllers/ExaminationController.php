<?php

namespace app\modules\academics\controllers;

use Yii;
use yii\base\Model;
use app\modules\onlineexam\models\OnlineQuiz;
use app\modules\academics\models\Examination;
use app\modules\academics\models\ExaminationSearch;
use app\modules\academics\models\ExaminationAllSearch;
use app\modules\academics\models\ExaminationactiveSearch;
use app\modules\academics\models\ImprovementMasterSearch;
use app\modules\academics\models\StudentMarks;
use app\modules\academics\models\StudentMarksImpbkp;
use app\modules\academics\models\StudentMarksSearch;
use app\modules\academics\models\ImprovementapplyDate;
use app\modules\academics\models\ImprovementapplyreqDate;
use app\modules\academics\models\ImprovementapplyDateSearch;
use app\modules\academics\models\ImprovementapplyreqDateSearch;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuMasterSearch;
use app\modules\academics\models\UniversityMarks;
use app\modules\academics\models\UniversityMarksSearch;
use app\modules\academics\models\ImprovementMaster;
use app\modules\fees\models\StudentDemandEntry;
use app\modules\student\models\ImprovementtestCart;
use app\modules\student\models\ImprovementtestCartSearch;
use app\modules\student\models\ImprovementtestrecheckCartSearch;
use app\modules\student\models\ImprovementtestCartsplSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use pheme\grid\actions\ToggleAction;
use kartik\grid\EditableColumnAction;
use yii\helpers\ArrayHelper;
use yii\db\Query;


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
                    'batchinforeportexcel' => ['post'],
                    
                ],
            ],
        ];
    }

    /**
     * Lists all Examination models.
     * @return mixed
     */
     public function actionLinkquiz($id)
    {
     $model = Examination::findOne($id);
     if ($model->load(Yii::$app->request->post()))
        {
            if(Yii::$app->user->can('/academics/examination/linkquiz'))
            {
                $saveModel=Examination::findOne($model->subjectexam_id);
                $saveModel->markfetch_id=$model->markfetch_id;
                
                
                //$quizModelOld=OnlineQuiz::find()->andWhere(['exammodule_id'=>$model->subjectexam_id])->one();
                
                //if(isset($quizModelOld->exammodule_id))
                //{$quizModelOld->exammodule_id=0;}
                
                //echo $quizModelOld->quiz_name;
                //exit;
                
                $quizModel=OnlineQuiz::findOne(['quid'=>$model->markfetch_id]);
                //$quizModel->quiz_name=$quizModelOld->quiz_name;
                $quizModel->exammodule_id=$model->subjectexam_id;
                
                //$quizModelOld->save(false);
                $quizModel->save(false);
                
                
               if($saveModel->save(false))
               {
               Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Quiz linked.</div>'
  );
               return $this->redirect(['index']);    
               }
               else
               {
            Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Quiz can\'t be linked.</div>'
  );
               return $this->redirect(['index']); 
               }
            }
            else
            {
                Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Quiz can\'t be linked.</div>'
  );
               return $this->redirect(['index']);  
            }
            
        }
     return $this->renderAjax('_quiz_conducted', [
            'model' => $model,
            'id' => $id,
            ]);   
    }
     
      public function actionCreateimprovementexamsedate()
    {
        $model = new ImprovementapplyDate();

	if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
        	\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        	return ActiveForm::validate($model);
       	}

        if ($model->load(Yii::$app->request->post())) {

		$model->attributes = $_POST['ImprovementapplyDate'];
		$stop=0;
		$check=ImprovementapplyDate::findOne(['semdefined_id'=>$model->semdefined_id,'application_type'=>$model->application_type]);
		if(isset($check->start_date))
		if((strtotime($check->start_date)>=strtotime(date('Y-m-d')))){$stop++;}
		if(isset($check->end_date))
		if((strtotime($check->end_date)>=strtotime(date('Y-m-d')))){$stop++;}
		
		
		if($stop>0)
		{
		 Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Either an Application date already Scheduled or Open.</div>'
  );
  return $this->redirect(['examdate']);   
		}
	
		$model->start_date = Yii::$app->dateformatter->getDateFormat($_POST['ImprovementapplyDate']['start_date']);
		$model->end_date = Yii::$app->dateformatter->getDateFormat($_POST['ImprovementapplyDate']['end_date']);
		$model->created_by = Yii::$app->getid->getId();
		$model->created_at= new \yii\db\Expression('NOW()');
	
		if($model->save(false))
		{
		    Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Application activated.</div>'
  );
  return $this->redirect(['examdate']);
		}
			
		} else {
            return $this->redirect(['examdate']);
        }
    }
     
     public function actionBatchinforeportexcel($s,$b,$q,$d)
    {
     $file = $this->renderPartial('demand_info_report_excel', array(
            'selected_session'=>$s,
            'selected_batch'=>$b,
            'selected_section'=>$q,
            'selected_demand'=>$d,
            ));
            $fileName = "Student_Demand_and_Paid_Report".date('YmdHis').'.xls';
            $options = ['mimeType'=>'application/vnd.ms-excel'];
            return Yii::$app->excel->exportExcel($file, $fileName, $options);
    }
    
    public function actionStudentFees()
    {
        
        $model=new StudentDemandEntry();
        
        if ($model->load(Yii::$app->request->post()))   
        {
            
            if(empty($_POST['StudentDemandEntry']['report_section_id']))
            {
            \Yii::$app->getSession()->setFlash('batcherror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Plesae Select a Section!')."</b>");
                    return $this->redirect(['batchinforeport']);    
            }
            return $this->render('demand_report_batch_view',[
            'selected_session'=>$_POST['StudentDemandEntry']['demand_session'],
            'selected_batch'=>$_POST['StudentDemandEntry']['demand_batch'],
            'selected_section'=>$_POST['StudentDemandEntry']['report_section_id'],
            'selected_demand'=>$_POST['StudentDemandEntry']['demand_name'],
            
        ]);
        
        }
        return $this->render('demand_report_batch',['model'=>$model,]);
    
    }
    
    public function actionIndex()
    {
        $searchModel = new ExaminationactiveSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = ['pageSize' => 0];
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionImprtestmarkentry($s,$b,$e,$se,$en)
    {
        $iseligible=ImprovementMaster::find()->andWhere(['faculty_assigned'=>Yii::$app->getid->getId(),'is_status'=>1,'exam_no'=>$en,'subject_id'=>$s,'batch_id'=>$b,'sem'=>$se,'exam_id'=>$e])->one();
        if(isset($iseligible))
        {
            $searchModel = new StudentMarksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if($en==1)
        {
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_shst_semester'=>$se,'student_marks_shst_batch_id'=>$b,'student_marks_shst_subject_id'=>$s,'student_marks_subjectexam_exam_id'=>$e])->andWhere(['i1status'=>'Y'])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        }
        else if($en==2)
        {
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_shst_semester'=>$se,'student_marks_shst_batch_id'=>$b,'student_marks_shst_subject_id'=>$s,'student_marks_subjectexam_exam_id'=>$e])->andWhere(['i2status'=>'Y'])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        }
        else if($en==3)
        {
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_shst_semester'=>$se,'student_marks_shst_batch_id'=>$b,'student_marks_shst_subject_id'=>$s,'student_marks_subjectexam_exam_id'=>$e])->andWhere(['i3status'=>'Y'])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        }
         else if($en==4)
        {
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_shst_semester'=>$se,'student_marks_shst_batch_id'=>$b,'student_marks_shst_subject_id'=>$s,'student_marks_subjectexam_exam_id'=>$e])->andWhere(['i4status'=>'Y'])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        }
        else if($en==5)
        {
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_shst_semester'=>$se,'student_marks_shst_batch_id'=>$b,'student_marks_shst_subject_id'=>$s,'student_marks_subjectexam_exam_id'=>$e])->andWhere(['i5status'=>'Y'])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        }
        $model = new StudentMarks();
        return $this->render('stuview_int_markentry', [
            's'=>$s,
            'b'=>$b,
            'e'=>$e,
            'se'=>$se,
            'en'=>$en,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]); 
        }
        else
        {
         Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['improexamindex']);
    exit;      
        }
        
    }
    
    public function actionLabimproexamindex()
    {
        if(\app\modules\student\models\ImprovementtestCart::find()->joinWith('masterBy')->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'appl_type'=>'im'])->andWhere(['or',['exam_name'=>'spllab'],['exam_name'=>'lex']])->andWhere(['locunlock'=>0])->count()>0)
	    {
        return $this->render('index_impro_lab');
	    }
	    else
	    {
	    return $this->redirect(['/academics/default/index']);    
	    }
        
       
    }
    
    public function actionImproexamindex()
    {
        if(\app\modules\student\models\ImprovementtestCart::find()->joinWith('masterBy')->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'appl_type'=>'im'])->andWhere(['locunlock'=>0])->count()>0)
	    {
        $allstus=\app\modules\student\models\ImprovementtestCart::find()->joinWith('masterBy')->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'appl_type'=>'im'])->andWhere(['locunlock'=>0])->all();
	    $array=array();
	    foreach($allstus as $a)
	    {
	        $array[]=$a->against_rowid;
	    }
	    ###
	    $model = new StudentMarks();
	    $searchModel = new StudentMarksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['in','student_marks_id',$array]);
	    
	    
	    

        return $this->render('index_impro',['searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,]);
	    }
	    else
	    {
	    return $this->redirect(['/academics/default/index']);    
	    }
        
       
    }
    
    public function actionViewstudentsforimptest($s,$b,$e,$se,$en)
    {
     $searchModel = new StudentMarksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if($en==1)
        {
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_shst_semester'=>$se,'student_marks_shst_batch_id'=>$b,'student_marks_shst_subject_id'=>$s,'student_marks_subjectexam_exam_id'=>$e])->andWhere(['i1status'=>'Y'])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        }
        else if($en==2)
        {
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_shst_semester'=>$se,'student_marks_shst_batch_id'=>$b,'student_marks_shst_subject_id'=>$s,'student_marks_subjectexam_exam_id'=>$e])->andWhere(['i2status'=>'Y'])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        }
        else if($en==3)
        {
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_shst_semester'=>$se,'student_marks_shst_batch_id'=>$b,'student_marks_shst_subject_id'=>$s,'student_marks_subjectexam_exam_id'=>$e])->andWhere(['i3status'=>'Y'])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        }
         else if($en==4)
        {
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_shst_semester'=>$se,'student_marks_shst_batch_id'=>$b,'student_marks_shst_subject_id'=>$s,'student_marks_subjectexam_exam_id'=>$e])->andWhere(['i4status'=>'Y'])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        }
        else if($en==5)
        {
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_shst_semester'=>$se,'student_marks_shst_batch_id'=>$b,'student_marks_shst_subject_id'=>$s,'student_marks_subjectexam_exam_id'=>$e])->andWhere(['i5status'=>'Y'])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        }
        $model = new StudentMarks();
        return $this->render('stuview_int', [
            's'=>$s,
            'b'=>$b,
            'e'=>$e,
            'se'=>$se,
            'en'=>$en,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);   
    }
    
    public function actionExamsetting()
    {
        $searchModel = new ImprovementapplyreqDateSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $brands = ['Improvement Test', 'Re-Improvement Test','Supplementary-I','Supplementary-II'];
        $dataProvider->query->andWhere(['<=','start_date',date('Y-m-d')])->andWhere(['<=','end_date',date('Y-m-d')])->andWhere(['application_type'=>$brands]);
        $dataProvider->query->orderBy(['created_at'=>SORT_DESC]);
        $dataProvider->pagination = ['pageSize' => 0];
        $model = new ImprovementapplyreqDate();
        return $this->render('_allotment_index_', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
        
        
       // $searchModel = new ImprovementMasterSearch();
    //    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
      //  $dataProvider->query->orderBy(['created_at'=>SORT_DESC]);
    //    $dataProvider->pagination = ['pageSize' => 0];
      //  $model = new Examination();
    //    $model2 = new ImprovementMaster();
      //  return $this->render('improvementexamindex', [
        //    'searchModel' => $searchModel,
          //  'dataProvider' => $dataProvider,
            //'model' => $model,
            //'model2' => $model2,
    //    ]);
        
       
    }
    
    public function actionRecheckedpapershow()
    {
        $searchModel = new ImprovementapplyreqDateSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['<=','start_date',date('Y-m-d')])->andWhere(['<=','end_date',date('Y-m-d')])->andWhere(['application_type'=>'Rechecking']);
        $dataProvider->query->orderBy(['created_at'=>SORT_DESC]);
        $dataProvider->pagination = ['pageSize' => 0];
        $model = new ImprovementapplyreqDate();
        return $this->render('_allotment_index_coordinator', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
        
        
       
    }
    
    
    public function actionRecheckexamsetting()
    {
        $searchModel = new ImprovementapplyreqDateSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['<=','start_date',date('Y-m-d')])->andWhere(['<=','end_date',date('Y-m-d')])->andWhere(['application_type'=>'Rechecking']);
        $dataProvider->query->orderBy(['created_at'=>SORT_DESC]);
        $dataProvider->pagination = ['pageSize' => 30];
        $model = new ImprovementapplyreqDate();
        return $this->render('_allotment_index_recheck', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
        
        
       
        
       
    }
    
    
     public function actionFacultyAllotment($id)
    {
        
       if(isset($id))
       {
        $the=ImprovementapplyDate::findOne($id);   
        if((strtotime(date('Y-m-d'))>=strtotime($the->start_date)) AND (strtotime(date('Y-m-d'))<=strtotime($the->end_date)))
        {
         Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['examsetting']);
    exit;       
        } 
        else
        {
        $searchModel = new ImprovementtestCartsplSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        //$dataProvider->query->andWhere(['appl_id'=>$id])->andWhere(['<>','against_rowid','0'])->groupby('u_subject_id,exam_name')->orderBy(['exam_name'=>SORT_ASC,'u_subject_id'=>SORT_ASC]);
        $dataProvider->query->andWhere(['appl_id'=>$id])->andWhere(['<>','exam_name','ese'])->groupby('u_subject_id,exam_name,semester,subject_code')->orderBy(['exam_name'=>SORT_ASC,'u_subject_id'=>SORT_ASC]);
        $dataProvider->pagination = ['pageSize' => 50];
        $model = new ImprovementtestCart();
        return $this->render('_exam_list', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'id'=>$id
        ]);
        }
        
       }
       else
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['examsetting']);
    exit;       
       }
       
    }
    
    
     public function actionFacultyAllotmentre($id)
    {
        
       if(isset($id))
       {
        $the=ImprovementapplyDate::findOne($id);   
        if((strtotime(date('Y-m-d'))>=strtotime($the->start_date)) AND (strtotime(date('Y-m-d'))<=strtotime($the->end_date)))
        {
         Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['recheckexamsetting']);
    exit;       
        } 
        else
        {
        $searchModel = new ImprovementtestrecheckCartSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['appl_id'=>$id])->orderBy(['exam_name'=>SORT_ASC,'u_subject_id'=>SORT_ASC]);
        $dataProvider->pagination = ['pageSize' => 20];
        $model = new ImprovementtestCart();
        return $this->render('_exam_list_recheck', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'id'=>$id
        ]);
        }
        
       }
       else
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['recheckexamsetting']);
    exit;       
       }
       
    }
    
    
    public function actionDisplayScript($id)
    {
        
       if(isset($id))
       {
        $the=ImprovementapplyDate::findOne($id);   
        if((strtotime(date('Y-m-d'))>=strtotime($the->start_date)) AND (strtotime(date('Y-m-d'))<=strtotime($the->end_date)))
        {
         Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['recheckedpapershow']);
    exit;       
        } 
        else
        {
        $searchModel = new ImprovementtestCartSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['appl_id'=>$id])->orderBy(['exam_name'=>SORT_ASC,'u_subject_id'=>SORT_ASC]);
        $dataProvider->pagination = ['pageSize' => 0];
        $model = new ImprovementtestCart();
        return $this->render('_exam_list_recheck_show', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'id'=>$id
        ]);
        }
        
       }
       else
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['recheckedpapershow']);
    exit;       
       }
       
    }
    
    public function actionExamdate()
    {
        $searchModel = new ImprovementapplyDateSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->orderBy(['created_at'=>SORT_DESC]);
        $dataProvider->pagination = ['pageSize' => 30];
        $model = new ImprovementapplyDate();
        return $this->render('_improvementexamapplyindex', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
        
       
    }
    
    public function actionApplicant()
    {
        $searchModel = new ImprovementapplyDateSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->orderBy(['created_at'=>SORT_DESC]);
        $dataProvider->pagination = ['pageSize' => 0];
        $model = new ImprovementapplyDate();
        return $this->render('_applicant_index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
        
       
    }
    
    public function actionApplicantList($id)
    {
        
       if(isset($id))
       {
        $the=ImprovementapplyDate::findOne($id);   
        if((strtotime(date('Y-m-d'))>=strtotime($the->start_date)) AND (strtotime(date('Y-m-d'))<=strtotime($the->end_date)))
        {
         Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['applicant']);
    exit;       
        } 
        else
        {
        $searchModel = new ImprovementtestCartSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['appl_id'=>$id]);
        $dataProvider->pagination = ['pageSize' => 0];
        $model = new ImprovementtestCart();
        return $this->render('_applicant_list', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'id'=>$id
        ]);
        }
        
       }
       else
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['applicant']);
    exit;       
       }
       
    }
    
     public function actionCreateimprovementexam()
    {
        
    $model=new Examination();
        
        if ($model->load(Yii::$app->request->post()))   
        {    
        $modelimprovement=new ImprovementMaster();  
        $con=explode(',',$_POST['Examination']['subj_name']);
        $modelimprovement->exam_id=$con[0];
        $modelimprovement->subject_id=$con[1];
        $modelimprovement->noofstudents=count($_POST['Examination']['stu_name']);
        $modelimprovement->batch_id=$con[2];
        $modelimprovement->sem=$con[3];
        $modelimprovement->created_by=Yii::$app->getid->getId();
        $modelimprovement->created_at=new \yii\db\Expression('NOW()');
        $counter=ImprovementMaster::find()->andWhere(['exam_id'=>$con[0],'subject_id'=>$con[1],'batch_id'=>$con[2],'sem'=>$con[3]])->count();
       $modelimprovement->exam_no=$counter+1;
       $c=0;
       if($modelimprovement->save())
       {
           $var=$_POST['Examination']['stu_name'];
       foreach($var as $v)
       {
           $student=StudentMarks::findOne($v);
           if($counter==0)
           {
               $student->i1status="Y";
               $student->save(false);
               $c++;
           }
           else if($counter==1)
           {
               $student->i2status="Y";
               $student->save(false);
               $c++;
           }
           else if($counter==2)
           {
               $student->i3status="Y";
               $student->save(false);
               $c++;
           }
           else if($counter==3)
           {
               $student->i4status="Y";
               $student->save(false);
               $c++;
           }
           else if($counter==4)
           {
               $student->i5status="Y";
               $student->save(false);
               $c++;
           }
       }
       if($c>0)
       {
       Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! '.$c.' no. of Students</strong> Enrolled for the improvement examination.</div>'
  );
    return $this->redirect(['examsetting']);
    exit;
           
       }
    else
    {
    Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> Something went wrong.</div>'
  );
    return $this->redirect(['examsetting']);
    exit;    
    }
    
       }
       
       
    }
    }
    
    
    
     public function actionReport()
    {
        $searchModel = new ExaminationAllSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->orderBy(['created_at'=>SORT_DESC]);
        $model = new Examination();
        return $this->render('report', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
     public function actionBackPapers()
    {
        $searchModel = new UniversityMarksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['LIKE','grade','F'])->orderBy(['sl_no'=>SORT_DESC]);
        $model = new UniversityMarks();
        return $this->render('back-paper-student', [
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
    public function actionStuview($id)
    {
        
          
        $searchModel = new StudentMarksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->joinwith('stuInfos')->joinwith('stuMasters')->andWhere(['student_marks_subjectexam_id'=>$id])->andWhere([ 'student_marks_present_absent' => 1])->orderBy(['stu_master.att_serial' => SORT_ASC]);
        $model = new StudentMarks();
        return $this->render('stuview', [
            'examid' => $id,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
     public function actionUnmarked($id)
    {
        return $this->render('unmarked', [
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
        $searchModel = new ExaminationactiveSearch();
    
        
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = ['pageSize' => 0];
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
            if($model->subjectexam_exam_id==70 || $model->subjectexam_exam_id==71 || $model->subjectexam_exam_id==72 || $model->subjectexam_exam_id==73 || $model->subjectexam_exam_id==80 || $model->subjectexam_exam_id==81 || $model->subjectexam_exam_id==83 || $model->subjectexam_exam_id==84 || $model->subjectexam_exam_id==85 || $model->subjectexam_exam_id==86 || $model->subjectexam_exam_id==87 || $model->subjectexam_exam_id==88)
            {
                
                if($model->subjectexam_exam_id==70){$modulename="Module-1";}
                else if($model->subjectexam_exam_id==71){$modulename="Module-2";}
                else if($model->subjectexam_exam_id==72){$modulename="Module-3";}
                else if($model->subjectexam_exam_id==73){$modulename="Module-4";}
                 else if($model->subjectexam_exam_id==80){$modulename="Module-5";}
                  else if($model->subjectexam_exam_id==81){$modulename="Module-6";}
                   else if($model->subjectexam_exam_id==83){$modulename="Module-7";}
                    else if($model->subjectexam_exam_id==84){$modulename="Module-8";}
                     else if($model->subjectexam_exam_id==85){$modulename="Module-9";}
                      else if($model->subjectexam_exam_id==86){$modulename="Module-10";}
                       else if($model->subjectexam_exam_id==87){$modulename="Module-11";}
                        else if($model->subjectexam_exam_id==88){$modulename="Module-12";}
                $what=\app\modules\academics\models\SectionHouseSubjectTeacher::findOne($model->subjectexam_shst_id); 
                $testname=\app\modules\course\models\Subjects::findOne($what->shst_subject_id)->subject_name."/".$modulename;
                
                Yii::$app->db->createCommand()->insert('savsoft_quiz', [
    'quiz_name' => $testname,
    'gids' => $what->shst_batch_id,
    'shids'=>$what->shst_batch_id."^".$what->shst_section_house_type."^".$what->shst_section_house_id,
    'noq'=>0,
    'correct_score'=>1,
    'incorrect_score' => 0,
    'maximum_attempts'=>1,
    'pass_percentage'=>40,
    'view_answer'=>0,
    'camera_req'=>0,
    'question_selection'=>0,
    'gen_certificate'=>0,
    'with_login'=>1,
    'screated_by'=>$model->created_by,
    'screated_at'=>$model->created_at,
    'exammodule_id'=>$model->subjectexam_id 
])->execute();   

$idtoinsert = (new Query())->select('quid')
    ->from('savsoft_quiz')
    ->where(['exammodule_id' =>$model->subjectexam_id])
    ->scalar();

$newmodel=Examination::findOne($model->subjectexam_id);    
$newmodel->markfetch_id=$idtoinsert;
$newmodel->update();
    
            }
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
        $howmanysaved="0";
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
        if (!is_null($iscorrectempcheck))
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

            if ($examtype->exam_alias=='IN' or $examtype->exam_alias=='IA' or $examtype->exam_alias=='IE')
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
        
         if($examtype->exam_alias=='IA' OR $examtype->exam_alias=='IE')
        {
         $savemodel->intqoneb='0'; 
         $savemodel->intqonec='0';
         $savemodel->intqoned='0';
         $savemodel->intqonee='0';
         $savemodel->intqonef='0'; 
        }
        else
        {
        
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
        else{$savemodel->intqonef='0';}
        }
        if ($formDetail['intqtwoa']<>'')
        {
            $savemodel->intqtwoa=round($formDetail['intqtwoa']);
        }
        else{$savemodel->intqtwoa='0';}
        
        if($examtype->exam_alias=='IA' OR $examtype->exam_alias=='IE')
        {
        $savemodel->intqtwob='0';
        }
        else
        {
         if ($formDetail['intqtwob']<>'')
        {
            $savemodel->intqtwob=round($formDetail['intqtwob']);
        }
        else{$savemodel->intqtwob='0';}
        }
         if ($formDetail['intqthreea']<>'')
        {
            $savemodel->intqthreea=round($formDetail['intqthreea']);
        }
        else{$savemodel->intqthreea='0';}
        if($examtype->exam_alias=='IA' OR $examtype->exam_alias=='IE')
        {
        $savemodel->intqthreeb='0';
        }
        else
        {
        if ($formDetail['intqthreeb']<>'')
        {
            $savemodel->intqthreeb=round($formDetail['intqthreeb']);
        }
        else{$savemodel->intqthreeb='0';}
        }
        
        if($examtype->exam_alias=='IA' OR $examtype->exam_alias=='IE')
        {
         $savemodel->intqfoura='0';
         $savemodel->intqfourb='0';
        }
        else
        {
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
        }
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
        
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
        
        $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        
        
        $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        
        
        if($examtype->exam_alias=='IA')
        {
            $savemodel->full_mark='20';
        }
        else if($examtype->exam_alias=='IE')
        {
            $savemodel->full_mark='100';
        }
        else
        {
        $savemodel->full_mark='30';
        }
        if (($savemodel->intqonea+$savemodel->intqoneb+$savemodel->intqonec+$savemodel->intqoned+$savemodel->intqonee+$savemodel->intqtwoa+$savemodel->intqtwob+$savemodel->intqthreea+$savemodel->intqthreeb+$savemodel->intqfoura+$savemodel->intqfourb) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
        //
        
        if ($examtype->exam_alias=='MPI')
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
        else{$savemodel->intqonef='0';}
        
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
       
        $savemodel->intqthreeb='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
        
        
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
        
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
        
        $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        
        
        $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        
        
       
            $savemodel->full_mark='400';
       
        if (($savemodel->intqonea+$savemodel->intqoneb+$savemodel->intqonec+$savemodel->intqoned+$savemodel->intqonee+$savemodel->intqtwoa+$savemodel->intqtwob+$savemodel->intqthreea) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
            
            
             if ($examtype->exam_alias=='MMP')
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
        
        $savemodel->intqonef='0';
        $savemodel->intqtwoa='0';
        $savemodel->intqtwob='0';
        $savemodel->intqthreea='0';
       
        $savemodel->intqthreeb='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
        
        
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
        
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
        
        $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        
        
        $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        
        
       
            $savemodel->full_mark='400';
       
        if (($savemodel->intqonea+$savemodel->intqoneb+$savemodel->intqonec+$savemodel->intqoned+$savemodel->intqonee) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
            
             if ($examtype->exam_alias=='BMP')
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
        else{$savemodel->intqonef='0';}
        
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
        
       
       
        $savemodel->intqthreeb='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
        
        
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
        
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
        
        $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        
        
        $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        
        
       
            $savemodel->full_mark='400';
       
        if (($savemodel->intqonea+$savemodel->intqoneb+$savemodel->intqonec+$savemodel->intqoned+$savemodel->intqonee+$savemodel->intqonef+$savemodel->intqtwoa+$savemodel->intqtwob+$savemodel->intqthreea) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
        //###//
        if ($examtype->exam_alias=='IO')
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

        if ($formDetail['int_1']<>'')
        {
            $savemodel->int_1=round($formDetail['int_1']);

        }
        else{$savemodel->int_1='0';}
        if ($formDetail['int_2']<>'')
        {
            $savemodel->int_2=round($formDetail['int_2']);

        }
        else{$savemodel->int_2='0';}
        if ($formDetail['int_3']<>'')
        {
            $savemodel->int_3=round($formDetail['int_3']);

        }
        else{$savemodel->int_3='0';}
        if ($formDetail['int_4']<>'')
        {
            $savemodel->int_4=round($formDetail['int_4']);

        }
        else{$savemodel->int_4='0';}
        
        if ($formDetail['int_5']<>'')
        {
            $savemodel->int_5=round($formDetail['int_5']);

        }
        else{$savemodel->int_5='0';}
        if ($formDetail['int_6']<>'')
        {
            $savemodel->int_6=round($formDetail['int_6']);

        }
        else{$savemodel->int_6='0';}
        if ($formDetail['int_7']<>'')
        {
            $savemodel->int_7=round($formDetail['int_7']);

        }
        else{$savemodel->int_7='0';}
        if ($formDetail['int_8']<>'')
        {
            $savemodel->int_8=round($formDetail['int_8']);

        }
        else{$savemodel->int_8='0';}
        if ($formDetail['int_9']<>'')
        {
            $savemodel->int_9=round($formDetail['int_9']);

        }
        else{$savemodel->int_9='0';}
        if ($formDetail['int_10']<>'')
        {
            $savemodel->int_10=round($formDetail['int_10']);

        }
        else{$savemodel->int_10='0';}
        if ($formDetail['int_11']<>'')
        {
            $savemodel->int_11=round($formDetail['int_11']);

        }
        else{$savemodel->int_11='0';}
        if ($formDetail['int_12']<>'')
        {
            $savemodel->int_12=round($formDetail['int_12']);

        }
        else{$savemodel->int_12='0';}
        if ($formDetail['int_13']<>'')
        {
            $savemodel->int_13=round($formDetail['int_13']);

        }
        else{$savemodel->int_13='0';}
        if ($formDetail['int_14']<>'')
        {
            $savemodel->int_14=round($formDetail['int_14']);

        }
        else{$savemodel->int_14='0';}
        
        if ($formDetail['int_15']<>'')
        {
            $savemodel->int_15=round($formDetail['int_15']);

        }
        else{$savemodel->int_15='0';}
        
        if ($formDetail['int_16']<>'')
        {
            $savemodel->int_16=round($formDetail['int_16']);

        }
        else{$savemodel->int_16='0';}
        
        if ($formDetail['int_17']<>'')
        {
            $savemodel->int_17=round($formDetail['int_17']);

        }
        else{$savemodel->int_17='0';}
        
        if ($formDetail['int_18']<>'')
        {
            $savemodel->int_18=round($formDetail['int_18']);

        }
        else{$savemodel->int_18='0';}
        
        if ($formDetail['int_19']<>'')
        {
            $savemodel->int_19=round($formDetail['int_19']);

        }
        else{$savemodel->int_19='0';}
        if ($formDetail['int_20']<>'')
        {
            $savemodel->int_20=round($formDetail['int_20']);

        }
        else{$savemodel->int_20='0';}
        if ($formDetail['int_21']<>'')
        {
            $savemodel->int_21=round($formDetail['int_21']);

        }
        else{$savemodel->int_21='0';}
        
        if ($formDetail['int_22']<>'')
        {
            $savemodel->int_22=round($formDetail['int_22']);

        }
        else{$savemodel->int_22='0';}
        
        if ($formDetail['int_23']<>'')
        {
            $savemodel->int_23=round($formDetail['int_23']);

        }
        else{$savemodel->int_23='0';}
        
        if ($formDetail['int_24']<>'')
        {
            $savemodel->int_24=round($formDetail['int_24']);

        }
        else{$savemodel->int_24='0';}
        
        if ($formDetail['int_25']<>'')
        {
            $savemodel->int_25=round($formDetail['int_25']);

        }
        else{$savemodel->int_25='0';}
        
        if ($formDetail['int_26']<>'')
        {
            $savemodel->int_26=round($formDetail['int_26']);

        }
        else{$savemodel->int_26='0';}
        
        if ($formDetail['int_27']<>'')
        {
            $savemodel->int_27=round($formDetail['int_27']);

        }
        else{$savemodel->int_27='0';}
        
        if ($formDetail['int_28']<>'')
        {
            $savemodel->int_28=round($formDetail['int_28']);

        }
        else{$savemodel->int_28='0';}
        
        if ($formDetail['int_29']<>'')
        {
            $savemodel->int_29=round($formDetail['int_29']);

        }
        else{$savemodel->int_29='0';}
        
        if ($formDetail['int_30']<>'')
        {
            $savemodel->int_30=round($formDetail['int_30']);

        }
        else{$savemodel->int_30='0';}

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
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        
         $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';

        $savemodel->full_mark='30';

        if (($savemodel->int_1+$savemodel->int_2+$savemodel->int_3+$savemodel->int_4+$savemodel->int_5+$savemodel->int_6+$savemodel->int_7+$savemodel->int_8+$savemodel->int_9+$savemodel->int_10+$savemodel->int_11+$savemodel->int_12+$savemodel->int_13+$savemodel->int_14+$savemodel->int_15+$savemodel->int_16+$savemodel->int_17+$savemodel->int_18+$savemodel->int_19+$savemodel->int_20+$savemodel->int_21+$savemodel->int_22+$savemodel->int_23+$savemodel->int_24+$savemodel->int_25+$savemodel->int_26+$savemodel->int_27+$savemodel->int_28+$savemodel->int_29+$savemodel->int_30) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
        
        //##//
        if ($examtype->exam_alias=='DI')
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
        
        
       
        $savemodel->intqonef='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        
         $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';

        $savemodel->full_mark='20';

        if (($savemodel->intqonea+$savemodel->intqoneb+$savemodel->intqonec+$savemodel->intqoned+$savemodel->intqonee+$savemodel->intqtwoa+$savemodel->intqtwob+$savemodel->intqthreea+$savemodel->intqthreeb) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
         #########
         ###SIP
 if ($examtype->exam_alias=='SI' OR $examtype->exam_alias=='WIP')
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
        else{$savemodel->intqonef='0';}
        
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
        
        
       
       
        $savemodel->intqthreea='0';
        $savemodel->intqthreeb='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        
         $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';

        $savemodel->full_mark='100';

        if (($savemodel->intqonea+$savemodel->intqoneb+$savemodel->intqonec+$savemodel->intqoned+$savemodel->intqonee+$savemodel->intqtwoa+$savemodel->intqtwob+$savemodel->intqonef) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }

###         
         
         
          if ($examtype->exam_alias=='MT')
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
        
         if (isset($formDetail['module1']) AND is_numeric($formDetail['module1']))
        {
            $savemodel->module1=round($formDetail['module1']);
        }
        else{$savemodel->module1='0';}
        
        if (isset($formDetail['module2']) AND is_numeric($formDetail['module2']))
        {
            $savemodel->module2=round($formDetail['module2']);
        }
        else{$savemodel->module2='0';}
        
        if (isset($formDetail['module3']) AND is_numeric($formDetail['module3']))
        {
            $savemodel->module3=round($formDetail['module3']);
        }
        else{$savemodel->module3='0';}
        
        if (isset($formDetail['module4']) AND is_numeric($formDetail['module4']))
        {
            $savemodel->module4=round($formDetail['module4']);
        }
        else{$savemodel->module4='0';}

        $savemodel->intqonea='0';
        $savemodel->intqoneb='0';
        $savemodel->intqonec='0';
        $savemodel->intqoned='0';
        $savemodel->intqonee='0';
        $savemodel->intqtwoa='0';
        $savemodel->intqtwob='0';
        $savemodel->intqthreea='0';
        $savemodel->intqthreeb='0';
   
        $savemodel->intqonef='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
       
 $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        $savemodel->full_mark='100';

        if (($savemodel->module1+$savemodel->module2+$savemodel->module3+$savemodel->module4) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
    ####
    if ($examtype->exam_alias=='MTP' OR $examtype->exam_alias=='MIP')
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
        
     
        
        
        
         if ($formDetail['mtechp_assessment']<>'')
        {
            $savemodel->mtechp_assessment=round($formDetail['mtechp_assessment']);
        }
        else{$savemodel->mtechp_assessment='0';}
        
        if ($formDetail['mtechp_report']<>'')
        {
            $savemodel->mtechp_report=round($formDetail['mtechp_report']);
        }
        else{$savemodel->mtechp_report='0';}
        
        if ($formDetail['mtechp_viva']<>'')
        {
            $savemodel->mtechp_viva=round($formDetail['mtechp_viva']);
        }
        else{$savemodel->mtechp_viva='0';}
        
       
        $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        $savemodel->intqonea='0';
        $savemodel->intqoneb='0';
        $savemodel->intqonec='0';
        $savemodel->intqoned='0';
        $savemodel->intqonee='0';
        $savemodel->intqtwoa='0';
        $savemodel->intqtwob='0';
        $savemodel->intqthreea='0';
        $savemodel->intqthreeb='0';
   
        $savemodel->intqonef='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
       
    if ($examtype->exam_alias=='MTP'){$savemodel->full_mark='500';}
    else if ($examtype->exam_alias=='MIP'){$savemodel->full_mark='300';}
        
        
        
        
       
        

        if (($savemodel->mtechp_assessment+$savemodel->mtechp_report+$savemodel->mtechp_viva) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
    ###
    
    
    if ($examtype->exam_alias=='STW')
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
        
     
        
        
        
      
        
        if ($formDetail['mtechp_viva']<>'')
        {
            $savemodel->mtechp_viva=round($formDetail['mtechp_viva']);
        }
        else{$savemodel->mtechp_viva='0';}
        
       $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        $savemodel->intqonea='0';
        $savemodel->intqoneb='0';
        $savemodel->intqonec='0';
        $savemodel->intqoned='0';
        $savemodel->intqonee='0';
        $savemodel->intqtwoa='0';
        $savemodel->intqtwob='0';
        $savemodel->intqthreea='0';
        $savemodel->intqthreeb='0';
   
        $savemodel->intqonef='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
       
    $savemodel->full_mark='100';
        
        
        
        
       
        

        if ($savemodel->mtechp_viva > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
            #########
            if ($examtype->exam_alias=='MTM')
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
        
         if ($formDetail['module1']<>'')
        {
            $savemodel->module1=round($formDetail['module1']);
        }
        else{$savemodel->module1='0';}
        
        
            $savemodel->module2=0;
       
            $savemodel->module3=0;
       
            $savemodel->module4=0;
      

        $savemodel->intqonea='0';
        $savemodel->intqoneb='0';
        $savemodel->intqonec='0';
        $savemodel->intqoned='0';
        $savemodel->intqonee='0';
        $savemodel->intqtwoa='0';
        $savemodel->intqtwob='0';
        $savemodel->intqthreea='0';
        $savemodel->intqthreeb='0';
   
        $savemodel->intqonef='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
       
 $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        $savemodel->full_mark='100';

        if ($savemodel->module1 > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
            
            if ($examtype->exam_alias=='PD')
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
        
        $savemodel->intqonee='0';
        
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
         
        $savemodel->intqthreea='0';
        
        $savemodel->intqthreeb='0';
        
        
       
        $savemodel->intqonef='0';
        $savemodel->intqfoura='0';
        $savemodel->intqfourb='0';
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
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
 $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        $savemodel->full_mark='50';

        if (($savemodel->intqonea+$savemodel->intqoneb+$savemodel->intqonec+$savemodel->intqoned+$savemodel->intqtwoa+$savemodel->intqtwob) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                
        
                if($savemodel->save()){$howmanysaved++;}
            }
            
            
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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';


$savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
         $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        $savemodel->full_mark='10';
                
        if (($savemodel->quizqone+$savemodel->quizqtwo+$savemodel->quizqthree+$savemodel->quizqfour+$savemodel->quizqfive+$savemodel->quizqsix+$savemodel->quizqseven+$savemodel->quizqeight+$savemodel->quizqnine+$savemodel->quizqten) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }

                if($savemodel->save()){$howmanysaved++;}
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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
 $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        $savemodel->full_mark='10';
                
        if (($savemodel->surpriseqone+$savemodel->surpriseqtwo+$savemodel->surpriseqthree+$savemodel->surpriseqfour+$savemodel->surpriseqfive) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                if($savemodel->save()){$howmanysaved++;}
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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
 $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        $savemodel->full_mark='10';
                
        if (($savemodel->labperformance+$savemodel->labrecord) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                if($savemodel->save()){$howmanysaved++;}
            }
            //
            if ($examtype->exam_alias=='IA2')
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
        
        $savemodel->labrecord='0';
        $savemodel->labperformance='0';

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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
 $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        $savemodel->full_mark='25';
                
        if ($savemodel->intqonea > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                if($savemodel->save()){$howmanysaved++;}
            }
            
            if ($examtype->exam_alias=='QA' OR $examtype->exam_alias=='SA' OR $examtype->exam_alias=='AA' OR $examtype->exam_alias=='MP' OR $examtype->exam_alias=='Q1' OR $examtype->exam_alias=='Q2' OR $examtype->exam_alias=='Q3' OR $examtype->exam_alias=='Q4' OR $examtype->exam_alias=='Q5' OR $examtype->exam_alias=='Q6' OR $examtype->exam_alias=='Q7' OR $examtype->exam_alias=='Q8' OR $examtype->exam_alias=='Q9' OR $examtype->exam_alias=='Q10' OR $examtype->exam_alias=='Q11' OR $examtype->exam_alias=='Q12')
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


        
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        if($examtype->exam_alias=='AA')
        {
        if ($formDetail['assignment']<>'')
        {
            $savemodel->assignment=round($formDetail['assignment']);

        }
        else{$savemodel->assignment='0';}
        }
       
        

        if($examtype->exam_alias=='MP' OR $examtype->exam_alias=='Q1' OR $examtype->exam_alias=='Q2' OR $examtype->exam_alias=='Q3' OR $examtype->exam_alias=='Q4' OR $examtype->exam_alias=='Q5' OR $examtype->exam_alias=='Q6' OR $examtype->exam_alias=='Q7' OR $examtype->exam_alias=='Q8' OR $examtype->exam_alias=='Q9' OR $examtype->exam_alias=='Q10' OR $examtype->exam_alias=='Q11' OR $examtype->exam_alias=='Q12')
        {
        if ($formDetail['miniproject']<>'')
        {
            $savemodel->miniproject=round($formDetail['miniproject']);

        }
        else{$savemodel->miniproject='0';}
        }
        


        if($examtype->exam_alias=='SA')
        {
        if ($formDetail['surpriseqone']<>'')
        {
            $savemodel->surpriseqone=round($formDetail['surpriseqone']);

        }
        else{$savemodel->surpriseqone='0';}
        }
        else
        {
        $savemodel->surpriseqone='0';
        }

        if($examtype->exam_alias=='QA')
        {
        if ($formDetail['quizqone']<>'')
        {
            $savemodel->quizqone=round($formDetail['quizqone']);

        }
        else{$savemodel->quizqone='0';}
        }
        else
        {
        $savemodel->quizqone='0';
        }

         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
       
        $savemodel->labrecord='0';
        $savemodel->labperformance='0';
        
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
        
        $savemodel->surpriseqtwo='0';
        $savemodel->surpriseqthree='0';
        $savemodel->surpriseqfour='0';
        $savemodel->surpriseqfive='0';
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        
         $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';

        if($examtype->exam_alias=='QA' OR $examtype->exam_alias=='SA' OR $examtype->exam_alias=='AA')
        {
        $savemodel->full_mark='5';
        }
        else if($examtype->exam_alias=='MP' OR $examtype->exam_alias=='Q1' OR $examtype->exam_alias=='Q2' OR $examtype->exam_alias=='Q3' OR $examtype->exam_alias=='Q4' OR $examtype->exam_alias=='Q5' OR $examtype->exam_alias=='Q6' OR $examtype->exam_alias=='Q7' OR $examtype->exam_alias=='Q8' OR $examtype->exam_alias=='Q9' OR $examtype->exam_alias=='Q10' OR $examtype->exam_alias=='Q11' OR $examtype->exam_alias=='Q12'){$savemodel->full_mark='10';}
        
                
        if (($savemodel->assignment+$savemodel->miniproject+$savemodel->surpriseqone+$savemodel->quizqone) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                if($savemodel->save()){$howmanysaved++;}
            }
            
if ($examtype->exam_alias=='SM' or $examtype->exam_alias=='SD')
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
        
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        
         $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';

        if($examtype->exam_alias=='SD')
        {
        $savemodel->full_mark='50';    
        }
        else
        {
        $savemodel->full_mark='100';
        }
        
                if (($savemodel->seminarmaterial+$savemodel->seminarpresentation+$savemodel->seminarqueans) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
        
                if($savemodel->save()){$howmanysaved++;}
            }
            //
            #############^^^^@###########
            
            if ($examtype->exam_alias=='LA')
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
        
        
      

       $savemodel->labperformance='0';
       $savemodel->labrecord='0';
        if ($formDetail['lab_exam_marks']<>'')
        {
            $savemodel->lab_exam_marks=round($formDetail['lab_exam_marks']);
        }
        else{$savemodel->lab_exam_marks='0';}
        
        
        
        
       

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
        $savemodel->surpriseqone='0';
        $savemodel->surpriseqtwo='0';
        $savemodel->surpriseqthree='0';
        $savemodel->surpriseqfour='0';
        $savemodel->surpriseqfive='0';
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
      
        
        $savemodel->entreprenurshipmaterial='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshipqueans='0';
       
       $savemodel->ent_1='0';
       $savemodel->ent_2='0';
       $savemodel->ent_3='0';
       $savemodel->ent_4='0';
       $savemodel->ent_5='0';
       $savemodel->ent_6='0';
       $savemodel->ent_7='0';
       $savemodel->ent_8='0';
       $savemodel->ent_9='0';
       $savemodel->ent_10='0';
       $savemodel->ent_11='0';
       $savemodel->ent_12='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
         $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        $savemodel->full_mark='100';
                $savemodel->lab_attendance = 0;
        if (($savemodel->lab_exam_marks) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                      ###
       
        ###
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                   
                }
                if($savemodel->save()){$howmanysaved++;}
            }
            
          
          
          if ($examtype->exam_alias=='EA')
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
        if ($formDetail['labrecord']<>'')
        {
            $savemodel->labrecord=round($formDetail['labrecord']);

        }
        else{$savemodel->labrecord='0';}
        
        $savemodel->lab_exam_marks='0';
        
        
        
        
       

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
        $savemodel->surpriseqone='0';
        $savemodel->surpriseqtwo='0';
        $savemodel->surpriseqthree='0';
        $savemodel->surpriseqfour='0';
        $savemodel->surpriseqfive='0';
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
      
        
        $savemodel->entreprenurshipmaterial='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshipqueans='0';
       
       $savemodel->ent_1='0';
       $savemodel->ent_2='0';
       $savemodel->ent_3='0';
       $savemodel->ent_4='0';
       $savemodel->ent_5='0';
       $savemodel->ent_6='0';
       $savemodel->ent_7='0';
       $savemodel->ent_8='0';
       $savemodel->ent_9='0';
       $savemodel->ent_10='0';
       $savemodel->ent_11='0';
       $savemodel->ent_12='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
         $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        $savemodel->full_mark='100';
                
        if (($savemodel->labperformance+$savemodel->labrecord) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                      ###
       
                $savemodel->lab_attendance = 10;
        
        ###
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                    if($savemodel->student_marks_present_absent=='1')
                    $savemodel->lab_attendance=10;
                    else
                    $savemodel->lab_attendance=0;
                }
                if($savemodel->save()){$howmanysaved++;}
            }  
            
            
            #############^%%%%#################
            if ($examtype->exam_alias=='EN')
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

        if ($formDetail['ent_1']<>'')
        {
            $savemodel->ent_1=round($formDetail['ent_1']);

        }
        else{$savemodel->ent_1='0';}
        if ($formDetail['ent_2']<>'')
        {
            $savemodel->ent_2=round($formDetail['ent_2']);

        }
        else{$savemodel->ent_3='0';}
        if ($formDetail['ent_4']<>'')
        {
            $savemodel->ent_4=round($formDetail['ent_4']);
        }
        else{$savemodel->ent_4='0';}
        
         if ($formDetail['ent_5']<>'')
        {
            $savemodel->ent_5=round($formDetail['ent_5']);
        }
        else{$savemodel->ent_5='0';}
        
         if ($formDetail['ent_6']<>'')
        {
            $savemodel->ent_6=round($formDetail['ent_6']);
        }
        else{$savemodel->ent_6='0';}
        
         if ($formDetail['ent_7']<>'')
        {
            $savemodel->ent_7=round($formDetail['ent_7']);
        }
        else{$savemodel->ent_7='0';}
        
         if ($formDetail['ent_8']<>'')
        {
            $savemodel->ent_8=round($formDetail['ent_8']);
        }
        else{$savemodel->ent_8='0';}
        
         if ($formDetail['ent_9']<>'')
        {
            $savemodel->ent_9=round($formDetail['ent_9']);
        }
        else{$savemodel->ent_9='0';}
        
         if ($formDetail['ent_10']<>'')
        {
            $savemodel->ent_10=round($formDetail['ent_10']);
        }
        else{$savemodel->ent_10='0';}
        
        if ($formDetail['ent_11']<>'')
        {
            $savemodel->ent_11=$formDetail['ent_11'];
        }
        else{$savemodel->ent_11='0';}
        
        if ($formDetail['ent_12']<>'')
        {
            $savemodel->ent_12=$formDetail['ent_12'];
        }
        else{$savemodel->ent_12='0';}
       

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
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
        $savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
        $savemodel->entreprenurshipmaterial='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshippresentation='0';
        $savemodel->entreprenurshipqueans='0';
        $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';

        $savemodel->full_mark='100';
                
        if (($savemodel->ent_1+$savemodel->ent_2+$savemodel->ent_3+$savemodel->ent_4+$savemodel->ent_5+$savemodel->ent_6+$savemodel->ent_7+$savemodel->ent_8+$savemodel->ent_9+$savemodel->ent_10+$savemodel->ent_11+$savemodel->ent_12) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                if($savemodel->save()){$howmanysaved++;}
            }
            
if ($examtype->exam_alias=='PR' OR $examtype->exam_alias=='PA' OR $examtype->exam_alias=='SP' OR $examtype->exam_alias=='P1' OR $examtype->exam_alias=='P2' OR $examtype->exam_alias=='P3' OR $examtype->exam_alias=='P4')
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
       
        $savemodel->seminarqueans='0';
        $savemodel->surpriseqone='0';
        $savemodel->surpriseqtwo='0';
        $savemodel->surpriseqthree='0';
        $savemodel->surpriseqfour='0';
        $savemodel->surpriseqfive='0';
        $savemodel->int_1='0';
        $savemodel->int_2='0';
        $savemodel->int_3='0';
        $savemodel->int_4='0';
        $savemodel->int_5='0';
        $savemodel->int_6='0';
        $savemodel->int_7='0';
        $savemodel->int_8='0';
        $savemodel->int_9='0';
        $savemodel->int_10='0';
        $savemodel->int_11='0';
        $savemodel->int_12='0';
        $savemodel->int_13='0';
        $savemodel->int_14='0';
        $savemodel->int_15='0';
        $savemodel->int_16='0';
        $savemodel->int_17='0';
        $savemodel->int_18='0';
        $savemodel->int_19='0';
        $savemodel->int_21='0';
        $savemodel->int_22='0';
        $savemodel->int_23='0';
        $savemodel->int_24='0';
        $savemodel->int_25='0';
        $savemodel->int_26='0';
        $savemodel->int_27='0';
        $savemodel->int_28='0';
        $savemodel->int_29='0';
        $savemodel->int_30='0';
        
        $savemodel->ent_1='0';
        $savemodel->ent_2='0';
        $savemodel->ent_3='0';
        $savemodel->ent_4='0';
        $savemodel->ent_5='0';
        $savemodel->ent_6='0';
        $savemodel->ent_7='0';
        $savemodel->ent_8='0';
        $savemodel->ent_9='0';
        $savemodel->ent_10='0';
        $savemodel->ent_11='0';
        $savemodel->ent_12='0';
        $savemodel->lab_exam_marks='0';
        $savemodel->lab_attendance='0';
$savemodel->assignment='0';
        $savemodel->miniproject='0';
         $savemodel->module1='0';
        $savemodel->module2='0';
        $savemodel->module3='0';
        $savemodel->module4='0';
         $savemodel->mtechp_assessment='0';
        $savemodel->mtechp_report='0';
        $savemodel->mtechp_viva='0';
        $savemodel->full_mark='100';
                
        if (($savemodel->entreprenurshipmaterial+$savemodel->entreprenurshippresentation+$savemodel->entreprenurshipqueans+$savemodel->seminarmaterial+$savemodel->seminarpresentation) > 0)
                {

                    $savemodel->student_marks_present_absent='1';
                }
                else
                {

                    $savemodel->student_marks_present_absent=$formDetail['student_marks_present_absent'];
                }
                if($savemodel->save()){$howmanysaved++;}
            }
            //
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
        
      $searchModel = new ExaminationactiveSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = ['pageSize' => 0];
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
          
        //$request=Yii::$app->request->post('Examination')['shst_section_house_type'];
     }
     else 
         $searchModel = new ExaminationactiveSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = ['pageSize' => 0];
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
        if (!is_null($shstid)){
        $iscorrectempcheck = \app\modules\academics\models\SectionHouseSubjectTeacher::find()->where(['shst_id' =>$shstid->student_marks_subjectexam_shst_id, 'shst_teacher_id' => Yii::$app->getid->getId()])->one();
        if (!is_null($iscorrectempcheck))
            {
        
       
       // echo $which_exam;
    $sourceModel = new StudentMarks;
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
            $sumofmarks=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea+$model->intqthreeb+$model->intqfoura+$model->intqfourb+$model->surpriseqone+$model->surpriseqtwo+$model->surpriseqthree+$model->surpriseqfour+$model->surpriseqfive+$model->quizqone+$model->quizqtwo+$model->quizqthree+$model->quizqfour+$model->quizqfive+$model->quizqsix+$model->quizqseven+$model->quizqeight+$model->quizqnine+$model->quizqten+$model->labperformance+$model->labrecord+$model->seminarmaterial+$model->seminarpresentation+$model->seminarqueans+$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans+$model->int_1+$model->int_2+$model->int_3+$model->int_4+$model->int_5+$model->int_6+$model->int_7+$model->int_8+$model->int_9+$model->int_10+$model->int_11+$model->int_12+$model->int_13+$model->int_14+$model->int_15+$model->int_16+$model->int_17+$model->int_18+$model->int_19+$model->int_20+$model->int_21+$model->int_22+$model->int_23+$model->int_24+$model->int_25+$model->int_26+$model->int_27+$model->int_28+$model->int_29+$model->int_30+$model->ent_1+$model->ent_2+$model->ent_3+$model->ent_4+$model->ent_5+$model->ent_6+$model->ent_7+$model->ent_8+$model->ent_9+$model->ent_10+$model->ent_11+$model->ent_12+$model->lab_exam_marks+$model->assignment+$model->miniproject+$model->module1+$model->module2+$model->module3+$model->module4+$model->mtechp_assessment+$model->mtechp_report+$model->mtechp_viva;

 
 
            if ($sumofmarks>0 or $model->student_marks_present_absent=='1'){
                
                $model->student_marks_present_absent=1;
                
                 ###
                 if($model->student_marks_subjectexam_exam_id=='45')
                 {
        
                $model->lab_attendance = 10; 
       
                 }
                 else if($model->student_marks_subjectexam_exam_id=='53' || $model->student_marks_subjectexam_exam_id=='54' || $model->student_marks_subjectexam_exam_id=='55' || $model->student_marks_subjectexam_exam_id=='56' || $model->student_marks_subjectexam_exam_id=='57' || $model->student_marks_subjectexam_exam_id=='58' || $model->student_marks_subjectexam_exam_id=='59' || $model->student_marks_subjectexam_exam_id=='60' || $model->student_marks_subjectexam_exam_id=='61' || $model->student_marks_subjectexam_exam_id=='62')
                 {
                 $model->lab_attendance = 10;    
                 }
        ###
                
            }
            else
            {
            $model->lab_attendance = 0;    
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
       $searchModel = new ExaminationactiveSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = ['pageSize' => 0];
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
        $dataProvider->pagination = ['pageSize' => 0];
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
        $dataProvider->pagination = ['pageSize' => 0];
        $model = new Examination();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
}


public function actionUpdatemarksimp()
{
    $POST_VARIABLE=Yii::$app->request->post('Examination');
        $stu_name = $POST_VARIABLE['stu_name'];
        $subj_name = $POST_VARIABLE['subj_name'];
        
        $array=[53,54,55,56,57,58,59,60,61,62,63,64,66,67,68,77,82];
        
    $sourceModel = new StudentMarks;
    $dataProvider = $sourceModel->search(Yii::$app->request->getQueryParams());
    $dataProvider->query->andWhere(['student_marks_shst_subject_id' => $subj_name,'student_marks_student_master_id'=>$stu_name,'student_marks_subjectexam_exam_id'=>$array]);
   $dataProvider->setPagination(false);
   $dataProvider->prepare(true);
   $models = $dataProvider->getModels();
    if (Model::loadMultiple($models, Yii::$app->request->post()) && Model::validateMultiple($models)) {
    foreach ($models as $index => $model) {
        
        $temp=StudentMarks::findOne($model->student_marks_id);
        
        if($temp->copied_for_recheck=='N')
     {
         $modella=new StudentMarksImpbkp();
         $data = $temp->attributes;
         $modella->setAttributes($data);
         $modella->save();
         $temp->copied_for_recheck='Y';
         if(isset($model->labperformance) AND isset($model->labrecord) AND $model->labperformance+$model->labrecord>0)
        {
        $temp->lab_attendance = 10;   
        $temp->student_marks_present_absent = 1;
        }
        else if(isset($model->labperformance) AND isset($model->labrecord) AND $model->student_marks_present_absent==1)
        {
        $temp->lab_attendance = 10;     
        }
        if(isset($model->labperformance))
        $temp->labperformance = $model->labperformance;
        if(isset($model->labrecord))
        $temp->labrecord = $model->labrecord;
        
         if(isset($model->entreprenurshipmaterial))
         {
        $temp->entreprenurshipmaterial = $model->entreprenurshipmaterial;
        $temp->student_marks_present_absent = 1;
         }
         if(isset($model->entreprenurshippresentation))
         {
        $temp->entreprenurshippresentation = $model->entreprenurshippresentation;
        $temp->student_marks_present_absent = 1;
         }
         if(isset($model->entreprenurshipqueans))
         {
        $temp->entreprenurshipqueans = $model->entreprenurshipqueans;
         $temp->student_marks_present_absent = 1;
          }
         if(isset($model->seminarmaterial))
         {
        $temp->seminarmaterial = $model->seminarmaterial;
         $temp->student_marks_present_absent = 1;
             
         }
         if(isset($model->seminarpresentation))
         {
        $temp->seminarpresentation = $model->seminarpresentation;
         $temp->student_marks_present_absent = 1;
             
         }
         
         if(isset($model->intqonea))
         {
        $temp->intqonea = $model->intqonea;
         $temp->student_marks_present_absent = 1;
             
         }
         if(isset($model->intqtwoa))
         {
        $temp->intqtwoa = $model->intqtwoa;
         $temp->student_marks_present_absent = 1;
             
         }
         if(isset($model->intqthreea))
         {
        $temp->intqthreea = $model->intqthreea;
         $temp->student_marks_present_absent = 1;
             
         }
        
        
        $temp->updated_by = Yii::$app->getid->getId();
		$temp->updated_at= new \yii\db\Expression('NOW()');
		
        $temp->update();
     }
     
    }
    Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Laboratory Improvement marks stored successfully.</div>'
  );  
        return $this->redirect(['labimproexamindex']);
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
    
    public function actions()
   {
    
	    
       return ArrayHelper::merge(parent::actions(), [
           'change-visibility' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => ImprovementapplyreqDate::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your 
                    if ($attribute === 'locunlock') {           // $counter=0;
                    return $value;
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
           'updatefaculty' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => ImprovementtestCart::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'faculty_assignedto') {  
                    
                    
                    $allModels=ImprovementtestCart::find()->andWhere(['exam_name'=>$model->exam_name,'u_subject_id'=>$model->u_subject_id,'semester'=>$model->semester,'appl_id'=>$model->appl_id])->all();
                    foreach($allModels as $a)
                    {
                     $a->faculty_assignedto=$value;
                     $a->save(false);
                    }
                       
                        // selective validation by attribute
                     $rows = \app\modules\employee\models\EmpMaster::find()->where(['emp_master_user_id' => $value])->andWhere(['is_status' => 0])->one();
                    if (isset($rows->emp_master_emp_info_id)){
                        $rowsemployeeinfo = \app\modules\employee\models\EmpInfo::find()->where(['emp_info_id' => $rows->emp_master_emp_info_id])->one();
                       }
                    else
                    {return '<font color="red"><b>???</b></font>'; }
                    if (isset($rowsemployeeinfo->emp_info_id)){
                        return $rowsemployeeinfo->emp_first_name.' '.$rowsemployeeinfo->emp_middle_name.' '.$rowsemployeeinfo->emp_last_name;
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
           
           
           'updatefacultyind' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => ImprovementtestCart::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'faculty_assignedto') {  
                        // selective validation by attribute
                     $rows = \app\modules\employee\models\EmpMaster::find()->where(['emp_master_user_id' => $value])->andWhere(['is_status' => 0])->one();
                    if (isset($rows->emp_master_emp_info_id)){
                        $rowsemployeeinfo = \app\modules\employee\models\EmpInfo::find()->where(['emp_info_id' => $rows->emp_master_emp_info_id])->one();
                       }
                    else
                    {return '<font color="red"><b>???</b></font>'; }
                    if (isset($rowsemployeeinfo->emp_info_id)){
                        return $rowsemployeeinfo->emp_first_name.' '.$rowsemployeeinfo->emp_middle_name.' '.$rowsemployeeinfo->emp_last_name;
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
           
           'change-script-visibility' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => ImprovementtestCart::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'display_to_student') {  
                        // selective validation by attribute
                    
                return '';        // return formatted value if desired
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
           
           'mentorupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => ImprovementMaster::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'faculty_assigned') {           // selective validation by attribute
                     $rows = \app\modules\employee\models\EmpMaster::find()->where(['emp_master_user_id' => $value])->andWhere(['is_status' => 0])->one();
                    if (isset($rows->emp_master_emp_info_id)){
                        $rowsemployeeinfo = \app\modules\employee\models\EmpInfo::find()->where(['emp_info_id' => $rows->emp_master_emp_info_id])->one();
                       }
                    else
                    {return '<font color="red"><b>???</b></font>'; }
                    if (isset($rowsemployeeinfo->emp_info_id)){
                        return $rowsemployeeinfo->emp_first_name.' '.$rowsemployeeinfo->emp_middle_name.' '.$rowsemployeeinfo->emp_last_name;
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
           'attendanceupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => ImprovementMaster::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'is_status') {           // selective validation by attribute
                     if ($value=='0'){
                        return $value;
                    }
                    else
                    {
                        return $value;
                        
                    }        // return formatted value if desired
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
           
           'mupdate1' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => StudentMarks::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'i1mark') {           // selective validation by attribute
                     if ($value=='0'){
                        return $value;
                    }
                    else
                    {
                        return $value;
                        
                    }        // return formatted value if desired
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
           'mupdate2' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => StudentMarks::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'i2mark') {           // selective validation by attribute
                     if ($value=='0'){
                        return $value;
                    }
                    else
                    {
                        return $value;
                        
                    }        // return formatted value if desired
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
           'mupdate3' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => StudentMarks::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'i3mark') {           // selective validation by attribute
                     if ($value=='0'){
                        return $value;
                    }
                    else
                    {
                        return $value;
                        
                    }        // return formatted value if desired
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
           'mupdate4' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => StudentMarks::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'i4mark') {           // selective validation by attribute
                     if ($value=='0'){
                        return $value;
                    }
                    else
                    {
                        return $value;
                        
                    }        // return formatted value if desired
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
           'mupdate5' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => StudentMarks::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'i5mark') {           // selective validation by attribute
                     if ($value=='0'){
                        return $value;
                    }
                    else
                    {
                        return $value;
                        
                    }        // return formatted value if desired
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
