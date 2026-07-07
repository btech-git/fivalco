<?php

class StockController extends Controller {

    public function filters() {
        return array(
//            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'check') {
            if (!Yii::app()->user->checkAccess('stockReport'))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCheck() {

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());

        $productId = isset($_GET['ProductId']) ? $_GET['ProductId'] : '';

        $dataProvider = $product->searchStock();
        $dataProvider->criteria->order = 't.name ASC, t.size ASC';

        $dataProvider->sort->defaultOrder = 't.name ASC';

        $this->render('check', array(
            'dataProvider' => $dataProvider,
            'productId' => $productId,
            'product' => $product,
        ));
    }

}
