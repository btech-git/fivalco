<?php
$this->breadcrumbs = array(
    'PurchaseReceipt' => array('create'),
    'View',
);
?>
<h1>View Tanda Terima Pembelian</h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $purchaseReceipt,
    'attributes' => array(
        array(
            'label' => 'Tanda Terima #',
            'value' => $purchaseReceipt->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($purchaseReceipt, 'date'))),
        ),
        array(
            'label' => 'Supplier',
            'value' => CHtml::encode(CHtml::value($purchaseReceipt, 'supplier.company')),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($purchaseReceipt, 'note')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchaseReceipt-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
//        array(
//            'name' => 'cn_ordinal',
//            'header' => 'Invoice Pembelian #',
//            'type' => 'raw',
//            'value' => 'CHtml::link($data->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT), array("purchaseInvoice/view", "id" => $data->purchase_invoice_header_id), array("target" => "_blank"))',
//            'htmlOptions' => array('style' => 'width: 200px'),
//        ),
        array(
            'header' => 'Faktur Pajak #',
            'name' => 'tax_invoice_number',
            'value' => '$data->purchaseInvoiceHeader->tax_invoice_number',
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", 
				CHtml::encode(CHtml::value($data, "purchaseInvoiceHeader.date")))'
        ),
        array(
            'header' => 'Total Invoice',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "purchaseInvoiceHeader.grandTotalAfterDownpayment")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'memo: Memo',
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; text-align: right; width: 60%">TOTAL</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseReceipt->totalInvoice)); ?></td>
    </tr>
</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $purchaseReceipt->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $purchaseReceipt->id), array('target' => '_blank')); ?>
</div>