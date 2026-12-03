<?php

namespace app\modules\academics\controllers;

use yii\web\Controller;

class DefaultlessonplanController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }
}
