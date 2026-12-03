<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\Timetablemaster2;
use app\modules\academics\models\Timetablemaster2total;
use app\modules\academics\models\Timetablemaster2totalSearch;
use app\modules\academics\models\Tablesheetmaster2beta;
use app\modules\academics\models\Timetablemaster2Search;
use app\modules\academics\models\SemesterDefined;
use app\modules\academics\models\SemesterdefinedSearch;
use app\modules\academics\models\OfflineClass;
use app\modules\academics\models\OfflineClassx;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use yii\helpers\ArrayHelper;
use kartik\grid\EditableColumnAction;

/**
 * SectionhousesubjectteacherController implements the CRUD actions for Sectionhousesubjectteacher model.
 */
class Managetimetable2Controller extends Controller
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
     
    public function actionRelevant()
    {
        $searchModel = new Timetablemaster2totalSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->orderBy(['tt_id'=>SORT_DESC]);
        $dataProvider->pagination->pageSize = 0;
        $model = new Timetablemaster2total();
        return $this->render('_relevant', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionIndex()
    {
        $searchModel = new Timetablemaster2Search();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination->pageSize = 0;
        $model = new Timetablemaster2();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
     public function actionRoomIndex()
    {
        $searchModel = new Timetablemaster2Search();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination->pageSize = 0;
        $model = new Timetablemaster2();
        return $this->render('room_index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
     public function actionAllotment($id)
    {
        return $this->render('_allotment', [
            'model' => $this->findModel($id),
        ]);
    }
    
    public function actionManage($id)
    {   
            return $this->render('_manage', [
            'model' => SemesterDefined::findOne($id),
        ]);
        
    }
    
    public function actionFacultywiseabstract($id)
    {   $model = new Timetablemaster2();
        if ($model->load(Yii::$app->request->post()))
        {
          $modeltocopy=$this->findModel($id);
          $modeltoset=$this->findModel($_POST['Timetablemaster2']['for_which']);
          $start = strtotime($model->starttime);
          $end = strtotime($model->endtime);
          $mins = ($end - $start) / 60;
          if($_POST['Timetablemaster2']['for_which']=='' || $mins<=0 || $_POST['Timetablemaster2']['remarks']=='')
          {
              Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Failed! </strong> There are some error in your input.</div>'
  );
           return $this->redirect(['allotment','id'=>$id]);   
          }
          else
          {
          $counter=$mins/30;
          $cenvertedstartTime=date('h:i A',strtotime($model->starttime));
          for($i=1;$i<=$counter;$i++)
          {
           $isroomdifferent=Tablesheetmaster2beta::findOne(['course_tt'=>$modeltoset->tt_course_id,'batch_tt'=>$modeltoset->tt_batch_id,'semester_tt'=>$modeltoset->tt_semester,'sectionhousename_tt'=>$modeltoset->tt_section_house_id,'sectionhousetype_tt'=>$modeltoset->tt_section_house_type,'timefrom'=>$cenvertedstartTime,'tt_day'=>$_POST['Timetablemaster2']['remarks']])->room_no; 
           $datatobecopied=Tablesheetmaster2beta::find()->andWhere(['course_tt'=>$modeltocopy->tt_course_id,'batch_tt'=>$modeltocopy->tt_batch_id,'semester_tt'=>$modeltocopy->tt_semester,'sectionhousename_tt'=>$modeltocopy->tt_section_house_id,'sectionhousetype_tt'=>$modeltocopy->tt_section_house_type,'timefrom'=>$cenvertedstartTime,'tt_day'=>$_POST['Timetablemaster2']['remarks']])->all(); 
           if(!is_null($datatobecopied))
           {
                Yii::$app->db->createCommand('DELETE FROM tablesheetnew WHERE course_tt=:tt_course_id AND batch_tt=:tt_batch_id AND semester_tt=:tt_semester AND  sectionhousetype_tt=:tt_section_house_type AND  sectionhousename_tt=:tt_section_house_id AND timefrom=:fromtime AND tt_day=:day')
->bindValues([
                ':tt_course_id' => $modeltoset->tt_course_id,
                ':tt_batch_id' => $modeltoset->tt_batch_id,
                ':tt_semester' => $modeltoset->tt_semester,
                ':tt_section_house_type' => $modeltoset->tt_section_house_type,
                ':tt_section_house_id' => $modeltoset->tt_section_house_id,
                ':fromtime' => $cenvertedstartTime,
                ':day'=>$_POST['Timetablemaster2']['remarks']
            ])
->execute();

               foreach($datatobecopied as $dtc)
               {
                   if(isset($isroomdifferent) AND $isroomdifferent<>'')
                   {
                   $room=$isroomdifferent;    
                   }
                   else
                   {
                   $room=$dtc->room_no;      
                   }
                   
                   $inititaltime=$modeltoset->starttime;
                   
                   if(isset($_POST['Timetablemaster2']['temp_subject']) AND $_POST['Timetablemaster2']['temp_subject']<>'')
                   {
                   $subjecttobind=$_POST['Timetablemaster2']['temp_subject']; 
                   $stu_gr='ALL';
                   }
                   else
                   {
                   $subjecttobind=$dtc->subject_tt;  
                   $stu_gr=$dtc->student_group;
                   }
                   ###
                   for ($j=1;$j<=15;$j++)
                   {
                   if(strtotime($inititaltime)==strtotime($dtc->timefrom))
                   {
                   if($j==1)
                   {
                   $dtc->cell=$dtc->tt_day;    
                   }
                   else if($j==2)
                   {
                   $dtc->cell=$dtc->tt_day+6;    
                   }
                   else if($j==3)
                   {
                   $dtc->cell=$dtc->tt_day+12;    
                   }
                    else if($j==4)
                   {
                   $dtc->cell=$dtc->tt_day+18;    
                   }
                    else if($j==5)
                   {
                   $dtc->cell=$dtc->tt_day+24;    
                   }
                    else if($j==6)
                   {
                   $dtc->cell=$dtc->tt_day+30;    
                   }
                    else if($j==7)
                   {
                   $dtc->cell=$dtc->tt_day+36;    
                   }
                    else if($j==8)
                   {
                   $dtc->cell=$dtc->tt_day+42;    
                   }
                    else if($j==9)
                   {
                   $dtc->cell=$dtc->tt_day+48;    
                   }
                    else if($j==10)
                   {
                   $dtc->cell=$dtc->tt_day+54;    
                   }
                    else if($j==11)
                   {
                   $dtc->cell=$dtc->tt_day+60;    
                   }
                   else if($j==12)
                   {
                   $dtc->cell=$dtc->tt_day+66;    
                   }
                   else if($j==13)
                   {
                   $dtc->cell=$dtc->tt_day+72;    
                   }
                    else if($j==14)
                   {
                   $dtc->cell=$dtc->tt_day+78;    
                   }
                    else if($j==15)
                   {
                   $dtc->cell=$dtc->tt_day+84;    
                   }
                   }
                   $inititaltime=date('h:i A',strtotime('+30 minutes',strtotime($inititaltime)));
                   }
          
                   
                   ####
              Yii::$app->db->createCommand()->insert('tablesheetnew', [
    'cell' => $dtc->cell,
    'course_tt' => $modeltoset->tt_course_id,
    'batch_tt'=>$modeltoset->tt_batch_id,
    'semester_tt'=>$modeltoset->tt_semester,
    'sectionhousetype_tt'=>$modeltoset->tt_section_house_type,
    'sectionhousename_tt' => $modeltoset->tt_section_house_id,
    'subject_tt'=>$subjecttobind,
    'student_group'=>$stu_gr,
    'faculty_namett'=>$dtc->faculty_namett,
    'faculty_typett'=>$dtc->faculty_typett,
    'tt_day'=>$dtc->tt_day,
    'timefrom'=>$dtc->timefrom,
    'timeto'=>$dtc->timeto,
    'oddeven'=>$dtc->oddeven,
    'room_no'=>$room,
    'randstring'=>$dtc->randstring,
    'extra_rem'=>'combined'
])->execute();       
             
                   
               }
           }
           $cenvertedstartTime = date('h:i A',strtotime('+30 minutes',strtotime($cenvertedstartTime)));
          }
          }
          Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Combined.</div>'
  );
           return $this->redirect(['allotment','id'=>$id]); 
        }
        return $this->renderAjax('_faculty_abstract', [
            'model' => $this->findModel($id),
            'id'=>$id,
            ]);
           
        
    }
    
    
    
    public function actionThetimetable($id,$hhid)
    {
       $model = new OfflineClass();
       if($model->load(Yii::$app->request->post()))
		{
		    //echo $model->tt_id."//".$_POST['OfflineClass']['cl_no'];
		    //FIRST DELETE ALL $model->tt_id
		    //NOW SAVE THE DATA
		    if($_POST['OfflineClass']['cl_no']==1)
		    {
		       
		        $model1 = new OfflineClass();
		        $model1->tt_id=$model->tt_id;
		        $model1->ot_day=1;
		        $model1->ot_subject_id=$_POST['OfflineClass']['ot_subject_id1'];
		        $model1->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id1'];
		        $model1->created_by = Yii::$app->getid->getId();
		        $model1->created_at= new \yii\db\Expression('NOW()');
		        $model1->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model1->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model2 = new OfflineClass();
		        $model2->tt_id=$model->tt_id;
		        $model2->ot_day=2;
		        $model2->ot_subject_id=$_POST['OfflineClass']['ot_subject_id2'];
		        $model2->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id2'];
		        $model2->created_by = Yii::$app->getid->getId();
		        $model2->created_at= new \yii\db\Expression('NOW()');
		        $model2->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model2->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model3 = new OfflineClass();
		        $model3->tt_id=$model->tt_id;
		        $model3->ot_day=3;
		        $model3->ot_subject_id=$_POST['OfflineClass']['ot_subject_id3'];
		        $model3->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id3'];
		        $model3->created_by = Yii::$app->getid->getId();
		        $model3->created_at= new \yii\db\Expression('NOW()');
		        $model3->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model3->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model4 = new OfflineClass();
		        $model4->tt_id=$model->tt_id;
		        $model4->ot_day=4;
		        $model4->ot_subject_id=$_POST['OfflineClass']['ot_subject_id4'];
		        $model4->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id4'];
		        $model4->created_by = Yii::$app->getid->getId();
		        $model4->created_at= new \yii\db\Expression('NOW()');
		        $model4->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model4->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model5 = new OfflineClass();
		        $model5->tt_id=$model->tt_id;
		        $model5->ot_day=5;
		        $model5->ot_subject_id=$_POST['OfflineClass']['ot_subject_id5'];
		        $model5->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id5'];
		        $model5->created_by = Yii::$app->getid->getId();
		        $model5->created_at= new \yii\db\Expression('NOW()');
		        $model5->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model5->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model6 = new OfflineClass();
		        $model6->tt_id=$model->tt_id;
		        $model6->ot_day=6;
		        $model6->ot_subject_id=$_POST['OfflineClass']['ot_subject_id6'];
		        $model6->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id6'];
		        $model6->created_by = Yii::$app->getid->getId();
		        $model6->created_at= new \yii\db\Expression('NOW()');
		        $model6->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model6->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		         if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['manage','id'=>$_POST['OfflineClass']['bl_no']]);

           }
		        
		    }
		    if($_POST['OfflineClass']['cl_no']==2)
		    {
		        $model1 = new OfflineClass();
		        $model1->tt_id=$model->tt_id;
		        $model1->ot_day=1;
		        $model1->ot_subject_id=$_POST['OfflineClass']['ot_subject_id1'];
		        $model1->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id1'];
		        $model1->created_by = Yii::$app->getid->getId();
		        $model1->created_at= new \yii\db\Expression('NOW()');
		        $model1->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model1->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model2 = new OfflineClass();
		        $model2->tt_id=$model->tt_id;
		        $model2->ot_day=2;
		        $model2->ot_subject_id=$_POST['OfflineClass']['ot_subject_id2'];
		        $model2->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id2'];
		        $model2->created_by = Yii::$app->getid->getId();
		        $model2->created_at= new \yii\db\Expression('NOW()');
		        $model2->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model2->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model3 = new OfflineClass();
		        $model3->tt_id=$model->tt_id;
		        $model3->ot_day=3;
		        $model3->ot_subject_id=$_POST['OfflineClass']['ot_subject_id3'];
		        $model3->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id3'];
		        $model3->created_by = Yii::$app->getid->getId();
		        $model3->created_at= new \yii\db\Expression('NOW()');
		        $model3->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model3->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model4 = new OfflineClass();
		        $model4->tt_id=$model->tt_id;
		        $model4->ot_day=4;
		        $model4->ot_subject_id=$_POST['OfflineClass']['ot_subject_id4'];
		        $model4->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id4'];
		        $model4->created_by = Yii::$app->getid->getId();
		        $model4->created_at= new \yii\db\Expression('NOW()');
		        $model4->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model4->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model5 = new OfflineClass();
		        $model5->tt_id=$model->tt_id;
		        $model5->ot_day=5;
		        $model5->ot_subject_id=$_POST['OfflineClass']['ot_subject_id5'];
		        $model5->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id5'];
		        $model5->created_by = Yii::$app->getid->getId();
		        $model5->created_at= new \yii\db\Expression('NOW()');
		        $model5->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model5->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model6 = new OfflineClass();
		        $model6->tt_id=$model->tt_id;
		        $model6->ot_day=6;
		        $model6->ot_subject_id=$_POST['OfflineClass']['ot_subject_id6'];
		        $model6->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id6'];
		        $model6->created_by = Yii::$app->getid->getId();
		        $model6->created_at= new \yii\db\Expression('NOW()');
		        $model6->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model6->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        ###
		        
		        $model7 = new OfflineClass();
		        $model7->tt_id=$model->tt_id;
		        $model7->ot_day=1;
		        $model7->ot_subject_id=$_POST['OfflineClass']['ot_subject_id7'];
		        $model7->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id7'];
		        $model7->created_by = Yii::$app->getid->getId();
		        $model7->created_at= new \yii\db\Expression('NOW()');
		        $model7->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model7->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model8 = new OfflineClass();
		        $model8->tt_id=$model->tt_id;
		        $model8->ot_day=2;
		        $model8->ot_subject_id=$_POST['OfflineClass']['ot_subject_id8'];
		        $model8->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id8'];
		        $model8->created_by = Yii::$app->getid->getId();
		        $model8->created_at= new \yii\db\Expression('NOW()');
		        $model8->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model8->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model9 = new OfflineClass();
		        $model9->tt_id=$model->tt_id;
		        $model9->ot_day=3;
		        $model9->ot_subject_id=$_POST['OfflineClass']['ot_subject_id9'];
		        $model9->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id9'];
		        $model9->created_by = Yii::$app->getid->getId();
		        $model9->created_at= new \yii\db\Expression('NOW()');
		        $model9->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model9->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model10 = new OfflineClass();
		        $model10->tt_id=$model->tt_id;
		        $model10->ot_day=4;
		        $model10->ot_subject_id=$_POST['OfflineClass']['ot_subject_id10'];
		        $model10->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id10'];
		        $model10->created_by = Yii::$app->getid->getId();
		        $model10->created_at= new \yii\db\Expression('NOW()');
		        $model10->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model10->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model11 = new OfflineClass();
		        $model11->tt_id=$model->tt_id;
		        $model11->ot_day=5;
		        $model11->ot_subject_id=$_POST['OfflineClass']['ot_subject_id11'];
		        $model11->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id11'];
		        $model11->created_by = Yii::$app->getid->getId();
		        $model11->created_at= new \yii\db\Expression('NOW()');
		        $model11->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model11->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model12 = new OfflineClass();
		        $model12->tt_id=$model->tt_id;
		        $model12->ot_day=6;
		        $model12->ot_subject_id=$_POST['OfflineClass']['ot_subject_id12'];
		        $model12->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id12'];
		        $model12->created_by = Yii::$app->getid->getId();
		        $model12->created_at= new \yii\db\Expression('NOW()');
		        $model12->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model12->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		         if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['manage','id'=>$_POST['OfflineClass']['bl_no']]);

           }
		        
		    }
		    if($_POST['OfflineClass']['cl_no']==3)
		    {
		      $model1 = new OfflineClass();
		        $model1->tt_id=$model->tt_id;
		        $model1->ot_day=1;
		        $model1->ot_subject_id=$_POST['OfflineClass']['ot_subject_id1'];
		        $model1->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id1'];
		        $model1->created_by = Yii::$app->getid->getId();
		        $model1->created_at= new \yii\db\Expression('NOW()');
		        $model1->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model1->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model2 = new OfflineClass();
		        $model2->tt_id=$model->tt_id;
		        $model2->ot_day=2;
		        $model2->ot_subject_id=$_POST['OfflineClass']['ot_subject_id2'];
		        $model2->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id2'];
		        $model2->created_by = Yii::$app->getid->getId();
		        $model2->created_at= new \yii\db\Expression('NOW()');
		        $model2->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model2->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model3 = new OfflineClass();
		        $model3->tt_id=$model->tt_id;
		        $model3->ot_day=3;
		        $model3->ot_subject_id=$_POST['OfflineClass']['ot_subject_id3'];
		        $model3->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id3'];
		        $model3->created_by = Yii::$app->getid->getId();
		        $model3->created_at= new \yii\db\Expression('NOW()');
		        $model3->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model3->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model4 = new OfflineClass();
		        $model4->tt_id=$model->tt_id;
		        $model4->ot_day=4;
		        $model4->ot_subject_id=$_POST['OfflineClass']['ot_subject_id4'];
		        $model4->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id4'];
		        $model4->created_by = Yii::$app->getid->getId();
		        $model4->created_at= new \yii\db\Expression('NOW()');
		        $model4->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model4->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model5 = new OfflineClass();
		        $model5->tt_id=$model->tt_id;
		        $model5->ot_day=5;
		        $model5->ot_subject_id=$_POST['OfflineClass']['ot_subject_id5'];
		        $model5->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id5'];
		        $model5->created_by = Yii::$app->getid->getId();
		        $model5->created_at= new \yii\db\Expression('NOW()');
		        $model5->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model5->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model6 = new OfflineClass();
		        $model6->tt_id=$model->tt_id;
		        $model6->ot_day=6;
		        $model6->ot_subject_id=$_POST['OfflineClass']['ot_subject_id6'];
		        $model6->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id6'];
		        $model6->created_by = Yii::$app->getid->getId();
		        $model6->created_at= new \yii\db\Expression('NOW()');
		        $model6->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model6->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        ###
		        
		        $model7 = new OfflineClass();
		        $model7->tt_id=$model->tt_id;
		        $model7->ot_day=1;
		        $model7->ot_subject_id=$_POST['OfflineClass']['ot_subject_id7'];
		        $model7->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id7'];
		        $model7->created_by = Yii::$app->getid->getId();
		        $model7->created_at= new \yii\db\Expression('NOW()');
		        $model7->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model7->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model8 = new OfflineClass();
		        $model8->tt_id=$model->tt_id;
		        $model8->ot_day=2;
		        $model8->ot_subject_id=$_POST['OfflineClass']['ot_subject_id8'];
		        $model8->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id8'];
		        $model8->created_by = Yii::$app->getid->getId();
		        $model8->created_at= new \yii\db\Expression('NOW()');
		        $model8->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model8->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model9 = new OfflineClass();
		        $model9->tt_id=$model->tt_id;
		        $model9->ot_day=3;
		        $model9->ot_subject_id=$_POST['OfflineClass']['ot_subject_id9'];
		        $model9->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id9'];
		        $model9->created_by = Yii::$app->getid->getId();
		        $model9->created_at= new \yii\db\Expression('NOW()');
		        $model9->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model9->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model10 = new OfflineClass();
		        $model10->tt_id=$model->tt_id;
		        $model10->ot_day=4;
		        $model10->ot_subject_id=$_POST['OfflineClass']['ot_subject_id10'];
		        $model10->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id10'];
		        $model10->created_by = Yii::$app->getid->getId();
		        $model10->created_at= new \yii\db\Expression('NOW()');
		        $model10->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model10->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model11 = new OfflineClass();
		        $model11->tt_id=$model->tt_id;
		        $model11->ot_day=5;
		        $model11->ot_subject_id=$_POST['OfflineClass']['ot_subject_id11'];
		        $model11->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id11'];
		        $model11->created_by = Yii::$app->getid->getId();
		        $model11->created_at= new \yii\db\Expression('NOW()');
		        $model11->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model11->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model12 = new OfflineClass();
		        $model12->tt_id=$model->tt_id;
		        $model12->ot_day=6;
		        $model12->ot_subject_id=$_POST['OfflineClass']['ot_subject_id12'];
		        $model12->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id12'];
		        $model12->created_by = Yii::$app->getid->getId();
		        $model12->created_at= new \yii\db\Expression('NOW()');
		        $model12->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model12->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        #*#
		        $model13 = new OfflineClass();
		        $model13->tt_id=$model->tt_id;
		        $model13->ot_day=1;
		        $model13->ot_subject_id=$_POST['OfflineClass']['ot_subject_id13'];
		        $model13->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id13'];
		        $model13->created_by = Yii::$app->getid->getId();
		        $model13->created_at= new \yii\db\Expression('NOW()');
		        $model13->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model13->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model14 = new OfflineClass();
		        $model14->tt_id=$model->tt_id;
		        $model14->ot_day=2;
		        $model14->ot_subject_id=$_POST['OfflineClass']['ot_subject_id14'];
		        $model14->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id14'];
		        $model14->created_by = Yii::$app->getid->getId();
		        $model14->created_at= new \yii\db\Expression('NOW()');
		        $model14->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model14->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model15 = new OfflineClass();
		        $model15->tt_id=$model->tt_id;
		        $model15->ot_day=3;
		        $model15->ot_subject_id=$_POST['OfflineClass']['ot_subject_id15'];
		        $model15->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id15'];
		        $model15->created_by = Yii::$app->getid->getId();
		        $model15->created_at= new \yii\db\Expression('NOW()');
		        $model15->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model15->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model16 = new OfflineClass();
		        $model16->tt_id=$model->tt_id;
		        $model16->ot_day=4;
		        $model16->ot_subject_id=$_POST['OfflineClass']['ot_subject_id16'];
		        $model16->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id16'];
		        $model16->created_by = Yii::$app->getid->getId();
		        $model16->created_at= new \yii\db\Expression('NOW()');
		        $model16->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model16->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model17 = new OfflineClass();
		        $model17->tt_id=$model->tt_id;
		        $model17->ot_day=5;
		        $model17->ot_subject_id=$_POST['OfflineClass']['ot_subject_id17'];
		        $model17->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id17'];
		        $model17->created_by = Yii::$app->getid->getId();
		        $model17->created_at= new \yii\db\Expression('NOW()');
		        $model17->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model17->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model18 = new OfflineClass();
		        $model18->tt_id=$model->tt_id;
		        $model18->ot_day=6;
		        $model18->ot_subject_id=$_POST['OfflineClass']['ot_subject_id18'];
		        $model18->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id18'];
		        $model18->created_by = Yii::$app->getid->getId();
		        $model18->created_at= new \yii\db\Expression('NOW()');
		        $model18->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model18->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		         if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['manage','id'=>$_POST['OfflineClass']['bl_no']]);

           }  
		    }
		    if($_POST['OfflineClass']['cl_no']==4)
		    {
		        $model1 = new OfflineClass();
		        $model1->tt_id=$model->tt_id;
		        $model1->ot_day=1;
		        $model1->ot_subject_id=$_POST['OfflineClass']['ot_subject_id1'];
		        $model1->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id1'];
		        $model1->created_by = Yii::$app->getid->getId();
		        $model1->created_at= new \yii\db\Expression('NOW()');
		        $model1->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model1->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model2 = new OfflineClass();
		        $model2->tt_id=$model->tt_id;
		        $model2->ot_day=2;
		        $model2->ot_subject_id=$_POST['OfflineClass']['ot_subject_id2'];
		        $model2->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id2'];
		        $model2->created_by = Yii::$app->getid->getId();
		        $model2->created_at= new \yii\db\Expression('NOW()');
		        $model2->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model2->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model3 = new OfflineClass();
		        $model3->tt_id=$model->tt_id;
		        $model3->ot_day=3;
		        $model3->ot_subject_id=$_POST['OfflineClass']['ot_subject_id3'];
		        $model3->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id3'];
		        $model3->created_by = Yii::$app->getid->getId();
		        $model3->created_at= new \yii\db\Expression('NOW()');
		        $model3->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model3->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model4 = new OfflineClass();
		        $model4->tt_id=$model->tt_id;
		        $model4->ot_day=4;
		        $model4->ot_subject_id=$_POST['OfflineClass']['ot_subject_id4'];
		        $model4->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id4'];
		        $model4->created_by = Yii::$app->getid->getId();
		        $model4->created_at= new \yii\db\Expression('NOW()');
		        $model4->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model4->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model5 = new OfflineClass();
		        $model5->tt_id=$model->tt_id;
		        $model5->ot_day=5;
		        $model5->ot_subject_id=$_POST['OfflineClass']['ot_subject_id5'];
		        $model5->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id5'];
		        $model5->created_by = Yii::$app->getid->getId();
		        $model5->created_at= new \yii\db\Expression('NOW()');
		        $model5->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model5->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model6 = new OfflineClass();
		        $model6->tt_id=$model->tt_id;
		        $model6->ot_day=6;
		        $model6->ot_subject_id=$_POST['OfflineClass']['ot_subject_id6'];
		        $model6->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id6'];
		        $model6->created_by = Yii::$app->getid->getId();
		        $model6->created_at= new \yii\db\Expression('NOW()');
		        $model6->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model6->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        ###
		        
		        $model7 = new OfflineClass();
		        $model7->tt_id=$model->tt_id;
		        $model7->ot_day=1;
		        $model7->ot_subject_id=$_POST['OfflineClass']['ot_subject_id7'];
		        $model7->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id7'];
		        $model7->created_by = Yii::$app->getid->getId();
		        $model7->created_at= new \yii\db\Expression('NOW()');
		        $model7->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model7->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model8 = new OfflineClass();
		        $model8->tt_id=$model->tt_id;
		        $model8->ot_day=2;
		        $model8->ot_subject_id=$_POST['OfflineClass']['ot_subject_id8'];
		        $model8->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id8'];
		        $model8->created_by = Yii::$app->getid->getId();
		        $model8->created_at= new \yii\db\Expression('NOW()');
		        $model8->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model8->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model9 = new OfflineClass();
		        $model9->tt_id=$model->tt_id;
		        $model9->ot_day=3;
		        $model9->ot_subject_id=$_POST['OfflineClass']['ot_subject_id9'];
		        $model9->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id9'];
		        $model9->created_by = Yii::$app->getid->getId();
		        $model9->created_at= new \yii\db\Expression('NOW()');
		        $model9->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model9->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model10 = new OfflineClass();
		        $model10->tt_id=$model->tt_id;
		        $model10->ot_day=4;
		        $model10->ot_subject_id=$_POST['OfflineClass']['ot_subject_id10'];
		        $model10->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id10'];
		        $model10->created_by = Yii::$app->getid->getId();
		        $model10->created_at= new \yii\db\Expression('NOW()');
		        $model10->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model10->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model11 = new OfflineClass();
		        $model11->tt_id=$model->tt_id;
		        $model11->ot_day=5;
		        $model11->ot_subject_id=$_POST['OfflineClass']['ot_subject_id11'];
		        $model11->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id11'];
		        $model11->created_by = Yii::$app->getid->getId();
		        $model11->created_at= new \yii\db\Expression('NOW()');
		        $model11->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model11->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model12 = new OfflineClass();
		        $model12->tt_id=$model->tt_id;
		        $model12->ot_day=6;
		        $model12->ot_subject_id=$_POST['OfflineClass']['ot_subject_id12'];
		        $model12->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id12'];
		        $model12->created_by = Yii::$app->getid->getId();
		        $model12->created_at= new \yii\db\Expression('NOW()');
		        $model12->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model12->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        #*#
		        $model13 = new OfflineClass();
		        $model13->tt_id=$model->tt_id;
		        $model13->ot_day=1;
		        $model13->ot_subject_id=$_POST['OfflineClass']['ot_subject_id13'];
		        $model13->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id13'];
		        $model13->created_by = Yii::$app->getid->getId();
		        $model13->created_at= new \yii\db\Expression('NOW()');
		        $model13->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model13->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model14 = new OfflineClass();
		        $model14->tt_id=$model->tt_id;
		        $model14->ot_day=2;
		        $model14->ot_subject_id=$_POST['OfflineClass']['ot_subject_id14'];
		        $model14->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id14'];
		        $model14->created_by = Yii::$app->getid->getId();
		        $model14->created_at= new \yii\db\Expression('NOW()');
		        $model14->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model14->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model15 = new OfflineClass();
		        $model15->tt_id=$model->tt_id;
		        $model15->ot_day=3;
		        $model15->ot_subject_id=$_POST['OfflineClass']['ot_subject_id15'];
		        $model15->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id15'];
		        $model15->created_by = Yii::$app->getid->getId();
		        $model15->created_at= new \yii\db\Expression('NOW()');
		        $model15->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model15->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model16 = new OfflineClass();
		        $model16->tt_id=$model->tt_id;
		        $model16->ot_day=4;
		        $model16->ot_subject_id=$_POST['OfflineClass']['ot_subject_id16'];
		        $model16->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id16'];
		        $model16->created_by = Yii::$app->getid->getId();
		        $model16->created_at= new \yii\db\Expression('NOW()');
		        $model16->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model16->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model17 = new OfflineClass();
		        $model17->tt_id=$model->tt_id;
		        $model17->ot_day=5;
		        $model17->ot_subject_id=$_POST['OfflineClass']['ot_subject_id17'];
		        $model17->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id17'];
		        $model17->created_by = Yii::$app->getid->getId();
		        $model17->created_at= new \yii\db\Expression('NOW()');
		        $model17->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model17->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model18 = new OfflineClass();
		        $model18->tt_id=$model->tt_id;
		        $model18->ot_day=6;
		        $model18->ot_subject_id=$_POST['OfflineClass']['ot_subject_id18'];
		        $model18->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id18'];
		        $model18->created_by = Yii::$app->getid->getId();
		        $model18->created_at= new \yii\db\Expression('NOW()');
		        $model18->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model18->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        ##############
		        
		        $model19 = new OfflineClass();
		        $model19->tt_id=$model->tt_id;
		        $model19->ot_day=1;
		        $model19->ot_subject_id=$_POST['OfflineClass']['ot_subject_id19'];
		        $model19->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id19'];
		        $model19->created_by = Yii::$app->getid->getId();
		        $model19->created_at= new \yii\db\Expression('NOW()');
		        $model19->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model19->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model20 = new OfflineClass();
		        $model20->tt_id=$model->tt_id;
		        $model20->ot_day=2;
		        $model20->ot_subject_id=$_POST['OfflineClass']['ot_subject_id20'];
		        $model20->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id20'];
		        $model20->created_by = Yii::$app->getid->getId();
		        $model20->created_at= new \yii\db\Expression('NOW()');
		        $model20->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model20->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model21 = new OfflineClass();
		        $model21->tt_id=$model->tt_id;
		        $model21->ot_day=3;
		        $model21->ot_subject_id=$_POST['OfflineClass']['ot_subject_id21'];
		        $model21->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id21'];
		        $model21->created_by = Yii::$app->getid->getId();
		        $model21->created_at= new \yii\db\Expression('NOW()');
		        $model21->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model21->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model22 = new OfflineClass();
		        $model22->tt_id=$model->tt_id;
		        $model22->ot_day=4;
		        $model22->ot_subject_id=$_POST['OfflineClass']['ot_subject_id22'];
		        $model22->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id22'];
		        $model22->created_by = Yii::$app->getid->getId();
		        $model22->created_at= new \yii\db\Expression('NOW()');
		        $model22->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model22->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model23 = new OfflineClass();
		        $model23->tt_id=$model->tt_id;
		        $model23->ot_day=5;
		        $model23->ot_subject_id=$_POST['OfflineClass']['ot_subject_id23'];
		        $model23->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id23'];
		        $model23->created_by = Yii::$app->getid->getId();
		        $model23->created_at= new \yii\db\Expression('NOW()');
		        $model23->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model23->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model24 = new OfflineClass();
		        $model24->tt_id=$model->tt_id;
		        $model24->ot_day=6;
		        $model24->ot_subject_id=$_POST['OfflineClass']['ot_subject_id24'];
		        $model24->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id24'];
		        $model24->created_by = Yii::$app->getid->getId();
		        $model24->created_at= new \yii\db\Expression('NOW()');
		        $model24->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model24->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		         if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save() AND $model19->save() AND $model20->save() AND $model21->save() AND $model22->save() AND $model23->save() AND $model24->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['manage','id'=>$_POST['OfflineClass']['bl_no']]);

           }  
		        
		    }
		    if($_POST['OfflineClass']['cl_no']==5)
		    {
		        $model1 = new OfflineClass();
		        $model1->tt_id=$model->tt_id;
		        $model1->ot_day=1;
		        $model1->ot_subject_id=$_POST['OfflineClass']['ot_subject_id1'];
		        $model1->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id1'];
		        $model1->created_by = Yii::$app->getid->getId();
		        $model1->created_at= new \yii\db\Expression('NOW()');
		        $model1->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model1->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model2 = new OfflineClass();
		        $model2->tt_id=$model->tt_id;
		        $model2->ot_day=2;
		        $model2->ot_subject_id=$_POST['OfflineClass']['ot_subject_id2'];
		        $model2->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id2'];
		        $model2->created_by = Yii::$app->getid->getId();
		        $model2->created_at= new \yii\db\Expression('NOW()');
		        $model2->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model2->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model3 = new OfflineClass();
		        $model3->tt_id=$model->tt_id;
		        $model3->ot_day=3;
		        $model3->ot_subject_id=$_POST['OfflineClass']['ot_subject_id3'];
		        $model3->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id3'];
		        $model3->created_by = Yii::$app->getid->getId();
		        $model3->created_at= new \yii\db\Expression('NOW()');
		        $model3->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model3->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model4 = new OfflineClass();
		        $model4->tt_id=$model->tt_id;
		        $model4->ot_day=4;
		        $model4->ot_subject_id=$_POST['OfflineClass']['ot_subject_id4'];
		        $model4->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id4'];
		        $model4->created_by = Yii::$app->getid->getId();
		        $model4->created_at= new \yii\db\Expression('NOW()');
		        $model4->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model4->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model5 = new OfflineClass();
		        $model5->tt_id=$model->tt_id;
		        $model5->ot_day=5;
		        $model5->ot_subject_id=$_POST['OfflineClass']['ot_subject_id5'];
		        $model5->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id5'];
		        $model5->created_by = Yii::$app->getid->getId();
		        $model5->created_at= new \yii\db\Expression('NOW()');
		        $model5->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model5->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model6 = new OfflineClass();
		        $model6->tt_id=$model->tt_id;
		        $model6->ot_day=6;
		        $model6->ot_subject_id=$_POST['OfflineClass']['ot_subject_id6'];
		        $model6->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id6'];
		        $model6->created_by = Yii::$app->getid->getId();
		        $model6->created_at= new \yii\db\Expression('NOW()');
		        $model6->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model6->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        ###
		        
		        $model7 = new OfflineClass();
		        $model7->tt_id=$model->tt_id;
		        $model7->ot_day=1;
		        $model7->ot_subject_id=$_POST['OfflineClass']['ot_subject_id7'];
		        $model7->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id7'];
		        $model7->created_by = Yii::$app->getid->getId();
		        $model7->created_at= new \yii\db\Expression('NOW()');
		        $model7->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model7->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model8 = new OfflineClass();
		        $model8->tt_id=$model->tt_id;
		        $model8->ot_day=2;
		        $model8->ot_subject_id=$_POST['OfflineClass']['ot_subject_id8'];
		        $model8->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id8'];
		        $model8->created_by = Yii::$app->getid->getId();
		        $model8->created_at= new \yii\db\Expression('NOW()');
		        $model8->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model8->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model9 = new OfflineClass();
		        $model9->tt_id=$model->tt_id;
		        $model9->ot_day=3;
		        $model9->ot_subject_id=$_POST['OfflineClass']['ot_subject_id9'];
		        $model9->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id9'];
		        $model9->created_by = Yii::$app->getid->getId();
		        $model9->created_at= new \yii\db\Expression('NOW()');
		        $model9->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model9->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model10 = new OfflineClass();
		        $model10->tt_id=$model->tt_id;
		        $model10->ot_day=4;
		        $model10->ot_subject_id=$_POST['OfflineClass']['ot_subject_id10'];
		        $model10->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id10'];
		        $model10->created_by = Yii::$app->getid->getId();
		        $model10->created_at= new \yii\db\Expression('NOW()');
		        $model10->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model10->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model11 = new OfflineClass();
		        $model11->tt_id=$model->tt_id;
		        $model11->ot_day=5;
		        $model11->ot_subject_id=$_POST['OfflineClass']['ot_subject_id11'];
		        $model11->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id11'];
		        $model11->created_by = Yii::$app->getid->getId();
		        $model11->created_at= new \yii\db\Expression('NOW()');
		        $model11->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model11->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model12 = new OfflineClass();
		        $model12->tt_id=$model->tt_id;
		        $model12->ot_day=6;
		        $model12->ot_subject_id=$_POST['OfflineClass']['ot_subject_id12'];
		        $model12->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id12'];
		        $model12->created_by = Yii::$app->getid->getId();
		        $model12->created_at= new \yii\db\Expression('NOW()');
		        $model12->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model12->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        #*#
		        $model13 = new OfflineClass();
		        $model13->tt_id=$model->tt_id;
		        $model13->ot_day=1;
		        $model13->ot_subject_id=$_POST['OfflineClass']['ot_subject_id13'];
		        $model13->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id13'];
		        $model13->created_by = Yii::$app->getid->getId();
		        $model13->created_at= new \yii\db\Expression('NOW()');
		        $model13->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model13->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model14 = new OfflineClass();
		        $model14->tt_id=$model->tt_id;
		        $model14->ot_day=2;
		        $model14->ot_subject_id=$_POST['OfflineClass']['ot_subject_id14'];
		        $model14->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id14'];
		        $model14->created_by = Yii::$app->getid->getId();
		        $model14->created_at= new \yii\db\Expression('NOW()');
		        $model14->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model14->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model15 = new OfflineClass();
		        $model15->tt_id=$model->tt_id;
		        $model15->ot_day=3;
		        $model15->ot_subject_id=$_POST['OfflineClass']['ot_subject_id15'];
		        $model15->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id15'];
		        $model15->created_by = Yii::$app->getid->getId();
		        $model15->created_at= new \yii\db\Expression('NOW()');
		        $model15->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model15->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model16 = new OfflineClass();
		        $model16->tt_id=$model->tt_id;
		        $model16->ot_day=4;
		        $model16->ot_subject_id=$_POST['OfflineClass']['ot_subject_id16'];
		        $model16->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id16'];
		        $model16->created_by = Yii::$app->getid->getId();
		        $model16->created_at= new \yii\db\Expression('NOW()');
		        $model16->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model16->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model17 = new OfflineClass();
		        $model17->tt_id=$model->tt_id;
		        $model17->ot_day=5;
		        $model17->ot_subject_id=$_POST['OfflineClass']['ot_subject_id17'];
		        $model17->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id17'];
		        $model17->created_by = Yii::$app->getid->getId();
		        $model17->created_at= new \yii\db\Expression('NOW()');
		        $model17->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model17->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model18 = new OfflineClass();
		        $model18->tt_id=$model->tt_id;
		        $model18->ot_day=6;
		        $model18->ot_subject_id=$_POST['OfflineClass']['ot_subject_id18'];
		        $model18->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id18'];
		        $model18->created_by = Yii::$app->getid->getId();
		        $model18->created_at= new \yii\db\Expression('NOW()');
		        $model18->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model18->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        ##############
		        
		        $model19 = new OfflineClass();
		        $model19->tt_id=$model->tt_id;
		        $model19->ot_day=1;
		        $model19->ot_subject_id=$_POST['OfflineClass']['ot_subject_id19'];
		        $model19->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id19'];
		        $model19->created_by = Yii::$app->getid->getId();
		        $model19->created_at= new \yii\db\Expression('NOW()');
		        $model19->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model19->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model20 = new OfflineClass();
		        $model20->tt_id=$model->tt_id;
		        $model20->ot_day=2;
		        $model20->ot_subject_id=$_POST['OfflineClass']['ot_subject_id20'];
		        $model20->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id20'];
		        $model20->created_by = Yii::$app->getid->getId();
		        $model20->created_at= new \yii\db\Expression('NOW()');
		        $model20->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model20->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model21 = new OfflineClass();
		        $model21->tt_id=$model->tt_id;
		        $model21->ot_day=3;
		        $model21->ot_subject_id=$_POST['OfflineClass']['ot_subject_id21'];
		        $model21->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id21'];
		        $model21->created_by = Yii::$app->getid->getId();
		        $model21->created_at= new \yii\db\Expression('NOW()');
		        $model21->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model21->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model22 = new OfflineClass();
		        $model22->tt_id=$model->tt_id;
		        $model22->ot_day=4;
		        $model22->ot_subject_id=$_POST['OfflineClass']['ot_subject_id22'];
		        $model22->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id22'];
		        $model22->created_by = Yii::$app->getid->getId();
		        $model22->created_at= new \yii\db\Expression('NOW()');
		        $model22->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model22->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model23 = new OfflineClass();
		        $model23->tt_id=$model->tt_id;
		        $model23->ot_day=5;
		        $model23->ot_subject_id=$_POST['OfflineClass']['ot_subject_id23'];
		        $model23->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id23'];
		        $model23->created_by = Yii::$app->getid->getId();
		        $model23->created_at= new \yii\db\Expression('NOW()');
		        $model23->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model23->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model24 = new OfflineClass();
		        $model24->tt_id=$model->tt_id;
		        $model24->ot_day=6;
		        $model24->ot_subject_id=$_POST['OfflineClass']['ot_subject_id24'];
		        $model24->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id24'];
		        $model24->created_by = Yii::$app->getid->getId();
		        $model24->created_at= new \yii\db\Expression('NOW()');
		        $model24->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model24->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        #$$#
		        $model25 = new OfflineClass();
		        $model25->tt_id=$model->tt_id;
		        $model25->ot_day=1;
		        $model25->ot_subject_id=$_POST['OfflineClass']['ot_subject_id25'];
		        $model25->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id25'];
		        $model25->created_by = Yii::$app->getid->getId();
		        $model25->created_at= new \yii\db\Expression('NOW()');
		        $model25->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model25->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model26 = new OfflineClass();
		        $model26->tt_id=$model->tt_id;
		        $model26->ot_day=2;
		        $model26->ot_subject_id=$_POST['OfflineClass']['ot_subject_id26'];
		        $model26->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id26'];
		        $model26->created_by = Yii::$app->getid->getId();
		        $model26->created_at= new \yii\db\Expression('NOW()');
		        $model26->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model26->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model27 = new OfflineClass();
		        $model27->tt_id=$model->tt_id;
		        $model27->ot_day=3;
		        $model27->ot_subject_id=$_POST['OfflineClass']['ot_subject_id27'];
		        $model27->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id27'];
		        $model27->created_by = Yii::$app->getid->getId();
		        $model27->created_at= new \yii\db\Expression('NOW()');
		        $model27->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model27->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model28 = new OfflineClass();
		        $model28->tt_id=$model->tt_id;
		        $model28->ot_day=4;
		        $model28->ot_subject_id=$_POST['OfflineClass']['ot_subject_id28'];
		        $model28->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id28'];
		        $model28->created_by = Yii::$app->getid->getId();
		        $model28->created_at= new \yii\db\Expression('NOW()');
		        $model28->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model28->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model29 = new OfflineClass();
		        $model29->tt_id=$model->tt_id;
		        $model29->ot_day=5;
		        $model29->ot_subject_id=$_POST['OfflineClass']['ot_subject_id29'];
		        $model29->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id29'];
		        $model29->created_by = Yii::$app->getid->getId();
		        $model29->created_at= new \yii\db\Expression('NOW()');
		        $model29->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model29->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model30 = new OfflineClass();
		        $model30->tt_id=$model->tt_id;
		        $model30->ot_day=6;
		        $model30->ot_subject_id=$_POST['OfflineClass']['ot_subject_id30'];
		        $model30->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id30'];
		        $model30->created_by = Yii::$app->getid->getId();
		        $model30->created_at= new \yii\db\Expression('NOW()');
		        $model30->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model30->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		         if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save() AND $model19->save() AND $model20->save() AND $model21->save() AND $model22->save() AND $model23->save() AND $model24->save() AND $model25->save() AND $model26->save() AND $model27->save() AND $model28->save() AND $model29->save() AND $model30->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['manage','id'=>$_POST['OfflineClass']['bl_no']]);

           }  
		        
		    }
		    if($_POST['OfflineClass']['cl_no']==6)
		    {
		       $model1 = new OfflineClass();
		        $model1->tt_id=$model->tt_id;
		        $model1->ot_day=1;
		        $model1->ot_subject_id=$_POST['OfflineClass']['ot_subject_id1'];
		        $model1->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id1'];
		        $model1->created_by = Yii::$app->getid->getId();
		        $model1->created_at= new \yii\db\Expression('NOW()');
		        $model1->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model1->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model2 = new OfflineClass();
		        $model2->tt_id=$model->tt_id;
		        $model2->ot_day=2;
		        $model2->ot_subject_id=$_POST['OfflineClass']['ot_subject_id2'];
		        $model2->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id2'];
		        $model2->created_by = Yii::$app->getid->getId();
		        $model2->created_at= new \yii\db\Expression('NOW()');
		        $model2->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model2->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model3 = new OfflineClass();
		        $model3->tt_id=$model->tt_id;
		        $model3->ot_day=3;
		        $model3->ot_subject_id=$_POST['OfflineClass']['ot_subject_id3'];
		        $model3->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id3'];
		        $model3->created_by = Yii::$app->getid->getId();
		        $model3->created_at= new \yii\db\Expression('NOW()');
		        $model3->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model3->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model4 = new OfflineClass();
		        $model4->tt_id=$model->tt_id;
		        $model4->ot_day=4;
		        $model4->ot_subject_id=$_POST['OfflineClass']['ot_subject_id4'];
		        $model4->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id4'];
		        $model4->created_by = Yii::$app->getid->getId();
		        $model4->created_at= new \yii\db\Expression('NOW()');
		        $model4->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model4->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model5 = new OfflineClass();
		        $model5->tt_id=$model->tt_id;
		        $model5->ot_day=5;
		        $model5->ot_subject_id=$_POST['OfflineClass']['ot_subject_id5'];
		        $model5->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id5'];
		        $model5->created_by = Yii::$app->getid->getId();
		        $model5->created_at= new \yii\db\Expression('NOW()');
		        $model5->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model5->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model6 = new OfflineClass();
		        $model6->tt_id=$model->tt_id;
		        $model6->ot_day=6;
		        $model6->ot_subject_id=$_POST['OfflineClass']['ot_subject_id6'];
		        $model6->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id6'];
		        $model6->created_by = Yii::$app->getid->getId();
		        $model6->created_at= new \yii\db\Expression('NOW()');
		        $model6->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model6->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        ###
		        
		        $model7 = new OfflineClass();
		        $model7->tt_id=$model->tt_id;
		        $model7->ot_day=1;
		        $model7->ot_subject_id=$_POST['OfflineClass']['ot_subject_id7'];
		        $model7->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id7'];
		        $model7->created_by = Yii::$app->getid->getId();
		        $model7->created_at= new \yii\db\Expression('NOW()');
		        $model7->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model7->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model8 = new OfflineClass();
		        $model8->tt_id=$model->tt_id;
		        $model8->ot_day=2;
		        $model8->ot_subject_id=$_POST['OfflineClass']['ot_subject_id8'];
		        $model8->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id8'];
		        $model8->created_by = Yii::$app->getid->getId();
		        $model8->created_at= new \yii\db\Expression('NOW()');
		        $model8->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model8->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model9 = new OfflineClass();
		        $model9->tt_id=$model->tt_id;
		        $model9->ot_day=3;
		        $model9->ot_subject_id=$_POST['OfflineClass']['ot_subject_id9'];
		        $model9->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id9'];
		        $model9->created_by = Yii::$app->getid->getId();
		        $model9->created_at= new \yii\db\Expression('NOW()');
		        $model9->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model9->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model10 = new OfflineClass();
		        $model10->tt_id=$model->tt_id;
		        $model10->ot_day=4;
		        $model10->ot_subject_id=$_POST['OfflineClass']['ot_subject_id10'];
		        $model10->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id10'];
		        $model10->created_by = Yii::$app->getid->getId();
		        $model10->created_at= new \yii\db\Expression('NOW()');
		        $model10->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model10->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model11 = new OfflineClass();
		        $model11->tt_id=$model->tt_id;
		        $model11->ot_day=5;
		        $model11->ot_subject_id=$_POST['OfflineClass']['ot_subject_id11'];
		        $model11->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id11'];
		        $model11->created_by = Yii::$app->getid->getId();
		        $model11->created_at= new \yii\db\Expression('NOW()');
		        $model11->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model11->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model12 = new OfflineClass();
		        $model12->tt_id=$model->tt_id;
		        $model12->ot_day=6;
		        $model12->ot_subject_id=$_POST['OfflineClass']['ot_subject_id12'];
		        $model12->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id12'];
		        $model12->created_by = Yii::$app->getid->getId();
		        $model12->created_at= new \yii\db\Expression('NOW()');
		        $model12->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model12->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        #*#
		        $model13 = new OfflineClass();
		        $model13->tt_id=$model->tt_id;
		        $model13->ot_day=1;
		        $model13->ot_subject_id=$_POST['OfflineClass']['ot_subject_id13'];
		        $model13->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id13'];
		        $model13->created_by = Yii::$app->getid->getId();
		        $model13->created_at= new \yii\db\Expression('NOW()');
		        $model13->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model13->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model14 = new OfflineClass();
		        $model14->tt_id=$model->tt_id;
		        $model14->ot_day=2;
		        $model14->ot_subject_id=$_POST['OfflineClass']['ot_subject_id14'];
		        $model14->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id14'];
		        $model14->created_by = Yii::$app->getid->getId();
		        $model14->created_at= new \yii\db\Expression('NOW()');
		        $model14->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model14->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model15 = new OfflineClass();
		        $model15->tt_id=$model->tt_id;
		        $model15->ot_day=3;
		        $model15->ot_subject_id=$_POST['OfflineClass']['ot_subject_id15'];
		        $model15->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id15'];
		        $model15->created_by = Yii::$app->getid->getId();
		        $model15->created_at= new \yii\db\Expression('NOW()');
		        $model15->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model15->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model16 = new OfflineClass();
		        $model16->tt_id=$model->tt_id;
		        $model16->ot_day=4;
		        $model16->ot_subject_id=$_POST['OfflineClass']['ot_subject_id16'];
		        $model16->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id16'];
		        $model16->created_by = Yii::$app->getid->getId();
		        $model16->created_at= new \yii\db\Expression('NOW()');
		        $model16->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model16->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model17 = new OfflineClass();
		        $model17->tt_id=$model->tt_id;
		        $model17->ot_day=5;
		        $model17->ot_subject_id=$_POST['OfflineClass']['ot_subject_id17'];
		        $model17->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id17'];
		        $model17->created_by = Yii::$app->getid->getId();
		        $model17->created_at= new \yii\db\Expression('NOW()');
		        $model17->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model17->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model18 = new OfflineClass();
		        $model18->tt_id=$model->tt_id;
		        $model18->ot_day=6;
		        $model18->ot_subject_id=$_POST['OfflineClass']['ot_subject_id18'];
		        $model18->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id18'];
		        $model18->created_by = Yii::$app->getid->getId();
		        $model18->created_at= new \yii\db\Expression('NOW()');
		        $model18->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model18->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        ##############
		        
		        $model19 = new OfflineClass();
		        $model19->tt_id=$model->tt_id;
		        $model19->ot_day=1;
		        $model19->ot_subject_id=$_POST['OfflineClass']['ot_subject_id19'];
		        $model19->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id19'];
		        $model19->created_by = Yii::$app->getid->getId();
		        $model19->created_at= new \yii\db\Expression('NOW()');
		        $model19->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model19->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model20 = new OfflineClass();
		        $model20->tt_id=$model->tt_id;
		        $model20->ot_day=2;
		        $model20->ot_subject_id=$_POST['OfflineClass']['ot_subject_id20'];
		        $model20->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id20'];
		        $model20->created_by = Yii::$app->getid->getId();
		        $model20->created_at= new \yii\db\Expression('NOW()');
		        $model20->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model20->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model21 = new OfflineClass();
		        $model21->tt_id=$model->tt_id;
		        $model21->ot_day=3;
		        $model21->ot_subject_id=$_POST['OfflineClass']['ot_subject_id21'];
		        $model21->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id21'];
		        $model21->created_by = Yii::$app->getid->getId();
		        $model21->created_at= new \yii\db\Expression('NOW()');
		        $model21->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model21->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model22 = new OfflineClass();
		        $model22->tt_id=$model->tt_id;
		        $model22->ot_day=4;
		        $model22->ot_subject_id=$_POST['OfflineClass']['ot_subject_id22'];
		        $model22->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id22'];
		        $model22->created_by = Yii::$app->getid->getId();
		        $model22->created_at= new \yii\db\Expression('NOW()');
		        $model22->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model22->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model23 = new OfflineClass();
		        $model23->tt_id=$model->tt_id;
		        $model23->ot_day=5;
		        $model23->ot_subject_id=$_POST['OfflineClass']['ot_subject_id23'];
		        $model23->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id23'];
		        $model23->created_by = Yii::$app->getid->getId();
		        $model23->created_at= new \yii\db\Expression('NOW()');
		        $model23->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model23->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model24 = new OfflineClass();
		        $model24->tt_id=$model->tt_id;
		        $model24->ot_day=6;
		        $model24->ot_subject_id=$_POST['OfflineClass']['ot_subject_id24'];
		        $model24->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id24'];
		        $model24->created_by = Yii::$app->getid->getId();
		        $model24->created_at= new \yii\db\Expression('NOW()');
		        $model24->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model24->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        #$$#
		        $model25 = new OfflineClass();
		        $model25->tt_id=$model->tt_id;
		        $model25->ot_day=1;
		        $model25->ot_subject_id=$_POST['OfflineClass']['ot_subject_id25'];
		        $model25->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id25'];
		        $model25->created_by = Yii::$app->getid->getId();
		        $model25->created_at= new \yii\db\Expression('NOW()');
		        $model25->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model25->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model26 = new OfflineClass();
		        $model26->tt_id=$model->tt_id;
		        $model26->ot_day=2;
		        $model26->ot_subject_id=$_POST['OfflineClass']['ot_subject_id26'];
		        $model26->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id26'];
		        $model26->created_by = Yii::$app->getid->getId();
		        $model26->created_at= new \yii\db\Expression('NOW()');
		        $model26->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model26->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model27 = new OfflineClass();
		        $model27->tt_id=$model->tt_id;
		        $model27->ot_day=3;
		        $model27->ot_subject_id=$_POST['OfflineClass']['ot_subject_id27'];
		        $model27->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id27'];
		        $model27->created_by = Yii::$app->getid->getId();
		        $model27->created_at= new \yii\db\Expression('NOW()');
		        $model27->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model27->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model28 = new OfflineClass();
		        $model28->tt_id=$model->tt_id;
		        $model28->ot_day=4;
		        $model28->ot_subject_id=$_POST['OfflineClass']['ot_subject_id28'];
		        $model28->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id28'];
		        $model28->created_by = Yii::$app->getid->getId();
		        $model28->created_at= new \yii\db\Expression('NOW()');
		        $model28->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model28->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model29 = new OfflineClass();
		        $model29->tt_id=$model->tt_id;
		        $model29->ot_day=5;
		        $model29->ot_subject_id=$_POST['OfflineClass']['ot_subject_id29'];
		        $model29->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id29'];
		        $model29->created_by = Yii::$app->getid->getId();
		        $model29->created_at= new \yii\db\Expression('NOW()');
		        $model29->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model29->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model30 = new OfflineClass();
		        $model30->tt_id=$model->tt_id;
		        $model30->ot_day=6;
		        $model30->ot_subject_id=$_POST['OfflineClass']['ot_subject_id30'];
		        $model30->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id30'];
		        $model30->created_by = Yii::$app->getid->getId();
		        $model30->created_at= new \yii\db\Expression('NOW()');
		        $model30->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model30->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        ###&&&###
		        $model31 = new OfflineClass();
		        $model31->tt_id=$model->tt_id;
		        $model31->ot_day=1;
		        $model31->ot_subject_id=$_POST['OfflineClass']['ot_subject_id31'];
		        $model31->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id31'];
		        $model31->created_by = Yii::$app->getid->getId();
		        $model31->created_at= new \yii\db\Expression('NOW()');
		        $model31->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model31->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model32 = new OfflineClass();
		        $model32->tt_id=$model->tt_id;
		        $model32->ot_day=2;
		        $model32->ot_subject_id=$_POST['OfflineClass']['ot_subject_id32'];
		        $model32->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id32'];
		        $model32->created_by = Yii::$app->getid->getId();
		        $model32->created_at= new \yii\db\Expression('NOW()');
		        $model32->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model32->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model33 = new OfflineClass();
		        $model33->tt_id=$model->tt_id;
		        $model33->ot_day=3;
		        $model33->ot_subject_id=$_POST['OfflineClass']['ot_subject_id33'];
		        $model33->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id33'];
		        $model33->created_by = Yii::$app->getid->getId();
		        $model33->created_at= new \yii\db\Expression('NOW()');
		        $model33->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model33->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model34 = new OfflineClass();
		        $model34->tt_id=$model->tt_id;
		        $model34->ot_day=4;
		        $model34->ot_subject_id=$_POST['OfflineClass']['ot_subject_id34'];
		        $model34->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id34'];
		        $model34->created_by = Yii::$app->getid->getId();
		        $model34->created_at= new \yii\db\Expression('NOW()');
		        $model34->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model34->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model35 = new OfflineClass();
		        $model35->tt_id=$model->tt_id;
		        $model35->ot_day=5;
		        $model35->ot_subject_id=$_POST['OfflineClass']['ot_subject_id35'];
		        $model35->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id35'];
		        $model35->created_by = Yii::$app->getid->getId();
		        $model35->created_at= new \yii\db\Expression('NOW()');
		        $model35->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model35->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model36 = new OfflineClass();
		        $model36->tt_id=$model->tt_id;
		        $model36->ot_day=6;
		        $model36->ot_subject_id=$_POST['OfflineClass']['ot_subject_id36'];
		        $model36->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id36'];
		        $model36->created_by = Yii::$app->getid->getId();
		        $model36->created_at= new \yii\db\Expression('NOW()');
		        $model36->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model36->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		         if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save() AND $model19->save() AND $model20->save() AND $model21->save() AND $model22->save() AND $model23->save() AND $model24->save() AND $model25->save() AND $model26->save() AND $model27->save() AND $model28->save() AND $model29->save() AND $model30->save() AND $model31->save() AND $model32->save() AND $model33->save() AND $model34->save() AND $model35->save() AND $model36->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['manage','id'=>$_POST['OfflineClass']['bl_no']]);

           }   
		    }
		    if($_POST['OfflineClass']['cl_no']==7)
		    {
		     $model1 = new OfflineClass();
		        $model1->tt_id=$model->tt_id;
		        $model1->ot_day=1;
		        $model1->ot_subject_id=$_POST['OfflineClass']['ot_subject_id1'];
		        $model1->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id1'];
		        $model1->created_by = Yii::$app->getid->getId();
		        $model1->created_at= new \yii\db\Expression('NOW()');
		        $model1->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model1->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model2 = new OfflineClass();
		        $model2->tt_id=$model->tt_id;
		        $model2->ot_day=2;
		        $model2->ot_subject_id=$_POST['OfflineClass']['ot_subject_id2'];
		        $model2->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id2'];
		        $model2->created_by = Yii::$app->getid->getId();
		        $model2->created_at= new \yii\db\Expression('NOW()');
		        $model2->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model2->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model3 = new OfflineClass();
		        $model3->tt_id=$model->tt_id;
		        $model3->ot_day=3;
		        $model3->ot_subject_id=$_POST['OfflineClass']['ot_subject_id3'];
		        $model3->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id3'];
		        $model3->created_by = Yii::$app->getid->getId();
		        $model3->created_at= new \yii\db\Expression('NOW()');
		        $model3->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model3->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model4 = new OfflineClass();
		        $model4->tt_id=$model->tt_id;
		        $model4->ot_day=4;
		        $model4->ot_subject_id=$_POST['OfflineClass']['ot_subject_id4'];
		        $model4->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id4'];
		        $model4->created_by = Yii::$app->getid->getId();
		        $model4->created_at= new \yii\db\Expression('NOW()');
		        $model4->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model4->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model5 = new OfflineClass();
		        $model5->tt_id=$model->tt_id;
		        $model5->ot_day=5;
		        $model5->ot_subject_id=$_POST['OfflineClass']['ot_subject_id5'];
		        $model5->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id5'];
		        $model5->created_by = Yii::$app->getid->getId();
		        $model5->created_at= new \yii\db\Expression('NOW()');
		        $model5->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model5->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model6 = new OfflineClass();
		        $model6->tt_id=$model->tt_id;
		        $model6->ot_day=6;
		        $model6->ot_subject_id=$_POST['OfflineClass']['ot_subject_id6'];
		        $model6->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id6'];
		        $model6->created_by = Yii::$app->getid->getId();
		        $model6->created_at= new \yii\db\Expression('NOW()');
		        $model6->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model6->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        ###
		        
		        $model7 = new OfflineClass();
		        $model7->tt_id=$model->tt_id;
		        $model7->ot_day=1;
		        $model7->ot_subject_id=$_POST['OfflineClass']['ot_subject_id7'];
		        $model7->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id7'];
		        $model7->created_by = Yii::$app->getid->getId();
		        $model7->created_at= new \yii\db\Expression('NOW()');
		        $model7->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model7->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model8 = new OfflineClass();
		        $model8->tt_id=$model->tt_id;
		        $model8->ot_day=2;
		        $model8->ot_subject_id=$_POST['OfflineClass']['ot_subject_id8'];
		        $model8->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id8'];
		        $model8->created_by = Yii::$app->getid->getId();
		        $model8->created_at= new \yii\db\Expression('NOW()');
		        $model8->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model8->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model9 = new OfflineClass();
		        $model9->tt_id=$model->tt_id;
		        $model9->ot_day=3;
		        $model9->ot_subject_id=$_POST['OfflineClass']['ot_subject_id9'];
		        $model9->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id9'];
		        $model9->created_by = Yii::$app->getid->getId();
		        $model9->created_at= new \yii\db\Expression('NOW()');
		        $model9->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model9->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model10 = new OfflineClass();
		        $model10->tt_id=$model->tt_id;
		        $model10->ot_day=4;
		        $model10->ot_subject_id=$_POST['OfflineClass']['ot_subject_id10'];
		        $model10->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id10'];
		        $model10->created_by = Yii::$app->getid->getId();
		        $model10->created_at= new \yii\db\Expression('NOW()');
		        $model10->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model10->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model11 = new OfflineClass();
		        $model11->tt_id=$model->tt_id;
		        $model11->ot_day=5;
		        $model11->ot_subject_id=$_POST['OfflineClass']['ot_subject_id11'];
		        $model11->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id11'];
		        $model11->created_by = Yii::$app->getid->getId();
		        $model11->created_at= new \yii\db\Expression('NOW()');
		        $model11->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model11->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model12 = new OfflineClass();
		        $model12->tt_id=$model->tt_id;
		        $model12->ot_day=6;
		        $model12->ot_subject_id=$_POST['OfflineClass']['ot_subject_id12'];
		        $model12->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id12'];
		        $model12->created_by = Yii::$app->getid->getId();
		        $model12->created_at= new \yii\db\Expression('NOW()');
		        $model12->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model12->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        #*#
		        $model13 = new OfflineClass();
		        $model13->tt_id=$model->tt_id;
		        $model13->ot_day=1;
		        $model13->ot_subject_id=$_POST['OfflineClass']['ot_subject_id13'];
		        $model13->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id13'];
		        $model13->created_by = Yii::$app->getid->getId();
		        $model13->created_at= new \yii\db\Expression('NOW()');
		        $model13->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model13->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model14 = new OfflineClass();
		        $model14->tt_id=$model->tt_id;
		        $model14->ot_day=2;
		        $model14->ot_subject_id=$_POST['OfflineClass']['ot_subject_id14'];
		        $model14->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id14'];
		        $model14->created_by = Yii::$app->getid->getId();
		        $model14->created_at= new \yii\db\Expression('NOW()');
		        $model14->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model14->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model15 = new OfflineClass();
		        $model15->tt_id=$model->tt_id;
		        $model15->ot_day=3;
		        $model15->ot_subject_id=$_POST['OfflineClass']['ot_subject_id15'];
		        $model15->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id15'];
		        $model15->created_by = Yii::$app->getid->getId();
		        $model15->created_at= new \yii\db\Expression('NOW()');
		        $model15->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model15->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model16 = new OfflineClass();
		        $model16->tt_id=$model->tt_id;
		        $model16->ot_day=4;
		        $model16->ot_subject_id=$_POST['OfflineClass']['ot_subject_id16'];
		        $model16->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id16'];
		        $model16->created_by = Yii::$app->getid->getId();
		        $model16->created_at= new \yii\db\Expression('NOW()');
		        $model16->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model16->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model17 = new OfflineClass();
		        $model17->tt_id=$model->tt_id;
		        $model17->ot_day=5;
		        $model17->ot_subject_id=$_POST['OfflineClass']['ot_subject_id17'];
		        $model17->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id17'];
		        $model17->created_by = Yii::$app->getid->getId();
		        $model17->created_at= new \yii\db\Expression('NOW()');
		        $model17->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model17->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model18 = new OfflineClass();
		        $model18->tt_id=$model->tt_id;
		        $model18->ot_day=6;
		        $model18->ot_subject_id=$_POST['OfflineClass']['ot_subject_id18'];
		        $model18->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id18'];
		        $model18->created_by = Yii::$app->getid->getId();
		        $model18->created_at= new \yii\db\Expression('NOW()');
		        $model18->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model18->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        ##############
		        
		        $model19 = new OfflineClass();
		        $model19->tt_id=$model->tt_id;
		        $model19->ot_day=1;
		        $model19->ot_subject_id=$_POST['OfflineClass']['ot_subject_id19'];
		        $model19->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id19'];
		        $model19->created_by = Yii::$app->getid->getId();
		        $model19->created_at= new \yii\db\Expression('NOW()');
		        $model19->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model19->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model20 = new OfflineClass();
		        $model20->tt_id=$model->tt_id;
		        $model20->ot_day=2;
		        $model20->ot_subject_id=$_POST['OfflineClass']['ot_subject_id20'];
		        $model20->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id20'];
		        $model20->created_by = Yii::$app->getid->getId();
		        $model20->created_at= new \yii\db\Expression('NOW()');
		        $model20->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model20->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model21 = new OfflineClass();
		        $model21->tt_id=$model->tt_id;
		        $model21->ot_day=3;
		        $model21->ot_subject_id=$_POST['OfflineClass']['ot_subject_id21'];
		        $model21->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id21'];
		        $model21->created_by = Yii::$app->getid->getId();
		        $model21->created_at= new \yii\db\Expression('NOW()');
		        $model21->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model21->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model22 = new OfflineClass();
		        $model22->tt_id=$model->tt_id;
		        $model22->ot_day=4;
		        $model22->ot_subject_id=$_POST['OfflineClass']['ot_subject_id22'];
		        $model22->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id22'];
		        $model22->created_by = Yii::$app->getid->getId();
		        $model22->created_at= new \yii\db\Expression('NOW()');
		        $model22->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model22->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model23 = new OfflineClass();
		        $model23->tt_id=$model->tt_id;
		        $model23->ot_day=5;
		        $model23->ot_subject_id=$_POST['OfflineClass']['ot_subject_id23'];
		        $model23->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id23'];
		        $model23->created_by = Yii::$app->getid->getId();
		        $model23->created_at= new \yii\db\Expression('NOW()');
		        $model23->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model23->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model24 = new OfflineClass();
		        $model24->tt_id=$model->tt_id;
		        $model24->ot_day=6;
		        $model24->ot_subject_id=$_POST['OfflineClass']['ot_subject_id24'];
		        $model24->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id24'];
		        $model24->created_by = Yii::$app->getid->getId();
		        $model24->created_at= new \yii\db\Expression('NOW()');
		        $model24->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model24->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        #$$#
		        $model25 = new OfflineClass();
		        $model25->tt_id=$model->tt_id;
		        $model25->ot_day=1;
		        $model25->ot_subject_id=$_POST['OfflineClass']['ot_subject_id25'];
		        $model25->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id25'];
		        $model25->created_by = Yii::$app->getid->getId();
		        $model25->created_at= new \yii\db\Expression('NOW()');
		        $model25->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model25->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model26 = new OfflineClass();
		        $model26->tt_id=$model->tt_id;
		        $model26->ot_day=2;
		        $model26->ot_subject_id=$_POST['OfflineClass']['ot_subject_id26'];
		        $model26->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id26'];
		        $model26->created_by = Yii::$app->getid->getId();
		        $model26->created_at= new \yii\db\Expression('NOW()');
		        $model26->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model26->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model27 = new OfflineClass();
		        $model27->tt_id=$model->tt_id;
		        $model27->ot_day=3;
		        $model27->ot_subject_id=$_POST['OfflineClass']['ot_subject_id27'];
		        $model27->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id27'];
		        $model27->created_by = Yii::$app->getid->getId();
		        $model27->created_at= new \yii\db\Expression('NOW()');
		        $model27->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model27->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model28 = new OfflineClass();
		        $model28->tt_id=$model->tt_id;
		        $model28->ot_day=4;
		        $model28->ot_subject_id=$_POST['OfflineClass']['ot_subject_id28'];
		        $model28->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id28'];
		        $model28->created_by = Yii::$app->getid->getId();
		        $model28->created_at= new \yii\db\Expression('NOW()');
		        $model28->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model28->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model29 = new OfflineClass();
		        $model29->tt_id=$model->tt_id;
		        $model29->ot_day=5;
		        $model29->ot_subject_id=$_POST['OfflineClass']['ot_subject_id29'];
		        $model29->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id29'];
		        $model29->created_by = Yii::$app->getid->getId();
		        $model29->created_at= new \yii\db\Expression('NOW()');
		        $model29->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model29->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model30 = new OfflineClass();
		        $model30->tt_id=$model->tt_id;
		        $model30->ot_day=6;
		        $model30->ot_subject_id=$_POST['OfflineClass']['ot_subject_id30'];
		        $model30->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id30'];
		        $model30->created_by = Yii::$app->getid->getId();
		        $model30->created_at= new \yii\db\Expression('NOW()');
		        $model30->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model30->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        ###&&&###
		        $model31 = new OfflineClass();
		        $model31->tt_id=$model->tt_id;
		        $model31->ot_day=1;
		        $model31->ot_subject_id=$_POST['OfflineClass']['ot_subject_id31'];
		        $model31->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id31'];
		        $model31->created_by = Yii::$app->getid->getId();
		        $model31->created_at= new \yii\db\Expression('NOW()');
		        $model31->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model31->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model32 = new OfflineClass();
		        $model32->tt_id=$model->tt_id;
		        $model32->ot_day=2;
		        $model32->ot_subject_id=$_POST['OfflineClass']['ot_subject_id32'];
		        $model32->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id32'];
		        $model32->created_by = Yii::$app->getid->getId();
		        $model32->created_at= new \yii\db\Expression('NOW()');
		        $model32->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model32->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model33 = new OfflineClass();
		        $model33->tt_id=$model->tt_id;
		        $model33->ot_day=3;
		        $model33->ot_subject_id=$_POST['OfflineClass']['ot_subject_id33'];
		        $model33->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id33'];
		        $model33->created_by = Yii::$app->getid->getId();
		        $model33->created_at= new \yii\db\Expression('NOW()');
		        $model33->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model33->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model34 = new OfflineClass();
		        $model34->tt_id=$model->tt_id;
		        $model34->ot_day=4;
		        $model34->ot_subject_id=$_POST['OfflineClass']['ot_subject_id34'];
		        $model34->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id34'];
		        $model34->created_by = Yii::$app->getid->getId();
		        $model34->created_at= new \yii\db\Expression('NOW()');
		        $model34->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model34->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model35 = new OfflineClass();
		        $model35->tt_id=$model->tt_id;
		        $model35->ot_day=5;
		        $model35->ot_subject_id=$_POST['OfflineClass']['ot_subject_id35'];
		        $model35->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id35'];
		        $model35->created_by = Yii::$app->getid->getId();
		        $model35->created_at= new \yii\db\Expression('NOW()');
		        $model35->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model35->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model36 = new OfflineClass();
		        $model36->tt_id=$model->tt_id;
		        $model36->ot_day=6;
		        $model36->ot_subject_id=$_POST['OfflineClass']['ot_subject_id36'];
		        $model36->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id36'];
		        $model36->created_by = Yii::$app->getid->getId();
		        $model36->created_at= new \yii\db\Expression('NOW()');
		        $model36->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model36->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        #@#
		        $model37 = new OfflineClass();
		        $model37->tt_id=$model->tt_id;
		        $model37->ot_day=1;
		        $model37->ot_subject_id=$_POST['OfflineClass']['ot_subject_id37'];
		        $model37->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id37'];
		        $model37->created_by = Yii::$app->getid->getId();
		        $model37->created_at= new \yii\db\Expression('NOW()');
		        $model37->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model37->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model38 = new OfflineClass();
		        $model38->tt_id=$model->tt_id;
		        $model38->ot_day=2;
		        $model38->ot_subject_id=$_POST['OfflineClass']['ot_subject_id38'];
		        $model38->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id38'];
		        $model38->created_by = Yii::$app->getid->getId();
		        $model38->created_at= new \yii\db\Expression('NOW()');
		        $model38->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model38->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model39 = new OfflineClass();
		        $model39->tt_id=$model->tt_id;
		        $model39->ot_day=3;
		        $model39->ot_subject_id=$_POST['OfflineClass']['ot_subject_id39'];
		        $model39->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id39'];
		        $model39->created_by = Yii::$app->getid->getId();
		        $model39->created_at= new \yii\db\Expression('NOW()');
		        $model39->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model39->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model40 = new OfflineClass();
		        $model40->tt_id=$model->tt_id;
		        $model40->ot_day=4;
		        $model40->ot_subject_id=$_POST['OfflineClass']['ot_subject_id40'];
		        $model40->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id40'];
		        $model40->created_by = Yii::$app->getid->getId();
		        $model40->created_at= new \yii\db\Expression('NOW()');
		        $model40->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model40->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model41 = new OfflineClass();
		        $model41->tt_id=$model->tt_id;
		        $model41->ot_day=5;
		        $model41->ot_subject_id=$_POST['OfflineClass']['ot_subject_id41'];
		        $model41->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id41'];
		        $model41->created_by = Yii::$app->getid->getId();
		        $model41->created_at= new \yii\db\Expression('NOW()');
		        $model41->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model41->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model42 = new OfflineClass();
		        $model42->tt_id=$model->tt_id;
		        $model42->ot_day=6;
		        $model42->ot_subject_id=$_POST['OfflineClass']['ot_subject_id42'];
		        $model42->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id42'];
		        $model42->created_by = Yii::$app->getid->getId();
		        $model42->created_at= new \yii\db\Expression('NOW()');
		        $model42->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model42->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		         if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save() AND $model19->save() AND $model20->save() AND $model21->save() AND $model22->save() AND $model23->save() AND $model24->save() AND $model25->save() AND $model26->save() AND $model27->save() AND $model28->save() AND $model29->save() AND $model30->save() AND $model31->save() AND $model32->save() AND $model33->save() AND $model34->save() AND $model35->save() AND $model36->save() AND $model37->save() AND $model38->save() AND $model39->save() AND $model40->save() AND $model41->save() AND $model42->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['manage','id'=>$_POST['OfflineClass']['bl_no']]);

           }      
		    }
		    if($_POST['OfflineClass']['cl_no']==8)
		    {
		        $model1 = new OfflineClass();
		        $model1->tt_id=$model->tt_id;
		        $model1->ot_day=1;
		        $model1->ot_subject_id=$_POST['OfflineClass']['ot_subject_id1'];
		        $model1->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id1'];
		        $model1->created_by = Yii::$app->getid->getId();
		        $model1->created_at= new \yii\db\Expression('NOW()');
		        $model1->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model1->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model2 = new OfflineClass();
		        $model2->tt_id=$model->tt_id;
		        $model2->ot_day=2;
		        $model2->ot_subject_id=$_POST['OfflineClass']['ot_subject_id2'];
		        $model2->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id2'];
		        $model2->created_by = Yii::$app->getid->getId();
		        $model2->created_at= new \yii\db\Expression('NOW()');
		        $model2->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model2->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model3 = new OfflineClass();
		        $model3->tt_id=$model->tt_id;
		        $model3->ot_day=3;
		        $model3->ot_subject_id=$_POST['OfflineClass']['ot_subject_id3'];
		        $model3->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id3'];
		        $model3->created_by = Yii::$app->getid->getId();
		        $model3->created_at= new \yii\db\Expression('NOW()');
		        $model3->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model3->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model4 = new OfflineClass();
		        $model4->tt_id=$model->tt_id;
		        $model4->ot_day=4;
		        $model4->ot_subject_id=$_POST['OfflineClass']['ot_subject_id4'];
		        $model4->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id4'];
		        $model4->created_by = Yii::$app->getid->getId();
		        $model4->created_at= new \yii\db\Expression('NOW()');
		        $model4->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model4->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model5 = new OfflineClass();
		        $model5->tt_id=$model->tt_id;
		        $model5->ot_day=5;
		        $model5->ot_subject_id=$_POST['OfflineClass']['ot_subject_id5'];
		        $model5->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id5'];
		        $model5->created_by = Yii::$app->getid->getId();
		        $model5->created_at= new \yii\db\Expression('NOW()');
		        $model5->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model5->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model6 = new OfflineClass();
		        $model6->tt_id=$model->tt_id;
		        $model6->ot_day=6;
		        $model6->ot_subject_id=$_POST['OfflineClass']['ot_subject_id6'];
		        $model6->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id6'];
		        $model6->created_by = Yii::$app->getid->getId();
		        $model6->created_at= new \yii\db\Expression('NOW()');
		        $model6->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model6->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        ###
		        
		        $model7 = new OfflineClass();
		        $model7->tt_id=$model->tt_id;
		        $model7->ot_day=1;
		        $model7->ot_subject_id=$_POST['OfflineClass']['ot_subject_id7'];
		        $model7->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id7'];
		        $model7->created_by = Yii::$app->getid->getId();
		        $model7->created_at= new \yii\db\Expression('NOW()');
		        $model7->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model7->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model8 = new OfflineClass();
		        $model8->tt_id=$model->tt_id;
		        $model8->ot_day=2;
		        $model8->ot_subject_id=$_POST['OfflineClass']['ot_subject_id8'];
		        $model8->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id8'];
		        $model8->created_by = Yii::$app->getid->getId();
		        $model8->created_at= new \yii\db\Expression('NOW()');
		        $model8->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model8->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model9 = new OfflineClass();
		        $model9->tt_id=$model->tt_id;
		        $model9->ot_day=3;
		        $model9->ot_subject_id=$_POST['OfflineClass']['ot_subject_id9'];
		        $model9->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id9'];
		        $model9->created_by = Yii::$app->getid->getId();
		        $model9->created_at= new \yii\db\Expression('NOW()');
		        $model9->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model9->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model10 = new OfflineClass();
		        $model10->tt_id=$model->tt_id;
		        $model10->ot_day=4;
		        $model10->ot_subject_id=$_POST['OfflineClass']['ot_subject_id10'];
		        $model10->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id10'];
		        $model10->created_by = Yii::$app->getid->getId();
		        $model10->created_at= new \yii\db\Expression('NOW()');
		        $model10->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model10->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model11 = new OfflineClass();
		        $model11->tt_id=$model->tt_id;
		        $model11->ot_day=5;
		        $model11->ot_subject_id=$_POST['OfflineClass']['ot_subject_id11'];
		        $model11->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id11'];
		        $model11->created_by = Yii::$app->getid->getId();
		        $model11->created_at= new \yii\db\Expression('NOW()');
		        $model11->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model11->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model12 = new OfflineClass();
		        $model12->tt_id=$model->tt_id;
		        $model12->ot_day=6;
		        $model12->ot_subject_id=$_POST['OfflineClass']['ot_subject_id12'];
		        $model12->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id12'];
		        $model12->created_by = Yii::$app->getid->getId();
		        $model12->created_at= new \yii\db\Expression('NOW()');
		        $model12->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model12->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        #*#
		        $model13 = new OfflineClass();
		        $model13->tt_id=$model->tt_id;
		        $model13->ot_day=1;
		        $model13->ot_subject_id=$_POST['OfflineClass']['ot_subject_id13'];
		        $model13->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id13'];
		        $model13->created_by = Yii::$app->getid->getId();
		        $model13->created_at= new \yii\db\Expression('NOW()');
		        $model13->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model13->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model14 = new OfflineClass();
		        $model14->tt_id=$model->tt_id;
		        $model14->ot_day=2;
		        $model14->ot_subject_id=$_POST['OfflineClass']['ot_subject_id14'];
		        $model14->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id14'];
		        $model14->created_by = Yii::$app->getid->getId();
		        $model14->created_at= new \yii\db\Expression('NOW()');
		        $model14->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model14->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model15 = new OfflineClass();
		        $model15->tt_id=$model->tt_id;
		        $model15->ot_day=3;
		        $model15->ot_subject_id=$_POST['OfflineClass']['ot_subject_id15'];
		        $model15->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id15'];
		        $model15->created_by = Yii::$app->getid->getId();
		        $model15->created_at= new \yii\db\Expression('NOW()');
		        $model15->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model15->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model16 = new OfflineClass();
		        $model16->tt_id=$model->tt_id;
		        $model16->ot_day=4;
		        $model16->ot_subject_id=$_POST['OfflineClass']['ot_subject_id16'];
		        $model16->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id16'];
		        $model16->created_by = Yii::$app->getid->getId();
		        $model16->created_at= new \yii\db\Expression('NOW()');
		        $model16->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model16->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model17 = new OfflineClass();
		        $model17->tt_id=$model->tt_id;
		        $model17->ot_day=5;
		        $model17->ot_subject_id=$_POST['OfflineClass']['ot_subject_id17'];
		        $model17->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id17'];
		        $model17->created_by = Yii::$app->getid->getId();
		        $model17->created_at= new \yii\db\Expression('NOW()');
		        $model17->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model17->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model18 = new OfflineClass();
		        $model18->tt_id=$model->tt_id;
		        $model18->ot_day=6;
		        $model18->ot_subject_id=$_POST['OfflineClass']['ot_subject_id18'];
		        $model18->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id18'];
		        $model18->created_by = Yii::$app->getid->getId();
		        $model18->created_at= new \yii\db\Expression('NOW()');
		        $model18->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model18->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        ##############
		        
		        $model19 = new OfflineClass();
		        $model19->tt_id=$model->tt_id;
		        $model19->ot_day=1;
		        $model19->ot_subject_id=$_POST['OfflineClass']['ot_subject_id19'];
		        $model19->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id19'];
		        $model19->created_by = Yii::$app->getid->getId();
		        $model19->created_at= new \yii\db\Expression('NOW()');
		        $model19->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model19->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model20 = new OfflineClass();
		        $model20->tt_id=$model->tt_id;
		        $model20->ot_day=2;
		        $model20->ot_subject_id=$_POST['OfflineClass']['ot_subject_id20'];
		        $model20->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id20'];
		        $model20->created_by = Yii::$app->getid->getId();
		        $model20->created_at= new \yii\db\Expression('NOW()');
		        $model20->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model20->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model21 = new OfflineClass();
		        $model21->tt_id=$model->tt_id;
		        $model21->ot_day=3;
		        $model21->ot_subject_id=$_POST['OfflineClass']['ot_subject_id21'];
		        $model21->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id21'];
		        $model21->created_by = Yii::$app->getid->getId();
		        $model21->created_at= new \yii\db\Expression('NOW()');
		        $model21->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model21->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model22 = new OfflineClass();
		        $model22->tt_id=$model->tt_id;
		        $model22->ot_day=4;
		        $model22->ot_subject_id=$_POST['OfflineClass']['ot_subject_id22'];
		        $model22->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id22'];
		        $model22->created_by = Yii::$app->getid->getId();
		        $model22->created_at= new \yii\db\Expression('NOW()');
		        $model22->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model22->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model23 = new OfflineClass();
		        $model23->tt_id=$model->tt_id;
		        $model23->ot_day=5;
		        $model23->ot_subject_id=$_POST['OfflineClass']['ot_subject_id23'];
		        $model23->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id23'];
		        $model23->created_by = Yii::$app->getid->getId();
		        $model23->created_at= new \yii\db\Expression('NOW()');
		        $model23->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model23->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model24 = new OfflineClass();
		        $model24->tt_id=$model->tt_id;
		        $model24->ot_day=6;
		        $model24->ot_subject_id=$_POST['OfflineClass']['ot_subject_id24'];
		        $model24->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id24'];
		        $model24->created_by = Yii::$app->getid->getId();
		        $model24->created_at= new \yii\db\Expression('NOW()');
		        $model24->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model24->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        #$$#
		        $model25 = new OfflineClass();
		        $model25->tt_id=$model->tt_id;
		        $model25->ot_day=1;
		        $model25->ot_subject_id=$_POST['OfflineClass']['ot_subject_id25'];
		        $model25->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id25'];
		        $model25->created_by = Yii::$app->getid->getId();
		        $model25->created_at= new \yii\db\Expression('NOW()');
		        $model25->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model25->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model26 = new OfflineClass();
		        $model26->tt_id=$model->tt_id;
		        $model26->ot_day=2;
		        $model26->ot_subject_id=$_POST['OfflineClass']['ot_subject_id26'];
		        $model26->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id26'];
		        $model26->created_by = Yii::$app->getid->getId();
		        $model26->created_at= new \yii\db\Expression('NOW()');
		        $model26->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model26->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model27 = new OfflineClass();
		        $model27->tt_id=$model->tt_id;
		        $model27->ot_day=3;
		        $model27->ot_subject_id=$_POST['OfflineClass']['ot_subject_id27'];
		        $model27->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id27'];
		        $model27->created_by = Yii::$app->getid->getId();
		        $model27->created_at= new \yii\db\Expression('NOW()');
		        $model27->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model27->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model28 = new OfflineClass();
		        $model28->tt_id=$model->tt_id;
		        $model28->ot_day=4;
		        $model28->ot_subject_id=$_POST['OfflineClass']['ot_subject_id28'];
		        $model28->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id28'];
		        $model28->created_by = Yii::$app->getid->getId();
		        $model28->created_at= new \yii\db\Expression('NOW()');
		        $model28->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model28->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model29 = new OfflineClass();
		        $model29->tt_id=$model->tt_id;
		        $model29->ot_day=5;
		        $model29->ot_subject_id=$_POST['OfflineClass']['ot_subject_id29'];
		        $model29->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id29'];
		        $model29->created_by = Yii::$app->getid->getId();
		        $model29->created_at= new \yii\db\Expression('NOW()');
		        $model29->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model29->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model30 = new OfflineClass();
		        $model30->tt_id=$model->tt_id;
		        $model30->ot_day=6;
		        $model30->ot_subject_id=$_POST['OfflineClass']['ot_subject_id30'];
		        $model30->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id30'];
		        $model30->created_by = Yii::$app->getid->getId();
		        $model30->created_at= new \yii\db\Expression('NOW()');
		        $model30->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model30->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        ###&&&###
		        $model31 = new OfflineClass();
		        $model31->tt_id=$model->tt_id;
		        $model31->ot_day=1;
		        $model31->ot_subject_id=$_POST['OfflineClass']['ot_subject_id31'];
		        $model31->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id31'];
		        $model31->created_by = Yii::$app->getid->getId();
		        $model31->created_at= new \yii\db\Expression('NOW()');
		        $model31->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model31->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model32 = new OfflineClass();
		        $model32->tt_id=$model->tt_id;
		        $model32->ot_day=2;
		        $model32->ot_subject_id=$_POST['OfflineClass']['ot_subject_id32'];
		        $model32->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id32'];
		        $model32->created_by = Yii::$app->getid->getId();
		        $model32->created_at= new \yii\db\Expression('NOW()');
		        $model32->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model32->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model33 = new OfflineClass();
		        $model33->tt_id=$model->tt_id;
		        $model33->ot_day=3;
		        $model33->ot_subject_id=$_POST['OfflineClass']['ot_subject_id33'];
		        $model33->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id33'];
		        $model33->created_by = Yii::$app->getid->getId();
		        $model33->created_at= new \yii\db\Expression('NOW()');
		        $model33->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model33->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model34 = new OfflineClass();
		        $model34->tt_id=$model->tt_id;
		        $model34->ot_day=4;
		        $model34->ot_subject_id=$_POST['OfflineClass']['ot_subject_id34'];
		        $model34->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id34'];
		        $model34->created_by = Yii::$app->getid->getId();
		        $model34->created_at= new \yii\db\Expression('NOW()');
		        $model34->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model34->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model35 = new OfflineClass();
		        $model35->tt_id=$model->tt_id;
		        $model35->ot_day=5;
		        $model35->ot_subject_id=$_POST['OfflineClass']['ot_subject_id35'];
		        $model35->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id35'];
		        $model35->created_by = Yii::$app->getid->getId();
		        $model35->created_at= new \yii\db\Expression('NOW()');
		        $model35->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model35->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model36 = new OfflineClass();
		        $model36->tt_id=$model->tt_id;
		        $model36->ot_day=6;
		        $model36->ot_subject_id=$_POST['OfflineClass']['ot_subject_id36'];
		        $model36->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id36'];
		        $model36->created_by = Yii::$app->getid->getId();
		        $model36->created_at= new \yii\db\Expression('NOW()');
		        $model36->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model36->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        #@#
		        $model37 = new OfflineClass();
		        $model37->tt_id=$model->tt_id;
		        $model37->ot_day=1;
		        $model37->ot_subject_id=$_POST['OfflineClass']['ot_subject_id37'];
		        $model37->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id37'];
		        $model37->created_by = Yii::$app->getid->getId();
		        $model37->created_at= new \yii\db\Expression('NOW()');
		        $model37->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model37->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model38 = new OfflineClass();
		        $model38->tt_id=$model->tt_id;
		        $model38->ot_day=2;
		        $model38->ot_subject_id=$_POST['OfflineClass']['ot_subject_id38'];
		        $model38->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id38'];
		        $model38->created_by = Yii::$app->getid->getId();
		        $model38->created_at= new \yii\db\Expression('NOW()');
		        $model38->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model38->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model39 = new OfflineClass();
		        $model39->tt_id=$model->tt_id;
		        $model39->ot_day=3;
		        $model39->ot_subject_id=$_POST['OfflineClass']['ot_subject_id39'];
		        $model39->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id39'];
		        $model39->created_by = Yii::$app->getid->getId();
		        $model39->created_at= new \yii\db\Expression('NOW()');
		        $model39->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model39->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model40 = new OfflineClass();
		        $model40->tt_id=$model->tt_id;
		        $model40->ot_day=4;
		        $model40->ot_subject_id=$_POST['OfflineClass']['ot_subject_id40'];
		        $model40->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id40'];
		        $model40->created_by = Yii::$app->getid->getId();
		        $model40->created_at= new \yii\db\Expression('NOW()');
		        $model40->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model40->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model41 = new OfflineClass();
		        $model41->tt_id=$model->tt_id;
		        $model41->ot_day=5;
		        $model41->ot_subject_id=$_POST['OfflineClass']['ot_subject_id41'];
		        $model41->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id41'];
		        $model41->created_by = Yii::$app->getid->getId();
		        $model41->created_at= new \yii\db\Expression('NOW()');
		        $model41->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model41->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model42 = new OfflineClass();
		        $model42->tt_id=$model->tt_id;
		        $model42->ot_day=6;
		        $model42->ot_subject_id=$_POST['OfflineClass']['ot_subject_id42'];
		        $model42->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id42'];
		        $model42->created_by = Yii::$app->getid->getId();
		        $model42->created_at= new \yii\db\Expression('NOW()');
		        $model42->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model42->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        #***#
		        
		        $model43 = new OfflineClass();
		        $model43->tt_id=$model->tt_id;
		        $model43->ot_day=1;
		        $model43->ot_subject_id=$_POST['OfflineClass']['ot_subject_id43'];
		        $model43->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id43'];
		        $model43->created_by = Yii::$app->getid->getId();
		        $model43->created_at= new \yii\db\Expression('NOW()');
		        $model43->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model43->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model44 = new OfflineClass();
		        $model44->tt_id=$model->tt_id;
		        $model44->ot_day=2;
		        $model44->ot_subject_id=$_POST['OfflineClass']['ot_subject_id44'];
		        $model44->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id44'];
		        $model44->created_by = Yii::$app->getid->getId();
		        $model44->created_at= new \yii\db\Expression('NOW()');
		        $model44->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model44->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model45 = new OfflineClass();
		        $model45->tt_id=$model->tt_id;
		        $model45->ot_day=3;
		        $model45->ot_subject_id=$_POST['OfflineClass']['ot_subject_id45'];
		        $model45->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id45'];
		        $model45->created_by = Yii::$app->getid->getId();
		        $model45->created_at= new \yii\db\Expression('NOW()');
		        $model45->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model45->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model46 = new OfflineClass();
		        $model46->tt_id=$model->tt_id;
		        $model46->ot_day=4;
		        $model46->ot_subject_id=$_POST['OfflineClass']['ot_subject_id46'];
		        $model46->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id46'];
		        $model46->created_by = Yii::$app->getid->getId();
		        $model46->created_at= new \yii\db\Expression('NOW()');
		        $model46->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model46->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model47 = new OfflineClass();
		        $model47->tt_id=$model->tt_id;
		        $model47->ot_day=5;
		        $model47->ot_subject_id=$_POST['OfflineClass']['ot_subject_id47'];
		        $model47->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id47'];
		        $model47->created_by = Yii::$app->getid->getId();
		        $model47->created_at= new \yii\db\Expression('NOW()');
		        $model47->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model47->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model48 = new OfflineClass();
		        $model48->tt_id=$model->tt_id;
		        $model48->ot_day=6;
		        $model48->ot_subject_id=$_POST['OfflineClass']['ot_subject_id48'];
		        $model48->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id48'];
		        $model48->created_by = Yii::$app->getid->getId();
		        $model48->created_at= new \yii\db\Expression('NOW()');
		        $model48->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model48->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		         if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save() AND $model19->save() AND $model20->save() AND $model21->save() AND $model22->save() AND $model23->save() AND $model24->save() AND $model25->save() AND $model26->save() AND $model27->save() AND $model28->save() AND $model29->save() AND $model30->save() AND $model31->save() AND $model32->save() AND $model33->save() AND $model34->save() AND $model35->save() AND $model36->save() AND $model37->save() AND $model38->save() AND $model39->save() AND $model40->save() AND $model41->save() AND $model42->save() AND $model43->save() AND $model44->save() AND $model45->save() AND $model46->save() AND $model47->save() AND $model48->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['manage','id'=>$_POST['OfflineClass']['bl_no']]);

           }   
		    }
		    if($_POST['OfflineClass']['cl_no']==9)
		    {
		     $model1 = new OfflineClass();
		        $model1->tt_id=$model->tt_id;
		        $model1->ot_day=1;
		        $model1->ot_subject_id=$_POST['OfflineClass']['ot_subject_id1'];
		        $model1->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id1'];
		        $model1->created_by = Yii::$app->getid->getId();
		        $model1->created_at= new \yii\db\Expression('NOW()');
		        $model1->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model1->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model2 = new OfflineClass();
		        $model2->tt_id=$model->tt_id;
		        $model2->ot_day=2;
		        $model2->ot_subject_id=$_POST['OfflineClass']['ot_subject_id2'];
		        $model2->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id2'];
		        $model2->created_by = Yii::$app->getid->getId();
		        $model2->created_at= new \yii\db\Expression('NOW()');
		        $model2->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model2->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model3 = new OfflineClass();
		        $model3->tt_id=$model->tt_id;
		        $model3->ot_day=3;
		        $model3->ot_subject_id=$_POST['OfflineClass']['ot_subject_id3'];
		        $model3->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id3'];
		        $model3->created_by = Yii::$app->getid->getId();
		        $model3->created_at= new \yii\db\Expression('NOW()');
		        $model3->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model3->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model4 = new OfflineClass();
		        $model4->tt_id=$model->tt_id;
		        $model4->ot_day=4;
		        $model4->ot_subject_id=$_POST['OfflineClass']['ot_subject_id4'];
		        $model4->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id4'];
		        $model4->created_by = Yii::$app->getid->getId();
		        $model4->created_at= new \yii\db\Expression('NOW()');
		        $model4->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model4->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model5 = new OfflineClass();
		        $model5->tt_id=$model->tt_id;
		        $model5->ot_day=5;
		        $model5->ot_subject_id=$_POST['OfflineClass']['ot_subject_id5'];
		        $model5->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id5'];
		        $model5->created_by = Yii::$app->getid->getId();
		        $model5->created_at= new \yii\db\Expression('NOW()');
		        $model5->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model5->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model6 = new OfflineClass();
		        $model6->tt_id=$model->tt_id;
		        $model6->ot_day=6;
		        $model6->ot_subject_id=$_POST['OfflineClass']['ot_subject_id6'];
		        $model6->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id6'];
		        $model6->created_by = Yii::$app->getid->getId();
		        $model6->created_at= new \yii\db\Expression('NOW()');
		        $model6->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model6->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        ###
		        
		        $model7 = new OfflineClass();
		        $model7->tt_id=$model->tt_id;
		        $model7->ot_day=1;
		        $model7->ot_subject_id=$_POST['OfflineClass']['ot_subject_id7'];
		        $model7->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id7'];
		        $model7->created_by = Yii::$app->getid->getId();
		        $model7->created_at= new \yii\db\Expression('NOW()');
		        $model7->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model7->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model8 = new OfflineClass();
		        $model8->tt_id=$model->tt_id;
		        $model8->ot_day=2;
		        $model8->ot_subject_id=$_POST['OfflineClass']['ot_subject_id8'];
		        $model8->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id8'];
		        $model8->created_by = Yii::$app->getid->getId();
		        $model8->created_at= new \yii\db\Expression('NOW()');
		        $model8->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model8->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model9 = new OfflineClass();
		        $model9->tt_id=$model->tt_id;
		        $model9->ot_day=3;
		        $model9->ot_subject_id=$_POST['OfflineClass']['ot_subject_id9'];
		        $model9->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id9'];
		        $model9->created_by = Yii::$app->getid->getId();
		        $model9->created_at= new \yii\db\Expression('NOW()');
		        $model9->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model9->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model10 = new OfflineClass();
		        $model10->tt_id=$model->tt_id;
		        $model10->ot_day=4;
		        $model10->ot_subject_id=$_POST['OfflineClass']['ot_subject_id10'];
		        $model10->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id10'];
		        $model10->created_by = Yii::$app->getid->getId();
		        $model10->created_at= new \yii\db\Expression('NOW()');
		        $model10->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model10->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model11 = new OfflineClass();
		        $model11->tt_id=$model->tt_id;
		        $model11->ot_day=5;
		        $model11->ot_subject_id=$_POST['OfflineClass']['ot_subject_id11'];
		        $model11->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id11'];
		        $model11->created_by = Yii::$app->getid->getId();
		        $model11->created_at= new \yii\db\Expression('NOW()');
		        $model11->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model11->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model12 = new OfflineClass();
		        $model12->tt_id=$model->tt_id;
		        $model12->ot_day=6;
		        $model12->ot_subject_id=$_POST['OfflineClass']['ot_subject_id12'];
		        $model12->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id12'];
		        $model12->created_by = Yii::$app->getid->getId();
		        $model12->created_at= new \yii\db\Expression('NOW()');
		        $model12->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model12->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        #*#
		        $model13 = new OfflineClass();
		        $model13->tt_id=$model->tt_id;
		        $model13->ot_day=1;
		        $model13->ot_subject_id=$_POST['OfflineClass']['ot_subject_id13'];
		        $model13->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id13'];
		        $model13->created_by = Yii::$app->getid->getId();
		        $model13->created_at= new \yii\db\Expression('NOW()');
		        $model13->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model13->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model14 = new OfflineClass();
		        $model14->tt_id=$model->tt_id;
		        $model14->ot_day=2;
		        $model14->ot_subject_id=$_POST['OfflineClass']['ot_subject_id14'];
		        $model14->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id14'];
		        $model14->created_by = Yii::$app->getid->getId();
		        $model14->created_at= new \yii\db\Expression('NOW()');
		        $model14->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model14->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model15 = new OfflineClass();
		        $model15->tt_id=$model->tt_id;
		        $model15->ot_day=3;
		        $model15->ot_subject_id=$_POST['OfflineClass']['ot_subject_id15'];
		        $model15->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id15'];
		        $model15->created_by = Yii::$app->getid->getId();
		        $model15->created_at= new \yii\db\Expression('NOW()');
		        $model15->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model15->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model16 = new OfflineClass();
		        $model16->tt_id=$model->tt_id;
		        $model16->ot_day=4;
		        $model16->ot_subject_id=$_POST['OfflineClass']['ot_subject_id16'];
		        $model16->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id16'];
		        $model16->created_by = Yii::$app->getid->getId();
		        $model16->created_at= new \yii\db\Expression('NOW()');
		        $model16->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model16->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model17 = new OfflineClass();
		        $model17->tt_id=$model->tt_id;
		        $model17->ot_day=5;
		        $model17->ot_subject_id=$_POST['OfflineClass']['ot_subject_id17'];
		        $model17->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id17'];
		        $model17->created_by = Yii::$app->getid->getId();
		        $model17->created_at= new \yii\db\Expression('NOW()');
		        $model17->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model17->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model18 = new OfflineClass();
		        $model18->tt_id=$model->tt_id;
		        $model18->ot_day=6;
		        $model18->ot_subject_id=$_POST['OfflineClass']['ot_subject_id18'];
		        $model18->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id18'];
		        $model18->created_by = Yii::$app->getid->getId();
		        $model18->created_at= new \yii\db\Expression('NOW()');
		        $model18->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model18->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        ##############
		        
		        $model19 = new OfflineClass();
		        $model19->tt_id=$model->tt_id;
		        $model19->ot_day=1;
		        $model19->ot_subject_id=$_POST['OfflineClass']['ot_subject_id19'];
		        $model19->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id19'];
		        $model19->created_by = Yii::$app->getid->getId();
		        $model19->created_at= new \yii\db\Expression('NOW()');
		        $model19->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model19->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model20 = new OfflineClass();
		        $model20->tt_id=$model->tt_id;
		        $model20->ot_day=2;
		        $model20->ot_subject_id=$_POST['OfflineClass']['ot_subject_id20'];
		        $model20->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id20'];
		        $model20->created_by = Yii::$app->getid->getId();
		        $model20->created_at= new \yii\db\Expression('NOW()');
		        $model20->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model20->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model21 = new OfflineClass();
		        $model21->tt_id=$model->tt_id;
		        $model21->ot_day=3;
		        $model21->ot_subject_id=$_POST['OfflineClass']['ot_subject_id21'];
		        $model21->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id21'];
		        $model21->created_by = Yii::$app->getid->getId();
		        $model21->created_at= new \yii\db\Expression('NOW()');
		        $model21->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model21->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model22 = new OfflineClass();
		        $model22->tt_id=$model->tt_id;
		        $model22->ot_day=4;
		        $model22->ot_subject_id=$_POST['OfflineClass']['ot_subject_id22'];
		        $model22->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id22'];
		        $model22->created_by = Yii::$app->getid->getId();
		        $model22->created_at= new \yii\db\Expression('NOW()');
		        $model22->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model22->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model23 = new OfflineClass();
		        $model23->tt_id=$model->tt_id;
		        $model23->ot_day=5;
		        $model23->ot_subject_id=$_POST['OfflineClass']['ot_subject_id23'];
		        $model23->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id23'];
		        $model23->created_by = Yii::$app->getid->getId();
		        $model23->created_at= new \yii\db\Expression('NOW()');
		        $model23->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model23->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model24 = new OfflineClass();
		        $model24->tt_id=$model->tt_id;
		        $model24->ot_day=6;
		        $model24->ot_subject_id=$_POST['OfflineClass']['ot_subject_id24'];
		        $model24->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id24'];
		        $model24->created_by = Yii::$app->getid->getId();
		        $model24->created_at= new \yii\db\Expression('NOW()');
		        $model24->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model24->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        #$$#
		        $model25 = new OfflineClass();
		        $model25->tt_id=$model->tt_id;
		        $model25->ot_day=1;
		        $model25->ot_subject_id=$_POST['OfflineClass']['ot_subject_id25'];
		        $model25->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id25'];
		        $model25->created_by = Yii::$app->getid->getId();
		        $model25->created_at= new \yii\db\Expression('NOW()');
		        $model25->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model25->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model26 = new OfflineClass();
		        $model26->tt_id=$model->tt_id;
		        $model26->ot_day=2;
		        $model26->ot_subject_id=$_POST['OfflineClass']['ot_subject_id26'];
		        $model26->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id26'];
		        $model26->created_by = Yii::$app->getid->getId();
		        $model26->created_at= new \yii\db\Expression('NOW()');
		        $model26->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model26->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model27 = new OfflineClass();
		        $model27->tt_id=$model->tt_id;
		        $model27->ot_day=3;
		        $model27->ot_subject_id=$_POST['OfflineClass']['ot_subject_id27'];
		        $model27->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id27'];
		        $model27->created_by = Yii::$app->getid->getId();
		        $model27->created_at= new \yii\db\Expression('NOW()');
		        $model27->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model27->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model28 = new OfflineClass();
		        $model28->tt_id=$model->tt_id;
		        $model28->ot_day=4;
		        $model28->ot_subject_id=$_POST['OfflineClass']['ot_subject_id28'];
		        $model28->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id28'];
		        $model28->created_by = Yii::$app->getid->getId();
		        $model28->created_at= new \yii\db\Expression('NOW()');
		        $model28->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model28->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model29 = new OfflineClass();
		        $model29->tt_id=$model->tt_id;
		        $model29->ot_day=5;
		        $model29->ot_subject_id=$_POST['OfflineClass']['ot_subject_id29'];
		        $model29->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id29'];
		        $model29->created_by = Yii::$app->getid->getId();
		        $model29->created_at= new \yii\db\Expression('NOW()');
		        $model29->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model29->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model30 = new OfflineClass();
		        $model30->tt_id=$model->tt_id;
		        $model30->ot_day=6;
		        $model30->ot_subject_id=$_POST['OfflineClass']['ot_subject_id30'];
		        $model30->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id30'];
		        $model30->created_by = Yii::$app->getid->getId();
		        $model30->created_at= new \yii\db\Expression('NOW()');
		        $model30->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model30->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        ###&&&###
		        $model31 = new OfflineClass();
		        $model31->tt_id=$model->tt_id;
		        $model31->ot_day=1;
		        $model31->ot_subject_id=$_POST['OfflineClass']['ot_subject_id31'];
		        $model31->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id31'];
		        $model31->created_by = Yii::$app->getid->getId();
		        $model31->created_at= new \yii\db\Expression('NOW()');
		        $model31->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model31->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model32 = new OfflineClass();
		        $model32->tt_id=$model->tt_id;
		        $model32->ot_day=2;
		        $model32->ot_subject_id=$_POST['OfflineClass']['ot_subject_id32'];
		        $model32->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id32'];
		        $model32->created_by = Yii::$app->getid->getId();
		        $model32->created_at= new \yii\db\Expression('NOW()');
		        $model32->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model32->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model33 = new OfflineClass();
		        $model33->tt_id=$model->tt_id;
		        $model33->ot_day=3;
		        $model33->ot_subject_id=$_POST['OfflineClass']['ot_subject_id33'];
		        $model33->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id33'];
		        $model33->created_by = Yii::$app->getid->getId();
		        $model33->created_at= new \yii\db\Expression('NOW()');
		        $model33->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model33->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model34 = new OfflineClass();
		        $model34->tt_id=$model->tt_id;
		        $model34->ot_day=4;
		        $model34->ot_subject_id=$_POST['OfflineClass']['ot_subject_id34'];
		        $model34->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id34'];
		        $model34->created_by = Yii::$app->getid->getId();
		        $model34->created_at= new \yii\db\Expression('NOW()');
		        $model34->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model34->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model35 = new OfflineClass();
		        $model35->tt_id=$model->tt_id;
		        $model35->ot_day=5;
		        $model35->ot_subject_id=$_POST['OfflineClass']['ot_subject_id35'];
		        $model35->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id35'];
		        $model35->created_by = Yii::$app->getid->getId();
		        $model35->created_at= new \yii\db\Expression('NOW()');
		        $model35->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model35->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model36 = new OfflineClass();
		        $model36->tt_id=$model->tt_id;
		        $model36->ot_day=6;
		        $model36->ot_subject_id=$_POST['OfflineClass']['ot_subject_id36'];
		        $model36->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id36'];
		        $model36->created_by = Yii::$app->getid->getId();
		        $model36->created_at= new \yii\db\Expression('NOW()');
		        $model36->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model36->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        #@#
		        $model37 = new OfflineClass();
		        $model37->tt_id=$model->tt_id;
		        $model37->ot_day=1;
		        $model37->ot_subject_id=$_POST['OfflineClass']['ot_subject_id37'];
		        $model37->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id37'];
		        $model37->created_by = Yii::$app->getid->getId();
		        $model37->created_at= new \yii\db\Expression('NOW()');
		        $model37->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model37->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model38 = new OfflineClass();
		        $model38->tt_id=$model->tt_id;
		        $model38->ot_day=2;
		        $model38->ot_subject_id=$_POST['OfflineClass']['ot_subject_id38'];
		        $model38->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id38'];
		        $model38->created_by = Yii::$app->getid->getId();
		        $model38->created_at= new \yii\db\Expression('NOW()');
		        $model38->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model38->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model39 = new OfflineClass();
		        $model39->tt_id=$model->tt_id;
		        $model39->ot_day=3;
		        $model39->ot_subject_id=$_POST['OfflineClass']['ot_subject_id39'];
		        $model39->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id39'];
		        $model39->created_by = Yii::$app->getid->getId();
		        $model39->created_at= new \yii\db\Expression('NOW()');
		        $model39->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model39->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model40 = new OfflineClass();
		        $model40->tt_id=$model->tt_id;
		        $model40->ot_day=4;
		        $model40->ot_subject_id=$_POST['OfflineClass']['ot_subject_id40'];
		        $model40->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id40'];
		        $model40->created_by = Yii::$app->getid->getId();
		        $model40->created_at= new \yii\db\Expression('NOW()');
		        $model40->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model40->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model41 = new OfflineClass();
		        $model41->tt_id=$model->tt_id;
		        $model41->ot_day=5;
		        $model41->ot_subject_id=$_POST['OfflineClass']['ot_subject_id41'];
		        $model41->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id41'];
		        $model41->created_by = Yii::$app->getid->getId();
		        $model41->created_at= new \yii\db\Expression('NOW()');
		        $model41->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model41->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model42 = new OfflineClass();
		        $model42->tt_id=$model->tt_id;
		        $model42->ot_day=6;
		        $model42->ot_subject_id=$_POST['OfflineClass']['ot_subject_id42'];
		        $model42->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id42'];
		        $model42->created_by = Yii::$app->getid->getId();
		        $model42->created_at= new \yii\db\Expression('NOW()');
		        $model42->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model42->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        #***#
		        
		        $model43 = new OfflineClass();
		        $model43->tt_id=$model->tt_id;
		        $model43->ot_day=1;
		        $model43->ot_subject_id=$_POST['OfflineClass']['ot_subject_id43'];
		        $model43->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id43'];
		        $model43->created_by = Yii::$app->getid->getId();
		        $model43->created_at= new \yii\db\Expression('NOW()');
		        $model43->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model43->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model44 = new OfflineClass();
		        $model44->tt_id=$model->tt_id;
		        $model44->ot_day=2;
		        $model44->ot_subject_id=$_POST['OfflineClass']['ot_subject_id44'];
		        $model44->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id44'];
		        $model44->created_by = Yii::$app->getid->getId();
		        $model44->created_at= new \yii\db\Expression('NOW()');
		        $model44->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model44->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model45 = new OfflineClass();
		        $model45->tt_id=$model->tt_id;
		        $model45->ot_day=3;
		        $model45->ot_subject_id=$_POST['OfflineClass']['ot_subject_id45'];
		        $model45->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id45'];
		        $model45->created_by = Yii::$app->getid->getId();
		        $model45->created_at= new \yii\db\Expression('NOW()');
		        $model45->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model45->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model46 = new OfflineClass();
		        $model46->tt_id=$model->tt_id;
		        $model46->ot_day=4;
		        $model46->ot_subject_id=$_POST['OfflineClass']['ot_subject_id46'];
		        $model46->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id46'];
		        $model46->created_by = Yii::$app->getid->getId();
		        $model46->created_at= new \yii\db\Expression('NOW()');
		        $model46->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model46->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model47 = new OfflineClass();
		        $model47->tt_id=$model->tt_id;
		        $model47->ot_day=5;
		        $model47->ot_subject_id=$_POST['OfflineClass']['ot_subject_id47'];
		        $model47->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id47'];
		        $model47->created_by = Yii::$app->getid->getId();
		        $model47->created_at= new \yii\db\Expression('NOW()');
		        $model47->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model47->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model48 = new OfflineClass();
		        $model48->tt_id=$model->tt_id;
		        $model48->ot_day=6;
		        $model48->ot_subject_id=$_POST['OfflineClass']['ot_subject_id48'];
		        $model48->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id48'];
		        $model48->created_by = Yii::$app->getid->getId();
		        $model48->created_at= new \yii\db\Expression('NOW()');
		        $model48->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model48->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        ##
		        
		        $model49 = new OfflineClass();
		        $model49->tt_id=$model->tt_id;
		        $model49->ot_day=1;
		        $model49->ot_subject_id=$_POST['OfflineClass']['ot_subject_id49'];
		        $model49->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id49'];
		        $model49->created_by = Yii::$app->getid->getId();
		        $model49->created_at= new \yii\db\Expression('NOW()');
		        $model49->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model49->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        $model50 = new OfflineClass();
		        $model50->tt_id=$model->tt_id;
		        $model50->ot_day=2;
		        $model50->ot_subject_id=$_POST['OfflineClass']['ot_subject_id50'];
		        $model50->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id50'];
		        $model50->created_by = Yii::$app->getid->getId();
		        $model50->created_at= new \yii\db\Expression('NOW()');
		        $model50->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model50->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        $model51 = new OfflineClass();
		        $model51->tt_id=$model->tt_id;
		        $model51->ot_day=3;
		        $model51->ot_subject_id=$_POST['OfflineClass']['ot_subject_id51'];
		        $model51->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id51'];
		        $model51->created_by = Yii::$app->getid->getId();
		        $model51->created_at= new \yii\db\Expression('NOW()');
		        $model51->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model51->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        $model52 = new OfflineClass();
		        $model52->tt_id=$model->tt_id;
		        $model52->ot_day=4;
		        $model52->ot_subject_id=$_POST['OfflineClass']['ot_subject_id52'];
		        $model52->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id52'];
		        $model52->created_by = Yii::$app->getid->getId();
		        $model52->created_at= new \yii\db\Expression('NOW()');
		        $model52->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model52->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        $model53 = new OfflineClass();
		        $model53->tt_id=$model->tt_id;
		        $model53->ot_day=5;
		        $model53->ot_subject_id=$_POST['OfflineClass']['ot_subject_id53'];
		        $model53->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id53'];
		        $model53->created_by = Yii::$app->getid->getId();
		        $model53->created_at= new \yii\db\Expression('NOW()');
		        $model53->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model53->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        $model54 = new OfflineClass();
		        $model54->tt_id=$model->tt_id;
		        $model54->ot_day=6;
		        $model54->ot_subject_id=$_POST['OfflineClass']['ot_subject_id54'];
		        $model54->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id54'];
		        $model54->created_by = Yii::$app->getid->getId();
		        $model54->created_at= new \yii\db\Expression('NOW()');
		        $model54->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model54->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		         if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save() AND $model19->save() AND $model20->save() AND $model21->save() AND $model22->save() AND $model23->save() AND $model24->save() AND $model25->save() AND $model26->save() AND $model27->save() AND $model28->save() AND $model29->save() AND $model30->save() AND $model31->save() AND $model32->save() AND $model33->save() AND $model34->save() AND $model35->save() AND $model36->save() AND $model37->save() AND $model38->save() AND $model39->save() AND $model40->save() AND $model41->save() AND $model42->save() AND $model43->save() AND $model44->save() AND $model45->save() AND $model46->save() AND $model47->save() AND $model48->save() AND $model49->save() AND $model50->save() AND $model51->save() AND $model52->save() AND $model53->save() AND $model54->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['manage','id'=>$_POST['OfflineClass']['bl_no']]);

           }    
		    }
		    if($_POST['OfflineClass']['cl_no']==10)
		    {
		     $model1 = new OfflineClass();
		        $model1->tt_id=$model->tt_id;
		        $model1->ot_day=1;
		        $model1->ot_subject_id=$_POST['OfflineClass']['ot_subject_id1'];
		        $model1->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id1'];
		        $model1->created_by = Yii::$app->getid->getId();
		        $model1->created_at= new \yii\db\Expression('NOW()');
		        $model1->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model1->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model2 = new OfflineClass();
		        $model2->tt_id=$model->tt_id;
		        $model2->ot_day=2;
		        $model2->ot_subject_id=$_POST['OfflineClass']['ot_subject_id2'];
		        $model2->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id2'];
		        $model2->created_by = Yii::$app->getid->getId();
		        $model2->created_at= new \yii\db\Expression('NOW()');
		        $model2->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model2->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model3 = new OfflineClass();
		        $model3->tt_id=$model->tt_id;
		        $model3->ot_day=3;
		        $model3->ot_subject_id=$_POST['OfflineClass']['ot_subject_id3'];
		        $model3->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id3'];
		        $model3->created_by = Yii::$app->getid->getId();
		        $model3->created_at= new \yii\db\Expression('NOW()');
		        $model3->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model3->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model4 = new OfflineClass();
		        $model4->tt_id=$model->tt_id;
		        $model4->ot_day=4;
		        $model4->ot_subject_id=$_POST['OfflineClass']['ot_subject_id4'];
		        $model4->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id4'];
		        $model4->created_by = Yii::$app->getid->getId();
		        $model4->created_at= new \yii\db\Expression('NOW()');
		        $model4->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model4->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model5 = new OfflineClass();
		        $model5->tt_id=$model->tt_id;
		        $model5->ot_day=5;
		        $model5->ot_subject_id=$_POST['OfflineClass']['ot_subject_id5'];
		        $model5->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id5'];
		        $model5->created_by = Yii::$app->getid->getId();
		        $model5->created_at= new \yii\db\Expression('NOW()');
		        $model5->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model5->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        $model6 = new OfflineClass();
		        $model6->tt_id=$model->tt_id;
		        $model6->ot_day=6;
		        $model6->ot_subject_id=$_POST['OfflineClass']['ot_subject_id6'];
		        $model6->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id6'];
		        $model6->created_by = Yii::$app->getid->getId();
		        $model6->created_at= new \yii\db\Expression('NOW()');
		        $model6->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from1']));
		        $model6->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to1']));
		        
		        ###
		        
		        $model7 = new OfflineClass();
		        $model7->tt_id=$model->tt_id;
		        $model7->ot_day=1;
		        $model7->ot_subject_id=$_POST['OfflineClass']['ot_subject_id7'];
		        $model7->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id7'];
		        $model7->created_by = Yii::$app->getid->getId();
		        $model7->created_at= new \yii\db\Expression('NOW()');
		        $model7->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model7->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model8 = new OfflineClass();
		        $model8->tt_id=$model->tt_id;
		        $model8->ot_day=2;
		        $model8->ot_subject_id=$_POST['OfflineClass']['ot_subject_id8'];
		        $model8->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id8'];
		        $model8->created_by = Yii::$app->getid->getId();
		        $model8->created_at= new \yii\db\Expression('NOW()');
		        $model8->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model8->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model9 = new OfflineClass();
		        $model9->tt_id=$model->tt_id;
		        $model9->ot_day=3;
		        $model9->ot_subject_id=$_POST['OfflineClass']['ot_subject_id9'];
		        $model9->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id9'];
		        $model9->created_by = Yii::$app->getid->getId();
		        $model9->created_at= new \yii\db\Expression('NOW()');
		        $model9->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model9->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model10 = new OfflineClass();
		        $model10->tt_id=$model->tt_id;
		        $model10->ot_day=4;
		        $model10->ot_subject_id=$_POST['OfflineClass']['ot_subject_id10'];
		        $model10->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id10'];
		        $model10->created_by = Yii::$app->getid->getId();
		        $model10->created_at= new \yii\db\Expression('NOW()');
		        $model10->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model10->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model11 = new OfflineClass();
		        $model11->tt_id=$model->tt_id;
		        $model11->ot_day=5;
		        $model11->ot_subject_id=$_POST['OfflineClass']['ot_subject_id11'];
		        $model11->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id11'];
		        $model11->created_by = Yii::$app->getid->getId();
		        $model11->created_at= new \yii\db\Expression('NOW()');
		        $model11->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model11->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        $model12 = new OfflineClass();
		        $model12->tt_id=$model->tt_id;
		        $model12->ot_day=6;
		        $model12->ot_subject_id=$_POST['OfflineClass']['ot_subject_id12'];
		        $model12->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id12'];
		        $model12->created_by = Yii::$app->getid->getId();
		        $model12->created_at= new \yii\db\Expression('NOW()');
		        $model12->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from2']));
		        $model12->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to2']));
		        
		        #*#
		        $model13 = new OfflineClass();
		        $model13->tt_id=$model->tt_id;
		        $model13->ot_day=1;
		        $model13->ot_subject_id=$_POST['OfflineClass']['ot_subject_id13'];
		        $model13->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id13'];
		        $model13->created_by = Yii::$app->getid->getId();
		        $model13->created_at= new \yii\db\Expression('NOW()');
		        $model13->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model13->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model14 = new OfflineClass();
		        $model14->tt_id=$model->tt_id;
		        $model14->ot_day=2;
		        $model14->ot_subject_id=$_POST['OfflineClass']['ot_subject_id14'];
		        $model14->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id14'];
		        $model14->created_by = Yii::$app->getid->getId();
		        $model14->created_at= new \yii\db\Expression('NOW()');
		        $model14->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model14->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model15 = new OfflineClass();
		        $model15->tt_id=$model->tt_id;
		        $model15->ot_day=3;
		        $model15->ot_subject_id=$_POST['OfflineClass']['ot_subject_id15'];
		        $model15->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id15'];
		        $model15->created_by = Yii::$app->getid->getId();
		        $model15->created_at= new \yii\db\Expression('NOW()');
		        $model15->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model15->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model16 = new OfflineClass();
		        $model16->tt_id=$model->tt_id;
		        $model16->ot_day=4;
		        $model16->ot_subject_id=$_POST['OfflineClass']['ot_subject_id16'];
		        $model16->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id16'];
		        $model16->created_by = Yii::$app->getid->getId();
		        $model16->created_at= new \yii\db\Expression('NOW()');
		        $model16->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model16->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model17 = new OfflineClass();
		        $model17->tt_id=$model->tt_id;
		        $model17->ot_day=5;
		        $model17->ot_subject_id=$_POST['OfflineClass']['ot_subject_id17'];
		        $model17->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id17'];
		        $model17->created_by = Yii::$app->getid->getId();
		        $model17->created_at= new \yii\db\Expression('NOW()');
		        $model17->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model17->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        $model18 = new OfflineClass();
		        $model18->tt_id=$model->tt_id;
		        $model18->ot_day=6;
		        $model18->ot_subject_id=$_POST['OfflineClass']['ot_subject_id18'];
		        $model18->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id18'];
		        $model18->created_by = Yii::$app->getid->getId();
		        $model18->created_at= new \yii\db\Expression('NOW()');
		        $model18->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from3']));
		        $model18->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to3']));
		        
		        ##############
		        
		        $model19 = new OfflineClass();
		        $model19->tt_id=$model->tt_id;
		        $model19->ot_day=1;
		        $model19->ot_subject_id=$_POST['OfflineClass']['ot_subject_id19'];
		        $model19->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id19'];
		        $model19->created_by = Yii::$app->getid->getId();
		        $model19->created_at= new \yii\db\Expression('NOW()');
		        $model19->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model19->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model20 = new OfflineClass();
		        $model20->tt_id=$model->tt_id;
		        $model20->ot_day=2;
		        $model20->ot_subject_id=$_POST['OfflineClass']['ot_subject_id20'];
		        $model20->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id20'];
		        $model20->created_by = Yii::$app->getid->getId();
		        $model20->created_at= new \yii\db\Expression('NOW()');
		        $model20->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model20->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model21 = new OfflineClass();
		        $model21->tt_id=$model->tt_id;
		        $model21->ot_day=3;
		        $model21->ot_subject_id=$_POST['OfflineClass']['ot_subject_id21'];
		        $model21->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id21'];
		        $model21->created_by = Yii::$app->getid->getId();
		        $model21->created_at= new \yii\db\Expression('NOW()');
		        $model21->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model21->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model22 = new OfflineClass();
		        $model22->tt_id=$model->tt_id;
		        $model22->ot_day=4;
		        $model22->ot_subject_id=$_POST['OfflineClass']['ot_subject_id22'];
		        $model22->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id22'];
		        $model22->created_by = Yii::$app->getid->getId();
		        $model22->created_at= new \yii\db\Expression('NOW()');
		        $model22->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model22->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model23 = new OfflineClass();
		        $model23->tt_id=$model->tt_id;
		        $model23->ot_day=5;
		        $model23->ot_subject_id=$_POST['OfflineClass']['ot_subject_id23'];
		        $model23->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id23'];
		        $model23->created_by = Yii::$app->getid->getId();
		        $model23->created_at= new \yii\db\Expression('NOW()');
		        $model23->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model23->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        $model24 = new OfflineClass();
		        $model24->tt_id=$model->tt_id;
		        $model24->ot_day=6;
		        $model24->ot_subject_id=$_POST['OfflineClass']['ot_subject_id24'];
		        $model24->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id24'];
		        $model24->created_by = Yii::$app->getid->getId();
		        $model24->created_at= new \yii\db\Expression('NOW()');
		        $model24->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from4']));
		        $model24->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to4']));
		        
		        #$$#
		        $model25 = new OfflineClass();
		        $model25->tt_id=$model->tt_id;
		        $model25->ot_day=1;
		        $model25->ot_subject_id=$_POST['OfflineClass']['ot_subject_id25'];
		        $model25->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id25'];
		        $model25->created_by = Yii::$app->getid->getId();
		        $model25->created_at= new \yii\db\Expression('NOW()');
		        $model25->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model25->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model26 = new OfflineClass();
		        $model26->tt_id=$model->tt_id;
		        $model26->ot_day=2;
		        $model26->ot_subject_id=$_POST['OfflineClass']['ot_subject_id26'];
		        $model26->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id26'];
		        $model26->created_by = Yii::$app->getid->getId();
		        $model26->created_at= new \yii\db\Expression('NOW()');
		        $model26->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model26->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model27 = new OfflineClass();
		        $model27->tt_id=$model->tt_id;
		        $model27->ot_day=3;
		        $model27->ot_subject_id=$_POST['OfflineClass']['ot_subject_id27'];
		        $model27->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id27'];
		        $model27->created_by = Yii::$app->getid->getId();
		        $model27->created_at= new \yii\db\Expression('NOW()');
		        $model27->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model27->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model28 = new OfflineClass();
		        $model28->tt_id=$model->tt_id;
		        $model28->ot_day=4;
		        $model28->ot_subject_id=$_POST['OfflineClass']['ot_subject_id28'];
		        $model28->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id28'];
		        $model28->created_by = Yii::$app->getid->getId();
		        $model28->created_at= new \yii\db\Expression('NOW()');
		        $model28->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model28->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model29 = new OfflineClass();
		        $model29->tt_id=$model->tt_id;
		        $model29->ot_day=5;
		        $model29->ot_subject_id=$_POST['OfflineClass']['ot_subject_id29'];
		        $model29->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id29'];
		        $model29->created_by = Yii::$app->getid->getId();
		        $model29->created_at= new \yii\db\Expression('NOW()');
		        $model29->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model29->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        $model30 = new OfflineClass();
		        $model30->tt_id=$model->tt_id;
		        $model30->ot_day=6;
		        $model30->ot_subject_id=$_POST['OfflineClass']['ot_subject_id30'];
		        $model30->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id30'];
		        $model30->created_by = Yii::$app->getid->getId();
		        $model30->created_at= new \yii\db\Expression('NOW()');
		        $model30->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from5']));
		        $model30->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to5']));
		        
		        ###&&&###
		        $model31 = new OfflineClass();
		        $model31->tt_id=$model->tt_id;
		        $model31->ot_day=1;
		        $model31->ot_subject_id=$_POST['OfflineClass']['ot_subject_id31'];
		        $model31->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id31'];
		        $model31->created_by = Yii::$app->getid->getId();
		        $model31->created_at= new \yii\db\Expression('NOW()');
		        $model31->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model31->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model32 = new OfflineClass();
		        $model32->tt_id=$model->tt_id;
		        $model32->ot_day=2;
		        $model32->ot_subject_id=$_POST['OfflineClass']['ot_subject_id32'];
		        $model32->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id32'];
		        $model32->created_by = Yii::$app->getid->getId();
		        $model32->created_at= new \yii\db\Expression('NOW()');
		        $model32->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model32->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model33 = new OfflineClass();
		        $model33->tt_id=$model->tt_id;
		        $model33->ot_day=3;
		        $model33->ot_subject_id=$_POST['OfflineClass']['ot_subject_id33'];
		        $model33->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id33'];
		        $model33->created_by = Yii::$app->getid->getId();
		        $model33->created_at= new \yii\db\Expression('NOW()');
		        $model33->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model33->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model34 = new OfflineClass();
		        $model34->tt_id=$model->tt_id;
		        $model34->ot_day=4;
		        $model34->ot_subject_id=$_POST['OfflineClass']['ot_subject_id34'];
		        $model34->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id34'];
		        $model34->created_by = Yii::$app->getid->getId();
		        $model34->created_at= new \yii\db\Expression('NOW()');
		        $model34->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model34->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model35 = new OfflineClass();
		        $model35->tt_id=$model->tt_id;
		        $model35->ot_day=5;
		        $model35->ot_subject_id=$_POST['OfflineClass']['ot_subject_id35'];
		        $model35->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id35'];
		        $model35->created_by = Yii::$app->getid->getId();
		        $model35->created_at= new \yii\db\Expression('NOW()');
		        $model35->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model35->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        
		        $model36 = new OfflineClass();
		        $model36->tt_id=$model->tt_id;
		        $model36->ot_day=6;
		        $model36->ot_subject_id=$_POST['OfflineClass']['ot_subject_id36'];
		        $model36->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id36'];
		        $model36->created_by = Yii::$app->getid->getId();
		        $model36->created_at= new \yii\db\Expression('NOW()');
		        $model36->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from6']));
		        $model36->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to6']));
		        #@#
		        $model37 = new OfflineClass();
		        $model37->tt_id=$model->tt_id;
		        $model37->ot_day=1;
		        $model37->ot_subject_id=$_POST['OfflineClass']['ot_subject_id37'];
		        $model37->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id37'];
		        $model37->created_by = Yii::$app->getid->getId();
		        $model37->created_at= new \yii\db\Expression('NOW()');
		        $model37->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model37->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model38 = new OfflineClass();
		        $model38->tt_id=$model->tt_id;
		        $model38->ot_day=2;
		        $model38->ot_subject_id=$_POST['OfflineClass']['ot_subject_id38'];
		        $model38->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id38'];
		        $model38->created_by = Yii::$app->getid->getId();
		        $model38->created_at= new \yii\db\Expression('NOW()');
		        $model38->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model38->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model39 = new OfflineClass();
		        $model39->tt_id=$model->tt_id;
		        $model39->ot_day=3;
		        $model39->ot_subject_id=$_POST['OfflineClass']['ot_subject_id39'];
		        $model39->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id39'];
		        $model39->created_by = Yii::$app->getid->getId();
		        $model39->created_at= new \yii\db\Expression('NOW()');
		        $model39->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model39->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model40 = new OfflineClass();
		        $model40->tt_id=$model->tt_id;
		        $model40->ot_day=4;
		        $model40->ot_subject_id=$_POST['OfflineClass']['ot_subject_id40'];
		        $model40->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id40'];
		        $model40->created_by = Yii::$app->getid->getId();
		        $model40->created_at= new \yii\db\Expression('NOW()');
		        $model40->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model40->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model41 = new OfflineClass();
		        $model41->tt_id=$model->tt_id;
		        $model41->ot_day=5;
		        $model41->ot_subject_id=$_POST['OfflineClass']['ot_subject_id41'];
		        $model41->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id41'];
		        $model41->created_by = Yii::$app->getid->getId();
		        $model41->created_at= new \yii\db\Expression('NOW()');
		        $model41->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model41->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        
		        $model42 = new OfflineClass();
		        $model42->tt_id=$model->tt_id;
		        $model42->ot_day=6;
		        $model42->ot_subject_id=$_POST['OfflineClass']['ot_subject_id42'];
		        $model42->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id42'];
		        $model42->created_by = Yii::$app->getid->getId();
		        $model42->created_at= new \yii\db\Expression('NOW()');
		        $model42->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from7']));
		        $model42->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to7']));
		        #***#
		        
		        $model43 = new OfflineClass();
		        $model43->tt_id=$model->tt_id;
		        $model43->ot_day=1;
		        $model43->ot_subject_id=$_POST['OfflineClass']['ot_subject_id43'];
		        $model43->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id43'];
		        $model43->created_by = Yii::$app->getid->getId();
		        $model43->created_at= new \yii\db\Expression('NOW()');
		        $model43->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model43->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model44 = new OfflineClass();
		        $model44->tt_id=$model->tt_id;
		        $model44->ot_day=2;
		        $model44->ot_subject_id=$_POST['OfflineClass']['ot_subject_id44'];
		        $model44->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id44'];
		        $model44->created_by = Yii::$app->getid->getId();
		        $model44->created_at= new \yii\db\Expression('NOW()');
		        $model44->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model44->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model45 = new OfflineClass();
		        $model45->tt_id=$model->tt_id;
		        $model45->ot_day=3;
		        $model45->ot_subject_id=$_POST['OfflineClass']['ot_subject_id45'];
		        $model45->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id45'];
		        $model45->created_by = Yii::$app->getid->getId();
		        $model45->created_at= new \yii\db\Expression('NOW()');
		        $model45->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model45->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model46 = new OfflineClass();
		        $model46->tt_id=$model->tt_id;
		        $model46->ot_day=4;
		        $model46->ot_subject_id=$_POST['OfflineClass']['ot_subject_id46'];
		        $model46->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id46'];
		        $model46->created_by = Yii::$app->getid->getId();
		        $model46->created_at= new \yii\db\Expression('NOW()');
		        $model46->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model46->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model47 = new OfflineClass();
		        $model47->tt_id=$model->tt_id;
		        $model47->ot_day=5;
		        $model47->ot_subject_id=$_POST['OfflineClass']['ot_subject_id47'];
		        $model47->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id47'];
		        $model47->created_by = Yii::$app->getid->getId();
		        $model47->created_at= new \yii\db\Expression('NOW()');
		        $model47->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model47->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        $model48 = new OfflineClass();
		        $model48->tt_id=$model->tt_id;
		        $model48->ot_day=6;
		        $model48->ot_subject_id=$_POST['OfflineClass']['ot_subject_id48'];
		        $model48->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id48'];
		        $model48->created_by = Yii::$app->getid->getId();
		        $model48->created_at= new \yii\db\Expression('NOW()');
		        $model48->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from8']));
		        $model48->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to8']));
		        
		        ##
		        
		        $model49 = new OfflineClass();
		        $model49->tt_id=$model->tt_id;
		        $model49->ot_day=1;
		        $model49->ot_subject_id=$_POST['OfflineClass']['ot_subject_id49'];
		        $model49->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id49'];
		        $model49->created_by = Yii::$app->getid->getId();
		        $model49->created_at= new \yii\db\Expression('NOW()');
		        $model49->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model49->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        $model50 = new OfflineClass();
		        $model50->tt_id=$model->tt_id;
		        $model50->ot_day=2;
		        $model50->ot_subject_id=$_POST['OfflineClass']['ot_subject_id50'];
		        $model50->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id50'];
		        $model50->created_by = Yii::$app->getid->getId();
		        $model50->created_at= new \yii\db\Expression('NOW()');
		        $model50->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model50->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        $model51 = new OfflineClass();
		        $model51->tt_id=$model->tt_id;
		        $model51->ot_day=3;
		        $model51->ot_subject_id=$_POST['OfflineClass']['ot_subject_id51'];
		        $model51->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id51'];
		        $model51->created_by = Yii::$app->getid->getId();
		        $model51->created_at= new \yii\db\Expression('NOW()');
		        $model51->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model51->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        $model52 = new OfflineClass();
		        $model52->tt_id=$model->tt_id;
		        $model52->ot_day=4;
		        $model52->ot_subject_id=$_POST['OfflineClass']['ot_subject_id52'];
		        $model52->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id52'];
		        $model52->created_by = Yii::$app->getid->getId();
		        $model52->created_at= new \yii\db\Expression('NOW()');
		        $model52->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model52->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        $model53 = new OfflineClass();
		        $model53->tt_id=$model->tt_id;
		        $model53->ot_day=5;
		        $model53->ot_subject_id=$_POST['OfflineClass']['ot_subject_id53'];
		        $model53->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id53'];
		        $model53->created_by = Yii::$app->getid->getId();
		        $model53->created_at= new \yii\db\Expression('NOW()');
		        $model53->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model53->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        $model54 = new OfflineClass();
		        $model54->tt_id=$model->tt_id;
		        $model54->ot_day=6;
		        $model54->ot_subject_id=$_POST['OfflineClass']['ot_subject_id54'];
		        $model54->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id54'];
		        $model54->created_by = Yii::$app->getid->getId();
		        $model54->created_at= new \yii\db\Expression('NOW()');
		        $model54->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from9']));
		        $model54->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to9']));
		        
		        ###^&^&##
		        $model55 = new OfflineClass();
		        $model55->tt_id=$model->tt_id;
		        $model55->ot_day=1;
		        $model55->ot_subject_id=$_POST['OfflineClass']['ot_subject_id55'];
		        $model55->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id55'];
		        $model55->created_by = Yii::$app->getid->getId();
		        $model55->created_at= new \yii\db\Expression('NOW()');
		        $model55->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from10']));
		        $model55->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to10']));
		        
		        $model56 = new OfflineClass();
		        $model56->tt_id=$model->tt_id;
		        $model56->ot_day=2;
		        $model56->ot_subject_id=$_POST['OfflineClass']['ot_subject_id56'];
		        $model56->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id56'];
		        $model56->created_by = Yii::$app->getid->getId();
		        $model56->created_at= new \yii\db\Expression('NOW()');
		        $model56->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from10']));
		        $model56->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to10']));
		        
		        $model57 = new OfflineClass();
		        $model57->tt_id=$model->tt_id;
		        $model57->ot_day=3;
		        $model57->ot_subject_id=$_POST['OfflineClass']['ot_subject_id57'];
		        $model57->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id57'];
		        $model57->created_by = Yii::$app->getid->getId();
		        $model57->created_at= new \yii\db\Expression('NOW()');
		        $model57->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from10']));
		        $model57->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to10']));
		        
		        $model58 = new OfflineClass();
		        $model58->tt_id=$model->tt_id;
		        $model58->ot_day=4;
		        $model58->ot_subject_id=$_POST['OfflineClass']['ot_subject_id58'];
		        $model58->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id58'];
		        $model58->created_by = Yii::$app->getid->getId();
		        $model58->created_at= new \yii\db\Expression('NOW()');
		        $model58->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from10']));
		        $model58->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to10']));
		        
		        $model59 = new OfflineClass();
		        $model59->tt_id=$model->tt_id;
		        $model59->ot_day=5;
		        $model59->ot_subject_id=$_POST['OfflineClass']['ot_subject_id59'];
		        $model59->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id59'];
		        $model59->created_by = Yii::$app->getid->getId();
		        $model59->created_at= new \yii\db\Expression('NOW()');
		        $model59->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from10']));
		        $model59->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to10']));
		        
		        $model60 = new OfflineClass();
		        $model60->tt_id=$model->tt_id;
		        $model60->ot_day=6;
		        $model60->ot_subject_id=$_POST['OfflineClass']['ot_subject_id60'];
		        $model60->ot_teacher_id=$_POST['OfflineClass']['ot_teacher_id60'];
		        $model60->created_by = Yii::$app->getid->getId();
		        $model60->created_at= new \yii\db\Expression('NOW()');
		        $model60->ot_from=date("H:i", strtotime($_POST['OfflineClass']['ot_from10']));
		        $model60->ot_to=date("H:i", strtotime($_POST['OfflineClass']['ot_to10']));
		        
		         if($model1->save() AND $model2->save() AND $model3->save() AND $model4->save() AND $model5->save() AND $model6->save() AND $model7->save() AND $model8->save() AND $model9->save() AND $model10->save() AND $model11->save() AND $model12->save() AND $model13->save() AND $model14->save() AND $model15->save() AND $model16->save() AND $model17->save() AND $model18->save() AND $model19->save() AND $model20->save() AND $model21->save() AND $model22->save() AND $model23->save() AND $model24->save() AND $model25->save() AND $model26->save() AND $model27->save() AND $model28->save() AND $model29->save() AND $model30->save() AND $model31->save() AND $model32->save() AND $model33->save() AND $model34->save() AND $model35->save() AND $model36->save() AND $model37->save() AND $model38->save() AND $model39->save() AND $model40->save() AND $model41->save() AND $model42->save() AND $model43->save() AND $model44->save() AND $model45->save() AND $model46->save() AND $model47->save() AND $model48->save() AND $model49->save() AND $model50->save() AND $model51->save() AND $model52->save() AND $model53->save() AND $model54->save() AND $model55->save() AND $model56->save() AND $model57->save() AND $model58->save() AND $model59->save() AND $model60->save())
           {

            Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Timetable Created.</div>'
  );
            return $this->redirect(['manage','id'=>$_POST['OfflineClass']['bl_no']]);

           }    
		    }
		    
		    
		    
		}
        if (Yii::$app->request->isAjax) {
        return $this->renderAjax('offline_classes',['itemModel'=>new OfflineClass(),'iid'=>$id,'mmm'=>$hhid]);
    } else {
        return $this->render('offline_classes',['itemModel'=>new OfflineClass(),'iid'=>$id,'mmm'=>$hhid]);
    }
    }
    public function actionHomefront()
    {
        $searchModel = new SemesterdefinedSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['is_active'=>0]);
        $model = new SemesterDefined();
        return $this->render('_front', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
     public function actionSchedule($id)
    {
        
         $model = $this->findModel($id);
         if($model->load(Yii::$app->request->post()))
		{
			
			if (empty($model->schedule_date))
			{
			 $model->schedule_date="0000-00-00";     
			}
			else
			{
			$model->schedule_date=Yii::$app->dateformatter->getDateFormat($model->schedule_date);    
			}
			
            $model->updated_by = Yii::$app->getid->getId();
			$model->updated_at = new \yii\db\Expression('NOW()');
			
			if ($_POST['Timetablemaster2']['for_which']=='single')
			{
			 
			 Yii::$app->db->createCommand('DELETE FROM tablesheet_public_schedule WHERE course_tt=:tt_course_id AND batch_tt=:tt_batch_id AND semester_tt=:tt_semester AND  sectionhousetype_tt=:tt_section_house_type AND  sectionhousename_tt=:tt_section_house_id')
->bindValues([
                ':tt_course_id' => $model->tt_course_id,
                ':tt_batch_id' => $model->tt_batch_id,
                ':tt_semester' => $model->tt_semester,
                ':tt_section_house_type' => $model->tt_section_house_type,
                ':tt_section_house_id' => $model->tt_section_house_id,
            ])
->execute();
if($model->schedule_date<>"0000-00-00")
			 {
Yii::$app->db->createCommand('INSERT into tablesheet_public_schedule SELECT id,cell,course_tt,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt,subject_tt,student_group,faculty_namett,faculty_typett,tt_day,timefrom,timeto,oddeven,room_no FROM tablesheetnew WHERE course_tt=:tt_course_id AND batch_tt=:tt_batch_id AND semester_tt=:tt_semester AND sectionhousetype_tt=:tt_section_house_type AND sectionhousename_tt=:tt_section_house_id')
->bindValues([
                ':tt_course_id' => $model->tt_course_id,
                ':tt_batch_id' => $model->tt_batch_id,
                ':tt_semester' => $model->tt_semester,
                ':tt_section_house_type' => $model->tt_section_house_type,
                ':tt_section_house_id' => $model->tt_section_house_id,
            ])
->execute();			     
			 }


			 if($model->save(false))
			{
			 Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Updated Timetable Scheduled and Displayed.</div>'
  );
			 return $this->render('_allotment', ['model' => $this->findModel($id),
        ]);  
			}
			else
			{
			 Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Unable to Set Schedule for Updated Timetable.</div>'
  );
			 return $this->render('_allotment', ['model' => $this->findModel($id),
        ]);  
			}   
			}
			
		if ($_POST['Timetablemaster2']['for_which']=='all')
			{
			    
	Yii::$app->db->createCommand('DELETE FROM tablesheet_public_schedule')->execute();
		if($model->schedule_date<>"0000-00-00")
			 {
        Yii::$app->db->createCommand('INSERT tablesheet_public_schedule SELECT id,cell,course_tt,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt,subject_tt,student_group,faculty_namett,faculty_typett,tt_day,timefrom,timeto,oddeven,room_no FROM tablesheetnew')->execute();
			 }

			 if(Yii::$app->db->createCommand('UPDATE timetable_masternew SET schedule_date=:schedule_date WHERE is_status=:is_status')
->bindValues([
                ':schedule_date' => $model->schedule_date,
                ':is_status' => '0',
                
            ])
->execute())
			{
			 Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Updated Timetable Scheduled and Displayed.</div>'
  );
			 return $this->render('_allotment', ['model' => $this->findModel($id),
        ]);  
			}
			else
			{
			 Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Unable to Set Schedule for Updated Timetable.</div>'
  );
			 return $this->render('_allotment', ['model' => $this->findModel($id),
        ]);  
			}   
			}	
			
		}
		else
		{ 
		  return $this->renderAjax('schedule_info', ['model' => $model
            ] );    
		}
	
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
    
     public function actionViewit($id)
    {
        return $this->render('__timetable', [
            'id' => $id,
        ]);
    }
     /**
     * Displays a single Sectionhousesubjectteacher model.
     * @param integer $id
     * @return mixed
     */
    public function actionPublish($id)
    {
        $model = Timetablemaster2::findOne($id);

//echo $model->tt_course_id.','.$model->tt_batch_id.','.$model->tt_semester.','.$model->tt_section_house_type.','.$model->tt_section_house_id.'This part is pending';
Yii::$app->db->createCommand('DELETE FROM tablesheet_public WHERE course_tt=:tt_course_id AND batch_tt=:tt_batch_id AND semester_tt=:tt_semester AND  sectionhousetype_tt=:tt_section_house_type AND  sectionhousename_tt=:tt_section_house_id')
->bindValues([
                ':tt_course_id' => $model->tt_course_id,
                ':tt_batch_id' => $model->tt_batch_id,
                ':tt_semester' => $model->tt_semester,
                ':tt_section_house_type' => $model->tt_section_house_type,
                ':tt_section_house_id' => $model->tt_section_house_id,
            ])
->execute();

Yii::$app->db->createCommand('INSERT tablesheet_public SELECT cell,course_tt,batch_tt,semester_tt,sectionhousetype_tt,sectionhousename_tt,subject_tt,student_group,faculty_namett,faculty_typett,tt_day,timefrom,timeto,oddeven,room_no FROM tablesheetnew WHERE course_tt=:tt_course_id AND batch_tt=:tt_batch_id AND semester_tt=:tt_semester AND  sectionhousetype_tt=:tt_section_house_type AND  sectionhousename_tt=:tt_section_house_id')
->bindValues([
                ':tt_course_id' => $model->tt_course_id,
                ':tt_batch_id' => $model->tt_batch_id,
                ':tt_semester' => $model->tt_semester,
                ':tt_section_house_type' => $model->tt_section_house_type,
                ':tt_section_house_id' => $model->tt_section_house_id,
            ])
->execute();

 Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Updated Timetable Published for Public Display.</div>'
  );

        return $this->redirect(['index']);
    }

    /**
     * Creates a new Sectionhousesubjectteacher model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Timetablemaster2();
    $searchModel = new Timetablemaster2Search();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }

        $model->attributes = $_POST['Timetablemaster2'];
        $model->created_by = Yii::$app->getid->getId();
        $model->created_at= new \yii\db\Expression('NOW()');

        $aft_explode=explode(',',$model->tt_batch_id);
        $model->tt_batch_id= $aft_explode[2];
        $model->tt_semester= $aft_explode[3];
        $model->tt_section_house_type= $aft_explode[0];
        //$model->shst_semester_master_id= $aft_explode[1];

        $ccaft_explode  = explode(',',$model->tt_section_house_id);
        $model->tt_section_house_id=$ccaft_explode[4];
        
      if ($model->lunch_time_start==NULL)
        $model->lunch_time_end=NULL;
     if ($model->lunch_time_end==NULL)
        $model->lunch_time_start=NULL;
    if ($model->hobby_day==NULL)
        $model->hobby_day=0;
    if ($model->hobby_time_start==NULL)
        $model->hobby_time_start=NULL;
    if ($model->hobby_time_end==NULL)
        $model->hobby_time_end=NULL;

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
    
    public function actionUpdateoff($id)
    {
        $model = OfflineClass::findOne($id);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
        $model->attributes = $_POST['OfflineClass'];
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
            return $this->redirect(['homefront']);
        }
            
        else
            return $this->render('_update', [
                'model' => $model
                ]);
            
        } else {
            return $this->render('_update', [
                'model' => $model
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
    $searchModel = new Timetablemaster2Search();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
        $model->attributes = $_POST['Timetablemaster2'];
        $model->updated_by = Yii::$app->getid->getId();
        $model->updated_at= new \yii\db\Expression('NOW()');

        $aft_explode=explode(',',$model->tt_batch_id);
        $model->tt_batch_id= $aft_explode[2];
        $model->tt_semester= $aft_explode[3];
        $model->tt_section_house_type= $aft_explode[0];
        //$model->shst_semester_master_id= $aft_explode[1];

        $ccaft_explode  = explode(',',$model->tt_section_house_id);
        $model->tt_section_house_id=$ccaft_explode[4];
        
      if ($model->lunch_time_start==NULL)
        $model->lunch_time_end=NULL;
     if ($model->lunch_time_end==NULL)
        $model->lunch_time_start=NULL;
    if ($model->hobby_day==NULL)
        $model->hobby_day=0;
    if ($model->hobby_time_start==NULL)
        $model->hobby_time_start=NULL;
    if ($model->hobby_time_end==NULL)
        $model->hobby_time_end=NULL;
                
        if($model->save())
            return $this->redirect(['index']);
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
      public function actionViewitx($id)
    {
        return $this->render('___timetable', [
            'id' => $id,
        ]);
    }
    public function actionUpdateoffx($id)
    {
        $model = OfflineClassx::findOne($id);
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }
        $model->attributes = $_POST['OfflineClassx'];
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
            return $this->redirect(['homefront']);
        }
            
        else
            return $this->render('_updatex', [
                'model' => $model
                ]);
            
        } else {
            return $this->render('_updatex', [
                'model' => $model
            ]);
        }
    }
    public function actionDelete($id)
    {
    $model = Timetablemaster2::findOne($id);
    $model->is_status = 2;
    $model->updated_by = Yii::$app->getid->getId();
    $model->updated_at= new \yii\db\Expression('NOW()');
    $model->save();

        return $this->redirect(['index']);
    }

 public function actions()
   {
       return ArrayHelper::merge(parent::actions(), [
           'classupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => Timetablemaster2::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'offlineclasses') {           // selective validation by attribute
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
           
           'roomupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => OfflineClass::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'ot_link') {           // selective validation by attribute
                     if ($value<>''){
                        return $value;
                    }
                    else
                    {return '<font color="red"><b>?</b></font>'; }        // return formatted value if desired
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
           
           'relevantupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => Timetablemaster2total::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'is_status') {           // selective validation by attribute
                     if ($value<>''){
                        return $value;
                    }
                    else
                    {return '<font color="red"><b>?</b></font>'; }        // return formatted value if desired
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
    /**
     * Finds the Sectionhousesubjectteacher model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Sectionhousesubjectteacher the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Timetablemaster2::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
