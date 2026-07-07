<?php
$this->breadcrumbs = array(
    'SaleReceipt' => array('create'),
    'View',
);
?>
<h1>View Tanda Terima Penjualan</h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleReceipt,
    'attributes' => array(
        array(
            'label' => 'Tanda Terima #',
            'value' => $saleReceipt->getCodeNumber(SaleReceiptHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($saleReceipt, 'date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => CHtml::encode(CHtml::value($saleReceipt, 'customer.company')),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($saleReceipt, 'note')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchaseReceipt-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Invoice Penjualan #',
            'type' => 'raw',
            'value' => 'CHtml::link($data->saleInvoiceHeader->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT), array("saleInvoice/view", "id" => $data->sale_invoice_header_id), array("target" => "_blank"))',
            'htmlOptions' => array('style' => 'width: 200px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", 
				CHtml::encode(CHtml::value($data, "saleInvoiceHeader.date")))'
        ),
        array(
            'header' => 'Total Invoice',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "saleInvoiceHeader.grandTotalAfterDownpayment")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
//        'memo: Memo',
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; text-align: right; width: 60%">TOTAL</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleReceipt->totalInvoice)); ?></td>
    </tr>
</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $saleReceipt->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $saleReceipt->id), array('target' => '_blank')); ?>
</div>