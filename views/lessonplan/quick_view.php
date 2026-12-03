<?php 
use yii\helpers\Html; 
use miloschuman\highcharts\Highcharts;
use yii\web\JsExpression;
use himiklab\handsontable\HandsontableWidget;
use app\modules\academics\models\LessonplanExcel;
$this->title = Yii::t('academics', 'Lessonplan Excel View');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];

?>



<?= //HandsontableWidget::widget([

//'requestUrl' => 'exceltest',
//'isRemoteChange' => true,
//]); 

HandsontableWidget::widget([
    'settings' => [
        'licenseKey' => "non-commercial-and-evaluation",
        'data' => LessonplanExcel::find()->select(['lesson_co','item_name'])->andWhere(['lessonplan_id'=>$id])->all(),
        'colHeaders' => ['CO','Topic(s)',],
        'rowHeaders' => true,
        ]
])

?> 