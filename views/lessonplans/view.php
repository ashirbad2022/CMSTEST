<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Lessonplans */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Lessonplans'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lessonplans-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('academics', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('academics', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('academics', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'lessonplan_id',
            'item_name:ntext',
            'lesson_co:ntext',
            'lesson_book:ntext',
            'book_page:ntext',
            'ppt_url:ntext',
            'video_url:ntext',
        ],
    ]) ?>

</div>
