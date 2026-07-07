<?php

class SaleController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('saleCreate') || Yii::app()->user->checkAccess('saleEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('saleCreate'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'delete') {
            if (!Yii::app()->user->checkAccess('saleEdit'))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $sale = $this->instantiate(null);
        $sale->header->admin_id = 1;
        $sale->generateCodeNumber(date('m'), date('y'));

        //update filter if one of product, color or category is selected

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->searchStock();

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {
            $this->loadState($sale);
            $sale->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($sale->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($sale->header->date)));
            $sale->header->date_created = date('Y-m-d');
            if ($sale->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));

                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $sale->header->id));
            }
        }

        $this->render('create', array(
            'sale' => $sale,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'customer' => $customer,
        ));
    }

    public function actionUpdate($id) {
        $sale = $this->instantiate($id);

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->searchStock();

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        $details = array();
        foreach ($sale->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $sale->details = $details;

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {

            $this->loadState($sale);
            $sale->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($sale->header->date));
            $sale->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($sale->header->date));

            if ($sale->save(Yii::app()->db)) {
                if (isset($_POST['Submit']))
                    $this->redirect(array('create'));

                else if (isset($_POST['Review']))
                    $this->redirect(array('view', 'id' => $sale->header->id));
            }
        }

        $this->render('update', array(
            'sale' => $sale,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'customer' => $customer,
        ));
    }

    public function actionView($id) {
        $sale = $this->loadModel($id);

        $customer = $sale->customer(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('sale_header_id', $sale->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('SaleDetail', array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => count($sale->saleDetails),
                    ),
                ));

        if (isset($_POST['Submit']) && (int) $sale->is_approved !== 1) {
            $sale->is_approved = 1;
            $sale->admin_id_approval = 1;
            $sale->date_approval = date('Y-m-d');
            if ($sale->save())
                Yii::app()->user->setFlash('confirm', 'Your Sale has been confirmed!!!');
            else
                Yii::app()->user->setFlash('confirm', 'Sale failed to confirmed!!!');

            $this->refresh();
        }

        $this->render('view', array(
            'sale' => $sale,
            'customer' => $customer,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $sale = $this->loadModel($id);

        $this->render('memo', array(
            'sale' => $sale,
        ));
    }

    public function actionAdmin() {
        $sale = Search::bind(new SaleHeader('search'), isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : array());
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $sale->resetScope()->searchWithPaging();

        $dataProvider->criteria->with = array('customer:resetScope');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $customerCompany = (isset($_GET['SaleHeader']['customerCompany'])) ? $_GET['SaleHeader']['customerCompany'] : '';
        if (!empty($customerCompany)) {
            $dataProvider->criteria->with = array('customer:resetScope');
            $dataProvider->criteria->compare('customer.id', $customerCompany);
        }

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'sale' => $sale,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'date' => $date,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);
            if ($model->header->saleReturnHeaders != NULL)
                Yii::app()->user->setFlash('message', 'Cannot DELETE this transaction');
            else {
                $model->header->is_inactive = ActiveRecord::INACTIVE;
                $model->header->update(array('is_inactive'));

                foreach ($model->details as $detail) {
                    $detail->is_inactive = ActiveRecord::INACTIVE;
                    $detail->update(array('is_inactive'));
                }
            }
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['SaleHeader']['customer_id'])) ? $_POST['SaleHeader']['customer_id'] : '';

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

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);

            $this->loadState($sale);

            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($sale->details[$index], 'total')));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->subTotal));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getCalculatedTax()));

            if ($sale->header->discount_value > 0)
                $sale->header->discount_percentage = $sale->header->discount_value / $sale->getSubTotal() * 100;

            $discountPercentage = CHtml::activeTextField($sale->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $sale->header->id)),
                            'success' => 'function(data) {
                                               $("#discountValue").html(data.discountValue);
                                                $("#taxValue").html(data.taxValue);
                                                $("#grand_total").html(data.grandTotal);
                                            }',
                        )),
                    ));
            if ($sale->header->downpayment_percentage > 0)
                $sale->header->downpayment_value = $sale->getGrandTotal() * $sale->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($sale->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $sale->header->id)),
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

    public function actionAjaxJsonTaxTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);

            $this->loadState($sale);

            $discountAmount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->header->discount_value));
            $taxPercentage = CHtml::encode($sale->getTaxPercentage());
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getCalculatedTax()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getGrandTotal()));

            if ($sale->header->downpayment_percentage > 0)
                $sale->header->downpayment_value = $sale->getGrandTotal() * $sale->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($sale->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $sale->header->id)),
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

    public function actionAjaxJsonDiscountValue($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);
            $this->loadState($sale);

            $sale->header->discount_value = $sale->getSubTotal() * $sale->header->discount_percentage / 100;

            $discountValue = CHtml::activeTextField($sale->header, "discount_value", array('size' => 10, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDiscountPercentage', array('id' => $sale->header->id)),
                            'success' => 'function(data) {
                                                $("#discountPercentage").html(data.discountPercentage);
                                                $("#taxValue").html(data.taxValue);
                                                $("#grand_total").html(data.grandTotal);
                                            }',
                        )),
                    ));

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountValue' => $discountValue,
            ));
        }
    }

    public function actionAjaxJsonDiscountPercentage($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);
            $this->loadState($sale);

            $sale->header->discount_percentage = $sale->header->discount_value / $sale->getSubTotal() * 100;

            $discountPercentage = CHtml::activeTextField($sale->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $sale->header->id)),
                            'success' => 'function(data) {
                                               $("#discountValue").html(data.discountValue);
                                                $("#taxValue").html(data.taxValue);
                                                $("#grand_total").html(data.grandTotal);
                                            }',
                        )),
                    ));

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountPercentage' => $discountPercentage,
            ));
        }
    }

    public function actionAjaxJsonDownPaymentValue($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);
            $this->loadState($sale);

            $sale->header->downpayment_value = $sale->getGrandTotal() * $sale->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($sale->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $sale->header->id)),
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
            $sale = $this->instantiate($id);
            $this->loadState($sale);

            $sale->header->downpayment_percentage = $sale->header->downpayment_value / $sale->getGrandTotal() * 100;

            $downPaymentPercentage = CHtml::activeTextField($sale->header, "downpayment_percentage", array('size' => 1, 'maxLength' => 20,
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonDownPayemtnValue', array('id' => $sale->header->id)),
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

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);

            $this->loadState($sale);

            if (isset($_POST['ProductId']))
                $sale->addDetail($_POST['ProductId']);

            $this->renderPartial('_detail', array(
                'sale' => $sale,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);

            $this->loadState($sale);

            $sale->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'sale' => $sale,
            ));
        }
    }

    public function actionAjaxHtmlUpdateProducts($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);

            $this->loadState($sale);

            $this->renderPartial('_detail', array(
                'sale' => $sale,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $sale = new Sale(new SaleHeader(), array());
        else {
            $saleHeader = $this->loadModel($id);
            $sale = new Sale($saleHeader, $saleHeader->saleDetails);
        }

        return $sale;
    }

    public function loadModel($id) {
        $model = SaleHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($sale) {
        if (isset($_POST['SaleHeader'])) {
            $sale->header->attributes = $_POST['SaleHeader'];
        }
        if (isset($_POST['SaleDetail'])) {
            foreach ($_POST['SaleDetail'] as $i => $item) {
                if (isset($sale->details[$i]))
                    $sale->details[$i]->attributes = $item;
                else {
                    $detail = new SaleDetail();
                    $detail->attributes = $item;
                    $sale->details[] = $detail;
                }
            }
            if (count($_POST['SaleDetail']) < count($sale->details))
                array_splice($sale->details, $i + 1);
        }
        else
            $sale->details = array();
    }

}
