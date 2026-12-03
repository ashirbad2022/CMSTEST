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

Modal::begin([
    'header' => 'Onscreen Evaluation - Add/ Update Marks',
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
        
        if($temp->faculty_assignedto==Yii::$app->getid->getId())
        {
            $isavailable=\app\modules\academics\models\EvaluatorMaster::find()->andWhere(['faculty_assignedto'=>Yii::$app->getid->getId(),'exam_date'=>$temp->exam_date])->andWhere(['locunlock'=>0])->count();
	
		if(Yii::$app->user->can('/academics/evaluation/view') AND $isavailable>0 AND $available>0) {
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
            echo "Sorry either your are not authorized or digital answer scripts not available.";
            exit;
        }
  $filename = $the->stu_code;
  $folder=$the->folder_name;
$masterid=$the->id;
  
?>
<link rel="stylesheet" type="text/css" href="teacherStyle.css" />
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
	
		<script type="text/javascript" src="canvasScript.js" ></script>	
		<script type="text/javascript" src="zoomScript.js" ></script>
<script>
$(function () {
  $('[data-toggle="popover"]').popover({placement: function() { return $(window).width() < 768 ? 'bottom' : 'right'; }})
})
</script>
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


	       </style>
	       <?= Yii::$app->session->getFlash('msg') ?>
	       <input type="button" class="fullscreen_button" value="VIEW FULLSCREEN">

<div class="col-xs-12">
  <div class="col-lg-9 col-sm-9 col-xs-12 no-padding edusecArLangCss">
      
      <h3 style="color:#626163;"><i class="fa fa-info-circle"></i>&nbsp;You have evaluated <b><?= $alreadyevaluated ?></b> out of <b><?= $available ?></b> Answer Scripts in this Control Bundle</h3>
      
  </div>
  
  <div class="col-lg-3 col-sm-3 col-xs-12 no-padding" style="padding-top: 10px !important;">
      <div class="col-xs-6 left-padding">
	
	</div>
    
	<div class="col-xs-6 left-padding">
	    <div class="sticky-div">
	        <br>
	    <?php echo Html::a('<i class="fa fa-calculator"></i> ' .Yii::t('hostel', "<strong>Enter Marks&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>"), ['mark-entry','id'=>$masterid],['class'=>'btn btn-danger', 'style'=>'color:#fff']);?><br><br>
	    <?php echo Html::a('<i class="fa fa-question-circle" style="color:#04F4FB;"></i> ' .Yii::t('hostel', "<font color=\"#04F4FB\">Question Paper&nbsp;&nbsp;</font>"), ['download-question','sem'=>$t->semester,'sub'=>$t->subject_code],['class'=>'btn btn-info', 'style'=>'color:#fff']);?>
	    
	    </div>
  </div>
</div>
<?php
if($formt==1){
  ?>
  <style>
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


<div class="col-xs-12" style="padding-top: 10px;">
    
  <?php  
  for ($f=3;$f<=38;$f++)
  {
  $url= Url::base().'/data/digital_evaluation/'.$folder.'/'.$filename.'-'.$f.'.png';
  echo "<script>";
  echo "imgsrcs.push('{$url}');";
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
					
					$.post("fetchImgSrcsAJAX.php",{hidid : '<?php echo $filename; ?>'},function(arrstr){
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
					style="width:429px;height:572px;"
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
				<img id="original-ans-script-img" src="images/img3.jpg" 
					style="width:429px;height:572px;" />
					
				<script>
					//set the ans script img to first image 
					//d = new Date();
					$('#original-ans-script-img').attr('src',originalimgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
				</script>
				
			
			</div>
			
			<div id="ans-script-canvas-div" style="display:none" >
				<script>
				//console.log(document.getElementById("canvas-id"));
				//init(document.getElementById("canvas-id"));
				
				</script>
				<img id= "img-for-canvas" src="images/img3.jpg" style="width:30px;height:40px;visibility:hidden;" />
				
				<script>
					//set the img to first image 
					//d = new Date();
					$('#img-for-canvas').attr('src',imgsrcs[curImgIndex]/*+"?"+d.getTime()*/);
				</script>
				
				
				<canvas id="canvas-id" width="426" height="568" style="margin-left:15%;border:2px solid;display:inline-block;" >
				
			
				</canvas>
				
				<!--
				<script>
					console.log(document.getElementById('canvas-id').toDataURL());
				</script>
				-->
				
				<button id="canvas-clear-button" class="round-edge-button red-button" style="padding:8px 16px;margin-right: 20px;margin-top: 70.2%;float: right;" onclick=erase() >
					clear
				</button>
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
				<input id="pg-num-text-field" class="move enterBlur" type="text" size="2" style="margin-left:7%;" maxlength="2" onkeypress="if ( isNaN(String.fromCharCode(event.keyCode) )) return false;" /> 
				<b id="divider-symbol" >/</b>
				<input id="total-pages-text-field" type="text" size="2" readonly />
				<button id="prev-img-button" class="round-button green-button move" style="margin-left:11%;margin-top:10px;padding:8px 16px;"> &#x3c; </button>
				<button id="next-img-button" class="round-button green-button move" style="margin-top:10px;padding:8px 16px;"> > </button>                   
				<button id="view-original-button" class="round-edge-button green-button move" style="margin-left:7%;margin-top:10px;padding:8px 16px;" >View Original</button>
				<button id="zoomOut-button" class="round-edge-button green-button move"  style="" onclick=zoomOut(document.getElementById('ans-script-img')) >
				zoom out
				</button>
				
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
									hidid: '<?php echo $filename;?>',
									imgid: imgids[curImgIndex],
									cursrc: cursrc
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
			<?php
  for ($f=3;$f<=38;$f++)
  {
      $i=$f-2;
 echo "<a name=\"page".$i."\">";
 $url= Url::base().'/data/digital_evaluation/'.$folder.'/'.$filename.'-'.$f.'.png';
 echo "<img src='$url'>";
// echo \yii2assets\pdfjs\PdfJs::widget([
//  'url'=> Url::base().'/data/digital_evaluation/'.$folder.'/'.$filename.'-'.$f.'.pdf',
//   'height'=> '240vh',
 // 'buttons'=>[
   // 'presentationMode' => false,
//    'openFile' => false,
  //  'print' => false,
//    'download' => false,
  //  'viewBookmark' => false,
//    'secondaryToolbarToggle' => true
 // ]
//]);
echo "</a>";
?>

<ul class="pagination">
    <?php
if($i==1)
    {
    echo "<li class=\"prev disabled\"><span>«</span></li>";
    }
    else
    {
        $iminus1=$i-1;
    echo "<li class=\"prev\"><a href=\"#page".$iminus1."\" data-page=\"".$iminus1."\">«</a></li>";     
    }
    
    for($j=1;$j<=36;$j++)
    {
if($j==$i)
{
echo "<li class=\"active\"><a href=\"#page".$j."\" data-page=\"".$j."\">".$j."</a></li>";    
}
else
{
echo "<li><a href=\"#page".$j."\" data-page=\"".$j."\">".$j."</a></li>";     
}
    }
    
    ?>

<?php
    if($i==36)
    {
    echo "<li class=\"next disabled\"><span>»</span></li>";
    }
    else
    {
        $iplus1=$i+1;
    echo "<li class=\"next\"><a href=\"#page".$iplus1."\" data-page=\"".$iplus1."\">»</a></li>";    
    }
    ?>

</ul> 

<?php
}

?>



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
	<?php echo Html::a('<i class="fa fa-arrow-circle-left"></i> ' .Yii::t('hostel', "Back"), ['index'],['class'=>'btn btn-back', 'style'=>'color:#fff']);?>
	</div>
    
	<div class="col-xs-8 left-padding">
	    <?php echo Html::a('<i class="fa fa-calculator"></i> ' .Yii::t('hostel', "Finish Evaluation and Submit"), ['save'],['class'=>'btn btn-success', 'style'=>'color:#fff','data' => [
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