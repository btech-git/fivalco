<?php

class PurchaseInvoiceBySupplierController extends Controller
{
	public function filters() {
            return array(
                'access',
            );
        }

        public function filterAccess($filterChain) {
            if ($filterChain->action->id === 'summary') {
                if (!(Yii::app()->user->checkAccess('purchaseInvoiceReport')))
                    $this->redirect(array('/site/login'));
            }

            $filterChain->run();
        }

	public function actionSummary()
	{
		$supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());

		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
                $supplierName = (isset($_GET['SupplierName'])) ? $_GET['SupplierName'] : '';
                $supplierId = (isset($_POST['Supplier']['id'])) ? $_POST['Supplier']['id'] : '';
		
		$purchaseInvoiceBySupplierSummary = new PurchaseInvoiceBySupplierSummary($supplier->search());
		$purchaseInvoiceBySupplierSummary->setupLoading();
		$purchaseInvoiceBySupplierSummary->setupPaging($pageSize, $currentPage);
		$purchaseInvoiceBySupplierSummary->setupSorting();
		$filters = array(
			'startDate' => $startDate,
			'endDate' => $endDate,
			'supplierId' => $supplierId,
		);
		$purchaseInvoiceBySupplierSummary->setupFilter($filters);

		$this->render('summary', array(
			'supplier' => $supplier,
			'purchaseInvoiceBySupplierSummary' => $purchaseInvoiceBySupplierSummary,
			'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
			'supplierName' => $supplierName,
		));
	}
}

