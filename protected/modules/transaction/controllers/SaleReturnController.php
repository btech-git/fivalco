<?php

class SaleReturnController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('saleReturnCreate') || Yii::app()->user->checkAccess('saleReturnEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('saleReturnCreate'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'delete') {
            if (!Yii::app()->user->checkAccess('saleReturnEdit'))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSaleOrderList() {

        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $saleHeader = Search::bind(new SaleHeader, isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : '');
        $saleHeaderDataProvider = $saleHeader->searchForSaleReturn();

        $saleHeaderDataProvider->criteria->with = array(
            'customer'
        );

        $saleHeaderDataProvider->criteria->addCondition("customer.company LIKE :company");
        $saleHeaderDataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $saleHeaderDataProvider->criteria->order = 't.id DESC';

        $this->render('saleOrderList', array(
            'saleHeader' => $saleHeader,
            'saleHeaderDataProvider' => $saleHeaderDataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionCreate($saleHeaderId) {
        $saleReturn = $this->instantiate(null);
        $saleReturn->header->admin_id = 1;
        $saleReturn->generateCodeNumber(date('m'), date('y'));
        $saleReturn->header->sale_header_id = $saleHeaderId;
        $saleReturn->addSale($saleHeaderId);

        $saleHeader = Search::bind(new SaleHeader('search'), isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : array());

        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
        $dataProvider = $saleHeader->search();
        $dataProvider->criteria->with = array(
            'customer:resetScope'
        );

        $dataProvider->criteria->addCondition("customer.company LIKE :company");
        $dataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {
            $this->loadState($saleReturn);
            $saleReturn->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($saleReturn->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($saleReturn->header->date)));
            $saleReturn->header->date_created = date('Y-m-d');
            if ($saleReturn->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));

                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $saleReturn->header->id));
            }
        }

        $this->render('create', array(
            'saleReturn' => $saleReturn,
            'saleHeader' => $saleHeader,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionUpdate($id) {
        $saleReturn = $this->instantiate($id);
        $saleReturn->header->admin_id = 1;

        $saleHeader = Search::bind(new SaleHeader('search'), isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : array());

        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
        $dataProvider = $saleHeader->search();
        $dataProvider->criteria->with = array(
            'customer:resetScope'
        );

        $dataProvider->criteria->addCondition("customer.company LIKE :company");
        $dataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $details = array();
        foreach ($saleReturn->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $saleReturn->details = $details;

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {

            $this->loadState($saleReturn);
            $saleReturn->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($saleReturn->header->date));
            $saleReturn->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($saleReturn->header->date));

            if ($saleReturn->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));

                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $saleReturn->header->id));
            }
        }

        if (isset($_POST['Submit'])) {
            $this->loadState($saleReturn);

            if ($saleReturn->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $saleReturn->header->id));
            }
        }

        $this->render('update', array(
            'saleReturn' => $saleReturn,
            'saleHeader' => $saleHeader,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionView($id) {
        $saleReturn = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('sale_return_header_id', $saleReturn->id);
        $detailsDataProvider = new CActiveDataProvider('SaleReturnDetail', array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => count($saleReturn->saleReturnDetails),
                    ),
                ));

        $this->render('view', array(
            'saleReturn' => $saleReturn,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $saleReturn = $this->loadModel($id);

        $this->render('memo', array(
            'saleReturn' => $saleReturn,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $saleReturn = $this->loadModel($id);
            if ($saleReturn !== null) {
                $saleReturn->is_inactive = !$saleReturn->is_inactive;
                $saleReturn->update(array('is_inactive'));

                foreach ($saleReturn->purchaseReturnDetails as $saleReturn) {
                    $saleReturn->is_inactive = ActiveRecord::INACTIVE;
                    $saleReturn->update(array('is_inactive'));
                }
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAdmin() {
        $saleReturn = Search::bind(new SaleReturnHeader('search'), isset($_GET['SaleReturnHeader']) ? $_GET['SaleReturnHeader'] : array());
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';
        $customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleReturn->resetScope()->searchWithPaging();

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $this->render('admin', array(
            'saleReturn' => $saleReturn,
            'dataProvider' => $dataProvider,
            'customerId' => $customerId,
            'date' => $date,
        ));
    }

    public function actionAjaxHtmlAddSale($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReturn = $this->instantiate($id);

            $this->loadState($saleReturn);

            if (isset($_POST['SaleReturnHeader']['sale_header_id']))
                $saleReturn->addSale($_POST['SaleReturnHeader']['sale_header_id']);

            $this->renderPartial('_detail', array(
                'saleReturn' => $saleReturn,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReturn = $this->instantiate($id);
            $this->loadState($saleReturn);

            $saleReturn->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'saleReturn' => $saleReturn,
            ));
        }
    }

    public function actionAjaxHtmlReturnData($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReturn = $this->instantiate($id);

            $this->loadState($saleReturn);

            if (isset($_POST['SaleReturnHeader']['sale_header_id']))
                $saleHeader = SaleHeader::model()->findByPk($_POST['SaleReturnHeader']['sale_header_id']);

            $object = array(
                'sale_code_number' => $saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT),
                'customer_company' => $saleHeader->customer->company,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReturn = $this->instantiate($id);

            $this->loadState($saleReturn);

            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleReturn->details[$index]->total));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleReturn->getSubTotal()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleReturn->getGrandTotal()));

            echo CJSON::encode(array(
                'total' => $total,
                'subTotal' => $subTotal,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function actionAjaxJsonGrandTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReturn = $this->instantiate($id);

            $this->loadState($saleReturn);

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleReturn->getGrandTotal()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
            ));
        }
    }

    protected function reportGrandTotal($dataProvider) {
        $grandTotal = 0;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->grandTotal;

        return $grandTotal;
    }

    public function actionAjaxJsonCodeNumber($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReturn = $this->instantiate($id);

            $this->loadState($saleReturn);

            $saleReturn->generateCodeNumber(date('m'), date('y'));
            $codeNumber = CHtml::encode($saleReturn->header->getCodeNumber(SaleReturnHeader::CN_CONSTANT));

            echo CJSON::encode(array(
                'codeNumber' => $codeNumber,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $saleReturn = new SaleReturn(new SaleReturnHeader(), array());
        else {
            $saleReturnHeader = $this->loadModel($id);
            $saleReturn = new SaleReturn($saleReturnHeader, $saleReturnHeader->saleReturnDetails);
        }

        return $saleReturn;
    }

    public function loadModel($id) {
        $model = SaleReturnHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState($saleReturn) {
        if (isset($_POST['SaleReturnHeader'])) {
            $saleReturn->header->attributes = $_POST['SaleReturnHeader'];
        }
        if (isset($_POST['SaleReturnDetail'])) {
            foreach ($_POST['SaleReturnDetail'] as $i => $item) {
                if (isset($saleReturn->details[$i]))
                    $saleReturn->details[$i]->attributes = $item;
                else {
                    $detail = new SaleReturnDetail();
                    $detail->attributes = $item;
                    $saleReturn->details[] = $detail;
                }
            }
            if (count($_POST['SaleReturnDetail']) < count($saleReturn->details))
                array_splice($saleReturn->details, $i + 1);
        }
        else
            $saleReturn->details = array();
    }

}
