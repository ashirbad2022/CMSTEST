<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\State */
$empInfo = app\modules\employee\models\EmpMaster::find()->where([ 'emp_master_user_id' => Yii::$app->getid->getId()])->one();

if ($empInfo->is_floormanager=='1'){


$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Floor Manager')];
$this->params['breadcrumbs'][] = Yii::t('academics', 'Enter Class Taken Details');

 if ($_GET['cell'] == '1') {$p= "8:30 AM - 9:00 AM";}
          if ($_GET['cell'] == '2') {$p= "8:30 AM - 9:00 AM";}
          if ($_GET['cell'] == '3') {$p= "8:30 AM - 9:00 AM";}     
          if ($_GET['cell'] == '4') {$p= "8:30 AM - 9:00 AM";}
          if ($_GET['cell'] == '5') {$p= "8:30 AM - 9:00 AM";}
          if ($_GET['cell'] == '6') {$p= "8:30 AM - 9:00 AM";}
          
          if ($_GET['cell'] == '7') {$p= "9:00 AM - 9:30 AM";}
          if ($_GET['cell'] == '8') {$p= "9:00 AM - 9:30 AM";}
          if ($_GET['cell'] == '9') {$p= "9:00 AM - 9:30 AM";}
          if ($_GET['cell'] == '10') {$p= "9:00 AM - 9:30 AM";}
          if ($_GET['cell'] == '11') {$p= "9:00 AM - 9:30 AM";}
          if ($_GET['cell'] == '12') {$p= "9:00 AM - 9:30 AM";}

          if ($_GET['cell'] == '13') {$p= "9:30 AM - 10:00 AM";}
          if ($_GET['cell'] == '14') {$p= "9:30 AM - 10:00 AM";}
          if ($_GET['cell'] == '15') {$p= "9:30 AM - 10:00 AM";}
          if ($_GET['cell'] == '16') {$p= "9:30 AM - 10:00 AM";}
          if ($_GET['cell'] == '17') {$p= "9:30 AM - 10:00 AM";}
          if ($_GET['cell'] == '18') {$p= "9:30 AM - 10:00 AM";}
          
          if ($_GET['cell'] == '19') {$p= "10:00 AM - 10:30 AM";}
          if ($_GET['cell'] == '20') {$p= "10:00 AM - 10:30 AM";}
          if ($_GET['cell'] == '21') {$p= "10:00 AM - 10:30 AM";}
          if ($_GET['cell'] == '22') {$p= "10:00 AM - 10:30 AM";}
          if ($_GET['cell'] == '23') {$p= "10:00 AM - 10:30 AM";}
          if ($_GET['cell'] == '24') {$p= "10:00 AM - 10:30 AM";}

          if ($_GET['cell'] == '25') {$p= "10:30 AM - 11:00 AM";}
          if ($_GET['cell'] == '26') {$p= "10:30 AM - 11:00 AM";}     
          if ($_GET['cell'] == '27') {$p= "10:30 AM - 11:00 AM";}
          if ($_GET['cell'] == '28') {$p= "10:30 AM - 11:00 AM";}
          if ($_GET['cell'] == '29') {$p= "10:30 AM - 11:00 AM";}
          if ($_GET['cell'] == '30') {$p= "10:30 AM - 11:00 AM";}

          if ($_GET['cell'] == '31') {$p= "11:00 AM - 11:30 AM";}
          if ($_GET['cell'] == '32') {$p= "11:00 AM - 11:30 AM";}
          if ($_GET['cell'] == '33') {$p= "11:00 AM - 11:30 AM";}
          if ($_GET['cell'] == '34') {$p= "11:00 AM - 11:30 AM";}
          if ($_GET['cell'] == '35') {$p= "11:00 AM - 11:30 AM";}
          if ($_GET['cell'] == '36') {$p= "11:00 AM - 11:30 AM";}

          if ($_GET['cell'] == '37') {$p= "11:30 AM - 12:00 PM";}
          if ($_GET['cell'] == '38') {$p= "11:30 AM - 12:00 PM";}
          if ($_GET['cell'] == '39') {$p= "11:30 AM - 12:00 PM";}
          if ($_GET['cell'] == '40') {$p= "11:30 AM - 12:00 PM";}
          if ($_GET['cell'] == '41') {$p= "11:30 AM - 12:00 PM";}
          if ($_GET['cell'] == '42') {$p= "11:30 AM - 12:00 PM";}

          if ($_GET['cell'] == '43') {$p= "12:00 PM - 12:30 PM";}
          if ($_GET['cell'] == '44') {$p= "12:00 PM - 12:30 PM";}
          if ($_GET['cell'] == '45') {$p= "12:00 PM - 12:30 PM";}
          if ($_GET['cell'] == '46') {$p= "12:00 PM - 12:30 PM";}
          if ($_GET['cell'] == '47') {$p= "12:00 PM - 12:30 PM";}
          if ($_GET['cell'] == '48') {$p= "12:00 PM - 12:30 PM";}

          if ($_GET['cell'] == '49') {$p= "12:00 PM - 1:00 PM";}     
          if ($_GET['cell'] == '50') {$p= "12:00 PM - 1:00 PM";}
          if ($_GET['cell'] == '51') {$p= "12:00 PM - 1:00 PM";}
          if ($_GET['cell'] == '52') {$p= "12:00 PM - 1:00 PM";}
          if ($_GET['cell'] == '53') {$p= "12:00 PM - 1:00 PM";}
          if ($_GET['cell'] == '54') {$p= "12:00 PM - 1:00 PM";}

          if ($_GET['cell'] == '55') {$p= "1:00 PM - 1:30 PM";}
          if ($_GET['cell'] == '56') {$p= "1:00 PM - 1:30 PM";}
          if ($_GET['cell'] == '57') {$p= "1:00 PM - 1:30 PM";}
          if ($_GET['cell'] == '58') {$p= "1:00 PM - 1:30 PM";}
          if ($_GET['cell'] == '59') {$p= "1:00 PM - 1:30 PM";}
          if ($_GET['cell'] == '60') {$p= "1:00 PM - 1:30 PM";}

          if ($_GET['cell'] == '61') {$p= "1:30 PM - 2:00 PM";}
          if ($_GET['cell'] == '62') {$p= "1:30 PM - 2:00 PM";}
          if ($_GET['cell'] == '63') {$p= "1:30 PM - 2:00 PM";}
          if ($_GET['cell'] == '64') {$p= "1:30 PM - 2:00 PM";}
          if ($_GET['cell'] == '65') {$p= "1:30 PM - 2:00 PM";}
          if ($_GET['cell'] == '66') {$p= "1:30 PM - 2:00 PM";}

          if ($_GET['cell'] == '67') {$p= "2:00 PM - 2:30 PM";}
          if ($_GET['cell'] == '68') {$p= "2:00 PM - 2:30 PM";}
          if ($_GET['cell'] == '69') {$p= "2:00 PM - 2:30 PM";}
          if ($_GET['cell'] == '70') {$p= "2:00 PM - 2:30 PM";}
          if ($_GET['cell'] == '71') {$p= "2:00 PM - 2:30 PM";}
          if ($_GET['cell'] == '72') {$p= "2:00 PM - 2:30 PM";}  

          if ($_GET['cell'] == '73') {$p= "2:30 PM - 3:00 PM";}
          if ($_GET['cell'] == '74') {$p= "2:30 PM - 3:00 PM";}
          if ($_GET['cell'] == '75') {$p= "2:30 PM - 3:00 PM";}
          if ($_GET['cell'] == '76') {$p= "2:30 PM - 3:00 PM";}
          if ($_GET['cell'] == '77') {$p= "2:30 PM - 3:00 PM";}
          if ($_GET['cell'] == '78') {$p= "2:30 PM - 3:00 PM";}

          if ($_GET['cell'] == '79') {$p= "3:00 PM - 3:30 PM";}
          if ($_GET['cell'] == '80') {$p= "3:00 PM - 3:30 PM";}
          if ($_GET['cell'] == '81') {$p= "3:00 PM - 3:30 PM";}
          if ($_GET['cell'] == '82') {$p= "3:00 PM - 3:30 PM";}
          if ($_GET['cell'] == '83') {$p= "3:00 PM - 3:30 PM";}
          if ($_GET['cell'] == '84') {$p= "3:00 PM - 3:30 PM";}

          if ($_GET['cell'] == '85') {$p= "3:30 PM - 4:00 PM";}
          if ($_GET['cell'] == '86') {$p= "3:30 PM - 4:00 PM";}
          if ($_GET['cell'] == '87') {$p= "3:30 PM - 4:00 PM";}
          if ($_GET['cell'] == '88') {$p= "3:30 PM - 4:00 PM";}
          if ($_GET['cell'] == '89') {$p= "3:30 PM - 4:00 PM";}
          if ($_GET['cell'] == '90') {$p= "3:30 PM - 4:00 PM";} 
            $actualFac = app\modules\employee\models\EmpInfo::find()->joinWith('empMastersagain')->andWhere(['emp_master_user_id'=>$_GET['faculty_id']])->one();
            $actualSub = app\modules\course\models\Subjects::find()->andWhere(['subject_id'=>$_GET['subject_id']])->one();
            if (isset($actualSub)){$subject_namee=$actualSub->subject_name;}
            else {$subject_namee="N/A";}
?>
<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding edusecArLangCss"><h4 class="box-title"><i class="fa fa-plus-square"></i> <?php echo Yii::t('academics', 'Class Details: ').$_GET['fm_date'].'('.$p.') '.$actualFac->emp_first_name.' '.$actualFac->emp_middle_name.' '.$actualFac->emp_last_name.'/'.$subject_namee.'/'.$_GET['gr_id']; ?> </h4>
  </div>
  <div class="col-xs-4"></div>
  
 </div>
  
 <div class="floormanager-update">

   <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

  </div>

  <?php
  }
  ?>
