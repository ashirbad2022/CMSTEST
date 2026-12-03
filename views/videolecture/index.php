<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;


 


 Modal::begin([
    'header' => 'Video Lecture',
    'id'=>'pModal',
    'size'   => 'modal-large',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.view').click(function(e){
       e.preventDefault();      
       $('#pModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");


/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Video Lectures');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
<?= Yii::$app->session->getFlash('msg') ?>
 <?php 

if(Yii::$app->user->can('/academics/videolecture/create')) {
 if($model->isNewRecord) 
    echo $this->render('create', ['model' => $model]); 
    
   else
    echo $this->render('update', ['model' => $model]);  

}
?>
<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="videolecture-index">
     <?php Pjax::begin();  ?>
<?php echo GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
              ['label' => Yii::t('academics', 'Videos'),
              //'attribute' => 'video_url',
              'format'=>'raw',
              'value'=>function ($model)
              {

                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $model->video_url, $match);
if(isset($match[1])){$youtube_id = $match[1];}
if(isset($youtube_id))
{
$model->video_url=$youtube_id;    
}

                return '<iframe width="180" src="https://www.youtube.com/embed/'.$model->video_url.'" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
              }
               ],
              

        ['label' => Yii::t('academics', 'Related Subject'),
          'attribute' => 'related_subject',
          'value' => 'subjectBy.subject_name',
          'filter' => ArrayHelper::map(app\modules\course\models\Subjects::find()->orderBy(['(subject_name)' => SORT_ASC])->all(), 'subject_id', 'subject_name')
          ],
        
        ['label' => Yii::t('academics', 'Video Description'),
          'attribute' => 'brief_description',
          'value' => 'brief_description'],
       

         [
            'label' => Yii::t('academics','Uploaded by'),
            'attribute' => 'created_by',
            'value' => function ($model) {  
            if(isset($model->subjectteacherEmployee))                    
        return $model->subjectteacherEmployee->emp_first_name.' '.$model->subjectteacherEmployee->emp_middle_name.' '.$model->subjectteacherEmployee->emp_last_name;
      else
        return '*';
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
              ],

       [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{view} {update} {delete}', 'buttons'=> [
        
                'view' => function ($url, $model) {
                                 return Html::a('<span class="glyphicon glyphicon-play-circle"></span>', $url , ['class' => 'view', 'data-pjax' => '0']);
                            },


                'update'=> function($url,$model) {
if ($model->created_by == \Yii::$app->user->identity->id) {

                    return Html::a( '<span class="glyphicon glyphicon-pencil"></span>', $url);

} 

                },
                'delete' => function ($url, $model, $key) {
                if ($model->created_by == \Yii::$app->user->identity->id) {
                    $options = [
                    'title' => Yii::t('yii', 'Delete'),
                    'aria-label' => Yii::t('yii', 'Delete'),
                    'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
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
<?php
Pjax::end();
      ?>
    
       
       </div>
     </div>
  </div>
</div>

