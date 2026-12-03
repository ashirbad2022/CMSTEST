<?php

use app\modules\academics\models\FfFeedbackAnswers;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\modules\academics\models\FfFeedbackAnswersSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Ff Feedback Answers';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="ff-feedback-answers-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Ff Feedback Answers', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'answer_id',
            'ref_feedback_id',
            'question_id',
            'score',
            'assessor_comment',
            //'is_status',
            //'created_at',
            //'created_by',
            //'updated_at',
            //'updated_by',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, FfFeedbackAnswers $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'answer_id' => $model->answer_id]);
                 }
            ],
        ],
    ]); ?>


</div>
