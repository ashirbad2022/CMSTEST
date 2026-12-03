<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use kartik\editable\Editable;
use app\modules\academics\models\OnlineInfo;


/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="leaveapply-form">
  <?php
 
  
  

$provider = new \yii\data\ActiveDataProvider([
    'query' => OnlineInfo::find()->where(['tt_id'=>$model->tt_id])->andWhere(['is_status'=>0])->orderBy(['ot_day' => SORT_ASC,'ot_from' => SORT_ASC]),
    'pagination' => [
        'pageSize' => 0,
    ],
]);


?>
   
<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="facultybooks-index">
      
<?= GridView::widget([
          'dataProvider' => $provider,
          //'filterModel' => $searchModel,
          'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
              ['label'=>'Day',
              'attribute'=>'ot_day',
              'format'=>'raw',
              'value'=>function($model)
              {
                  if($model->ot_day=='1'){return 'Monday';}
                  if($model->ot_day=='2'){return 'Tuesday';}
                  if($model->ot_day=='3'){return 'Wednesday';}
                  if($model->ot_day=='4'){return 'Thursday';}
                  if($model->ot_day=='5'){return 'Friday';}
                  if($model->ot_day=='6'){return 'Saturday';}
              }
                  ]
           , 'ot_from','ot_to',
           [
          'label' => Yii::t('academics', 'Scheduled Subject'),
          'attribute' => 'ot_subject_id',
          'value' => 'subjectteacherSubject.subject_name',
          'filter' => ''

              ],
        [
          'label' => Yii::t('academics', 'Faculty Name'),
          'attribute' => 'ot_teacher_id',
          'value' => function ($model) {                      
        return $model->subjectteacherEmployee->emp_first_name.' '.$model->subjectteacherEmployee->emp_middle_name.' '.$model->subjectteacherEmployee->emp_last_name;
    },
          'filter' => '',
              ],
              
          
            
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{update} {delete}', 'buttons'=> [
                'delete' => function ($url, $model, $key) {
                if (Yii::$app->user->can('/academics/onlinetimetable/delete')) {
                    $options = [
                    'title' => Yii::t('yii', 'Delete'),
                    'aria-label' => Yii::t('yii', 'Delete'),
                    'data-confirm' => Yii::t('yii', 'Are you sure you want to Delete this period from Timetable?'),
                    'data-method' => 'post',
                    'data-pjax' => '0',
                    ];
                    return Html::a('<span class="glyphicon glyphicon-trash"></span>', $url, $options);
                }
            },

              ],
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>

</div>
  </div>
</div>


