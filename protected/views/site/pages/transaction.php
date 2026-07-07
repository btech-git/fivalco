<?php
$this->pageTitle = Yii::app()->name . ' - Transaction';
$this->breadcrumbs = array(
    'Fivalco',
);
?>

<!--<h1>Modul Transaksi</h1>-->

<!--<div class="form">
<?php
//    if (Yii::app()->user->checkAccess('purchaseCreate') ||
//            Yii::app()->user->checkAccess('purchaseReturnCreate')):
?>
        <fieldset>
            <legend>Pembelian</legend>
            <ul style="display: table-cell; width: 800px">
<?php //if (Yii::app()->user->checkAccess('purchaseEdit')): ?>
                    <li style="width: 50%"><?php //echo CHtml::link('Order Pembelian', array('/transaction/purchase/create'));     ?></li>
                    <br class="clear" />
<?php //endif; ?>
<?php //if (Yii::app()->user->checkAccess('purchaseReturnEdit')): ?>
                    <li style="width: 50%"><?php //echo CHtml::link('Retur Pembelian', array('/transaction/purchaseReturn/purchaseOrderList'));     ?></li>
                    <br class="clear" />
<?php //endif; ?>
            </ul>
        </fieldset>
<?php //endif; ?>

<?php
//    if (Yii::app()->user->checkAccess('saleCreate') ||
//            Yii::app()->user->checkAccess('saleReturnCreate')):
?>
        <fieldset>
            <legend>Penjualan</legend>
            <ul style="display: table-cell; width: 800px">
<?php //if (Yii::app()->user->checkAccess('saleEdit')): ?>
                <li style="width: 50%"><?php //echo CHtml::link('Order Penjualan', array('/transaction/sale/create'));     ?></li>
                <br class="clear" />
<?php //endif; ?>
<?php //if (Yii::app()->user->checkAccess('saleReturnEdit')): ?>
                <li style="width: 50%"><?php //echo CHtml::link('Retur Penjualan', array('/transaction/saleReturn/saleOrderList'));     ?></li>
                <br class="clear" />
<?php //endif; ?>
            </ul>
        </fieldset>
<?php //endif; ?>
<?php
//    if (Yii::app()->user->checkAccess('stockCheckCreate')):
?>
        <fieldset>
            <legend>Stock</legend>
            <ul style="display: table-cell; width: 800px">
                <li style="width: 50%"><?php //echo CHtml::link('Cek Stok', array('/transaction/stock/check'));     ?></li>
                <br class="clear" />
            </ul>
        </fieldset>
<?php //endif; ?>
</div>-->

<h1>Modul Management</h1>

