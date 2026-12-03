<?php
use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\TabularForm;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\student\models\StuMaster;
use app\modules\academics\models\Examinationsitting;
use app\modules\academics\models\Admitcardmaster;

$data = ArrayHelper::map(\app\modules\academics\models\Abnormalityexam::find()->asArray()->all(), 'ab_name', 'ab_name');
	foreach($data as $d)
		$langss[]=$d;
		
if (isset($id))
{
$current_exam=Examinationsitting::find()->andWhere(['id'=>$id])->One();
$current_exam_master=Admitcardmaster::find()->andWhere(['id'=>$current_exam->xam_id])->One();

if ($current_exam->s_type=='S')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id,1 as student_marks_present_absent'])->joinwith('stuInfos')->andWhere(['stu_master_batch_id'=>$current_exam_master->batch_name,'stu_master_section_id'=>$current_exam->section_name,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_info.stu_unique_id' => SORT_ASC]);
    
    $section = \app\modules\course\models\SectionDefined::findOne(['sid'=>$current_exam->section_name])->section_name;
}
else if ($current_exam->s_type=='H')
{
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id,1 as student_marks_present_absent'])->joinwith('stuInfos')->andWhere(['stu_master_batch_id'=>$current_exam_master->batch_name,'student_master_house_id'=>$current_exam->section_name,'is_status' => 0])->andWhere(['stu_master_stu_status_id'=>'0'])->orderBy(['stu_info.stu_unique_id'=> SORT_ASC]);
    
    $section = \app\modules\academics\models\HouseDefined::findOne($model->section_name)->section_name;
}
######################
$this->title = Yii::t('mentor', 'Examination Attendance');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Academics'), 'url' => ['index']];
$this->params['breadcrumbs'][] =$this->title;

######################

?>

<div class="col-xs-12">
    <div class="col-lg-11 col-sm-11 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', $current_exam_master->exam_name.'/'.$current_exam_master->batchBy->batch_name.'/'.$section.'/<font color="blue">'.$current_exam->paper_name.' ('.$current_exam->paper_code.')/ (Date of Examination: '.date("d-m-Y", strtotime($current_exam->exam_date)).' '.$current_exam->xamtime.')</font>') ?></h4></div>
    <div class="col-lg-1 col-sm-1 col-xs-12 no-padding" style="padding-top: 20px !important;">
        
        <div class="col-xs-12 left-padding">
         <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>   
        </div>
    </div>
</div>
<br><br>

<?php
$dataProvider = new \yii\data\ActiveDataProvider([
    'query' => $query,
    'pagination' => [
        'pagesize' => 300
    ]
]);

$form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['saveattendance'],
            'enableAjaxValidation' => false,
                ]);;

echo $form->field($model, 'paper_exam_id')->hiddenInput(['value'=> $current_exam->id])->label(false);



echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    
   'checkboxColumn' =>[
     'contentOptions' => ['style' => 'display:none;'],
     'headerOptions' => ['style' => 'display:none;'],
],
    
    // formName is mandatory for non active forms
    // you can get all attributes in your controller 
    // using $_POST['kvTabForm']
    //'formName'=>'kvTabForm',
    
    // set defaults for rendering your attributes
    'attributeDefaults'=>[
        'type'=>TabularForm::INPUT_TEXT,
    ],
    
    // configure attributes to display
    'attributes'=>[
        //'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Registration No.','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student Name','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'stu_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
        'student_marks_present_absent'=>['label'=>'Attendance','type'=>TabularForm::INPUT_WIDGET,'widgetClass'=>\kartik\widgets\SwitchInput::classname(),'options'=>['pluginOptions' => [
        'onColor' => 'success',
        'offColor' => 'danger',
        'onText' => '<i class="fa fa-check" style="color:#ffffff"></i>',
        'offText' => '<i class="fa fa-times" style="color:#ffffff"></i>',
    ]]],
        'rem'=>['label'=>'Remarks','type'=>TabularForm::INPUT_WIDGET,'widgetClass'=>\kartik\widgets\Select2::classname(),'options'=>['pluginOptions' => [
				'tags' => $langss,
				'maximumInputLength' => 5000,
				'multiple' => true
			],]],
        
        
        
        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Examination Attendance</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Save Attendance', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])

        ]
    ]
]);
ActiveForm::end(); 
}
?>



   