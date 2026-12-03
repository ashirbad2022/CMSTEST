<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;
use kartik\editable\Editable;
use app\modules\student\models\StuMaster;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\course\models\BatchesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


$this->title = Yii::t('academics', 'Manage Semester Registration by Student');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Semester registration')];
$this->params['breadcrumbs'][] =$this->title;
$section_data="";
if(isset($id))
{
    $stumodel = app\modules\academics\models\RegdSection::findOne($id);
    $mainmodel= app\modules\academics\models\Sturegdmaster::findOne($stumodel->xam_id);
    $batch=app\modules\course\models\Batches::findOne($mainmodel->batch_name);
    $x=$mainmodel->batch_name;
  

if($stumodel->s_type=='S')
{

$section_data.=app\modules\course\models\SectionDefined::findOne(['sid'=>$stumodel->section_name])->section_name;

}
else
{
 
$section_data.=app\modules\academics\models\HouseDefined::findOne($stumodel->section_name)->section_name;   

}

?>
<div class="col-xs-12">
    <div class="col-lg-10 col-sm-10 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', $batch->batch_name.'/'.$section_data.'/Semester-'.$mainmodel->semester) ?></h3></div>
    <div class="col-lg-2 col-sm-2 col-xs-12 no-padding" style="padding-top: 20px !important;">
       
        <div class="col-xs-12 left-padding">
          <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
        </div>
    </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
        <div class="box-body table-responsive">
            <div class="student-attendance-index">
   <?php
        \yii\widgets\Pjax::begin(
            [
                'id' => 'student_attendance_id',
                'enablePushState'=>false,
                'enableReplaceState' =>true,
            ]
        );
    ?>
        <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'pjaxSettings'=>[
'refreshGrid' => true,
'neverTimeout'=>true,
],
        'summary'=>'',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            

             ['label' => Yii::t('academics', 'Regd. No'),
          'attribute' => 'student_regd',
          'value' => function ($model) {                      
        return $model->studentBy->stu_unique_id;
    },
    
            ],

            ['label' => Yii::t('academics', 'Student'),
          'attribute' => 'student_name',
          'value' => function ($model) {                      
        return $model->studentBy->stu_first_name.' '.$model->studentBy->stu_middle_name.' '.$model->studentBy->stu_last_name;
    },
    
            ],
            
             ['label' => Yii::t('academics', 'Attendance'),
         'format'=>'raw',
          'value' => function ($model) use($x) {                      
        $whattoconsider = app\modules\academics\models\SemesterDefined::find()->andWhere(['sem_batch_master_id'=>$x, 'is_active'=>'0'])->all();
        
        if (!is_null($whattoconsider))
{
if (count($whattoconsider)>0)
{


foreach ($whattoconsider as $whatkey => $whatvalue) {
  
if($whatvalue->sem_section_house_type=='H'){

$cum_totalclassesheld="0";
  $cum_totalclassesattendedbystudentx="0";
  $cum_totalclassesheld = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_batch_id' => $x])->andWhere(['student_attendance_user_id' => StuMaster::findOne($model->s_id)->stu_master_user_id])->andWhere(['shst_semester' => $whatvalue->semester])->andWhere(['shst_section_house_type' => $whatvalue->sem_section_house_type])->andFilterWhere(['shst_section_house_id' => StuMaster::findOne($model->s_id)->student_master_house_id])->count();

    $cum_totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_batch_id' => $x])->andWhere(['student_attendance_user_id' => StuMaster::findOne($model->s_id)->stu_master_user_id])->andWhere(['shst_semester' => $whatvalue->semester])->andWhere(['shst_section_house_type' => $whatvalue->sem_section_house_type])->andFilterWhere(['shst_section_house_id' => StuMaster::findOne($model->s_id)->student_master_house_id])->andWhere(['student_attendance_present_absent' => 0])->count();

}

else if($whatvalue->sem_section_house_type=='S')
{
$cum_totalclassesheld="0";
  $cum_totalclassesattendedbystudentx="0";
  
  $cum_totalclassesheld = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_batch_id' => $x])->andWhere(['student_attendance_user_id' => StuMaster::findOne($model->s_id)->stu_master_user_id])->andWhere(['shst_semester' => $whatvalue->semester])->andWhere(['shst_section_house_type' => $whatvalue->sem_section_house_type])->andFilterWhere(['shst_section_house_id' => StuMaster::findOne($model->s_id)->stu_master_section_id])->count();
  
  $cum_totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_batch_id' => $x])->andWhere(['student_attendance_user_id' => StuMaster::findOne($model->s_id)->stu_master_user_id])->andWhere(['shst_semester' => $whatvalue->semester])->andWhere(['shst_section_house_type' => $whatvalue->sem_section_house_type])->andFilterWhere(['shst_section_house_id' => StuMaster::findOne($model->s_id)->stu_master_section_id])->andWhere(['student_attendance_present_absent' => 0])->count();
  
 


}

}

 if ($cum_totalclassesheld > 0)
        {
          if (round((($cum_totalclassesattendedbystudentx/$cum_totalclassesheld)*100),2)>=75)
          {
        return "<font color=\"green\"><b>".round((($cum_totalclassesattendedbystudentx/$cum_totalclassesheld)*100),2)."%</b></font>";
      }
      else
      {
         return "<font color=\"red\"><b>".round((($cum_totalclassesattendedbystudentx/$cum_totalclassesheld)*100),2)."%</b></font>";
        }
      }
      else
        {
         return "-";
        }

}
}
    },
    
            ],
            
            
             ['label' => Yii::t('academics', 'Dues'),
          'format'=>'raw',
          'value' => function ($model) {                      
        $stu_demand_total="0";
$stu_demand_total_newscms="0";
$stu_paid_gift="0";
$stu_paid_rb="0";
$stu_paid_newcms="0";
$string='Openning Balance';
$stu_demand_total = app\modules\fees\models\StudentDemandEntry::find()->andWhere(['u_reg'=>$model->studentBy->stu_unique_id])->andWhere(['<>','demand_name', $string])->andWhere(['status'=>0])->sum('demand_amount');
$stu_demand_total_newscms = app\modules\fees\models\StudentDemandEntry::find()->andWhere(['u_master'=>StuMaster::findOne($model->s_id)->stu_master_user_id])->andWhere(['status'=>0])->sum('demand_amount');
$stu_demand_total=$stu_demand_total+$stu_demand_total_newscms;
$stu_paid_gift = app\modules\fees\models\StudentPaidInGift::find()->andWhere(['u_reg'=>$model->studentBy->stu_unique_id])->sum('paid_amount');
$stu_paid_rb = app\modules\fees\models\StudentPaidInRb::find()->andWhere(['u_reg'=>$model->studentBy->stu_unique_id])->sum('amount_paid');
$stu_paid_newcms = app\modules\fees\models\FeesPaymentTransaction::find()->andWhere(['fees_pay_tran_collect_id'=>StuMaster::findOne($model->s_id)->stu_master_user_id])->sum('fees_pay_tran_amount');
$due=$stu_demand_total-($stu_paid_gift+$stu_paid_rb+$stu_paid_newcms);

$stu_refunded="0";
$stu_refunded_newcms="0";

$stu_refunded = app\modules\fees\models\StudentRefunds::find()->andWhere(['stu_reg'=>$model->studentBy->stu_unique_id])->sum('amount_refunded');
$stu_refunded_newcms = app\modules\fees\models\StudentRefundTransaction::find()->andWhere(['refund_stu_master_id'=>$model->s_id])->sum('ref_tran_amount');

$stu_refunded=$stu_refunded+$stu_refunded_newcms;

$due=$due+$stu_refunded;

if ($due > 0){
  $covered=round((($stu_paid_gift+$stu_paid_rb+$stu_paid_newcms)/($stu_demand_total+$stu_refunded))*100);
return "<font color='red'>Due:-".Yii::$app->formatter->asCurrency($due)."</font><br>Paid:-".$covered."%";

}
else {
    return Yii::$app->formatter->asCurrency($due);
          }
          }
            ],
            

          
            
            ['label'=>'Can Student Download?',
    'class'=>'kartik\grid\EditableColumn',
    'attribute'=>'downl_status',
    'format' => 'raw',
 
    'value' => function ($model)
    {
            
        if($model->downl_status=='0')
        {
            return '<i class="fa fa-check-square" style="font-size:24px; color:green;"></i>';
        }
        else
        {
            return '<i class="fa fa-square" style="font-size:24px; color:red;"></i>';
        }
    },
    'filter'=>['1'=>'Not Allowed', '0'=>'Allowed'],
    'editableOptions'=>[
        'header'=>'Download',
        'formOptions' => ['action' => ['downloadupdate']],
        'asPopover' => false,
        'inputType' => Editable::INPUT_DROPDOWN_LIST,
        'data' => [0 => 'Allowed', 1 => 'Not Allowed'],
        'options' => ['class'=>'form-control', 'placeholder'=>'...'],
        'displayValueConfig'=> [
        '0' => '<i class="fa fa-check-square" style="font-size:24px; color:green;"></i>',
        '1' => '<i class="fa fa-square" style="font-size:24px; color:red;"></i>',
        
    ],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'20%',
   
],

             
    
            ['class' => 'app\components\CustomActionColumn','template'=>''],
        ],
        ]); ?>
    <?php \yii\widgets\Pjax::end(); ?>
    </div>
      </div>
    </div>
</div>
<?php
}
else
{
   echo '<div class="alert alert-danger alert-dismissable">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
     <strong>Oops! </strong> This view encountered some error. Please inform Software Development Unit.</div>';
}


?>