<div class="form">

    <?php
    if (Yii::app()->user->checkAccess('purchaseEdit') ||
            Yii::app()->user->checkAccess('purchaseReturnEdit')):
        ?>
        <fieldset>
            <legend>Pembelian</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('purchaseEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Order Pembelian', array('/transaction/purchase/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('purchaseReturnEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Retur Pembelian', array('/transaction/purchaseReturn/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>


    <?php
    if (Yii::app()->user->checkAccess('saleEdit') ||
            Yii::app()->user->checkAccess('saleReturnEdit')):
        ?>
        <fieldset>
            <legend>Penjualan</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('saleEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Order Penjualan', array('/transaction/sale/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('saleReturnEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Retur Penjualan', array('/transaction/saleReturn/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>

    <?php
    if (Yii::app()->user->checkAccess('purchaseInvoiceEdit') ||
            Yii::app()->user->checkAccess('purchasePaymentEdit') ||
            Yii::app()->user->checkAccess('purchaseReceiptEdit') ||
            Yii::app()->user->checkAccess('saleInvoiceEdit') ||
            Yii::app()->user->checkAccess('salePaymentEdit') ||
            Yii::app()->user->checkAccess('saleReceiptEdit')
    ):
        ?>
        <fieldset>
            <legend>Accounting</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('purchaseInvoiceEdit')): ?>
                    <li class="left" style="width: 50%"><?php echo CHtml::link('Faktur Pembelian', array('/accounting/purchaseInvoice/admin')); ?></li>
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('saleInvoiceEdit')): ?>
                    <li class="right" style="width: 50%"><?php echo CHtml::link('Faktur Penjualan', array('/accounting/saleInvoice/admin')); ?></li>
                <?php endif; ?>
                <br class="clear" /><br class="clear" />
                <?php if (Yii::app()->user->checkAccess('purchaseReceiptEdit')): ?>
                    <li class="left" style="width: 50%"><?php echo CHtml::link('Tanda Terima Pembelian', array('/accounting/purchaseReceipt/admin')); ?></li>
                <?php endif; ?>                
                <?php if (Yii::app()->user->checkAccess('saleReceiptEdit')): ?>
                    <li class="right" style="width: 50%"><?php echo CHtml::link('Tanda Terima Penjualan', array('/accounting/saleReceipt/admin')); ?></li>
                <?php endif; ?>
                <br class="clear" /><br class="clear" />
                <?php if (Yii::app()->user->checkAccess('purchasePaymentEdit')): ?>
                    <li class="left" style="width: 50%"><?php echo CHtml::link('Pembayaran Pembelian', array('/accounting/purchasePayment/admin')); ?></li>
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('salePaymentEdit')): ?>
                    <li class="right" style="width: 50%"><?php echo CHtml::link('Pembayaran Penjualan', array('/accounting/salePayment/admin')); ?></li>
                <?php endif; ?>
                <br class="clear" /><br class="clear" />
            </ul>
        </fieldset>
    <?php endif; ?>
    <?php
    if (Yii::app()->user->checkAccess('depositEdit') ||
            Yii::app()->user->checkAccess('expenseEdit')
    ):
        ?>
        <fieldset>
            <legend>Kas / Bank</legend>
            <ul style="display: table-cell; width: 800px">
                <?php if (Yii::app()->user->checkAccess('expenseEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Pengeluaran Kas / Bank', array('/accounting/expense/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
                <?php if (Yii::app()->user->checkAccess('depositEdit')): ?>
                    <li style="width: 50%"><?php echo CHtml::link('Penerimaan Kas / Bank', array('/accounting/deposit/admin')); ?></li>
                    <br class="clear" />
                <?php endif; ?>
            </ul>
        </fieldset>
    <?php endif; ?>

</div>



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
                <li style="width: 50%"><?php echo CHtml::link('Faktur Pembelian (Summary)', array('/report/purchaseInvoiceSummary/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Faktur Pembelian (Detail)', array('/report/purchaseInvoice/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Faktur Pembelian By Supplier', array('/report/purchaseInvoiceBySupplier/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Faktur Pembelian By Item', array('/report/purchaseInvoiceByItem/summary')); ?></li>
                <br class="clear" />
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Tanda Terima Pembelian (Summary)', array('/report/purchaseReceiptSummary/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Tanda Terima Pembelian (Detail)', array('/report/purchaseReceipt/summary')); ?></li>
                <br class="clear" />
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Pembayaran Pembelian (Summary)', array('/report/purchasePaymentSummary/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Pembayaran Pembelian (Detail)', array('/report/purchasePayment/summary')); ?></li>
                <br class="clear" />
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Hutang Pembelian (Summary)', array('/report/debtPurchaseSummary/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Hutang Pembelian (Detail)', array('/report/debtPurchase/summary')); ?></li>
                <br class="clear" />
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
                <li style="width: 50%"><?php echo CHtml::link('Faktur Penjualan (Summary)', array('/report/saleInvoiceSummary/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Faktur Penjualan (Detail)', array('/report/saleInvoice/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Faktur Penjualan By Customer', array('/report/saleInvoiceByCustomer/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Faktur Penjualan By Item', array('/report/saleInvoiceByItem/summary')); ?></li>
                <br class="clear" />
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Tanda Terima Penjualan (Summary)', array('/report/saleReceiptSummary/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Tanda Terima Penjualan (Detail)', array('/report/saleReceipt/summary')); ?></li>
                <br class="clear" />
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Pembayaran Penjualan (Summary)', array('/report/salePaymentSummary/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Pembayaran Penjualan (Detail)', array('/report/salePayment/summary')); ?></li>
                <br class="clear" />
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Piutang Penjualan (Summary)', array('/report/creditSaleSummary/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Piutang Penjualan (Detail)', array('/report/creditSale/summary')); ?></li>
                <br class="clear" />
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
                <li style="width: 50%"><?php echo CHtml::link('Pengeluaran Kas / Bank', array('/report/expense/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Penerimaan Kas / Bank', array('/report/deposit/summary')); ?></li>
                <br class="clear" />
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Jurnal Umum', array('/report/journalVoucher/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Buku Kas / Bank', array('/report/bankBook/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Balance Sheet', array('/report/balanceSheet/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Laba / Rugi', array('/report/profitLoss/summary')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Buku Besar', array('/report/generalLedger/summary')); ?></li>
                <br class="clear" />
            </ul>
        </fieldset>
    <?php endif; ?>

</div>

<?php
if (Yii::app()->user->checkAccess('administrator')):
    ?>
    <h1>Modul User Role</h1>
    <div class="form">
        <fieldset>
            <ul style="display: table-cell; width: 800px">
                <li style="width: 50%"><?php echo CHtml::link('User Role', array('/admin/admin/admin')); ?></li>
                <br class="clear" />
            </ul>
        </fieldset>
    </div>
<?php endif; ?>