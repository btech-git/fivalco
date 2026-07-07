<?php
$this->pageTitle = Yii::app()->name . ' - Report';
$this->breadcrumbs = array(
    'Fivalco',
);
?>

<h1>Modul Report</h1>

<div class="form">
    <?php
    if (
            Yii::app()->user->checkAccess('purchaseInvoiceReport') ||
            Yii::app()->user->checkAccess('purchasePaymentReport') ||
            Yii::app()->user->checkAccess('purchaseReceiptReport')
    ):
        ?>
        <fieldset>
            <legend>Pembelian</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('purchaseInvoiceReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Faktur Pembelian (Summary)', array('/report/purchaseInvoiceSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Faktur Pembelian (Detail)', array('/report/purchaseInvoice/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Faktur Pembelian By Supplier', array('/report/purchaseInvoiceBySupplier/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Faktur Pembelian By Item', array('/report/purchaseInvoiceByItem/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('purchaseReceiptReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Tanda Terima Pembelian (Summary)', array('/report/purchaseReceiptSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Tanda Terima Pembelian (Detail)', array('/report/purchaseReceipt/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('purchasePaymentReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pembayaran Pembelian (Summary)', array('/report/purchasePaymentSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Pembayaran Pembelian (Detail)', array('/report/purchasePayment/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('accounting')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Hutang Pembelian (Summary)', array('/report/debtPurchaseSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Hutang Pembelian (Detail)', array('/report/debtPurchase/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Hutang Pembelian per Tanggal', array('/report/debtPurchaseByDate/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php
    if (
            Yii::app()->user->checkAccess('saleInvoiceReport') ||
            Yii::app()->user->checkAccess('salePaymentReport') ||
            Yii::app()->user->checkAccess('saleReceiptReport')
    ):
        ?>
        <fieldset>
            <legend>Penjualan</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('saleInvoiceReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Faktur Penjualan (Summary)', array('/report/saleInvoiceSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Faktur Penjualan (Detail)', array('/report/saleInvoice/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Faktur Penjualan By Customer', array('/report/saleInvoiceByCustomer/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Faktur Penjualan By Item', array('/report/saleInvoiceByItem/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('saleReceiptReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Tanda Terima Penjualan (Summary)', array('/report/saleReceiptSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Tanda Terima Penjualan (Detail)', array('/report/saleReceipt/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('salePaymentReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pembayaran Penjualan (Summary)', array('/report/salePaymentSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Pembayaran Penjualan (Detail)', array('/report/salePayment/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('accounting')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Piutang Penjualan (Summary)', array('/report/creditSaleSummary/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Piutang Penjualan (Detail)', array('/report/creditSale/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Piutang Penjualan per Tanggal', array('/report/creditSaleByDate/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php
    if (Yii::app()->user->checkAccess('stockCheckReport')):
        ?>
        <fieldset>
            <legend>Gudang</legend>
            <ul id="accounting-ul" style="display: table-cell">
                <li><?php echo CHtml::link('Stock Check By Item', array('/report/stockCheck/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Stock Check', array('/report/stockCheckOnly/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Stock Check By Date', array('/report/stockCheckByDate/summary')); ?><br/><br/></li>
                <li><?php echo CHtml::link('Stock Below Minimum', array('/report/stockCheckMinimum/summary')); ?><br/><br/></li>
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php
    if (Yii::app()->user->checkAccess('depositReport') ||
            Yii::app()->user->checkAccess('expenseReport') ||
            Yii::app()->user->checkAccess('journalVoucherReport')
    ):
        ?>
        <fieldset>
            <legend>Keuangan</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('expenseReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pengeluaran Kas / Bank', array('/report/expense/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('depositReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Penerimaan Kas / Bank', array('/report/deposit/summary')); ?></li>
                    <br class="clear" />
                    <hr />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('journalVoucherReport')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Jurnal Umum', array('/report/journalVoucher/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('accounting')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Buku Kas / Bank', array('/report/bankBook/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Balance Sheet', array('/report/balanceSheet/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Laba / Rugi', array('/report/profitLoss/summary')); ?></li>
                    <br class="clear" />
                    <li style="width: 50%"><?php echo CHtml::link('Buku Besar', array('/report/generalLedger/summary')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>

</div>
