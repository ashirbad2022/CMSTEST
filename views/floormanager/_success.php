<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\modules\academics\models\SectionHouseSubjectTeacher;
use app\modules\academics\models\HouseDefined;
use app\modules\academics\models\RoomsDefined;
use app\modules\academics\models\Tablesheetmaster;
use app\modules\academics\models\Tablesheetpublic;
use app\modules\academics\models\Tablesheetfloormanager;
use app\modules\academics\models\Timetablemaster;
use app\modules\course\models\Subjects;
use app\modules\course\models\SectionDefined;
use app\modules\employee\models\EmpInfo;
use app\modules\course\models\Courses;
use app\modules\course\models\Batches;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\City */

?>
<?= Yii::$app->session->getFlash('msg') ?>
  
