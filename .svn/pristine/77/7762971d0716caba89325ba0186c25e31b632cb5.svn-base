<?php

class SaleInvoiceController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('saleInvoiceCreate') || Yii::app()->user->checkAccess('saleInvoiceEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('saleInvoiceCreate')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'delete') {
            if (!Yii::app()->user->checkAccess('saleInvoiceEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSaleOrderList() {

        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $saleHeader = Search::bind(new SaleHeader, isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : '');
        $saleHeaderDataProvider = $saleHeader->searchForSaleInvoice();

        $saleHeaderDataProvider->criteria->with = array(
            'customer'
        );

        $saleHeaderDataProvider->criteria->addCondition("customer.company LIKE :company");
        $saleHeaderDataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $saleHeaderDataProvider->criteria->order = 't.id DESC';
        $saleHeaderDataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('saleOrderList', array(
            'saleHeader' => $saleHeader,
            'saleHeaderDataProvider' => $saleHeaderDataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionCreate() {
        $saleInvoice = $this->instantiate(null);
        $saleInvoice->header->admin_id = Yii::app()->user->id;
        $saleInvoice->header->is_tax = 1;

//        $saleInvoice->header->sale_header_id = $saleHeaderId;
//        $saleInvoice->addSale($saleHeaderId);
//        $saleHeader = Search::bind(new SaleHeader('search'), isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : array());
//        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';
//        $dataProvider = $saleHeader->search();
//        $dataProvider->criteria->with = array(
//            'customer:resetScope'
//        );
//        $dataProvider->criteria->addCondition("customer.company LIKE :company");
//        $dataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->searchStock();
        $productDataProvider->criteria->compare('t.is_inactive', 0);
        $productDataProvider->criteria->order = 't.name ASC, t.size ASC';

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

//        $day = isset($_POST['Day']) ? $_POST['Day'] : '';
//        $month = isset($_POST['Month']) ? $_POST['Month'] : '';
//        $year = isset($_POST['Year']) ? $_POST['Year'] : '';
//
//        if ($day != '')
//            $day = $saleInvoice->header->getDateString($day);
//
//        if ($month != '')
//            $month = $saleInvoice->header->getDateString($month);
//
//        if ($day != '' && $month != '')
//            $saleInvoice->header->date = $year . '-' . $month . '-' . $day; 


        if (isset($_POST['Submit']) || isset($_POST['Review'])) {
            $this->loadState($saleInvoice);

            $saleInvoice->header->cn_month = date('n', strtotime($saleInvoice->header->date));
            $saleInvoice->header->cn_year = date('y', strtotime($saleInvoice->header->date));

            $saleInvoice->header->date_created = date('Y-m-d');
            if ($saleInvoice->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));
                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $saleInvoice->header->id));
            }
        }

        $this->render('create', array(
            'saleInvoice' => $saleInvoice,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'customer' => $customer,
        ));
    }

    public function actionUpdate($id) {
        $saleInvoice = $this->instantiate($id);
        $saleInvoice->header->admin_id = Yii::app()->user->id;

        $details = array();
        foreach ($saleInvoice->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $saleInvoice->details = $details;

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->searchStock();
        $productDataProvider->criteria->order = 't.name ASC, t.size ASC';

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {
            $this->loadState($saleInvoice);
            $saleInvoice->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($saleInvoice->header->date));
            $saleInvoice->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($saleInvoice->header->date));

            if ($saleInvoice->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));
                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $saleInvoice->header->id));
            }
        }

        $this->render('update', array(
            'saleInvoice' => $saleInvoice,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'customer' => $customer,
        ));
    }

    public function actionView($id) {
        $saleInvoice = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('sale_invoice_header_id', $saleInvoice->id);
        $criteria->compare('is_inactive', 0);
        $count = count($saleInvoice->saleInvoiceDetails);
        $detailsDataProvider = new CActiveDataProvider('SaleInvoiceDetail', array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => $count,
                    ),
                ));

        if (isset($_POST['Submit']) && (int) $saleInvoice->is_approved !== 1) {
            $saleInvoice->is_approved = 1;
            $saleInvoice->admin_id_approval = Yii::app()->user->id;
            $saleInvoice->date_approval = date('Y-m-d');
            if ($saleInvoice->save(true, array('is_approved', 'admin_id_approval', 'date_approval')))
                Yii::app()->user->setFlash('confirm', 'Your Invoice has been confirmed!!!');
            else
                Yii::app()->user->setFlash('confirm', 'Invoice failed to confirmed!!!');

            $this->refresh();
        }

        $this->render('view', array(
            'saleInvoice' => $saleInvoice,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';

        $saleInvoice = $this->loadModel($id);

        $saleInvoice->is_invoice_printed = 1;
        $saleInvoice->update(array('is_invoice_printed'));

        $this->render('memo', array(
            'saleInvoice' => $saleInvoice,
        ));
    }

    public function actionMemoDelivery($id) {
        $this->layout = '//layouts/memo';

        $saleInvoice = $this->loadModel($id);

        $saleInvoice->is_delivery_printed = 1;
        $saleInvoice->update(array('is_delivery_printed'));

        $this->render('memoDelivery', array(
            'saleInvoice' => $saleInvoice,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $saleInvoice = $this->loadModel($id);
            if ($saleInvoice !== null && $saleInvoice->salePaymentDetails == null && $saleInvoice->saleReceiptDetails == null) {
                $saleInvoice->is_inactive = !$saleInvoice->is_inactive;
                $saleInvoice->update(array('is_inactive'));

                foreach ($saleInvoice->saleInvoiceDetails as $saleInvoiceDetail) {
                    $saleInvoiceDetail->is_inactive = ActiveRecord::INACTIVE;
                    $saleInvoiceDetail->update(array('is_inactive'));
                }

                Inventory::model()->deleteAllByAttributes(array(
                    'transaction_ordinal' => $saleInvoice->cn_ordinal,
                    'transaction_month' => $saleInvoice->cn_month,
                    'transaction_year' => $saleInvoice->cn_year,
                    'transaction_type' => 1,
                ));

                Yii::app()->user->setFlash('message', 'SUCCESS this transaction');
            } else {
                Yii::app()->user->setFlash('message', 'Cannot DELETE this transaction');
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAdmin() {
        $saleInvoice = Search::bind(new SaleInvoiceHeader('search'), isset($_GET['SaleInvoiceHeader']) ? $_GET['SaleInvoiceHeader'] : array());
        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';
        $adminId = (isset($_GET['AdminId'])) ? $_GET['AdminId'] : '';
        $adminIdApproval = (isset($_GET['AdminIdApproval'])) ? $_GET['AdminIdApproval'] : '';
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';
        $dateCreated = (isset($_GET['DateCreated'])) ? $_GET['DateCreated'] : '';
        $dateApprove = (isset($_GET['DateApprove'])) ? $_GET['DateApprove'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleInvoice->resetScope()->searchWithPaging();
        $dataProvider->criteria->with = array(
            'customer:resetScope',
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.is_approved';

        if (!empty($customerCompany))
            $dataProvider->criteria->compare('customer.company', $customerCompany, TRUE);

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        if (!empty($dateCreated))
            $dataProvider->criteria->compare('t.date_created', $dateCreated, TRUE);

        if (!empty($dateApprove))
            $dataProvider->criteria->compare('t.date_approval', $dateApprove, TRUE);

        $dataProvider->criteria->compare('t.admin_id', $adminId);
        $dataProvider->criteria->compare('t.admin_id_approval', $adminIdApproval);
        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'saleInvoice' => $saleInvoice,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'adminId' => $adminId,
            'adminIdApproval' => $adminIdApproval,
            'date' => $date,
            'dateCreated' => $dateCreated,
            'dateApprove' => $dateApprove
        ));
    }

    public function actionAdminExcel() {
        $saleInvoice = Search::bind(new SaleInvoiceHeader('search'), isset($_GET['SaleInvoiceHeader']) ? $_GET['SaleInvoiceHeader'] : array());
        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';
        $adminId = (isset($_GET['AdminId'])) ? $_GET['AdminId'] : '';
        $adminIdApproval = (isset($_GET['AdminIdApproval'])) ? $_GET['AdminIdApproval'] : '';
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';
        $dateCreated = (isset($_GET['DateCreated'])) ? $_GET['DateCreated'] : '';
        $dateApprove = (isset($_GET['DateApprove'])) ? $_GET['DateApprove'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleInvoice->resetScope()->searchWithPaging();
        $dataProvider->criteria->with = array(
            'customer:resetScope',
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.is_approved';

        if (!empty($customerCompany))
            $dataProvider->criteria->compare('customer.company', $customerCompany, TRUE);

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        if (!empty($dateCreated))
            $dataProvider->criteria->compare('t.date_created', $dateCreated, TRUE);

        if (!empty($dateApprove))
            $dataProvider->criteria->compare('t.date_approval', $dateApprove, TRUE);

        $dataProvider->criteria->compare('t.admin_id', $adminId);
        $dataProvider->criteria->compare('t.admin_id_approval', $adminIdApproval);
        $dataProvider->criteria->compare('t.is_inactive', 0);
        $dataProvider->criteria->compare('t.is_approved', 1);

        $arr = array();
        if (isset($_GET['SaveExcel'])) {
            if (isset($_GET['selectedIds'])) {
                foreach ($_GET['selectedIds'] as $id) {
                    $saleInvoice = $this->loadModel($id);
                    array_push($arr, $saleInvoice->attributes);
                }
            }
        }

        if ($arr) {
            if (isset($_GET['SaveExcel']))
                $this->saveToExcelAdmin($arr);
        }

        $this->render('adminExcel', array(
            'saleInvoice' => $saleInvoice,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'adminId' => $adminId,
            'adminIdApproval' => $adminIdApproval,
            'date' => $date,
            'dateCreated' => $dateCreated,
            'dateApprove' => $dateApprove
        ));
    }

    public function actionPrintList() {
        $saleInvoice = Search::bind(new SaleInvoiceHeader('search'), isset($_GET['SaleInvoiceHeader']) ? $_GET['SaleInvoiceHeader'] : array());

        $customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

        $dataProvider = $saleInvoice->search();

        $dataProvider->criteria->order = 't.id DESC';

        $this->render('printList', array(
            'saleInvoice' => $saleInvoice,
            'dataProvider' => $dataProvider,
            'customerId' => $customerId,
        ));
    }

    public function actionAjaxHtmlAddSale($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            if (isset($_POST['SaleInvoiceHeader']['sale_header_id']))
                $saleInvoice->addSale($_POST['SaleInvoiceHeader']['sale_header_id']);

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
            ));
        }
    }

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            if (isset($_POST['ProductId']))
                $saleInvoice->addDetail($_POST['ProductId']);

            $count = count($saleInvoice->details);

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $saleInvoice->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
            ));
        }
    }

    public function actionAjaxHtmlReturnData($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            if (isset($_POST['SaleInvoiceHeader']['sale_header_id']))
                $saleHeader = SaleHeader::model()->findByPk($_POST['SaleInvoiceHeader']['sale_header_id']);

            $object = array(
                'sale_code_number' => $saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT),
                'customer_company' => $saleHeader->customer->company,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['SaleInvoiceHeader']['customer_id'])) ? $_POST['SaleInvoiceHeader']['customer_id'] : '';

            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_id' => CHtml::value($customer, 'id'),
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_address' => CHtml::value($customer, 'address'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTaxTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $discountAmount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->header->discount_value));
            $taxPercentage = CHtml::encode($saleInvoice->getTaxPercentage());
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getCalculatedTax()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));

            if ($saleInvoice->header->downpayment_percentage > 0)
                $saleInvoice->header->downpayment_value = $saleInvoice->getGrandTotal() * $saleInvoice->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($saleInvoice->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $saleInvoice->header->id)),
                            'success' => 'function(data) {
						$("#downPaymentPercentage").html(data.downPaymentPercentage);
					}',
                        )),
                    ));


            echo CJSON::encode(array(
                'discountAmount' => $discountAmount,
                'taxPercentage' => $taxPercentage,
                'taxValue' => $taxValue,
                'grandTotal' => $grandTotal,
                'downPaymentValue' => $downPaymentValue
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {

            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleInvoice->details[$index], 'total')));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->subTotal));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));

            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getCalculatedTax()));


            if ($saleInvoice->header->discount_value > 0)
                $saleInvoice->header->discount_percentage = $saleInvoice->header->discount_value / $saleInvoice->getSubTotal() * 100;

            $discountPercentage = CHtml::activeTextField($saleInvoice->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $saleInvoice->header->id)),
                            'success' => 'function(data) {
						$("#discountValue").html(data.discountValue);
						$("#taxValue").html(data.taxValue);
						$("#grand_total").html(data.grandTotal);
					}',
                        )),
                    ));

            if ($saleInvoice->header->downpayment_percentage > 0)
                $saleInvoice->header->downpayment_value = $saleInvoice->getGrandTotal() * $saleInvoice->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($saleInvoice->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $saleInvoice->header->id)),
                            'success' => 'function(data) {
						$("#downPaymentPercentage").html(data.downPaymentPercentage);
					}',
                        )),
                    ));

            echo CJSON::encode(array(
                'total' => $total,
                'subTotal' => $subTotal,
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountPercentage' => $discountPercentage,
                'downPaymentValue' => $downPaymentValue,
            ));
        }
    }

    public function actionAjaxJsonGrandTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
            ));
        }
    }

    public function actionAjaxJsonDiscountValue($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $saleInvoice->header->discount_value = $saleInvoice->getSubTotal() * $saleInvoice->header->discount_percentage / 100;

            $discountValue = CHtml::activeTextField($saleInvoice->header, "discount_value", array('size' => 10, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDiscountPercentage', array('id' => $saleInvoice->header->id)),
                            'success' => 'function(data) {
                                                $("#discountPercentage").html(data.discountPercentage);
                                                $("#taxValue").html(data.taxValue);
                                                $("#grand_total").html(data.grandTotal);
                                            }',
                        )),
                    ));

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountValue' => $discountValue,
            ));
        }
    }

    public function actionAjaxJsonDiscountPercentage($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $saleInvoice->header->discount_percentage = $saleInvoice->header->discount_value / $saleInvoice->getSubTotal() * 100;

            $discountPercentage = CHtml::activeTextField($saleInvoice->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
				'onchange' => CHtml::ajax(array(
					'type' => 'POST',
					'dataType' => 'JSON',
					'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $saleInvoice->header->id)),
					'success' => 'function(data) {
						$("#discountValue").html(data.discountValue);
						$("#taxValue").html(data.taxValue);
						$("#grand_total").html(data.grandTotal);
					}',
				)),
			));

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountPercentage' => $discountPercentage,
            ));
        }
    }

    public function actionAjaxJsonDownPaymentValue($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $saleInvoice->header->downpayment_value = $saleInvoice->getGrandTotal() * $saleInvoice->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($saleInvoice->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $saleInvoice->header->id)),
                            'success' => 'function(data) {
                                                $("#downPaymentPecentage").html(data.downPaymentPecentage);
                                             
                                            }',
                        )),
                    ));
            echo CJSON::encode(array(
                'downPaymentValue' => $downPaymentValue,
            ));
        }
    }

    public function actionAjaxJsonDownPaymentPercentage($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $saleInvoice->header->downpayment_percentage = $saleInvoice->header->downpayment_value / $saleInvoice->getGrandTotal() * 100;

            $downPaymentPercentage = CHtml::activeTextField($saleInvoice->header, "downpayment_percentage", array('size' => 1, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPayemtnValue', array('id' => $saleInvoice->header->id)),
                            'success' => 'function(data) {
                                               $("#downPaymentValue").html(data.downPaymentValue);
                                            }',
                        )),
                    ));



            echo CJSON::encode(array(
                'downPaymentPercentage' => $downPaymentPercentage,
            ));
        }
    }

    protected function reportGrandTotal($dataProvider) {
        $grandTotal = 0;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->grandTotal;

        return $grandTotal;
    }

    public function instantiate($id) {
        if (empty($id)) {
            $saleInvoice = new SaleInvoice(new SaleInvoiceHeader(), array());
        } else {
            $saleInvoiceHeader = $this->loadModel($id);
            $saleInvoice = new SaleInvoice($saleInvoiceHeader, $saleInvoiceHeader->saleInvoiceDetails);
        }

        return $saleInvoice;
    }

    public function loadModel($id) {
        $model = SaleInvoiceHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    public function loadState($saleInvoice) {
        if (isset($_POST['SaleInvoiceHeader'])) {
            $saleInvoice->header->attributes = $_POST['SaleInvoiceHeader'];
        }
        if (isset($_POST['SaleInvoiceDetail'])) {
            foreach ($_POST['SaleInvoiceDetail'] as $i => $item) {
                if (isset($saleInvoice->details[$i]))
                    $saleInvoice->details[$i]->attributes = $item;
                else {
                    $detail = new SaleInvoiceDetail();
                    $detail->attributes = $item;
                    $saleInvoice->details[] = $detail;
                }
            }
            if (count($_POST['SaleInvoiceDetail']) < count($saleInvoice->details))
                array_splice($saleInvoice->details, $i + 1);
        }
        else
            $saleInvoice->details = array();
    }

    protected function saveToExcelAdmin($arr_category) {
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('PT. Fivalco Indonesia');
        $documentProperties->setTitle('Faktur Penjualan');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Faktur Pajak');

        $worksheet->getColumnDimension('A')->setAutoSize(true);
        $worksheet->getColumnDimension('B')->setAutoSize(true);
        $worksheet->getColumnDimension('C')->setAutoSize(true);
        $worksheet->getColumnDimension('D')->setAutoSize(true);
        $worksheet->getColumnDimension('E')->setAutoSize(true);
        $worksheet->getColumnDimension('F')->setAutoSize(true);
        $worksheet->getColumnDimension('G')->setAutoSize(true);
        $worksheet->getColumnDimension('H')->setAutoSize(true);
        $worksheet->getColumnDimension('I')->setAutoSize(true);
        $worksheet->getColumnDimension('J')->setAutoSize(true);
        $worksheet->getColumnDimension('K')->setAutoSize(true);
        $worksheet->getColumnDimension('L')->setAutoSize(true);
        $worksheet->getColumnDimension('M')->setAutoSize(true);
        $worksheet->getColumnDimension('N')->setAutoSize(true);
        $worksheet->getColumnDimension('P')->setAutoSize(true);
        $worksheet->getColumnDimension('Q')->setAutoSize(true);
        $worksheet->getColumnDimension('R')->setAutoSize(true);
        $worksheet->getColumnDimension('S')->setAutoSize(true);

        $worksheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:S3')->getFont()->setBold(true);

        $worksheet->setCellValue('A1', 'FK');
        $worksheet->setCellValue('B1', 'KD_JENIS_TRANSAKSI');
        $worksheet->setCellValue('C1', 'FG_PENGGANTI');
        $worksheet->setCellValue('D1', 'NOMOR_FAKTUR');
        $worksheet->setCellValue('E1', 'MASA_PAJAK');
        $worksheet->setCellValue('F1', 'TAHUN PAJAK');
        $worksheet->setCellValue('G1', 'TANGGAL_FAKTUR');
        $worksheet->setCellValue('H1', 'NPWP');
        $worksheet->setCellValue('I1', 'NAMA');
        $worksheet->setCellValue('J1', 'ALAMAT_LENGKAP');
        $worksheet->setCellValue('K1', 'JUMLAH_DPP');
        $worksheet->setCellValue('L1', 'JUMLAH_PPN');
        $worksheet->setCellValue('M1', 'JUMLAH PPNBM');
        $worksheet->setCellValue('N1', 'ID_KETERANGAN_TAMBAHAN');
        $worksheet->setCellValue('O1', 'FG_UANG_MUKA');
        $worksheet->setCellValue('P1', 'UANG_MUKA_DPP');
        $worksheet->setCellValue('Q1', 'UANG_MUKA_PPN');
        $worksheet->setCellValue('R1', 'UANG_MUKA_PPNBM');
        $worksheet->setCellValue('S1', 'REFERENSI');

        $worksheet->setCellValue('A2', 'LT');
        $worksheet->setCellValue('B2', 'NPWP');
        $worksheet->setCellValue('C2', 'NAMA');
        $worksheet->setCellValue('D2', 'JALAN');
        $worksheet->setCellValue('E2', 'BLOK');
        $worksheet->setCellValue('F2', 'NOMOR');
        $worksheet->setCellValue('G2', 'RT');
        $worksheet->setCellValue('H2', 'RW');
        $worksheet->setCellValue('I2', 'KECAMATAN');
        $worksheet->setCellValue('J2', 'KELURAHAN');
        $worksheet->setCellValue('K2', 'KABUPATEN');
        $worksheet->setCellValue('L2', 'PROPINSI');
        $worksheet->setCellValue('M2', 'KODE_POS');
        $worksheet->setCellValue('N2', 'NOMOR_TELEPON');

        $worksheet->setCellValue('A3', 'OF');
        $worksheet->setCellValue('B3', 'KODE_OBJEK');
        $worksheet->setCellValue('C3', 'NAMA');
        $worksheet->setCellValue('D3', 'HARGA_SATUAN');
        $worksheet->setCellValue('E3', 'JUMLAH_BARANG');
        $worksheet->setCellValue('F3', 'HARGA_TOTAL');
        $worksheet->setCellValue('G3', 'DISKON');
        $worksheet->setCellValue('H3', 'DPP');
        $worksheet->setCellValue('I3', 'PPN');
        $worksheet->setCellValue('J3', 'TARIF_PPNBM');
        $worksheet->setCellValue('K3', 'PPNBM');

        $counter = 4;
        foreach ($arr_category as $i => $header) {
            $saleInvoice = SaleInvoiceHeader::model()->findByPk($header['id']);

            $worksheet->setCellValue("A{$counter}", 'FK');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit("B{$counter}", '01', PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("C{$counter}", '0');

            $invoiceNumber = str_replace('.', '', $saleInvoice->tax_invoice_constant . $saleInvoice->cn_ordinal);
            $invoiceNumber = str_replace('-', '', $invoiceNumber);
            $invoiceNumber = substr($invoiceNumber, 3);

            $worksheet->setCellValueExplicit("D{$counter}", $invoiceNumber, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("E{$counter}", Yii::app()->dateFormatter->format("MM", strtotime($saleInvoice['date'])));
            $worksheet->setCellValue("F{$counter}", Yii::app()->dateFormatter->format("yyyy", strtotime($saleInvoice['date'])));
            $worksheet->setCellValue("G{$counter}", Yii::app()->dateFormatter->format("dd/MM/yyyy", strtotime($saleInvoice['date'])));

            $worksheet->getStyle("H{$counter}")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

            $npwp = str_replace('.', '', CHtml::value($saleInvoice, 'customer.tax_number'));
            $npwp = str_replace('-', '', $npwp);

            $worksheet->setCellValueExplicit("H{$counter}", $npwp, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("I{$counter}", strtoupper(CHtml::value($saleInvoice, 'customer.company')));
            $worksheet->setCellValue("J{$counter}", strtoupper(CHtml::value($saleInvoice, 'customer.address')));
            $worksheet->setCellValue("K{$counter}", floor(CHtml::encode(CHtml::value($saleInvoice, 'subTotal'))));
            $worksheet->setCellValue("L{$counter}", floor(CHtml::encode(CHtml::value($saleInvoice, 'calculatedTax'))));
            $worksheet->setCellValue("M{$counter}", '0');
            $worksheet->setCellValue("N{$counter}", '0');
            $worksheet->setCellValue("O{$counter}", '0');
            $worksheet->setCellValue("P{$counter}", '0');
            $worksheet->setCellValue("Q{$counter}", '0');
            $worksheet->setCellValue("R{$counter}", '0');
            $worksheet->setCellValue("S{$counter}", '0');

            $counter++;

            $nomor = 1;
            foreach ($saleInvoice->saleInvoiceDetails as $i => $detail) {
                $worksheet->setCellValue("A{$counter}", 'OF');
                $worksheet->setCellValue("B{$counter}", CHtml::value($detail, 'product.code'));

                $worksheet->getStyle("C{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                $worksheet->setCellValue("C{$counter}", CHtml::value($detail, 'product_name') . " - " . CHtml::value($detail, 'product.size'));
                $worksheet->setCellValue("D{$counter}", floor(CHtml::encode(CHtml::value($detail, 'unit_price'))));
                $worksheet->setCellValue("E{$counter}", floor(CHtml::encode(CHtml::value($detail, 'quantity'))));
                $worksheet->setCellValue("F{$counter}", floor(CHtml::encode(CHtml::value($detail, 'totalBeforeDiscount'))));
                $worksheet->getStyle("G{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                $worksheet->setCellValue("G{$counter}", floor(CHtml::encode(CHtml::value($detail, 'discount'))));
                $worksheet->setCellValue("H{$counter}", floor(CHtml::encode(CHtml::value($detail, 'total'))));
                $worksheet->setCellValue("I{$counter}", floor(CHtml::encode(CHtml::value($detail, 'ppn'))));
                $worksheet->setCellValue("J{$counter}", CHtml::encode(0));
                $worksheet->setCellValue("K{$counter}", CHtml::encode(0));

                $counter++;
            }

//			$counter++;
        }

        header('Content-Disposition: attachment;filename="eFaktur.csv"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}
