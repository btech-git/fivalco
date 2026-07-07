<?php
//$purchase as a PurchaseHeader model

$this->breadcrumbs = array(
    'Sale' => array('/transaction/sale/create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Sale Order View<?php //echo $this->id . '/' . $this->action->id;  ?></h1>
<?php if(Yii::app()->user->hasFlash('confirm')): ?>
	<div class="flash-success">
		<?php echo Yii::app()->user->getFlash('confirm'); ?>
	</div>
<?php endif; ?>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $sale,
    'attributes' => array(
        array(
            'label' => 'Order Penjualan #',
            'value' => $sale->getCodeNumber(SaleHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($sale, 'date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => $sale->customer->company,
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($sale, 'note')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        'product.name: Nama Barang',
        'product.size: Size',
        'product.brand.name: Merk',
        array(
            'header' => 'Quantity',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "quantity")), 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Satuan',
            'value' => 'CHtml::encode(CHtml::value($data, "product.unit.name"))',
        ),
        array(
            'header' => 'Harga',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "unit_price")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "total")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 80%; font-weight: bold">Sub Total:</td>
        <td style="text-align: right; font-weight: bold">
<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($sale, 'subTotal')))); ?>
        </td>
    </tr>

    <tr style="background-color: skyblue">
        <td style="text-align:right; width: 80%">
            Discount 
<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($sale, 'discount')))); ?>%
        </td>
        <td style="text-align: right">
            (<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($sale, 'discountAmount')))); ?>)
        </td>
    </tr>

<?php if ($sale->is_tax): ?>
        <tr style="background-color: skyblue">
            <td style="text-align:right; width: 80%">
                PPN 
				<?php echo CHtml::encode(CHtml::value($sale, 'taxPercentage')); ?>%
            </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($sale, 'calculatedTax')))); ?>
            </td>
        </tr>
    <?php endif; ?>

    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($sale, 'grandTotal')))); ?>
        </td>
    </tr>



</table>

<br />

<br />
<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $sale->id)); ?>
    <?php //echo CHtml::link('Print', array('memo', 'id' => $sale->id), array('target' => '_blank')); ?>
</div>
<br />
<br/>
<?php if ((int)$sale->is_approved === 0): ?>
	<div>
		<?php echo CHtml::beginForm(); ?>
		<?php echo CHtml::submitButton('APPROVE', array('name' => 'Submit','class' => 'btn-approve')); ?>
		<?php echo CHtml::endForm(); ?>
	</div>
<?php endif; ?>
