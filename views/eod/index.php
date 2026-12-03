<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="container">

    <h3>Examination On Demand</h3>

    <form method="post" action="<?= \yii\helpers\Url::to(['eod/result']) ?>">

    <?= Html::hiddenInput(
        Yii::$app->request->csrfParam,
        Yii::$app->request->csrfToken
    ) ?>

    <div class="row">

        <div class="col-md-4">
            <label>Registration Number</label>

            <input type="text"
                   name="regno"
                   class="form-control"
                   required>
        </div>

        <div class="col-md-2" style="margin-top:25px;">
            <button type="submit" class="btn btn-primary">
                Search
            </button>
        </div>

    </div>

</form>

 

</div>