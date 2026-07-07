<?php
$this->breadcrumbs = array(
    'Suppliers' => array('admin'),
    'Manage',
);

$this->menu = array(
//	array('label'=>'List Supplier', 'url'=>array('index')),
    array('label' => 'Create Supplier', 'url' => array('create')),
);

//Yii::app()->clientScript->registerScript('search', "
//$('.search-button').click(function(){
//	$('.search-form').toggle();
//	return false;
//});
//$('.search-form form').submit(function(){
//	$.fn.yiiGridView.update('supplier-grid', {
//		data: $(this).serialize()
//	});
//	return false;
//});
//");
?>

<h1>Manage Suppliers</h1>

<p>
    You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
    or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<center>
    <?php echo CHtml::beginForm(array(''), 'get'); ?>
    <?php
    $pageSize = Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']);
    $pageSizeDropDown = CHtml::dropDownList(
                    'pageSize', $pageSize, array(10 => 10, 25 => 25, 50 => 50, 100 => 100), array(
                'class' => 'change-pagesize',
                'onchange' => "$.fn.yiiGridView.update('supplier-grid',{data:{pageSize:$(this).val()}});",
                    )
    );
    ?>

    <div class="page-size-wrap">
        <span>Display by:</span><?php echo $pageSizeDropDown; ?>
    </div>
</center>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'supplier-grid',
    'ajaxUpdate' => false,
    'dataProvider' => $dataProvider,
    'filter' => $model,
    'selectableRows' => 1,
    'selectionChanged' => 'function(id){ location.href = "' . $this->createUrl('view') . '/id/"+$.fn.yiiGridView.getSelection(id);}',
    'columns' => array(
        array(
            'header' => 'Code',
            'filter' => CHtml::textField('CodeSupplier', $codeSupplier),
            'value' => 'CHtml::encode(CHtml::value($data, "codeSupplier"))',
        ),
        'company',
        'address',
        'phone',
        'fax',
        'email',
        'tax_number',
        /*
          'note',
          'is_inactive',
         */
        array(
			'class'=>'CButtonColumn',
                        'template' => '{view}{update}'
		),
    ),
));
?>

<?php echo CHtml::endForm(); ?>