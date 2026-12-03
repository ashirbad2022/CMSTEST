<?php
ini_set('max_execution_time', 0);
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\Controller;
use app\modules\academics\models\Tablesheetpublic;
use app\modules\academics\models\Classroom;


$this->title = Yii::t('fees', 'Rooms and Labs Without Academic Load');
$this->params['breadcrumbs'][]= Yii::t('report', 'Academics');
$this->params['breadcrumbs'][]= $this->title;


if(isset($con) AND $con==1)
{
if (isset($d) AND isset($fm) AND isset($tm))
{
$this->params['breadcrumbs'][] = Yii::$app->formatter->asDate($d, 'dd/MM/yyyy')." ".$fm."-".$tm;

$dayofweek = date('w', strtotime($d));

}
}
else if(isset($con) AND $con==0)
{
$this->params['breadcrumbs'][] = Yii::$app->formatter->asDate($d, 'dd/MM/yyyy')." Any time During the Day";    
$dayofweek = date('w', strtotime($d));
}
?>

<div class="row">
    <?php
    if(isset($con) AND $con==1)
{
    if (isset($d) AND isset($fm) AND isset($tm))
{
echo "<center><h3>".Yii::$app->formatter->asDate($d, 'dd/MM/yyyy')." ".$fm."-".$tm."</h3></center>";
}
}
else if(isset($con) AND $con==0)
{
 echo "<center><h3>".Yii::$app->formatter->asDate($d, 'dd/MM/yyyy')." Any time During the Day</h3></center>";   
}
//echo $dayofweek;
//exit;
?>
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title"><i class="fa fa-info-circle"></i> <?= $this->title ?></h3>
                <div class="box-tools <?= (Yii::$app->language == 'ar') ? 'pull-left' : 'pull-right'; ?>">
      	         <?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('report', "Back"), ['mytimetable/load-free'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	             </div>
            </div><!-- /.box-header -->

            <div class="box-body table-responsive no-padding">
                <?php
               
               
                	echo "<fieldset><table class ='table-bordered table table-striped'>";
                	echo "<tr><th class='text-center'>".Yii::t('report', 'SI No.')."</th>";
                	echo "<th class='text-center'>".Yii::t('report', 'Room No.')."</th>";
                	echo "<th class='text-center'>".Yii::t('report', 'Description')."</th>";
                    
                    echo "</tr>";
                	$i = 0;
                	
    $alldata=Classroom::find()->orderBy(['room_no'=>SORT_ASC])->all();                
    
     if(isset($con) AND $con==1)
{
    if (isset($d) AND isset($fm) AND isset($tm))
{
  //             	
                	foreach($alldata as $ad)
                	{
        $isexist=Tablesheetpublic::find()->andWhere(['tt_day'=>$dayofweek])->andWhere(['room_no'=>$ad->room_no])->count();
        if($isexist==0)
        {
         $i++;
         echo "<tr><td class='text-left'>".$i."</td><td class='text-left'>".$ad->room_no."</td><td class='text-left'>".$ad->room_desc."</td></tr>";       	     
        }
        else
        {
        $counter=0;
        $isexist=Tablesheetpublic::find()->andWhere(['tt_day'=>$dayofweek])->andWhere(['room_no'=>$ad->room_no])->all();
        foreach($isexist as $ie)
        {
            if(strtotime($ie->timefrom)>=strtotime($fm) AND strtotime($ie->timeto)<=strtotime($tm))
            {
                $counter++;
            }
        }
        if($counter==0)
        {
         $i++;
         echo "<tr><td class='text-left'>".$i."</td><td class='text-left'>".$ad->room_no."</td><td class='text-left'>".$ad->room_desc."</td></tr>";       
        }
        }
              	    
                	    
                	    
                	      
                	    
                	}
}
}

else if(isset($con) AND $con==0)
{
  foreach($alldata as $ad)
                	{
                	    
        $isexist=Tablesheetpublic::find()->andWhere(['tt_day'=>$dayofweek])->andWhere(['room_no'=>$ad->room_no])->count();
        if($isexist==0)
        {
         $i++;
         echo "<tr><td class='text-left'>".$i."</td><td class='text-left'>".$ad->room_no."</td><td class='text-left'>".$ad->room_desc."</td></tr>";       	     
        }
   
              	    
                	    
                	    
                	      
                	    
                	}  
}
                    

                    echo "</div>";
                    echo "</table></fieldset>";
                
                ?>
            </div>
        </div>
    </div> <!---./end box-body--->
</div>


