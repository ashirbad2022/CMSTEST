<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\models\City;
use app\models\State;
use app\models\Country;
use yii\web\Controller;
use app\modules\student\models\StuInfo;
use app\modules\course\models\SectionDefined;
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Section;
use app\modules\academics\models\Admitcardmaster;
use app\modules\academics\models\Examinationsitting;
?>
<style>
    .grid-view {
      page-break-after: always;
}
</style>

<?php
if(!empty($student_data))
{	

$admit_card_master=Admitcardmaster::find()->andWhere(['id'=>$xam])->one();

$schedule=Examinationsitting::find()->andWhere(['xam_id'=>$xam,'s_type'=>$s_type,'section_name'=>$sect])->orderBy(['exam_date'=>SORT_ASC])->all();

if(!is_null($schedule))
{
$x=0;
$content="";
foreach($schedule as $s)
    {
        $x++;
        if($s->sitting=='1'){$ssitting="1st";}
        else if($s->sitting=='2'){$ssitting="2nd";}
        else if($s->sitting=='3'){$ssitting="3rd";}
        else
        {$ssitting=$s->sitting."th";}
        $content.="<tr><th style=\"background-color:none; color:#000000;\">".$x."</th><th style=\"background-color:none; color:#000000;\">".date('d/m/Y', strtotime($s->exam_date))."&nbsp;(".date('l', strtotime($s->exam_date)).")</th><th style=\"background-color:none; color:#000000;\">".$ssitting."</th><th style=\"background-color:none; color:#000000;\">".$s->xamtime."</th><th style=\"background-color:none; color:#000000;\">".$s->paper_code."</th><th style=\"background-color:none; color:#000000;\">".$s->paper_name."</th></tr>";
    }
}

	
	foreach($student_data as $sd)
	{ 	
	    
	  
	    
	    $info=StuInfo::find()->andWhere(['stu_info_stu_master_id'=>$sd])->one();
echo "<div class=\"grid-view user-data\"><table style=\"border: none;\"><tr><td style=\"border: none;\">";
?>
<img src="https://<?=$_SERVER['SERVER_NAME']?>/images/gift-college-logo.png" 'style'="height:30px;">
<?php
echo "</td><td style=\"text-align: center; border: none;\"><p style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 20px; font-weight: bold; line-height: 72px; margin: 0 0 24px; text-align: center; text-transform: uppercase;\">Gandhi Institute For Technology (GIFT)</p><p style=\"font-family: 'Enriqueta', arial, serif; line-height: 1.25; margin: 0 0 10px; font-size: 18px; font-weight: bold;\">(An Autonomous Institution)</p><br><p style=\"color: #000000; font-family: 'Trocchi', serif; font-size: 15px; font-weight: bold; line-height: 48px; margin: 0; \"><u>ADMIT CARD</u><br>".$admit_card_master->exam_name."</p></td></tr></table>
<table style=\"align: left; width:100%; border:none;\">
<tr><td style=\"font-family: 'Enriqueta', arial, serif; line-height: 1; margin: 0 0 10px; font-size: 11px; font-weight: bold; width: 18%;\">Registration No.</td><td style=\"width: 2%;\">-</td><th style=\"width:52%; background-color:none; text-align:left; color:#000000\">&nbsp;".StuInfo::findOne(['stu_info_stu_master_id'=>$sd])->stu_unique_id."</th><th rowspan=\"3\" style=\"width:28%; border:none; background-color:none;\">".Html::img($info->getStuPhoto($info->stu_photo), array(
'style' => 'width:100px; height: 100px'),['alt'=>'No Image', 'class'=>'img-circle edusec-img-disp'])."</th></tr>
<tr><td style=\"font-family: 'Enriqueta', arial, serif; line-height: 1; margin: 0 0 10px; font-size: 11px; font-weight: bold; background-color:none;\">Candidate's Name</td><td style=\"background-color:none;\">-</td><th style=\"background-color:none; text-align:left; color:#000000\">&nbsp;".StuInfo::findOne(['stu_info_stu_master_id'=>$sd])->stu_first_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>$sd])->stu_middle_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>$sd])->stu_last_name."</th></tr>
<tr><td style=\"font-family: 'Enriqueta', arial, serif; line-height: 1; margin: 0 0 10px; font-size: 11px; font-weight: bold;\">Date of Birth</td><td>-</td><th style=\"background-color:none; text-align:left; color:#000000\">&nbsp;".date("d/m/Y",strtotime(StuInfo::findOne(['stu_info_stu_master_id'=>$sd])->stu_dob))."</th></tr>
<tr><td style=\"font-family: 'Enriqueta', arial, serif; line-height: 1; margin: 0 0 10px; font-size: 11px; font-weight: bold;background-color:none;\">Course/Batch</td><td style=\"background-color:none; text-align:left;\">-</td><th style=\"background-color:none; text-align:left; color:#000000\">&nbsp;".Batches::findOne($batch)->batch_name."</th><th style=\"background-color:none;border:none;\"></th></tr>
<tr><td style=\"font-family: 'Enriqueta', arial, serif; line-height: 1; margin: 0 0 10px; font-size: 11px; font-weight: bold;border:none;\" colspan='3'></td><th style=\"background-color:none; border:none;color:#000000;\">Candidate's Signature</th></tr>
</table>

<table><caption style=\"font-family: 'Enriqueta', arial, serif; line-height: 1; margin: 0 0 10px; font-size: 10px; font-weight: bold;\">Schedule of Examination<br></caption>
<tr><th style=\"color:#000000;\">Sl.</th><th style=\"color:#000000;\">Date</th><th style=\"color:#000000;\">Sitting</th><th style=\"color:#000000;\">Time</th><th style=\"color:#000000;\">Subject Code</th><th style=\"color:#000000;\">Subject Name</th></tr>
".$content."</table>
<table style=\"width:100%;border:none;\">
<tr><th style=\"border:none; background-color:none;width:72%;\"></th><th style=\"border:none; background-color:none;width:28%;\"><img src=\"https://".$_SERVER['SERVER_NAME']."/images/con_exam.jpg\" 'style'=\"height:30px;\"></th></tr>
<tr><th style=\"border:none; background-color:none;text-align:left;color:#000000;\">Signature of the Centre Superintendent</th><th style=\"border:none; background-color:none; text-align:center;color:#000000;\">Controller of Examination</th></tr>
</table>
<br><br>
<strong>*Instruction (s)<strong><br>
<ol type=\"i\" style=\"font-family: 'Enriqueta', arial, serif; line-height: 1.75; margin: 0 0 10px; font-size: 12px; font-weight: normal;\">
<li>This Admit Card is issued on the basis of student data filled in on-line by the college.</li>
<li>A Candidate is required to bring his / her Registration / Identity Card and Identity Proof to the Examination Hall.</li>
<li>A Candidate detected with possession of Mobile Phone / Pager and any Objectionable Electronic Gadgets inside the Examination 
Hall will be debarred and punishable as per Regulation of the University.</li>
<li>A candidate shall report the Invigilator and / Centre Superintendent in case of wrong photograph or discrepancies and the Centre
Superintendent shall permit only after verification with the University Registration Card and valid Vote Id / Aadhar Card.</li>
<li>The Centre Superintendent shall permit a candidate to appear in subject (s), if he / she has registered,eligible and subject (s) are
available in the University Schedule and Admit Card.</li>
<li>The Centre Superintendent shall make permissible arrangement for physically challenged / blind candidates with required supporting documents as per rules.</li><li>The Result will be published subject to fulfilment of all academic regulations for the course in force of the university.</li>
</ol>

</div>
";




	}		

}
?>


