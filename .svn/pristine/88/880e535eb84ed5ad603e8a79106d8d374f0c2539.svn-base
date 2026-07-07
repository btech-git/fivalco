<?php

class DebtPurchaseSummaryController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('accounting')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
//        $supplierId = (isset($_POST['Supplier']['id'])) ? $_POST['Supplier']['id'] : '';

        $debtPurchaseSummary = new DebtPurchaseSummary($supplier->searchForDebtPurchase());
        $debtPurchaseSummary->setupLoading();
        $debtPurchaseSummary->setupPaging($pageSize, $currentPage);
        $debtPurchaseSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'supplierId' => $supplier->id,
        );
        $debtPurchaseSummary->setupFilter($filters);

        $this->render('summary', array(
            'supplier' => $supplier,
            'debtPurchaseSummary' => $debtPurchaseSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplierName' => $supplierName,
        ));
    }

}

