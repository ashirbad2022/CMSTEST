<?php 
setlocale(LC_MONETARY, 'en_IN');
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\modules\fees\models\FeesPaymentTransaction;
use app\modules\fees\models\AdmissionbookingPaymentTransaction;
use app\modules\fees\models\CooperativestorePaymentTransaction;
?>
<html>
<head>
<title><?= $title ?></title>
<link rel="stylesheet" type="text/css" href="<?php echo Yii::$app->request->baseUrl;?>/css/print-receipt-voucher.css" media="screen, print, projection" />
  <link href="/assets/3925ecc2/css/bootstrap.css" rel="stylesheet">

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
$orgData = \app\models\Organization::find()->asArray()->one(); 
?>



 <table class="table" style="border:none; margin-bottom: 0px; margin-top: 0px; padding: 0px;">
			<tr>
				<td style="border-top: 0px;">
				    
            <img src="https://<?=$_SERVER['SERVER_NAME']?>/images/gift-college-logo.png" 'style'="height:10px;">
      
    </td>
				<td style="border-top: 0px;"><center><span class="text-left org-address">Fund Request for Expenditure of Approved Requisitions of</span><br><span class="text-left org-title">" <?=\app\modules\expenditure\models\ExpenditureAccountMaster::findOne($id)->account_master_name?>"</span></center></td>
			</tr>
			
		</table>
	<hr>
<table class ='table-bordered table table-striped' style="font-size:11px;">

    <?php
    $total="0";
    $pendingtotal="0";
    $arambh="0";
    if($ses=='1')
    {
     $afs=\app\modules\expenditure\models\Financialyear::find()->orderBy(['session'=>SORT_DESC])->one();    
    }
   if($ses=='2')
    {
     $afs=\app\modules\expenditure\models\Financialyear::find()->andWhere(['slno'=>7])->one();    
    }
   // $sessionfundreceived= \app\modules\expenditure\models\Funding::find()->andWhere(['req_acc'=>$id])->andWhere(['>=','rec_date',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','rec_date',date('Y-m-d', strtotime($afs->end_date))])->sum('cheque_amount');
    ?>

   <tr><th class='text-right'>Total Amount Sanctioned (<?=$afs->session?>&nbsp; Session):&nbsp;</th><td class='text-left'>&nbsp;Rs.&nbsp;<?=money_format('%!i', $approved)?></td></tr>
    <tr><th class='text-right'>Total Amount Released to Accounts towards Expenditure:&nbsp;</th><td class='text-left'>&nbsp;Rs.&nbsp;<?=money_format('%!i', $released)?></td></tr>
    <tr><th class='text-right'>Total Amount Requested :&nbsp;</th><td class='text-left'>&nbsp;Rs.&nbsp;<?=money_format('%!i', $amount)?></td></tr>
</table>

