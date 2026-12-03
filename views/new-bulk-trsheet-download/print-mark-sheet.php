<?php 
use yii\helpers\Html;
use app\modules\academics\models\UniversitySubjects;
use app\modules\course\models\Courses;
use app\modules\academics\models\UniversityMarks;
use app\modules\course\models\SectionDefined;
use app\modules\course\models\SectionMaster;
?>
<html>
<head>
<title><?= $title ?></title>
<link rel="stylesheet" type="text/css" href="<?php echo Yii::$app->request->baseUrl;?>/css/print-receipt.css" media="screen, print, projection" />

</head>
<body>
    <?php
    $r="";
    if($stuData->stuMasterStuInfo->stu_unique_id=='T202311845' || $stuData->stuMasterStuInfo->stu_unique_id=='T202311851' || $stuData->stuMasterStuInfo->stu_unique_id=='T202312574' || $stuData->stuMasterStuInfo->stu_unique_id=='T202312727' || $stuData->stuMasterStuInfo->stu_unique_id=='T202313173' || $stuData->stuMasterStuInfo->stu_unique_id=='T202311771')
    {
        $r="R-";
    }
    ?>
<p style='position: absolute; top: 129px; color: #555; font-weight: 700; mix-blend-mode: multiply;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?=$r."".$stuData->stu_master_id?>0<?=$yr?></p>
<div style="position: absolute; bottom: 39px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?=date('d/m/Y')?></div>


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
<br><br><br><br><br><br><br><br>
<table class="table table-bordered table-main" style="font-size:12px; font-family:arial;border: none !important;" width="100%" cellpadding=0>
   <tr><td style='border: none; text-align: left;' width="17%">
    <br>&nbsp;&nbsp;COURSE</td><td><br>:</td><td style='border: none; text-align: left;' width="82%"><br><strong><?=strtoupper(strtolower(Courses::findOne($stuData->stu_master_course_id)->course_name))?></strong>
  </td></tr> 
   <?php
   if($stuData->stu_master_course_id!=2){
       if($stuData->stu_master_course_id==3 || $stuData->stu_master_course_id==7)
          {?>
              <tr><td style='border: none; text-align: left;'><br>
   &nbsp;&nbsp;SPECIALIZATION</td><td><br>:</td><td style='border: none; text-align: left;'><br><strong><?=strtoupper(\app\modules\course\models\SectionDefined::findOne([$stuData->stu_master_section_id])->section_name)?></strong></td></tr> 
   <?php
       
          }
    else
    {
    ?>
      <tr><td style='border: none; text-align: left;'><br>
   &nbsp;&nbsp;SPECIALIZATION</td><td><br>:</td><td style='border: none; text-align: left;'><br><strong><?=strtoupper(SectionMaster::findOne($stuData->stu_master_branch_id)->section_master_name)?></strong></td></tr> 
    <?php
          
    }
     }
          ?>
    <tr><td style='border: none; text-align: left;'><br>&nbsp;&nbsp;REGD NO.</td><td><br>:</td><td style='border: none; text-align: left;'><br><strong><?=$stuData->stuMasterStuInfo->stu_unique_id?></strong></td></tr>
    
   <tr><td style='border: none; text-align: left;'><br>&nbsp;&nbsp;NAME</td><td><br>:</td><td style='border: none; text-align: left;'><strong><br><?=strtoupper(ucwords($stuData->stuMasterStuInfo->stu_first_name)." ".ucwords($stuData->stuMasterStuInfo->stu_middle_name)." ".ucwords($stuData->stuMasterStuInfo->stu_last_name))?></strong></td></tr>
    
   
    
    
 
    
    </table><br>
