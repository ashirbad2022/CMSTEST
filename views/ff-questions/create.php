<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfQuestions $model */

$this->title = 'Add Questions';
$this->params['breadcrumbs'][] = ['label' => 'Ff Questions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="ff-questions-create">

    

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
