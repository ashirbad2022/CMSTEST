<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;

$this->title = 'Internal Mark Entry';

$saveUrl = Url::to([
    'index',
    'status' => $status
]);

$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
?>

<div class="eod-internal-mark-index">

    <h3 style="margin-top:0;">
        <?= Html::encode($this->title) ?>
    </h3>


    <?php if (Yii::$app->session->hasFlash('success')): ?>

        <div class="alert alert-success">
            <?= Yii::$app->session->getFlash('success') ?>
        </div>

    <?php endif; ?>


    <?php if (Yii::$app->session->hasFlash('error')): ?>

        <div class="alert alert-danger">
            <?= Yii::$app->session->getFlash('error') ?>
        </div>

    <?php endif; ?>


    <!-- Pending / Completed Buttons -->
    <div style="margin-bottom:15px;">

        <?= Html::a(
            'Pending',
            ['index', 'status' => 'pending'],
            [
                'class' => $status === 'pending'
                    ? 'btn btn-primary'
                    : 'btn btn-default'
            ]
        ) ?>

        <?= Html::a(
            'Completed',
            ['index', 'status' => 'complete'],
            [
                'class' => $status === 'complete'
                    ? 'btn btn-success'
                    : 'btn btn-default'
            ]
        ) ?>

    </div>


    <div class="table-responsive">

        <?= GridView::widget([

            'dataProvider' => $dataProvider,

            'summary' => 'Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> records.',

            'tableOptions' => [
                'class' => 'table table-bordered table-striped table-hover'
            ],

            'headerRowOptions' => [
                'style' => 'background:#f5f5f5;'
            ],

            'columns' => [

                [
                    'class' => 'yii\grid\SerialColumn',
                    'header' => '#',
                    'contentOptions' => [
                        'style' => 'width:50px;text-align:center;'
                    ]
                ],


                [
                    'attribute' => 'stu_regno',
                    'label' => 'Registration No.',
                    'contentOptions' => [
                        'style' => 'white-space:nowrap;'
                    ]
                ],


                [
                    'attribute' => 'stu_semester',
                    'label' => 'Semester',
                    'contentOptions' => [
                        'style' => 'text-align:center;width:80px;'
                    ]
                ],


                [
                    'attribute' => 'paper_code',
                    'label' => 'Paper Code',
                    'contentOptions' => [
                        'style' => 'white-space:nowrap;'
                    ]
                ],


                [
                    'attribute' => 'paper_name',
                    'label' => 'Paper Name',
                    'contentOptions' => [
                        'style' => 'min-width:180px;'
                    ]
                ],


                [
                    'attribute' => 'grade',
                    'label' => 'Grade',
                    'contentOptions' => [
                        'style' => 'text-align:center;width:70px;'
                    ]
                ],


                [
                    'attribute' => 'mark_float',
                    'label' => 'INT Mark',
                    'format' => 'raw',

                    'value' => function ($model) {

                        return Html::tag(
                            'strong',
                            $model->mark_float
                        );
                    },

                    'contentOptions' => [
                        'style' => 'text-align:center;width:90px;'
                    ]
                ],


                /*
                 * ==================================================
                 * MSE
                 * ==================================================
                 */
                [
                    'label' => 'MSE (50)',
                    'format' => 'raw',

                    'value' => function ($model) {

                        return Html::input(
                            'number',
                            'mid_sem',
                            $model->mid_sem,
                            [
                                'class' => 'form-control mid-sem',

                                'data-id' => $model->id,

                                'data-total' => $model->mark_float,

                                'min' => 0,

                                'max' => 50,

                                'step' => '0.01',

                                'placeholder' => 'MSE',

                                'style' => '
                                    width:85px;
                                    padding:5px;
                                    text-align:center;
                                '
                            ]
                        );
                    },

                    'contentOptions' => [
                        'style' => 'width:100px;text-align:center;'
                    ]
                ],


                /*
                 * ==================================================
                 * CIE
                 * ==================================================
                 */
                [
                    'label' => 'CIE (50)',
                    'format' => 'raw',

                    'value' => function ($model) {

                        return Html::input(
                            'number',
                            'cie',
                            $model->cie,
                            [
                                'class' => 'form-control cie',

                                'data-id' => $model->id,

                                'data-total' => $model->mark_float,

                                'min' => 0,

                                'max' => 50,

                                'step' => '0.01',

                                'placeholder' => 'CIE',

                                'style' => '
                                    width:85px;
                                    padding:5px;
                                    text-align:center;
                                '
                            ]
                        );
                    },

                    'contentOptions' => [
                        'style' => 'width:100px;text-align:center;'
                    ]
                ],


                /*
                 * ==================================================
                 * CALCULATED TOTAL
                 * ==================================================
                 */
                [
                    'label' => 'Total',
                    'format' => 'raw',

                    'value' => function ($model) {

                        $total = '';

                        if (
                            $model->mid_sem !== null &&
                            $model->cie !== null
                        ) {

                            $total =
                                (float)$model->mid_sem +
                                (float)$model->cie;
                        }

                        return Html::tag(
                            'strong',
                            $total,
                            [
                                'id' => 'total-' . $model->id,

                                'class' => 'row-total'
                            ]
                        );
                    },

                    'contentOptions' => [
                        'style' => 'text-align:center;width:80px;'
                    ]
                ],


                /*
                 * ==================================================
                 * STATUS
                 * ==================================================
                 */
                [
                    'label' => 'Status',
                    'format' => 'raw',

                    'value' => function ($model) {

                        if (
                            $model->mid_sem !== null &&
                            $model->cie !== null
                        ) {

                            return '<span class="label label-success">
                                        Completed
                                    </span>';
                        }

                        return '<span class="label label-warning">
                                    Pending
                                </span>';
                    },

                    'contentOptions' => [
                        'style' => 'text-align:center;width:100px;'
                    ]
                ],


                /*
                 * ==================================================
                 * SAVE
                 * ==================================================
                 */
                [
                    'label' => 'Action',
                    'format' => 'raw',

                    'value' => function ($model) {

                        return Html::button(
                            'Save',
                            [
                                'class' => 'btn btn-primary btn-sm save-mark',

                                'data-id' => $model->id,

                                'data-total' => $model->mark_float
                            ]
                        );
                    },

                    'contentOptions' => [
                        'style' => 'text-align:center;width:80px;'
                    ]
                ],

            ]

        ]) ?>

    </div>

