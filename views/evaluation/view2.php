<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use yii\helpers\Url;
use kartik\editable\Editable;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;
use app\modules\academics\models\EvaluatorMaster;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'End Semester Paper Evaluation Mark Entry');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
if($t->semester=='1'){$sem="1ST";}
else if($t->semester=='2'){$sem="2ND";}
else if($t->semester=='3'){$sem="3RD";}
else {$sem=$t->semester."TH";}

$this->params['breadcrumbs'][] = $sem." Semester / Subject Code: ".$t->subject_code."/ Subject: ".\app\modules\academics\models\UniversitySubjects::findOne(['subject_code'=>$t->subject_code])->subject_name." /Control Bundle No.: ".$t->bundle_name;

$stop=0;
 $temp=EvaluatorMaster::findOne($id);
        
        if($temp->faculty_assignedto==Yii::$app->getid->getId())
        {
            $isavailable=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId()])->andWhere(['locunlock'=>0])->count();
	
		if(Yii::$app->user->can('/academics/evaluation/view') AND $isavailable>0) {
        }
        else
        {
        $stop++;    
        }
        }
        else
        {
            $stop++;
        }
        
        if($stop>0)
        {
            echo "Sorry your are not authorized";
            exit;
        }
      
?>

<?= \yii2assets\pdfjs\PdfJs::widget([
    
  'url'=> Url::base().'/data/digital_evaluation/006271-1.pdf'
]); ?>

<style>
	       
	.buttonla {
  background-color: #4CAF50; /* Green */
  border: none;
  color: white;
  padding: 5px 10px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  font-weight: bold;
  margin: 4px 2px;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 2px 4px darkslategray;
  }
  
  .buttonhla {
  background-color: #FFC300; /* Green */
  border: none;
  color: white;
  padding: 5px 10px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  font-weight: bold;
  margin: 4px 2px;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 2px 4px darkslategray;
  }
  
  .buttondla {
  background-color: #DB6E4F; /* Green */
  border: none;
  color: white;
  padding: 5px 10px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  font-weight: bold;
  margin: 4px 2px;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 2px 4px darkslategray;
  }

.disabledla {
  opacity: 0.6;
  cursor: not-allowed;
}

.pdfobject-container {
	width: 100%;
	max-width: 800px;
	height: 800px;
	margin: 2em 0;
	border: 1rem solid rgba(0,0,0,.1);
}

.pdfobject { border: solid 1px #666; }
#results { padding: 1rem; }
.hidden { display: none; }
.success { color: #4F8A10; background-color: #DFF2BF; }
.fail { color: #D8000C; background-color: #FFBABA; }

.pagination > li > span {
    background-color: #fafafa;
    color: #666;
    cursor: pointer;
    -webkit-box-shadow: inset 0px -2px 0px 0px rgba(0, 0, 0, 0.09);
    -moz-box-shadow: inset 0px -2px 0px 0px rgba(0, 0, 0, 0.09);
    box-shadow: inset 0px -1px 0px 0px rgba(0, 0, 0, 0.09);
}


	       </style>

<script src="../js/pdfobject.min.js"></script>
<div class="col-xs-12">
  <div class="col-lg-10 col-sm-10 col-xs-12 no-padding edusecArLangCss"></div>
  
  <div class="col-lg-2 col-sm-2 col-xs-12 no-padding" style="padding-top: 20px !important;">
	<div class="col-xs-12 left-padding">
	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('hostel', "Back"), ['index'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	</div>
  </div>
</div>
<div class="col-xs-12">
  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding edusecArLangCss"><?php
	   $c=0;
	   $deactive=0;
	   
	   foreach($thedata as $the)
	   {
	       $c++;
	       if($the->is_mark_entered=='Y')
	       {
	       echo "&nbsp;&nbsp;<button class=\"buttonla\"><span class=\"glyphicon glyphicon-user\"></span>-".$c."</button>";    
	       }
	       else if($the->is_mark_entered=='N' AND $the->mark_secured>0)
	       {
	       echo "&nbsp;&nbsp;<button class=\"buttonhla\"><span class=\"glyphicon glyphicon-user\"></span>-".$c."</button>";
	       $default_filename=$the->stu_code."-1.pdf";
	       $default_master_id=$the->id;
	       $deactive++;
	       }
	       else
	       {
	       if($deactive==0)
	       {
	       echo "&nbsp;&nbsp;<button class=\"buttonhla\"><span class=\"glyphicon glyphicon-user\"></span>-".$c."</button>";
	       $default_filename=$the->stu_code."-1.pdf";
	       $default_master_id=$the->id;
	       }
	       else
	       {
	       echo "&nbsp;&nbsp;<button class=\"buttondla disabledla\"><span class=\"glyphicon glyphicon-user\"></span>-".$c."</button>";
	       }
	       $deactive++;
	       }
	      
	       
	   }
	   
	   ?>
	   </div>
  
 
</div>

<?php
$filename = $default_filename;
$masterid=$default_master_id;
?>

<?php
	    if(isset($filename))
	    {
	        $pageno=explode('-',$filename);
	        ?>
<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
	<div class="bank-master-index">
	    
	    <div id="results" class="hidden"></div>
	    
	   
<div id="pdf"></div>
<ul class="pagination">
	       <?php
	       if($pageno[1]==1)
	       {
	       ?>
	       <li class="prev disabled"><span>«</span></li>
	       <?php
	       }
	       else
	       {
	           ?>
	       <li class="prev"><span>«</span></li>    
	       <?php
	       }
	       ?>

<?php
for($i=1;$i<=36;$i++)
{
    if($pageno[1]==$i)
echo "<li class=\"active\"><span>".$i."</span></li>"; 
else
echo "<li><span>".$i."</span></li>";
}
?>
<?php
	       if($pageno[1]==36)
	       {
	       ?>
	       <li class="next disabled"><span>»</span></li>
	       <?php
	       }
	       else
	       {
	           ?>
	       <li class="next"><span>»</span></li> 
	       <?php
	       }
	       ?>
	       
</ul> 
 
	   <?php
	   
	   $dir1 = Yii::getAlias('@webroot').'/data/digital_evaluation/'. $filename;
	   
	   
	   
	   if(file_exists($dir1))
          {
Yii::$app->db->createCommand()->insert('evaluation_log', [
    'eva_master_id' => $masterid,
    'paper_code' => $pageno[0],
    'page_no'=>$pageno[1],
    'seen_by'=>Yii::$app->getid->getId(),
    'seen_at'=>new \yii\db\Expression('NOW()')
])->execute(); 
              ?>
             <script>

var options = {
	pdfOpenParams: {
		navpanes: 0,
		toolbar: 1,
		statusbar: 1,
		view: "FitH",
		zoom: "scale"
	}
};

var myPDF = PDFObject.embed("../data/digital_evaluation/<?=$filename?>", "#pdf", options);

var el = document.querySelector("#results");
el.setAttribute("class", (myPDF) ? "success" : "fail");
el.innerHTML = (myPDF) ? "Page successfully loaded!" : "Uh-oh, the page couldn't be loaded.";

</script>

 <?php             
    
          }
          
	   else
          {
             // PDF doesn't exist so throw an error or something
          }
	   
	   
	  
	   ?>
	  
        </div>
     </div>
   </div>
</div>
<?php
}
?>


