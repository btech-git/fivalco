<?php
$this->breadcrumbs = array(
    'Purchase Return' => array('admin'),
    'Create',
);
?>

<h1>Retur Pembelian Barang</h1>

<?php
echo $this->renderPartial('_form', array(
    'purchaseReturn' => $purchaseReturn,
    'purchaseHeader' => $purchaseHeader,
    'dataProvider' => $dataProvider,
    'supplierCompany' => $supplierCompany,
));
?>