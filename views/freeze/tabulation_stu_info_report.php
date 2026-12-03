<?php
ini_set('max_execution_time', 0);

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
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Subjects;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;
use app\modules\course\models\SectionMaster;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\UniversityMarks;
use app\modules\academics\models\UniversitySubjects;
use \aayushmhu\htmltocsv\ExportButton;

$this->title = Yii::t('report', 'Tabulation Register (Student wise)');
$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = Batches::findOne($batch)->batch_name;


    $this->params['breadcrumbs'][] = SectionDefined::findOne($section)->section_name;   
    $ea=SectionDefined::findOne($section)->section_name;





?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title."/ ".Batches::findOne($batch)->batch_name."/ ".$ea ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['bulk-trsheet-download/tabulation'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	           
	              
                </div>
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
                <?php
                if(!empty($student_data) && !empty($selected_list))
                {
                    $sturegdarray=array();
                    foreach($student_data as $t=>$sd)
                    {
                    $sturegdarray[]=StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id;    
                    }
                }
               
                if(!empty($student_data) && !empty($selected_list))
                {
                    
                    
                	$s_info = new StuInfo();
                	echo "<table class ='table-bordered table table-striped' id='tbl'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                	echo "<th class='text-center'>".Yii::t('report', 'Branch')."</th>";
                	echo "<th class='text-center'>".Yii::t('report', 'Registration No.')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Student Name')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Tabulation Register')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Provisional Certificate')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', '1<sup>st</sup> Yr')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', '2<sup>nd</sup> Yr')."</th>";
                    if($sd['stu_master_course_id']==1 OR $sd['stu_master_branch_id']==6)
                    echo "<th class='text-center'>".Yii::t('report', '3<sup>rd</sup> Yr')."</th>";
                    if($sd['stu_master_course_id']==1)
                    echo "<th class='text-center'>".Yii::t('report', '4<sup>th</sup> Yr')."</th>";
                    echo "</tr>";
                	$i = 1;
                	foreach($student_data as $t=>$sd)
                	{
                   $stu=StuInfo::findOne($sd['stu_master_stu_info_id']);       
                   $j=0;    
                       
                 echo "<tr><th class='text-center'>".$i++."</th>";
                  echo "<th class='text-center'>".SectionMaster::findOne($sd['stu_master_branch_id'])->section_master_name."</th>";
                	echo "<td class='text-center'>".$stu->stu_unique_id."</td>";
                    echo "<td class='text-center'>".$stu->stu_first_name." ".$stu->stu_middle_name." ".$stu->stu_last_name."</td>";
                    echo "<td class='text-center'>".Html::a('<i class="fa fa-file-pdf-o"></i> '.Yii::t('stu', ''), ['tabulation-pdf'], ['class' => 'btn-sm btn btn-warning', 'id' => 'export-pdf', 'target' => 'blank','data' => [
            'method' => 'post',
            'params' => ['stu' => $sd['stu_master_id']], // <- extra level
        ],])."</td>";
        echo "<td class='text-center'>".Html::a('<i class="fa fa-file-pdf-o"></i> '.Yii::t('stu', ''), ['provisional-certificate'], ['class' => 'btn-sm btn btn-info', 'id' => 'export-pdf', 'target' => 'blank','data' => [
            'method' => 'post',
            'params' => ['stu' => $sd['stu_master_id']], // <- extra level
        ],])."</td>";
        echo "<td class='text-center'>".Html::a('<i class="fa fa-file-pdf-o"></i> ', ['marksheet-download'], ['class' => 'btn-sm btn btn-primary', 'id' => 'export-pdf1', 'target' => 'blank','data' => [
            'method' => 'post',
            'params' => ['stu' => $sd['stu_master_id'], 'yr'=>1], // <- extra level
        ],])."</td>";
        echo "<td class='text-center'>".Html::a('<i class="fa fa-file-pdf-o"></i> ', ['marksheet-download'], ['class' => 'btn-sm btn btn-primary', 'id' => 'export-pdf2', 'target' => 'blank','data' => [
            'method' => 'post',
            'params' => ['stu' => $sd['stu_master_id'], 'yr'=>2], // <- extra level
        ],])."</td>";
         if($sd['stu_master_course_id']==1 OR $sd['stu_master_branch_id']==6)
         echo "<td class='text-center'>".Html::a('<i class="fa fa-file-pdf-o"></i> ', ['marksheet-download'], ['class' => 'btn-sm btn btn-primary', 'id' => 'export-pdf3', 'target' => 'blank','data' => [
            'method' => 'post',
            'params' => ['stu' => $sd['stu_master_id'], 'yr'=>3], // <- extra level
        ],])."</td>";
         if($sd['stu_master_course_id']==1)
          echo "<td class='text-center'>".Html::a('<i class="fa fa-file-pdf-o"></i> ', ['marksheet-download'], ['class' => 'btn-sm btn btn-primary', 'id' => 'export-pdf4', 'target' => 'blank','data' => [
            'method' => 'post',
            'params' => ['stu' => $sd['stu_master_id'], 'yr'=>4], // <- extra level
        ],])."</td>";
        
                    echo "</tr>";

                	}

                    
                    echo "</table>";
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>

