<?php

namespace app\modules\academics\controllers;
use Yii;
use yii\web\Controller;
use app\modules\academics\models\Examinationsitting;
use app\modules\academics\models\Admitcardmaster;
use app\modules\academics\models\AdmitcardmasterSearch;
use app\modules\academics\models\DeniedExamduty;
use app\modules\academics\models\ExamdutyAllotment;
use app\modules\academics\models\ExamdutyAllotmentSearch;
use app\modules\academics\models\StuAdmitCard;
use app\modules\student\models\StuMaster;
use kartik\grid\EditableColumnAction;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use yii\db\Expression;
use yii\data\ActiveDataProvider;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

class DefaultController extends Controller
{
     public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'admit-card-print' => ['post'],
                ],
            ],
        ];
    }
    
    public function actionIndex()
    {
        return $this->render('index');
    }
    
     public function actionAdmitCard()
    {
        $searchModel = new AdmitcardmasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->joinWith('availBy')->andWhere(['s_id'=>StuMaster::findOne(['stu_master_user_id'=>Yii::$app->getid->getId()])->stu_master_id]);
        $model = new Admitcardmaster();
        return $this->render('_admitcard_stu_index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionAdmitCardPrint()
    {
        if(isset($_POST['sid']) && isset($_POST['stu']) && isset($_POST['eid']) && ($_POST['stu']==Yii::$app->getid->getId()) && isset($_POST['st']) && isset($_POST['se']))
        {
         $statuscheck=StuAdmitCard::findOne(['e_id'=>$_POST['eid'],'s_id'=>StuMaster::findOne(['stu_master_user_id'=>$_POST['stu']])->stu_master_id])->downl_status;  
        
         if(isset($statuscheck) AND $statuscheck=='0')
         {
        $html = $this->renderPartial('stu_info_report_pdf', array(
                'sid' => $_POST['sid'],
                'stu_user'=>$_POST['stu'],
                'eid'=>$_POST['eid'],
                's_type'=>$_POST['st'],
                'sec_name'=>$_POST['se'],
                ));
            //ob_clean();
            return Yii::$app->pdf->exportData('Gandhi Institute for Technology (GIFT)','Admit_Card',$html);
         }
         else
         {
              Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Your admit card can\'t be generated. Please contact Examination Section.</div>'
  );   
          return $this->redirect(['admit-card']);     
         }
            
             
         }
        else
        {
             Yii::$app->session->setFlash('msg', '
     <div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Error! </strong> Your admit card can\'t be generated. Please contact Examination Section.</div>'
  );   
        return $this->redirect(['admit-card']);    
        }

    }
    
    
    public function actionExamdutyRelated($id)
    {
        $value = ExamdutyAllotment::findOne($id);
        $info=new DeniedExamduty();
        if($value->alloted_to==Yii::$app->getid->getId() or Yii::$app->user->can('/academics/default/exam-duties-all'))
        {
         return $this->render('_exammcommunicationdetail', [
            'model' => $value,
            'info' => $info
        ]);   
        }
        else
        {
            return $this->redirect(['index']);
        }
        
       
    }
    


public function actionExamDutyHours()
{
    $model= new ExamdutyAllotment();
    
    $searchModel = new ExamdutyAllotmentSearch();
    $searchModel->load(Yii::$app->request->queryParams);

    $query = ExamdutyAllotment::find()
        ->alias('e')
        ->innerJoin('emp_master em', 'em.emp_master_user_id = e.alloted_to')
        ->innerJoin('emp_info ei', 'ei.emp_info_id = em.emp_master_emp_info_id')
        ->select([
            'e.alloted_to',
            'ei.emp_first_name',
            'ei.emp_middle_name',
            'ei.emp_last_name',

            new Expression("SUM(CASE WHEN e.duty_type = 'Invigilation' THEN 3 ELSE 0 END) AS invigilation_hours"),
            new Expression("SUM(CASE WHEN e.duty_type = 'Frisking' THEN 1 ELSE 0 END) AS frisking_hours"),
            new Expression("SUM(CASE WHEN e.duty_type = 'Squad' THEN 1.5 ELSE 0 END) AS squad_hours"),
            new Expression("SUM(CASE WHEN e.duty_type = 'Reliever' THEN 1 ELSE 0 END) AS reliever_hours"),
            new Expression("SUM(CASE WHEN e.duty_type = 'Modular' THEN 1 ELSE 0 END) AS modular_hours"),

            new Expression("
                SUM(
                    CASE e.duty_type
                        WHEN 'Invigilation' THEN 3
                        WHEN 'Frisking' THEN 1
                        WHEN 'Squad' THEN 1.5
                        WHEN 'Reliever' THEN 1
                        WHEN 'Modular' THEN 1
                        ELSE 0
                    END
                ) AS total_hours
            "),
        ])
        ->groupBy([
            'e.alloted_to',
            'ei.emp_first_name',
            'ei.emp_middle_name',
            'ei.emp_last_name',
        ])
        ->asArray();   // 🔑 IMPORTANT

    /* ===== Permissions ===== */
    if (!Yii::$app->user->can('/academics/default/exam-duties-all')) {
        $query->andWhere(['e.alloted_to' => Yii::$app->user->id]);
    }
if (isset($_POST['ExamdutyAllotment']['date_from'])) {
    
    /* ===== Date filters ===== */
   
        $query->andWhere([
            '>=',
            'e.date_exam',
            date('Y-m-d', strtotime($_POST['ExamdutyAllotment']['date_from']))
        ]);
}

    if (isset($_POST['ExamdutyAllotment']['date_to'])) {
        $query->andWhere([
            '<=',
            'e.date_exam',
            date('Y-m-d', strtotime($_POST['ExamdutyAllotment']['date_to']))
        ]);
    }

    /* ===== Duty Type ===== */
    if (isset($_POST['ExamdutyAllotment']['duty_type']) AND $_POST['ExamdutyAllotment']['duty_type']!='All') {
        $query->andWhere(['e.duty_type' => $_POST['ExamdutyAllotment']['duty_type']]);
    }

   $dataProvider = new ActiveDataProvider([
    'query' => $query,
    'pagination' => false,
    'key' => 'alloted_to',   // ✅ THIS IS THE FIX
    'sort' => [
        'attributes' => [
            'invigilation_hours',
            'frisking_hours',
            'squad_hours',
            'reliever_hours',
            'modular_hours',
            'total_hours' => [
                'asc'  => ['total_hours' => SORT_ASC],
                'desc' => ['total_hours' => SORT_DESC],
            ],
        ],
        'defaultOrder' => ['total_hours' => SORT_DESC],
    ],
]);

    return $this->render('exam-duty-hours', [
        'searchModel'  => $searchModel,
        'dataProvider'=> $dataProvider,
        'model' => $model,
    ]);
}



    public function actionExamDuties()
    {
        $searchModel = new ExamdutyAllotmentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if(Yii::$app->user->can('/academics/default/exam-duties-all'))
        {
            
        }
        else
        {
        $dataProvider->query->andWhere(['alloted_to'=>Yii::$app->getid->getId()]);    
        }
        
        $model = new ExamdutyAllotment();
        return $this->render('_examduties', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionCreate()
    {
         $model = new DeniedExamduty();
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }

        $model->attributes = $_POST['DeniedExamduty'];
        $model->sent_by = Yii::$app->getid->getId();
        $model->sent_at= new \yii\db\Expression('NOW()');
        $model->status=1;
        if($model->save())
        {
            
            $ad=\app\modules\employee\models\EmpMaster::find()->joinWith('empMasterEmpInfo')->joinWith('empMasterDepartment')->andWhere(['emp_master_user_id'=>Yii::$app->getid->getId()])->one(); 
                     
                     if($ad->empMasterEmpInfo->emp_title=='Dr.')
                     {
                         $empname="Dr. ".$ad->empMasterEmpInfo->emp_first_name." ".$ad->empMasterEmpInfo->emp_middle_name." ".$ad->empMasterEmpInfo->emp_last_name;
                     }
                     else
                     {
                     $empname=$ad->empMasterEmpInfo->emp_first_name." ".$ad->empMasterEmpInfo->emp_middle_name." ".$ad->empMasterEmpInfo->emp_last_name;    
                     }
            
$mail = new PHPMailer;

$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->Host = "smtp-relay.gmail.com";
$mail->Port = 587;
$mail->Username="cms@gift.edu.in";
$mail->Password = 'snhf lwym gpnb fuwu';

$mail->From         = 'cms@gift.edu.in';
$mail->FromName     = 'Unable to Attend Exam Duty';
$mail->AddAddress('deanexams@gift.edu.in');  // Add a recipient
$mail->AddCC('director@gift.edu.in');
$mail->AddCC('osd@gift.edu.in');
$mail->AddCC('principal@gift.edu.in');
$mail->AddCC('viceprincipal@gift.edu.in');
$mail->AddCC('deanacad@gift.edu.in');
$mail->AddCC('registrar@gift.edu.in');
$mail->AddCC('coe@gift.edu.in');
$mail->AddCC('examcell@gift.edu.in');
$mail->AddCC('diplomaexamcell@gift.edu.in');
$mail->AddCC('hr4@gift.edu.in');
$mail->AddCC('hr2@gift.edu.in');
$mail->AddCC($ad->empMasterEmpInfo->emp_email_id);
$mail->AddBCC('priyabrata@gift.edu.in');
$mail->IsHTML(true);

$mail->Subject = $empname. '('.$ad->empMasterDepartment->emp_department_name.') will not be able perform exam duty on '.Yii::$app->formatter->asDate(ExamdutyAllotment::findOne($model->master_id)->date_exam, 'dd-MM-yyyy');
$mail->WordWrap = 50;  
$mail->Body = "<b>Reason Submitted in CMS:-</b><br><br>".$model->closing_remark;

$mail->IsHTML (true);
//$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
$mail->SMTPSecure = 'tls';


 $mail->Send();
      
    
         Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Your response was recorded and intimated over e-mail to all concerned.</div>'
  );   
        }
        }
            return $this->redirect(['exam-duties']);
      
    }
    
    public function actionSubmit()
    {
         $model = new DeniedExamduty();
        if ($model->load(Yii::$app->request->post())) {
        if (Yii::$app->request->isAjax) {
                        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ActiveForm::validate($model);
            }

        $model->attributes = $_POST['DeniedExamduty'];
        $model->sent_by = Yii::$app->getid->getId();
        $model->sent_at= new \yii\db\Expression('NOW()');
        if($model->save())
        {
            
           
    
         Yii::$app->session->setFlash('msg', '
     <div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Your response was recorded.</div>'
  );   
        }
        }
            return $this->redirect(['exam-duties']);
      
    }
    
    public function actionDenyExamduty($id)
    {
        
        $model=new DeniedExamduty();
       
         return $this->renderAjax('deny_examduty', [
            'model' => $model,
            'id' => $id,
            ]);   
       
       
        
    }
     public function actions()
   {
       return ArrayHelper::merge(parent::actions(), [
           'attendanceupdate' => [                                       // identifier for your editable action
               'class' => EditableColumnAction::className(),     // action class name
               'modelClass' => ExamdutyAllotment::className(),                // the update model class
               'outputValue' => function ($model, $attribute, $key, $index) {
                    $fmt = Yii::$app->formatter;
                    $value = $model->$attribute;                 // your attribute value
                    if ($attribute === 'status') {           // selective validation by attribute
                    
                        return $value;
                        
                            // return formatted value if desired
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
