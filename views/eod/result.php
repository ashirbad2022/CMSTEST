<?php

use yii\helpers\Html;

$totalAmount = 0;
?>

<div class="container">

    <h3>Examination On Demand Result</h3>

    <p>
        Registration Number :
        <strong><?= Html::encode($regno) ?></strong>
    </p>

    <?php if (!empty($results)) { ?>

        <form method="post">

            <?= Html::hiddenInput(
                Yii::$app->request->csrfParam,
                Yii::$app->request->csrfToken
            ) ?>

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>Select</th>
                        <th>Semester</th>
                        <th>Paper Code</th>
                        <th>Component</th>
                        <th>Fee</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($results as $row) { ?>

                    <?php

                    preg_match('/F\((.*?)\)/', $row->grade, $match);

                    $components = [];

                    if (isset($match[1])) {
                        $components = explode(',', $match[1]);
                    }

foreach ($components as $component) {

    $component = strtoupper(trim($component));

    $fee = 0;

    if (
        $component == 'ESE' ||
        $component == 'EXT' ||
        $component == 'S'
    ) {
        $fee = 2000;
    }
    elseif (
        $component == 'CIE' ||
        $component == 'INT'
    ) {
        $fee = 1000;
    }

    $totalAmount += $fee;
                    ?>

                        <tr>

                            <td>
                                <input type="checkbox"
                                       name="subjects[]"
                                       value="<?= $row->paper_code . '_' . $component ?>">
                            </td>

                            <td>
                                <?= Html::encode($row->stu_semester) ?>
                            </td>

                            <td>
                                <?= Html::encode($row->paper_code) ?>
                            </td>

                            <td>
                                <?= Html::encode($component) ?>
                            </td>

                            <td>
                                ₹<?= number_format($fee) ?>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } ?>

                </tbody>

                <tfoot>

                    <tr>
                        <th colspan="4" style="text-align:right;">
                            Total Fee
                        </th>

                        <th>
                            ₹<?= number_format($totalAmount) ?>
                        </th>
                    </tr>

                </tfoot>

            </table>

            <button type="submit" class="btn btn-success">
                Apply For EOD
            </button>

        </form>

    <?php } else { ?>

        <div class="alert alert-danger">
            No failed subjects found for this registration number.
        </div>

    <?php } ?>

</div>