<?php
use yii\helpers\Html;
use yii\grid\GridView;
?>
<div class="courses-index">
    <?php  
	$org = app\models\Organization::find()->asArray()->one();
	$model->sort = false; 
	$dispColumn = false;
	if($type == 'Excel') {
		$dispColumn = true;
		echo "<meta http-equiv=\"Content-type\" content=\"text/html;charset=utf-8\" />";
		echo "<table><tr> <th colspan='8'><h3>".$org['org_name']."</h3> </th> </tr> </table>";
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
            
            

            ['label' => Yii::t('academics', 'Classes Held'),
            'format' => 'raw',
            'value' => function($model) {
                
                $classheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,student_group')->distinct()->where(['shst_course_id' => $model->shst_course_id])->andWhere(['shst_batch_id' => $model->shst_batch_id])->andWhere(['shst_semester' => $model->shst_semester])->andWhere(['shst_section_house_type' => $model->shst_section_house_type])->andWhere(['shst_section_house_id' => $model->shst_section_house_id])->andWhere(['shst_subject_id' => $model->shst_subject_id])->andWhere(['student_group' => $model->student_group])->all();

                //$classheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date','student_attendance_classstarttime','student_attendance_classendtime','shst_course_id','shst_batch_id','shst_semester','shst_section_house_type','shst_section_house_id','shst_subject_id','student_group')->distinct()->where([ 'shst_course_id' => $model->shst_course_id, 'shst_batch_id' => $model->shst_batch_id, 'shst_semester' => $model->shst_semester, 'shst_section_house_type' => $model->shst_section_house_type, 'shst_section_house_id' => $model->shst_section_house_id, 'shst_subject_id' => $model->shst_subject_id, 'student_group' => $model->student_group])->all();

                return count($classheld);
               
              },
          ],
             [
          'label' => Yii::t('academics', 'Classes Planned'),
          //'attribute' => 'subjectteacher_id',
          'format' => 'raw',
          'value' => function($model) {

            $findsubjectteacherid = app\modules\academics\models\Subjectteacher::find()->where([ 'subjectteacher_subject_id' => $model->shst_subject_id, 'subjectteacher_employee_id'=>$model->shst_teacher_id])->one();
            if (isset($findsubjectteacherid)){

              $lessonplanInfo = app\modules\academics\models\Lessonplan::find()->where([ 'title' => $findsubjectteacherid->subjectteacher_id])->one();
               if (!is_null($lessonplanInfo))
            {
             $xlessonplanInfo = app\modules\academics\models\LessonplanDetail::find()->where([ 'lessonplan_id' => $lessonplanInfo->id, 'lplan_status'=>0])->all();
             if(count($xlessonplanInfo)>0){return count($xlessonplanInfo);}
             else{
if($findsubjectteacherid->lessonplan_exempted=='0'){
                    return '<font color="red">0</font>';
                  }
                  if($findsubjectteacherid->lessonplan_exempted=='1'){
                    return 'Not Required';
                  }

             }
            }
            else{
              if($model->lessonplan_exempted=='0'){
                    return '<font color="red">0</font>';
                  }
                  if($model->lessonplan_exempted=='1'){
                    return 'Not Required';
                  }
            }

            }
            
           
          },

          

              ],

                [
          'label' => Yii::t('academics', '%ge Covered'),
          //'attribute' => 'subjectteacher_id',
          'format' => 'raw',
          'value' => function($model) {

             $classheld = app\modules\academics\models\StudentAttendance::find()->select('student_attendance_date,student_attendance_classstarttime,student_attendance_classendtime,shst_course_id,shst_batch_id,shst_semester,shst_section_house_type,shst_section_house_id,shst_subject_id,student_group')->distinct()->where(['shst_course_id' => $model->shst_course_id])->andWhere(['shst_batch_id' => $model->shst_batch_id])->andWhere(['shst_semester' => $model->shst_semester])->andWhere(['shst_section_house_type' => $model->shst_section_house_type])->andWhere(['shst_section_house_id' => $model->shst_section_house_id])->andWhere(['shst_subject_id' => $model->shst_subject_id])->andWhere(['student_group' => $model->student_group])->all();

               

            $findsubjectteacherid = app\modules\academics\models\Subjectteacher::find()->where([ 'subjectteacher_subject_id' => $model->shst_subject_id, 'subjectteacher_employee_id'=>$model->shst_teacher_id])->one();
            if (isset($findsubjectteacherid)){

              $lessonplanInfo = app\modules\academics\models\Lessonplan::find()->where([ 'title' => $findsubjectteacherid->subjectteacher_id])->one();
               if (!is_null($lessonplanInfo))
            {
             $xlessonplanInfo = app\modules\academics\models\LessonplanDetail::find()->where([ 'lessonplan_id' => $lessonplanInfo->id, 'lplan_status'=>0])->all();
             if(count($xlessonplanInfo)>0){

              return round((count($classheld)/count($xlessonplanInfo)*100),2).'%';}
             else{
if($findsubjectteacherid->lessonplan_exempted=='0'){
                    return '<font color="red">-</font>';
                  }
                  if($findsubjectteacherid->lessonplan_exempted=='1'){
                    return '-';
                  }

             }
            }
            else{
              if($model->lessonplan_exempted=='0'){
                    return '<font color="red">-</font>';
                  }
                  if($model->lessonplan_exempted=='1'){
                    return '-';
                  }
            }

            }
            
           
          },

         

              ],
        ],
    ]); ?>
</div>
