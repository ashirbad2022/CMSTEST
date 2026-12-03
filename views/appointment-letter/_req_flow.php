<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use kartik\editable\Editable;
use app\modules\academics\models\AppointmentChild;



/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Subjectteacher */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="col-xs-12 col-lg-12">
  <div class="<?php echo $model->isNewRecord ? 'box-success' : 'box-info'; ?> box view-item col-xs-12 col-lg-12">
<div class="leaveapply-form">
    
  <?php
 
$provider = new \yii\data\ActiveDataProvider([
    'query' => AppointmentChild::find()->where(['xam_id'=>$model->id])->orderBy(['(id)' => SORT_ASC]),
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
         
           
           
            'semester',
          
         'course',
         'paper_code',
         'paper_name',
         
         
          
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{view}', 'buttons'=> [],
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



