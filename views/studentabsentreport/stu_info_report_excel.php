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
use app\modules\academics\models\HouseDefined;

$this->title = Yii::t('report', 'Student Absent Report (Biometric)');
$this->params['breadcrumbs'][] = $this->title;
if ($semester=='1'){
$this->params['breadcrumbs'][] = "1ST";    
}
else if ($semester=='2'){
$this->params['breadcrumbs'][] = "2ND";    
}
else if ($semester=='3'){
$this->params['breadcrumbs'][] = "3RD";    
}
else
{
$this->params['breadcrumbs'][] = $semester."TH";    
}





if ($fromdate!=''){$this->params['breadcrumbs'][] = $fromdate;}


?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
                 <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['studentattendancereport/stuinforeport'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
                  <?php echo Html::a('<i class="fa fa-file-excel-o"></i> '.Yii::t('report', "Excel"),['stuinforeport','exportExcel'=>'excel'],array('title'=>'Export to Excel','target'=>'_blank','class'=>'btn btn-info', 'style'=>'color:#fff'));?>
                  <?php echo Html::a('<i class="fa fa-file-pdf-o"></i> ' .Yii::t('report', "PDF"),array('stuinforeport','exportPDF'=>'PDF'),array('title'=>'Export to PDF','target'=>'_blank','class'=>'btn btn-warning', 'style'=>'color:#fff')); ?>
                </div>
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
                <?php
               
                if(!empty($student_data) && !empty($selected_list))
                {

                    $s_info = new StuInfo();
                    echo "<table class ='table-bordered table table-striped'>";
                    echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Registration No.')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Student Name')."</th>";
                    echo "<th class='text-center'>".Yii::t('report', 'Father\'s Contact No.')."</th>";
                    echo "</tr>";
                    $i = 1;
                    foreach($student_data as $t=>$sd)
                    {
                       
                        $totalthumbsfound = app\modules\academics\models\Biometric::find()->select('id')->distinct()->andWhere(['your_thumb' => StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_thumb])->andWhere(['LIKE','fp_time',Yii::$app->formatter->asDate($fromdate, 'yyyy-MM-dd')])->count();
if($totalthumbsfound=='0')
{

    $fatherno = app\modules\student\models\StuGuardians::find()->select('guardian_mobile_no')->andWhere(['guardia_stu_master_id' => $sd['stu_master_id']])->andWhere(['guardian_relation' => 'Father'])->andWhere(['<>','guardian_mobile_no','0'])->one();

                        echo "<tr>";
                        echo "<td class='text-center'>".$i."</td>";
                    

                        echo "<td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_unique_id."</td><td class='text-center'>".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_first_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_middle_name." ".StuInfo::findOne($sd['stu_master_stu_info_id'])->stu_last_name."</td><td class='text-center'>".$fatherno->guardian_mobile_no."<td>";
                    
                          
                        $i++;
                       
                        
                        echo "</tr>";
                    }
                     

                    }
                    echo "</table>";
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
