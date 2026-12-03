<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\LessonplanDocs */

$this->title = Yii::t('academics', 'Update {modelClass}: ', [
    'modelClass' => 'Lessonplan Docs',
]) . ' ' . $model->lessonplan_docs_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Lessonplan Docs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->lessonplan_docs_id, 'url' => ['view', 'id' => $model->lessonplan_docs_id]];
$this->params['breadcrumbs'][] = Yii::t('academics', 'Update');
?>
<div class="lessonplan-docs-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
