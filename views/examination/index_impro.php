<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\editable\Editable;
use kartik\select2\Select2;
use app\modules\academics\models\SubjectClass;
use app\modules\course\models\Subjects;
use app\modules\student\models\StuMaster;
use app\modules\academics\models\Examination;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\ExaminationDefined;
use app\modules\academics\models\StudentMarks;
use app\modules\student\models\ImprovementtestCart;
use app\modules\academics\models\UniversitySubjects;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Improvement Examination Mark Entry');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-7 col-sm-7 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-5 col-sm-5 col-xs-12 no-padding" style="padding-top: 20px !important;">
   
      <div class="col-xs-3 left-padding">
        
      </div>
       <div class="col-xs-3 left-padding">
       
       </div>
       
       <div class="col-xs-6 left-padding">
        
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="sectionhousesubjectteacher-index">
      
<?php
    if(\app\modules\student\models\ImprovementtestCart::find()->joinWith('masterBy')->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId()])->andWhere(['locunlock'=>0])->count()>0)
	    {
	    ?>
	   <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            ['label'=>'Exam Name',
            'value'=>function($model)
            {
                $examname=ImprovementtestCart::findOne(['against_rowid'=>$model->student_marks_id])->exam_name;
                if($examname=='ese'){return "End Semester";}
                else if($examname=='mse' OR $examname=='msn'){return "Mid Semester";}
                else if($examname=='miniproject'){return "Mini Project";}
                else if($examname=='quiz1'){return "QUIZ-1";}
                else if($examname=='quiz2'){return "QUIZ-2";}
                else if($examname=='ass1'){return "Assignment-1";}
                else if($examname=='ass2'){return "Assignment-2";}
                else if($examname=='lex'){return "Laboratory Exam";}
                else if($examname=='exp1'){return "Experiment-1";}
                else if($examname=='exp2'){return "Experiment-2";}
                else if($examname=='exp3'){return "Experiment-3";}
                else if($examname=='exp4'){return "Experiment-4";}
                else if($examname=='exp5'){return "Experiment-5";}
                else if($examname=='exp6'){return "Experiment-6";}
                else if($examname=='exp7'){return "Experiment-7";}
                else if($examname=='exp8'){return "Experiment-8";}
                else if($examname=='exp9'){return "Experiment-9";}
                else if($examname=='exp10'){return "Experiment-10";}
                else if($examname=='spllab'){return "Practical Exam";}
                else if($examname=='ssp'){return "Subject Specific Project";}
                else if($examname=='mod'){return "Modular Test";}
                else if($examname=='qum1'){return "Quiz Module-1";}
                else if($examname=='qum2'){return "Quiz Module-2";}
                else if($examname=='qum3'){return "Quiz Module-3";}
                else if($examname=='qum4'){return "Quiz Module-4";}
                else if($examname=='qum4'){return "Quiz Module-4";}
            }
                ],
                ['label'=>'Subject Name',
            'value'=>function($model)
            {
                
                $u=Subjects::find()->andWhere(['subject_id'=>$model->student_marks_shst_subject_id])->One();    
                if(isset($u)){$subj=$u->subject_name;}
                
               if(isset($subj))
               return $subj;
               else
              return '';
                
                
            }
                ],
            ['label'=>'Registration No.',
              'value'=>function($model)
              {
                  return $model->stuInfos->stu_unique_id;
              }
                  ],
                  
           
                   ['label'=>'Student Name',
              'value'=>function($model)
              {
                  return $model->stuInfos->stu_first_name." ".$model->stuInfos->stu_middle_name." ".$model->stuInfos->stu_last_name;
              }
                  ],

 ['label'=>'Marks Awarded in Regular Exam',
              'value'=>function($model)
              {
                  return $model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea+$model->intqthreeb+$model->intqfoura+$model->intqfourb+$model->surpriseqone+$model->surpriseqtwo+$model->surpriseqthree+$model->surpriseqfour+$model->surpriseqfive+$model->quizqone+$model->quizqtwo+$model->quizqthree+$model->quizqfour+$model->quizqfive+$model->quizqsix+$model->quizqseven+$model->quizqeight+$model->quizqnine+$model->quizqten+$model->labperformance+$model->labrecord+$model->seminarmaterial+$model->seminarpresentation+$model->seminarqueans+$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans+$model->int_1+$model->int_2+$model->int_3+$model->int_4+$model->int_5+$model->int_6+$model->int_7+$model->int_8+$model->int_9+$model->int_10+$model->int_11+$model->int_12+$model->int_13+$model->int_14+$model->int_15+$model->int_16+$model->int_17+$model->int_18+$model->int_19+$model->int_20+$model->int_21+$model->int_22+$model->int_23+$model->int_24+$model->int_25+$model->int_26+$model->int_27+$model->int_28+$model->int_29+$model->int_30+$model->ent_1+$model->ent_2+$model->ent_3+$model->ent_4+$model->ent_5+$model->ent_6+$model->ent_7+$model->ent_8+$model->ent_9+$model->ent_10+$model->ent_11+$model->ent_12+$model->lab_exam_marks+$model->assignment+$model->miniproject+$model->module1+$model->module2+$model->module3+$model->module4+$model->mtechp_assessment+$model->mtechp_report+$model->mtechp_viva;
                  
                  
              }
                  ],

              [
    'class'=>'kartik\grid\EditableColumn',
    'label'=>'Impovement-1 Mark',
    'attribute'=>'i1mark',
    'value' => 'i1mark',
    'editableOptions'=>[
        'header'=>'Impovement-1 Mark',
        'formOptions' => ['action' => ['mupdate1']],
        'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'options' => ['class'=>'form-control', 'placeholder'=>'...']
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
   
],
            
       

            ['class' => 'yii\grid\ActionColumn','template'=>''],
        ],
    ]); ?>
    <?php
    
	    }
	  else
	  {
	      echo "<font color='red'>-- Warning! You landed in a wrong page. --</font>";
	  }
 ?>      
       </div>
     </div>
  </div>
</div>