<table class ='table-bordered table table-striped' style="font-size:10px;">
    <tr><th class='text-center'>Requisition No.</th><th class='text-center'>Purpose of Material/Service</th><th class='text-center'>Date of Approval</th><th class='text-center'>Amount Approved</th><th class='text-center'>Cummulative Total</th><th class='text-center'>Pending</th></tr>

    <?php
  
   $xyzss=\app\modules\expenditure\models\RequisitionRecommendation::find()->joinWith('requisitionNo')->select('requisition_master_id')->distinct()->andWhere(['account_master_name'=>$id])->andWhere(['is_approved'=>0])->andWhere(['>=','exp_requisition_recommendation.created_at',date('Y-m-d 00:00:01', strtotime($afs->start_date))])->andWhere(['<=','exp_requisition_recommendation.created_at',date('Y-m-d 23:59:59', strtotime($afs->end_date))])->orderBy(['req_no'=>SORT_DESC])->all();
   $amounttomatch="0";
    if(count($xyzss))
    {
     foreach($xyzss as $x)
     {
         if($amounttomatch<$amount)
         {
             $arambh=$arambh+\app\modules\expenditure\models\ExpenditureRequisition::findOne($x->requisition_master_id)->amount_approved;
             echo"<tr><th class='text-left'>&nbsp;".\app\modules\expenditure\models\ExpenditureRequisition::findOne($x->requisition_master_id)->req_no."</th><td class='text-left'>&nbsp;".\app\modules\expenditure\models\ExpenditureRequisition::findOne($x->requisition_master_id)->requisition_purpose."</td><td class='text-left'>&nbsp;".date("d-m-Y", strtotime(\app\modules\expenditure\models\RequisitionRecommendation::find()->andWhere(['requisition_master_id'=>$x->requisition_master_id])->max('created_at')))."</td><td class='text-left'>&nbsp;Rs.&nbsp;".money_format('%!i', \app\modules\expenditure\models\ExpenditureRequisition::findOne($x->requisition_master_id)->amount_approved)."</td><td class='text-left'>&nbsp;Rs.&nbsp;".money_format('%!i', $arambh)."</td>";
             
         $total+=\app\modules\expenditure\models\ExpenditureRequisition::findOne($x->requisition_master_id)->amount_approved; 
         $amounttomatch+=\app\modules\expenditure\models\ExpenditureRequisition::findOne($x->requisition_master_id)->amount_approved;
         if($amounttomatch>$amount){
             
             echo "<td class='text-left'>&nbsp;Rs.&nbsp;".money_format('%!i', \app\modules\expenditure\models\ExpenditureRequisition::findOne($x->requisition_master_id)->amount_approved - ($amounttomatch-$amount))."</td></tr>";
             $pendingtotal+=\app\modules\expenditure\models\ExpenditureRequisition::findOne($x->requisition_master_id)->amount_approved - ($amounttomatch-$amount);
         }
         else{echo "<td class='text-left'>&nbsp;Rs.&nbsp;".money_format('%!i', \app\modules\expenditure\models\ExpenditureRequisition::findOne($x->requisition_master_id)->amount_approved)."</td></tr>";
             $pendingtotal+=\app\modules\expenditure\models\ExpenditureRequisition::findOne($x->requisition_master_id)->amount_approved;
         }
         
         }
        
         else
         break;
     }
    }
    
    
    if($amounttomatch<$amount){
    if($id=='1'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitions::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
              
        }
        if($id=='2'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
           
        }
        if($id=='3'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
           
        }
        if($id=='4'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
           
        }
        if($id=='5'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
           
        }
        if($id=='6'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
           
        }
        if($id=='7'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
            
        }
        if($id=='8'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
           
        }
        if($id=='9'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
           
        }
        if($id=='10'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
           
        }
        if($id=='11'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
            
        }
        if($id=='12'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->orderBy(['id'=>SORT_DESC])->all();
            
        }
        
        foreach($sessiontotalapprovedold as $therew)
        {
           if($amounttomatch<$amount)
         {
        $arambh=$arambh+$therew->amount_approved;
        echo"<tr><th class='text-left'>&nbsp;".$therew->id."</th><td class='text-left'>&nbsp;".$therew->material_purpose."</td><td class='text-left'>&nbsp;".date("d-m-Y", strtotime($therew->date_r))."</td><td class='text-left'>&nbsp;Rs.&nbsp;".money_format('%!i', $therew->amount_approved)."</td><td class='text-left'>&nbsp;Rs.&nbsp;".money_format('%!i', $arambh)."</td>";
          $total+=$therew->amount_approved; 
         $amounttomatch+=$therew->amount_approved;  
          if($amounttomatch>$amount){
             
             echo "<td class='text-left'>&nbsp;Rs.&nbsp;".money_format('%!i', $therew->amount_approved - ($amounttomatch-$amount))."</td></tr>";
             $pendingtotal+=$therew->amount_approved - ($amounttomatch-$amount);
         }
         else{echo "<td class='text-left'>&nbsp;Rs.&nbsp;".money_format('%!i', $therew->amount_approved)."</td></tr>";
             $pendingtotal+=$therew->amount_approved;
         }
         
         
         }
        
         else
         break; 
        }
    }
    echo "<tr><th class='text-right' colspan='3'>Total</th><td class='text-left'>&nbsp;Rs.&nbsp;".money_format('%!i', $total)."</td><td></td><th class='text-left'>&nbsp;Rs.&nbsp;".money_format('%!i', $pendingtotal)."</th>";
    ?>
   
</table>
<?php
if($pendingtotal-$total<0)
{
    echo "<strong>An amount of Rs.&nbsp;".money_format('%!i', $total-$pendingtotal)." from the last released amount was adjusted in the last requisition and hence total amount pending is Rs.&nbsp;".money_format('%!i', $pendingtotal)."</strong>";  
}
?>
</body>
</html>


