<?php

class CreditSaleSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {

        $this->dataProvider->criteria->select = 't.*';
        $this->dataProvider->criteria->join = '
			JOIN ' . SaleInvoiceHeader::model()->tableName() . ' saleInvoiceHeaders ON saleInvoiceHeaders.customer_id = t.id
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
        $this->dataProvider->sort->attributes = array('t.company');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($filters) {
        if (!empty($filters['endDate']) || !empty($filters['startDate'])) {
            $startDate = (empty($filters['startDate'])) ? date('Y-m-d') : $filters['startDate'];
            $endDate = (empty($filters['endDate'])) ? date('Y-m-d') : $filters['endDate'];
            $this->dataProvider->criteria->addBetweenCondition('saleInvoiceHeaders.date', $startDate, $endDate);
        }
        $this->dataProvider->criteria->compare('saleInvoiceHeaders.is_inactive', 0);
        $this->dataProvider->criteria->addCondition('saleInvoiceHeaders.grand_total - saleInvoiceHeaders.downpayment_value - saleInvoiceHeaders.total_payment > 0');
        $this->dataProvider->criteria->compare('t.id', $filters['customerId']);
        $this->dataProvider->sort = array('defaultOrder'=>'saleInvoiceHeaders.cn_ordinal ASC');
//		$this->dataProvider->criteria->compare('t.company', $filters['customerName'],TRUE);
    }

}
