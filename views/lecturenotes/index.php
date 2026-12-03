<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\NoteInfo;
use app\modules\course\models\Subjects;
use app\modules\employee\models\EmpInfo;
use app\modules\employee\models\EmpMaster;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
Modal::begin([
    'header' => 'Upload Lecture Note',
    'id'=>'pModal',
    'size'   => 'modal-large',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-success').click(function(e){
       e.preventDefault();      
       $('#pModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");
$this->title = Yii::t('academics', 'Lecture Notes');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
       
      </div>
       <div class="col-xs-4 left-padding">
        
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
      if(Yii::$app->user->can('/academics/lecturenotes/create'))
       {
       ?>
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
            //'shst_id',
              ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'shst_course_id',
          'value' => 'courseBy.course_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Courses::find()->all(), 'course_id', 'course_name')
          ],
          ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'shst_batch_id',
          'value' => 'batchBy.batch_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Batches::find()->all(), 'batch_id', 'batch_name')
          ],
            
            'shst_semester',
            //'shst_section_house_type',
         ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'shst_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          'filter' => ArrayHelper::map(\app\modules\academics\models\SectionHouseSubjectTeacher::find()->all(), function($model){if($model->shst_section_house_type=='S')
              return $model->shst_section_house_id;
              else 
              return $model->shst_section_house_id;
          },function($model){if($model->shst_section_house_type=='S')
              return $model->onlyifsectionBy->section_name;
               else 
               return $model->onlyifhouseBy->section_name;
          },function($model){if($model->shst_section_house_type=='S')
              return "Section";
              else 
              return "House";
          })
          
         // 'filter' => ''
          ],
           ['label' => Yii::t('academics', 'Group'),
          'attribute' => 'student_group',
          'value' => 'student_group',
          'filter' => ArrayHelper::map(app\modules\academics\models\SectionHouseSubjectTeacher::find()->distinct('student_group')->all(), 'student_group', 'student_group')
          ],
           ['label' => Yii::t('academics', 'Subject'),
          'attribute' => 'shst_subject_id',
          'value' => 'subjectBy.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')
          ],

           ['label' => Yii::t('academics', 'Faculty'),
          'attribute' => 'shst_teacher_id',
          
          'value' => function ($model) {                      
        return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
          ],
            
            'teacher_type',

            ['label' => Yii::t('academics', 'Existing Lecture Notes'),
            'format' => 'raw',
            'value' => function($model) {
                $content="";
                $notesInfo = app\modules\academics\models\NoteInfo::find()->where(['teacher' => $model->shst_teacher_id,'subject' => $model->shst_subject_id,'sem' => $model->shst_semester])->all();
               
                if (isset($notesInfo) AND count($notesInfo)>0)
                {
                    foreach($notesInfo as $note)
                    {
                        $content.= Html::a('<span class = "glyphicon glyphicon-paperclip"></span>&nbsp;&nbsp;'.$note->description, ['docs-download', 'doc_id' => $note->id,], ['class' => 'btn-sm btn btn-block btn-primary', 'title' => '', 'data' => ['method' => 'post']])."<hr>";
                           
                    }
                }
            return "$content";
                
              },
          //'attribute' => 'shst_teacher_id',
          //'value' => 'facultyBy.emp_first_name',
          //'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->all(), 'emp_info_id', 'emp_first_name')
          ],
            // 'created_at',
            // 'created_by',
            // 'updated_at',
            // 'updated_by',
            // 'is_status',
         [
			'class' => 'app\components\CustomActionColumn',
			'template' => '{upload}','buttons' => [
				'upload' => function ($url, $model) {
				        return ((Yii::$app->user->can("/academics/lecturenotes/create")) ? Html::a('<i class="fa fa-cloud-upload"></i>&nbsp;'.Yii::t('stu', 'Upload'), ['create', 'sem' => $model->shst_semester,'tea' => $model->shst_teacher_id,'sub'=>$model->shst_subject_id], ['class' => 'btn-sm btn btn-success', 'data-pjax' => '0']) : '');
				    },
				
			],
		    ],
		],
	    ]); ?>

    <?php
       }
       else
       {
           if(isset($mysemester) AND isset($myshtype) AND isset($mysh) AND isset($mybatch))
           {
            $allsubjects=SectionHouseSubjectTeacher::find()->andWhere(['shst_semester'=>$mysemester,'shst_section_house_type'=>$myshtype,'shst_section_house_id'=>$mysh,'shst_batch_id'=>$mybatch,'is_status'=>0])->all();  
            if(isset($allsubjects) AND count($allsubjects)>0)
            {
             foreach($allsubjects as $al)  
             {
                $allnotes=NoteInfo::find()->andWhere(['teacher'=>$al->shst_teacher_id,'subject'=>$al->shst_subject_id,'sem'=>$mysemester])->all();
                if(isset($allnotes) AND count($allnotes)>0)
                {
                    foreach($allnotes as $an)
                    {
                        echo Html::a('<span class = "glyphicon glyphicon-paperclip"></span>&nbsp;&nbsp;'.Subjects::findOne($al->shst_subject_id)->subject_name."(".$an->description.") by ".EmpInfo::findOne(EmpMaster::findOne(['emp_master_user_id'=>$al->shst_teacher_id])->emp_master_emp_info_id)->emp_title." ".EmpInfo::findOne(EmpMaster::findOne(['emp_master_user_id'=>$al->shst_teacher_id])->emp_master_emp_info_id)->emp_first_name." ".EmpInfo::findOne(EmpMaster::findOne(['emp_master_user_id'=>$al->shst_teacher_id])->emp_master_emp_info_id)->emp_middle_name." ".EmpInfo::findOne(EmpMaster::findOne(['emp_master_user_id'=>$al->shst_teacher_id])->emp_master_emp_info_id)->emp_last_name, ['docs-download', 'doc_id' => $an->id,], ['class' => 'btn-sm btn btn-block btn-primary', 'title' => '', 'data' => ['method' => 'post']])."<hr>";;
                    }
                }
             }
            }
            else
            {
             echo "No Lecture Notes Available Now!";   
            }
           }
           else
           {
               echo "No Lecture Notes Available Now!";
           }
           
           
       }
       ?>
       
       </div>
     </div>
  </div>
</div>