<table class="table table-bordered table-main" style="font-size:11px; font-family:arial;border-collapse:collapse;border:none;">
     <tr><th style="text-align:left; padding-top: 3px;padding-bottom: 3px; border-top: 0px;border-left: 0px;border-right: 0px;" colspan='6'>SEMESTER-<?=$semester1?></th></tr>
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
             
             
            echo "<tr><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;border-left:  1px solid #000;padding-top: 2px;padding-bottom: 2px;text-align: center;'>".$sl."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;text-align:center;'>".$mm->paper_code."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;'>".$subjectdetails->subject_name."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;text-align: center;'>".$subjecttype."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;text-align: center;'>".$subjectdetails->credit."</td><td style='border-bottom:  1px solid #000;text-align: center;border-right:  1px solid #000;'><b>".$value1->grade."</b></td></tr>";
            $totalcredit=$totalcredit+$subjectdetails->credit;
            }
            }
            else
            {
            //
            }
        }
        
        $mysgpa=\app\modules\academics\models\UniversityMarks::find()->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$sem1,'paper_code'=>'SGPA'])->orderBy(['sl_no'=>SORT_DESC])->one();
        $lastline="<td style='text-align: center;border-right:  1px solid #000;'>SGPA&nbsp;:&nbsp;<b>".round($mysgpa->grade,2)."</b>".$hello."</td></tr>";
        echo "<tr><td style='border-right:  1px solid #000;padding-top: 2px;padding-bottom: 2px;border-left:  1px solid #000;'></td><td style='border-right:  1px solid #000;'></td><td colspan=\"2\" class=\"text-right\" style='border-right:  1px solid #000;'>Total Credits:</td><td style='border-right:  1px solid #000;text-align: center;padding-top: 2px;padding-bottom: 2px;'><b>".$totalcredit."</b></td>".$lastline;
    }
    if(isset($semester2)){
    ?>

    <tr><th style="padding-top: 3px;padding-bottom: 3px; text-align:left;border-left: 0px;border-right: 0px;" colspan='6'><br>SEMESTER-<?=$semester2?></th></tr>
    <tr><th style="padding-top: 3px;padding-bottom: 3px;text-align: center;" width='5%'>S.No</th><th style="padding-top: 3px;padding-bottom: 3px;" width='15%'>Subject Code</th><th style="padding-top: 3px;padding-bottom: 3px;" width='50%'>Subject</th><th style="padding-top: 3px;padding-bottom: 3px;" width='5%'>T/P</th><th style="padding-top: 3px;padding-bottom: 3px;" width='7%'>Credit</th><th style="padding-top: 3px;padding-bottom: 3px;">Grade</th></tr>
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
             
             
            echo "<tr><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;padding-top: 2px;padding-bottom: 2px;border-left:  1px solid #000;text-align: center;'>".$sl."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;text-align:center;'>".$mm->paper_code."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;'>".$subjectdetails->subject_name."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;text-align: center;'>".$subjecttype."</td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;text-align: center;'>".$subjectdetails->credit."</td><td style='border-bottom:  1px solid #000;text-align: center;border-right:  1px solid #000;'><b>".$value1->grade."</b></td></tr>";
            $totalcredit=$totalcredit+$subjectdetails->credit;
            }
            }
            else
            {
            //
            }
        }
        
        $mysgpa=\app\modules\academics\models\UniversityMarks::find()->andWhere(['stu_regno'=>$stuData->stuMasterStuInfo->stu_unique_id,'stu_semester'=>$sem2,'paper_code'=>'SGPA'])->orderBy(['sl_no'=>SORT_DESC])->one();
        if(isset($mysgpa->grade))
        {
        $lastline="<td style='text-align: center;border-bottom:  1px solid #000;border-right:  1px solid #000;'>SGPA&nbsp;:&nbsp;<b>".round($mysgpa->grade,2)."</b>".$hello."</td></tr>";
        echo "<tr><td style='border-right:  1px solid #000;padding-top: 2px;padding-bottom: 2px;border-bottom:  1px solid #000;border-left:  1px solid #000;'></td><td style='border-right:  1px solid #000;border-bottom:  1px solid #000;'></td><td colspan=\"2\" class=\"text-right\" style='border-right:  1px solid #000;border-bottom:  1px solid #000;'>Total Credits:</td><td style='border-right:  1px solid #000;text-align: center;padding-top: 2px;padding-bottom: 2px;border-bottom:  1px solid #000;'><b>".$totalcredit."</b></td>".$lastline;
        }
    }
    }
    ?>
</table>



<div style="
    font-size: 10px;
    font-family: Verdana;
    font-weight: normal;
    width: 100%;
    text-align: center;
    white-space: nowrap;
    margin-top: 5px;
">
    Promotional Status : P (Pass)
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    Date of Publication of Last Result: <?=$dprin?>
</div>

</body>
</html>
