<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use kartik\editable\Editable;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\fees\models\BankMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('fees', 'Digital Evaluation Test');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

 <?= Yii::$app->session->getFlash('msg') ?>
<script src="../js/pdfobject.min.js"></script>
<div class="col-xs-12">
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-th-list"></i> <?= $this->title ?></h3></div>
  <div class="col-lg-6 col-sm-6 col-xs-12 no-padding" style="padding-top: 20px !important;">
	<div class="col-xs-2 left-padding edusecArLangHide">
	    
	</div>
	<div class="col-xs-4 left-padding edusecArLangHide">
	   
	    
	</div>
	<div class="col-xs-2 left-padding">
	
	</div>
	<div class="col-xs-2 left-padding">
	
	</div>
  </div>
</div>
<style>
/*
PDFObject appends the classname "pdfobject-container" to the target element.
This enables you to style the element differently depending on whether the embed was successful.
In this example, a successful embed will result in a large box.
A failed embed will not have dimensions specified, so you don't see an oddly large empty box.
*/

.pdfobject-container {
	width: 100%;
	max-width: 600px;
	height: 600px;
	margin: 2em 0;
}

.pdfobject { border: solid 1px #666; }
#results { padding: 1rem; }
.hidden { display: none; }
.success { color: #4F8A10; background-color: #DFF2BF; }
.fail { color: #D8000C; background-color: #FFBABA; }
</style>


<div class="col-xs-12" style="padding-top: 10px;">
   <div class="box">
      <div class="box-body table-responsive">
	<div class="bank-master-index">
	    
	    <div id="results" class="hidden"></div>

<div id="pdf"></div>

	   <?php
	   $filename = 'caste-compressed.pdf';
	   $dir1 = Yii::getAlias('@webroot').'/data/digital_evaluation/'. $filename;
	   
	   
	   
	   if(file_exists($dir1))
          {
              ?>
             <script>

var options = {
	pdfOpenParams: {
		pagemode: "thumbs",
		navpanes: 0,
		toolbar: 0,
		statusbar: 0,
		view: "FitV"
	}
};

var myPDF = PDFObject.embed("../data/digital_evaluation/<?=$filename?>", "#pdf", options);

var el = document.querySelector("#results");
el.setAttribute("class", (myPDF) ? "success" : "fail");
el.innerHTML = (myPDF) ? "PDFObject successfully added an &lt;embed> element to the page!" : "Uh-oh, the embed didn't work.";

</script>

 <?php             
             ########
            //  header('Content-type: application/pdf');
             // header('Content-Disposition: inline; filename="' . $filename . '"');
              //header('Content-Transfer-Encoding: binary');
              //header('Content-Length: ' . filesize($filepath));
              //header('Accept-Ranges: bytes');

              //@readfile($filepath);
              
              ########
              
    //          $parser = new \Smalot\PdfParser\Parser();
//$pdf = $parser->parseFile($filepath);

//$text = $pdf->getText();
//echo $text;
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
