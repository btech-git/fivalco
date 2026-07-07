<h1>Stok Inventory</h1>

<?php echo CHtml::beginForm(array(''), 'get'); ?>

	 <div id="product_div" class="row" style="background-color: #DFDFDF">
		Produk
		<?php echo CHtml::dropDownlist('ProductId', '', CHtml::listData(Product::model()->findAll(array('order' => 'name ASC')), 'id', 'name'), array(
			'empty'=>'-- Pilih Product --',
		)); ?>
	</div>

<?php echo CHtml::endForm(); ?>


<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'product-color-size-grid',
	'dataProvider'=>$dataProvider,
//	'filter' => $productColorSize,
	'columns'=>array(
		array(
			'name' => 'name',
			'header' => 'Produk',
			'filter' => false,//CHtml::dropDownList('ProductId', $productId, CHtml::listData(Product::model()->findAll(array('order' => 'name ASC')), 'id', 'name'), array('empty' => '')),
			'value' => 'CHtml::value($data, "name")',
		),
		array(
			'name' => 'physical_code',
			'header' => 'Physical Code',
			'filter' => false,//CHtml::dropDownList('ColorId', $colorId, CHtml::listData(Color::model()->findAll(array('order' => 'name ASC')), 'id', 'name'), array('empty' => '')),
			'value' => 'CHtml::value($data, "physical_code")',
		),
                array(
			'name' => 'brand',
			'header' => 'Merk',
			'filter' => false,//CHtml::listData(Size::model()->findAll(array('order' => 'name ASC')), 'id', 'name'),
			'value' => 'CHtml::value($data, "brand.name")',
		),
		array(
			'name' => 'unit',
			'header' => 'Satuan',
			'filter' => false,//CHtml::listData(Size::model()->findAll(array('order' => 'name ASC')), 'id', 'name'),
			'value' => 'CHtml::value($data, "unit.name")',
		),
          
		array(
			'header'=>'Physical Stock',
                        'type' => 'raw',
			'value'=> '( $data->inventoryStock < 0) ? 
                                     CHtml::link(CHtml::encode(CHtml::value($data, "inventoryStock")), "#", array("style" => "text-decoration:none; color:red;"))
                                   : CHtml::encode(CHtml::value($data, "inventoryStock"))',
                       
		),
//		array(
//
//			'header'=>'Available',
//                        'type' => 'raw',
//			'value'=> '( $data->inventoryStockOnHand < 0) ? 
//                                     CHtml::link(CHtml::encode(CHtml::value($data, "inventoryStockOnHand")), "#", array("style" => "text-decoration:none; color:red;"))
//                                    :CHtml::encode(CHtml::value($data, "inventoryStockOnHand"))',
//		),
	),
)); ?>
