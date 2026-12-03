<?php
use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\TabularForm;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\student\models\StuMaster;
use app\modules\student\models\StuInfo;
use app\modules\course\models\Subjects;
use app\modules\academics\models\Examination;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\ExaminationDefined;
use app\modules\academics\models\StudentMarks;
?>
<style>
    input[type=text] {
  width: 50px;
}
</style>
<script>
$(function () {
  $('[data-toggle="popover"]').popover({placement: function() { return $(window).width() < 768 ? 'bottom' : 'left'; }})
})
</script>
<?php
$this->title = Yii::t('mentor', 'Laboratory Improvement Examination Marks');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Examination and Marks'), 'url' => ['index']];  
?>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
    <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-th-list"></i> Laboratory Improvement Examination Marks</h4></div>
    <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
        <div class="col-xs-4 left-padding">
            <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
        </div>
        <div class="col-xs-4 left-padding">
           
        </div>
        <div class="col-xs-4 left-padding">
            
        </div>
    </div>
</div>
<br><br>
<?php
if(\app\modules\student\models\ImprovementtestCart::find()->joinWith('masterBy')->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'appl_type'=>'im'])->andWhere(['or',['exam_name'=>'spllab'],['exam_name'=>'lex']])->andWhere(['locunlock'=>0])->count()>0)
	    {
	        $allsems=\app\modules\student\models\ImprovementtestCart::find()->joinWith('masterBy')->select('semester')->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'appl_type'=>'im'])->andWhere(['or',['exam_name'=>'spllab'],['exam_name'=>'lex']])->andWhere(['locunlock'=>0])->groupBy('semester')->all();
	        if(!is_null($allsems))
	        {
	           foreach($allsems as $sem)
                {
                    $allsubjects=\app\modules\student\models\ImprovementtestCart::find()->joinWith('masterBy')->select('subject_code')->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'appl_type'=>'im','semester'=>$sem->semester])->andWhere(['or',['exam_name'=>'spllab'],['exam_name'=>'lex']])->andWhere(['locunlock'=>0])->groupBy('subject_code')->all();  
                 if(!is_null($allsubjects))
            {
                foreach($allsubjects as $as)
                {
                    if(isset($as->subject_code))
                    {
                        
                        $allstus=\app\modules\student\models\ImprovementtestCart::find()->joinWith('masterBy')->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'appl_type'=>'im','subject_code'=>$as->subject_code,'semester'=>$sem->semester])->andWhere(['or',['exam_name'=>'spllab'],['exam_name'=>'lex']])->andWhere(['locunlock'=>0])->all(); 
                        if(isset($allstus))
       {
           foreach($allstus as $stu)
           {$su=Subjects::find()->andWhere(['subject_code'=>$as->subject_code])->One();
           
             $firstcheck=StudentMarks::find()->andWhere(['student_marks_student_master_id'=>$stu->stu_id])->andWhere(['student_marks_shst_subject_id' =>$su->subject_id])->andWhere(['student_marks_shst_semester'=>$sem->semester])->andWhere(['<>','student_marks_subjectexam_exam_id',45])->andWhere(['copied_for_recheck'=>'N'])->count();  
            if($firstcheck>0)   
               {
             $examis=StudentMarks::find()->andWhere(['student_marks_student_master_id'=>$stu->stu_id])->andWhere(['student_marks_shst_subject_id' =>$su->subject_id])->andWhere(['student_marks_shst_semester'=>$sem->semester])->andWhere(['<>','student_marks_subjectexam_exam_id',45])->andWhere(['copied_for_recheck'=>'N'])->One(); 
            if(isset($examis) AND ($examis->student_marks_subjectexam_exam_id==53 OR $examis->student_marks_subjectexam_exam_id==54 OR $examis->student_marks_subjectexam_exam_id==55 OR $examis->student_marks_subjectexam_exam_id==56 OR $examis->student_marks_subjectexam_exam_id==57 OR $examis->student_marks_subjectexam_exam_id==58 OR $examis->student_marks_subjectexam_exam_id==59 OR $examis->student_marks_subjectexam_exam_id==60 OR $examis->student_marks_subjectexam_exam_id==61 OR $examis->student_marks_subjectexam_exam_id==62))
            {
             $model=new Examination;
             $query = StudentMarks::find()->select(['student_marks_id','examination_defined.exam_name as which_exam', 'labperformance', 'labrecord','student_marks_present_absent'])->joinwith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>$stu->stu_id])->andWhere(['student_marks_shst_subject_id' =>Subjects::findOne(['subject_code'=>$as->subject_code])->subject_id])->andWhere(['student_marks_shst_semester'=>$sem->semester])->andWhere(['<>','student_marks_subjectexam_exam_id',45])->andWhere(['copied_for_recheck'=>'N']);
             
             $dataProvider = new \yii\data\ActiveDataProvider([
    'query' => $query,
    'pagination' => [
        'pagesize' => 300
    ]
]);

$isedittingblocked=0;
$form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarksimp'],
            'enableAjaxValidation' => false,
                ]);
   echo $form->field($model, 'stu_name')->hiddenInput(['value'=> $stu->stu_id])->label(false);     
   echo $form->field($model, 'subj_name')->hiddenInput(['value'=> Subjects::findOne(['subject_code'=>$as->subject_code])->subject_id])->label(false);     
                echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn'=>false,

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
        'which_exam'=>['label'=>'Exam Name','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'labperformance'=>['label'=>'Daily Performance & Viva Voce (40)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'labrecord'=>['label'=>'Lab Record (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        
        'lab_attendance'=>['label'=>'Lab Attendance','type'=>TabularForm::INPUT_STATIC,'value'=>function($model){if($model->student_marks_present_absent==1){return 10;}else
    {return '0';}
        }],
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
        'temp_total'=>['label'=>'Total','options'=>['style'=>'font-weight:bold'], 'type'=>TabularForm::INPUT_STATIC,'value'=>function($model){
            $total=0;
            if($model->student_marks_present_absent==1){
            $total+=10;
            $total+=$model->labperformance+$model->labrecord;
            }
            return $total;
        }],
        
        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i>&nbsp;'.StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_first_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_middle_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_last_name.' (Regd. '.StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_unique_id.')'.'/Semester- '.$sem->semester."/ ".Subjects::findOne(['subject_code'=>$as->subject_code])->subject_name.'</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>$firstcheck>0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']):'Improvement Marks already updated for the student.'
        ]

    ]
]);
ActiveForm::end(); 
}
 else if(isset($examis) AND ($examis->student_marks_subjectexam_exam_id==63 OR $examis->student_marks_subjectexam_exam_id==82 OR $examis->student_marks_subjectexam_exam_id==66 OR $examis->student_marks_subjectexam_exam_id==67 OR $examis->student_marks_subjectexam_exam_id==68 OR $examis->student_marks_subjectexam_exam_id==77))
            {
             $model=new Examination;
             $query = StudentMarks::find()->select(['student_marks_id','examination_defined.exam_name as which_exam', 'entreprenurshipmaterial', 'entreprenurshippresentation','entreprenurshipqueans','seminarmaterial','seminarpresentation','student_marks_present_absent'])->joinwith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>$stu->stu_id])->andWhere(['student_marks_shst_subject_id' =>Subjects::findOne(['subject_code'=>$as->subject_code])->subject_id])->andWhere(['student_marks_shst_semester'=>$sem->semester])->andWhere(['<>','student_marks_subjectexam_exam_id',45])->andWhere(['copied_for_recheck'=>'N']);
             
             $dataProvider = new \yii\data\ActiveDataProvider([
    'query' => $query,
    'pagination' => [
        'pagesize' => 300
    ]
]);

