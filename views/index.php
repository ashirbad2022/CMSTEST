<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Floor Management');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>

<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
    
       </div>
</div>
<?= Yii::$app->session->getFlash('msg') ?>
    <?php 
  $action = ['view'];
    $form = ActiveForm::begin([
            'id' => 'floormanager-form',
            'action' => $action,
            'enableAjaxValidation' => true,
                ]); ?>
<div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-sm-2">
     <?= $form->field($model, 'fm_date')->widget(yii\jui\DatePicker::className(),
                [
            'model'=>$model,
            'attribute'=>'fm_date', 
                'clientOptions' =>[
                    'dateFormat' => 'dd-mm-yyyy',
                    'changeMonth'=> true,
            'yearRange'=>'1900:'.(date('Y')),
                    'changeYear'=> false,
            'readOnly'=>true,
                    'autoSize'=>true,],
                'options'=>[
            'class'=>'form-control',
                     ],])->label('Date') ?> 
     
    </div>
    <div class="col-sm-2"><br>
   <?= Html::submitButton($model->isNewRecord ? Yii::t('academics', 'View Timetable') : Yii::t('academics', 'Update'), ['class' => $model->isNewRecord  ? 'btn btn-block btn-success' : 'btn btn-block btn-info']) ?>
     
    </div>
      <div class="col-sm-2"><br>
   <?= Html::resetButton(Yii::t('academics', 'Reset'),['class' => 'btn btn-default btn-block']) ?>
     
    </div>
    </div>
   
     <?php ActiveForm::end(); ?>


