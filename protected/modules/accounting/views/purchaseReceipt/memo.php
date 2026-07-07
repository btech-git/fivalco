<?php
Yii::app()->clientScript->registerScript('memo', '
        $("#header").addClass("hide");
        $("#mainmenu").addClass("hide");
        $(".breadcrumbs").addClass("hide");
        $("#footer").addClass("hide");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
Yii::app()->clientScript->registerCss('memo', '
       @page {
            size:auto;
            margin: 5px 0px 0px 0px;
        }
        
        div.memonote {
            width: 100%;
            margin: 0 auto;
            font-size: 12px;
        } 

        .hcolumn1 { width: 40% }
        .hcolumn2 { width: 60% }
        
        .hcolumn1header { width: 35% }
        .hcolumn1value { width: 65% }
        .hcolumn2header { width: 25% }
        .hcolumn2value { width: 75% }
        
        .sig1 { width: 25% }
        .sig2 { width: 50% }
        .sig3 { width: 25% }
');
?>

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div style="display: table-caption;">
                    <span style="font-size: 24px;font-weight: bold;">PT. FIVALCO INDONESIA</span>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">&nbsp;</div>
                    <div class="divtablecell info hcolumn1value"></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">TANDA TERIMA PEMBELIAN NO</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($purchaseReceipt->getCodeNumber(PurchaseReceiptHeader::CN_CONSTANT)); ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold"></div>
                    <div class="divtablecell info hcolumn2value">Jakarta, <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseReceipt, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Kepada Yth : </div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($purchaseReceipt, 'supplier.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold"> </div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($purchaseReceipt, 'supplier.address')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>



<br />

<table class="memo">
    <tr id="theader">
        <th  style="font-size:12px; width: 5%">No</th>
        <th  style="font-size:12px; width: 15%">Faktur Pajak #</th>
        <th  style="font-size:12px; width: 15%">Tanggal</th>
        <th  style="font-size:12px; width: 15%">Jumlah Faktur</th>
    </tr>
    <?php $nomor = 1; ?>
    <?php foreach ($purchaseReceipt->purchaseReceiptDetails as $i => $detail): ?>
        <?php if ($detail->is_inactive == 0): ?>
            <tr class="titems">
                <td style="text-align: center"><?php echo $nomor; ?></td> 
                <td style="text-align: left"><?php echo CHtml::encode($detail->purchaseInvoiceHeader->tax_invoice_number); ?></td>
                <td style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($detail, "purchaseInvoiceHeader.date")))); ?></td>
                <td style="text-align: right; font-size:12px; width: 15%"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, "purchaseInvoiceHeader.grandTotalAfterDownpayment"))); ?></td>
            </tr>
            <?php $nomor++; ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <?php for ($j = 5, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>

        </tr>
    <?php endfor; ?>
    <tr>
        <td colspan ="3" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left:1px solid;"> Total</td>
        <td style="border-top: 2px solid; text-align: right;border-right:1px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseReceipt->totalInvoice)); ?></td>

    </tr>
</table>

<div>
    Catatan:
    <?php echo CHtml::encode(CHtml::value($purchaseReceipt, 'note')); ?>
</div>

<br />

<div style="text-transform: capitalize">
    Terbilang:
    <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($purchaseReceipt, 'totalInvoice')))); ?>
    rupiah
</div>

<br />

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div>Penerima,</div>
        </div>
    </div>
</div>