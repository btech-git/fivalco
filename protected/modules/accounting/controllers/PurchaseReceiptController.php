<?php

class PurchaseReceiptController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('purchaseReceiptCreate') || Yii::app()->user->checkAccess('purchaseReceiptEdit')))
                $this->redirect(array('/site/login'));
        }
		if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('purchaseReceiptCreate'))
                $this->redirect(array('/site/login'));
        }
		if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'delete') {
            if (!Yii::app()->user->checkAccess('purchaseReceiptEdit'))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function loadModel($id) {
        $model = PurchaseReceiptHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState($purchaseReceipt) {
        if (isset($_POST['PurchaseReceiptHeader']))
            $purchaseReceipt->header->attributes = $_POST['PurchaseReceiptHeader'];

        if (isset($_POST['PurchaseReceiptDetail'])) {
            foreach ($_POST['PurchaseReceiptDetail'] as $i => $item) {
                if (isset($purchaseReceipt->details[$i]))
                    $purchaseReceipt->details[$i]->attributes = $item;
                else {
                    $detail = new PurchaseReceiptDetail();
                    $detail->attributes = $item;
                    $purchaseReceipt->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseReceiptDetail']) < count($purchaseReceipt->details))
                array_splice($purchaseReceipt->details, $i + 1);
        }
        else
            $purchaseReceipt->details = array();
    }

    public function instantiate($id) {
        if (empty($id))
            $purchaseReceipt = new PurchaseReceipt(new PurchaseReceiptHeader(), array());
        else {
            $purchaseReceiptHeader = $this->loadModel($id);
            $purchaseReceipt = new PurchaseReceipt($purchaseReceiptHeader, $purchaseReceiptHeader->purchaseReceiptDetails);
        }

        return $purchaseReceipt;
    }

    public function actionCreate() {
        $purchaseReceipt = $this->instantiate(null);
        $purchaseReceipt->header->admin_id = Yii::app()->user->id;

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());
        $supplierDataProvider = $supplier->search();
        $supplierDataProvider->sort->defaultOrder = 't.company';

        $purchaseInvoice = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());

        $supplierId = isset($_GET['PurchaseReceiptHeader']['supplier_id']) ? $_GET['PurchaseReceiptHeader']['supplier_id'] : '';

        $purchaseInvoiceDataProvider = $purchaseInvoice->searchByPurchaseReceipt();

        if (!empty($supplierId)) {

            $purchaseInvoiceDataProvider->criteria->addCondition("t.supplier_id = :supplier_id");
            $purchaseInvoiceDataProvider->criteria->params[':supplier_id'] = $supplierId;
        }

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {
            $this->loadState($purchaseReceipt);
            $purchaseReceipt->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($purchaseReceipt->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($purchaseReceipt->header->date)));
            $purchaseReceipt->header->date_created = date('Y-m-d');
            if ($purchaseReceipt->save(Yii::app()->db)) {

                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));
                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $purchaseReceipt->header->id));
            }
        }

        $this->render('create', array(
            'purchaseReceipt' => $purchaseReceipt,
            'purchaseInvoice' => $purchaseInvoice,
            'supplier' => $supplier,
            'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider,
            'supplierDataProvider' => $supplierDataProvider,
        ));
    }

    public function actionView($id) {
        $purchaseReceipt = $this->loadModel($id);

        $supplier = $purchaseReceipt->supplier(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_receipt_header_id', $purchaseReceipt->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('PurchaseReceiptDetail', array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => count($purchaseReceipt->purchaseReceiptDetails),
                    ),
                ));

        $this->render('view', array(
            'purchaseReceipt' => $purchaseReceipt,
            'supplier' => $supplier,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $purchaseReceipt = $this->loadModel($id);

        $this->render('memo', array(
            'purchaseReceipt' => $purchaseReceipt,
        ));
    }

    public function actionAdmin() {
        $purchaseReceipt = Search::bind(new PurchaseReceiptHeader('search'), isset($_GET['PurchaseReceiptHeader']) ? $_GET['PurchaseReceiptHeader'] : array());

        $supplierCompany = (isset($_GET['SupplierCompany'])) ? $_GET['SupplierCompany'] : '';
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $purchaseReceipt->resetScope()->searchWithPaging();

        $dataProvider->criteria->with = array(
            'supplier:resetScope',
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        //supplier name filter
        if (!empty($supplierCompany))
            $dataProvider->criteria->compare('supplier.company', $supplierCompany, TRUE);

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        //filter by date
//        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
//        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
//
//        if ($startDate != '' || $endDate != '') {
//            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
//            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;
//
//            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
//        }

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'due_date' => 'due_date',
            'supplierCompanyName' => 'supplier.company'
        );

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'purchaseReceipt' => $purchaseReceipt,
            'dataProvider' => $dataProvider,
//            'startDate' => $startDate,
//            'endDate' => $endDate,
            'supplierCompany' => $supplierCompany,
            'date' => $date,
        ));
    }

    public function actionUpdate($id) {
        $purchaseReceipt = $this->instantiate($id);
        
        $details = array();
        foreach ($purchaseReceipt->details as $detail)
        {
            if($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $purchaseReceipt->details = $details;

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {
            $this->loadState($purchaseReceipt);
            $purchaseReceipt->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($purchaseReceipt->header->date));
            $purchaseReceipt->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($purchaseReceipt->header->date));

            if ($purchaseReceipt->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));
                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $purchaseReceipt->header->id));
            }
        }

        $this->render('update', array(
            'purchaseReceipt' => $purchaseReceipt,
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

    public function actionAjaxJsonSupplier($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseReceipt = $this->instantiate($id);
            $this->loadState($purchaseReceipt);

            $purchaseReceiptSupplier = $purchaseReceipt->header->supplier(array('scopes' => 'resetScope'));

            $object = array(
                'supplier_id' => $purchaseReceiptSupplier->company,
                'supplier_name' => $purchaseReceiptSupplier->name,
                'supplier_address' => $purchaseReceiptSupplier->address,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlResetDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseReceipt = $this->instantiate($id);
            $this->loadState($purchaseReceipt);

            if (isset($_POST['PurchaseReceiptHeader']['supplier_id']))
                $purchaseReceipt->resetDetail($_POST['PurchaseReceiptHeader']['supplier_id']);

            $this->renderPartial('_detail', array(
                'purchaseReceipt' => $purchaseReceipt,
            ));
        }
    }

    public function actionAjaxHtmlAddPurchaseInvoice($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseReceipt = $this->instantiate($id);
            $this->loadState($purchaseReceipt);

            if (isset($_POST['PurchaseInvoiceId']))
                $purchaseReceipt->addDetail($_POST['PurchaseInvoiceId']);

            $this->renderPartial('_detail', array(
                'purchaseReceipt' => $purchaseReceipt,
            ));
        }
    }
    
    public function actionAjaxHtmlAddInvoices($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseReceipt = $this->instantiate($id);
            $this->loadState($purchaseReceipt);

            if (isset($_POST['selectedIds'])) {
                $invoiceIds = array();
                $invoiceIds = $_POST['selectedIds'];

                foreach ($invoiceIds as $invoiceId) {
                    $purchaseReceipt->addDetail($invoiceId);
                }
            }

            $this->renderPartial('_detail', array(
                'purchaseReceipt' => $purchaseReceipt,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseReceipt = $this->instantiate($id);
            $this->loadState($purchaseReceipt);

            array_splice($purchaseReceipt->details, $index, 1);

            $this->renderPartial('_detail', array(
                'purchaseReceipt' => $purchaseReceipt,
            ));
        }
    }

}
