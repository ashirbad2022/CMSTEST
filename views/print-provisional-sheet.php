<?php 
use yii\helpers\Html;
use app\modules\academics\models\UniversitySubjects;
use app\modules\course\models\Courses;
use app\modules\academics\models\UniversityMarks;
?>
<html>
<head>
<title><?= $title ?></title>
<link rel="stylesheet" type="text/css" href="<?php echo Yii::$app->request->baseUrl;?>/css/print-receipt.css" media="screen, print, projection" />
<style>
#scissors {
        height: 43px; /* image height */
        width: 90%;
        margin: auto auto;
        background-image: url('http://i.stack.imgur.com/cXciH.png');
        background-repeat: no-repeat;
        background-position: right;
        position: relative;
        overflow: hidden;
    }
    #scissors:after {
        content: "";
        position: relative;
        top: 50%;
        display: block;
        border-top: 3px dashed black;
        margin-top: -3px;
    }
   
</style>
</head>
<body>

<div id="pcr">

<?php
if($yr==1)
{
$sem1=1;
$sem2=2;
}
else if($yr==2)
{
$sem1=3;
$sem2=4;
}
if($yr==3)
{
$sem1=5;
$sem2=6;
}
if($yr==4)
{
$sem1=7;
$sem2=8;
}
if($sem1==1){$semester1="I";}
else if($sem1==3){$semester1="III";}
else if($sem1==5){$semester1="V";}
else if($sem1==7){$semester1="VII";}

if($sem2==2){$semester2="II";}
else if($sem2==4){$semester2="IV";}
else if($sem2==6){$semester2="VI";}
else if($sem2==8){$semester2="VIII";}

$s=\app\modules\course\models\SectionDefined::findOne(['sid'=>$stuData->stu_master_section_id])->section_master;
$examdetails1=\app\modules\academics\models\UniversityMarks::find()->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$sem1])->andWhere(['<>','exam_name',''])->one();
$examdetails2=\app\modules\academics\models\UniversityMarks::find()->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$sem2])->andWhere(['<>','exam_name',''])->one();
?>
<br><br><br><br><br><br><br>
<table class="table table-bordered table-main" style="font-size:12px; font-family:arial;border: none !important;" width="100%">
   <tr><td style='border: none; text-align: left;'><br>
   <br>
   <br>&nbsp;&nbsp;COURSE :&nbsp;<strong><?=ucwords(strtolower(Courses::findOne($stuData->stu_master_course_id)->course_name))?></strong><br>
   &nbsp;&nbsp;SPECIALIZATION :&nbsp;<strong><?=\app\modules\course\models\SectionMaster::findOne($stuData->stu_master_branch_id)->section_master_name?></strong></td></tr>  
          
    <tr><td style='border: none; text-align: left;'>&nbsp;&nbsp;REGD NO. :&nbsp;<strong><?=$stuData->stuMasterStuInfo->stu_unique_id?></strong></td></tr>
    
   <tr><td style='border: none; text-align: left;'><br>&nbsp;&nbsp;NAME:<strong><?=ucwords(strtolower($stuData->stuMasterStuInfo->stu_first_name))." ".ucwords(strtolower($stuData->stuMasterStuInfo->stu_middle_name))." ".ucwords(strtolower($stuData->stuMasterStuInfo->stu_last_name))?></strong></td></tr>
    
   
    
    
 
    
    </table><br><br><br>
