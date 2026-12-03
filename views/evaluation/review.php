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

$this->title = Yii::t('fees', 'End Semester Paper Rechecking');
$this->params['breadcrumbs'][] = ['label' => Yii::t('fees', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = $this->title;

Modal::begin([
    'header' => 'Onscreen Evaluation - Update Marks',
    'id'=>'pModal',
    'size'   => 'modal-lg',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-danger').click(function(e){
       e.preventDefault();      
       $('#pModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");


Modal::begin([
    'header' => 'Question Paper',
    'id'=>'qModal',
    'size'   => 'modal-lg',
    'footer' => '<a href="#" class="btn btn-primary" data-dismiss="modal">Close</a>',
    'clientOptions' => ['backdrop' => 'static', 'keyboard' => FALSE]
]);
 echo "<div id='modalContent'></div>";
 Modal::end();
$this->registerJs(
  "$(document).on('ready pjax:success', function() {  // 'pjax:success' use if you have used pjax
    $('.btn-info').click(function(e){
       e.preventDefault();      
       $('#qModal').modal('show')
                  .find('.modal-body')
                  .load($(this).attr('href'));  
   });
});
");

if($t->semester=='1'){$sem="1ST";}
else if($t->semester=='2'){$sem="2ND";}
else if($t->semester=='3'){$sem="3RD";}
else {$sem=$t->semester."TH";}

$this->params['breadcrumbs'][] = $sem." Semester / Subject Code: ".$t->subject_code."/ Subject: ".\app\modules\academics\models\UniversitySubjects::findOne(['subject_code'=>$t->subject_code])->subject_name." /Control Bundle No.: ".$t->bundle_name;


$stop=0;
 $temp=EvaluatorMaster::findOne($id);
        

  $filename = $the->stu_code;
  $folder=$the->folder_name;
$masterid=$the->id;
  
?>
<link rel="stylesheet" type="text/css" href="teacherStyle.css" />
<link rel="stylesheet" type="text/css" href="CommonStyle.css" />

	
		<script type="text/javascript" src="canvasScript.js" ></script>	
		<script type="text/javascript" src="zoomScript.js" ></script>
<script>
$(function () {
  $('[data-toggle="popover"]').popover({placement: function() { return $(window).width() < 768 ? 'bottom' : 'right'; }})
})
</script>
<table><tr><td width='70%' valign="top">
<div id="ans-script-div" style="">
<script>
				//script to fetch ans script images
				var imgsrcs = [];
				var imgids = [];
				var originalimgsrcs = [];
				var curImgIndex = 0;
				var numOfImages = 0;
			</script>
<style>
	 #pModal {width: 100%;}
	 #qModal {width: 100%;}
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

.sticky-div {
            position: relative;
            width: 100%;
            padding: 1px 0px;
            z-index:1;
        }
  
	       </style>
	       <?= Yii::$app->session->getFlash('msg') ?>
	      

<div class="col-xs-12">

  
  	   
 


<?php
if($formt==1){
  ?>
  <style>
      .centerla{
  position: fixed;
  top: 50%;
  right: 0px;
  width: 85px;
  height: 0px;
  text-align:right;
  z-index:9999;
    margin-top:-15px;
}

.centerla a{
                transform: rotate(-90deg);
				-webkit-transform: rotate(-90deg); 
				-moz-transform: rotate(-90deg); 
				-o-transform: rotate(-90deg); 
				filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
                display: block; 
                background: yellow; 
               text-align:center;
                height: 150px; 
                width: 255px;
                padding: 0px 0px;
                color: red; 
                font-family: Arial, sans-serif; 
                font-size: 17px; 
                font-weight: bold; 
                text-decoration: none; 
                border-bottom: solid 1px #333; border-left: solid 1px #333; border-right: solid 1px #fff;
        
}

.centerla a:hover { 
				background: #CCC; 
			}
  </style>
<div class="centerla"><a>
  <span id='mq1' class="btn btn-secondary" style="border-radius: 50%; background-color:white;" title="Q1."><b><?=$q1ma?></b></span>&nbsp;<b>+</b>&nbsp;<span id='mq2' class="btn btn-secondary" style="border-radius: 50%; background-color:white;" title="Q2."><b><?=$q2ma?></b></span>&nbsp;<b>+&nbsp;<span id='mq3' class="btn btn-secondary" style="border-radius: 50%;background-color:white;" title="Q3."><b><?=$q3ma?></b></span>&nbsp;=&nbsp;<span id='mqt' class="btn btn-secondary" style="border-radius: 50%;background-color:white;" title="Total Marks"><b><?=$qtma?></b></span></a>
</div>  
    
<?php
}
else if($formt==2){
  ?>
  <style>
      .centerla{
  position: fixed;
  top: 50%;
  right: 0px;
  width: 85px;
  height: 0px;
  text-align:right;
  z-index:9999;
    margin-top:-15px;
}

.centerla a{
                transform: rotate(-90deg);
				-webkit-transform: rotate(-90deg); 
				-moz-transform: rotate(-90deg); 
				-o-transform: rotate(-90deg); 
				filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);
                display: block; 
                background: yellow; 
               text-align:center;
                height: 195px; 
                width: 300px;
                padding: 0px 0px;
                color: red; 
                font-family: Arial, sans-serif; 
                font-size: 17px; 
                font-weight: bold; 
                text-decoration: none; 
                border-bottom: solid 1px #333; border-left: solid 1px #333; border-right: solid 1px #fff;
        
}

.centerla a:hover { 
				background: #CCC; 
			}
  </style>
<div class="centerla"><a>
  <span id='mq1' class="btn btn-secondary" style="border-radius: 50%; background-color:white;" title="Q1."><b><?=$q1ma?></b></span>&nbsp;<b>+</b>&nbsp;<span id='mq2' class="btn btn-secondary" style="border-radius: 50%; background-color:white;" title="Q2."><b><?=$q2ma?></b></span>&nbsp;<b>+&nbsp;<span id='mq3' class="btn btn-secondary" style="border-radius: 50%;background-color:white;" title="Q3."><b><?=$q3ma?></b></span>+&nbsp;<span id='mq4' class="btn btn-secondary" style="border-radius: 50%;background-color:white;" title="Q4."><b><?=$q4ma?></b></span>&nbsp;=&nbsp;<span id='mqt' class="btn btn-secondary" style="border-radius: 50%;background-color:white;" title="Total Marks"><b><?=$qtma?></b></span></a>
</div>  
    
<?php
}
?>
<?php
if(isset($filename))
	    {
      
	        ?>

<div class="col-xs-12">

  <div class="col-lg-12 col-sm-12 col-xs-12 no-padding" style="padding-top: 20px !important;">
 <center><span id="turn" type="button"><i class="fa fa-rotate-right" style="color:red"></i>&nbsp;Click here to Rotate</span></center>

<div class="col-xs-12" style="padding-top: 10px;">
    
 <?php  
  $isa=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['id'=>$id])->one();
  $g=0;
  for ($f=3;$f<=38;$f++)
  {
      
  $url= Url::base().'/data/digital_evaluation/'.$folder.'/'.$filename.'-'.$f.'.jpeg';
  
  $g='f'.$f-2;
  $imglatest='';
  if(isset($isa) AND isset($isa->$g))
  $imglatest = Yii::getAlias('@webroot').'/data/digital_evaluation/'.$folder.'/'.$isa->$g;
  
   if($imglatest!='' AND file_exists($imglatest))
              {
    $url2= Url::base().'/data/digital_evaluation/'.$folder.'/'.$isa->$g;              
              }
              else
              {
    $url2=$url;
              }
              
  echo "<script>";
  echo "imgsrcs.push('{$url2}');";
  echo "originalimgsrcs.push('{$url}');";
  echo "imgids.push('{$f}');";
  echo "</script>";
  }	
  ?>
  <script>
				//script to preload images to increase speed of loading-part1
				
				
				//create hidden images
				for(var i=0;i<originalimgsrcs.length;i++){
					document.write("<img id='cache"+i+"' style='display:none' >");
				}
				
			</script>
			<script>
				//script to preload images to increase speed of loading-part2
				//add srcs to hidden images 
				for(var i=0;i<originalimgsrcs.length;i++){
					document.getElementById("cache"+i).src= originalimgsrcs[i];
				}
			</script>
			
			<script>
				// AJAX function to update imgsrcs
				
				function updateImgsrcs(){
					$.post("fetchImgSrcsAJAX.php",{id : '<?php echo $id; ?>'},function(arrstr){
					    imgsrcs = arrstr.split(",");
						console.log("From ajax "+imgsrcs);
						
					});
					
				}
				
				//call updateImgsrcs the first time
				//updateImgsrcs();
				
				//console.log("line 231 "+imgsrcs);
				
				//set numOfImages
				numOfImages = imgids.length;
				
				
			
			</script>
			<div id="ans-script-image-div" style="display:inline-block;" >
				<img id="ans-script-img" src="images/img3.jpg" 
					style="width:600px;height:720px;"
					onclick=zoomIn(this); />
				
				<script>
					//set the ans script img to first image 
					//d = new Date();
					console.log("line: 246"+imgsrcs[curImgIndex]);
					$('#ans-script-img').attr('src',imgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
					console.log("qwer"+$('#ans-script-img').attr('src') );
				</script>
				<!--
				<script type="text/javascript">
					$("#ans-script-img").mousedown(function(ev){
					      if(ev.which == 3)
					      {
					            alert("Right mouse button clicked on element with id myId");
				    	  }
					});

				</script>
				-->
			</div>
			
			<div id="original-ans-script-image-div" style="display:none;" >
				<img id="original-ans-script-img" src="" 
					style="width:600px;height:720px;" />
					
				<script>
					//set the ans script img to first image 
					//d = new Date();
					$('#original-ans-script-img').attr('src',originalimgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
				</script>
				
			
			</div>
			
			<div id="ans-script-canvas-div" style="display:none" >
				<script>
				console.log(document.getElementById("canvas-id"));
				init(document.getElementById("canvas-id"));
				
				</script>
				<img id= "img-for-canvas" src="" style="width:0px;height:0px;visibility:hidden;" />
				
				<script>
					//set the img to first image 
					//d = new Date();
					$('#img-for-canvas').attr('src',imgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
				</script>
				
				
				<canvas id="canvas-id" width="600" height="720" style="border:1px solid;display:inline-block;width:600px;height:720px;" >
				
			
				</canvas>
				
				<!--
				<script>
					console.log(document.getElementById('canvas-id').toDataURL());
				</script>
				-->
				
				<button id="canvas-clear-button" class="round-edge-button red-button" style="padding:8px 16px;margin-right: 20px;margin-top: 0%;float: right;" onclick=erase() >
					clear
				</button><br>&nbsp;<br><br>
				<script>
					$(document).ready(function(){
						init(document.getElementById("canvas-id"),document.getElementById("img-for-canvas"));
					});
					
					
					
					//init(document.getElementById("canvas-id"),document.getElementById("img-for-canvas"));
				</script>
				
			</div> 
			
			
			
			<div id="ansScript-controls-div" style="overflow:auto;" >
				<button id="canvas-toggle-button" class="round-edge-button red-button move" style="margin-left:10px;margin-top:10px;padding:8px 16px;" >
				draw
				</button>
				<input id="pg-num-text-field" class="move enterBlur" type="text" size="2" style="margin-left:3%;" maxlength="2" onkeypress="if ( isNaN(String.fromCharCode(event.keyCode) )) return false;" /> 
				<b id="divider-symbol" >/</b>
				<input id="total-pages-text-field" type="text" size="2" readonly />
				<button id="prev-img-button" class="round-button green-button move" style="margin-left:3%;margin-top:10px;padding:8px 16px;"> &#x3c; </button>
				<button id="next-img-button" class="round-button green-button move" style="margin-top:10px;padding:8px 16px;"> > </button>                   
				<button id="view-original-button" class="round-edge-button green-button move" style="margin-left:3%;margin-top:10px;padding:8px 16px;" >View Original</button>
				<button id="zoomOut-button" class="round-edge-button green-button move"  style="" onclick=zoomOut(document.getElementById('ans-script-img')) >
				zoom out
				</button>
				<br>&nbsp;<br>
				<script>
					//script for next-img-button , prev-img-button 
					//               , pg-num-text-field , total-pages-text-field
					
					//initialize
					$('#total-pages-text-field').val(numOfImages);
					$('#pg-num-text-field').val(curImgIndex+1);
					
					$('#next-img-button').on('click',function(){
						if(curImgIndex+1 < numOfImages){
							//d = new Date();
							updateImgsrcs();
							curImgIndex++;
							$('#ans-script-img').attr('src',imgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
							$('#original-ans-script-img').attr('src',originalimgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
							$('#img-for-canvas').attr('src',imgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
							$('#pg-num-text-field').val(curImgIndex+1);
						}
					});
					
					$('#prev-img-button').on('click',function(){
						if(curImgIndex > 0){
							//d = new Date();
							updateImgsrcs();
							curImgIndex--;
							$('#ans-script-img').attr('src',imgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
							$('#original-ans-script-img').attr('src',originalimgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
							$('#img-for-canvas').attr('src',imgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
							$('#pg-num-text-field').val(curImgIndex+1);
						}
					});
					
					$('#pg-num-text-field').on('change',function(){
						if( $(this).val() > 0 && $(this).val() <= numOfImages ){
							//d = new Date();
							curImgIndex = $(this).val() - 1;
							$('#ans-script-img').attr('src',imgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
							$('#original-ans-script-img').attr('src',originalimgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
							$('#img-for-canvas').attr('src',imgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
						} else {
							dispErr("Invalid page number");
							$('#pg-num-text-field').val(curImgIndex+1);
						}
					});
					
					//call updateImgsrcs the first time
					//updateImgsrcs();
				
					//console.log("line 231 "+imgsrcs);
				
					//set numOfImages
					//numOfImages = imgids.length;
				
				</script>
				
				
			</div>
			
		</div>
		<!-- Answer Script Div - end -->
		
		<!-- Answer Script - canvas or zoom toggle JS- start -->
		<script>
					//console.log($('#ans-script-image-div').css('display'));
					$('#canvas-toggle-button').on('click',function(){
						if($('#ans-script-image-div').css('display') != 'none' ){
							//console.log("in toggle jquery");
							init(document.getElementById("canvas-id"),document.getElementById("img-for-canvas"));
							
							$('#ans-script-image-div').hide();
							$('#original-ans-script-image-div').hide();
							$('#ans-script-canvas-div').show();
							$('#canvas-toggle-button').html('save');
							
							//hide buttons
							$('#pg-num-text-field,#divider-symbol,#total-pages-text-field,#prev-img-button,#next-img-button,#view-original-button,#zoomOut-button').hide();
							
							
							
						}else if($('#ans-script-canvas-div').css('display')!='none'){
							$('#ans-script-canvas-div').hide();
							$('#original-ans-script-image-div').hide();
							$('#ans-script-image-div').show();
							$('#canvas-toggle-button').html('draw');
							
							//show buttons
							$('#pg-num-text-field,#divider-symbol,#total-pages-text-field,#prev-img-button,#next-img-button,#view-original-button,#zoomOut-button').show();
							
							
							var pixeldata = document.getElementById('canvas-id').toDataURL('image/jpeg',1);
							
							
							//ajax to save drawing in db 
							
							var cursrc =$('#ans-script-img').attr('src');
							console.log("cursrc: "+cursrc+"\n");
							$.post("createImgAJAX.php",
								{	imgDataURL: pixeldata,
									imgid: imgids[curImgIndex],
									cursrc: cursrc,
									vid : '<?php echo $id; ?>'
								},function(a){
									//d = new Date();
									
									console.log("from ajax: a: "+a );
									$('#ans-script-img').attr('src',a/*+"?"+d.getTime()*/);
									$('#img-for-canvas').attr('src',a/*+"?"+d.getTime()*/);
									
									
							});
							
							//$('#ans-script-img').attr('src',imgsrc/*+"?"+d.getTime()*/);
							//$('#img-for-canvas').attr('src',imgsrc/*+"?"+d.getTime()*/);
							
							console.log("checking dafaq\n "
										+"imgsrc: "  +"\n"
										+"ans-script-img src: "+ $('#ans-script-img').attr('src') );
							
							
							//update imgsrcs array 
							updateImgsrcs();
							
							
							
							
						}
						/*
						if( $('#canvas-toggle-button').html() == 'save' ){
							
							var pixeldata = document.getElementById('canvas-id').toDataURL('image/jpeg');
							
							$('#ans-script-img').attr('src',pixeldata);
						}*/
						
					});
					
					//toggle for viewing original img / drawing img
					$('#view-original-button').on('click',function(){
						
						if($('#ans-script-image-div').css('display') != 'none' ){
							$('#ans-script-image-div').hide();
							$('#ans-script-canvas-div').hide();// just in case
							$('#original-ans-script-image-div').show();
							$('#view-original-button').html("< back");
							
							//hide buttons
							$('#canvas-toggle-button').hide();
							//$('#prev-img-button').hide();
							//$('#next-img-button').hide();
							$('#zoomOut-button').hide();
							
							
						} else if ($('#original-ans-script-image-div').css('display') != 'none'){
							$('#original-ans-script-image-div').hide();
							$('#ans-script-canvas-div').hide();// just in case
							$('#ans-script-image-div').show();
							$('#view-original-button').html("View Original");
							
							//show buttons
							$('#canvas-toggle-button').show();
							//$('#prev-img-button').show();
							//$('#next-img-button').show();
							$('#zoomOut-button').show();
							
						}
						
					});
					
					
		</script>
		<!-- Answer Script - canvas or zoom toggle JS- end -->
		

</div>

   
</div>
</div></div>
<?php
}
?>
<div class="col-xs-12">
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"></div>
  
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 10px !important;">
     <div class="col-xs-4 left-padding">
	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('hostel', "Back"), ['recheckindex'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	</div>
    
	<div class="col-xs-8 left-padding">
	    <?php echo Html::a('<i class="fa fa-calculator"></i> ' .Yii::t('hostel', "Finish Evaluation and Submit"), ['saverecheck'],['class'=>'btn btn-success', 'style'=>'color:#fff','data' => [
	    'confirm' => Yii::t('stu', '<i class="fa fa-warning" style="color:red"></i>&nbsp;I declare that I have gone through all the pages in the Answer Script, and awarded the best marks against each answer. I am aware that, once submitted the marks can\'t be edited. I have finished evaluation of this answer script and want to submit.'),
        'method' => 'POST',
        'params' => ['id'=>$id,'pid'=>$masterid]
    ]]);?>
	</div>
  </div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding edusecArLangCss"></div>
</div>
<div class="col-xs-12">
    <br>
    </div>
<script>
    stickyElem = document.querySelector(".sticky-div");
     
    /* Gets the amount of height
    of the element from the
    viewport and adds the
    pageYOffset to get the height
    relative to the page */
    currStickyPos = stickyElem.getBoundingClientRect().top + window.pageYOffset;
    window.onscroll = function() {
         
        /* Check if the current Y offset
        is greater than the position of
        the element */
        if(window.pageYOffset > currStickyPos) {
            stickyElem.style.position = "fixed";
            stickyElem.style.top = "0px";
        } else {
            stickyElem.style.position = "relative";
            stickyElem.style.top = "initial";
        }
    }
    </script>
<script type="text/javascript">
$(document).ready(function(){
 $(".fullscreen_button").on("click", function() 
 {
  document.fullScreenElement && null !== document.fullScreenElement || !document.mozFullScreen && !document.webkitIsFullScreen ? document.documentElement.requestFullScreen ? document.documentElement.requestFullScreen() : document.documentElement.mozRequestFullScreen ? document.documentElement.mozRequestFullScreen() : document.documentElement.webkitRequestFullScreen && document.documentElement.webkitRequestFullScreen(Element.ALLOW_KEYBOARD_INPUT) : document.cancelFullScreen ? document.cancelFullScreen() : document.mozCancelFullScreen ? document.mozCancelFullScreen() : document.webkitCancelFullScreen && document.webkitCancelFullScreen()
 });	
});
</script>

<script>
    // To disable right click
document.addEventListener('contextmenu', event => event.preventDefault());

// To disable F12 options
document.onkeypress = function (event) {
event = (event || window.event);
if (event.keyCode == 123) {
return false;
}
}
document.onmousedown = function (event) {
event = (event || window.event);
if (event.keyCode == 123) {
return false;
}
}
document.onkeydown = function (event) {
event = (event || window.event);
if (event.keyCode == 123) {
return false;
}
}

// To To Disable ctrl+s, ctrl+u

jQuery(document).ready(function($){
$(document).keydown(function(event) {
var pressedKey = String.fromCharCode(event.keyCode).toLowerCase();

if (event.ctrlKey && (pressedKey == "u" || pressedKey == "s")) {
alert('Sorry, This Functionality Has Been Disabled!');
//disable key press porcessing
return false;
}
});
});
</script>
</td><td width="30%">
<style>
.box .box-solid {
     background-color: #F8F8F8;
}
@keyframes sway {
    0% {
        transform: rotate(0);
        animation-timing-function: ease-in-out;
    }
    10% {
        transform: rotate(-12deg);
        animation-timing-function: ease-in-out;
    }
    30% {
        transform: rotate(8deg);
        animation-timing-function: ease-in-out;
    }
    45% {
        transform: rotate(-4deg);
        animation-timing-function: ease-in-out;
    }
    60% {
        transform: rotate(2deg);
        animation-timing-function: ease-in-out;
    }
    70% {
        transform: rotate(-.1deg);
        animation-timing-function: ease-in-out;
    }
    75% {
        transform: rotate(.05deg);
        animation-timing-function: ease-in-out;
    }
    80% {
        transform: rotate(0);
        animation-timing-function: ease-in-out;
    }
    100% {
        transform: rotate(0);
    }
}


#exampla {
    position: relative;
    display: inline-block;
    font-family: 'Spicy Rice', cursive;
    line-height: 1;
    font-size: 24px;
    animation: sway 5s linear infinite;
    transform-origin: 50% -32px;
    background: linear-gradient(to right, @c 0%, @c 100%),
                linear-gradient(to right, @c 0%, @c 100%),
                linear-gradient(to right, @c 0%, @c 100%),
                linear-gradient(to right, @c 0%, @c 100%),
        
                radial-gradient(circle at 100% 100%, @c 0%, @c 44%, #fff 46%, #fff 55%, @c 57%, @c 70%, transparent 72%, transparent 100%),
                radial-gradient(circle at 0 100%,    @c 0%, @c 44%, #fff 46%, #fff 55%, @c 57%, @c 70%, transparent 72%, transparent 100%),
                radial-gradient(circle at 0 0,       @c 0%, @c 44%, #fff 46%, #fff 55%, @c 57%, @c 70%, transparent 72%, transparent 100%),
                radial-gradient(circle at 100% 0,    @c 0%, @c 44%, #fff 46%, #fff 55%, @c 57%, @c 70%, transparent 72%, transparent 100%),

                linear-gradient(to top,    @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),
                linear-gradient(to bottom, @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),

                linear-gradient(to left,   @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),
                linear-gradient(to left,   @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),
                linear-gradient(to right,  @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),
                linear-gradient(to right,  @c 0%, @c 63%, #fff 65%, #fff 78%, @c 80%, @c 100%),

                radial-gradient(circle at 0 50%,    transparent 0%, transparent 30%, @c 32%, @c 42%, #fff 44%, #fff 48%, @c 50%, @c 100%),
                radial-gradient(circle at 100% 50%, transparent 0%, transparent 30%, @c 32%, @c 42%, #fff 44%, #fff 48%, @c 50%, @c 100%),

                linear-gradient(to right, @c 0%, @c 100%);
    
    background-size: 3px 3px,
        3px 3px,
        3px 3px,
        3px 3px,
        
        16px 16px,
        16px 16px,
        16px 16px,
        16px 16px,
        
        ~'calc(100% - 32px + 4px)' 16px,
        ~'calc(100% - 32px + 4px)' 16px,
        
        16px ~'calc(50% - 32px)',
        16px ~'calc(50% - 32px)',
        16px ~'calc(50% - 32px)',
        16px ~'calc(50% - 32px)',
        
        32px 32px,
        32px 32px,
        
        ~'calc(100% - 32px + 4px)' ~'calc(100% - 32px)';
    
    background-position: 0 ~'calc(50% - 16px)',
        100% ~'calc(50% - 16px)',
        0 ~'calc(50% + 16px)',
        100% ~'calc(50% + 16px)',
        
        0 0,
        100% 0,
        100% 100%,
        0 100%,
        
        ~'calc(16px - 1px)' 0,
        ~'calc(16px - 1px)' 100%,
        
        0 16px,
        0 ~'calc(100% - 16px)',
        100% 16px,
        100% ~'calc(100% - 16px)',
        
        0 50%,
        100% 50%,
        
        ~'calc(16px - 1px)' 16px;
    
    background-repeat: no-repeat;
    
    &::before {
        content: '';
        height: 2px;
        width: 51%;
        position: absolute;
        top: -16px;
        left: 0;
        z-index: -1;
        transform: rotate(-15deg);
        background: linear-gradient(to right, transparent 0%, transparent 13%, @c 15%, #fff 17%, #fff 100%);
    }
    
    &::after {
        content: '';
        height: 2px;
        width: 51%;
        position: absolute;
        top: -16px;
        right: 0;
        z-index: -1;
        transform: rotate(15deg);
        background: linear-gradient(to left, transparent 0%, transparent 13%, @c 15%, #fff 17%, #fff 100%);
    }
}
</style>
<center><div>
	          <?php echo Html::a('<i class="fa fa-question-circle" style="color:#04F4FB;"></i> ' .Yii::t('hostel', "<font color=\"#04F4FB\">Question Paper&nbsp;&nbsp;</font>"), ['download-question','sem'=>$t->semester,'sub'=>$t->subject_code],['class'=>'btn btn-info', 'style'=>'color:#fff']);?>
	    </div></center>
<center><div id='exampla'>Total Marks - <b><?=$total?></b></div></center>
<div class="col-xs-12 col-lg-12">
  <div class="box-success box view-item col-xs-12 col-lg-12">

<?php Pjax::begin(); ?>
    <?php $form = ActiveForm::begin([
			'id' => 'payee-form',
			'enableAjaxValidation' => true,
			'enableClientValidation' => true,
			'options' => ['data-pjax' => true],
			'validationUrl' => ['mark-entry'],
			
    ]); ?>
    <?= $form->field($model, 'id')->hiddenInput(['value' => $model->id])->label(false) ?>
    <style>
        #eseq1{
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
    width: 30px;
    height: 30px;
    font-size: 15px;
    line-height: 30px;
    position: absolute;
    color: #666;
    background: #eee;
    border-radius: 50%;
    text-align: center;
    top: 7px;
    float:right
}

#eseq2{
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
    width: 30px;
    height: 30px;
    font-size: 15px;
    line-height: 30px;
    position: absolute;
    color: #666;
    background: #eee;
    border-radius: 50%;
    text-align: center;
    top: 7px;
    float:right
}

#eseq3{
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
    width: 30px;
    height: 30px;
    font-size: 15px;
    line-height: 30px;
    position: absolute;
    color: #666;
    background: #eee;
    border-radius: 50%;
    text-align: center;
    top: 7px;
    float:right
}
#eseq4{
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
    width: 30px;
    height: 30px;
    font-size: 15px;
    line-height: 30px;
    position: absolute;
    color: #666;
    background: #eee;
    border-radius: 50%;
    text-align: center;
    top: 7px;
    float:right
}
    </style>
<div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Question No.1&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq1"><?= "<b>".$sum1."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q1a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('a.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q1b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('b.') ?>
    </div>
    
     <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q1c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('c.') ?>
    </div>
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q1d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('d.') ?>
    </div>
     <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q1e',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('e.') ?>
    </div>
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q1f',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('f.') ?>
    </div>
    
   </div>

   <div class="col-xs-12 col-lg-12 no-padding">
      
      <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q1g',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('g.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q1h',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('h.') ?>
    </div>
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q1i',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('i.') ?>
    </div>
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q1j',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('j.') ?>
    </div>
   </div>
 
   
     <?php
  if($formt==1)
  {
      ?>
  
    <div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Question No.2&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq2"><?= "<b>".$sum2."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('a.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('b.') ?>
    </div>
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('c.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('d.') ?>
    </div>
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2e',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('e.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2f',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('f.') ?>
    </div>
   </div>
   
   <div class="col-xs-12 col-lg-12 no-padding">
    
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2g',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('g.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2h',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('h.') ?>
    </div>
   
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2i',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('i.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2j',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('j.') ?>
    </div>
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2k',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('k.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2l',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('l.') ?>
    </div>
   </div>
    <div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'SET-3&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq3"><?= "<b>".$sum3."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('Q3.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('Q4.') ?>
    </div>
   
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('Q5.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('Q6.') ?>
    </div>
   </div>
    <div class="form-group col-xs-12 col-sm-12 col-lg-12 no-padding edusecArLangCss">

    </div>
<?php
}
else if($formt==2)
  {
      ?>
  
    <div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Question No.2&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq2"><?= "<b>".$sum2."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('a.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('b.') ?>
    </div>
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('c.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('d.') ?>
    </div>
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2e',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('e.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2f',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('f.') ?>
    </div>
   </div>
   
   <div class="col-xs-12 col-lg-12 no-padding">
    
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2g',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('g.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q2h',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('h.') ?>
    </div>
   
    
   </div>
    <div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Question No.3&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq3"><?= "<b>".$sum3."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('a.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('b.') ?>
    </div>
   
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('c.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('d.') ?>
    </div>
    
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3e',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('e.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3f',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('f.') ?>
    </div>
    
   </div>
    <div class="col-xs-12 col-lg-12 no-padding">
    
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3g',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('g.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q3h',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('h.') ?>
    </div>
   
    
   </div>
   
    <div class="box box-solid box-warning col-xs-12 col-lg-12 no-padding">
      <div class="box-header with-border">
         <h4 class="box-title"><i class="fa fa-info-circle"></i> <?php echo Yii::t('stu', 'Question No.4&nbsp;&nbsp;&nbsp;'); ?> <span id="eseq4"><?= "<b>".$sum4."</b>"?></span></h4>
      </div>
      </div>
   <div class="col-xs-12 col-lg-12 no-padding">
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q4a',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('a.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q4b',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('b.') ?>
    </div>
   
    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q4c',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('c.') ?>
    </div>

    <div class="col-xs-12 col-sm-6 col-lg-6">
    <?= $form->field($model, 'q4d',['options' => ['onchange' => "updateMark()"]
         ])->textInput(['maxlength' => 3])->label('d.') ?>
    </div>
    
   
   </div>
   
    <div class="form-group col-xs-12 col-sm-12 col-lg-12 no-padding edusecArLangCss">

    </div>
<?php
}
?>
<?php ActiveForm::end(); ?>
    <?php Pjax::end(); ?>

  </div> </div> 


<?php
if($formt==1)
{
    ?>


<script type="text/javascript">
$('#evaluatormaster-q1a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1e').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1f').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1g').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1h').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1i').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1j').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 16){
      val = 16;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 16){
      val = 16;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 16){
      val = 16;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 16){
      val = 16;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2e').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2f').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2g').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2h').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2i').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2j').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2k').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2l').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

function updateMark(){
    
var id=$("#evaluatormaster-id").val();
var q1a=$("#evaluatormaster-q1a").val();
var q1b=$("#evaluatormaster-q1b").val();
var q1c=$("#evaluatormaster-q1c").val();
var q1d=$("#evaluatormaster-q1d").val();
var q1e=$("#evaluatormaster-q1e").val();
var q1f=$("#evaluatormaster-q1f").val();
var q1g=$("#evaluatormaster-q1g").val();
var q1h=$("#evaluatormaster-q1h").val();
var q1i=$("#evaluatormaster-q1i").val();
var q1j=$("#evaluatormaster-q1j").val();
var q2a=$("#evaluatormaster-q2a").val();
var q2b=$("#evaluatormaster-q2b").val();
var q2c=$("#evaluatormaster-q2c").val();
var q2d=$("#evaluatormaster-q2d").val();
var q2e=$("#evaluatormaster-q2e").val();
var q2f=$("#evaluatormaster-q2f").val();
var q2g=$("#evaluatormaster-q2g").val();
var q2h=$("#evaluatormaster-q2h").val();
var q2i=$("#evaluatormaster-q2i").val();
var q2j=$("#evaluatormaster-q2j").val();
var q2k=$("#evaluatormaster-q2k").val();
var q2l=$("#evaluatormaster-q2l").val();
var q3a=$("#evaluatormaster-q3a").val();
var q3b=$("#evaluatormaster-q3b").val();
var q3c=$("#evaluatormaster-q3c").val();
var q3d=$("#evaluatormaster-q3d").val();


$.ajax({
    type:'post',
        url:'updateMark.php',// put your real file name 
        data:{id: id, q1a: q1a, q1b: q1b, q1c: q1c, q1d: q1d, q1e: q1e, q1f: q1f, q1g: q1g, q1h: q1h, q1i: q1i, q1j: q1j, q2a: q2a, q2b: q2b, q2c: q2c, q2d: q2d, q2e: q2e, q2f: q2f, q2g: q2g, q2h: q2h, q2i: q2i, q2j: q2j, q2k: q2k, q2l: q2l, q3a: q3a, q3b: q3b, q3c: q3c, q3d: q3d
        },
        success:function(msg){
        if (msg=='')
        {
        alert (msg);
        $(document).find('#pModal').modal('hide');
        }
        else
        {
        msg = JSON.parse(msg);
        var var1=msg.data1;
        var var2=msg.data2;
        var var3=msg.data3;
        var var4=msg.data4;
        var var5=msg.data5;
        document.getElementById('eseq1').innerHTML= var1;
        document.getElementById('eseq2').innerHTML="<b>"+ var2 +"</b>";
        document.getElementById('eseq3').innerHTML="<b>"+ var3 +"</b>";
        document.getElementById('exampla').innerHTML="<b>"+ var4 + "</b>";
        document.getElementById('mq1').innerHTML= var1;
        document.getElementById('mq2').innerHTML= var2;
        document.getElementById('mq3').innerHTML= var3;
        document.getElementById('mqt').innerHTML= "<b>"+ var5 + "</b>";
        alert ("The Mark entered by You was Updated! You can Add/ Update marks against other answers or close the modal and continue Evaluation.");
        
        }
        }
 });
}

</script>

<?php
}
else if($formt==2)
{
    ?>
<script type="text/javascript">
$('#evaluatormaster-q1a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1e').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1f').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1g').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1h').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1i').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q1j').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 2){
      val = 2;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3e').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3f').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3g').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q3h').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 8){
      val = 8;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2e').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2f').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2g').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q2h').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 6){
      val = 6;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q4a').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 10){
      val = 10;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q4b').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 10){
      val = 10;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q4c').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 10){
      val = 10;
    }
  }
    $(this).val(val); 
});

$('#evaluatormaster-q4d').keyup(function(){
    var val = $(this).val();
    if(isNaN(val)){
         val = val.replace(/[^0-9\.]/g,'');
         if(val.split('.').length>2) 
             val =val.replace(/\.+$/,"");
    }
   
    if(val != ""){
    if(val < 0){
      val = 0;
    }
    if(val > 10){
      val = 10;
    }
  }
    $(this).val(val); 
});

function updateMark(){
    
var id=$("#evaluatormaster-id").val();
var q1a=$("#evaluatormaster-q1a").val();
var q1b=$("#evaluatormaster-q1b").val();
var q1c=$("#evaluatormaster-q1c").val();
var q1d=$("#evaluatormaster-q1d").val();
var q1e=$("#evaluatormaster-q1e").val();
var q1f=$("#evaluatormaster-q1f").val();
var q1g=$("#evaluatormaster-q1g").val();
var q1h=$("#evaluatormaster-q1h").val();
var q1i=$("#evaluatormaster-q1i").val();
var q1j=$("#evaluatormaster-q1j").val();
var q2a=$("#evaluatormaster-q2a").val();
var q2b=$("#evaluatormaster-q2b").val();
var q2c=$("#evaluatormaster-q2c").val();
var q2d=$("#evaluatormaster-q2d").val();
var q2e=$("#evaluatormaster-q2e").val();
var q2f=$("#evaluatormaster-q2f").val();
var q2g=$("#evaluatormaster-q2g").val();
var q2h=$("#evaluatormaster-q2h").val();
var q3a=$("#evaluatormaster-q3a").val();
var q3b=$("#evaluatormaster-q3b").val();
var q3c=$("#evaluatormaster-q3c").val();
var q3d=$("#evaluatormaster-q3d").val();
var q3e=$("#evaluatormaster-q3e").val();
var q3f=$("#evaluatormaster-q3f").val();
var q3g=$("#evaluatormaster-q3g").val();
var q3h=$("#evaluatormaster-q3h").val();
var q4a=$("#evaluatormaster-q4a").val();
var q4b=$("#evaluatormaster-q4b").val();
var q4c=$("#evaluatormaster-q4c").val();
var q4d=$("#evaluatormaster-q4d").val();


$.ajax({
    type:'post',
        url:'updateMarktwo.php',// put your real file name 
        data:{id: id, q1a: q1a, q1b: q1b, q1c: q1c, q1d: q1d, q1e: q1e, q1f: q1f, q1g: q1g, q1h: q1h, q1i: q1i, q1j: q1j, q2a: q2a, q2b: q2b, q2c: q2c, q2d: q2d, q2e: q2e, q2f: q2f, q2g: q2g, q2h: q2h, q3a: q3a, q3b: q3b, q3c: q3c, q3d: q3d, q3e: q3e, q3f: q3f, q3g: q3g, q3h: q3h, q4a: q4a, q4b: q4b, q4c: q4c, q4d: q4d
        },
        success:function(msg){
        if (msg=='')
        {
        alert (msg);
        $(document).find('#pModal').modal('hide');
        }
        else
        {
        msg = JSON.parse(msg);
        var var1=msg.data1;
        var var2=msg.data2;
        var var3=msg.data3;
        var var4=msg.data4;
        var var5=msg.data5;
        var var6=msg.data6;
        document.getElementById('eseq1').innerHTML= var1;
        document.getElementById('eseq2').innerHTML="<b>"+ var2 +"</b>";
        document.getElementById('eseq3').innerHTML="<b>"+ var3 +"</b>";
        document.getElementById('eseq4').innerHTML="<b>"+ var6 +"</b>";
        document.getElementById('exampla').innerHTML="<b>"+ var4 + "</b>";
        document.getElementById('mq1').innerHTML= var1;
        document.getElementById('mq2').innerHTML= var2;
        document.getElementById('mq3').innerHTML= var3;
        document.getElementById('mq4').innerHTML= var6;
        document.getElementById('mqt').innerHTML= "<b>"+ var5 + "</b>";
        alert ("The Mark entered by You was Updated! You can Add/ Update marks against other answers or close the modal and continue Evaluation.");
        
        }
        }
 });
}

</script>    
<?php
}
?>
</td></tr></table>
<script id="rendered-js" >
$('#turn').on('click', function () {
  var angle = $('#ans-script-img').data('angle') + 90 || 90;
  $('#ans-script-img').css({ 'transform': 'rotate(' + angle + 'deg)' });
  $('#ans-script-img').data('angle', angle);
});
//# sourceURL=pen.js
    </script>