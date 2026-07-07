<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 25% }
	.width1-2 { width: 25% }
	.width1-3 { width: 30% }
	.width1-4 { width: 20% }

	.width2-1 { width: 25% }
	.width2-2 { width: 10% }
	.width2-3 { width: 10% }
	.width2-4 { width: 15% }
        .width2-6 { width: 15% }
        .width2-8 { width: 15% }
        .width2-7 { width: 10% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Faktur Penjualan (Detail)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-2" style="text-align: left">Tanggal Faktur</th>
        <th class="width1-1" style="text-align: left">Faktur #</th>
        <th class="width1-3" style="text-align: left">Customer</th>
        <th class="width1-4" style="text-align: left">PO #</th>

    </tr>	
    <tr id="header2">
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Nama Barang</th>
                    <th class="width2-8" style="text-align: left">Merk</th>
                    <th class="width2-2" style="text-align: right">Jumlah</th>
                    <th class="width2-3" style="text-align: right">Satuan </th>
                    <th class="width2-6" style="text-align: right">Harga Satuan </th>
                    <th class="width2-7" style="text-align: right">Diskon (%)</th>
                    <th class="width2-4" style="text-align: right">Total</th>

                </tr>
            </table>
        </td>
    </tr>
    <?php $grandTotal = 0.00;
    $grandTotalQuantity = 0; ?>
    <?php foreach ($saleInvoiceSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT)); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'reference')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="4">
                <table>  
                    <?php $subTotalQuantity = 0; ?>
                    <?php foreach ($header->saleInvoiceDetails as $detail): ?>
                      <?php if($detail->is_inactive == 0): ?>
                        <tr>
                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?></td>
                            <td class="width2-8"><?php echo CHtml::encode(CHtml::value($detail, 'product.brand.name')); ?></td>
                            <td class="width2-2" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?></td>
                            <td class="width2-6" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'unit_price'))); ?></td>
                            <td class="width2-7" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'discount'))); ?></td>
                            <td class="width2-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total'))); ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td class="width2-1" style="text-align: left"></td>
                        <td class="width2-8"></td>
                        <td class="width2-2" style="text-align: right"></td>
                        <td class="width2-3" style="text-align: right"></td>
                        <td class="width2-6" style="text-align: right"></td>
                        <td class="width2-7" style="text-align: right;font-weight: bold;">Sub Total</td>
                        <td class="width2-4" style="text-align: right; border-top:1px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'subTotal'))); ?></td>
                    </tr>
                    <?php if ($header->discount_value > 0): ?>
                        <tr>
                            <td class="width2-1" style="text-align: left"></td>
                            <td class="width2-8"></td>
                            <td class="width2-2" style="text-align: right"></td>
                            <td class="width2-3" style="text-align: right"></td>
                            <td class="width2-6" style="text-align: right"></td>
                            <td class="width2-7" style="text-align: right;font-weight: bold;">Diskon <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($header, 'discount_percentage')))); ?>%</td>
                            <td class="width2-4" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'discount_value'))); ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php if ($header->shipping_fee > 0): ?>
                        <tr>
                            <td class="width2-1" style="text-align: left"></td>
                            <td class="width2-8"></td>
                            <td class="width2-2" style="text-align: right"></td>
                            <td class="width2-3" style="text-align: right"></td>
                            <td class="width2-6" style="text-align: right"></td>
                            <td class="width2-7" style="text-align: right;font-weight: bold;">Shipping Fee</td>
                            <td class="width2-4" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'shipping_fee'))); ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php if ($header->is_tax): ?>
                        <tr>
                            <td class="width2-1" style="text-align: left"></td>
                            <td class="width2-8"></td>
                            <td class="width2-2" style="text-align: right"></td>
                            <td class="width2-3" style="text-align: right"></td>
                            <td class="width2-6" style="text-align: right"></td>
                            <td class="width2-7" style="text-align: right;font-weight: bold;">PPN 10%</td>
                            <td class="width2-4" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'calculatedTax'))); ?></td>
                        </tr>

                    <?php endif; ?>

                    <tr>
                        <td class="width2-1" style="text-align: left"></td>
                        <td class="width2-8"></td>
                        <td class="width2-2" style="text-align: right"></td>
                        <td class="width2-3" style="text-align: right"></td>
                        <td class="width2-6" style="text-align: right"></td>
                        <td class="width2-7" style="text-align: right;font-weight: bold;">Grand Total</td>
                        <td class="width2-4" style="text-align: right;border-top:1px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'grandTotal'))); ?></td>
                    </tr>
                    <?php if ($header->downpayment_value > 0): ?>
                        <tr>
                            <td class="width2-1" style="text-align: left"></td>
                            <td class="width2-8"></td>
                            <td class="width2-2" style="text-align: right"></td>
                            <td class="width2-3" style="text-align: right"></td>
                            <td class="width2-6" style="text-align: right"></td>
                            <td class="width2-7" style="text-align: right;font-weight: bold;">Uang Muka <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($header, 'downpayment_percentage')))); ?>%</td>
                            <td class="width2-4" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'downpayment_value'))); ?></td>
                        </tr>
                    <?php endif; ?>
                </table>
            </td>
        </tr>
        <?php $grandTotal += $header->grandTotal; ?>
    <?php endforeach; ?>

    <tr>
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">&nbsp;</th>
                    <th class="width2-8" style="text-align: left">&nbsp;</th>
                    <th class="width2-2" style="text-align: right">&nbsp;</th>
                    <th class="width2-3" style="text-align: right"> &nbsp;</th>
                    <th class="width2-6" style="text-align: right; font-weight: bold;">TOTAL</th>
                    <th class="width2-4" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></th>

                </tr>
            </table>
        </td>
    </tr>








</table>