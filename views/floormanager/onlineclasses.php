<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use kartik\editable\Editable;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Active Batch and Semesters (Online Classes Timetable)');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = date("l");

Modal::begin([
    'header' => 'Online Class Floor Manager Observation',
    'id'=>'pModal',
    'size'   => 'modal-lg',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-danger').click(function(e){
       e.preventDefault();      
       $('#pModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");

?>
 <?= Yii::$app->session->getFlash('msg') ?>
<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo "Scheduled Online Classes on <font color='purple'><b>(".date("l").")</b></font>" ?></h3></div>
      
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="semesterdefined-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
       ['attribute'=>'ot_from',
       'value'=>function($model)
       {
           return date("g:i A", strtotime($model->ot_from));
       }
       ],
       
       ['attribute'=>'ot_to',
       'value'=>function($model)
       {
           return date("g:i A", strtotime($model->ot_to));
       }
       ],
           
         
        ['label'=>'Batch and Section',
           'format'=>'raw',
           'value'=>function($model)
           {
               $info=\app\modules\academics\models\Timetablemaster::find()->where(['tt_id'=>$model->tt_id])->one();
               if(isset($info))
               {
                   if($info->tt_semester=='1'){$se=$info->tt_semester."<sup>ST</sup> Sem";}
                   else if($info->tt_semester=='2'){$se=$info->tt_semester."<sup>ND</sup> Sem";}
                   else if($info->tt_semester=='3'){$se=$info->tt_semester."<sup>RD</sup> Sem";}
                   else {$se=$info->tt_semester."<sup>TH</sup> Sem";}
                   
                   return $info->batchBy->batch_name.'/'.$se.'/'.$info->sectionhouseBy->section_name;
               }
           }
               ],
           [
          'label' => Yii::t('academics', 'Assigned Faculty'),
          'attribute' => 'ot_teacher_id',
          'value' => function($model)
          {
              return $model->subjectteacherEmployee->emp_title." ".$model->subjectteacherEmployee->emp_first_name." ".$model->subjectteacherEmployee->emp_middle_name." ".$model->subjectteacherEmployee->emp_last_name;
          },
          'filter' => ''

              ],
           [
          'label' => Yii::t('academics', 'Scheduled Subject'),
          'attribute' => 'ot_subject_id',
          'value' => 'subjectteacherSubject.subject_name',
          'filter' => ''

              ],
               ['label' => Yii::t('academics', 'Online Class Link (Google Meet/ Zoom)'),
    'attribute'=>'ot_link',
    'format' => 'raw',
    'value' => function ($model) {
        if(isset($model->ot_link))
         return \Yii::$app->formatter->asUrl($model->ot_link, ['target' => '_blank']);
         else
         return '';
     },
   
],
        
        [
         'class' => 'app\components\CustomActionColumn', 'template' => '{notok}','buttons'=> [
                
                'notok'=> 
				    function($url,$model) {
if (Yii::$app->user->can('/academics/floormanager/notok')) {
$xyz=\app\modules\academics\models\Floormanagerol::find()->andWhere(['onlineclass_id'=>$model->ot_id,'class_date'=>date('Y-m-d')])->all();
if(count($xyz)==0)

                    return Html::a( '<span class="glyphicon glyphicon-facetime-video text-white" style="color:#DAF7A6;"></span>', $url,['class' => 'btn-sm btn btn-danger', 'data-pjax' => '0']);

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