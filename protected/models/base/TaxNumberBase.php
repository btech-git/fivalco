<?php

/**
 * @property integer $id
 * @property string $cn_constant_start
 * @property integer $cn_ordinal_start
 * @property string $cn_constant_end
 * @property integer $cn_ordinal_end
 */
class TaxNumberBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblfl_tax_number';
	}

	public function rules()
	{
		return array(
			array('cn_constant_start, cn_ordinal_start, cn_constant_end, cn_ordinal_end', 'required'),
			array('cn_ordinal_start, cn_ordinal_end', 'numerical', 'integerOnly'=>true),
			array('cn_constant_start, cn_constant_end', 'length', 'max'=>20),
			// The following rule is used by search().
			array('id, cn_constant_start, cn_ordinal_start, cn_constant_end, cn_ordinal_end', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_constant_start' => 'Cn Constant Start',
			'cn_ordinal_start' => 'Cn Ordinal Start',
			'cn_constant_end' => 'Cn Constant End',
			'cn_ordinal_end' => 'Cn Ordinal End',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_constant_start', $this->cn_constant_start, true);
		$criteria->compare('t.cn_ordinal_start', $this->cn_ordinal_start);
		$criteria->compare('t.cn_constant_end', $this->cn_constant_end, true);
		$criteria->compare('t.cn_ordinal_end', $this->cn_ordinal_end);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
