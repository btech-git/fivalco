<?php
$this->breadcrumbs = array(
    'Sale Invoice' => array('/accounting/saleInvoice/create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php if (Yii::app()->user->hasFlash('confirm')): ?>
    <div class="flash-success">
        <?php echo Yii::app()->user->getFlash('confirm'); ?>
    </div>
<?php endif; ?>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleInvoice,
    'attributes' => array(
        array(
            'label' => 'Faktur #',
            'value' => $saleInvoice->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $saleInvoice->date),
        ),
        array(
            'label' => 'Customer',
            'value' => $saleInvoice->customer->company,
        ),
        
        array(
            'label' => 'PO #',
            'value' => $saleInvoice->reference,
        ),
        array(
            'label' => 'Catatan',
            'value' => $saleInvoice->note,
        ),
        array(
            'label' => 'Invoice Printed',
            'value' => ($saleInvoice->is_invoice_printed == 0) ? "No" : "Yes",
        ),
        array(
            'label' => 'Delivery Invoice Printed',
            'value' => ($saleInvoice->is_delivery_printed == 0) ? "No" : "Yes",
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
		'product.code',
        'product_name: Nama Barang',
		'product.size: Ukuran',
        'product.brand.name: Merk',
        array(
            'header' => 'Jumlah',
            'value' => 'number_format($data->quantity, 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'product.unit.name: Satuan',
        array(
            'header' => 'Harga Satuan',
            'value' => 'number_format($data->unit_price, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
         array(
            'header' => 'Diskon (%)',
            'value' => 'number_format($data->discount, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format($data->total, 2)',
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
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'subTotal')))); ?>
        </td>
    </tr>
    
<!--    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">Diskon  <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'discount_percentage')))); ?>%</td>
        <td style="text-align: right; font-weight: bold">
            <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'discount_value')))); ?>
        </td>
    </tr>-->

     <tr style="background-color: skyblue">
        <td style="text-align: right; width: 80%; font-weight: bold">Shipping Fee:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'shipping_fee')))); ?>
        </td>
    </tr>
    
    <?php if($saleInvoice->is_tax): ?>
     <tr style="background-color: skyblue">
        <td style="text-align: right; width: 80%; font-weight: bold">PPN 10%</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'calculatedTax')))); ?>
        </td>
    </tr>
    <?php endif; ?>

    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'grandTotal')))); ?>
        </td>
    </tr>
    
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">Uang Muka  <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'downpayment_percentage')))); ?>%</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleInvoice, 'downpayment_value')))); ?>
        </td>
    </tr>



</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $saleInvoice->id)); ?>
    
    <?php if ((int)$saleInvoice->is_approved === 1): ?>
    
    <?php echo CHtml::link('Print', array('memo', 'id' => $saleInvoice->id), array('target' => '_blank')); ?>
    <?php echo CHtml::link('Print Delivery', array('memoDelivery', 'id' => $saleInvoice->id), array('target' => '_blank')); ?>

    <?php endif; ?>
</div>
<br/>
<?php if ((int)$saleInvoice->is_approved === 0 && ($saleInvoice->admin_id !== Yii::app()->user->id || Yii::app()->user->checkAccess('administrator'))): ?>
	<div>
		<?php echo CHtml::beginForm(); ?>
		<?php echo CHtml::submitButton('APPROVE', array('name' => 'Submit', 'class' => 'btn-approve')); ?>
		<?php echo CHtml::endForm(); ?>
	</div>
<?php endif; ?>