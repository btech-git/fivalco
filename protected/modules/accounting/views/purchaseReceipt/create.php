<?php
$this->breadcrumbs = array(
    'Purchase Receipt' => array('admin'),
    'Create',
);
?>

<h1>Tanda Terima Pembelian</h1>

<?php echo $this->renderPartial('_form', array(
	'purchaseReceipt' => $purchaseReceipt, 
	'purchaseInvoice' => $purchaseInvoice, 
	'supplier' => $supplier, 
	'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider, 
	'supplierDataProvider' => $supplierDataProvider,

)); ?>