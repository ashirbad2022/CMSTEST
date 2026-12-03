<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Lecture Notes Upload Report');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
       
      </div>
       <div class="col-xs-4 left-padding">
        
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="sectionhousesubjectteacher-index">
       
       <?php
include($_SERVER['DOCUMENT_ROOT'].'/config/inc_lu_de.php');
$conn = @mysqli_connect($hostname, $username, $password) or die ('Error connecting to mysql');

if (!$conn)
  {
  die('Could not connect: ' . mysqli_error());
 
  }
mysqli_select_db($conn,$database);
?>

<style type="text/css">
table.gridtable {
	font-family: verdana,arial,sans-serif;
	font-size:11px;
	color:#333333;
	border-width: 1px;
	border-color: #666666;
	border-collapse: collapse;
}
table.gridtable th {
	border-width: 1px;
	padding: 8px;
	border-style: solid;
	border-color: #666666;
	background-color: #dedede;
}
table.gridtable td {
	border-width: 1px;
	padding: 8px;
	border-style: solid;
	border-color: #666666;
	background-color: #ffffff;
}
</style>
<?php

echo "<table class=\"gridtable\"><tr>
	<th>Sl.</th><th>Faculty Name</th><th>Subject</th><th>Semester</th><th>Lecture Note Description</th><th>File Name</th><th>Action</th><th>Status</th>
</tr>";
$c="0";

$sql  = "SELECT lecture_notes.id,emp_title,emp_first_name,emp_middle_name,emp_last_name,subject_name,sem,description,attachment from emp_master,emp_info,lecture_notes,subjects WHERE (emp_master_id=emp_info_emp_master_id) AND (emp_master_user_id=teacher) AND (subject_id=subject)";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
	
	$id=$row['id'];
	$emp_title=$row['emp_title'];
	$emp_first_name=$row['emp_first_name'];
	$emp_middle_name=$row['emp_middle_name'];
	$emp_last_name=$row['emp_last_name'];
	$subject_name=$row['subject_name'];
	$sem=$row['sem'];
	$description=$row['description'];
	$attachment=$row['attachment'];
    if($emp_first_name!='')
    {
        $c++;
        
        if (file_exists('/home/adya/public_html/cms/data/lecture_notedocs/'.$attachment)) {   
           $token= Yii::$app->request->getCsrfToken();
echo "<tr><td>$c</td><td>$emp_title $emp_first_name $emp_middle_name $emp_last_name</td><td>$subject_name</td><td>$sem</td><td>$description</td><td>$attachment</td><td><form action=\"https://cms.gift.edu.in/index.php?r=academics%2Flecturenotes%2Fdocs-download&doc_id=$id\" method=\"post\" target=\"_blank\"><input type=\"hidden\" name=\"_csrf\" value=\"$token\"><input type=\"submit\" value=\"Download\"></form></td><td><font color='green'>Successfully Uploaded</font></td></tr>";
}
else
{
echo "<tr><td>$c</td><td>$emp_title $emp_first_name $emp_middle_name $emp_last_name</td><td>$subject_name</td><td>$sem</td><td>$description</td><td>$attachment</td><td>&nbsp;</td><td><font color='red'>File Missing</font></td></tr>";    
}

        
    }
	unset($id);
	unset($emp_title);
	unset($emp_first_name);
	unset($emp_middle_name);
	unset($emp_last_name);
	unset($subject_name);
	unset($sem);
	unset($description);
	unset($attachment);

}	
	echo "</table>";
?>
       </div>
     </div>
  </div>
</div>
