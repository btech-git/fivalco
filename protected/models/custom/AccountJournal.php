<?php

class AccountJournal extends AccountJournalBase
{
        public $currentSaldo;
        
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
}