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
use app\modules\student\models\StuGuardians;
use app\modules\student\models\StuAddress;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuCategory;
use app\modules\employee\models\EmpMaster;
use app\modules\employee\models\EmpInfo;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use app\modules\course\models\Section;
use app\modules\course\models\SectionDefined;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\Examinationsitting;
use app\modules\academics\models\Admitcardmaster;

$this->title = Yii::t('report', 'Student Info Report');
$this->params['breadcrumbs'][] = $this->title;
$column="0";

$ex_det=Examinationsitting::find()->andWhere(['id'=>$id])->one();
$ex_head=Admitcardmaster::find()->andWhere(['id'=>$ex_det->xam_id])->one();
if($ex_det->s_type=='S')
{
$student_data=StuMaster::find()->andWhere(['stu_master_batch_id'=>$ex_head->batch_name,'stu_master_section_id'=>$ex_det->section_name])->all();
}
else
{
$student_data=StuMaster::find()->andWhere(['stu_master_batch_id'=>$ex_head->batch_name,'student_master_house_id'=>$ex_det->section_name])->all();    
}
?>

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $ex_head->exam_name ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         
	              
                </div>
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
                <?php
              
                if(!empty($student_data))
                {
                    $sl=0;
                	
                	echo "<fieldset><table class ='table-bordered table table-striped'><form action='/index.php?r=academics%2Fadmitcard%2Fpdfgenerate' method='post'><div class='checkbox'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th><th class='text-center'>".Yii::t('report', 'Regd No.')."</th><th class='text-center'>".Yii::t('report', 'Student Name')."</th>";
                	echo "<th><input type='checkbox' class='checkall' id='check_all_id'>
        <label for='check_all_id'> Select/Deselect All</label></th>";

                	echo "</tr>";
                	foreach($student_data as $s)
                	{
                	    $sl++;
                     
                     echo "<tr><td class='text-left'>".$sl."</td><td class='text-left'>".StuInfo::findOne($s->stu_master_stu_info_id)->stu_unique_id."</td><td class='text-left'>".StuInfo::findOne($s->stu_master_stu_info_id)->stu_first_name."".StuInfo::findOne($s->stu_master_stu_info_id)->stu_middle_name." ".StuInfo::findOne($s->stu_master_stu_info_id)->stu_last_name."</td>"; 
                     echo "<td><input type='checkbox' name='dem_id[]' value=".$s->stu_master_id." checked='checked'></td></tr>";
                        
                	}



                    echo "<tr><th><input type=\"hidden\" name=\"_csrf\" value=".Yii::$app->request->getCsrfToken()."><input type=\"hidden\" name=\"_batch\" value=".$ex_head->batch_name."><input type=\"hidden\" name=\"_stype\" value=".$ex_det->s_type."><input type=\"hidden\" name=\"_section\" value=".$ex_det->section_name."><input type=\"hidden\" name=\"_exam\" value=".$ex_det->xam_id."><input type=\"submit\" name=\"demand\" value=\"Generate Admit Card\"></th></tr>";

                    echo "</div></form>";
                    echo "</table></fieldset>";
                    
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
<script>
$(function () {
    $('.checkall').click(function () {
        $(this).parents('fieldset:eq(0)').find(':checkbox').prop('checked', this.checked);
        if(this.checked)
           $(this).parents("fieldset:eq(0)").find(".checkbox").prop("checked",true);
        else
           $(this).parents("fieldset:eq(0)").find(".checkbox").prop("checked",false);
    });
});

$(document).ready(function(){
    $('.btn.generate').click(function (e) {
        if($("input[type=checkbox]:checked").length === 0)
        {
            e.preventDefault();
            alert("<?php echo Yii::t('report', 'Please select atleast one checkbox') ?>");
            return false;
        }
    });
});
</script>