<?php

class TaxNumber extends TaxNumberBase
{
    
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getTaxNumberStart()
        {
            return $this->cn_constant_start ;
        }
        
        public function getTaxNumberEnd()
        {
            return $this->cn_constant_end . $this->cn_ordinal_end;
        }
}