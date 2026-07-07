<?php

class PurchaseInvoiceByItemSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {
        $this->dataProvider->criteria->select = 't.*';
        $this->dataProvider->criteria->join = '
			JOIN ' . PurchaseInvoiceDetail::model()->tableName() . ' purchaseInvoiceDetails ON purchaseInvoiceDetails.product_id = t.id
			JOIN ' . PurchaseInvoiceHeader::model()->tableName() . ' purchaseInvoiceHeaders ON purchaseInvoiceHeaders.id = purchaseInvoiceDetails.purchase_invoice_header_id
		';

        $this->dataProvider->criteria->group = 't.id';
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 10 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->attributes = array('t.name');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($filters) {
        $startDate = $filters['startDate'];
        $endDate = $filters['endDate'];

        $this->dataProvider->criteria->compare('t.id', $filters['productId']);
    }

}
