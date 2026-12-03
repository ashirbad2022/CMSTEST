<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\academics\models\Timetable;

/* @var $this yii\web\View */
/* @var $searchModel app\models\CitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
//$ttid = $_GET['id'];
//if ($ttid!='')
//{
   
    //$ttname = Timetable::find()->where(['timetable_id'=>$ttid])->one();

//}
$this->title = Yii::t('academics', 'Timetable');
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
//$this->params['breadcrumbs'][] = ['label' => $ttname->course_full_name,'url' => ['/academics/floormanager/view','id'=>$ttid],];
//'model' => $model;
?>

<?php 
 $bc="0";
if (isset($_GET['id']) && isset($_GET['fm_date'])){
  $bc++;
 if($_GET['id']!='' && $_GET['fm_date']!='') 
 {
    $bc++;
 }
  
}
?>


 <?= Yii::$app->session->getFlash('msg') ?>

 <?php 
 $ab="0";
if (isset($_GET['pty'])){
  $ab++;
 if($_GET['pty']=='u') 
 {
    echo $this->render('update', ['model' => $model]);  
    $ab++;
 }
  
}
?>
<div class="col-xs-12">
   <?php 
   if($ab=='0' && $bc=='0') 
 {
  ?>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> 
    <?php echo $this->title//.'/'.$ttname->course_full_name ?></h3>
<br>
 <b>N.B.</b> Hold CTRL from keyboard and click on <i class="fa fa-check-circle" aria-hidden="true" style="color:blue"></i> or <i class="fa fa-ban" aria-hidden="true" style="color:red"></i> to open in new tab. This will minimize loading time.
  </div>
      <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
     <div class="col-xs-4 left-padding edusecArLangHide">
    
     </div>
 
    <div class="col-xs-4 left-padding">
    <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
    </div>

       </div>
       <?php 
}
?>
</div>

<div class="col-xs-12" style="padding-top: 10px;">
    <div class="box">
       <div class="box-header">

       </div><!-- /.box-header -->
    <div class="box-body table-responsive">
     <div class="floormanager-index">
    <?php 
   if($ab=='0' && $bc=='0') 
 {

echo GridView::widget([
          'dataProvider' => $dataProvider,
          'filterModel' => $searchModel,
          'filterUrl' => ['view','fm_date' => $datechoosen],
          'summary'=>'',
          'columns' => [
               ['class'=>'kartik\grid\SerialColumn'],
            
             ['label' => Yii::t('academics', 'Course/Batch/Section'),
          'attribute' => 'timetable_id',
          'format' => 'raw',
          'value' => function ($model) {   
          if ($model->coursebatchsectionBy){        
          if ($model->coursebatchsectionBy->semester == 'one') {$semestershow="1<sup>ST</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'two') {$semestershow="2<sup>ND</sup> Sem";}             
          if ($model->coursebatchsectionBy->semester == 'three') {$semestershow="3<sup>RD</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'four') {$semestershow="4<sup>TH</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'five') {$semestershow="5<sup>TH</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'six') {$semestershow="6<sup>TH</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'seven') {$semestershow="7<sup>TH</sup> Sem";}
          if ($model->coursebatchsectionBy->semester == 'eight') {$semestershow="8<sup>TH</sup> Sem";}           
        return $model->coursebatchsectionBy->course_full_name.' '.$semestershow;
      }
      else
        return '';
    },
          //'filterType'=>GridView::FILTER_SELECT2,
          'filter' => ArrayHelper::map(app\modules\academics\models\Timetable::find()->all(), 'timetable_id', function($model, $defaultValue) {
          if ($model->semester == 'one') {return $model['course_full_name'].' 1ST Sem';}
          if ($model->semester == 'two') {return $model['course_full_name'].' 2ND Sem';}
          if ($model->semester == 'three') {return $model['course_full_name'].' 3RD Sem';}
          if ($model->semester == 'four') {return $model['course_full_name'].' 4TH Sem';}
          if ($model->semester == 'five') {return $model['course_full_name'].' 5TH Sem';}
          if ($model->semester == 'six') {return $model['course_full_name'].' 6TH Sem';}
          if ($model->semester == 'seven') {return $model['course_full_name'].' 7TH Sem';}
          if ($model->semester == 'eight') {return $model['course_full_name'].' 8TH Sem';}
           
        
    }),
          // 'filterWidgetOptions'=>[
            //    'pluginOptions'=>['allowClear'=>true],
            //],
            //'filterInputOptions'=>['placeholder'=>'Course/Batch/Section'],
          'group'=>true, 
          ],
          ['label' => Yii::t('academics', 'Room No'),
              'attribute' => 'room_no',
              'value' => 'room_no',
              'group'=>true, 
              'subGroupOf'=>3
            ],
 ['label' => Yii::t('academics', 'Subject'),
              'attribute' => 'data',
              'value' => 'data',
              'group'=>true, 
              'subGroupOf'=>1
            ],
            
            ['label' => Yii::t('academics', 'Faculty'),
              'attribute' => 'faculty_name',
              'value' => 'faculty_name',
              'group'=>true, 
              'subGroupOf'=>3
            ],

            ['label' => Yii::t('academics', 'Class Time'),
              'attribute' => 'cell',
               'value' => function ($model) {   
             
          if ($model->cell == '1') {return "8:30 AM - 9:00 AM";}
          if ($model->cell == '2') {return "8:30 AM - 9:00 AM";}
          if ($model->cell == '3') {return "8:30 AM - 9:00 AM";}     
          if ($model->cell == '4') {return "8:30 AM - 9:00 AM";}
          if ($model->cell == '5') {return "8:30 AM - 9:00 AM";}
          if ($model->cell == '6') {return "8:30 AM - 9:00 AM";}
          
          if ($model->cell == '7') {return "9:00 AM - 9:30 AM";}
          if ($model->cell == '8') {return "9:00 AM - 9:30 AM";}
          if ($model->cell == '9') {return "9:00 AM - 9:30 AM";}
          if ($model->cell == '10') {return "9:00 AM - 9:30 AM";}
          if ($model->cell == '11') {return "9:00 AM - 9:30 AM";}
          if ($model->cell == '12') {return "9:00 AM - 9:30 AM";}

          if ($model->cell == '13') {return "9:30 AM - 10:00 AM";}
          if ($model->cell == '14') {return "9:30 AM - 10:00 AM";}
          if ($model->cell == '15') {return "9:30 AM - 10:00 AM";}
          if ($model->cell == '16') {return "9:30 AM - 10:00 AM";}
          if ($model->cell == '17') {return "9:30 AM - 10:00 AM";}
          if ($model->cell == '18') {return "9:30 AM - 10:00 AM";}
          
          if ($model->cell == '19') {return "10:00 AM - 10:30 AM";}
          if ($model->cell == '20') {return "10:00 AM - 10:30 AM";}
          if ($model->cell == '21') {return "10:00 AM - 10:30 AM";}
          if ($model->cell == '22') {return "10:00 AM - 10:30 AM";}
          if ($model->cell == '23') {return "10:00 AM - 10:30 AM";}
          if ($model->cell == '24') {return "10:00 AM - 10:30 AM";}

          if ($model->cell == '25') {return "10:30 AM - 11:00 AM";}
          if ($model->cell == '26') {return "10:30 AM - 11:00 AM";}     
          if ($model->cell == '27') {return "10:30 AM - 11:00 AM";}
          if ($model->cell == '28') {return "10:30 AM - 11:00 AM";}
          if ($model->cell == '29') {return "10:30 AM - 11:00 AM";}
          if ($model->cell == '30') {return "10:30 AM - 11:00 AM";}

          if ($model->cell == '31') {return "11:00 AM - 11:30 AM";}
          if ($model->cell == '32') {return "11:00 AM - 11:30 AM";}
          if ($model->cell == '33') {return "11:00 AM - 11:30 AM";}
          if ($model->cell == '34') {return "11:00 AM - 11:30 AM";}
          if ($model->cell == '35') {return "11:00 AM - 11:30 AM";}
          if ($model->cell == '36') {return "11:00 AM - 11:30 AM";}

          if ($model->cell == '37') {return "11:30 AM - 12:00 PM";}
          if ($model->cell == '38') {return "11:30 AM - 12:00 PM";}
          if ($model->cell == '39') {return "11:30 AM - 12:00 PM";}
          if ($model->cell == '40') {return "11:30 AM - 12:00 PM";}
          if ($model->cell == '41') {return "11:30 AM - 12:00 PM";}
          if ($model->cell == '42') {return "11:30 AM - 12:00 PM";}

          if ($model->cell == '43') {return "12:00 PM - 12:30 PM";}
          if ($model->cell == '44') {return "12:00 PM - 12:30 PM";}
          if ($model->cell == '45') {return "12:00 PM - 12:30 PM";}
          if ($model->cell == '46') {return "12:00 PM - 12:30 PM";}
          if ($model->cell == '47') {return "12:00 PM - 12:30 PM";}
          if ($model->cell == '48') {return "12:00 PM - 12:30 PM";}

          if ($model->cell == '49') {return "12:00 PM - 1:00 PM";}     
          if ($model->cell == '50') {return "12:00 PM - 1:00 PM";}
          if ($model->cell == '51') {return "12:00 PM - 1:00 PM";}
          if ($model->cell == '52') {return "12:00 PM - 1:00 PM";}
          if ($model->cell == '53') {return "12:00 PM - 1:00 PM";}
          if ($model->cell == '54') {return "12:00 PM - 1:00 PM";}

          if ($model->cell == '55') {return "1:00 PM - 1:30 PM";}
          if ($model->cell == '56') {return "1:00 PM - 1:30 PM";}
          if ($model->cell == '57') {return "1:00 PM - 1:30 PM";}
          if ($model->cell == '58') {return "1:00 PM - 1:30 PM";}
          if ($model->cell == '59') {return "1:00 PM - 1:30 PM";}
          if ($model->cell == '60') {return "1:00 PM - 1:30 PM";}

          if ($model->cell == '61') {return "1:30 PM - 2:00 PM";}
          if ($model->cell == '62') {return "1:30 PM - 2:00 PM";}
          if ($model->cell == '63') {return "1:30 PM - 2:00 PM";}
          if ($model->cell == '64') {return "1:30 PM - 2:00 PM";}
          if ($model->cell == '65') {return "1:30 PM - 2:00 PM";}
          if ($model->cell == '66') {return "1:30 PM - 2:00 PM";}

          if ($model->cell == '67') {return "2:00 PM - 2:30 PM";}
          if ($model->cell == '68') {return "2:00 PM - 2:30 PM";}
          if ($model->cell == '69') {return "2:00 PM - 2:30 PM";}
          if ($model->cell == '70') {return "2:00 PM - 2:30 PM";}
          if ($model->cell == '71') {return "2:00 PM - 2:30 PM";}
          if ($model->cell == '72') {return "2:00 PM - 2:30 PM";}  

          if ($model->cell == '73') {return "2:30 PM - 3:00 PM";}
          if ($model->cell == '74') {return "2:30 PM - 3:00 PM";}
          if ($model->cell == '75') {return "2:30 PM - 3:00 PM";}
          if ($model->cell == '76') {return "2:30 PM - 3:00 PM";}
          if ($model->cell == '77') {return "2:30 PM - 3:00 PM";}
          if ($model->cell == '78') {return "2:30 PM - 3:00 PM";}

          if ($model->cell == '79') {return "3:00 PM - 3:30 PM";}
          if ($model->cell == '80') {return "3:00 PM - 3:30 PM";}
          if ($model->cell == '81') {return "3:00 PM - 3:30 PM";}
          if ($model->cell == '82') {return "3:00 PM - 3:30 PM";}
          if ($model->cell == '83') {return "3:00 PM - 3:30 PM";}
          if ($model->cell == '84') {return "3:00 PM - 3:30 PM";}

          if ($model->cell == '85') {return "3:30 PM - 4:00 PM";}
          if ($model->cell == '86') {return "3:30 PM - 4:00 PM";}
          if ($model->cell == '87') {return "3:30 PM - 4:00 PM";}
          if ($model->cell == '88') {return "3:30 PM - 4:00 PM";}
          if ($model->cell == '89') {return "3:30 PM - 4:00 PM";}
          if ($model->cell == '90') {return "3:30 PM - 4:00 PM";}
          


        
    },
            ],
            [
        'class' => 'yii\grid\ActionColumn',
        'template' => '{create}{update}',
        'buttons' => [
                'create' => function ($url,$model) use ($datechoosen) {
                  $thefaculty="0";
                  if ($model->faculty_name <> ''){
                  $FacultyUserId = app\modules\academics\models\Faculty::find()->where([ 'faculty_name' => $model->faculty_name])->one();
                  if (count($FacultyUserId)>0)
                  {
                $thefaculty=$FacultyUserId->faculty_id;
                  }
                  }

                  
                     $thesubject="0";
                     $thegroup="ALL";
                  if ($model->data <> ''){

                    if (preg_match('/ GR1$/',$model->data) or preg_match('/ GR2$/',$model->data) or preg_match('/ ALL$/',$model->data)) 
                    {
                      $subject = substr($model->data, 0, -4);
                    }
                    else {$subject = $model->data;}
                    $SubjectYourId = app\modules\course\models\Subjects::find()->where([ 'subject_alias' => $subject])->one();
                  if (count($SubjectYourId)>0)
                  {
                $thesubject=$SubjectYourId->subject_id;
                  }

                  if (preg_match('/ GR1$/',$model->data)){ $thegroup="GR1";}
                    if (preg_match('/ GR2$/',$model->data)){ $thegroup="GR2";}
                      if (preg_match('/ SPL$/',$model->data)){ $thegroup="SPL";}
                        if (preg_match('/ HON$/',$model->data)){ $thegroup="HON";}
                      
                  }

                  $url .= '&fm_date=' . $datechoosen.'&cell=' . $model->cell.'&room=' . $model->room_no.'&tt_id=' . $model->timetable_id.'&faculty_id='. $thefaculty.'&subject_id=' . $thesubject.'&gr_id=' . $thegroup.'&pty=';
                        
#####FETCH IF ALREADY ENTERED
$isExisting = app\modules\academics\models\Floormanager::find()->where([ 'tablesheet_id' => $model->id, 'cell_id'=>$model->cell,'mastertimetable_id'=>$model->timetable_id,'subject_alias'=>$thesubject,'teacher_name'=>$thefaculty,'room_no'=>$model->room_no,'is_group'=>$thegroup,'class_date'=>Yii::$app->formatter->asDate($datechoosen, 'yyyy-MM-dd')])->all();


$isOnleave = app\modules\leave\models\Leaveapply::find()->where([ 'eid' => $thefaculty])->andWhere(['<=', 'fromdate', Yii::$app->formatter->asDate($datechoosen, 'yyyy-MM-dd')])->andWhere(['>=', 'todate', Yii::$app->formatter->asDate($datechoosen, 'yyyy-MM-dd')])->all();

#####
if (count($isExisting)==0 AND count($isOnleave)==0){
                        return Html::a(
                                '<i class="fa fa-check-circle" aria-hidden="true"></i>', 
                                $url);}
                },
                 'update' => function ($url,$model) use ($datechoosen) {
                  $thefaculty="0";
                  if ($model->faculty_name <> ''){
                  $FacultyUserId = app\modules\academics\models\Faculty::find()->where([ 'faculty_name' => $model->faculty_name])->one();
                  if (count($FacultyUserId)>0)
                  {
                $thefaculty=$FacultyUserId->faculty_id;
                  }
                  }

                  
                     $thesubject="0";
                     $thegroup="ALL";
                  if ($model->data <> ''){

                    if (preg_match('/ GR1$/',$model->data) or preg_match('/ GR2$/',$model->data) or preg_match('/ ALL$/',$model->data)) 
                    {
                      $subject = substr($model->data, 0, -4);
                    }
                    else {$subject = $model->data;}
                    $SubjectYourId = app\modules\course\models\Subjects::find()->where([ 'subject_alias' => $subject])->one();
                  if (count($SubjectYourId)>0)
                  {
                $thesubject=$SubjectYourId->subject_id;
                  }

                  if (preg_match('/ GR1$/',$model->data)){ $thegroup="GR1";}
                    if (preg_match('/ GR2$/',$model->data)){ $thegroup="GR2";}
                      if (preg_match('/ SPL$/',$model->data)){ $thegroup="SPL";}
                        if (preg_match('/ HON$/',$model->data)){ $thegroup="HON";}
                      
                  }

                  $url .= '&fm_date=' . $datechoosen.'&cell=' . $model->cell.'&room=' . $model->room_no.'&tt_id=' . $model->timetable_id.'&faculty_id='. $thefaculty.'&subject_id=' . $thesubject.'&gr_id=' . $thegroup.'&pty=u';

#####FETCH IF ALREADY ENTERED
$secondisExisting = app\modules\academics\models\Floormanager::find()->where([ 'tablesheet_id' => $model->id, 'cell_id'=>$model->cell,'mastertimetable_id'=>$model->timetable_id,'subject_alias'=>$thesubject,'teacher_name'=>$thefaculty,'room_no'=>$model->room_no,'is_group'=>$thegroup,'class_date'=>Yii::$app->formatter->asDate($datechoosen, 'yyyy-MM-dd')])->all();
#####
if (count($secondisExisting)==0){                  
                        return Html::a(
                                '<i class="fa fa-ban" aria-hidden="true" style="color:red"></i>', 
                                $url);}
                },
                
        ],
],
          ],
      ]); 
}
      ?>
    
       
       </div>
     </div>
  </div>
</div>
