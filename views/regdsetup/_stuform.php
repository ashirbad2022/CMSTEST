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
use app\modules\academics\models\UniversitySubjects;

$this->title = Yii::t('report', 'Semester Registration Form');
$this->params['breadcrumbs'][] = $this->title;
$stop=0;
if(isset($counterhereis))
{
    if(isset($counterhereis->addresses->amountrestriction))
    {
$stuMaster = app\modules\student\models\StuMaster::find()->where(['stu_master_user_id' => Yii::$app->getid->getId()])->one();
$stuInfo = app\modules\student\models\StuInfo::findOne($stuMaster->stu_master_stu_info_id);

$stu_demand_total="0";
$stu_demand_total_newscms="0";
$stu_paid_gift="0";
$stu_paid_rb="0";
$stu_paid_newcms="0";
$string='Openning Balance';
$youpaid="0";
$stu_refunded="0";
$stu_refunded_newcms="0";

$stu_demand_total = app\modules\fees\models\StudentDemandEntry::find()->andWhere(['u_reg'=>$stuInfo->stu_unique_id])->andWhere(['<>','demand_name', $string])->andWhere(['status'=>0])->sum('demand_amount');
$stu_demand_total_newscms = app\modules\fees\models\StudentDemandEntry::find()->andWhere(['u_master'=>$stuMaster->stu_master_user_id])->andWhere(['<>','demand_name', 39])->andWhere(['status'=>0])->sum('demand_amount');
$stu_demand_total=$stu_demand_total+$stu_demand_total_newscms;
$stu_paid_gift = app\modules\fees\models\StudentPaidInGift::find()->andWhere(['u_reg'=>$stuInfo->stu_unique_id])->sum('paid_amount');
$stu_paid_rb = app\modules\fees\models\StudentPaidInRb::find()->andWhere(['u_reg'=>$stuInfo->stu_unique_id])->sum('amount_paid');
$stu_paid_newcms = app\modules\fees\models\FeesPaymentTransaction::find()->andWhere(['fees_pay_tran_collect_id'=>$stuMaster->stu_master_user_id])->sum('fees_pay_tran_amount');

$stu_refunded = app\modules\fees\models\StudentRefunds::find()->andWhere(['stu_reg'=>$stuInfo->stu_unique_id])->sum('amount_refunded');
$stu_refunded_newcms = app\modules\fees\models\StudentRefundTransaction::find()->andWhere(['refund_stu_master_id'=>$stuMaster->stu_master_id])->sum('ref_tran_amount');

$stu_refunded=$stu_refunded+$stu_refunded_newcms;

$stu_demand_total_newscms_bookingadvance = app\modules\fees\models\StudentDemandEntry::find()->andWhere(['u_master'=>$stuMaster->stu_master_user_id])->andWhere(['demand_name'=> 39])->andWhere(['status'=>0])->sum('demand_amount');
$stu_demand_total_newscms_bookingadvance=$stu_demand_total_newscms_bookingadvance-($stu_demand_total_newscms_bookingadvance*2);

$youpaid=$stu_paid_gift+$stu_paid_rb+$stu_paid_newcms+$stu_demand_total_newscms_bookingadvance;

$considerfordueaction=$stu_paid_gift+$stu_paid_rb+$stu_paid_newcms;

if ($stu_refunded>0)
{
$due=($stu_demand_total-$youpaid)+$stu_refunded;
}
else
{
$due=$stu_demand_total-$youpaid;	
}


if ($stu_demand_total<0){$hisherdues="0";}
else {$hisherdues=$stu_demand_total;}

$percpaid=($youpaid/$stu_demand_total)*100;
//echo $counterhereis->addresses->id;
//$isallowed=app\modules\academics\models\StuRegd::find()->andWhere(['e_id'=>$counterhereis->addresses->id,'s_id'=>$stuMaster->stu_master_id])->One();
$counterhereisxx=\app\modules\academics\models\RegdSection::find()->andWhere(['xam_id'=>$counterhereis->id])->andWhere(['OR',['s_type'=>'S','section_name'=>$secsu],['s_type'=>'H','section_name'=>$house]])->andWhere(['>=','exam_date',date('Y-m-d')])->one();
//echo $counterhereisx->id;
$isallowed=app\modules\academics\models\StuRegd::find()->andWhere(['s_id'=>$stuMaster->stu_master_id,'e_id'=>$counterhereisxx->id])->One();

if(isset($isallowed) AND $isallowed->downl_status==0)
{
   
}
else if(!isset($isallowed) OR $isallowed->downl_status==1)
{
    
    $stop++;
    echo "<div class=\"col-lg-12 col-sm-12 col-xs-12 no-padding\" style=\"padding-top: 20px !important;\">
        	    <div class=\"alert alert-danger alert-dismissable\">
        	        <h4><i class=\"fa fa-warning\"></i>&nbsp;&nbsp;Obtain permission from Examination Section.</h4>
        	        </div>
        	   </div> ";
if($percpaid<$counterhereis->addresses->amountrestriction)
{
    
    
echo "<hr> <div class=\"col-lg-12 col-sm-12 col-xs-12 no-padding\" style=\"padding-top: 20px !important;\">
        	    <div class=\"alert alert-danger alert-dismissable\">
        	        <h4><i class=\"fa fa-warning\"></i>&nbsp;&nbsp;Your fees are overdue. Reminder to pay fees as soon as possible to continue with registration. For more information contact Examination Section.</h4>
        	        </div>
        	   </div>  ";
}
}

}


   
    
       ?>
       <div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> Last date for registration: <?= date('d/m/Y',strtotime($counterhereis->addresses->exam_date)) ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         
	              
                </div>
            </div><!-- /.box-header -->

<?php
//echo $counterhereis->id;
$counterhereisx=\app\modules\academics\models\RegdSection::find()->andWhere(['xam_id'=>$counterhereis->id])->andWhere(['OR',['s_type'=>'S','section_name'=>$secsu],['s_type'=>'H','section_name'=>$house]])->andWhere(['>=','exam_date',date('Y-m-d')])->one();

?>
            <div class="box-body table-responsive no-padding">
               <table class ='table-bordered table table-striped' id='tbl'>
                	<tr>
                	    <th class='text-center'><font color='red'>Sl.No.</font></th>
                	    <th class='text-center'><font color='red'>Subject Code</font></th>
                	    <th class='text-left'><font color='red'>Subject Name</font></th>
                	</tr>
                	<?php
                	$codes=explode(',',$counterhereisx->paper_code);
                	$sl=0;
                	foreach($codes as $c)
                	{
                	    $x=UniversitySubjects::findOne(['subject_code'=>$c]);
                	    if(isset($x))
                	    {
                	    $sl++;
                echo "<tr>
                	    <th class='text-center'>".$sl."</th>
                	    <th class='text-center'>".$c."</th>
                	    <th class='text-left'>".$x->subject_name."</th>
                	</tr>";
                	    }
                	}
                	?>
                	
                	</table>
                <?php
                if($stop==0)
                {
                 if(isset($isallowed->submit_status))
                 {
                     echo "<div class=\"col-lg-12 col-sm-12 col-xs-12 no-padding\" style=\"padding-top: 20px !important;\">
        	    <div class=\"alert alert-success alert-dismissable\">
        	        <h4><i class=\"fa fa-info\"></i>&nbsp;&nbsp;Your Application was Submitted.</h4>
        	        </div>
        	   </div>  ";
                 }
                 else
                 {
                    ?>
                
                	<?php $form = ActiveForm::begin([
            'id' => 'subjectteacher-form',
            'action' => ['student'],
            'enableAjaxValidation' => false,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-12">
        <?php echo $form->field($isallowed, 'a_id')->hiddenInput(['value' =>$isallowed->a_id])->label(false);
       ?>
       <?php echo $form->field($isallowed, 'downl_status')->checkbox(['uncheck' => 'Disabled', 'value' => '1'])->label(false);
       ?>
    </div>
   
</div>
    <div class="form-group col-xs-12 col-sm-6 col-lg-4 no-padding edusecArLangCss">
    <div class="col-xs-6">
        <?= Html::submitButton($isallowed->isNewRecord ? Yii::t('academics', 'Submit') : Yii::t('academics', 'Update'), ['class' => $isallowed->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
    </div>
    <div class="col-xs-6">
    <?= Html::resetButton(Yii::t('academics', 'Reset'),['class' => 'btn btn-default btn-block']) ?>
    </div>
     </div>

    <?php ActiveForm::end(); ?>
    <?
                 }
                }
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
       <?php
    
}
?>


