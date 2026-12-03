<?php
namespace app\modules\academics\controllers;
use yii\web\Controller;
use Yii;
use app\modules\employee\models\EmpMasterSearch;
use app\modules\student\models\StuMasterSearch;
use app\modules\student\models\StuMaster;
use app\modules\sms\models\Sms;
use app\modules\sms\models\SmsSearch;
use app\modules\employee\models\EmpMaster;
use app\modules\student\models\StuMasterspecialforattendancereport;
use app\modules\student\models\StuInfo;
use app\modules\employee\models\EmpInfo;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\SectionDefined;
use app\modules\course\models\SectionMaster;
use app\modules\student\models\StuGuardians;
use app\modules\academics\models\AutonomousMarks;
use app\modules\academics\models\UniversitySubjects;
use app\models\City;
use yii\widgets\ActiveForm;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use kartik\grid\EditableColumnAction;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use yii\filters\VerbFilter;
use Mpdf\Mpdf;
class FreezeController extends Controller
{
     public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'tabulation-pdf' => ['post'],
                    'provisional-certificate' => ['post'],
                ],
            ],
        ];
    }
    
    public function actionProvisionalCertificate()
    {
        if (isset($_POST['stu']))
        {
            $stuMast=StuMaster::findOne(['stu_master_id'=>$_POST['stu']]);
            $stuInf=StuInfo::findOne(['stu_info_stu_master_id'=>$_POST['stu']]);
            $title=$stuInf->stu_unique_id."_".$stuInf->stu_first_name."_".$stuInf->stu_middle_name."_".$stuInf->stu_last_name;
            $stuMast=StuMaster::findOne($_POST['stu']);
            $batch=Batches::findOne($stuMast->stu_master_batch_id);
            $lastyear = date('Y',strtotime($batch->end_date . "-1 year"));
            
            $bySem=AutonomousMarks::find()->select('semester')->distinct()->andWhere(['stu_id'=>$_POST['stu']])->count();
            $x=0;
            if($stuMast->stu_master_course_id==1 AND $bySem==8)
            {
                $x++;
         }
else if($stuMast->stu_master_course_id==6 AND $bySem==6)
            {
                $x++;
         }

else if(($stuMast->stu_master_course_id==2 OR $stuMast->stu_master_course_id==3 OR $stuMast->stu_master_course_id==4 OR $stuMast->stu_master_course_id==5 OR $stuMast->stu_master_course_id==7 OR $stuMast->stu_master_course_id==8 OR $stuMast->stu_master_course_id==9 OR $stuMast->stu_master_course_id==10) AND $bySem==4)
            {
                $x++;
         }

if($x>0)
{
    $c_name=strtoupper(Courses::findOne($stuMast->stu_master_course_id)->course_name);
    $s_name="";
    if($stuMast->stu_master_course_id==3)
          {
          $s_name=SectionDefined::findOne([$stuMast->stu_master_section_id])->section_name;
          }
    else
          $s_name=SectionMaster::findOne($stuMast->stu_master_branch_id)->section_master_name;
          
          $studentname=strtoupper($stuInf->stu_first_name)." ".strtoupper($stuInf->stu_middle_name)." ".strtoupper($stuInf->stu_last_name);
          $regdno=$stuInf->stu_unique_id;
          
         $serial=$stuMast->stu_master_user_id;
          
          $title = Yii::t('fees', "Provisional Certificate of ").$studentname.' : '.Yii::$app->dateformatter->getDateDisplay(date('d-m-Y'));
        
         $html="<p style='position: absolute; top: 129px; color: #555; font-weight: 700; mix-blend-mode: multiply;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0".$serial."</p>
         
       <table width='100%'><tr><th><h5>&nbsp;</h5><br><br><br><br><br><br><center><h1 style='font-size: 35px; font-family:lucida;letter-spacing: 0px;'>Provisional Certificate</h1></center></th></tr></table><br><br><br><table width='100%'><tr><th><br><center><h1 style='font-size: 30px; font-family: verdana;'>".$studentname."</h1></center></th></tr></table><br><br><table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'>Registration No. ".$regdno."</h1></center></th></tr></table><br><table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'>of</h1></center></th></tr></table><br><table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'>GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR</h1></center></th></tr></table><br><table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana; font-weight:normal;'>has successfully completed the prescribed requirements<br>for the award of</h1></center></th></tr></table><br><table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'>".$c_name."</h1></center></th></tr></table>";  
         
          if($stuMast->stu_master_course_id==2){}
          else if($stuMast->stu_master_course_id==3)
          {
          $html.="<br><table width='100%'><tr><th><center><h1 style='font-size: 16px; font-family: verdana; font-weight:normal;'>in</h1></center></th></tr><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'><br>Dual Specialization in ".SectionDefined::findOne([$stuMast->stu_master_section_id])->section_name."</h1></center></th></tr></table>";
          }
          else
          {
          $html.="<br><table width='100%'><tr><th><center><h1 style='font-size: 16px; font-family: verdana; font-weight:normal;'>in</h1></center></th></tr><tr><th><h1 style='font-size: 17px; font-family: verdana;'><br>".SectionMaster::findOne($stuMast->stu_master_branch_id)->section_master_name."</h1></center></th></tr></table>";
          
         
          }
          
         
         $batch=Batches::findOne($stuMast->stu_master_batch_id);
            $lastyear = date('Y',strtotime($batch->end_date . "-1 year"));
            $lastyearplusone = substr(date('Y',strtotime($batch->end_date)),-2) ;
            
         $html.="<table width='100%'><tr><th><center><h1 style='font-size: 20px; font-family: verdana;'><br>in the academic year ".$lastyear." - ".$lastyearplusone."</h1></center></th></tr></table><br><br><br><p style='font-size: 12px; font-family: verdana; font-weight:normal;'>The Medium of Instruction is English.</p>";
         
         $html.="<p style='position: absolute; bottom: 23px;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;22-07-2024</p>";
         
       $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];
$mpdf = new mPDF(
    [
        'tempDir' => __DIR__ . '/upload',
        'fontDir' => array_merge($fontDirs, [
            __DIR__ . '/fonts'
        ]),
        'fontdata' => $fontData + [
            'marinto' => [
                'R' => 'marinto.ttf',
                'I' => 'marinto.ttf',
            ],
        ],
       // 'default_font' => 'marinto'
    ]
);
        
   // $html = $this->renderPartial('print-provisional-sheet', [
            //        'title'=>$title,
             //       ]);
$mpdf->SetDocTemplate('rovisi-onal.pdf',true);
// Do not add page until page template set, as it is inserted at the start of each page
$mpdf->AddPage();

        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
      //  $mpdf->WriteHTML('<watermarkimage src='.$imgSrc.' alpha="0.33" size="50,30"/>');
        //$mpdf->showWatermarkImage = true;
        
        
        $mpdf->WriteHTML($html);
        $mpdf->Output($title.'.pdf', "I");
}
else
{
    
}
       
        }
        
    }
    
     public function actionMarksheetDownload()
    {
   $param1 = Yii::$app->request->post('yr');
   $param2 = Yii::$app->request->post('stu');
   
 
   if(isset($param1) AND isset($param2))
   {
    $stuData=StuMaster::findOne($param2);
    $title = Yii::t('fees', "Marksheet of ").$stuData->stuMasterStuInfo->name.' : '.Yii::$app->dateformatter->getDateDisplay(date('d-m-Y'));
        $html = $this->renderPartial('print-mark-sheet', [
                    'title'=>$title,
                    'yr'=>$param1,
                    'stuData'=>$stuData,
                    
                ]);
                
         $imgSrc="gift-college-logo.png";
        $mpdf = new mPDF(['utf-8', 'A4',0,'',15,15,25,16,4,9,'P']);
    
$mpdf->SetDocTemplate('rade-heet.pdf',true);
// Do not add page until page template set, as it is inserted at the start of each page
$mpdf->AddPage();

        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
      //  $mpdf->WriteHTML('<watermarkimage src='.$imgSrc.' alpha="0.33" size="50,30"/>');
        $mpdf->showWatermarkImage = true;
        
        
        $mpdf->WriteHTML($html);
        $mpdf->SetDocTemplate('cert-exp-note.pdf',true);
// Do not add page until page template set, as it is inserted at the start of each page
$mpdf->AddPage();
        $mpdf->Output($title.'.pdf', "I");
           
   }
   else
   {
    return $this->redirect(['tabulation']); 
   }
   
    }
   
    public function actionTabulationPdf()
    {
        if (isset($_POST['stu']))
        {
            $stuMast=StuMaster::findOne(['stu_master_id'=>$_POST['stu']]);
            $stuInf=StuInfo::findOne(['stu_info_stu_master_id'=>$_POST['stu']]);
            $title=$stuInf->stu_unique_id."_".$stuInf->stu_first_name."_".$stuInf->stu_middle_name."_".$stuInf->stu_last_name;
            $stuMast=StuMaster::findOne($_POST['stu']);
            $batch=Batches::findOne($stuMast->stu_master_batch_id);
            $lastyear = date('Y',strtotime($batch->end_date . "-1 year"));
            if($stuMast->stu_master_course_id=='4')
            {
          $html=" 
            <style>
    table, table td, table th {
        font-size: 10px;
        line-height:0.95em;
        text-align:center;
    }
</style>";}
else if($stuMast->stu_master_course_id=='2')
            {
          $html=" 
            <style>
    table, table td, table th {
        font-size: 9px;
        line-height:0.95em;
        text-align:center;
    }
</style>";}

else if($stuMast->stu_master_course_id=='3')
            {
          $html=" 
            <style>
    table, table td, table th {
        font-size: 9px;
        line-height:0.95em;
        text-align:center;
    }
</style>";}

else if($stuMast->stu_master_course_id=='7')
            {
          $html=" 
            <style>
    table, table td, table th {
        font-size: 9px;
        line-height:0.95em;
        text-align:center;
    }
</style>";}

          $html.="<div class='content-box'><table style='border-collapse:collapse; font-family: Arial' autosize=\"1\">";
          
           $imgSrc="gift-college-logo.png";
           $imgSrcOpacity="output-opacity.png";
           

          $html.="<tr>
          <td colspan='2' rowspan='7' style='border: none;'>
          <img src=\"$imgSrc\" width='70'>
          </td>
          <td colspan='13' style='text-align: left; border: none;'>
          &nbsp;
          <br>
          <h1 style=\"font-size: 1.7em;\">GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR</h1><br><p style=\"font-size: 1em;\">(Affiliated to Biju Patnaik University of Technology, Odisha)</p><br><br><p style='font-size:12px;'><strong>Tabulation Register (Student Wise) for passing out year ".$lastyear." - ".date('Y', strtotime($batch->end_date))."</strong></p></td></tr>"; 
             
          $html.="
          <tr><th colspan='14' style='text-align: left; border: none;'>&nbsp;</th></tr>";
          
        $html.="<tr><th colspan='2' style='border: none; text-align: left;'>College Code:</th><th colspan='12' style='border: none; text-align: left;'><table width='100%'><tr><th style='border: none; text-align: left;'>298</th><th style='border: none; text-align: center;'>College Name: GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR</th></tr></table></th></tr>";
        
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Course: </th><th colspan='12' style='border: none; text-align: left;'>".strtoupper(Courses::findOne($stuMast->stu_master_course_id)->course_name)."</th></tr>";
          if($stuMast->stu_master_course_id==2){ $html.="<tr><th colspan='2' style='border: none; text-align: left;'></th><th colspan='12' style='border: none; text-align: left;'></th></tr>";}
          else if($stuMast->stu_master_course_id==3)
          {
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Specialization: </th><th colspan='12' style='border: none; text-align: left;'>".SectionDefined::findOne([$stuMast->stu_master_section_id])->section_name."</th></tr>";
          }
          else
          {
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Specialization: </th><th colspan='12' style='border: none; text-align: left;'>".SectionMaster::findOne($stuMast->stu_master_branch_id)->section_master_name."</th></tr>";
          }
          $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Name of the Student: </th><th colspan='12' style='border: none; text-align: left;'>".strtoupper($stuInf->stu_first_name)." ".strtoupper($stuInf->stu_middle_name)." ".strtoupper($stuInf->stu_last_name)."</th></tr>";
           $html.="<tr><th colspan='2' style='border: none; text-align: left;'>Registration No.:</th><th colspan='12' style='border: none; text-align: left;'>".$stuInf->stu_unique_id."</th></tr>";
         
          
          
           
            
           $bySem=AutonomousMarks::find()->select('semester')->distinct()->andWhere(['stu_id'=>$_POST['stu']])->orderBy(['semester'=>SORT_ASC])->all();
           $creditallsum=0;
           $sgpasum=0;
           $cgpa=0;
                       
           if(isset($bySem))
           {
               foreach($bySem as $s)
               {
                   $marksecured=0;
                   $totalcredit=0;
                   $fullmark=0;
                   if($s->semester==1){$semprint="I";}
                   else if($s->semester==2){$semprint="II";}
                   else if($s->semester==3){$semprint="III";}
                   else if($s->semester==4){$semprint="IV";}
                   else if($s->semester==5){$semprint="V";}
                   else if($s->semester==6){$semprint="VI";}
                   else if($s->semester==7){$semprint="VII";}
                   else if($s->semester==8){$semprint="VIII";}
                   $html.="<tr><th colspan=\"17\" style='text-align: left; border-left:0px;'><br>&nbsp;&nbsp;Semester - ".$semprint."<br>&nbsp;</th></tr>";
                   $theory=AutonomousMarks::find()->andWhere(['stu_id'=>$_POST['stu'],'semester'=>$s->semester,'subject_type'=>'T'])->all();
                   $laboratory=AutonomousMarks::find()->andWhere(['stu_id'=>$_POST['stu'],'semester'=>$s->semester,'subject_type'=>'L'])->all();
                   $sgpa=AutonomousMarks::find()->andWhere(['stu_id'=>$_POST['stu'],'semester'=>$s->semester])->andWhere(['subject_type'=>NULL])->one();
                   if(isset($theory) or isset($laboratory))
                   {
                       $sl=0;
                     

                       
                       foreach($theory as $t)
                       {
                           if(isset($t->sub_name))
                           {
                           $sname = $t->sub_name;   
                           }
                           else
                           {
                            $s_name = UniversitySubjects::find()->andWhere(['subject_code'=>$t->subject_code])->One();
                            if(isset($s_name))
                            $sname=$s_name->subject_name;
                            else
                            $sname='-';
                           }
                           $sl++;
                       if($sl==1)
                       {
                           if(($stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3||$stuMast->stu_master_course_id==7) AND $s->semester==4)
                           {
                           $html.="<tr><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>Sr. No</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject Code</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CR</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T/P</th><th colspan='7' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Assessment Parameters</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESE<br>(100)</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TM</th><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>GRADE</th></tr>";    
                           }
                           else
                           $html.="<tr><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>Sr. No</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject Code</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CR</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T/P</th><th colspan='7' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Assessment Parameters</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESE<br>(100)</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TM</th><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>GRADE</th></tr>";
                           if($stuMast->stu_master_course_id==4)
                           {
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ST&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(50)</th></tr>";
                           }
                           else if(($stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3||$stuMast->stu_master_course_id==7))
                           {
                           $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>MSE&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>SSP&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>QZ&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ST&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AS&nbsp;&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(5)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(50)</th></tr>";
                           }
                       }
                       if($stuMast->stu_master_course_id==4)
                           {
                       unset($internal);
                       unset($finalmark);
                       $internal=$t->mid_sem+$t->subject_specific_project+$t->quiz+$t->surprise_test+$t->assignment+$t->attendance;
                       $finalmark=$t->end_sem+$internal;
                       if($s->semester==2)
                       {
                         $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->mid_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->subject_specific_project)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->quiz)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->surprise_test)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->assignment)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->attendance)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                       }
                       else
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->mid_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->subject_specific_project)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->quiz)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->surprise_test)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->assignment)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->attendance)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                           }
                           
                           ###### FOR MCA
                           
                            if(($stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3||$stuMast->stu_master_course_id==7))
                           {
                       unset($internal);
                       unset($finalmark);
                       $internal=$t->mid_sem+$t->subject_specific_project+$t->quiz+$t->surprise_test+$t->assignment+$t->attendance;
                       $finalmark=$t->end_sem+$internal;
                      
                           if($s->semester==2)
                       {
                           if($t->subject_code=='MC-T-SC-205')
                           {
                            
                         $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->end_sem)?round($t->end_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                         $fullmark+=100;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);   
                           }
                           else
                           {
                         $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                         $html.=is_numeric($t->end_sem)?round($t->end_sem):'-';
                         $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                         $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                           }
                       }
                        else if($s->semester==4 AND ($t->subject_code=='MC-T-OO-401' OR $t->subject_code=='MB-T-OO-401'))
                       {
                         $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                        
                          $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                         
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                          $html.=is_numeric($t->end_sem)?round($t->end_sem):'-';
                          $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";  
                         $fullmark+=100;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                       }
                       else
                       {
                           if($t->subject_code=='MC-T-SC-105')
                               
                              {
                                  $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=100;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                              }
                              else
                              {
                                  if(isset($t->end_sem))
                                  {
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($t->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);
                                  }
                                  else
                                  {
                                   $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".$sname."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$t->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->mid_sem)?round($t->mid_sem):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->subject_specific_project)?round($t->subject_specific_project):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->quiz)?round($t->quiz):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->surprise_test)?round($t->surprise_test):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->assignment)?round($t->assignment):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>";
                           $html.=is_numeric($t->attendance)?round($t->attendance):'-';
                           $html.="</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($internal)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($finalmark)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>150</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$t->grade."</td></tr>";
                            $fullmark+=150;
                           $marksecured+=$finalmark;
                           $totalcredit+=$t->subject_credit;
                           unset($internal);
                           unset($finalmark);    
                                  }
                              }
                       }
                           }
                           ## MCA END
                       }
                       $sl2=0;
                       foreach($laboratory as $l)
                       {$sl++;
                       $sl2++;
                       if($sl==1 AND $sl2==1)
                       {
                       $html.="<tr><th rowspan='2' style='border-top:0.04% solid #000; border-left:0.04% solid #000;'>Sr. No</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Subject Code</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>CR</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>T/P</th><th colspan='7' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>Assessment Parameters</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESE<br>(100)</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO</th><th rowspan='2' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TM</th><th rowspan='2' style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>GRADE</th></tr>";
                       if($l->subject_code!='MT-CC-P-PS-303' AND $l->subject_code!='MT-P-PS-401' AND $l->subject_code!='MT-P-PS-402')
                            {
                        $html.="<tr><th></th><th></th><th></th><th></th><th></th><th></th><th>TO(*)</th></tr>";
                            }
                       
                       }
                       if($stuMast->stu_master_course_id==4)
                           {
                            if($l->subject_code=='MT-CC-P-PS-303')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PP<br>(60)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>";    
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PP<br>(60)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                            }
                            else if($l->subject_code=='MT-P-PS-401')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PA<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(400)</th></tr>";    
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PA<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PRRP<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(400)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>"; 
                            }
                             else if($l->subject_code=='MT-P-PS-402')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>"; 
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>"; 
                            
                            }
                            else if($sl2==1 AND $sl>1)
                            {
                              
                              $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>DPVV<br>(40)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>LR&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESLE<br>(30)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                            }
                             if($l->subject_code=='MT-CC-P-PS-303')
                            {
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->presentation)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->projectreport)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->viva)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;
                            }
                             else if($l->subject_code=='MT-P-PS-401')
                            {
                           $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->presentation)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->projectreport)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>400</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=400;
                            }
                            else if($l->subject_code=='MT-P-PS-402')
                            {
                           $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->viva)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000;border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;
                            }
                            else
                            {
                               
      
   $attn=0;
   if(isset($l->end_sem))
   $attn=$l->end_sem/10;
   $attn=round($attn);
   $restmark=0;
   $for40mark=0;
   $for20mark=0;
   $for30mark=0;
   if(isset($l->end_sem))
   {
   $restmark+=$l->end_sem-$attn;
    //there are 3 parts with ratio 40:20:30 i.e total 90
   $for40mark=round((40/90)*$restmark);
   $for20mark=round((20/90)*$restmark);
   $for30mark=$restmark-($for40mark+$for20mark);
   }


                           $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for40mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for20mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for30mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$attn."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;
                            }
                           $totalcredit+=$l->subject_credit;
                           $marksecured+=$l->end_sem;
                           
                           
                           }
                           
                          ###### MCA LAB START
                          
                           else if(($stuMast->stu_master_course_id==2||$stuMast->stu_master_course_id==3||$stuMast->stu_master_course_id==7))
                           {
                            if($l->subject_code=='MC-P-PJ-404')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PP<br>(60)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(300)</th></tr>";    
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PP<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(300)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(300)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                            }
                            else if($l->subject_code=='MT-P-PS-401')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PA<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PR<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(400)</th></tr>";    
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PA<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>PRRP<br>(200)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(400)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>"; 
                            }
                             else if($l->subject_code=='MC-P-PS-403')
                            {
                                if($sl==1)
                            $html.="<tr><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th></tr>"; 
                            else
                            $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>VV<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>&nbsp;&nbsp;&nbsp;&nbsp;</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>"; 
                            
                            }
                            else if($sl2==1 AND $sl>1)
                            {
                              
                              $html.="<tr><th colspan='5' style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>DPVV<br>(40)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>LR&nbsp;&nbsp;<br>(20)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>ESLE<br>(30)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>AT&nbsp;<br>(10)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>TO&nbsp;&nbsp;<br>(100)</th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;'></th><th style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'></th></tr>";  
                            }
                             if($l->subject_code=='MC-P-PJ-404')
                            {
                                if(isset($l->end_sem))
                                {
                                $a=round($l->end_sem/3);
                                $b=round(round($l->end_sem)-(2*$a));
                                
                           $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$a."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$b."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$a."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>300</td><td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=300;
                                }
                                else
                                {
                                $html.="<tr><td style='border-top:0.04% solid #000; border-left:0.04% solid #000'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>300</td><td style='border-top:0.04% solid #000; border-left:0.04% solid #000; border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=300;    
                                }
                            }
                             else if($l->subject_code=='MT-P-PS-401')
                            {
                           $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->presentation)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->projectreport)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>400</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;border-right:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=400;
                            }
                            else if($l->subject_code=='MC-P-PS-403')
                            {
                                if(isset($l->end_sem))
                                {
                           $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000;border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;
                                }
                                else
                                {
                              $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000;border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;      
                                }
                            }
                            else
                            {
                               
      if(isset($l->end_sem) && $l->end_sem>100){$l->end_sem=100;}
   $attn=0;
   if(isset($l->end_sem))
   $attn=$l->end_sem/10;
   $attn=round($attn);
   $restmark=0;
   $for40mark=0;
   $for20mark=0;
   $for30mark=0;
   if(isset($l->end_sem))
   {
   $restmark+=$l->end_sem-$attn;
    //there are 3 parts with ratio 40:20:30 i.e total 90
   $for40mark=round((40/90)*$restmark);
   $for20mark=round((20/90)*$restmark);
   $for30mark=$restmark-($for40mark+$for20mark);
   }

    if(isset($l->end_sem))
   {
                           $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for40mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for20mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$for30mark."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$attn."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".round($l->end_sem)."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;
   }
   else
   {
   $html.="<tr><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$sl."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000; text-align:left;'>".UniversitySubjects::findOne(['subject_code'=>$l->subject_code])->subject_name."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_code."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>".$l->subject_credit."</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>P</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>-</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>0</td><td style='border-top:0.04% solid #000;border-left:0.04% solid #000;'>100</td><td style='border-top:0.04% solid #000; border-right:0.04% solid #000;border-left:0.04% solid #000;'>".$l->grade."</td></tr>";
                           $fullmark+=100;    
   }
                            }
                           $totalcredit+=$l->subject_credit;
                           $marksecured+=$l->end_sem;
                           
                           
                           }
                          ##MCA LAB END
                           
                           
                       }
                       $creditallsum+=$totalcredit;
                       $sgpasum+=$sgpa->sgpa*$totalcredit;
                       if($creditallsum>0)
                       $cgpa=round(($sgpasum/$creditallsum),2);
                       $html.="<tr><th colspan='2' style='border-top:0.04% solid #000;'>Total Credit:&nbsp;".$totalcredit."</th><th colspan='5' style='border-top:0.04% solid #000;'>SGPA:&nbsp;".$sgpa->sgpa."</th><th colspan='4' style='border-top:0.04% solid #000;'>CGPA:&nbsp;".$cgpa."</th><th colspan='3' style='text-align:right;border-top:0.04% solid #000;'>Total:&nbsp;&nbsp;&nbsp;".round($marksecured)."&nbsp;&nbsp;&nbsp;</th><th colspan='2' style='text-align:left;border-top:0.04% solid #000;'>&nbsp;&nbsp;".round($fullmark)."</th></tr>";
                       
                        
                       unset($marksecured);
                       unset($fullmark);
                       unset($totalcredit);
                   }
               }
           }
           $html.="<tr><td colspan='17' style='text-align:left;'>&nbsp;</td></tr>";
           $html.="<tr><td colspan='17' style='text-align:left;'>&nbsp;</td></tr>";
           $html.="<tr><td colspan='17' style='text-align:left;'>&nbsp;</td></tr>";
            $html.="<tr><th colspan='17' style='text-align:center;'><table width='100%' align='center'><tr><th width='25%'>Verified By<br>(Asst. Controller of Exams)</th><th width='25%'>Controller of Examinations</th><th width='25%'>Dean Examinations</th><th width='25%' style='text-align:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Principal</th></tr></table></th></tr>";
           
           $html.="<tr><td colspan='17' style='text-align:left;'>&nbsp;</td></tr>";
          
           $html.="<tr><td colspan='17' style='text-align:left;'><i><b>Abbreviations:-</b><br>CR- Subject Credit, T- Theory, P- Practical, MSE- Mid Semester Examination, ESE- End Semester Examination, SSP- Subject Specific Project, QZ- Quiz Test, ST- Surprise Test, AS- Assignment Test, AT- Attendance, TO- Total Obtained Mark, TM- Total Maximum Mark, DPVV- Daily Performance & Viva Voce , LR- Laboratory Record, ESLE- End Semester Laboratory Examination, PP- Project Presentation, PR- Project Report, VV- Viva Voce, PA- Project Assessment ,CGPA- Cummulative Grade Point Average, SGPA- Semester Grade Point Average.</i> </td></tr>";
           $html.="</table></div></pagebreak>";
      
      
        $mpdf = new mPDF(['utf-8', 'A3',0,'',15,15,25,16,4,9,'P']);
        //$mpdf = new mPDF(['utf-8', 'A3',0.001,'',0.001,0.001,0.001,0.001,0.001,0.001,'P']);
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        $mpdf->AddPageByArray([
    'margin-left' => '7',
    'margin-right' => '3',
    'margin-top' => '10',
    'margin-bottom' => '2',
]);


        $mpdf->WriteHTML('<watermarkimage src='.$imgSrcOpacity.' alpha="0.2" size="50,50"/>');
       // $mpdf->WriteHTML('<watermarkimage src='.$imgSrc.' alpha="0.0009" size="75,75"/>');
        $mpdf->showWatermarkImage = true;
        $mpdf->WriteHTML($html);
        $mpdf->Output($title.'.pdf', "I");
        }
        
    }
    public function actionTabulation()
    {
        $student_data = $selected_list = [];
    	$model = new StuMasterspecialforattendancereport();
    	$info = new StuInfo();

        if($model->load(Yii::$app->request->post()))
        {
             if (empty($model->report_batch_id)){
             \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
                    return $this->redirect(['tabulation']);
            }
          

            if(empty($model->report_section_id))
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section/House.')."</b>");
                    return $this->redirect(['tabulation']);
            }
        
        

            if (Yii::$app->request->isAjax) {
    			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    			return ActiveForm::validateMultiple([$model,$info]);
            }


    		$selected_list = $_POST['s_info'];



            

           
    		$query1 = new \yii\db\Query();

    		$query1->select('*')
                ->from('stu_master stu')
                ->join('join','stu_info s_info','s_info.stu_info_id = stu.stu_master_stu_info_id')
                ->where(['stu.is_status' => 0])
                ->andwhere(['stu.stu_master_stu_status_id' => 0])
                ->andFilterWhere(['stu.stu_master_course_id' => $model->stu_master_course_id, 'stu.stu_master_batch_id' =>$model->report_batch_id, 'stu.stu_master_section_id'=>$model->report_section_id]);
       

    		$command=$query1->createCommand();
    		$student_data=$command->queryAll();


            Yii::$app->session->set('data["stuData"]',$student_data);
            Yii::$app->session->set('data["selection"]',$selected_list);
            Yii::$app->session->set('data["section"]',$model->report_section_id);
           	Yii::$app->session->set('data["batch"]',$model->report_batch_id);
            Yii::$app->session->set('data["course"]',$model->stu_master_course_id);
            
           
            

    		if(empty($student_data)){
    			 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'No Record Found For This Criteria.')."</b>");
    				return $this->redirect(['tabulation']);
    		}
    	return $this->render('tabulation_stu_info_report',[
    		'student_data'=>$student_data,
            'selected_list'=>$selected_list,
            'batch'=>$model->report_batch_id,
            'course'=>$model->stu_master_course_id,
            'section'=>$model->report_section_id,
           
    	]);

    	} else if(Yii::$app->request->get('exportExcel')) {
            $file = $this->renderPartial('stu_info_report_excel', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				
				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				
                
                
            ));
            $fileName = "Student_absent_report".date('YmdHis').'.xls';
            $options = ['mimeType'=>'application/vnd.ms-excel'];
            return Yii::$app->excel->exportExcel($file, $fileName, $options);

        } else if(Yii::$app->request->get('exportPDF')) {
            $html = $this->renderPartial('stu_info_report_pdf', array(
                'student_data' => Yii::$app->session->get('data["stuData"]'),
                'selected_list' => Yii::$app->session->get('data["selection"]'),
				

				'semester' => Yii::$app->session->get('data["semester"]'),
                'sectionorhouse' => Yii::$app->session->get('data["sectionorhouse"]'),
				'sectionorhouseid' => Yii::$app->session->get('data["sectionorhouseid"]'),

				'batch' => Yii::$app->session->get('data["batch"]'),
                'course' => Yii::$app->session->get('data["course"]'),
				
                
                
            ));
            ob_clean();
            return Yii::$app->pdf->exportData('Student Absent Report','Student_absent_report',$html);
        }


    	return $this->render('tabulation_stu_report_view',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }
    
    public function actionIndex()
    {
        $student_data = $selected_list = [];
    	$model = new StuMasterspecialforattendancereport();
    	$info = new StuInfo();

        if($model->load(Yii::$app->request->post()))
        {
       
        if(isset($model->report_section_id))
        {
         $thesectionhouse=explode(',',$model->report_section_id);
         $thebatch=explode(',',$model->report_batch_id);
         
         if ($thesectionhouse[0]=='S'){
            $students=StuInfo::find()->joinWith('stuInfoStuMaster')->andWhere(['stu_master_batch_id'=>$thesectionhouse[2],'stu_master_section_id' => $thesectionhouse[4]])->all();
            }
            else if ($thesectionhouse[0]=='H'){
            $students=StuInfo::find()->joinWith('stuInfoStuMaster')->andWhere(['stu_master_batch_id'=>$thesectionhouse[2],'student_master_house_id' => $thesectionhouse[4]])->all();
            }
        }
        else
        {
            \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Section.')."</b>");
                    return $this->redirect(['index']);
        }
        

            
            

    	
    	return $this->render('stu_info_report',[
    		'students'=>$students,
            'semester'=>$thesectionhouse[3],
            'sectionorhouse'=>$thesectionhouse[0],
            'sectionorhouseid'=>$thesectionhouse[4],
            'batch'=>$thebatch[2],
            'course'=>$model->stu_master_course_id,
           
    	]);

    	} 


    	return $this->render('stu_report_view',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }
    
    
    public function actionSummaryIndex()
    {
        $student_data = $selected_list = [];
    	$model = new StuMasterspecialforattendancereport();
    	$info = new StuInfo();

        if($model->load(Yii::$app->request->post()))
        {
        $thebatch=explode(',',$model->report_batch_id);
       
            if (Yii::$app->request->isAjax) {
    			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    			return ActiveForm::validateMultiple([$model,$info]);
            }


    		$selected_list = $_POST['s_info'];
            if ($model->report_batch_id<>''){
            
            }
            else
            {
                 \Yii::$app->getSession()->setFlash('studerror',"<i class='fa fa-exclamation-triangle'></i> <b> ".Yii::t('report', 'Select Course, Batch and Semester.')."</b>");
                    return $this->redirect(['summary-index']);
            }

            
           
    	return $this->render('stu_info_summary_report',[
            'semester'=>$thebatch[3],
            'sectionorhouse'=>$thebatch[0],
            'batch'=>$thebatch[2],
            
    	]);

    	} 


    	return $this->render('stu_report_summary_view',[
            'model'=>$model,
            'info'=>$info,
    		'selected_list'=>$selected_list,
    	]);
    }

  
    
    
   
}
