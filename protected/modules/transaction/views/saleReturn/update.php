<?php
$this->breadcrumbs = array(
    'Sale Return' => array('admin'),
    'Update',
);
?>

<h1>Revisi Retur Penjualan Barang</h1>

<?php
echo $this->renderPartial('_form', array(
    'saleReturn' => $saleReturn,
    'saleHeader' => $saleHeader,
    'dataProvider' => $dataProvider,
    'customerCompany' => $customerCompany,
));
?>