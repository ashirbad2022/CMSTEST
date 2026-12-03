<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use app\modules\course\models\Courses;
?>
<div class="batches-index">
    <?php
	$org = app\models\Organization::find()->asArray()->one();
	$dispColumn = false;
	if($type == 'Excel') {
		$dispColumn = true;
		echo "<meta http-equiv=\"Content-type\" content=\"text/html;charset=utf-8\" />";
		echo "<table><tr> <th colspan='10'><h3>".$org['org_name']."</h3> </th> </tr> </table>";
	}
    ?>
    <?= GridView::widget([
        'dataProvider' => $model,
        'layout' => '{items}',
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

             ['label' => Yii::t('academics', 'Course'),
          'attribute' => 'shst_course_id',
          'value' => 'courseBy.course_name',
          ],
           ['label' => Yii::t('academics', 'Batch'),
          'attribute' => 'shst_batch_id',
          'value' => 'batchBy.batch_name',
          ],
            
            'shst_semester',
            //'shst_section_house_type',
          ['label' => Yii::t('academics', 'Section/House'),
          'attribute' => 'shst_section_house_id',
          'value' => 'sectionhouseBy.section_name',
          ],
          'student_group',
           ['label' => Yii::t('academics', 'Subject'),
          'attribute' => 'shst_subject_id',
          'value' => 'subjectBy.subject_name',
          ],
          
          ['label' => Yii::t('academics', 'Faculty'),
          'attribute' => 'shst_teacher_id',
          
          'value' => function ($model) {                      
        return $model->facultyBy->emp_first_name.' '.$model->facultyBy->emp_middle_name.' '.$model->facultyBy->emp_last_name;
    },
         
          ],
            
            'teacher_type',
            
            [
   
    'label'=>'Weekly Teaching Hours (in Hours)',
    'attribute'=>'teaching_hours',
    //'format' => 'raw',
    'value' => 'teaching_hours',
   
],

        ],
    ]); ?>
</div>
