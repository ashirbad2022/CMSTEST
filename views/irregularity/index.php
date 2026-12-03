<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Class Irregularities');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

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
     <div class="courseoutcome-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
    'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
       'today_date',
       [
            'label' => Yii::t('academics','Faculty'),
            'attribute' => 'faculty_present',
            'format' => 'raw',
            'value' => function ($model) {                      
        if ($model->subjectteacherEmployee->emp_first_name!=''){ 

            $btn='<button type="button" class="btn btn-success ><i class="fa fa-pencil-square-o"><font color=white>Send Explanation</font></i></button>';
            $btnre='<button type="button" class="btn btn-danger ><i class="fa fa-pencil-square-o"><font color=yellow>Send Reminder</font></i></button>';
                return $model->subjectteacherEmployee->emp_first_name.' '.$model->subjectteacherEmployee->emp_middle_name.' '.$model->subjectteacherEmployee->emp_last_name.'<br>'.Html::a($btn,['explanation', 'fac_id' => $model->faculty_present,'date_id' => $model->today_date],['target'=>'_blank'])."<br>".Html::a($btnre,['reexplanation', 'fac_id' => $model->faculty_present,'date_id' => $model->today_date],['target'=>'_blank']);

            }
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    ),
    'group'=>true,
              ],
               [
            'label' => Yii::t('academics','Is Class Cancelled?'),
            'attribute' => 'class_cancelled',
            'value' => function ($model) {                      
        if($model->class_cancelled=='0')
        return 'No';
        else
        return 'Yes';
    },
          'filter' => ['0'=>'No','1'=>'Yes']
              ],
       
       'reason',
       'abnormality_observed',
       'is_late',
       'is_early',
       

       [
         'class' => 'app\components\CustomActionColumn', 'template'=>'' ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>
