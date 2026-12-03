<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\mentor\models\Mentorallotment */

$this->title = Yii::t('mentor', 'Create Mentorallotment');
$this->params['breadcrumbs'][] = ['label' => Yii::t('mentor', 'Mentorallotments'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mentorallotment-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