</div>


<style>

.eod-internal-mark-index {
    background: #fff;
    padding: 15px;
}

.table > thead > tr > th {
    vertical-align: middle !important;
    text-align: center;
    font-size: 13px;
}

.table > tbody > tr > td {
    vertical-align: middle !important;
    font-size: 13px;
}

.mid-sem,
.cie {
    height: 32px;
}

.row-total {
    font-size: 14px;
}

</style>


<?php

$js = <<<JS

/*
 * ==============================================================
 * MSE ENTRY
 *
 * User enters MSE.
 * CIE automatically becomes:
 *
 * mark_float - MSE
 * ==============================================================
 */
$(document).on('input', '.mid-sem', function () {

    var id = $(this).data('id');

    var total = parseFloat(
        $(this).data('total')
    );

    var mse = parseFloat(
        $(this).val()
    );


    /*
     * MSE blank
     */
    if (isNaN(mse)) {

        $('.cie[data-id="' + id + '"]').val('');

        $('#total-' + id).text('');

        return;
    }


    /*
     * MSE cannot exceed 50
     */
    if (mse < 0 || mse > 50) {

        $('.cie[data-id="' + id + '"]').val('');

        $('#total-' + id).text('');

        return;
    }


    /*
     * Calculate CIE
     */
    var cie = total - mse;


    /*
     * CIE also must remain within 0-50
     */
    if (cie >= 0 && cie <= 50) {

        cie = parseFloat(
            cie.toFixed(2)
        );


        $('.cie[data-id="' + id + '"]').val(cie);


        $('#total-' + id).text(
            parseFloat(
                (mse + cie).toFixed(2)
            )
        );

    } else {

        $('.cie[data-id="' + id + '"]').val('');

        $('#total-' + id).text('');
    }

});



