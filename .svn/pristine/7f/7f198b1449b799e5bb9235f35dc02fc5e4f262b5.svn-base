<?php

class PurchaseInvoice extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $purchaseInvoiceHeader = PurchaseInvoiceHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
                ));

        if ($purchaseInvoiceHeader !== null)
            $this->header->setCodeNumber($purchaseInvoiceHeader->cn_ordinal, $purchaseInvoiceHeader->cn_month, $purchaseInvoiceHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addPurchase($id) {

        $this->details = array();
        $purchaseHeader = PurchaseHeader::model()->findByPk($id);

        if ($purchaseHeader) {
            foreach ($purchaseHeader->purchaseDetails as $purchaseDetail) {
                $detail = new PurchaseInvoiceDetail();
                $detail->purchase_detail_id = $purchaseDetail->id;
                $detail->quantity = $purchaseDetail->quantity;
                $detail->unit_price = $purchaseDetail->unit_price;
                $this->details[] = $detail;
            }
        }
    }

    public function addDetail($id) {
        $product = Product::model()->findByPk($id);

        if ($product) {
//            $exist = false;
//            foreach ($this->details as $i => $detail) {
//                if ($product->id === $detail->product_id) {
//                    $exist = true;
//                    break;
//                }
//            }
//            if (!$exist) {
            $purchaseInvoiceDetail = new PurchaseInvoiceDetail();
            $purchaseInvoiceDetail->product_id = $product->id;
            $this->details[] = $purchaseInvoiceDetail;
//            }
        }
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function validate() {

        $this->header->cn_month = date('n', strtotime($this->header->date));
        $this->header->cn_year = date('y', strtotime($this->header->date));

        $valid = $this->header->validate();

        $valid = $this->validateDetailsCount() && $valid;

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('quantity', 'product_id');
                $valid = $detail->validate($fields) && $valid;
            }
        }
        else
            $valid = false;

        return $valid;
    }

    public function validateDetailsCount() {
        $valid = true;
        if (count($this->details) === 0) {
            $valid = false;
            $this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
        }

        return $valid;
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate() && $this->flush();
            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function flush() {
        Inventory::model()->deleteAllByAttributes(array(
            'transaction_ordinal' => $this->header->cn_ordinal,
            'transaction_month' => $this->header->cn_month,
            'transaction_year' => $this->header->cn_year,
            'transaction_type' => 2,
        ));

        $this->header->grand_total = $this->getGrandTotal();
        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
            if ($detail->quantity <= 0)
                continue;

            if ($detail->isNewRecord)
                $detail->purchase_invoice_header_id = $this->header->id;

            $valid = $detail->save(false) && $valid;

            if (!$detail->is_inactive) {
                $inventory = new Inventory();
                $inventory->transaction_ordinal = $this->header->cn_ordinal;
                $inventory->transaction_month = $this->header->cn_month;
                $inventory->transaction_year = $this->header->cn_year;
                $inventory->transaction_type = 2;
                $inventory->transaction_subject = $this->header->supplier->company;
                $inventory->product_id = $detail->product_id;
                $inventory->admin_id = $this->header->admin_id;
                $inventory->date = $this->header->date;
                $inventory->quantity_in = $detail->quantity;
                $inventory->price = $detail->unit_price;


                $valid = $valid && $inventory->save(false);

                $cogs = new Cogs();
                $cogs->quantity_receive = $detail->quantity;
                $cogs->quantity_sale = 0;
                $cogs->price = $detail->unit_price;
                $cogs->product_id = $detail->product_id;
                $cogs->purchase_invoice_detail_id = $detail->id;

                $valid = $cogs->save(false) && $valid;
            }
        }


        return $valid;
    }

    public function getSubTotal() {
        $total = 0.00;
        foreach ($this->details as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->total;

        return $total;
    }

    public function getGrandTotal() {
        return $this->getSubTotal() - $this->header->discount_value + $this->header->shipping_fee + $this->getCalculatedTax();
    }

    public function getTaxPercentage() {
        return ((int) $this->header->is_tax === 1) ? 10 : 0;
    }

    public function getCalculatedTax() {
        return ($this->getSubTotal() - $this->header->discount_value) * ($this->getTaxPercentage() / 100);
    }

}
