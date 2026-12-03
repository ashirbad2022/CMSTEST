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


$this->title = Yii::t('academics', 'Manage Admit Card Download by Student');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Admit Card'), 'url' => ['studentattendance/index']];
$this->params['breadcrumbs'][] =$this->title;



$section_data="";
if(isset($id))
{
    $xs = app\modules\academics\models\Admitcardmaster::findOne($id);
    $batch=app\modules\course\models\Batches::findOne($xs->batch_name);
    $x=$xs->batch_name;
    $ex_det=app\modules\academics\models\Examinationsitting::find()->select(['section_name','s_type'])->andWhere(['xam_id'=>$id])->groupBy(['section_name','s_type'])->all();
if(!is_null($ex_det))
{
    $c=0;
    foreach($ex_det as $e_d)
    {
        if($e_d->s_type=='S')
{
    $c++;
    if($c==1)
$section_data.=app\modules\course\models\SectionDefined::findOne(['sid'=>$e_d->section_name])->section_name;
else
$section_data.=",".app\modules\course\models\SectionDefined::findOne(['sid'=>$e_d->section_name])->section_name;
}
else
{
    $c++;
     if($c==1)
$section_data.=app\modules\academics\models\HouseDefined::findOne($e_d->section_name)->section_name;   
else
$section_data.=",".app\modules\academics\models\HouseDefined::findOne($e_d->section_name)->section_name;   
}  
    }
}

?>
<div class="col-xs-12">
    <div class="col-lg-10 col-sm-10 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', $xs->exam_name.'/'.$batch->batch_name.'/'.$section_data) ?></h3></div>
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
            
            [
    'label' => Yii::t('academics', 'Attendance'),
    'format' => 'raw',
    'value' => function ($model){
        $stuInfo = \app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id' => $model->s_id]); 
        $stuMaster = $stuInfo->stuInfoStuMaster ?? null;
        $whattoconsider = app\modules\academics\models\SemesterDefined::find()->andWhere(['sem_batch_master_id'=>$stuMaster->stu_master_batch_id, 'is_active'=>'0'])->all();



if (isset($whattoconsider))
{
if (count($whattoconsider)>0)
{


foreach ($whattoconsider as $whatkey => $whatvalue) {
  
if($whatvalue->sem_section_house_type=='H'){

$cum_totalclassesheld="0";
  $cum_totalclassesattendedbystudentx="0";
  $cum_totalclassesheld = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $stuMaster->stu_master_course_id])->andWhere(['shst_batch_id' => $stuMaster->stu_master_batch_id])->andWhere(['student_attendance_user_id' => $stuMaster->stu_master_user_id])->andWhere(['shst_semester' => $whatvalue->semester])->andWhere(['shst_section_house_type' => $whatvalue->sem_section_house_type])->andFilterWhere(['shst_section_house_id' => $stuMaster->student_master_house_id])->count();

    $cum_totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $stuMaster->stu_master_course_id])->andWhere(['shst_batch_id' => $stuMaster->stu_master_batch_id])->andWhere(['student_attendance_user_id' => $stuMaster->stu_master_user_id])->andWhere(['shst_semester' => $whatvalue->semester])->andWhere(['shst_section_house_type' => $whatvalue->sem_section_house_type])->andFilterWhere(['shst_section_house_id' => $stuMaster->student_master_house_id])->andWhere(['student_attendance_present_absent' => 0])->count();

}

else if($whatvalue->sem_section_house_type=='S')
{
$cum_totalclassesheld="0";
  $cum_totalclassesattendedbystudentx="0";
  $cum_totalclassesheld = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $stuMaster->stu_master_course_id])->andWhere(['shst_batch_id' => $stuMaster->stu_master_batch_id])->andWhere(['student_attendance_user_id' => $stuMaster->stu_master_user_id])->andWhere(['shst_semester' => $whatvalue->semester])->andWhere(['shst_section_house_type' => $whatvalue->sem_section_house_type])->andFilterWhere(['shst_section_house_id' => $stuMaster->stu_master_section_id])->count();

    $cum_totalclassesattendedbystudentx = app\modules\academics\models\StudentAttendance::find()->andWhere(['shst_course_id' => $stuMaster->stu_master_course_id])->andWhere(['shst_batch_id' => $stuMaster->stu_master_batch_id])->andWhere(['student_attendance_user_id' => $stuMaster->stu_master_user_id])->andWhere(['shst_semester' => $whatvalue->semester])->andWhere(['shst_section_house_type' => $whatvalue->sem_section_house_type])->andFilterWhere(['shst_section_house_id' => $stuMaster->stu_master_section_id])->andWhere(['student_attendance_present_absent' => 0])->count();


}

}



}
if($cum_totalclassesattendedbystudentx>0)
return round((($cum_totalclassesattendedbystudentx/$cum_totalclassesheld)*100),2);
else
return '';
}
    },
],

            
            
             [
    'label' => Yii::t('academics', 'Dues Summary'),
    'format' => 'raw',
    'value' => function ($model) {
        $stuInfo = \app\modules\student\models\StuInfo::findOne(['stu_info_stu_master_id' => $model->s_id]); 
        $stuMaster = $stuInfo->stuInfoStuMaster ?? null;

        if (!$stuInfo || !$stuMaster) {
            return "-";
        }

        $string = 'Openning Balance';

        $stu_demand_total = \app\modules\fees\models\StudentDemandEntry::find()
            ->andWhere(['u_reg' => $stuInfo->stu_unique_id])
            ->andWhere(['<>', 'demand_name', $string])
            ->andWhere(['status' => 0])
            ->sum('demand_amount');

        $stu_demand_total_newscms = \app\modules\fees\models\StudentDemandEntry::find()
            ->andWhere(['u_master' => $stuMaster->stu_master_user_id])
            ->andWhere(['status' => 0])
            ->sum('demand_amount');

        $stu_demand_total += $stu_demand_total_newscms;

        $stu_paid_gift = \app\modules\fees\models\StudentPaidInGift::find()
            ->andWhere(['u_reg' => $stuInfo->stu_unique_id])
            ->sum('paid_amount');

        $stu_paid_rb = \app\modules\fees\models\StudentPaidInRb::find()
            ->andWhere(['u_reg' => $stuInfo->stu_unique_id])
            ->sum('amount_paid');

        $stu_paid_newcms = \app\modules\fees\models\FeesPaymentTransaction::find()
            ->andWhere(['fees_pay_tran_collect_id' => $stuMaster->stu_master_user_id])
            ->sum('fees_pay_tran_amount');

        $due = $stu_demand_total - ($stu_paid_gift + $stu_paid_rb + $stu_paid_newcms);

        $stu_refunded = \app\modules\fees\models\StudentRefunds::find()
            ->andWhere(['stu_reg' => $stuInfo->stu_unique_id])
            ->sum('amount_refunded');

        $stu_refunded_newcms = \app\modules\fees\models\StudentRefundTransaction::find()
            ->andWhere(['refund_stu_master_id' => $model->s_id])
            ->sum('ref_tran_amount');

        $due += ($stu_refunded + $stu_refunded_newcms);

        if ($due > 0) {
            $covered = round((($stu_paid_gift + $stu_paid_rb + $stu_paid_newcms) / ($stu_demand_total + $stu_refunded + $stu_refunded_newcms)) * 100);
            return "<font color='red'>Due:-" . Yii::$app->formatter->asCurrency($due) . "</font><br>Paid:-" . $covered . "%";
        } else {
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
