<?php

class Customer extends CustomerBase {
    const CS_CONSTANT = 'CS';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getCodeCustomer() {
        return Customer::CS_CONSTANT . sprintf('%04d', $this->id);
    }

    public function getAging1() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->saleInvoiceHeaders as $saleInvoiceHeader) {
            if ($saleInvoiceHeader->totalRemaining > 0 && $saleInvoiceHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($saleInvoiceHeader->date);

                $diff = ($time1 / 3600 / 24) - ($time2 / 3600 / 24);
                if (floor($diff) >= 0 && floor($diff) <= 30)
                    $amount += $saleInvoiceHeader->totalRemaining;
            }
        }

        return $amount;
    }

    public function getAging2() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->saleInvoiceHeaders as $saleInvoiceHeader) {
            if ($saleInvoiceHeader->totalRemaining > 0 && $saleInvoiceHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($saleInvoiceHeader->date);

                $diff = ($time1 / 3600 / 24) - ($time2 / 3600 / 24);
                if (floor($diff) >= 31 && floor($diff) <= 60)
                    $amount += $saleInvoiceHeader->totalRemaining;
            }
        }

        return $amount;
    }

    public function getAging3() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->saleInvoiceHeaders as $saleInvoiceHeader) {
            if ($saleInvoiceHeader->totalRemaining > 0 && $saleInvoiceHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($saleInvoiceHeader->date);

                $diff = ($time1 / 3600 / 24) - ($time2 / 3600 / 24);
                if (floor($diff) >= 61)
                    $amount += $saleInvoiceHeader->totalRemaining;
            }
        }

        return $amount;
    }

	public function getTotalInvoiceByDate($startDate)
	{
		$amountTotal = 0.00;

        $saleInvoiceHeaders = $this->getRelated('saleInvoiceHeaders', false, array(
            'condition' => "date <= :startDate",
            'params' => array(
                ':startDate' => $startDate,
            ),
		));

		if ($saleInvoiceHeaders != null) {
			foreach ($saleInvoiceHeaders as $saleInvoiceHeader)
				$amountTotal += $saleInvoiceHeader->grandTotalAfterDownpayment;
		}
		
		return $amountTotal;
	}

	
	public function getTotalPaymentByDate($startDate)
	{
		$amountTotal = 0.00;

        $salePaymentHeaders = $this->getRelated('salePaymentHeaders', false, array(
            'condition' => "date <= :startDate",
            'params' => array(
                ':startDate' => $startDate,
            ),
		));

		if ($salePaymentHeaders != null) {
			foreach ($salePaymentHeaders as $salePaymentHeader)
				$amountTotal += $salePaymentHeader->totalPayment;
		}
		
		return $amountTotal;
	}
	
	public function getSaleReceivablesByDate($startDate)
	{
		return $this->getTotalInvoiceByDate($startDate) - $this->getTotalPaymentByDate($startDate);
	}

    public function searchForCreditSale() {
        $criteria = new CDbCriteria;

        $criteria->join = 'JOIN tblfl_sale_invoice_header sih ON sih.customer_id = t.id';
        $criteria->condition = "
            (saleInvoiceHeaders.grand_total - saleInvoiceHeaders.downpayment_value - saleInvoiceHeaders.total_payment) > 0  AND saleInvoiceHeaders.is_approved = 1
		";

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.code', $this->code, true);
        $criteria->compare('t.name', $this->name, true);
        $criteria->compare('t.company', $this->company, true);
        $criteria->compare('t.address', $this->address, true);
        $criteria->compare('t.phone', $this->phone, true);
        $criteria->compare('t.fax', $this->fax, true);
        $criteria->compare('t.email', $this->email, true);
        $criteria->compare('t.tax_number', $this->tax_number, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider(get_class($this), array(
                    'criteria' => $criteria,
                ));
    }

	public function searchWithPaging() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.code', $this->code, true);
        $criteria->compare('t.name', $this->name, true);
        $criteria->compare('t.company', $this->company, true);
        $criteria->compare('t.address', $this->address, true);
        $criteria->compare('t.phone', $this->phone, true);
        $criteria->compare('t.fax', $this->fax, true);
        $criteria->compare('t.email', $this->email, true);
        $criteria->compare('t.tax_number', $this->tax_number, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
			'pagination' => array(
				'pageSize' => Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']),
			),
			'sort' => array(
				'defaultOrder' => 't.id DESC',
			),
		));
    }

}