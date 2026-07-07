<?php

class SaleDetail extends SaleDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }
    
    public function getTotal() {
        return $this->quantity * $this->unit_price;
    }

    public function getTotalAfterDiscount() {
        return $this->quantity * $this->unit_price * (1 - $this->discount) * 100 ;
    }

}