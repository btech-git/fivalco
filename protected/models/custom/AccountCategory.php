<?php

class AccountCategory extends AccountCategoryBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getBalanceTotal($startDate, $endDate)
	{
		$balanceTotal = 0.00;

		foreach ($this->accounts as $account)
			$balanceTotal += $account->getBalanceTotal($startDate, $endDate);

		return $balanceTotal;
	}
        
        public function searchWithPaging()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.account_category_id', $this->account_category_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']),
                    ),
                ));
	}
}