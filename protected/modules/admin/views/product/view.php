<?php
$this->breadcrumbs = array(
	'Products'=>array('admin'),
	$model->name,
);

$this->menu = array(
	array('label'=>'Create Product', 'url'=>array('create')),
	array('label'=>'Update Product', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Product', 'url'=>array('admin')),
);
?>

<h1>View Product #<?php echo $model->code; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		array(
			'label' => 'Category',
			'value' => $model->productCategory->name,
		),
		'code',
		'name',
		'size',
		array(
			'label' => 'Merk',
			'value' => ($model->brand_id === null) ? 'N/A' : $model->brand->name,
		),
		'physical_code',
		'minimum_stock',
		array(
			'label' => 'Satuan',
			'value' => $model->unit->name,
		),
		'is_inactive',
	),
)); ?>
