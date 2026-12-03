<?php

namespace app\modules\academics\controllers;

use Yii;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
use app\modules\course\models\SectionDefined;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\Tablesheetfloormanager;
use app\modules\academics\models\TablesheetfloormanagerSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Json;

/**
 * CourseoutcomeController implements the CRUD actions for Courseoutcome model.
 */
class IrregularityController extends Controller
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
     * Lists all Courseoutcome models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TablesheetfloormanagerSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['or',['<>','is_late',''],['<>','is_early',''],['<>','abnormality_observed','']])->orWhere(['and',
           ['class_cancelled'=>1],['reason'=>'No Faculty Present']]);
        
        
        $model = new Tablesheetfloormanager();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
        ]);
    }
    
    public function actionExplanation($fac_id,$date_id)
    {
        
        $content="";
        
        $explanationreasons=Tablesheetfloormanager::find()->andWhere(['faculty_present'=>$fac_id])->andWhere(['today_date'=>$date_id])->all();
        
        if(isset($explanationreasons))
        {
            
            $reason1="";
            $reason2="";
            $reason3="";
            $reason4="";
            
            $emp_m_info_id=EmpMaster::findOne(['emp_master_user_id'=>$fac_id])->emp_master_emp_info_id;
            
            $content.= 
"<div style=\"color: #333333; font-family: 'Lucida Sans Unicode', 'Lucida Grande', sans-serif;\">To,<br><br><strong>".EmpInfo::findOne($emp_m_info_id)->emp_title." ".EmpInfo::findOne($emp_m_info_id)->emp_first_name.' '.EmpInfo::findOne($emp_m_info_id)->emp_middle_name.' '.EmpInfo::findOne($emp_m_info_id)->emp_last_name."</strong>";
if(EmpInfo::findOne($emp_m_info_id)->emp_gender=='MALE')
{
$content.= "<br><br>Sir,<br>";    
}
else if(EmpInfo::findOne($emp_m_info_id)->emp_gender=='FEMALE')
{
$content.= "<br><br>Madam,<br>";    
}
else
{
$content.= "<br><br>Sir/Madam,<br>";        
}

 $content.= "The following irregularities attributable to you is observed on the time, date and place mentioned below.<br><br><strong>Date: ".Yii::$app->formatter->asDate($date_id, 'dd-MM-yyyy')."</strong><br><br>"; 
            $content.= "<table style='border: 2px solid #A40808;
  background-color: #EEE7DB;
  width: 90%;
  text-align: center;
  border-collapse: collapse;'>
  <thead style='background: #A40808; font-size: 19px;
  font-weight: bold;
  color: #FFFFFF;
  text-align: center;
  border-left: 2px solid #A40808;'>
<tr>
<th>Class</th>
<th>Room No.</th>
<th>Time</th>
<th>Type of Irregularities</th>
<th>Remarks</th>
</tr>
</thead>
<tfoot style='font-size: 13px;
  font-weight: bold;'>
  ";
  
  $xx="0";
            foreach($explanationreasons as $exp)
            {
                $xx++;
                if($xx%2=='0')
                {
                    $bgcolor='#F5C8BF';
                }
                else
                {
                   $bgcolor='#FFFFFF'; 
                }
                $sem="";
                if($exp->semester_tt=='1'){$sem=$exp->semester_tt."<sup>ST</sup>";}
                else if($exp->semester_tt=='2'){$sem=$exp->semester_tt."<sup>ND</sup>";}
                else if($exp->semester_tt=='3'){$sem=$exp->semester_tt."<sup>RD</sup>";}
                else{$sem=$exp->semester_tt."<sup>TH</sup>";}
                $sect=="";
                if($exp->sectionhousetype_tt=='H'){$sect=HouseDefined::findOne($exp->sectionhousename_tt)->section_name;}
                if($exp->sectionhousetype_tt=='S'){$sect=SectionDefined::findOne($exp->sectionhousename_tt)->section_name;}
                
                
                if($exp->class_cancelled=='1' AND $exp->reason=='No Faculty Present')
                {
                    
                    
                 $content.= "<tr bgcolor='$bgcolor'><td>".$sem." SEM/".$sect."</td><td>".$exp->room_occupied."</td><td>".$exp->timefrom." - ".$exp->timeto."</td><td>Academic</td><td>Not Present in Class</td></tr>";  
                }
                if($exp->is_late<>'')
                {
                 $content.= "<tr bgcolor='$bgcolor'><td>".$sem." SEM/".$sect."</td><td>".$exp->room_occupied."</td><td>".$exp->timefrom." - ".$exp->timeto."</td><td>Academic</td><td>Late to Class by ".$exp->is_late." minutes</td></tr>";   
                }
                if($exp->is_early<>'')
                {
                $content.="<tr bgcolor='$bgcolor'><td>".$sem." SEM/".$sect."</td><td>".$exp->room_occupied."</td><td>".$exp->timefrom." - ".$exp->timeto."</td><td>Academic</td><td>Left from Class before ".$exp->is_early." minutes</td></tr>";  
                }
                if($exp->abnormality_observed<>'')
                {
                $content.="<tr bgcolor='$bgcolor'><td>".$sem." SEM/".$sect."</td><td>".$exp->room_occupied."</td><td>".$exp->timefrom." - ".$exp->timeto."</td><td>Academic</td><td>".$exp->abnormality_observed."</td></tr>";  
                }
            
            }

            $content.= "</tfoot></table><br><br>";
            
 

 
$content.="

You are requested to please intimate the reason(s)for such lapse within 24 hours of issuing this communication to Principal with copies to all addressees of this communication.<br><br>

 If the observation is due to mistakes of facts or understanding of the concerned person(s), the same may please be intimated.

 <br><br>

If you fail to respond to this mail, it shall be presumed that this lapse is intentional and wilful, and records shall be maintained accordingly. 

 <br><br>

 Thanking you,<br>
 PIC (Academics),<br>
 Academic Section</div>";
 
 
 
 if(EmpInfo::findOne($emp_m_info_id)->emp_email_id<>'')
 {
   Yii::$app->mailer->compose()
    ->setFrom(EmpInfo::findOne(EmpMaster::findOne(['emp_master_user_id'=>Yii::$app->getid->getId()])->emp_master_emp_info_id)->emp_email_id)
    ->setTo(EmpInfo::findOne($emp_m_info_id)->emp_email_id)
    ->setCc(['director@gift.edu.in','principal@gift.edu.in','ao_hr@gift.edu.in','deanacad@gift.edu.in','hr2@gift.edu.in','manoranjan.mishra@gift.edu.in','senioracademicadvisor@gift.edu.in'])
    ->setSubject('Irregularity observed in your class ## Please intimate reasons, if any.')
    ->setTextBody('Plain text content')
    ->setHtmlBody($content)
    ->send();  
    
    Yii::$app->session->setFlash('msg', '<div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Explanation Issued.</div>'
  );
        return $this->redirect(['index']);
        
 }
 else
 {
   
    Yii::$app->session->setFlash('msg', '<div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Email ID not found. Explanation sending failed.</div>'
  );
        return $this->redirect(['index']);  
 }
 
        }
        
    }



 public function actionReexplanation($fac_id,$date_id)
    {
        
        $content="";
        
        $explanationreasons=Tablesheetfloormanager::find()->andWhere(['faculty_present'=>$fac_id])->andWhere(['today_date'=>$date_id])->all();
        
        if(isset($explanationreasons))
        {
            
           $emp_m_info_id=EmpMaster::findOne(['emp_master_user_id'=>$fac_id])->emp_master_emp_info_id;
            
            $content.= 
"<div style=\"color: #333333; font-family: 'Lucida Sans Unicode', 'Lucida Grande', sans-serif;\">To,<br><br><strong>".EmpInfo::findOne($emp_m_info_id)->emp_title." ".EmpInfo::findOne($emp_m_info_id)->emp_first_name.' '.EmpInfo::findOne($emp_m_info_id)->emp_middle_name.' '.EmpInfo::findOne($emp_m_info_id)->emp_last_name."</strong>";
if(EmpInfo::findOne($emp_m_info_id)->emp_gender=='MALE')
{
$content.= "<br><br>Sir,<br>";    
}
else if(EmpInfo::findOne($emp_m_info_id)->emp_gender=='FEMALE')
{
$content.= "<br><br>Madam,<br>";    
}
else
{
$content.= "<br><br>Sir/Madam,<br>";        
}

 $content.= "Some irregularities were observed against your on <strong>".Yii::$app->formatter->asDate($date_id, 'dd-MM-yyyy')."</strong> and was communicated to you through my mail dated  <strong>".Yii::$app->formatter->asDate($date_id, 'dd-MM-yyyy')."</strong>.<br><br>"; 
 
 $content.="
<br><br><font color='red'>It appears that you have choosen not to reply to that mail.</font><br> 

Hence this reminder mail. 
<br><br>
As per rules, if you don't reply with in 48 hours of this reminder mail, it shall be presumed that you don't have anything to explain and it shall be presumed that the observed irregularities are true. The HR shall take out a print of the original observations and keep it in your personnel file for record.
<br><br>
This is for your kind information. 

 <br><br>

 Thanking you,<br>
 PIC (Academics),<br>
 Academic Section</div>";
 
 if(EmpInfo::findOne($emp_m_info_id)->emp_email_id<>'')
 {
   Yii::$app->mailer->compose()
    ->setFrom(EmpInfo::findOne(EmpMaster::findOne(['emp_master_user_id'=>Yii::$app->getid->getId()])->emp_master_emp_info_id)->emp_email_id)
    ->setTo(EmpInfo::findOne($emp_m_info_id)->emp_email_id)
    ->setCc(['director@gift.edu.in','principal@gift.edu.in','ao_hr@gift.edu.in','deanacad@gift.edu.in','hr2@gift.edu.in','manoranjan.mishra@gift.edu.in','priyabrata@gift.edu.in'])
    ->setSubject('Irregularity observed - Reminders!!')
    ->setTextBody('Plain text content')
    ->setHtmlBody($content)
    ->send();  
    
    Yii::$app->session->setFlash('msg', '<div class="alert alert-success alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Success! </strong> Re Explanation Issued.</div>'
  );
        return $this->redirect(['index']);
        
 }
 else
 {
   
    Yii::$app->session->setFlash('msg', '<div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> Email ID not found. Re Explanation sending failed.</div>'
  );
        return $this->redirect(['index']);  
 }
 
        }
        
    }
   
    protected function findModel($id)
    {
        if (($model = Tablesheetfloormanager::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
