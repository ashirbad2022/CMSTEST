<?php
use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\TabularForm;
use kartik\grid\GridView;
use yii\data\ArrayDataProvider;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\widgets\TimePicker;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\ModularTestAttendance;
use app\modules\student\models\StuMaster;
use app\modules\academics\models\Pa;

$v=SectionHouseSubjectTeacher::findOne($cid); 

$moduledata=ModularTestAttendance::find()->andWhere(['shst_master_id'=>$v->shst_id])->max('which_modul');


if($moduledata==0){$model->which_modul=1;}
else if($moduledata==1){$model->which_modul=2;}
else if($moduledata==2){$model->which_modul=3;}
else if($moduledata==3){$model->which_modul=4;}
else
$model->which_modul=0;

if($model->which_modul==0)
{
 echo "<font color='red'>Attedance taken for all modules</font>";
 exit;
}

if ($v->shst_section_house_type=='S')
{
   
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$v->shst_course_id,'stu_master_batch_id'=>$v->shst_batch_id,'stu_master_section_id'=>$v->shst_section_house_id,'is_status' => 0,'stu_master_stu_status_id'=>0])->orderBy(['att_serial' => SORT_ASC]);
}
else if ($v->shst_section_house_type=='H')
{
    
    $query = StuMaster::find()->select(['CONCAT(stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name) as studentname,stu_unique_id,att_serial,stu_master_id,stu_master_stu_info_id,stu_master_user_id'])->joinwith('stuInfos')->andWhere(['stu_master_course_id'=>$v->shst_course_id,'stu_master_batch_id'=>$v->shst_batch_id,'student_master_house_id'=>$v->shst_section_house_id,'is_status' => 0,'stu_master_stu_status_id'=>0])->orderBy(['att_serial' => SORT_ASC]);
}
    
    $dataProvider = new \yii\data\ActiveDataProvider([
    'query' => $query,
    'pagination' => [
        'pagesize' => 300
    ]
]);

$model->student_attendance_date = date("d-m-Y");




$form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['save'],
            'enableAjaxValidation' => false,
                ]);
     ?>  
<div class="col-xs-12">
 <div class="col-xs-12 col-sm-4 col-lg-2">
        <?= $form->field($model, 'student_attendance_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'student_attendance_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,
//'minDate' => '-1d',
                //'maxDate' => 0,
                ],
                'options'=>[
            'class'=>'form-control',
            'readonly' => 'readonly'
                     ],])->label('Exam date') ?>        
    </div>
    
    <div class="col-xs-12 col-sm-4 col-lg-2">
        <?php
        if($model->which_modul==1)
        {
         echo $form->field($model, 'which_modul',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Module-1','2'=>'Module-2','3'=>'Module-3','4'=>'Module-4'),array('size'=>1))->label('Module');   
        }
        else if($model->which_modul==2)
        {
         echo $form->field($model, 'which_modul',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Module-1','2'=>'Module-2','3'=>'Module-3','4'=>'Module-4'),array('size'=>1))->label('Module');   
        }
        
         else if($model->which_modul==3)
        {
         echo $form->field($model, 'which_modul',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Module-1','2'=>'Module-2','3'=>'Module-3','4'=>'Module-4'),array('size'=>1))->label('Module');   
        }
        
         else if($model->which_modul==4)
        {
         echo $form->field($model, 'which_modul',['inputOptions'=>[ 'class'=>'form-control'] ])-> listBox(array('1'=>'Module-1','2'=>'Module-2','3'=>'Module-3','4'=>'Module-4'),array('size'=>1))->label('Module');   
        }
        else
        {
            echo "<font color='red'>Attedance taken for all modules</font>";
        }
        
        ?>
          
    </div>

 <div class="col-xs-12 col-sm-12 col-lg-12 no-padding">
    <?= $form->field($model, 'shst_master_id')->hiddenInput(['value'=>$v->shst_id])->label(false); ?>
    <?= $form->field($model, 'shst_course_id')->hiddenInput(['value'=>$v->shst_course_id])->label(false); ?>
    <?= $form->field($model, 'shst_batch_id')->hiddenInput(['value'=>$v->shst_batch_id])->label(false); ?>
    <?= $form->field($model, 'shst_semester')->hiddenInput(['value'=>$v->shst_semester])->label(false); ?>
    <?= $form->field($model, 'shst_section_house_type')->hiddenInput(['value'=>$v->shst_section_house_type])->label(false); ?>
    <?= $form->field($model, 'shst_section_house_id')->hiddenInput(['value'=>$v->shst_section_house_id])->label(false); ?>
    <?= $form->field($model, 'shst_subject_id')->hiddenInput(['value'=>$v->shst_subject_id])->label(false); ?>
    <?= $form->field($model, 'shst_teacher_emp_user_id')->hiddenInput(['value'=>$v->shst_teacher_id])->label(false); ?>
    
    
   
   
   
    </div>
</div>
<div class="col-xs-12">
<?php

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
        'att_serial'=>['label'=>'Attendance Sl.No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'stu_unique_id'=>['label'=>'Regd No','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'studentname'=>['label'=>'Student','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'190px']],
        'stu_master_id'=>['style' => 'display:none','label'=>'','type'=>TabularForm::INPUT_HIDDEN],
       'student_marks_present_absent'=>[
            'type'=>TabularForm::INPUT_DROPDOWN_LIST, 
            'items'=>ArrayHelper::map(Pa::find()->orderBy('id')->asArray()->all(), 'id', 'name'),
            'columnOptions'=>['width'=>'185px']
        ],
        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i> Student Marks</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Save', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']) . ' ' . Html::a(Yii::t('academics', 'Back'), ['index'], ['type'=>'button','class' => 'btn btn-danger kv-batch-delete'])
        ]
    ]
]);
ActiveForm::end();
?>
</div>
