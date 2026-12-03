<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('academics', 'Book Details');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>
 <?php if($model->isNewRecord) 
    echo $this->render('create', ['model' => $model]); 
    
   else
    echo $this->render('update', ['model' => $model]);  
?>
<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title ?></h3></div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
       
     </div>
      <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'PDF'), ['export-data/export-to-pdf', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-warning', 'target'=>'_blank']) ?>
      </div>
       <div class="col-xs-4 left-padding">
        <?= Html::a(Yii::t('academics', 'EXCEL'), ['export-data/export-excel', 'model'=>get_class($searchModel)], ['class' => 'btn btn-block btn-primary', 'target'=>'_blank']) ?>
       </div>
       </div>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="facultybooks-index">
      
<?= GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
          'summary'=>'',
          'columns' => [
              ['class' => 'yii\grid\SerialColumn'],
            //'book_id',
            //'faculty_id',
            [
            'label' => Yii::t('academics','Subject Name'),
            'attribute' => 'subject_id',
            'value' => 'subjectBy.subject_name',
            'filter' => ArrayHelper::map(app\modules\academics\models\Subjectteacher::find()->joinWith('subjectteacherSubject')->orderBy(['(subject_name)' => SORT_ASC])->all(),'subjectteacher_subject_id','subjectteacherSubject.subject_name')
            ],
            [
            'label' => Yii::t('academics','Book Name'),
            'attribute' => 'book_name',
            'value' => 'book_name',
            'filter' => ArrayHelper::map(app\modules\academics\models\FacultyBooks::find()->select('book_name')->distinct()->orderBy(['(book_name)' => SORT_ASC])->all(), 'book_name', 'book_name')
            ],
            [
            'label' => Yii::t('academics','Entered by Faculty'),
            'attribute' => 'faculty_id',
            'value' => function ($model) {                      
        return $model->subjectteacherEmployee->emp_first_name.' '.$model->subjectteacherEmployee->emp_middle_name.' '.$model->subjectteacherEmployee->emp_last_name;
    },
          'filter' => ArrayHelper::map(app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->orderBy(['(emp_first_name)' => SORT_ASC])->all(), 'empMastersagain.emp_master_user_id', 
function($model, $defaultValue) {
        return $model['emp_first_name'].' '.$model['emp_middle_name'].' '.$model['emp_last_name'];
    }
    )
              ],
          
            
            //'created_at',
            // 'created_by',
            // 'updated_at',
            // 'updated_by',
            // 'is_status',
        [
         'class' => 'app\components\CustomActionColumn', 'template'=>'{update}', 'buttons'=> [
                'update'=> function($url,$model) {
if ($model->faculty_id == \Yii::$app->user->identity->id) {

                    return Html::a( '<span class="glyphicon glyphicon-pencil"></span>', $url);

} 

                },],
        ],
          ],
      ]); ?>
    
       
       </div>
     </div>
  </div>
</div>


