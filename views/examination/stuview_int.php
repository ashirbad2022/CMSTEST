<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\student\models\StuMaster;
use app\modules\academics\models\Examination;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\ExaminationDefined;
use app\modules\academics\models\StudentMarks;
?>

<?php


$subjectrow = \app\modules\course\models\Subjects::find()->where(['subject_id' => $s, 'is_status' => 0])->one();


$queryexamfinal = ExaminationDefined::find()->andWhere(['exam_id'=>$e])->one();




$batchinfo = \app\modules\course\models\Batches::find()->andWhere(['batch_id'=>$b])->one();


$this->title = Yii::t('mentor', 'Students Enrolled For Improvement Examination');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Examination and Marks'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="col-xs-12">
    <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-th-list"></i> <?php echo Yii::t('academics', $batchinfo->batch_name.'/'.$subjectrow->subject_name.'/<font color="blue">'.$queryexamfinal->exam_name.' (FM: '.$queryexamfinal->exam_fullmark.')</font>') ?></h4></div>
    <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
        <div class="col-xs-4 left-padding">
            <?= Html::a(Yii::t('academics', 'Back'), ['examsetting'], ['class' => 'btn btn-block btn-back']) ?>
        </div>
        <div class="col-xs-4 left-padding">
           
        </div>
        <div class="col-xs-4 left-padding">
            
        </div>
    </div>
</div>
<br><br>
<h4><i class="fa fa-group" style="color:#52595D"></i><font color="#52595D">&nbsp;The following Students have Enrolled For Improvement Examination</font></h4>
<?php
if($en==1)
{
    ?>

<?= 
       
        
 GridView::widget([
         'filterModel' => $searchModel,
            'dataProvider' => $dataProvider,
          
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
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
      
       ['label'=>'Marks Awarded Earlier',
       'format'=>'raw',
              'value'=>function($model)
              {
                  $value=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea+$model->intqthreeb+$model->intqfoura+$model->intqfourb+$model->surpriseqone+$model->surpriseqtwo+$model->surpriseqthree+$model->surpriseqfour+$model->surpriseqfive+$model->quizqone+$model->quizqtwo+$model->quizqthree+$model->quizqfour+$model->quizqfive+$model->quizqsix+$model->quizqseven+$model->quizqeight+$model->quizqnine+$model->quizqten+$model->labperformance+$model->labrecord+$model->seminarmaterial+$model->seminarpresentation+$model->seminarqueans+$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans+$model->int_1+$model->int_2+$model->int_3+$model->int_4+$model->int_5+$model->int_6+$model->int_7+$model->int_8+$model->int_9+$model->int_10+$model->int_11+$model->int_12+$model->int_13+$model->int_14+$model->int_15+$model->int_16+$model->int_17+$model->int_18+$model->int_19+$model->int_20+$model->int_21+$model->int_22+$model->int_23+$model->int_24+$model->int_25+$model->int_26+$model->int_27+$model->int_28+$model->int_29+$model->int_30;
                  return "<strike>".$value."</strike>";
              }
                  ],
      ['label'=>'Improvement Test-1',
      'attribute'=>'i1mark',
      ],

       [
         'class' => 'app\components\CustomActionColumn', 'template'=>''
        ],
          ],
      ]); 
?>
<?php
}
else if($en==2)
{
    ?>

<?= 
       
        
 GridView::widget([
         'filterModel' => $searchModel,
            'dataProvider' => $dataProvider,
          
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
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
      
       ['label'=>'Marks Awarded Earlier',
       'format'=>'raw',
              'value'=>function($model)
              {
                  $value=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea+$model->intqthreeb+$model->intqfoura+$model->intqfourb+$model->surpriseqone+$model->surpriseqtwo+$model->surpriseqthree+$model->surpriseqfour+$model->surpriseqfive+$model->quizqone+$model->quizqtwo+$model->quizqthree+$model->quizqfour+$model->quizqfive+$model->quizqsix+$model->quizqseven+$model->quizqeight+$model->quizqnine+$model->quizqten+$model->labperformance+$model->labrecord+$model->seminarmaterial+$model->seminarpresentation+$model->seminarqueans+$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans+$model->int_1+$model->int_2+$model->int_3+$model->int_4+$model->int_5+$model->int_6+$model->int_7+$model->int_8+$model->int_9+$model->int_10+$model->int_11+$model->int_12+$model->int_13+$model->int_14+$model->int_15+$model->int_16+$model->int_17+$model->int_18+$model->int_19+$model->int_20+$model->int_21+$model->int_22+$model->int_23+$model->int_24+$model->int_25+$model->int_26+$model->int_27+$model->int_28+$model->int_29+$model->int_30;
                  return "<strike>".$value."</strike>";
              }
                  ],
      ['label'=>'Improvement Test-1',
      'attribute'=>'i1mark',
      ],
      
      ['label'=>'Improvement Test-2',
      'attribute'=>'i2mark',
      ],

       [
         'class' => 'app\components\CustomActionColumn', 'template'=>''
        ],
          ],
      ]); 
