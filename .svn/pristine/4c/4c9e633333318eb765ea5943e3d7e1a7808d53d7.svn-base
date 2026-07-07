<?php
$this->breadcrumbs = array(
	'Products'=>array('admin'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create Product', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('product-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Products</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php /*echo CHtml::link('Advanced Search', '#', array('class'=>'search-button')); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search', array(
	'model'=>$model,
)); ?>
</div><!-- search-form --> */?>


<?php echo CHtml::beginForm(array( '' ), 'get'); ?>
<br/>
<?php
	$pageSize = Yii::app()->user->getState( 'pageSize', Yii::app()->params[ 'defaultPageSize' ] );
	$pageSizeDropDown = CHtml::dropDownList(
		'pageSize',
		$pageSize,
		array( 10 => 10, 25 => 25, 50 => 50, 100 => 100 ),
		array(
			'class'    => 'change-pagesize',
			'onchange' => "$.fn.yiiGridView.update('product-grid',{data:{pageSize:$(this).val()}});",
		)
	);
	?>

<div class="page-size-wrap">
	<span>Display by:</span><?php echo $pageSizeDropDown; ?>
</div>	
<br/>
<?php echo CHtml::endForm(); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'product-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$model,
	'columns'=>array(
		'code',
		'name',
		'size',
		'physical_code: Kode Fisik',
		 array(
			'header' => 'Category',
			'name' => 'product_category_id',
			'filter' => CHtml::listData(ProductCategory::model()->findAll(array('order' => 'name')), 'id', 'name'),
			'value' => '$data->productCategory->name',
		),
		array(
			'header' => 'Merk',
			'name' => 'brand_id',
			'filter' => CHtml::listData(Brand::model()->findAll(array('order' => 'name')), 'id', 'name'),
			'value' => 'CHtml::encode(CHtml::value($data, "brand.name"))',
		),
		array(
			'header' => 'Satuan',
			'name' => 'unit_id',
			'filter' => CHtml::listData(Unit::model()->findAll(array('order' => 'name')), 'id', 'name'),
			'value' => '$data->unit->name',
		),	
		
		/*
		'brand_id',
		'is_inactive',
		*/
		array(
			'class'=>'CButtonColumn',
                        'template' => '{view}{update}'
		),
	),
)); ?>