<table class="table table-bordered table-main" style="font-size:11px; font-family:arial;border-collapse:collapse;">
     <tr><th style="text-align:left; padding-top: 3px;padding-bottom: 3px; border-top: 1px solid #fff;border-left: 1px solid #fff;border-right: 1px solid #fff;" colspan='6'>SEMESTER-<?=$semester1?></th></tr>
    <tr><th style="padding-top: 3px;padding-bottom: 3px;">S.No</th><th style="padding-top: 3px;padding-bottom: 3px;">Subject Code</th><th style="padding-top: 3px;padding-bottom: 3px;">Subject</th><th style="padding-top: 3px;padding-bottom: 3px;">T/P</th><th style="padding-top: 3px;padding-bottom: 3px;">Credit</th><th style="padding-top: 3px;padding-bottom: 3px;">Grade</th></tr>
    <?php
       $sgpa_upper_temp=0;
       $thetotalcredit=0;
       
       for ($extra=$sem1;$extra>0;$extra--)
       {
           $indtotalcredit_temp=0;
           
       $mytempsgpa=\app\modules\academics\models\UniversityMarks::find()->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$extra,'paper_code'=>'SGPA'])->orderBy(['sl_no'=>SORT_DESC])->one();
       
       $bputmarksare = UniversityMarks::find()->select('paper_code,subject_type,credit')->joinWith('subjectnameBy')->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$extra,'status'=>'0',])->groupBy('paper_code,subject_type,credit')->orderBy(['subject_type'=>SORT_DESC,'credit'=>SORT_DESC])->all();
       foreach ($bputmarksare as $key9 => $value9) {
           $subjectdetailsare=UniversitySubjects::findOne(['subject_code'=>$value9->paper_code]);
           $indtotalcredit_temp+=$subjectdetailsare->credit;
       }
      if(isset($mytempsgpa)){
       $sgpa_upper_temp+=$indtotalcredit_temp*round($mytempsgpa->grade,2);
       $thetotalcredit=$thetotalcredit+$indtotalcredit_temp;
      }
       
       }
       
       $hello="";
       
       if(isset($sgpa_upper_temp) AND isset($thetotalcredit))
 {
     if($sgpa_upper_temp<>0 AND $thetotalcredit<>0)
     {
      $hello.= "<hr>CGPA : <b>".round($sgpa_upper_temp/$thetotalcredit,2)."</b>";
     }
 }
    
    $mymarks=\app\modules\academics\models\UniversityMarks::find()->select('subject_code,subject_type,credit,paper_code')->joinWith('subjectnameBy')->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$sem1])->groupBy('subject_code,subject_type,credit')->orderBy(['subject_type'=>SORT_DESC,'credit'=>SORT_DESC])->all();
    if(!is_null($mymarks))
    {$sl=0;
    $totalcredit=0;
        foreach($mymarks as $mm)
        {
            if($mm->paper_code!='SGPA')
            {
            $sl++;
            $subjectdetails=UniversitySubjects::find()->andWhere(['subject_code'=>$mm->paper_code])->One();
            $subjecttype="";
            if(isset($subjectdetails)){
            if($subjectdetails->subject_type=='L'){$subjecttype="P";}
            if($subjectdetails->subject_type=='T'){$subjecttype="T";}
            
            
             $value1=UniversityMarks::find()->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$sem1,'status'=>'0','paper_code'=>$mm->paper_code])->orderBy(['sl_no'=>SORT_DESC])->one();
             
             
            echo "<tr><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;padding-top: 2px;padding-bottom: 2px;'>".$sl."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;'>".$mm->paper_code."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;'>".$subjectdetails->subject_name."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;text-align: center;'>".$subjecttype."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;text-align: center;'>".$subjectdetails->credit."</td><td style='border-bottom:  1px solid #000;text-align: center;'><b>".$value1->grade."</b></td></tr>";
            $totalcredit=$totalcredit+$subjectdetails->credit;
            }
            }
            else
            {
            //
            }
        }
        
        $mysgpa=\app\modules\academics\models\UniversityMarks::find()->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$sem1,'paper_code'=>'SGPA'])->orderBy(['sl_no'=>SORT_DESC])->one();
        $lastline="<td style='text-align: center;'>SGPA&nbsp;:&nbsp;<b>".round($mysgpa->grade,2)."</b>".$hello."</td></tr>";
        echo "<tr><td style='border-right:  1px solid #000;padding-top: 2px;padding-bottom: 2px;'></td><td style='border-right:  1px solid #000;'></td><td colspan=\"2\" class=\"text-right\" style='border-right:  1px solid #000;'>Total Credits:</td><td style='border-right:  1px solid #000;text-align: center;padding-top: 2px;padding-bottom: 2px;'><b>".$totalcredit."</b></td>".$lastline;
    }
    if(isset($semester2)){
    ?>

    <tr><th style="padding-top: 3px;padding-bottom: 3px; text-align:left;border-left: 1px solid #fff;border-right: 1px solid #fff;" colspan='6'><br>SEMESTER-<?=$semester2?></th></tr>
    <tr><th style="padding-top: 3px;padding-bottom: 3px;">S.No</th><th style="padding-top: 3px;padding-bottom: 3px;">Subject Code</th><th style="padding-top: 3px;padding-bottom: 3px;">Subject</th><th style="padding-top: 3px;padding-bottom: 3px;">T/P</th><th style="padding-top: 3px;padding-bottom: 3px;">Credit</th><th style="padding-top: 3px;padding-bottom: 3px;">Grade</th></tr>
    <?php
       $sgpa_upper_temp=0;
       $thetotalcredit=0;
       
       for ($extra=$sem2;$extra>0;$extra--)
       {
           $indtotalcredit_temp=0;
           
       $mytempsgpa=\app\modules\academics\models\UniversityMarks::find()->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$extra,'paper_code'=>'SGPA'])->orderBy(['sl_no'=>SORT_DESC])->one();
       
       $bputmarksare = UniversityMarks::find()->select('paper_code,subject_type,credit')->joinWith('subjectnameBy')->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$extra,'status'=>'0',])->groupBy('paper_code,subject_type,credit')->orderBy(['subject_type'=>SORT_DESC,'credit'=>SORT_DESC])->all();
       foreach ($bputmarksare as $key9 => $value9) {
           $subjectdetailsare=UniversitySubjects::findOne(['subject_code'=>$value9->paper_code]);
           $indtotalcredit_temp+=$subjectdetailsare->credit;
       }
      if(isset($mytempsgpa)){
       $sgpa_upper_temp+=$indtotalcredit_temp*round($mytempsgpa->grade,2);
       $thetotalcredit=$thetotalcredit+$indtotalcredit_temp;
      }
       
       }
       
       $hello="";
       
       if(isset($sgpa_upper_temp) AND isset($thetotalcredit))
 {
     if($sgpa_upper_temp<>0 AND $thetotalcredit<>0)
     {
      $hello.= "<hr>CGPA : <b>".round($sgpa_upper_temp/$thetotalcredit,2)."</b>";
     }
 }
    
    $mymarks=\app\modules\academics\models\UniversityMarks::find()->select('subject_code,subject_type,credit,paper_code')->joinWith('subjectnameBy')->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$sem2])->groupBy('subject_code,subject_type,credit')->orderBy(['subject_type'=>SORT_DESC,'credit'=>SORT_DESC])->all();
    if(!is_null($mymarks))
    {$sl=0;
    $totalcredit=0;
        foreach($mymarks as $mm)
        {
            if($mm->paper_code!='SGPA')
            {
            $sl++;
            $subjectdetails=UniversitySubjects::find()->andWhere(['subject_code'=>$mm->paper_code])->One();
            $subjecttype="";
            if(isset($subjectdetails)){
            if($subjectdetails->subject_type=='L'){$subjecttype="P";}
            if($subjectdetails->subject_type=='T'){$subjecttype="T";}
            
            
             $value1=UniversityMarks::find()->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$sem2,'status'=>'0','paper_code'=>$mm->paper_code])->orderBy(['sl_no'=>SORT_DESC])->one();
             
             
            echo "<tr><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;padding-top: 2px;padding-bottom: 2px;'>".$sl."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;'>".$mm->paper_code."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;'>".$subjectdetails->subject_name."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;text-align: center;'>".$subjecttype."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;text-align: center;'>".$subjectdetails->credit."</td><td style='border-bottom:  1px solid #000;text-align: center;'><b>".$value1->grade."</b></td></tr>";
            $totalcredit=$totalcredit+$subjectdetails->credit;
            }
            }
            else
            {
            //
            }
        }
        
        $mysgpa=\app\modules\academics\models\UniversityMarks::find()->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$sem2,'paper_code'=>'SGPA'])->orderBy(['sl_no'=>SORT_DESC])->one();
        $lastline="<td style='text-align: center;'>SGPA&nbsp;:&nbsp;<b>".round($mysgpa->grade,2)."</b>".$hello."</td></tr>";
        echo "<tr><td style='border-right:  1px solid #000;padding-top: 2px;padding-bottom: 2px;'></td><td style='border-right:  1px solid #000;'></td><td colspan=\"2\" class=\"text-right\" style='border-right:  1px solid #000;'>Total Credits:</td><td style='border-right:  1px solid #000;text-align: center;padding-top: 2px;padding-bottom: 2px;'><b>".$totalcredit."</b></td>".$lastline;
    }
    }
    ?>
</table>



</body>
</html>
