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
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
?>
<style>
    .grid-view {
      page-break-after: always;
}
</style>

<?php
if(!empty($emp_names))
{	

	foreach($emp_names as $sd)
	{ 	
	    
	  
$info=EmpInfo::find()->andWhere(['emp_info_emp_master_id'=>$sd])->one();
echo "<div class=\"grid-view user-data\"><table style=\"border: none;\"><tr><td style=\"border: none;\">";
?>
<img src="https://<?=$_SERVER['SERVER_NAME']?>/images/gift-college-logo.png" 'style'="height:30px;">
<?php
echo "</td><td style=\"text-align: center; border: none;\"><p style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 18px; font-weight: bold; line-height: 72px; margin: 0 0 24px; text-align: center; text-transform: uppercase;\">GANDHI INSTITUTE FOR TECHNOLOGY (GIFT)</p><p style=\"font-family: 'Enriqueta', arial, serif; line-height: 1.25; margin: 0 0 10px; font-size: 15px; font-weight: bold;\">(AN AUTONOMOUS INSTITUTION)</p><br><p style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 16px; font-weight: bold; line-height: 72px; margin: 0 0 24px; text-align: center; text-transform: none;\"><u>Appointment as Examiner for Evaluation</u></p><p style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 14px; font-weight: bold; line-height: 50px; margin: 0 0 24px; text-align: center; text-transform: uppercase;\">".$exam_session."</p></td><td style=\"border: none;\">".Html::img($info->getEmpPhoto($info->emp_photo), array(
'style' => 'width:100px; height: 100px'),['alt'=>'No Image', 'class'=>'img-circle edusec-img-disp'])."</td></tr></table>

<table style=\"border: none;\"><tr><td style=\"text-align: left; border: none;\"><p style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 11px; font-weight: bold; line-height: 50px; margin: 0 0 24px; text-align: center; text-transform: uppercase;\">App.Order No/Date/Type: ".$app_order_no."</p></td></tr>
<tr><td style=\"text-align: left; border: none; background-color:none;\"><p style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 11px; font-weight: bold; line-height: 50px; margin: 0 0 24px; text-align: center; text-transform: uppercase;\">Teacher Regn.No.: ".$info->university_regd_no."</p></td></tr>
<tr><td style=\"text-align: left; border: none;\"><p style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 11px; font-weight: bold; line-height: 50px; margin: 0 0 24px; text-align: center; text-transform: uppercase;\">Name of Examiner: ".$info->emp_title." ".$info->emp_first_name." ".$info->emp_middle_name." ".$info->emp_last_name."/298/GANDHI INSTITUTE FOR TECHNOLOGY (GIFT), BHUBANESWAR</p></td></tr>
</table>
<p style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 13px; font-weight: normal; line-height: 18px; margin: 0 0 24px; text-align: justify; text-transform: none;\">
Sir/Madam,<br>
The College is pleased to appoint you as an Examiner for Evaluation of UG/ PG Theory Subject (s) of ".$exam_session." and to evaluate from assigned Evaluation Centre and the subjects are as under,<br><br></p>
<table style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 13px; font-weight: normal; line-height: 18px; margin: 0 0 24px; text-align: justify; text-transform: none;\"><tr><td><b>Sl.</b></td><td><b>Course</b></td><td><b>Semester</b></td><td><b>Subject Code</b></td><td><b>Subject Name</b></td></tr>
<tr><td>1.</td><td>".$the_course."</td><td>".$the_sem."</td><td>".$the_subject."</td><td>".$the_subject_name."</td></tr>
</table><br><br>
<p style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 13px; font-weight: normal; line-height: 18px; margin: 0 0 24px; text-align: justify; text-transform: none;\">
This Appointment is subject to that I;<br><br>
<b>i.</b> Am an eligible, regular / contractual employee, and have taught the chosen Theory Subject (s) for 02 Years in my College / Colleges under the BPUT.<br>
<b>ii.</b>	Have obtained written permission from my Head of the Institution to evaluate and shall submit the same along with Remuneration Bill to the College.<br>
<b>iii.</b> Neither bear any disqualification, nor any of my relative have appeared these subjects in his / her course under this University.<br>
<b>iv.</b>	Shall judiciously evaluate all 36 (Thirty Six) Pages and award mark in the appropriate box for correct answer, record comment / remarks for wrong answer, and if not attempted  ones to avoid any complaint by the examinee, struck off / mark as Blank in the Answer Sheet if found blank page (s) and report discrepancy or illegality if in any form.<br>
<b>v.</b> Shall complete the evaluation work within the shortest time maintaining utmost sanctity and confidentiality.<br>
<b>vi.</b> Shall reflect the remuneration as an Income and inform authority to deduct Tax as applicable under Income Tax Act.
</p>
<table style=\"border: none;\"><tr><td style=\"text-align: right; border: none;\"><p style=\"color: #000000; font-family: 'Raleway',sans-serif; font-size: 10px; font-weight: bold; line-height: 50px; margin: 0 0 24px; text-align: center; text-transform: uppercase;\">Yours faithfully<br><img src=\"https://".$_SERVER['SERVER_NAME']."/images/Signature_coe_Bl.png\"><br>Controller of Examinations</p></td></tr></table>
</div>
";




	}		

}
?>


