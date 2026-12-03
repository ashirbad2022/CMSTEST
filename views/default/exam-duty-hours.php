<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\jui\DatePicker;
use kartik\grid\GridView;

$this->title = Yii::t('academics', 'Exam Duty Workload Summary');
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- FILTER -->
<div class="box box-info">
    <div class="box-body">
        <?php $form = ActiveForm::begin(['method' => 'post']); ?>

        <div class="row">
            <div class="col-sm-4">
                <?= $form->field($model, 'date_from')->widget(DatePicker::class, [
                    'dateFormat' => 'dd-MM-yyyy',
                    'options' => ['class' => 'form-control'],
                ])->label('Date From') ?>
            </div>

            <div class="col-sm-4">
                <?= $form->field($model, 'date_to')->widget(DatePicker::class, [
                    'dateFormat' => 'dd-MM-yyyy',
                    'options' => ['class' => 'form-control'],
                ])->label('Date To') ?>
            </div>

            <div class="col-sm-4">
                <?= $form->field($model, 'duty_type')->dropDownList([
                    'All' => 'All',
                    'Invigilation' => 'Invigilation',
                    'Frisking' => 'Frisking',
                    'Squad' => 'Squad',
                    'Reliever' => 'Reliever',
                    'Modular' => 'Modular',
                ], ['class' => 'form-control'])->label('Type of Duty') ?>
            </div>
        </div>

        <div class="text-center">
            <?= Html::submitButton('Generate Report', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<!-- REPORT -->
<div class="box box-success">
    <div class="box-body table-responsive">

        <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'summary' => '',

    'columns' => [

        ['class' => 'yii\grid\SerialColumn'],

        [
            'label' => 'Faculty Name',
            'value' => function ($model) {
                return trim(
                    ($model['emp_first_name'] ?? '') . ' ' .
                    ($model['emp_middle_name'] ?? '') . ' ' .
                    ($model['emp_last_name'] ?? '')
                );
            },
        ],

        [
            'label' => 'Invigilation (Hrs)',
            'attribute' => 'invigilation_hours',
            'format' => ['decimal', 1],
            'hAlign' => 'center',
        ],
        [
            'label' => 'Frisking (Hrs)',
            'attribute' => 'frisking_hours',
            'format' => ['decimal', 1],
            'hAlign' => 'center',
        ],
        [
            'label' => 'Squad (Hrs)',
            'attribute' => 'squad_hours',
            'format' => ['decimal', 1],
            'hAlign' => 'center',
        ],
        [
            'label' => 'Reliever (Hrs)',
            'attribute' => 'reliever_hours',
            'format' => ['decimal', 1],
            'hAlign' => 'center',
        ],
        [
            'label' => 'Modular (Hrs)',
            'attribute' => 'modular_hours',
            'format' => ['decimal', 1],
            'hAlign' => 'center',
        ],

        // ✅ USE DB VALUE (BEST PRACTICE)
        [
            'label' => 'Total (Hrs)',
            'attribute' => 'total_hours',
            'format' => ['decimal', 1],
            'hAlign' => 'center',
            'contentOptions' => [
                'style' => 'font-weight:bold; background:#f4f6f9;',
            ],
        ],
    ],
]); ?>

    </div>
</div>
