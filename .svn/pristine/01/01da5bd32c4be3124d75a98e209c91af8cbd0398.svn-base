<?php

class PurchaseInvoiceController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('purchaseInvoiceCreate') || Yii::app()->user->checkAccess('purchaseInvoiceEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('purchaseInvoiceCreate'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'delete') {
            if (!Yii::app()->user->checkAccess('purchaseInvoiceEdit'))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionPurchaseOrderList() {

        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $purchaseHeader = Search::bind(new PurchaseHeader, isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : '');
        $purchaseHeaderDataProvider = $purchaseHeader->searchForPurchaseInvoice();

        $purchaseHeaderDataProvider->criteria->with = array(
            'supplier'
        );

        $purchaseHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $purchaseHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $purchaseHeaderDataProvider->criteria->order = 't.id DESC';
        $purchaseHeaderDataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('purchaseOrderList', array(
            'purchaseHeader' => $purchaseHeader,
            'purchaseHeaderDataProvider' => $purchaseHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionCreate() {

        $purchaseInvoice = $this->instantiate(null);
        $purchaseInvoice->header->admin_id = Yii::app()->user->id;
        $purchaseInvoice->header->is_tax = 1;
//        $purchaseInvoice->generateCodeNumber(date('m'), date('y'));
//        $purchaseInvoice->header->purchase_header_id = $purchaseHeaderId;
//        $purchaseInvoice->addPurchase($purchaseHeaderId);
//
//        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());
//
////        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
//        $dataProvider = $purchaseHeader->search();
//        $dataProvider->criteria->with = array(
//            'supplier:resetScope'
//        );
//        $dataProvider->criteria->addCondition("supplier.company LIKE :company");
//        $dataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->searchStock();
        $productDataProvider->criteria->compare('t.is_inactive', 0);
        $productDataProvider->criteria->order = 't.name ASC, t.size ASC';

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());

//        $day = isset($_POST['Day']) ? $_POST['Day'] : '';
//        $month = isset($_POST['Month']) ? $_POST['Month'] : '';
//        $year = isset($_POST['Year']) ? $_POST['Year'] : '';
//
//        if ($day != '')
//            $day = $purchaseInvoice->header->getDateString($day);
//
//        if ($month != '')
//            $month = $purchaseInvoice->header->getDateString($month);
//
//        if ($day != '' && $month != '')
//            $purchaseInvoice->header->date = $year . '-' . $month . '-' . $day;

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {
            $this->loadState($purchaseInvoice);

            $purchaseInvoice->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($purchaseInvoice->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($purchaseInvoice->header->date)));
            $purchaseInvoice->header->date_created = date('Y-m-d');
            if ($purchaseInvoice->save(Yii::app()->db)) {

                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));
                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $purchaseInvoice->header->id));
            }
        }

        $this->render('create', array(
            'purchaseInvoice' => $purchaseInvoice,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'supplier' => $supplier,
//            'day' => $day,
//            'month' => $month,
//            'year' => $year,
//            'purchaseHeader' => $purchaseHeader,
//            'dataProvider' => $dataProvider,
//            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionUpdate($id) {
        $purchaseInvoice = $this->instantiate($id);
        $purchaseInvoice->header->admin_id = Yii::app()->user->id;

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->searchStock();
        $productDataProvider->criteria->order = 't.name ASC, t.size ASC';

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());

        $details = array();
        foreach ($purchaseInvoice->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $purchaseInvoice->details = $details;

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {
            $this->loadState($purchaseInvoice);
            $purchaseInvoice->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($purchaseInvoice->header->date));
            $purchaseInvoice->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($purchaseInvoice->header->date));

            if ($purchaseInvoice->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));
                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $purchaseInvoice->header->id));
            }
        }

        $this->render('update', array(
            'purchaseInvoice' => $purchaseInvoice,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'supplier' => $supplier,
        ));
    }

    public function actionView($id) {
        $purchaseInvoice = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_invoice_header_id', $purchaseInvoice->id);
        $criteria->compare('is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('PurchaseInvoiceDetail', array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => count($purchaseInvoice->purchaseInvoiceDetails),
                    ),
                ));

        if (isset($_POST['Submit']) && (int) $purchaseInvoice->is_approved !== 1) {
            $purchaseInvoice->is_approved = 1;
            $purchaseInvoice->admin_id_approval = Yii::app()->user->id;
            $purchaseInvoice->date_approval = date('Y-m-d');
            if ($purchaseInvoice->save())
                Yii::app()->user->setFlash('confirm', 'Your Invoice has been confirmed!!!');
            else
                Yii::app()->user->setFlash('confirm', 'Invoice failed to confirmed!!!');

            $this->refresh();
        }

        $this->render('view', array(
            'purchaseInvoice' => $purchaseInvoice,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';

        $purchaseInvoice = $this->loadModel($id);

        $saleInvoice->is_invoice_printed = 1;
        $saleInvoice->update(array('is_invoice_printed'));

        $this->render('memo', array(
            'purchaseInvoice' => $purchaseInvoice,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $purchaseInvoice = $this->loadModel($id);
            if ($purchaseInvoice !== null && $purchaseInvoice->purchasePaymentDetails == null && $purchaseInvoice->purchaseReceiptDetails == null) {
                $purchaseInvoice->is_inactive = !$purchaseInvoice->is_inactive;
                $purchaseInvoice->update(array('is_inactive'));

                foreach ($purchaseInvoice->purchaseInvoiceDetails as $purchaseInvoiceDetail) {
                    $purchaseInvoiceDetail->is_inactive = ActiveRecord::INACTIVE;
                    $purchaseInvoiceDetail->update(array('is_inactive'));
                }

                Inventory::model()->deleteAllByAttributes(array(
                    'transaction_ordinal' => $purchaseInvoice->cn_ordinal,
                    'transaction_month' => $purchaseInvoice->cn_month,
                    'transaction_year' => $purchaseInvoice->cn_year,
                    'transaction_type' => 2,
                ));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAdmin() {
        $purchaseInvoice = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());

        $supplierCompany = (isset($_GET['SupplierCompany'])) ? $_GET['SupplierCompany'] : '';
        $adminId = (isset($_GET['AdminId'])) ? $_GET['AdminId'] : '';
        $adminIdApproval = (isset($_GET['AdminIdApproval'])) ? $_GET['AdminIdApproval'] : '';
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';
        $dateCreated = (isset($_GET['DateCreated'])) ? $_GET['DateCreated'] : '';
        $dateApprove = (isset($_GET['DateApprove'])) ? $_GET['DateApprove'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $purchaseInvoice->resetScope()->searchWithPaging();
        $dataProvider->criteria->with = array(
            'supplier:resetScope',
        );
        $dataProvider->criteria->order = 't.is_approved';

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

        if (!empty($dateCreated))
            $dataProvider->criteria->compare('t.date_created', $dateCreated, TRUE);

        if (!empty($dateApprove))
            $dataProvider->criteria->compare('t.date_approval', $dateApprove, TRUE);

        $dataProvider->criteria->compare('t.admin_id', $adminId);
        $dataProvider->criteria->compare('t.admin_id_approval', $adminIdApproval);
        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'purchaseInvoice' => $purchaseInvoice,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
            'adminId' => $adminId,
            'adminIdApproval' => $adminIdApproval,
            'date' => $date,
            'dateCreated' => $dateCreated,
            'dateApprove' => $dateApprove
        ));
    }

    public function actionAjaxHtmlAddPurchase($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            if (isset($_POST['PurchaseInvoiceHeader']['purchase_header_id']))
                $purchaseInvoice->addPurchase($_POST['PurchaseInvoiceHeader']['purchase_header_id']);

            $this->renderPartial('_detail', array(
                'purchaseInvoice' => $purchaseInvoice,
            ));
        }
    }

    public function actionAjaxJsonSupplier($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $supplierId = (isset($_POST['PurchaseInvoiceHeader']['supplier_id'])) ? $_POST['PurchaseInvoiceHeader']['supplier_id'] : '';

            $supplier = Supplier::model()->findByPk($supplierId);

            $object = array(
                'supplier_id' => CHtml::value($supplier, 'id'),
                'supplier_name' => CHtml::value($supplier, 'name'),
                'supplier_company' => CHtml::value($supplier, 'company'),
                'supplier_address' => CHtml::value($supplier, 'address'),
            );
            echo CJSON::encode($object);
        }
    }

//    public function actionAjaxJsonTotal($id, $index) {
//        if (Yii::app()->request->isAjaxRequest) {
//            $purchaseInvoice = $this->instantiate($id);
//
//            $this->loadState($purchaseInvoice);
//
//            $unitPrice = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->details[$index], 'unit_price')));
//            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->details[$index], 'total')));
//            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->subTotal));
//            $discountAmount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getDiscountAmount()));
//            $taxPercentage = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getTaxPercentage()));
//            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getCalculatedTax()));
//            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getGrandTotal()));
//
//            echo CJSON::encode(array(
//                'unitPrice' => $unitPrice,
//                'total' => $total,
//                'subTotal' => $subTotal,
//                'discountAmount' => $discountAmount,
//                'taxPercentage' => $taxPercentage,
//                'taxValue' => $taxValue,
//                'grandTotal' => $grandTotal
//            ));
//        }
//    }
//
    public function actionAjaxJsonTaxTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $discountAmount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->header->discount_value));
            $taxPercentage = CHtml::encode($purchaseInvoice->getTaxPercentage());
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getCalculatedTax()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getGrandTotal()));

            if ($purchaseInvoice->header->downpayment_percentage > 0)
                $purchaseInvoice->header->downpayment_value = $purchaseInvoice->getGrandTotal() * $purchaseInvoice->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($purchaseInvoice->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $purchaseInvoice->header->id)),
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

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            if (isset($_POST['ProductId']))
                $purchaseInvoice->addDetail($_POST['ProductId']);

            $this->renderPartial('_detail', array(
                'purchaseInvoice' => $purchaseInvoice,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $purchaseInvoice->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'purchaseInvoice' => $purchaseInvoice,
            ));
        }
    }

    public function actionAjaxHtmlReturnData($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            if (isset($_POST['PurchaseInvoiceHeader']['purchase_header_id']))
                $purchaseHeader = PurchaseHeader::model()->findByPk($_POST['PurchaseInvoiceHeader']['purchase_header_id']);

            $object = array(
                'purchase_code_number' => $purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT),
                'supplier_company' => $purchaseHeader->supplier->company,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->details[$index]->total));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getSubTotal()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getCalculatedTax()));

            if ($purchaseInvoice->header->discount_value > 0)
                $purchaseInvoice->header->discount_percentage = $purchaseInvoice->header->discount_value / $purchaseInvoice->getSubTotal() * 100;

            $discountPercentage = CHtml::activeTextField($purchaseInvoice->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $purchaseInvoice->header->id)),
                            'success' => 'function(data) {
                                               $("#discountValue").html(data.discountValue);
                                                $("#taxValue").html(data.taxValue);
                                                $("#grand_total").html(data.grandTotal);
                                            }',
                        )),
                    ));
            if ($purchaseInvoice->header->downpayment_percentage > 0)
                $purchaseInvoice->header->downpayment_value = $purchaseInvoice->getGrandTotal() * $purchaseInvoice->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($purchaseInvoice->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $purchaseInvoice->header->id)),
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

    public function actionAjaxJsonDiscountValue($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $purchaseInvoice->header->discount_value = $purchaseInvoice->getSubTotal() * $purchaseInvoice->header->discount_percentage / 100;

            $discountValue = CHtml::activeTextField($purchaseInvoice->header, "discount_value", array('size' => 10, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDiscountPercentage', array('id' => $purchaseInvoice->header->id)),
                    'success' => 'function(data) {
                        $("#discountPercentage").html(data.discountPercentage);
                        $("#taxValue").html(data.taxValue);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            ));

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountValue' => $discountValue,
            ));
        }
    }

    public function actionAjaxJsonDiscountPercentage($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $purchaseInvoice->header->discount_percentage = $purchaseInvoice->header->discount_value / $purchaseInvoice->getSubTotal() * 100;

            $discountPercentage = CHtml::activeTextField($purchaseInvoice->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $purchaseInvoice->header->id)),
                    'success' => 'function(data) {
                        $("#discountValue").html(data.discountValue);
                        $("#taxValue").html(data.taxValue);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            ));

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountPercentage' => $discountPercentage,
            ));
        }
    }

    public function actionAjaxJsonDownPaymentValue($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $purchaseInvoice->header->downpayment_value = $purchaseInvoice->getGrandTotal() * $purchaseInvoice->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($purchaseInvoice->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $purchaseInvoice->header->id)),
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
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $purchaseInvoice->header->downpayment_percentage = $purchaseInvoice->header->downpayment_value / $purchaseInvoice->getGrandTotal() * 100;

            $downPaymentPercentage = CHtml::activeTextField($purchaseInvoice->header, "downpayment_percentage", array('size' => 1, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPayemtnValue', array('id' => $purchaseInvoice->header->id)),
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

    public function actionAjaxJsonGrandTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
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
            $purchaseInvoice = new PurchaseInvoice(new PurchaseInvoiceHeader(), array());
            $temp = 0;
        } else {
            $purchaseInvoiceHeader = $this->loadModel($id);
            $purchaseInvoice = new PurchaseInvoice($purchaseInvoiceHeader, $purchaseInvoiceHeader->purchaseInvoiceDetails);
        }

        return $purchaseInvoice;
    }

    public function loadModel($id) {
        $model = PurchaseInvoiceHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState($purchaseInvoice) {
        if (isset($_POST['PurchaseInvoiceHeader'])) {
            $purchaseInvoice->header->attributes = $_POST['PurchaseInvoiceHeader'];
        }
        if (isset($_POST['PurchaseInvoiceDetail'])) {
            foreach ($_POST['PurchaseInvoiceDetail'] as $i => $item) {
                if (isset($purchaseInvoice->details[$i]))
                    $purchaseInvoice->details[$i]->attributes = $item;
                else {
                    $detail = new PurchaseInvoiceDetail();
                    $detail->attributes = $item;
                    $purchaseInvoice->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseInvoiceDetail']) < count($purchaseInvoice->details))
                array_splice($purchaseInvoice->details, $i + 1);
        }
        else
            $purchaseInvoice->details = array();
    }

}