<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="floormanager-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
          'summary'=>'',
          'columns' => [
              ['class' => 'kartik\grid\SerialColumn'],
              ['label' => Yii::t('academics', 'Date'),
          'attribute' => 'class_date',
          'format' => 'raw',
           'value' =>'class_date',
           'group'=>true,
         ],
          ['label' => Yii::t('academics', 'Course/Batch/Section'),
          'attribute' => 'mastertimetable_id',
          'format' => 'raw',
          'value' => function ($model) {   
          if ($model->coursebatchsectionBy){        
          if ($model->coursebatchsectionBy->semester == 'one') {$semestershow="1<sup>ST</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'two') {$semestershow="2<sup>ND</sup> Sem";}             
          if ($model->coursebatchsectionBy->semester == 'three') {$semestershow="3<sup>RD</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'four') {$semestershow="4<sup>TH</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'five') {$semestershow="5<sup>TH</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'six') {$semestershow="6<sup>TH</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'seven') {$semestershow="7<sup>TH</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'eight') {$semestershow="8<sup>TH</sup> Sem";}           
        return $model->coursebatchsectionBy->course_full_name.' '.$semestershow;
      }
      else
        return '';
    },
          'filterType'=>GridView::FILTER_SELECT2,
          'filter' => ArrayHelper::map(app\modules\academics\models\Timetable::find()->all(), 'timetable_id', function($model, $defaultValue) {
          if ($model->semester == 'one') {return $model['course_full_name'].' 1ST Sem';}
          if ($model->semester == 'two') {return $model['course_full_name'].' 2ND Sem';}
          if ($model->semester == 'three') {return $model['course_full_name'].' 3RD Sem';}
          if ($model->semester == 'four') {return $model['course_full_name'].' 4TH Sem';}
          if ($model->semester == 'five') {return $model['course_full_name'].' 5TH Sem';}
          if ($model->semester == 'six') {return $model['course_full_name'].' 6TH Sem';}
          if ($model->semester == 'seven') {return $model['course_full_name'].' 7TH Sem';}
          if ($model->semester == 'eight') {return $model['course_full_name'].' 8TH Sem';}
           
        
    }),
           'filterWidgetOptions'=>[
                'pluginOptions'=>['allowClear'=>true],
            ],
             'filterInputOptions'=>['placeholder'=>'Course/Batch/Section'],
          'group'=>true, 
          'subGroupOf'=>1
          ],
      ['label' => Yii::t('academics', 'Class Time'),
              'attribute' => 'cell_id',
               'value' => function ($model) {   
             
          if ($model->cell_id == '1') {return "8:30 AM - 9:00 AM";}
          if ($model->cell_id == '2') {return "8:30 AM - 9:00 AM";}
          if ($model->cell_id == '3') {return "8:30 AM - 9:00 AM";}     
          if ($model->cell_id == '4') {return "8:30 AM - 9:00 AM";}
          if ($model->cell_id == '5') {return "8:30 AM - 9:00 AM";}
          if ($model->cell_id == '6') {return "8:30 AM - 9:00 AM";}
          
          if ($model->cell_id == '7') {return "9:00 AM - 9:30 AM";}
          if ($model->cell_id == '8') {return "9:00 AM - 9:30 AM";}
          if ($model->cell_id == '9') {return "9:00 AM - 9:30 AM";}
          if ($model->cell_id == '10') {return "9:00 AM - 9:30 AM";}
          if ($model->cell_id == '11') {return "9:00 AM - 9:30 AM";}
          if ($model->cell_id == '12') {return "9:00 AM - 9:30 AM";}

          if ($model->cell_id == '13') {return "9:30 AM - 10:00 AM";}
          if ($model->cell_id == '14') {return "9:30 AM - 10:00 AM";}
          if ($model->cell_id == '15') {return "9:30 AM - 10:00 AM";}
          if ($model->cell_id == '16') {return "9:30 AM - 10:00 AM";}
          if ($model->cell_id == '17') {return "9:30 AM - 10:00 AM";}
          if ($model->cell_id == '18') {return "9:30 AM - 10:00 AM";}
          
          if ($model->cell_id == '19') {return "10:00 AM - 10:30 AM";}
          if ($model->cell_id == '20') {return "10:00 AM - 10:30 AM";}
          if ($model->cell_id == '21') {return "10:00 AM - 10:30 AM";}
          if ($model->cell_id == '22') {return "10:00 AM - 10:30 AM";}
          if ($model->cell_id == '23') {return "10:00 AM - 10:30 AM";}
          if ($model->cell_id == '24') {return "10:00 AM - 10:30 AM";}

          if ($model->cell_id == '25') {return "10:30 AM - 11:00 AM";}
          if ($model->cell_id == '26') {return "10:30 AM - 11:00 AM";}     
          if ($model->cell_id == '27') {return "10:30 AM - 11:00 AM";}
          if ($model->cell_id == '28') {return "10:30 AM - 11:00 AM";}
          if ($model->cell_id == '29') {return "10:30 AM - 11:00 AM";}
          if ($model->cell_id == '30') {return "10:30 AM - 11:00 AM";}

          if ($model->cell_id == '31') {return "11:00 AM - 11:30 AM";}
          if ($model->cell_id == '32') {return "11:00 AM - 11:30 AM";}
          if ($model->cell_id == '33') {return "11:00 AM - 11:30 AM";}
          if ($model->cell_id == '34') {return "11:00 AM - 11:30 AM";}
          if ($model->cell_id == '35') {return "11:00 AM - 11:30 AM";}
          if ($model->cell_id == '36') {return "11:00 AM - 11:30 AM";}

          if ($model->cell_id == '37') {return "11:30 AM - 12:00 PM";}
          if ($model->cell_id == '38') {return "11:30 AM - 12:00 PM";}
          if ($model->cell_id == '39') {return "11:30 AM - 12:00 PM";}
          if ($model->cell_id == '40') {return "11:30 AM - 12:00 PM";}
          if ($model->cell_id == '41') {return "11:30 AM - 12:00 PM";}
          if ($model->cell_id == '42') {return "11:30 AM - 12:00 PM";}

          if ($model->cell_id == '43') {return "12:00 PM - 12:30 PM";}
          if ($model->cell_id == '44') {return "12:00 PM - 12:30 PM";}
          if ($model->cell_id == '45') {return "12:00 PM - 12:30 PM";}
          if ($model->cell_id == '46') {return "12:00 PM - 12:30 PM";}
          if ($model->cell_id == '47') {return "12:00 PM - 12:30 PM";}
          if ($model->cell_id == '48') {return "12:00 PM - 12:30 PM";}

          if ($model->cell_id == '49') {return "12:00 PM - 1:00 PM";}     
          if ($model->cell_id == '50') {return "12:00 PM - 1:00 PM";}
          if ($model->cell_id == '51') {return "12:00 PM - 1:00 PM";}
          if ($model->cell_id == '52') {return "12:00 PM - 1:00 PM";}
          if ($model->cell_id == '53') {return "12:00 PM - 1:00 PM";}
          if ($model->cell_id == '54') {return "12:00 PM - 1:00 PM";}

          if ($model->cell_id == '55') {return "1:00 PM - 1:30 PM";}
          if ($model->cell_id == '56') {return "1:00 PM - 1:30 PM";}
          if ($model->cell_id == '57') {return "1:00 PM - 1:30 PM";}
          if ($model->cell_id == '58') {return "1:00 PM - 1:30 PM";}
          if ($model->cell_id == '59') {return "1:00 PM - 1:30 PM";}
          if ($model->cell_id == '60') {return "1:00 PM - 1:30 PM";}

          if ($model->cell_id == '61') {return "1:30 PM - 2:00 PM";}
          if ($model->cell_id == '62') {return "1:30 PM - 2:00 PM";}
          if ($model->cell_id == '63') {return "1:30 PM - 2:00 PM";}
          if ($model->cell_id == '64') {return "1:30 PM - 2:00 PM";}
          if ($model->cell_id == '65') {return "1:30 PM - 2:00 PM";}
          if ($model->cell_id == '66') {return "1:30 PM - 2:00 PM";}

          if ($model->cell_id == '67') {return "2:00 PM - 2:30 PM";}
          if ($model->cell_id == '68') {return "2:00 PM - 2:30 PM";}
          if ($model->cell_id == '69') {return "2:00 PM - 2:30 PM";}
          if ($model->cell_id == '70') {return "2:00 PM - 2:30 PM";}
          if ($model->cell_id == '71') {return "2:00 PM - 2:30 PM";}
          if ($model->cell_id == '72') {return "2:00 PM - 2:30 PM";}  

          if ($model->cell_id == '73') {return "2:30 PM - 3:00 PM";}
          if ($model->cell_id == '74') {return "2:30 PM - 3:00 PM";}
          if ($model->cell_id == '75') {return "2:30 PM - 3:00 PM";}
          if ($model->cell_id == '76') {return "2:30 PM - 3:00 PM";}
          if ($model->cell_id == '77') {return "2:30 PM - 3:00 PM";}
          if ($model->cell_id == '78') {return "2:30 PM - 3:00 PM";}

          if ($model->cell_id == '79') {return "3:00 PM - 3:30 PM";}
          if ($model->cell_id == '80') {return "3:00 PM - 3:30 PM";}
          if ($model->cell_id == '81') {return "3:00 PM - 3:30 PM";}
          if ($model->cell_id == '82') {return "3:00 PM - 3:30 PM";}
          if ($model->cell_id == '83') {return "3:00 PM - 3:30 PM";}
          if ($model->cell_id == '84') {return "3:00 PM - 3:30 PM";}

          if ($model->cell_id == '85') {return "3:30 PM - 4:00 PM";}
          if ($model->cell_id == '86') {return "3:30 PM - 4:00 PM";}
          if ($model->cell_id == '87') {return "3:30 PM - 4:00 PM";}
          if ($model->cell_id == '88') {return "3:30 PM - 4:00 PM";}
          if ($model->cell_id == '89') {return "3:30 PM - 4:00 PM";}
          if ($model->cell_id == '90') {return "3:30 PM - 4:00 PM";}
          


        
    },
            ],
            
            ['label' => Yii::t('academics', 'Subject in Timetebale'),
          'attribute' => 'subject_alias',
          'value' => 'subjectBy.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')
          ],
              [
           'class'=>'kartik\grid\EditableColumn',
          'label' => Yii::t('academics', 'Subject Taught'),
          'attribute' => 'subject_taught',
          'format' => 'raw',
           'value' => function ($model) {    
          if (isset($model->subjectxBy)){                  
        return $model->subjectxBy->subject_name;}
        else {return $model->subjectBy->subject_name;}
    },
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name'),
        'editableOptions'=>[
        'header'=>'Subject Taught',
        'formOptions' => ['action' => ['subjecttaughtupdate']],
        //'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data'=>ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name'),
        'options' => ['class'=>'form-control', 'prompt'=>' -- Select Subject --'],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
    //'format'=>['decimal', 2],
    //'pageSummary'=>true




          ],
          ['label' => Yii::t('academics', 'For Students'),
          'attribute' => 'is_group',
          'value' => 'is_group',
          'filter' => '',
          ],
          ['class'=>'kartik\grid\EditableColumn',
            'label' => Yii::t('academics', 'Students Attended'),
          'attribute' => 'gr_attended',
          'format' => 'raw',
          'value' => function ($model) {    
          if ($model->gr_attended==''){                  
        return $model->is_group;}
        else {return $model->gr_attended;}
    },
          'filter' => '',
          'editableOptions'=>[
        'header'=>'Group',
        'formOptions' => ['action' => ['studentgroupupdate']],
        //'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data' => ['ALL' => 'ALL', 'GR1' => 'GR1', 'GR2' => 'GR2', 'HON' => 'HON', 'VAL' => 'VAL'],
    'options' => ['class'=>'form-control', 'prompt'=>'Select Group...'],
    'displayValueConfig'=> [
        'ALL' => '<i class="glyphicon glyphicon-thumbs-up"></i> ALL',
        'GR1' => '<i class="glyphicon glyphicon-thumbs-down"></i> GR1',
        'GR2' => '<i class="glyphicon glyphicon-hourglass"></i> GR2',
        'HON' => '<i class="glyphicon glyphicon-flag"></i> HONORS',
        'VAL' => '<i class="glyphicon glyphicon-flag"></i> VALUE ADDED',
    ],


    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
    //'format'=>['decimal', 2],
    //'pageSummary'=>true
          ],
             ['label' => Yii::t('academics', 'Actual Faculty'),
          'attribute' => 'teacher_name',
          
          'value' => function ($model) {                      
        return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
          ],

            ['class'=>'kartik\grid\EditableColumn',
              'label' => Yii::t('academics', 'Class Taken By'),
          'attribute' => 'taken_by',
          'format' => 'raw',
          'value' => function ($model) {    
          if (isset($model->facultyxBy)){                  
        return $model->facultyxBy->emp_first_name.' '.$model->facultyxBy->emp_middle_name.' '.$model->facultyxBy->emp_last_name;}
        else {return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;}
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
        'editableOptions'=>[
        'header'=>'Class Taken By',
        'formOptions' => ['action' => ['classtakenbyupdate']],
        //'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data'=>ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
        'options' => ['class'=>'form-control', 'prompt'=>' -- Select Faculty --'],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
          ],
           ['label' => Yii::t('academics', 'Room Scheduled'),
          'attribute' => 'room_no',
          'value' => 'room_no',
          'filter' => '',
          ],
          ['class'=>'kartik\grid\EditableColumn',
            'label' => Yii::t('academics', 'Room Used'),
          'attribute' => 'room_occupied',
          'format' => 'raw',
          'value' => function ($model) {    
          if ($model->room_occupied==''){                  
        return $model->room_no;}
        else {return $model->room_occupied;}
    },
          'filter' => '',
            'editableOptions'=>[
        'header'=>'Room Used',
        'formOptions' => ['action' => ['roomupdate']],
        //'asPopover' => false,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_DROPDOWN_LIST,
        'data'=>ArrayHelper::map(app\modules\academics\models\Rooms::find()->orderBy(['(room_no)' => SORT_ASC])->all(), 'room_no', 'room_no'),
        'options' => ['class'=>'form-control', 'prompt'=>' -- Select Room --'],
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
    //'format'=>['decimal', 2],
    //'pageSummary'=>true
          ],
            ['class'=>'kartik\grid\EditableColumn',
              'label' => Yii::t('academics', 'Late To Class'),
          'attribute' => 'late_to_class',
          'format' => 'raw',
          'value' => function ($model) {    
          if ($model->late_to_class > '0'){                  
        return '<font color="red">'.$model->late_to_class.'</font>';}
        else {return '';}
    },
          'filter' => '',
         'editableOptions'=>[
        'header'=>'Left Early from Class',
         'formOptions' => ['action' => ['latetoclassupdate']],
        'asPopover' => true,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_TEXT,
        'submitOnEnter' => false,
        'size'=>'md',
        'options' => ['class'=>'form-control', 'placeholder'=>'Enter Minutes Late...']
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
          ],
           
            ['class'=>'kartik\grid\EditableColumn',
              'label' => Yii::t('academics', 'Left Early from Class'),
          'attribute' => 'early_from_class',
          'format' => 'raw',
          'value' => function ($model) {    
          if ($model->early_from_class > '0'){                  
        return '<font color="red">'.$model->early_from_class.'</font>';}
        else {return '';}
    },
          'filter' => '',
           'editableOptions'=>[
        'header'=>'Left Early from Class',
         'formOptions' => ['action' => ['leftearlyupdate']],
        'asPopover' => true,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_TEXT,
        'submitOnEnter' => false,
        'size'=>'md',
        'options' => ['class'=>'form-control', 'placeholder'=>'Enter Minutes Early...']
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
          ],
            
            ['class'=>'kartik\grid\EditableColumn',
              'label' => Yii::t('academics', 'Remarks'),
          'attribute' => 'remarks',
          'format' => 'raw',
          'value' => 'remarks',
          'editableOptions'=>[
        'header'=>'Remarks',
        'formOptions' => ['action' => ['remarksupdate']],
        'asPopover' => true,
        'format' => Editable::FORMAT_BUTTON,
        'inputType'=>\kartik\editable\Editable::INPUT_TEXTAREA,
        'submitOnEnter' => false,
        'size'=>'lg',
        'options' => ['class'=>'form-control', 'rows'=>5, 'placeholder'=>'Enter remarks...']
    ],
    'hAlign'=>'middle',
    'vAlign'=>'middle',
    'width'=>'35%',
     

    
    
          ],

             ['label' => Yii::t('academics', 'Data Entry By'),
          'attribute' => 'created_by',
          
          'value' => function ($model) {                      
        return $model->facultyxxBy->emp_first_name.' '.$model->facultyxxBy->emp_middle_name.' '.$model->facultyxxBy->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
          ],
            

            ['class' => 'app\components\CustomActionColumn', 'template'=>'',],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
