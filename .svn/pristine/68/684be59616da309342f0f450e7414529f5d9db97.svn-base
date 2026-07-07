<?php

class SaleInvoiceByCustomerController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('saleInvoiceReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $customerName = (isset($_GET['CustomerName'])) ? $_GET['CustomerName'] : '';
        $customerId = (isset($_POST['Customer']['id'])) ? $_POST['Customer']['id'] : '';

        $saleInvoiceByCustomerSummary = new SaleInvoiceByCustomerSummary($customer->search());
        $saleInvoiceByCustomerSummary->setupLoading();
        $saleInvoiceByCustomerSummary->setupPaging($pageSize, $currentPage);
        $saleInvoiceByCustomerSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerId' => $customerId,
        );
        $saleInvoiceByCustomerSummary->setupFilter($filters);

        $this->render('summary', array(
            'customer' => $customer,
            'saleInvoiceByCustomerSummary' => $saleInvoiceByCustomerSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'customerName' => $customerName,
        ));
    }

}

