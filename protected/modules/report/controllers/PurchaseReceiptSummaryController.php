<?php

class PurchaseReceiptSummaryController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('purchaseReceiptReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $purchaseReceipt = Search::bind(new PurchaseReceiptHeader('search'), isset($_GET['PurchaseReceiptHeader']) ? $_GET['PurchaseReceiptHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
        $supplierId = (isset($_POST['PurchaseReceipt']['supplier_id'])) ? $_POST['PurchaseReceipt']['supplier_id'] : '';

        $purchaseReceiptSummary = new PurchaseReceiptSummary($purchaseReceipt->search());
        $purchaseReceiptSummary->setupLoading();
        $purchaseReceiptSummary->setupPaging($pageSize, $currentPage);
        $purchaseReceiptSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'supplierId' => $supplierId,
        );
        $purchaseReceiptSummary->setupFilter($filters);

        $this->render('summary', array(
            'purchaseReceipt' => $purchaseReceipt,
            'purchaseReceiptSummary' => $purchaseReceiptSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplierName' => $supplierName,
        ));
    }

}

