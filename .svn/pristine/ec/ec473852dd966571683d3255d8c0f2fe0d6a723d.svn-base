<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 25% }
	.width1-2 { width: 25% }
	.width1-3 { width: 50% }
	
	.width2-1 { width: 15% }
	.width2-2 { width: 15% }
	.width2-3 { width: 45% }
	.width2-4 { width: 10% }
        .width2-8 { width: 15% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Tanda Terima Pembelian (Detail)</div>
   <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-2" style="text-align: left">Tanggal</th>
        <th class="width1-1" style="text-align: left">Pembayaran #</th>
        <th class="width1-3" style="text-align: left">Supplier</th>

    </tr>	
    <tr id="header2">
        <td colspan="3">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Nomor Faktur</th>
                    <th class="width2-8" style="text-align: left">Tanggal Faktur</th>
                    <th class="width2-2" style="text-align: right">Jumlah</th>
                    <th class="width2-4" style="text-align: right"></th>
                </tr>
            </table>
        </td>
    </tr>
    <?php $grandTotal = 0.00;
    $grandTotalQuantity = 0; ?>
    <?php foreach ($purchaseReceiptSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT)); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'supplier.company')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="3">
                <table>  
                    <?php $subTotalQuantity = 0; ?>
                    <?php foreach ($header->purchaseReceiptDetails as $detail): ?>
                        <?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1" style="text-align: left"><?php echo CHtml::encode($detail->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
                                <td class="width2-8"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($detail->purchaseInvoiceHeader->date))); ?></td>
                                <td class="width2-2" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'grandTotalAfterDownpayment'))); ?></td>
                                <td class="width2-4" style="text-align: right"></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <tr>
                        <td class="width2-1" style="text-align: left"></td>
                        <td class="width2-8" style="text-align: right;font-weight: bold;">Sub Total</td>
                        <td class="width2-2" style="text-align: right;border-top: 1px solid; font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'totalInvoice'))); ?></td>
                        <td class="width2-4" style="text-align: right"></td>

                    </tr>    

                </table>
            </td>
        </tr>
        <?php $grandTotal += $header->totalInvoice; ?>
    <?php endforeach; ?>

    <tr>
        <td colspan="3">
            <table>
                <tr>
                    <td class="width2-1" style="text-align: left"></td>
                    <td class="width2-8" style="text-align: right;font-weight: bold;">Total</td>
                    <td class="width2-2" style="text-align: right; font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></td>
                    <td class="width2-4" style="text-align: right"></td>

                </tr>    

            </table>
        </td>
    </tr>








</table>