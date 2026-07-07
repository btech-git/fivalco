<?php

class SaleReceiptController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('saleReceiptCreate') || Yii::app()->user->checkAccess('saleReceiptEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('saleReceiptCreate'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'delete') {
            if (!Yii::app()->user->checkAccess('saleReceiptEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function loadModel($id) {
        $model = SaleReceiptHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState($saleReceipt) {
        if (isset($_POST['SaleReceiptHeader']))
            $saleReceipt->header->attributes = $_POST['SaleReceiptHeader'];

        if (isset($_POST['SaleReceiptDetail'])) {
            foreach ($_POST['SaleReceiptDetail'] as $i => $item) {
                if (isset($saleReceipt->details[$i]))
                    $saleReceipt->details[$i]->attributes = $item;
                else {
                    $detail = new SaleReceiptDetail();
                    $detail->attributes = $item;
                    $saleReceipt->details[] = $detail;
                }
            }
            if (count($_POST['SaleReceiptDetail']) < count($saleReceipt->details))
                array_splice($saleReceipt->details, $i + 1);
        }
        else
            $saleReceipt->details = array();
    }

    public function instantiate($id) {
        if (empty($id))
            $saleReceipt = new SaleReceipt(new SaleReceiptHeader(), array());
        else {
            $saleReceiptHeader = $this->loadModel($id);
            $saleReceipt = new SaleReceipt($saleReceiptHeader, $saleReceiptHeader->saleReceiptDetails);
        }

        return $saleReceipt;
    }

    public function actionCreate() {
        $saleReceipt = $this->instantiate(null);
//        $saleReceipt->generateCodeNumber(date('m'), date('y'));
        $saleReceipt->header->admin_id = Yii::app()->user->id;

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();
        $customerDataProvider->sort->defaultOrder = 't.company';

        $saleInvoice = Search::bind(new SaleInvoiceHeader('search'), isset($_GET['SaleInvoiceHeader']) ? $_GET['SaleInvoiceHeader'] : array());

        $customerId = isset($_GET['SaleReceiptHeader']['customer_id']) ? $_GET['SaleReceiptHeader']['customer_id'] : '';

        $saleInvoiceDataProvider = $saleInvoice->searchBySaleReceipt();

        if (!empty($customerId)) {
            $saleInvoiceDataProvider->criteria->addCondition("customer_id = :customer_id");
            $saleInvoiceDataProvider->criteria->params[':customer_id'] = $customerId;
        }

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {
            $this->loadState($saleReceipt);
            $saleReceipt->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($saleReceipt->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($saleReceipt->header->date)));
            $saleReceipt->header->date_created = date('Y-m-d');
            if ($saleReceipt->save(Yii::app()->db)) {

                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));
                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $saleReceipt->header->id));
            }
        }

        $this->render('create', array(
            'saleReceipt' => $saleReceipt,
            'saleInvoice' => $saleInvoice,
            'customer' => $customer,
            'saleInvoiceDataProvider' => $saleInvoiceDataProvider,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionView($id) {
        $saleReceipt = $this->loadModel($id);

        $customer = $saleReceipt->customer(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('sale_receipt_header_id', $saleReceipt->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('SaleReceiptDetail', array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => count($saleReceipt->saleReceiptDetails),
                    ),
                ));

        $this->render('view', array(
            'saleReceipt' => $saleReceipt,
            'customer' => $customer,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $saleReceipt = $this->loadModel($id);

        $this->render('memo', array(
            'saleReceipt' => $saleReceipt,
        ));
    }

    public function actionAdmin() {
        $saleReceipt = Search::bind(new SaleReceiptHeader('search'), isset($_GET['SaleReceiptHeader']) ? $_GET['SaleReceiptHeader'] : array());

        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleReceipt->resetScope()->searchWithPaging();

        $dataProvider->criteria->with = array(
            'customer:resetScope',
        );

        if (!empty($customerCompany))
            $dataProvider->criteria->compare('customer.company', $customerCompany, TRUE);

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        //filter by date
        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'customerCompanyName' => 'customer.company'
        );

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'saleReceipt' => $saleReceipt,
            'dataProvider' => $dataProvider,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerCompany' => $customerCompany,
            'date' => $date,
        ));
    }

    public function actionUpdate($id) {
        $saleReceipt = $this->instantiate($id);

        $details = array();
        foreach ($saleReceipt->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $saleReceipt->details = $details;

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {

            $this->loadState($saleReceipt);
            $saleReceipt->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($saleReceipt->header->date));
            $saleReceipt->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($saleReceipt->header->date));

            if ($saleReceipt->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));
                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $saleReceipt->header->id));
            }
        }

        $this->render('update', array(
            'saleReceipt' => $saleReceipt,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            if ($model->delete(Yii::app()->db))
                Yii::app()->user->setFlash('message', 'Delete Successful.');
            else
                Yii::app()->user->setFlash('message', 'Delete Failed.');

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);
            $this->loadState($saleReceipt);

            $saleReceiptCustomer = $saleReceipt->header->customer(array('scopes' => 'resetScope'));

            $object = array(
                'customer_id' => $saleReceiptCustomer->company,
                'customer_name' => $saleReceiptCustomer->name,
                'customer_address' => $saleReceiptCustomer->address,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlResetDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);
            $this->loadState($saleReceipt);

            if (isset($_POST['SaleReceiptHeader']['customer_id']))
                $saleReceipt->resetDetail($_POST['SaleReceiptHeader']['customer_id']);

            $this->renderPartial('_detail', array(
                'saleReceipt' => $saleReceipt,
            ));
        }
    }

    public function actionAjaxHtmlAddSaleInvoice($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);
            $this->loadState($saleReceipt);

            if (isset($_POST['SaleInvoiceId']))
                $saleReceipt->addDetail($_POST['SaleInvoiceId']);

            $this->renderPartial('_detail', array(
                'saleReceipt' => $saleReceipt,
            ));
        }
    }

    public function actionAjaxHtmlAddInvoices($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);
            $this->loadState($saleReceipt);

            if (isset($_POST['selectedIds'])) {
                $invoiceIds = array();
                $invoiceIds = $_POST['selectedIds'];

                foreach ($invoiceIds as $invoiceId) {
                    $saleReceipt->addDetail($invoiceId);
                }
            }

            $this->renderPartial('_detail', array(
                'saleReceipt' => $saleReceipt,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);
            $this->loadState($saleReceipt);

            array_splice($saleReceipt->details, $index, 1);

            $this->renderPartial('_detail', array(
                'saleReceipt' => $saleReceipt,
            ));
        }
    }

}
