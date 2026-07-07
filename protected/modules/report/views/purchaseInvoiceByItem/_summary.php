<?php
Yii::app()->clientScript->registerCss('_report', '
	@page {
            size:auto;
            margin: 5px 0px 0px 0px;
        }
            
        .width1-1 { width: 40% }
	.width1-2 { width: 30% }
	.width1-3 { width: 30% }

	.width2-1 { width: 10% }
	.width2-2 { width: 10% }
	.width2-4 { width: 35% }
	.width2-5 { width: 10% }
	.width2-6 { width: 10% }
	.width2-7 { width: 10% }
	.width2-8 { width: 15% }
	
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Faktur Pembelian By Item</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>


<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">Nama Barang</th>
        <th class="width1-2" style="text-align: left">Ukuran</th>
        <th class="width1-3" style="text-align: left">Satuan</th>

    </tr>
    <tr id="header2">
        <td colspan="3">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Tanggal</th>
                    <th class="width2-2" style="text-align: left">Faktur Supplier#</th>
                    <th class="width2-4" style="text-align: left">Supplier</th>
                    <th class="width2-5" style="text-align: right">Qty</th>
                    <th class="width2-6" style="text-align: right">Unit Price</th>
                    <th class="width2-7" style="text-align: right">Diskon (%)</th>
                    <th class="width2-8" style="text-align: right">Total</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php $grandTotalAmount = 0.00;
    $grandTotalQuantity = 0.00; ?>
    <?php foreach ($purchaseInvoiceByItemSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(CHtml::value($header, 'name')); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(CHtml::value($header, 'size')); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'unit.name')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="3">
                <table>
                    <?php $totalQuantity = 0;
                    $totalInvoice = 0; ?>
                    <?php foreach ($header->purchaseInvoiceDetails as $purchaseInvoiceDetail): ?>
                        <?php if ($purchaseInvoiceDetail->is_inactive == 0): ?>
                            <?php if (CHtml::value($purchaseInvoiceDetail, 'purchaseInvoiceHeader.date') >= $startDate && CHtml::value($purchaseInvoiceDetail, 'purchaseInvoiceHeader.date') <= $endDate): ?>
                                <tr>
                                    <td class="width2-1" style="text-align: left">
                                        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', CHtml::value($purchaseInvoiceDetail, 'purchaseInvoiceHeader.date'))); ?>
                                    </td>
                                    <td class="width2-2">
                                        <?php echo CHtml::encode(CHtml::value($purchaseInvoiceDetail, 'purchaseInvoiceHeader.supplier_invoice')); ?>
                                    </td>
                                    <td class="width2-4">
                                        <?php echo CHtml::encode(CHtml::value($purchaseInvoiceDetail, 'purchaseInvoiceHeader.supplier.company')); ?>
                                    </td>
                                    <td class="width2-5" style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($purchaseInvoiceDetail, 'quantity'))); ?>
                                    </td>

                                    <td class="width2-6" style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($purchaseInvoiceDetail, 'unit_price'))); ?>
                                    </td>

                                    <td class="width2-7" style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceDetail, 'discount'))); ?>
                                    </td>
                                    <td class="width2-8" style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceDetail, 'total'))); ?>
                                    </td>
                                </tr>
                                <?php $totalQuantity += CHtml::value($purchaseInvoiceDetail, 'quantity'); ?>
                                <?php $totalInvoice += CHtml::value($purchaseInvoiceDetail, 'total'); ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td class="" style="font-weight: bold; text-align: right;" colspan="3">Total Quantity</td>
                        <td class="" style="font-weight: bold; text-align: right; border-top: thin solid #222;">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalQuantity)); ?>
                        </td>
                        <td class="" style="font-weight: bold; text-align: right; border-top: thin solid #222;" colspan="2">Total</td>
                        <td class="" style="font-weight: bold; text-align: right; border-top: thin solid #222;">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalInvoice)); ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php $grandTotalAmount += $totalInvoice;
        $grandTotalQuantity += $totalQuantity; ?>
    <?php endforeach; ?>

    <tr id="header2">
        <td colspan="3" style="border-bottom: 0px solid;">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left"></th>
                    <th class="width2-2" style="text-align: left"> </th>
                    <th class="width2-4" style="text-align: right">TOTAL</th>
                    <th class="width2-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalQuantity)); ?></th>
                    <th class="width2-6" style="text-align: right"> </th>
                    <th class="width2-7" style="text-align: right"> </th>
                    <th class="width2-8" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $grandTotalAmount)); ?></th>
                </tr>
            </table>
        </td>
    </tr>        

</table>