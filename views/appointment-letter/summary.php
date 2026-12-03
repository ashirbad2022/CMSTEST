<?php
setlocale(LC_MONETARY, 'en_IN');
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\CoursesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Requisition Sanction and Fund Release Summary');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Expenditure'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= Yii::$app->session->getFlash('msg') ?>
<style>
.truncate {
   max-width: 200px !important;
   overflow: hidden;
   white-space: nowrap;
   text-overflow: ellipsis;
}

.truncate:hover{
   overflow: visible;
   white-space: normal;
   width: auto;
}
</style>
<?php
$allaccounts=\app\modules\expenditure\models\ExpenditureAccountMaster::find()->all();
if(count($allaccounts)>0)
{
    foreach($allaccounts as $acc)
    {
        $whether_pending_to_be_activated="0";
        $content="";
       
        $alltimetotalapproved="0";
        $alltimetotalapprovedold="0";
        $oldrmsapproved="0";
        $approvedinnewcms="0";
        $newrmsapproved="0";
        $nooofrequisitions="0";
        
        unset($greatestday);
        unset($last_day_of_sanction);
        unset($approvedlastday);
        unset($approvedlastdaytotalno);
        unset($fundreceived);
        unset($fundreceivedlastdate);
        unset($fundreceivedlastdatetotal);
        $approvedinnewcms= \app\modules\expenditure\models\ExpenditureRequisition::find()->andWhere(['account_master_name'=>$acc->id])->sum('amount_approved');
       $newrmsapproved= \app\modules\expenditure\models\ExpenditureRequisition::find()->andWhere(['account_master_name'=>$acc->id])->andWhere(['is_approved'=>0])->count();
       
       if($newrmsapproved>0){
         $greatestday=\app\modules\expenditure\models\RequisitionRecommendation::find()->joinWith('requisitionNo')->andWhere(['account_master_name'=>$acc->id])->andWhere(['is_approved'=>0])->max('exp_requisition_recommendation.created_at');
         if(isset($greatestday)){
             $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
             $timetoconsider=date('Y-m-d 00:00:01', strtotime($greatestday));
             $approvedlastday=\app\modules\expenditure\models\RequisitionRecommendation::find()->joinWith('requisitionNo')->andWhere(['account_master_name'=>$acc->id])->andWhere(['is_approved'=>0])->andWhere(['>=','exp_requisition_recommendation.created_at',$timetoconsider])->sum('amount_approved');
             $approvedlastdaytotalno=\app\modules\expenditure\models\RequisitionRecommendation::find()->joinWith('requisitionNo')->select('req_no')->distinct()->andWhere(['account_master_name'=>$acc->id])->andWhere(['is_approved'=>0])->andWhere(['>=','exp_requisition_recommendation.created_at',$timetoconsider])->count();
         }
       }
       
       
       $fundreceived= \app\modules\expenditure\models\Funding::find()->andWhere(['req_acc'=>$acc->id])->sum('cheque_amount');
       $fundreceivedlastdate= \app\modules\expenditure\models\Funding::find()->andWhere(['req_acc'=>$acc->id])->max('rec_date');
       if($fundreceivedlastdate!='')
       {
       $fundreceivedlastdatetotal= \app\modules\expenditure\models\Funding::find()->andWhere(['req_acc'=>$acc->id,'rec_date'=>$fundreceivedlastdate])->sum('cheque_amount');    
       }
       if($fundreceivedlastdatetotal>0){$fundreceivedlastdate=date('d-m-Y', strtotime($fundreceivedlastdate));}
       else
       {
           $fundreceivedlastdate='N/A';
       }
       
        if($acc->id=='1'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitions::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitions::find()->andWhere(['approved_director'=>'Y'])->count();
           $fundreceived=$fundreceived+14461648;
        }
        if($acc->id=='2'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='3'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='4'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='5'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='6'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='7'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='8'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='9'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='10'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='11'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='12'){$alltimetotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y'])->sum('amount_approved');
            $oldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y'])->count();
            if($greatestday=='')
            {
            $greatestday=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y'])->max('date_r'); 
            $last_day_of_sanction=date('d-m-Y', strtotime($greatestday));
            $approvedlastday=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->sum('amount_approved');
            $approvedlastdaytotalno=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y','date_r'=>$greatestday])->count();
            }
        }
        if($acc->id=='13'){}
        
        
       
       $alltimetotalapproved=$alltimetotalapproved+$alltimetotalapprovedold+$approvedinnewcms;
       $nooofrequisitions=$nooofrequisitions+$oldrmsapproved+$newrmsapproved;
      ?>
      <div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', $acc->account_master_name) ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
   
    
    <div class="col-xs-12 left-padding">
    
    </div>
  </div>
</div>
<div>
    <?php
    $allfinancialsessions=\app\modules\expenditure\models\Financialyear::find()->orderBy(['session'=>SORT_DESC])->all();
        foreach($allfinancialsessions as $afs)
        {
         $balance_amount="0";
        $whether_pending_to_be_activated++; 
        $currentsessiontotalapproved="0";
        $sessiontotalapprovedold="0";
        $sessionoldrmsapproved="0";
        $sessionapprovedinnewcms="0";
        $sessionnewrmsapproved="0";
        $sessionnooofrequisitions="0";
        
        unset($sessiongreatestday);
        unset($sessionlast_day_of_sanction);
        unset($sessionapprovedlastday);
        unset($approvedlastdaytotalnosession);
        unset($sessionfundreceived);
        unset($fundreceivedlastdatesession);
        unset($sessionfundreceivedlastdatetotal);
        $xyz=="0";
       $xyz=\app\modules\expenditure\models\RequisitionRecommendation::find()->joinWith('requisitionNo')->select('req_no')->distinct()->andWhere(['account_master_name'=>$acc->id])->andWhere(['is_approved'=>0])->andWhere(['>=','exp_requisition_recommendation.created_at',date('Y-m-d 00:00:01', strtotime($afs->start_date))])->andWhere(['<=','exp_requisition_recommendation.created_at',date('Y-m-d 23:59:59', strtotime($afs->end_date))])->count();
   
    if($xyz>0)
    {
    $xyzss=\app\modules\expenditure\models\RequisitionRecommendation::find()->joinWith('requisitionNo')->select('requisition_master_id')->distinct()->andWhere(['account_master_name'=>$acc->id])->andWhere(['is_approved'=>0])->andWhere(['>=','exp_requisition_recommendation.created_at',date('Y-m-d 00:00:01', strtotime($afs->start_date))])->andWhere(['<=','exp_requisition_recommendation.created_at',date('Y-m-d 23:59:59', strtotime($afs->end_date))])->all();
    
    foreach($xyzss as $xx)
    {
      
    $sessionapprovedinnewcms+= \app\modules\expenditure\models\ExpenditureRequisition::findOne($xx->requisition_master_id)->amount_approved; 
    $sessionnewrmsapproved++;
    }
    
         
    }
       
       
       if($sessionnewrmsapproved>0){
         $sessiongreatestday=\app\modules\expenditure\models\RequisitionRecommendation::find()->joinWith('requisitionNo')->andWhere(['account_master_name'=>$acc->id])->andWhere(['is_approved'=>0])->andWhere(['>=','exp_requisition_recommendation.created_at',date('Y-m-d 00:00:01', strtotime($afs->start_date))])->andWhere(['<=','exp_requisition_recommendation.created_at',date('Y-m-d 23:59:59', strtotime($afs->end_date))])->max('exp_requisition_recommendation.created_at');
         if(isset($sessiongreatestday)){
             $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
             $timetoconsider=date('Y-m-d 00:00:01', strtotime($sessiongreatestday));
             $sessionapprovedlastday=\app\modules\expenditure\models\RequisitionRecommendation::find()->joinWith('requisitionNo')->andWhere(['account_master_name'=>$acc->id])->andWhere(['is_approved'=>0])->andWhere(['>=','exp_requisition_recommendation.created_at',$timetoconsider])->andWhere(['>=','exp_requisition_recommendation.created_at',date('Y-m-d 00:00:01', strtotime($afs->start_date))])->andWhere(['<=','exp_requisition_recommendation.created_at',date('Y-m-d 23:59:59', strtotime($afs->end_date))])->sum('amount_approved');
             $approvedlastdaytotalnosession=\app\modules\expenditure\models\RequisitionRecommendation::find()->joinWith('requisitionNo')->select('req_no')->distinct()->andWhere(['account_master_name'=>$acc->id])->andWhere(['is_approved'=>0])->andWhere(['>=','exp_requisition_recommendation.created_at',$timetoconsider])->andWhere(['>=','exp_requisition_recommendation.created_at',date('Y-m-d 00:00:01', strtotime($afs->start_date))])->andWhere(['<=','exp_requisition_recommendation.created_at',date('Y-m-d 23:59:59', strtotime($afs->end_date))])->count();
         }
       }
       
       #
       $sessionfundreceived= \app\modules\expenditure\models\Funding::find()->andWhere(['req_acc'=>$acc->id])->andWhere(['>=','rec_date',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','rec_date',date('Y-m-d', strtotime($afs->end_date))])->sum('cheque_amount');
       $fundreceivedlastdatesession= \app\modules\expenditure\models\Funding::find()->andWhere(['req_acc'=>$acc->id])->andWhere(['>=','rec_date',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','rec_date',date('Y-m-d', strtotime($afs->end_date))])->max('rec_date');
       if($fundreceivedlastdatesession!='')
       {
       $sessionfundreceivedlastdatetotal= \app\modules\expenditure\models\Funding::find()->andWhere(['req_acc'=>$acc->id,'rec_date'=>$fundreceivedlastdatesession])->andWhere(['>=','rec_date',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','rec_date',date('Y-m-d', strtotime($afs->end_date))])->sum('cheque_amount');    
       }
       if($sessionfundreceivedlastdatetotal>0){$fundreceivedlastdatesession=date('d-m-Y', strtotime($fundreceivedlastdatesession));}
       else
       {
           $fundreceivedlastdatesession='N/A';
       }
       
       #
        if($acc->id=='1'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitions::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitions::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
        if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitions::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitions::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitions::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }   
        }
        if($acc->id=='2'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsRB::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }
        if($acc->id=='3'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsAV::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }
        if($acc->id=='4'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsAV2::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }
        if($acc->id=='5'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsAV3::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }
        if($acc->id=='6'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsAV4::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }
        if($acc->id=='7'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsAV5::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }
        if($acc->id=='8'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsGovt::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }
        if($acc->id=='9'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsResearch::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }
        if($acc->id=='10'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsPmkvy::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }
        if($acc->id=='11'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsCanteen::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }
        if($acc->id=='12'){$sessiontotalapprovedold=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->sum('amount_approved');
            $sessionoldrmsapproved=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->count();
            if($sessiongreatestday=='')
            {
            $sessiongreatestday=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y'])->andWhere(['>=','date_r',date('Y-m-d', strtotime($afs->start_date))])->andWhere(['<=','date_r',date('Y-m-d', strtotime($afs->end_date))])->max('date_r'); 
            $sessionlast_day_of_sanction=date('d-m-Y', strtotime($sessiongreatestday));
            $sessionapprovedlastday=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->sum('amount_approved');
            $approvedlastdaytotalnosession=\app\modules\expenditure\models\ExistingRequisitionsScst::find()->andWhere(['approved_director'=>'Y','date_r'=>$sessiongreatestday])->count();
            }
        }


        $currentsessiontotalapproved=$currentsessiontotalapproved+$sessiontotalapprovedold+$sessionapprovedinnewcms;
       $sessionnooofrequisitions=$sessionnooofrequisitions+$sessionoldrmsapproved+$sessionnewrmsapproved;
       if($currentsessiontotalapproved>0 AND $sessionnooofrequisitions>0)
       {
           $balance_amount=$sessionfundreceived-$currentsessiontotalapproved;
           if($balance_amount>0){$balance_amount="<b><font color='green'>Rs. ".money_format('%!i', $balance_amount)."</font></b>";}
           else
           {
           $balance_amount="<b><font color='red'>Rs. ".money_format('%!i', $balance_amount)."</font></b>";    
           }
    if($fundreceivedlastdatesession!='N/A'){$fundreceivedlastdatesession=date('d/m/Y', strtotime($fundreceivedlastdatesession));  }
       $content.="<tr><td class='text-left'>".$afs->session."</td><td class='text-left'>".date('d/m/Y', strtotime($afs->start_date))."-".date('d/m/Y', strtotime($afs->end_date))."</td><td class='text-left'>Rs. ".money_format('%!i', $currentsessiontotalapproved)."</td><td class='text-left'>".$sessionnooofrequisitions."</td><td class='text-left'>".date('d/m/Y', strtotime($sessionlast_day_of_sanction))."</td><td class='text-left'>".$approvedlastdaytotalnosession."</td><td class='text-left'>Rs. ".money_format('%!i', $sessionfundreceived)."</td><td class='text-left'>".$fundreceivedlastdatesession."</td><td class='text-left'>Rs. ".money_format('%!i', $sessionfundreceivedlastdatetotal)."</td><td class='text-left'>".$balance_amount."</td><td class='text-center'>";
       if(($whether_pending_to_be_activated=='1' OR $whether_pending_to_be_activated=='2') AND $sessionfundreceived-$currentsessiontotalapproved<0)
        {
         $content.=Html::a(Yii::t('academics', 'Export'), ['fund-request','id'=>$acc->id,'ses'=>$whether_pending_to_be_activated], ['class' => 'btn btn-block btn-info', 'target'=>'_blank']); 
        }
        else
       {
       $content.="&nbsp;";    
       }
       $content.="</td></tr>";    
       }
       
       
       
        unset($sessiongreatestday);
      unset($sessionlast_day_of_sanction);
      
        
      
        }
        if($content!='')
        {
             echo "<table class ='table-bordered table table-striped'><tr><th class='text-center'>".Yii::t('report', 'Session')."</th>
      <th class='text-center'>".Yii::t('report', 'Date Range')."</th>
      <th class='text-center'>".Yii::t('report', 'Total Amount Approved')."</th>
      <th class='text-center'>".Yii::t('report', 'Total No. of Requisitions')."</th>
      <th class='text-center'>".Yii::t('report', 'Last Date of Approval')."</th>
      <th class='text-center'>".Yii::t('report', 'No. of Requisitions Approved on Last Approval Day')."</th>
      <th class='text-center'>".Yii::t('report', 'Total Amount Released')."</th>
      <th class='text-center'>".Yii::t('report', 'Last Date of Fund Receive')."</th>
      <th class='text-center'>".Yii::t('report', 'Amount Released on Last Date')."</th><th class='text-center'>".Yii::t('report', 'Balance')."</th><th class='text-center'>&nbsp;</th></tr>".$content."</table>";
        }
        ?>
    <font face="verdana" size="1"><b>All Time Total:</b> Total cummulative amount of <b>Rs. <?=money_format('%!i', $alltimetotalapproved)?></b> sanctioned through <b><?=$nooofrequisitions?></b> no. of requisitions, out of which Total <b>Rs. <?=money_format('%!i', $approvedlastday)?></b> sanctioned in the last phase on <?php echo"<b>$last_day_of_sanction</b>";?> through <?php echo"<b>$approvedlastdaytotalno</b>";?> no. of requisitions. A Sum of <b>Rs. <?=money_format('%!i', $fundreceived)?></b> has since been issued against the requisitions the last being on <?php echo"<b>$fundreceivedlastdate</b>";?> amounting to <b>Rs. <?=money_format('%!i', $fundreceivedlastdatetotal)?></b></b> vide Cheque.</font>


</div>
      <?php
      unset($greatestday);
      unset($last_day_of_sanction);
    }
}
?>


