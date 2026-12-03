<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\Timetablemaster;
use app\modules\academics\models\TimetablemasterFloor;
use app\modules\academics\models\TimetablemasterfloormanagerSearch;
use app\modules\academics\models\Tablesheetfloormanager;
use app\modules\academics\models\OnlineInfoSearch;
use app\modules\academics\models\OnlineInfo;
use app\modules\academics\models\Floormanagerol;
use app\modules\academics\models\FloormanagerolSearch;
use app\modules\academics\models\TablesheetfloormanagerSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use kartik\grid\EditableColumnAction;
use yii\helpers\ArrayHelper;

/**
 * FloormanagerController implements the CRUD actions for Floormanager model.
 */
class FloormanagerController extends Controller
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
     * Lists all Floormanager models.
     * @return mixed
     */
    public function actionIndex()
    {
          $searchModel = new TimetablemasterfloormanagerSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new TimetablemasterFloor();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionOnlinereport()
    {
        $searchModel = new FloormanagerolSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Floormanagerol();
        return $this->render('ol_report', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionOfflinereport()
    {
        $searchModel = new TablesheetfloormanagerSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model = new Tablesheetfloormanager();
        return $this->render('offl_report', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionVase($id,$f,$sub,$gr,$t,$tf,$tt,$ro)
    {
$dayofweek = date('w', strtotime(date('Y-m-d')));
$model = $this->findModel($id);
$c=$model->tt_course_id;
$b=$model->tt_batch_id;
$sem=$model->tt_semester;
$st=$model->tt_section_house_type;
$s=$model->tt_section_house_id;
##########################################
if ($c!='' && $b!='' && $sem!='' && $st!='' && $s!='' AND $f!='' AND $sub!='' AND $gr!='' AND $t!='' AND $tf!='' AND $tt!='' AND $ro!='')
{
    if ($_GET['f']=='t')
  {
    if ($sem%2=='0'){$oddeven="E";}
    else {$oddeven="O";}

$nowcount=Tablesheetfloormanager::find()->andWhere(['today_date'=>date('Y-m-d'),'course_tt'=>$c,'batch_tt' =>$b,'semester_tt' => $sem,'sectionhousetype_tt' => $st,'sectionhousename_tt' => $s,'subject_tt' => $sub,'student_group' => $gr,'faculty_namett'=>$t,'tt_day'=>$dayofweek,'timefrom'=>$tf,'timeto'=>$tt,'oddeven'=>$oddeven,'room_no'=>$ro,'is_status'=>'0'])->count();

if ($nowcount=='0')
{
 if (Yii::$app->db->createCommand()->insert('tablesheet_floormanager', ['today_date'=>date('Y-m-d'),'course_tt'=>$c,'batch_tt' =>$b,'semester_tt' => $sem,'sectionhousetype_tt' => $st,'sectionhousename_tt' => $s,'subject_tt' => $sub,'subject_taught'=>$sub,'student_group' => $gr,'group_attended' => $gr,'faculty_namett'=>$t,'faculty_present'=>$t,'tt_day'=>$dayofweek,'timefrom'=>$tf,'timeto'=>$tt,'oddeven'=>$oddeven,'room_no'=>$ro,'room_occupied'=>$ro,'class_cancelled'=>'0','created_by'=>Yii::$app->getid->getId(),'created_at'=> new \yii\db\Expression('NOW()')])->execute())
{
 Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> The class went as planned in timetable and your report on the same was saved. You can close this page now. You need to refresh the main page to view the updated data.</div>'
  );
return $this->render('_success'); 
}
 
}
}
}

  
    }
    

public function actionOnlineclasses()
    {
        $searchModel = new OnlineInfoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['ot_day'=>date('w')])->andWhere(['is_status'=>0]);
        
        $model = new OnlineInfo();
        return $this->render('onlineclasses', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }

   /**
     * Displays a single Courseoutcome model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }
    public function actionViewu($id)
    {
        return $this->render('view_u', [
            'model' => $this->findModel($id),
        ]);
    }


public function actionOk($id)
    {
        $model=OnlineInfo::findOne($id);
        $modelnew=new Floormanagerol();
        $modelnew->class_date=date('Y-m-d');
        $modelnew->students_present=0;
        $modelnew->mastertimetable_id=$model->tt_id;
        $modelnew->onlineclass_id=$id;
        $modelnew->subject_alias=$model->ot_subject_id;
        $modelnew->subject_taught=$model->ot_subject_id;
        $modelnew->teacher_name=$model->ot_teacher_id;
        $modelnew->taken_by=$model->ot_teacher_id;
        $modelnew->late_to_class=0;
        $modelnew->early_from_class=0;
        $modelnew->remarks='';
        $modelnew->class_not_held='';
        $modelnew->created_by=Yii::$app->getid->getId();
        $modelnew->created_at=new \yii\db\Expression('NOW()');;
        
        if($modelnew->save())
        {
         Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Report Recorded.</div>'
  );
            return $this->redirect(['onlineclasses']);   
        }
        return $this->redirect(['onlineclasses']);
        
    }
    
public function actionNotok($id)
    {
        $model = new Floormanagerol();
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
                \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
       	}
       	if ($model->load(Yii::$app->request->post())) {

		$model->attributes = $_POST['Floormanagerol'];
		
		$model->class_date=date('Y-m-d');
        $model->students_present=0;
        $model->created_by=Yii::$app->getid->getId();
        $model->created_at=new \yii\db\Expression('NOW()');;
        if($model->early_from_class==''){$model->early_from_class=0;}
        if($model->late_to_class==''){$model->late_to_class=0;}
        
        
        if ($model->teacher_camera=='1'){$model->teacher_camera='Y';}
        else
        {
        $model->teacher_camera='N';    
        }
        
        if($model->student_camera==''){$model->student_camera=0;}
        
        
        if($model->save())
        {
         Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Report Recorded.</div>'
  );
            return $this->redirect(['onlineclasses']);   
        }
		
       	}
		
        if (Yii::$app->request->isAjax) {
        return $this->renderAjax('online_class_complain',['itemModel'=>new Floormanagerol(),'iid'=>$id]);
    } else {
        return $this->render('online_class_complain',['itemModel'=>new Floormanagerol(),'iid'=>$id]);
    }
    }
    
    
    public function actionMakeok($id)
    {
        $model = Floormanagerol::findOne($id);
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
                \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
       	}
       	if ($model->load(Yii::$app->request->post())) {
$model->attributes = $_POST['Floormanagerol'];
if (Yii::$app->user->can('/academics/floormanager/makeok') AND $model->created_by==Yii::$app->getid->getId() AND $model->class_date==date('Y-m-d'))
{
  	$model->class_date=date('Y-m-d');
        $model->students_present=0;
        $model->created_by=Yii::$app->getid->getId();
        $model->created_at=new \yii\db\Expression('NOW()');;
        if($model->early_from_class==''){$model->early_from_class=0;}
        if($model->late_to_class==''){$model->late_to_class=0;}
         if ($model->teacher_camera=='1'){$model->teacher_camera='Y';}
        else
        {
        $model->teacher_camera='N';    
        }
        
        if($model->student_camera==''){$model->student_camera=0;}
        if($model->update())
        {
         Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Online Class information Updated.</div>'
  );
            return $this->redirect(['onlinereport']);   
        }  
}

else
{
   Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Warning! </strong> You are not authorized for this action.</div>'
  );
            return $this->redirect(['onlinereport']); 
}
		
	
		
       	}
		
        if (Yii::$app->request->isAjax) {
        return $this->renderAjax('online_class_complain',['itemModel'=>$model]);
    } else {
        return $this->render('online_class_complain',['itemModel'=>$model]);
    }
    }
    
     public function actionCreate()
    {
        $model = new TimetablemasterFloor();
        $model->attributes = $_POST['TimetablemasterFloor'];
        
        if (isset($_POST['TimetablemasterFloor']))

{
   

if(isset($_POST['TimetablemasterFloor']['gr_id']) AND isset($_POST['TimetablemasterFloor']['subject_id']) AND isset($_POST['TimetablemasterFloor']['faculty_id']) AND isset($_POST['TimetablemasterFloor']['tt_id']) AND isset($_POST['TimetablemasterFloor']['fm_date']) AND isset($_POST['TimetablemasterFloor']['tf']) AND isset($_POST['TimetablemasterFloor']['tt']) AND isset($_POST['TimetablemasterFloor']['dayofweek']))
{

   if($_POST['TimetablemasterFloor']['gr_id']<>'' AND $_POST['TimetablemasterFloor']['subject_id']<>'' AND $_POST['TimetablemasterFloor']['faculty_id']<>'' AND $_POST['TimetablemasterFloor']['tt_id']<>'' AND $_POST['TimetablemasterFloor']['fm_date']<>'' AND $_POST['TimetablemasterFloor']['tf']<>'' AND $_POST['TimetablemasterFloor']['tt']<>'' AND $_POST['TimetablemasterFloor']['dayofweek']<>'') 
   {

$model = $this->findModel($_POST['TimetablemasterFloor']['tt_id']);


if ($model->tt_semester%2=='0'){$oddeven="E";}
    else {$oddeven="O";}
$isup="0";
if (Yii::$app->db->createCommand()->update('tablesheet_floormanager', ['is_status'=>'2'],['today_date'=>$_POST['TimetablemasterFloor']['fm_date'],'course_tt'=>$model->tt_course_id,'batch_tt' =>$model->tt_batch_id,'semester_tt' => $model->tt_semester,'sectionhousetype_tt' => $model->tt_section_house_type,'sectionhousename_tt' => $model->tt_section_house_id,'subject_tt' => $_POST['TimetablemasterFloor']['subject_id'],'student_group' => $_POST['TimetablemasterFloor']['gr_id'],'faculty_namett'=>$_POST['TimetablemasterFloor']['faculty_id'],'tt_day'=>$_POST['TimetablemasterFloor']['dayofweek'],'timefrom'=>$_POST['TimetablemasterFloor']['tf'],'timeto'=>$_POST['TimetablemasterFloor']['tt'],'oddeven'=>$oddeven,'room_no'=>$_POST['TimetablemasterFloor']['room'],'is_status'=> '0'])->execute())
{
   $isup++;
}

$nowcount=Tablesheetfloormanager::find()->andWhere(['today_date'=>$_POST['TimetablemasterFloor']['fm_date'],'course_tt'=>$model->tt_course_id,'batch_tt' =>$model->tt_batch_id,'semester_tt' => $model->tt_semester,'sectionhousetype_tt' => $model->tt_section_house_type,'sectionhousename_tt' => $model->tt_section_house_id,'subject_tt' => $_POST['TimetablemasterFloor']['subject_id'],'student_group' => $_POST['TimetablemasterFloor']['gr_id'],'faculty_namett'=>$_POST['TimetablemasterFloor']['faculty_id'],'tt_day'=>$_POST['TimetablemasterFloor']['dayofweek'],'timefrom'=>$_POST['TimetablemasterFloor']['tf'],'timeto'=>$_POST['TimetablemasterFloor']['tt'],'oddeven'=>$oddeven,'room_no'=>$_POST['TimetablemasterFloor']['room'],'is_status'=>'0'])->count();
if ($nowcount=='0')
{

    if ($_POST['TimetablemasterFloor']['class_not_held']==''){$iscancelled="0";}
    else{$iscancelled="1";}
 if (Yii::$app->db->createCommand()->insert('tablesheet_floormanager', ['today_date'=>$_POST['TimetablemasterFloor']['fm_date'],'course_tt'=>$model->tt_course_id,'batch_tt' =>$model->tt_batch_id,'semester_tt' => $model->tt_semester,'sectionhousetype_tt' => $model->tt_section_house_type,'sectionhousename_tt' => $model->tt_section_house_id,'subject_tt' => $_POST['TimetablemasterFloor']['subject_id'],'subject_taught'=>$_POST['TimetablemasterFloor']['subject_taught'],'student_group' =>$_POST['TimetablemasterFloor']['gr_id'],'group_attended' => $_POST['TimetablemasterFloor']['gr_attended'],'faculty_namett'=>$_POST['TimetablemasterFloor']['faculty_id'],'faculty_present'=>$_POST['TimetablemasterFloor']['taken_by'],'tt_day'=>$_POST['TimetablemasterFloor']['dayofweek'],'timefrom'=>$_POST['TimetablemasterFloor']['tf'],'timeto'=>$_POST['TimetablemasterFloor']['tt'],'oddeven'=>$oddeven,'room_no'=>$_POST['TimetablemasterFloor']['room'],'room_occupied'=>$_POST['TimetablemasterFloor']['room_occupied'],'class_cancelled'=>$iscancelled,'reason'=>$_POST['TimetablemasterFloor']['class_not_held'],'abnormality_observed'=>$_POST['TimetablemasterFloor']['remarks'],'is_late'=>$_POST['TimetablemasterFloor']['late_to_class'],'is_early'=>$_POST['TimetablemasterFloor']['early_from_class'],'created_by'=>Yii::$app->getid->getId(),'created_at'=> new \yii\db\Expression('NOW()')])->execute())
{

    if ($isup=="0"){
Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Class information saved.. You can close this page now.</div>'
  );

    }
else
{
Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Data restored and Class information saved..  You can close this page now.</div>'
  );

}
return $this->render('_success');
//return $this->render('view', [
     //       'model' => $this->findModel($_POST['Timetablemaster']['tt_id']),
      //  ]);

}
 
}

else
{
  
Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Failed! </strong> Information not saved. Please inform Software development Unit.</div>'
  );
  return $this->render('view_u', [
            'model' => $this->findModel($_POST['TimetablemasterFloor']['tt_id']),
        ]);
}
   }

   else
   {
Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Failed! </strong> Something went wrong. Please inform Software development Unit.</div>'
  );
return $this->redirect(['index']); 
exit;
   }
}
else
{
Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Failed! </strong> Something went wrong. Please inform Software development Unit.</div>'
  );
return $this->redirect(['index']); 
exit;
}

}

else
{
  Yii::$app->session->setFlash('msg', '
        
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Failed! </strong> Something went wrong. Please inform Software development Unit.</div>'
  );
return $this->redirect(['index']); 
exit;
}
       
    }

     /**
     * Finds the Courseoutcome model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Courseoutcome the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TimetablemasterFloor::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
