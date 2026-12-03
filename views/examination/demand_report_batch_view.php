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
use app\modules\student\models\StuMaster;
use app\modules\course\models\Batches;
use app\modules\course\models\SectionDefined;
use app\modules\fees\models\StudentDemandEntry;
use app\modules\fees\models\FeesPaymentTransaction;
use app\modules\fees\models\Demandpricesetup;

$this->title = Yii::t('report', 'Demand and Paid Report of '.SectionDefined::findOne($selected_section)->section_name.' Branch of '.Batches::findOne($selected_batch)->batch_name.' Batch for Session '.$selected_session );
$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = Yii::t('report', Demandpricesetup::findOne($selected_demand)->demand_master_name);

?>
 
 
 <div class="col-xs-12">
  <div class="col-lg-9 col-sm-9 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo '<strong>'.Demandpricesetup::findOne($selected_demand)->demand_master_name.'</strong> Report of <strong>'.SectionDefined::findOne($selected_section)->section_name.'</strong> Branch of <strong>'.Batches::findOne($selected_batch)->batch_name.'</strong> Batch for Session <strong>'.$selected_session.'</strong>'; ?></h3></div>
  <div class="col-lg-3 col-sm-3 col-xs-12 no-padding" style="padding-top: 20px !important;">
	
	<div class="col-xs-6 left-padding">
	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['student-fees'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	</div>
	<div class="col-xs-6 left-padding">
		<?= Html::a('<i class="fa fa-file-excel-o"></i> '.Yii::t('report', "Excel"), ['batchinforeportexcel','s'=>$selected_session,'b'=>$selected_batch,'q'=>$selected_section,'d'=>$selected_demand], [
            'class' => 'btn btn-block btn-info','target'=>'_blank',
            'data' => [
                'confirm' => Yii::t('course', 'Are you sure you want to export the data to Excel?'),
                'method' => 'post',
            ],
        ]) ?> 
	</div>
  </div>
</div>


 




<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
         

            <div class="box-body table-responsive no-padding">
                
             <?php
             
             $selected_session_end=substr($selected_session,5);
             $selected_session_end="$selected_session_end-07-31";
             $selected_session_start=substr($selected_session,0,4);
             $selected_session_start="$selected_session_start-08-01";
             
                $demands=StudentDemandEntry::find()->joinWith('stuDetail')->select('u_master')->andWhere(['demand_session'=>$selected_session])->andWhere(['demand_name'=>$selected_demand])->andWhere(['stu_master.stu_master_batch_id'=>$selected_batch])->andWhere(['stu_master.stu_master_section_id'=>$selected_section])->andWhere(['status'=>0])->distinct()->all();
                if(count($demands)>0)
                {
                echo "<table class ='table-bordered table table-striped'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th><th class='text-center'>".Yii::t('report', 'Regd No.')."</th><th class='text-center'>".Yii::t('report', 'Student Name')."</th><th class='text-center'>".Yii::t('report', 'Demand Raised')."</th><th class='text-center'>".Yii::t('report', 'Amount Paid')."</th></tr>";    
                }
               
                if(count($demands)>0)
                {$sl=0;
                    foreach($demands as $d)
                    {
                        $sl++;
                     
                	echo "<tr><th class='text-left'>".Yii::t('report', $sl)."</th><td class='text-left'>".Yii::t('report', StuInfo::findOne(['stu_info_stu_master_id'=>StuMaster::findOne(['stu_master_user_id'=>$d->u_master])->stu_master_id])->stu_unique_id)."</td><td class='text-left'>".Yii::t('report', StuInfo::findOne(['stu_info_stu_master_id'=>StuMaster::findOne(['stu_master_user_id'=>$d->u_master])->stu_master_id])->stu_first_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>StuMaster::findOne(['stu_master_user_id'=>$d->u_master])->stu_master_id])->stu_middle_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>StuMaster::findOne(['stu_master_user_id'=>$d->u_master])->stu_master_id])->stu_last_name)."</td><td class='text-left'>".Yii::$app->formatter->asCurrency(StudentDemandEntry::find()->andWhere(['demand_session'=>$selected_session])->andWhere(['demand_name'=>$selected_demand])->andWhere(['u_master'=>$d->u_master])->andWhere(['status'=>0])->sum('demand_amount'))."</td><td class='text-left'>";
                	
                	if(FeesPaymentTransaction::find()->andWhere(['fees_pay_tran_collect_id'=>$d->u_master])->andWhere(['fees_towards'=>$selected_demand])->andWhere(['>=','fees_pay_tran_date',$selected_session_start])->andWhere(['<=','fees_pay_tran_date',$selected_session_end])->sum('fees_pay_tran_amount')>0)
                	{
                	echo Yii::t('report', Yii::$app->formatter->asCurrency(FeesPaymentTransaction::find()->andWhere(['fees_pay_tran_collect_id'=>$d->u_master])->andWhere(['fees_towards'=>$selected_demand])->andWhere(['>=','fees_pay_tran_date',$selected_session_start])->andWhere(['<=','fees_pay_tran_date',$selected_session_end])->sum('fees_pay_tran_amount')))."</td></tr>";     
                	}
                	else
                	{
                	 echo "-</td></tr>";       
                	}
                	
                	 
                        
                    }
                    
                echo "</table>";    
                }
                
                 if(count($demands)==0)
                {
                echo "<br><br>&nbsp;&nbsp;&nbsp;-No results found! -<br><br>";    
                }
                
             ?>
                
            </div>
        </div>
    </div> <!---./end box-body--->
</div>
