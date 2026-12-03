<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

?>

   

  <div class="videolecture-view">
<?php
preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $model->video_url, $match);
$youtube_id = $match[1];
if($youtube_id<>'')
{
$model->video_url=$youtube_id;    
}


echo '<iframe width="100%" height="315" src="https://www.youtube.com/embed/'.$model->video_url.'" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen align="center"></iframe>';
?>

     <?= DetailView::widget([
        'model' => $model,
    'options'=>['class'=>'table  detail-view'],
        'attributes' => [
           //'l_id',
          ['label' => Yii::t('academics', 'Related Subject'),
          'attribute' => 'related_subject',
          'value' => $model->subjectBy->subject_name,
          ],
            'brief_description:ntext',
            //'video_url:ntext',
        //     [
        //'label' => Yii::t('academics','Uploaded at'),
        //'attribute' => 'created_at',
        //'value' => Yii::$app->formatter->asDateTime($model->created_at),
        //],
          //  [
        //'label' => Yii::t('academics','Uploaded by'),
        //'attribute' => 'created_by',
        //'label' => 'Created By',
        //'value' => $model->createdBy->user_login_id,
        //],
      
        ],
    ]) ?>


</div>


