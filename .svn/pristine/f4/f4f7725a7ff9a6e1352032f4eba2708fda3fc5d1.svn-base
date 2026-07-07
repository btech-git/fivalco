<?php

class SaleInvoiceDetail extends SaleInvoiceDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getUnitPriceAfterDiscount() {
        return $this->unit_price * (1 - $this->discount / 100);
    }

    public function getTotal() {
        return $this->quantity * $this->unitPriceAfterDiscount;
    }
    
    public function getTotalBeforeDiscount() {
        return $this->quantity * $this->unit_price;
    }
    
    public function getPpn()
    {
        if($this->saleInvoiceHeader->is_tax)
            return $this->getTotal() * 10 /100;
        else
            return 0;
    }

}