?>
<?php
}
else if($en==3)
{
    ?>

<?= 
       
        
 GridView::widget([
         'filterModel' => $searchModel,
            'dataProvider' => $dataProvider,
          
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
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
      
       ['label'=>'Marks Awarded Earlier',
       'format'=>'raw',
              'value'=>function($model)
              {
                  $value=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea+$model->intqthreeb+$model->intqfoura+$model->intqfourb+$model->surpriseqone+$model->surpriseqtwo+$model->surpriseqthree+$model->surpriseqfour+$model->surpriseqfive+$model->quizqone+$model->quizqtwo+$model->quizqthree+$model->quizqfour+$model->quizqfive+$model->quizqsix+$model->quizqseven+$model->quizqeight+$model->quizqnine+$model->quizqten+$model->labperformance+$model->labrecord+$model->seminarmaterial+$model->seminarpresentation+$model->seminarqueans+$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans+$model->int_1+$model->int_2+$model->int_3+$model->int_4+$model->int_5+$model->int_6+$model->int_7+$model->int_8+$model->int_9+$model->int_10+$model->int_11+$model->int_12+$model->int_13+$model->int_14+$model->int_15+$model->int_16+$model->int_17+$model->int_18+$model->int_19+$model->int_20+$model->int_21+$model->int_22+$model->int_23+$model->int_24+$model->int_25+$model->int_26+$model->int_27+$model->int_28+$model->int_29+$model->int_30;
                  return "<strike>".$value."</strike>";
              }
                  ],
      ['label'=>'Improvement Test-1',
      'attribute'=>'i1mark',
      ],
      
      ['label'=>'Improvement Test-2',
      'attribute'=>'i2mark',
      ],
      
       ['label'=>'Improvement Test-3',
      'attribute'=>'i3mark',
      ],

       [
         'class' => 'app\components\CustomActionColumn', 'template'=>''
        ],
          ],
      ]); 
?>
<?php
}
else if($en==4)
{
    ?>

<?= 
       
        
 GridView::widget([
         'filterModel' => $searchModel,
            'dataProvider' => $dataProvider,
          
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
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
      
       ['label'=>'Marks Awarded Earlier',
       'format'=>'raw',
              'value'=>function($model)
              {
                  $value=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea+$model->intqthreeb+$model->intqfoura+$model->intqfourb+$model->surpriseqone+$model->surpriseqtwo+$model->surpriseqthree+$model->surpriseqfour+$model->surpriseqfive+$model->quizqone+$model->quizqtwo+$model->quizqthree+$model->quizqfour+$model->quizqfive+$model->quizqsix+$model->quizqseven+$model->quizqeight+$model->quizqnine+$model->quizqten+$model->labperformance+$model->labrecord+$model->seminarmaterial+$model->seminarpresentation+$model->seminarqueans+$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans+$model->int_1+$model->int_2+$model->int_3+$model->int_4+$model->int_5+$model->int_6+$model->int_7+$model->int_8+$model->int_9+$model->int_10+$model->int_11+$model->int_12+$model->int_13+$model->int_14+$model->int_15+$model->int_16+$model->int_17+$model->int_18+$model->int_19+$model->int_20+$model->int_21+$model->int_22+$model->int_23+$model->int_24+$model->int_25+$model->int_26+$model->int_27+$model->int_28+$model->int_29+$model->int_30;
                  return "<strike>".$value."</strike>";
              }
                  ],
      ['label'=>'Improvement Test-1',
      'attribute'=>'i1mark',
      ],
      
      ['label'=>'Improvement Test-2',
      'attribute'=>'i2mark',
      ],
      
       ['label'=>'Improvement Test-3',
      'attribute'=>'i3mark',
     ],
      
       ['label'=>'Improvement Test-4',
      'attribute'=>'i4mark',
      ],

       [
         'class' => 'app\components\CustomActionColumn', 'template'=>''
        ],
          ],
      ]); 
?>
<?php
}
else if($en==5)
{
    ?>

<?= 
       
        
 GridView::widget([
         'filterModel' => $searchModel,
            'dataProvider' => $dataProvider,
          
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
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
      
       ['label'=>'Marks Awarded Earlier',
       'format'=>'raw',
              'value'=>function($model)
              {
                  $value=$model->intqonea+$model->intqoneb+$model->intqonec+$model->intqoned+$model->intqonee+$model->intqonef+$model->intqtwoa+$model->intqtwob+$model->intqthreea+$model->intqthreeb+$model->intqfoura+$model->intqfourb+$model->surpriseqone+$model->surpriseqtwo+$model->surpriseqthree+$model->surpriseqfour+$model->surpriseqfive+$model->quizqone+$model->quizqtwo+$model->quizqthree+$model->quizqfour+$model->quizqfive+$model->quizqsix+$model->quizqseven+$model->quizqeight+$model->quizqnine+$model->quizqten+$model->labperformance+$model->labrecord+$model->seminarmaterial+$model->seminarpresentation+$model->seminarqueans+$model->entreprenurshipmaterial+$model->entreprenurshippresentation+$model->entreprenurshipqueans+$model->int_1+$model->int_2+$model->int_3+$model->int_4+$model->int_5+$model->int_6+$model->int_7+$model->int_8+$model->int_9+$model->int_10+$model->int_11+$model->int_12+$model->int_13+$model->int_14+$model->int_15+$model->int_16+$model->int_17+$model->int_18+$model->int_19+$model->int_20+$model->int_21+$model->int_22+$model->int_23+$model->int_24+$model->int_25+$model->int_26+$model->int_27+$model->int_28+$model->int_29+$model->int_30;
                  return "<strike>".$value."</strike>";
              }
                  ],
      ['label'=>'Improvement Test-1',
      'attribute'=>'i1mark',
     ],
      
      ['label'=>'Improvement Test-2',
      'attribute'=>'i2mark',
      ],
      
       ['label'=>'Improvement Test-3',
      'attribute'=>'i3mark',
      ],
      
       ['label'=>'Improvement Test-4',
      'attribute'=>'i4mark',
      ],
      
       ['label'=>'Improvement Test-5',
      'attribute'=>'i5mark',
     ],

       [
         'class' => 'app\components\CustomActionColumn', 'template'=>''
        ],
          ],
      ]); 
?>
<?php
}
?>

