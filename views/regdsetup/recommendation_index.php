<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\expenditure\models\ExpenditureRequisitionPayee;
use app\modules\expenditure\models\Payee;
use app\modules\expenditure\models\ExpenditureAccountLevel;
use app\modules\expenditure\models\ExpenditureAccountHierarchy;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\CoursesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'My Action Taken Requisition Log');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Expenditure'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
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
<script>
$(function () {
  $('[data-toggle="popover"]').popover({placement: function() { return $(window).width() < 768 ? 'bottom' : 'right'; }})
})
</script>
<div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', 'My Action Taken Requisition Log') ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 left-padding">
     <?php if(Yii::$app->user->can("/expenditure/submit-requisition/create")) { ?>
             <?= Html::a(Yii::t('academics', 'ADD'), ['create'], ['class' => 'btn btn-block btn-success']) ?>
     <?php } ?>
    </div>
    <div class="col-xs-4 left-padding">
    <?php if(Yii::$app->user->can("/export-data/export-to-pdf")) { ?>
        <?= Html::a(Yii::t('academics', 'PDF'), ['/export-data/export-to-pdf', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-warning', 'target'=>'_blank']) ?>
    <?php } ?>
    </div>
    <div class="col-xs-4 left-padding">
    <?php if(Yii::$app->user->can("/export-data/export-excel")) { ?>
        <?= Html::a(Yii::t('academics', 'EXCEL'), ['/export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
    <?php } ?>
    </div>
  </div>
</div>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
    <div class="student-attendance-index">
    
        <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary'=>'',
        'columns' => [
              [
    'class'=>'kartik\grid\ExpandRowColumn',
    'width'=>'50px',
    'value'=>function ($model, $key, $index, $column) {
        return GridView::ROW_COLLAPSED;
    },
    'detail'=>function ($model, $key, $index, $column) {
        return Yii::$app->controller->renderPartial('_req_flow', ['model'=>$model]);
    },
    'headerOptions'=>['class'=>'kartik-sheet-style'], 
    'expandOneOnly'=>'true',
],
            ['class' => 'yii\grid\SerialColumn'],

            ['label' => Yii::t('academics', 'Requisition No.'),
          'attribute' => 'req_no',
          
          ],
             ['label' => Yii::t('academics', 'Expenditure Account'),
          'attribute' => 'account_master_name',
          'value' => 'accname.account_master_name',
          'filter' => ArrayHelper::map(app\modules\expenditure\models\ExpenditureAccountMaster::find()->where(['is_status' => 0])->orderBy(['account_master_name'=>SORT_ASC])->all(), 'id', 'account_master_name')
          ],
          'requisition_purpose',
          //'balance_position',
          ['label' => Yii::t('mentor', 'Date of Requirement'),
          'attribute' => 'required_on',
          'value' => function ($model, $key, $index, $widget) { 
                    return date("d-m-Y", strtotime($model->required_on));
                },
          'filter' => \yii\jui\DatePicker::widget([
                'model'=>$searchModel,
                'attribute'=>'required_on',
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
                    'changeYear'=> true,
        'defaultValue'=>null,
        'yearRange'=>'1900:'.(date('Y')+1),
        'defaultDate'=> null,],
           'options'=>[
        'id' => 'required_on',
                    'value' => NULL,
        'class'=>'form-control',
                     ],
            ]),
      'format' => 'html',
           
            ],
           //  'other_details',
           // 'requisition_info',
            [
          'label' => Yii::t('academics', 'Amount'),
          'value' => function ($model) {                      
        return Yii::$app->formatter->asCurrency($model->pointsamountsum);
    },
          
              ],
           [
          'label' => Yii::t('academics', 'Indentor'),
          'attribute' => 'created_by',
          'value' => function ($model) {                      
        return $model->subjectteacherEmployee->emp_first_name.' '.$model->subjectteacherEmployee->emp_middle_name.' '.$model->subjectteacherEmployee->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
              ],
              [
          'label' => Yii::t('academics', 'Payee'),
          'format'=>'raw',
          'value' => function ($model) { 
              $allpayees=ExpenditureRequisitionPayee::find()->andWhere(['requisition_id'=>$model->id])->all();
              $counter="0";
              foreach($allpayees as $thep)
              {$counter++;
              if($counter==1)
               return Payee::findOne($thep->payee)->payee_name; 
               else
               return "<hr>".Payee::findOne($thep->payee)->payee_name; 
              }
        
    },
             ],
          
            [
            'attribute'=>'is_approved',
            'format'=>'raw',
            'value'=>function ($model) { 
                    if($model->is_approved=='0')
                    {
                        return '<span class="glyphicon glyphicon-ok" style="color:green;"></span>';
                    }
                    if($model->is_approved=='1')
                    {
                        return '<span class="glyphicon glyphicon-remove"  style="color:red;"></span>';
                    }
                    if($model->is_approved=='2')
                    {
                        $dis="";
                        $levelids=ExpenditureAccountLevel::find()->andWhere(['acc_id'=>$model->account_master_name])->orderBy(['lev_name'=>SORT_ASC])->all();
                        if(count($levelids)>0)
                        {
                            $u="0";
                            $dis.="<table class ='table-bordered table table-striped' style='font-size: 11px; font-weight: bold;'>";
                          foreach($levelids as $lids)
                          {
                             
                             $allemp=ExpenditureAccountHierarchy::find()->andWhere(['levl_id'=>$lids->id])->all();
                             if(count($allemp)>0)
                             {
                                 $dis2="";
                                 $v=0;
                                 foreach($allemp as $aem)
                                 {
                                     if($aem->heads=='')
                                     {
                                     $v++;
                                     if($v==1)
                                  $dis2.=EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_title.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_first_name.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_middle_name.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_last_name; 
                                  else
                                  $dis2.="/ ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_title.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_first_name.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_middle_name.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_last_name;
                                 }
                                 else
                                 {
                                $alltheheadseligible=array();
                                $anotherarray=array();
                                 $alltheheadseligible=explode(',',$aem->heads);
                                 $anotherarray=array_unique($alltheheadseligible);
                                 foreach ($anotherarray as $athe)
                                 {
                                     if($athe==$model->sub_head)
                                     {
                                      $v++;
                                     if($v==1)
                                  $dis2.=EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_title.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_first_name.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_middle_name.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_last_name; 
                                  else
                                  $dis2.="/ ".EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_title.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_first_name.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_middle_name.' '.EmpInfo::findOne(['emp_info_emp_master_id'=>EmpMaster::findOne(['emp_master_user_id'=>$aem->emp_id])->emp_master_id])->emp_last_name;   
                                     }
                                 }
                                 }
                                 }
                             }
                             
                              $u++;
                             
                           $dis.="<tr><td class='text-left'>Level-".$u."</td><td class='text-left'>".$dis2."</td></tr>";  
                           
                          }
                          $dis.="</table>";
                        }
                        else
                        {
                            $dis.="";
                        }
                        
                        return '<button type="button" class="btn btn-secondary" style="border-radius: 50%;" data-html=true data-toggle="popover" title="Hierarchy Forecasting" data-trigger="focus" data-content="'.$dis.'"><span class="glyphicon glyphicon-info-sign"  style="color:#999900;"></span></button>';
                        
                    }
                    if($model->is_approved=='3')
                    {
                        return '<span class="glyphicon glyphicon-repeat"  style="color:maroon;"></span>';
                    }
                },
            'filter'=>['0'=>'Approved', '1'=>'Rejected', '2'=>'Under Processing', '3'=>'Running in Compliance']
            ],
             [
            'attribute'=>'amount_approved',
            'format'=>'raw',
            'value'=>function ($model) { 
                    if($model->is_approved=='0')
                    {
                        return Yii::$app->formatter->asCurrency($model->amount_approved);
                    }
                    if($model->is_approved=='1')
                    {
                        return '-';
                    }
                    if($model->is_approved=='2')
                    {
                        return '-';
                    }
                    if($model->is_approved=='3')
                    {
                        return '-';
                    }
                },
            
            ],
            
             ['label' => Yii::t('mentor', 'Approved On'),
          'attribute' => 'approved_on',
          'value'=>function($model)
		   {if(isset($model->approvedon))
		   {
		       if($model->is_approved=='0')
		       {
		       return Yii::$app->dateformatter->getDateDisplay($model->approvedon);    
		       }
		       else
		       return '-';
		   }
		       
		      else
		      return '-';
		      },
          'filter' =>'',
      'format' => 'html',
           
            ],
            
            ['class' => 'yii\grid\ActionColumn','template'=>'{view} {update} {delete}','buttons'=> [
                'update'=> function($url,$model) {
if ($model->created_by == \Yii::$app->user->identity->id AND $model->current_level==0) {

                    return Html::a( '<span class="glyphicon glyphicon-pencil"></span>', $url);

} 

                },
                'delete' => function ($url, $model, $key) {
                if ($model->created_by == \Yii::$app->user->identity->id AND $model->current_level==0) {
                    $options = [
                    'title' => Yii::t('yii', 'Delete'),
                    'aria-label' => Yii::t('yii', 'Delete'),
                    'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this requisition?'),
                    'data-method' => 'post',
                    'data-pjax' => '0',
                    ];
                    return Html::a('<span class="glyphicon glyphicon-trash"></span>', $url, $options);
                }
            },],],
        ],
        ]); ?>
  
       </div>
     </div>
   </div>
</div>