/*
 * ==============================================================
 * CIE ENTRY
 *
 * User enters CIE.
 * MSE automatically becomes:
 *
 * mark_float - CIE
 * ==============================================================
 */
$(document).on('input', '.cie', function () {

    var id = $(this).data('id');

    var total = parseFloat(
        $(this).data('total')
    );

    var cie = parseFloat(
        $(this).val()
    );


    /*
     * CIE blank
     */
    if (isNaN(cie)) {

        $('.mid-sem[data-id="' + id + '"]').val('');

        $('#total-' + id).text('');

        return;
    }


    /*
     * CIE cannot exceed 50
     */
    if (cie < 0 || cie > 50) {

        $('.mid-sem[data-id="' + id + '"]').val('');

        $('#total-' + id).text('');

        return;
    }


    /*
     * Calculate MSE
     */
    var mse = total - cie;


    /*
     * MSE must remain within 0-50
     */
    if (mse >= 0 && mse <= 50) {

        mse = parseFloat(
            mse.toFixed(2)
        );


        $('.mid-sem[data-id="' + id + '"]').val(mse);


        $('#total-' + id).text(
            parseFloat(
                (mse + cie).toFixed(2)
            )
        );

    } else {

        $('.mid-sem[data-id="' + id + '"]').val('');

        $('#total-' + id).text('');
    }

});



/*
 * ==============================================================
 * SAVE SINGLE ROW
 * ==============================================================
 */
$(document).on('click', '.save-mark', function () {

    var button = $(this);

    var id = button.data('id');

    var total = parseFloat(
        button.data('total')
    );


    var mse = $('.mid-sem[data-id="' + id + '"]').val();

    var cie = $('.cie[data-id="' + id + '"]').val();


    /*
     * Empty validation
     */
    if (mse === '' || cie === '') {

        alert(
            'Please enter valid MSE or CIE mark.'
        );

        return;
    }


    mse = parseFloat(mse);

    cie = parseFloat(cie);


    /*
     * MSE validation
     */
    if (
        isNaN(mse) ||
        mse < 0 ||
        mse > 50
    ) {

        alert(
            'MSE must be between 0 and 50.'
        );

        return;
    }


    /*
     * CIE validation
     */
    if (
        isNaN(cie) ||
        cie < 0 ||
        cie > 50
    ) {

        alert(
            'CIE must be between 0 and 50.'
        );

        return;
    }


    /*
     * Check sum
     */
    var calculatedTotal =
        parseFloat(
            (mse + cie).toFixed(2)
        );


    var actualTotal =
        parseFloat(
            total.toFixed(2)
        );


    if (
        Math.abs(
            calculatedTotal - actualTotal
        ) > 0.01
    ) {

        alert(
            'MSE + CIE must be equal to INT Mark (' +
            actualTotal +
            ').'
        );

        return;
    }


    /*
     * Prevent double click
     */
    button.prop(
        'disabled',
        true
    );

    button.text(
        'Saving...'
    );


    /*
     * Create temporary form
     */
    var form = $('<form>', {

        method: 'POST',

        action: '$saveUrl'

    });


    /*
     * CSRF
     */
    form.append(

        $('<input>', {

            type: 'hidden',

            name: '$csrfParam',

            value: '$csrfToken'

        })

    );


    /*
     * Record ID
     */
    form.append(

        $('<input>', {

            type: 'hidden',

            name: 'id',

            value: id

        })

    );


    /*
     * MSE
     */
    form.append(

        $('<input>', {

            type: 'hidden',

            name: 'mid_sem',

            value: mse

        })

    );


    /*
     * CIE
     */
    form.append(

        $('<input>', {

            type: 'hidden',

            name: 'cie',

            value: cie

        })

    );


    /*
     * Submit
     */
    $('body').append(form);

    form.submit();

});

JS;

$this->registerJs($js);

?>