<?php

class PurchaseReturnController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('purchaseReturnCreate') || Yii::app()->user->checkAccess('purchaseReturnEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('purchaseReturnCreate'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'delete') {
            if (!Yii::app()->user->checkAccess('purchaseReturnEdit'))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionPurchaseOrderList() {

        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $purchaseHeader = Search::bind(new PurchaseHeader, isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : '');
        $purchaseHeaderDataProvider = $purchaseHeader->searchForPurchaseReturn();

        $purchaseHeaderDataProvider->criteria->with = array(
            'supplier'
        );

        $purchaseHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $purchaseHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $purchaseHeaderDataProvider->criteria->order = 't.id DESC';

        $this->render('purchaseOrderList', array(
            'purchaseHeader' => $purchaseHeader,
            'purchaseHeaderDataProvider' => $purchaseHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionCreate($purchaseHeaderId) {
        $purchaseReturn = $this->instantiate(null);
        $purchaseReturn->header->admin_id = 1;
        $purchaseReturn->generateCodeNumber(date('m'), date('y'));
        $purchaseReturn->header->purchase_header_id = $purchaseHeaderId;
        $purchaseReturn->addPurchase($purchaseHeaderId);

        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $dataProvider = $purchaseHeader->search();
        $dataProvider->criteria->with = array(
            'supplier:resetScope'
        );

        $dataProvider->criteria->addCondition("supplier.company LIKE :company");
        $dataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {
            $this->loadState($purchaseReturn);
            $purchaseReturn->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($purchaseReturn->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($purchaseReturn->header->date)));
            $purchaseReturn->header->date_created = date('Y-m-d');
            if ($purchaseReturn->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));

                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $purchaseReturn->header->id));
            }
        }

        $this->render('create', array(
            'purchaseReturn' => $purchaseReturn,
            'purchaseHeader' => $purchaseHeader,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionUpdate($id) {
        $purchaseReturn = $this->instantiate($id);
        $purchaseReturn->header->admin_id = 1;

        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $dataProvider = $purchaseHeader->search();
        $dataProvider->criteria->with = array(
            'supplier:resetScope'
        );

        $dataProvider->criteria->addCondition("supplier.company LIKE :company");
        $dataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $details = array();
        foreach ($purchaseReturn->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $purchaseReturn->details = $details;

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {

            $this->loadState($purchaseReturn);
            $purchaseReturn->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($purchaseReturn->header->date));
            $purchaseReturn->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($purchaseReturn->header->date));

            if ($purchaseReturn->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));

                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $purchaseReturn->header->id));
            }
        }

        $this->render('update', array(
            'purchaseReturn' => $purchaseReturn,
            'purchaseHeader' => $purchaseHeader,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionView($id) {
        $purchaseReturn = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_return_header_id', $purchaseReturn->id);
        $detailsDataProvider = new CActiveDataProvider('PurchaseReturnDetail', array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => count($purchaseReturn->purchaseReturnDetails),
                    ),
                ));

        $this->render('view', array(
            'purchaseReturn' => $purchaseReturn,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $purchaseReturn = $this->loadModel($id);

        $this->render('memo', array(
            'purchaseReturn' => $purchaseReturn,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $purchaseReturn = $this->loadModel($id);
            if ($purchaseReturn !== null) {
                $purchaseReturn->is_inactive = !$purchaseReturn->is_inactive;
                $purchaseReturn->update(array('is_inactive'));

                foreach ($purchaseReturn->purchaseReturnDetails as $purchaseReturnDetail) {
                    $purchaseReturnDetail->is_inactive = ActiveRecord::INACTIVE;
                    $purchaseReturnDetail->update(array('is_inactive'));
                }
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAdmin() {
        $purchaseReturn = Search::bind(new PurchaseReturnHeader('search'), isset($_GET['PurchaseReturnHeader']) ? $_GET['PurchaseReturnHeader'] : array());
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';
        $supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $purchaseReturn->resetScope()->searchWithPaging();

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
            'purchaseReturn' => $purchaseReturn,
            'dataProvider' => $dataProvider,
            'supplierId' => $supplierId,
            'date' => $date,
        ));
    }

    public function actionAjaxHtmlAddPurchase($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseReturn = $this->instantiate($id);

            $this->loadState($purchaseReturn);

            if (isset($_POST['PurchaseReturnHeader']['purchase_header_id']))
                $purchaseReturn->addPurchase($_POST['PurchaseReturnHeader']['purchase_header_id']);

            $this->renderPartial('_detail', array(
                'purchaseReturn' => $purchaseReturn,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseReturn = $this->instantiate($id);
            $this->loadState($purchaseReturn);

            $purchaseReturn->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'purchaseReturn' => $purchaseReturn,
            ));
        }
    }

    public function actionAjaxHtmlReturnData($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseReturn = $this->instantiate($id);

            $this->loadState($purchaseReturn);


            if (isset($_POST['PurchaseReturnHeader']['purchase_header_id']))
                $purchaseHeader = PurchaseHeader::model()->findByPk($_POST['PurchaseReturnHeader']['purchase_header_id']);

            $object = array(
                'purchase_code_number' => $purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT),
                'supplier_company' => $purchaseHeader->supplier->company,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseReturn = $this->instantiate($id);

            $this->loadState($purchaseReturn);

            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseReturn->details[$index]->total));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseReturn->getSubTotal()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseReturn->getGrandTotal()));

            echo CJSON::encode(array(
                'total' => $total,
                'subTotal' => $subTotal,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function actionAjaxJsonGrandTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseReturn = $this->instantiate($id);

            $this->loadState($purchaseReturn);

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseReturn->getGrandTotal()));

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
            $purchaseReturn = $this->instantiate($id);

            $this->loadState($purchaseReturn);

            $purchaseReturn->generateCodeNumber($purchaseReturn->header->branch_id, date('m'), date('y'));
            $codeNumber = CHtml::encode($purchaseReturn->header->getCodeNumber(PurchaseReturnHeader::CN_CONSTANT));

            echo CJSON::encode(array(
                'codeNumber' => $codeNumber,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $purchaseReturn = new PurchaseReturn(new PurchaseReturnHeader(), array());
        else {
            $purchaseReturnHeader = $this->loadModel($id);
            $purchaseReturn = new PurchaseReturn($purchaseReturnHeader, $purchaseReturnHeader->purchaseReturnDetails);
        }

        return $purchaseReturn;
    }

    public function loadModel($id) {
        $model = PurchaseReturnHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState($purchaseReturn) {
        if (isset($_POST['PurchaseReturnHeader'])) {
            $purchaseReturn->header->attributes = $_POST['PurchaseReturnHeader'];
        }
        if (isset($_POST['PurchaseReturnDetail'])) {
            foreach ($_POST['PurchaseReturnDetail'] as $i => $item) {
                if (isset($purchaseReturn->details[$i]))
                    $purchaseReturn->details[$i]->attributes = $item;
                else {
                    $detail = new PurchaseReturnDetail();
                    $detail->attributes = $item;
                    $purchaseReturn->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseReturnDetail']) < count($purchaseReturn->details))
                array_splice($purchaseReturn->details, $i + 1);
        }
        else
            $purchaseReturn->details = array();
    }

}
