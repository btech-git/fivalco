<?php
$this->breadcrumbs = array(
    'Purchase Invoice' => array('/accounting/purchaseInvoice/create'),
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
    'data' => $purchaseInvoice,
    'attributes' => array(
        array(
            'label' => 'Faktur Pembelian #',
            'value' => $purchaseInvoice->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $purchaseInvoice->date),
        ),
        array(
            'label' => 'Supplier',
            'value' => $purchaseInvoice->supplier->company,
        ),
        array(
            'label' => 'Tax Number',
            'value' => $purchaseInvoice->tax_invoice_number,
        ),
		array(
            'label' => 'Supplier Invoice Number',
            'value' => $purchaseInvoice->supplier_invoice,
        ),
        array(
            'label' => 'Catatan',
            'value' => $purchaseInvoice->note,
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'product.name: Nama Barang',
        'product.size: Size',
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
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'subTotal')))); ?>
        </td>
    </tr>

    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">Diskon  <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($purchaseInvoice, 'discount_percentage')))); ?>%</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'discount_value')))); ?>
        </td>
    </tr>

    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 80%; font-weight: bold">Shipping Fee:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'shipping_fee')))); ?>
        </td>
    </tr>
    <?php if ($purchaseInvoice->is_tax): ?>
        <tr style="background-color: skyblue">
            <td style="text-align: right; width: 80%; font-weight: bold">PPN 10%</td>
            <td style="text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'calculatedTax')))); ?>
            </td>
        </tr>
    <?php endif; ?>

    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'grandTotal')))); ?>
        </td>
    </tr>

    <tr style="background-color: skyblue">
        <td style="font-weight: bold; width: 80%; text-align:right">Uang Muka  <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'downpayment_percentage')))); ?>%</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseInvoice, 'downpayment_value')))); ?>
        </td>
    </tr>



</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $purchaseInvoice->id)); ?>

    <?php if ((int) $purchaseInvoice->is_approved === 1): ?>
        <?php echo CHtml::link('Print', array('memo', 'id' => $purchaseInvoice->id), array('target' => '_blank')); ?>
    <?php endif; ?>


</div>
<br/>

<?php if ((int)$purchaseInvoice->is_approved === 0 && ($purchaseInvoice->admin_id !== Yii::app()->user->id || Yii::app()->user->checkAccess('administrator'))): ?>
    <div>
        <?php echo CHtml::beginForm(); ?>
        <?php echo CHtml::submitButton('APPROVE', array('name' => 'Submit', 'class' => 'btn-approve')); ?>
        <?php echo CHtml::endForm(); ?>
    </div>
<?php endif; ?>