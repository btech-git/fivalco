<?php
$this->breadcrumbs = array(
	'Tax Number'=>array('admin'),
);

$this->menu = array(
	array('label'=>'Update Tax Number', 'url'=>array('update')),
	array('label'=>'Manage Tax Number', 'url'=>array('admin')),
);
?>

<h1>View TaxNumber #</h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'taxNumberStart',
//                'taxNumberEnd',
	),
)); ?>