$isedittingblocked=0;
$form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarksimp'],
            'enableAjaxValidation' => false,
                ]);
   echo $form->field($model, 'stu_name')->hiddenInput(['value'=> $stu->stu_id])->label(false);     
   echo $form->field($model, 'subj_name')->hiddenInput(['value'=> Subjects::findOne(['subject_code'=>$as->subject_code])->subject_id])->label(false);     
                echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn'=>false,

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
        'which_exam'=>['label'=>'Exam Name','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'entreprenurshipmaterial'=>['label'=>'Submitted on or before deadline (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'entreprenurshippresentation'=>['label'=>'Finishing & functioning of the product (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'entreprenurshipqueans'=>['label'=>'Technical parameters adopted and its usefulness (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'seminarmaterial'=>['label'=>'Project Report (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'seminarpresentation'=>['label'=>'Presentation & Viva Voce (20)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        
        
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
       
        
        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i>&nbsp;'.StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_first_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_middle_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_last_name.' (Regd. '.StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_unique_id.')'.'/Semester- '.$sem->semester."/ ".Subjects::findOne(['subject_code'=>$as->subject_code])->subject_name.'</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>$firstcheck>0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']):'Improvement Marks already updated for the student.'
        ]

    ]
]);
ActiveForm::end(); 
}

 else if(isset($examis) AND $examis->student_marks_subjectexam_exam_id==64)
            {
             $model=new Examination;
             $query = StudentMarks::find()->select(['student_marks_id','examination_defined.exam_name as which_exam', 'entreprenurshipmaterial', 'entreprenurshippresentation','entreprenurshipqueans','seminarmaterial','seminarpresentation','student_marks_present_absent'])->joinwith('examfromExamdefined')->andWhere(['student_marks_student_master_id'=>$stu->stu_id])->andWhere(['student_marks_shst_subject_id' =>Subjects::findOne(['subject_code'=>$as->subject_code])->subject_id])->andWhere(['student_marks_shst_semester'=>$sem->semester])->andWhere(['<>','student_marks_subjectexam_exam_id',45])->andWhere(['copied_for_recheck'=>'N']);
             
             $dataProvider = new \yii\data\ActiveDataProvider([
    'query' => $query,
    'pagination' => [
        'pagesize' => 300
    ]
]);

$isedittingblocked=0;
$form = ActiveForm::begin([
            'id' => 'examination-form',
            'action' => ['updatemarksimp'],
            'enableAjaxValidation' => false,
                ]);
   echo $form->field($model, 'stu_name')->hiddenInput(['value'=> $stu->stu_id])->label(false);     
   echo $form->field($model, 'subj_name')->hiddenInput(['value'=> Subjects::findOne(['subject_code'=>$as->subject_code])->subject_id])->label(false);     
                echo TabularForm::widget([
    // your data provider
    'dataProvider'=>$dataProvider,
    'form' => $form,
    'actionColumn'=>false,
    'checkboxColumn'=>false,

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
        'which_exam'=>['label'=>'Exam Name','type'=>TabularForm::INPUT_STATIC,'columnOptions'=>['width'=>'10px']],
        'intqonea'=>['label'=>'Presentation & Report (50)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqtwoa'=>['label'=>'External Evaluation (Organization Concerned) (25)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
        'intqthreea'=>['label'=>'Internal Evaluation (Mentor/Guide & SPOC) (25)','type'=>$isedittingblocked==0?TabularForm::INPUT_TEXT:TabularForm::INPUT_STATIC],
       
        
        'student_marks_present_absent'=>['label'=>'Attended?','type'=>TabularForm::INPUT_CHECKBOX,'columnOptions'=>['hAlign'=>GridView::ALIGN_CENTER,'vAlign'=>GridView::ALIGN_TOP],],
       
        
        ],
    
    // configure other gridview settings
    'gridSettings'=>[
        'panel'=>[
            'heading'=>'<h3 class="panel-title"><i class="glyphicon glyphicon-book"></i>&nbsp;'.StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_first_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_middle_name." ".StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_last_name.' (Regd. '.StuInfo::findOne(['stu_info_stu_master_id'=>$stu->stu_id])->stu_unique_id.')'.'/Semester- '.$sem->semester."/ ".Subjects::findOne(['subject_code'=>$as->subject_code])->subject_name.'</h3>',
            'type'=>GridView::TYPE_PRIMARY,
            'before'=>false,
            'footer'=>false,
            'after'=>$firstcheck>0?Html::submitButton('<i class="glyphicon glyphicon-floppy-disk"></i> Update', ['type'=>'button', 'class'=>'btn btn-primary kv-batch-save']):'Improvement Marks already updated for the student.'
        ]

    ]
]);
ActiveForm::end(); 
}
}
             
           }
       }
                    }
                }
            }
                }
	             
	        }
	        
	       
	    
	        
	    }

?>
