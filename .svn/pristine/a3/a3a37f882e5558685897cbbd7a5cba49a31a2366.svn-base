<?php

class StockCheckController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('stockCheckReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : '');

        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentPagePopUp = (isset($_GET['Product_page'])) ? $_GET['Product_page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $productCategoryId = (isset($_GET['ProductCategoryId'])) ? $_GET['ProductCategoryId'] : '';
        $productName = (isset($_GET['ProductName'])) ? $_GET['ProductName'] : '';
        $size = (isset($_GET['Size'])) ? $_GET['Size'] : '';
        $brandId = (isset($_GET['BrandId'])) ? $_GET['BrandId'] : '';
        $productId = (isset($_GET['ProductId'])) ? $_GET['ProductId'] : '';

        $stockCheckSummary = new StockCheckByItemSummary($product->searchForReport());

        $stockCheckSummary->setupPaging($pageSize, $currentPage);
        $stockCheckSummary->setupSorting($pageSize, $currentPage);

        if ($productId != null || $productId != '') {
            $productSearch = Product::model()->findByPk($productId);
            $productCategoryId = $productSearch->product_category_id;
            $productName = $productSearch->name;
            $size = $productSearch->size;
            $brandId = $productSearch->brand_id;
        } else {
            $productCategoryId = '';
            $productName = '';
            $size = '';
            $brandId = '';
        }

        $filters = array(
            'productCategoryId' => $productCategoryId,
            'productName' => $productName,
            'size' => $size,
            'brandId' => $brandId,
            'productId' => $productId
        );

        $stockCheckSummary->setupFilter($filters);
        
        $productDataProvider = $product->searchForPopUp();
        $productDataProvider->pagination->currentPage = $currentPagePopUp - 1;
        $productDataProvider->pagination->pageSize = 50;



        $this->render('summary', array(
            'product' => $product,
            'stockCheckSummary' => $stockCheckSummary,
            'currentSort' => $currentSort,
            'productCategoryId' => $productCategoryId,
            'productName' => $productName,
            'size' => $size,
            'brandId' => $brandId,
            'productDataProvider' => $productDataProvider,
            'productId' => $productId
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
