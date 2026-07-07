<?php


$this->menu = array(
	array('label'=>'Manage Tax Number', 'url'=>array('admin')),
);
?>

<h1>Update Tax Number</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>