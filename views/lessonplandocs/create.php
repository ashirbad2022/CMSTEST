<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\LessonplanDocs */

$this->title = Yii::t('academics', 'Create Lessonplan Docs');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Lessonplan Docs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lessonplan-docs-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
