<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\academics\models\Lessonplans */

$this->title = Yii::t('academics', 'Create Lessonplans');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Lessonplans'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lessonplans-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
