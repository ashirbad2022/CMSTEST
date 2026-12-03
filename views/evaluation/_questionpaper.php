<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\jui\DatePicker;
use yii\helpers\Url;
use app\models\Languages;
use app\models\Hobbies;
use kartik\widgets\Select2;
use yii\widgets\Pjax;
use app\modules\academics\models\EvaluationQuestionpaper;
if(isset($sem) AND isset($sub))
{
$filename=EvaluationQuestionpaper::find()->andWhere(['ex_sem'=>$sem,'ex_code'=>$sub])->orderBy(['ex_id'=>SORT_DESC])->one();
if(isset($filename->questionpaper_path))
{
    ?>
    <iframe src="https://docs.google.com/gview?url=https://cms.gift.edu.in/data/questionpaper_notedocs/<?=$filename->questionpaper_path?>&embedded=true" style="width:100%; height:800px;" frameborder="0"></iframe>
  
    
    <?php
}
}
?>




