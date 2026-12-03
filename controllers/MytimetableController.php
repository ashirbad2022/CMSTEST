<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\academics\models\ExamdutyAllotment;
use app\modules\academics\models\OnlineInfo;
use app\modules\academics\models\OnlineInfoSearch;
use app\modules\academics\models\Tablesheetpublic;
use app\modules\academics\models\Timetablemaster;
use app\modules\academics\models\ClarificationChild;
use app\modules\academics\models\ClarificationMaster;
use app\modules\academics\models\BlankMail;
use app\modules\employee\models\EmpDesignation;
use app\modules\employee\models\EmpMaster;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;
use yii\helpers\ArrayHelper;
use kartik\grid\EditableColumnAction;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
/**
 * SectionhousesubjectteacherController implements the CRUD actions for Sectionhousesubjectteacher model.
 */
class MytimetableController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                    'sendemail' => ['post'],
                            ],
            ],
        ];
    }

public function actionSendemail()
    {
        $model=new BlankMail();
        
        if ($model->load(Yii::$app->request->post()))
        {
             $model->attributes = $_POST['BlankMail'];
            
            if(isset($model->emailid) AND $model->emailid!='')
     {
         
       
       
         
      
      
      if($model->observation_type==1){$ob="You have not attended your class";}
      if($model->observation_type==2){$ob="Delayed in reaching your class by ".$model->minu." minutes";}
      if($model->observation_type==3){$ob="Left the class ".$model->minu." minutes before";}
      if($model->observation_type==4){$ob="Sitting inside the classroom while taking the class";}
      if($model->observation_type==5){$ob="Talking with your mobile phone inside the Classroom/ Lab";}
      if($model->observation_type==6){$ob="Talking with your mobile phone outside the Classroom/ Lab when on duty";}
      if($model->observation_type==7){$ob="Absence in the assigned invigilation duty";}
      if($model->observation_type==8){$ob="Talking with your mobile phone inside the room when on invigilation duty";}
      if($model->observation_type==9){$ob="Talking with your mobile phone outside the room when on invigilation duty";}
      if($model->observation_type==10){$ob="Attendance not recored in CMS";}
      
      if($model->otherreason!=''){$ob=$model->otherreason;}
      $message="";
      $message.="An abnormality was observed during the visit of the <b>".EmpDesignation::findOne(EmpMaster::findOne(['emp_master_user_id'=>Yii::$app->getid->getId()])->emp_master_designation_id)->emp_designation_name."</b> today as noted below.<br><b><font color='red'>".$ob."</font></b><br>".$model->default_fetch;
      
      $mail = new PHPMailer;

$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->Host = "smtp-relay.gmail.com";
$mail->Port = 587;
$mail->Username="cms@gift.edu.in";
$mail->Password = 'snhf lwym gpnb fuwu';

$mail->From         = 'cms@gift.edu.in';
$mail->FromName     = '';
$mail->AddAddress($model->emailid);  // Add a recipient
$mail->AddBCC('director@gift.edu.in');
$mail->AddBCC('osd@gift.edu.in');
$mail->AddBCC('principal@gift.edu.in');
$mail->AddBCC('viceprincipal@gift.edu.in');
$mail->AddBCC('deanacad@gift.edu.in');
$mail->AddBCC('assodeanacad@gift.edu.in');
$mail->AddBCC('registrar@gift.edu.in');
$mail->AddBCC('hodall@gift.edu.in');
$mail->AddBCC('hr4@gift.edu.in');
$mail->AddBCC('hr2@gift.edu.in');
$mail->AddBCC('senioracademicadvisor@gift.edu.in');
$mail->IsHTML(true);

$mail->Subject = "Abnormality Observed - ".$ob.", Please intimate reasons";
$mail->WordWrap = 50;  
$mail->Body = "$message";

$mail->IsHTML (true);
//$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
$mail->SMTPSecure = 'tls';


 $mail->Send();
      
     
           
    $masterModel=new ClarificationMaster();
    
    
    $masterModel->sent_by=Yii::$app->getid->getId();
    $masterModel->sent_to=$model->staffname;
    $masterModel->subject=$ob;
    $masterModel->sent_at= new \yii\db\Expression('NOW()');
    $masterModel->status= 1;
  
    if($masterModel->save())
    {
        
    $childModel=new ClarificationChild();
    $childModel->master_id=$masterModel->id;
    $childModel->msg_by=Yii::$app->getid->getId();
    $childModel->msg_time=new \yii\db\Expression('NOW()');
    $childModel->msg_text=$message;
    if($childModel->save())
    {
        
        Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Message Sent.</div>');
     
        return $this->render('_all_timetable',
        [
            'c'=>$_POST['c'],
            'b'=>$_POST['b'],
            'sem'=>$_POST['sem'],
            'st'=>$_POST['st'],
            's'=>$_POST['s']
            ]);
    }
    }   
     }
            
        }
        else
        {
        
        $c=$_POST['c'];
        $b=$_POST['b'];
        $sem=$_POST['sem'];
        $st=$_POST['st'];
        $s=$_POST['s'];
        $d=$_POST['d'];
        $mail=$_POST['mail'];
        $uid=$_POST['uid'];
        $q=$_POST['q'];
       
        return $this->renderAjax('_custom_mail_form', ['course' => $c,'batch' => $b,'semester'=>$sem,'sectiontype'=>$st,'section'=>$s,'d'=>$d,'mail'=>$mail,'uid'=>$uid,'cellrange'=>$q,'model'=>$model]);
        }
        
        
    
    
    }


    /**
     * Lists all Sectionhousesubjectteacher models.
     * @return mixed
     */
   public function actionFacultyExam()
    {
        $model=new Tablesheetpublic();
        
        if($model->load(Yii::$app->request->post()))
        {
       
      
            if(empty($_POST['Tablesheetpublic']['date_from']))
            {
             \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Date Required!')."</b>");
                    return $this->redirect(['faculty-exam']);   
            }
            
            if(empty($_POST['Tablesheetpublic']['student_attendance_classstarttime']))
            {
             \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'From Time Required!')."</b>");
                    return $this->redirect(['faculty-exam']);   
            }
            
            if(empty($_POST['Tablesheetpublic']['student_attendance_classendtime']))
            {
             \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'To Time Required!')."</b>");
                    return $this->redirect(['faculty-exam']);   
            }
         
         if($_POST['Tablesheetpublic']['sel_cond']==0)
         {
             return $this->render('_free_faculties',
        [
            'ad'=>$_POST['Tablesheetpublic']['sel_condtwo'],
            'd'=>$_POST['Tablesheetpublic']['date_from'],
            'fm'=>$_POST['Tablesheetpublic']['student_attendance_classstarttime'],
            'tm'=>$_POST['Tablesheetpublic']['student_attendance_classendtime'],
                     ]);
         }
         
         else if($_POST['Tablesheetpublic']['sel_cond']==1)
         {
             return $this->render('_free_faculties_with_info',
        [
            'ad'=>$_POST['Tablesheetpublic']['sel_condtwo'],
            'd'=>$_POST['Tablesheetpublic']['date_from'],
            'fm'=>$_POST['Tablesheetpublic']['student_attendance_classstarttime'],
            'tm'=>$_POST['Tablesheetpublic']['student_attendance_classendtime'],
                     ]);
         }
       
        }
        
        return $this->render('occupy_report_view',[
            'model'=>$model,
    	]);
    }
    
    
    public function actionExamDutyMail()
{
    if (!isset($_POST['dem_id']) || empty($_POST['dem_id'][0])) {
        Yii::$app->session->setFlash('msg', '
            <div class="alert alert-danger alert-dismissable">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                <strong>Oops! </strong> No invigilator selected to send e-mail.
            </div>'
        );
        return $this->redirect(['faculty-exam']);
    }

    if (!isset($_POST['your_msg']) || trim($_POST['your_msg']) === '') {
        Yii::$app->session->setFlash('msg', '
            <div class="alert alert-danger alert-dismissable">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                <strong>Oops! </strong> No content found for e-mail.
            </div>'
        );
        return $this->redirect(['faculty-exam']);
    }

    /* ================= DUTY SETUP ================= */
    $dutyType = $_POST['duty_type'] ?? 'Invigilation';

    $dutyMap = [
        'Invigilation' => '3 Hours',
        'Frisking'     => '1 Hour',
        'Squad'        => '1.5 Hours',
        'Reliever'     => '1 Hour',
        'Modular'     => '1 Hour',
    ];

    $dutyDuration = $dutyMap[$dutyType] ?? '';

    /* ================= INIT ================= */
    $msg     = $_POST['your_msg'];
    $c       = 0;
    $content = "<table border='1'>
                    <tr>
                        <th>Sl.</th>
                        <th>Faculty Name</th>
                        <th>Department</th>
                        <th>Room No.</th>
                        <th>Contact No.</th>
                    </tr>";

    /* ================= LOOP FACULTIES ================= */
    foreach ($_POST['dem_id'] as $mono) {

        if ($mono == '') {
            continue;
        }

        $ad = \app\modules\employee\models\EmpMaster::find()
            ->joinWith('empMasterEmpInfo')
            ->joinWith('empMasterDepartment')
            ->andWhere(['emp_master_id' => $mono])
            ->one();

        if (!$ad || empty($ad->empMasterEmpInfo->emp_email_id)) {
            continue;
        }

        $c++;

        /* Name */
       $first  = (string)($ad->empMasterEmpInfo->emp_first_name ?? '');
$middle = is_string($ad->empMasterEmpInfo->emp_middle_name)
            ? $ad->empMasterEmpInfo->emp_middle_name
            : '';
$last   = (string)($ad->empMasterEmpInfo->emp_last_name ?? '');

$title  = ($ad->empMasterEmpInfo->emp_title === 'Dr.') ? 'Dr. ' : '';

$empname = trim($title . $first . ' ' . $middle . ' ' . $last);

        /* Room */
        if (!empty($_POST['room_nos_' . $mono])) {
            $rum  = $_POST['room_nos_' . $mono];
            $hint = "Room No.-" . $rum;
        } else {
            $rum  = 'Not Decided';
            $hint = 'Room No. will be allotted during collection of question paper';
        }

        /* Table row */
        $content .= "<tr>
                        <td>{$c}</td>
                        <td>{$empname}</td>
                        <td>{$ad->empMasterDepartment->emp_department_name}</td>
                        <td>{$rum}</td>
                        <td>{$ad->empMasterEmpInfo->emp_mobile_no}</td>
                     </tr>";

        /* Save DB */
        $newModel = new \app\modules\academics\models\ExamdutyAllotment();
        $newModel->alloted_to     = $ad->emp_master_user_id;
        $newModel->date_exam      = Yii::$app->formatter->asDate($_POST['dateofexam'], 'yyyy-MM-dd');
        $newModel->timefrom       = $_POST['tfrom'];
        $newModel->timeto         = $_POST['tto'];
        $newModel->room_no        = $rum;
        $newModel->duty_type      = $dutyType;
        $newModel->duty_duration  = $dutyDuration;
        $newModel->sent_by        = Yii::$app->user->id;
        $newModel->sent_at        = new \yii\db\Expression('NOW()');
        $newModel->save(false);

        /* Faculty Mail */
        $content2 = $msg . "<br><br>";
        $string = str_replace(
            ['{SITENAME}', '{DUTY_TYPE}'],
            ['https://cms.gift.edu.in', $dutyType],
            $content2
        );

        $mail = new \PHPMailer\PHPMailer\PHPMailer();
        $mail->isSMTP();
        $mail->SMTPAuth   = true;
        $mail->Host       = "smtp-relay.gmail.com";
        $mail->Port       = 587;
        $mail->Username   = "cms@gift.edu.in";
        $mail->Password   = 'snhf lwym gpnb fuwu';
        $mail->SMTPSecure = 'tls';

        $mail->From     = 'cms@gift.edu.in';
        $mail->FromName = 'Exam Cell';
        $mail->addAddress($ad->empMasterEmpInfo->emp_email_id);
        $mail->addBCC('priyabrata@gift.edu.in');
        $mail->addReplyTo('no-reply@gift.edu.in', "Don't Reply");
        $mail->isHTML(true);

        $mail->Subject = "You have a {$dutyType} Duty - ({$hint})";
        $mail->Body    = $string;
        $mail->send();
        unset($mail);
    }

    $content .= "</table>";

    /* ================= SUMMARY MAIL ================= */
    $string = str_replace(
        ['{SITENAME}', '{DUTY_TYPE}'],
        ['https://cms.gift.edu.in', $dutyType],
        $msg . "<br><br>"
    );

    $content1 =
        "The following faculties were assigned with <b>{$dutyType} duty</b> and informed over mail.<br><br>"
        . $content .
        "<br><br><b>The message sent to faculties is:</b><br>"
        . $string;

    $mailx = new \PHPMailer\PHPMailer\PHPMailer();
    $mailx->isSMTP();
    $mailx->SMTPAuth   = true;
    $mailx->Host       = "smtp-relay.gmail.com";
    $mailx->Port       = 587;
    $mailx->Username   = "cms@gift.edu.in";
    $mailx->Password   = 'snhf lwym gpnb fuwu';
    $mailx->SMTPSecure = 'tls';

    $mailx->From     = 'cms@gift.edu.in';
    $mailx->FromName = 'Exam Cell';
    $mailx->addAddress('principal@gift.edu.in');
    $ccList = [
    'director@gift.edu.in',
    'osd@gift.edu.in',
    'viceprincipal@gift.edu.in',
    'deanacad@gift.edu.in',
    'registrar@gift.edu.in',
    'deanexams@gift.edu.in',
    'coe@gift.edu.in',
    'examcell@gift.edu.in',
    'diplomaexamcell@gift.edu.in',
    'hodall@gift.edu.in',
    'hr4@gift.edu.in',
    'hr2@gift.edu.in',
];

foreach ($ccList as $cc) {
    $mailx->addCC($cc);
}
    $mailx->addBCC('priyabrata@gift.edu.in');
    $mailx->isHTML(true);

    $mailx->Subject = "{$dutyType} Duty Staff List";
    $mailx->Body    = $content1;
    $mailx->send();

    Yii::$app->session->setFlash('msg', '
        <div class="alert alert-success alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            <strong>Success! </strong> e-mail sent to staff.
        </div>'
    );

    return $this->redirect(['faculty-exam']);
}

    
    public function actionLoadFree()
    {
        $model=new Tablesheetpublic();
        
        if($model->load(Yii::$app->request->post()))
        {
       
            
            
            if(empty($_POST['Tablesheetpublic']['date_from']))
            {
             \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Date Required!')."</b>");
                    return $this->redirect(['load-free']);   
            }
            
            if($_POST['Tablesheetpublic']['time_condition']==1)
            {
            
            if(empty($_POST['Tablesheetpublic']['student_attendance_classstarttime']))
            {
             \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'From Time Required!')."</b>");
                    return $this->redirect(['load-free']);   
            }
            
            if(empty($_POST['Tablesheetpublic']['student_attendance_classendtime']))
            {
             \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'To Time Required!')."</b>");
                    return $this->redirect(['load-free']);   
            }
            }
            
             return $this->render('_free_rooms',
        [
            'd'=>$_POST['Tablesheetpublic']['date_from'],
            'con'=>$_POST['Tablesheetpublic']['time_condition'],
            'fm'=>$_POST['Tablesheetpublic']['student_attendance_classstarttime'],
            'tm'=>$_POST['Tablesheetpublic']['student_attendance_classendtime'],
                     ]);
            
       
        }
        
        return $this->render('room_occupy_report_view',[
            'model'=>$model,
    	]);
    }
    
    public function actionIndex()
    {
       $searchModel = new OnlineInfoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['ot_teacher_id'=>Yii::$app->getid->getId()])->orderBy(['ot_day'=>SORT_ASC,'ot_from'=>SORT_ASC]);
        $model = new OnlineInfo();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
        
    }
    
   public function actionOfflineTimetable($c,$b,$sem,$st,$s)
    {
        return $this->render('_all_timetable',
        [
            'c'=>$c,
            'b'=>$b,
            'sem'=>$sem,
            'st'=>$st,
            's'=>$s
            ]);
        
    }
    
    public function actionOfflineTimetableScheduled($c,$b,$sem,$st,$s)
    {
        return $this->render('_all_timetable_scheduled',
        [
            'c'=>$c,
            'b'=>$b,
            'sem'=>$sem,
            'st'=>$st,
            's'=>$s
            ]);
        
    }
    
    
    
    
    
    public function actionOnlineTimetable($t)
    {
        return $this->render('_all_online_timetable',
        [
            't'=>$t,
           
            ]);
        
    }
    
    
    
    public function actionFacultyTimetable($t,$id)
    {
        return $this->render('_all_faculty',
        [
            't'=>$t,
            'id'=>$id,
            ]);
        
    }
    
    public function actionFacultyTimetableScheduled($t,$id)
    {
        return $this->render('_all_faculty_scheduled',
        [
            't'=>$t,
            'id'=>$id,
            ]);
        
    }
    
    
    
     public function actionFacultyLoad()
    {
        return $this->render('_all_faculty_load');
        
    }
    
    
    public function actionRoomTimetable($id,$t)
    {
        return $this->render('_all_rooms',
        [
            'id'=>$id,
            't'=>$t,
            ]);
        
    }
    
    public function actionFloorwiseTimetable($d,$s,$w)
    {
        return $this->render('_all_floors',
        [
            'd'=>$d,
            's'=>$s,
            'w'=>$w,
            ]);
        
    }
    
    
    public function actionOffline()
    {
        return $this->render('index_offline', [
            'fac_name' => Yii::$app->getid->getId(),
            'type'=>'r',
            ]);
        
    }

    /**
     * Displays a single Sectionhousesubjectteacher model.
     * @param integer $id
     * @return mixed
     */
   

    /**
     * Creates a new Sectionhousesubjectteacher model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
   public function actions()
   {
       return ArrayHelper::merge(parent::actions(), [
           'classlinkupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => OnlineInfo::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'onlineclasses') {           // selective validation by attribute
                     if ($value!=''){
                        return $value;
                    }
                    else
                    {return '<font color="red"><i>Not Set</i></font>'; }        // return formatted value if desired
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
        if (($model = OnlineInfo::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
