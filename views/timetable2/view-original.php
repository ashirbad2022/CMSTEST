<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\modules\academics\models\SectionHouseSubjectTeacher;

/* @var $this yii\web\View */
/* @var $model app\models\City */

$this->title = $model->tt_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Academics'), 'url' => ['default/index']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('academics', 'Manage Timetable'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
  <div class="col-xs-12">
  <div class="col-lg-8 col-sm-8 col-xs-12 no-padding edusecArLangCss"><h3 class="box-title"><i class="fa fa-search"></i> <?php echo Yii::t('academics', 'Timetable'); ?></h3></div>
  <div class="col-lg-4 col-sm-4 col-xs-12 no-padding" style="padding-top: 20px !important;">
    <div class="col-xs-4 left-padding">
    <?= Html::a(Yii::t('academics', 'Back'), ['index'], ['class' => 'btn btn-block btn-back']) ?>
    </div>
        
   </div>
</div>
  
<div class="col-xs-12">
<div class="box box-primary view-item">
  <div class="timetable-view">
     <?php
if ($model->tt_id<>''){

$queryfetchsubjectandfaculty = SectionHouseSubjectTeacher::find()->andWhere(['shst_course_id'=>$model->tt_course_id, 'shst_batch_id'=>$model->tt_batch_id, 'shst_semester'=>$model->tt_semester, 'shst_section_house_type'=>$model->tt_section_house_type, 'shst_section_house_id'=>$model->tt_section_house_id])->orderBy(['shst_subject_id' => SORT_ASC,'student_group' =>SORT_ASC])->all();
if (isset($queryfetchsubjectandfaculty))
{
  if (count($queryfetchsubjectandfaculty)>0)
  {
    ########### LET'S DISPLAY SUBJECT TEACHER ALLOTMENT LIST#######
    ?>
    <link href="http://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
      <script src="http://code.jquery.com/jquery-1.10.2.js"></script>
      <script src="http://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
   
  <script src="http://www.gift.edu.in/timetableevensemnewproxy/script.js"></script>
  
  <link rel="stylesheet" type="text/css" href="http://www.gift.edu.in/timetableevensemnewproxy/style.css">
  <link rel="stylesheet" type="text/css" href="http://www.gift.edu.in/timetableevensemnewproxy/styletwo.css">
    
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap.min.css">
  <!-- Optional theme -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap-theme.min.css">
  <!-- Latest compiled and minified JavaScript -->
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
      <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

<div class="Table">
    <div class="Title">
  <p> </p>
        <p>GIFT Time Table</p>
    <p>--</P>
    </div>
<table><tr>
<td valign="top">
<table><tr>
  <td>
    
<style type="text/css">
#draggable {
  width:900px;
  height:auto;
  background-color:#000;
  }
 #success{
  background-color:#dbe398;
  font-weight: bold;
  color: blue;
  }
</style>
    <script>
        $(function() {
            $( "#draggable" ).draggable();
        });
      </script>
<div id="draggable">
<div id="success"></div>
<div onmouseover="$( '#draggable' ).draggable('enable');">
<br><br></div>
<?php
foreach ($queryfetchsubjectandfaculty as $k1 => $v1) {

 // echo $v1->shst_subject_id.'+'.$v1->student_group.'+'.$v1->shst_teacher_id.'+'.$v1->teacher_type.'<br>';

   echo 
                " <div class= 'Table'>".
                "<div class='Row'><div class=\"redips-dragx black redips-clone climit1_2\">".
                  "<div class='sublist' id='".$v1->shst_subject_id."'>".$v1->shst_subject_id."</div>".
                  "<div class='sublist'>".$v1->shst_subject_id." "."( ".$v1->shst_teacher_id." )<b>(---)</b>"."</div>".
                "</div></div></div>";

  # code...
}
?>


  </td></tr></table>
<?php




    ###########
  }
  else if (count($queryfetchsubjectandfaculty)==0)
  {
echo "<font color=\"red\">Oops! No subject and Teacher allotment data found.</font>";
  }
}
else
{
echo "<font color=\"red\">Oops! No subject and Teacher allotment data found.</font>";
}

}
  else
    {echo "<font color=\"red\">Warning! You are unauthorized to view this.</font>";}
  ?>

</div>
</div>
</div>



<div onmouseover="$( '#draggable' ).draggable('enable');">
<br><br><br><br></div>
</div>
<script type='text/javascript'>//<![CDATA[

var selected = null, // Object of the element to be moved
    x_pos = 0, y_pos = 0, // Stores x & y coordinates of the mouse pointer
    x_elem = 0, y_elem = 0; // Stores top, left values (edge) of the element

// Will be called when user starts dragging an element
function _drag_init(elem) {
    // Store the object of the element which needs to be moved
    selected = elem;
    x_elem = x_pos - selected.offsetLeft;
    y_elem = y_pos - selected.offsetTop;
}

// Will be called when user dragging an element
function _move_elem(e) {
    x_pos = document.all ? window.event.clientX : e.pageX;
    y_pos = document.all ? window.event.clientY : e.pageY;
    if (selected !== null) {
        selected.style.left = (x_pos - x_elem) + 'px';
        selected.style.top = (y_pos - y_elem) + 'px';
    }
}

// Destroy the object when we are done
function _destroy() {
    selected = null;
}

// Bind the functions...
document.getElementById('draggable-element').onmousedown = function () {
    _drag_init(this);
    return false;
};

document.onmousemove = _move_elem;
document.onmouseup = _destroy;
//]]> 

</script>

