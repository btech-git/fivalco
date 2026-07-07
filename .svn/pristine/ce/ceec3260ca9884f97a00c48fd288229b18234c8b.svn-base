<?php

class PurchaseInvoiceByItemController extends Controller {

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

    public function actionSummary() {
        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate == '')
            $startDate = date('Y-m-d');

        if ($endDate == '')
            $endDate = date('Y-m-d');

        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentPagePopUp = (isset($_GET['Product_page'])) ? $_GET['Product_page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $productCategoryId = (isset($_GET['ProductCategoryId'])) ? $_GET['ProductCategoryId'] : '';
        $productName = (isset($_GET['ProductName'])) ? $_GET['ProductName'] : '';
        $size = (isset($_GET['Size'])) ? $_GET['Size'] : '';
        $brandId = (isset($_GET['BrandId'])) ? $_GET['BrandId'] : '';
        $productId = (isset($_GET['ProductId'])) ? $_GET['ProductId'] : '';

        $purchaseInvoiceByItemSummary = new PurchaseInvoiceByItemSummary($product->searchForPurchaseInvoiceByItem($startDate, $endDate));
        $purchaseInvoiceByItemSummary->setupLoading();
        $purchaseInvoiceByItemSummary->setupPaging($pageSize, $currentPage);
        $purchaseInvoiceByItemSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'productId' => $productId,
        );
        $purchaseInvoiceByItemSummary->setupFilter($filters);

        $productDataProvider = $product->searchForPopUp();
        $productDataProvider->pagination->currentPage = $currentPagePopUp - 1;
        $productDataProvider->pagination->pageSize = 50;

        $this->render('summary', array(
            'product' => $product,
            'purchaseInvoiceByItemSummary' => $purchaseInvoiceByItemSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'productCategoryId' => $productCategoryId,
            'productName' => $productName,
            'size' => $size,
            'brandId' => $brandId,
            'productId' => $productId,
            'productDataProvider' => $productDataProvider,
        ));
    }

    public function actionAjaxJsonProduct() {
        if (Yii::app()->request->isAjaxRequest) {
            $productId = (isset($_POST['ProductId'])) ? $_POST['ProductId'] : '';

            $product = Product::model()->findByPk($productId);

            $object = array(
                'product_name' => CHtml::value($product, 'name'),
                'product_size' => CHtml::value($product, 'size'),
                'product_brand' => CHtml::value($product, 'brand.name'),
                'product_category' => CHtml::value($product, 'productCategory.name'),
            );
            echo CJSON::encode($object);
        }
    }

}

