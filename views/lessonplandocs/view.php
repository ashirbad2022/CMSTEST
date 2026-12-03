<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\LessonplanDocs */

$this->title = $model->lessonplan_docs_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Lessonplan Docs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lessonplan-docs-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('academics', 'Update'), ['update', 'id' => $model->lessonplan_docs_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('academics', 'Delete'), ['delete', 'id' => $model->lessonplan_docs_id], [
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
            'lessonplan_docs_id',
            'lessonplan_docs_details',
            'lessonplan_docs_lessonplan_detail_id',
            'lessonplan_docs_path',
            'lessonplan_docs_submited_at',
            'lessonplan_docs_status',
            'created_by',
        ],
    ]) ?>

</div>
