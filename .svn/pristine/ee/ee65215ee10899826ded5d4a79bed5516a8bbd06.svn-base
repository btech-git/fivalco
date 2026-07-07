<?php

class TaxNumberController extends CrudController {

    public $layout = '//layouts/column2';

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'create'
                || $filterChain->action->id === 'update'
                || $filterChain->action->id === 'admin'
                || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('master') ))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('administrator')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionView($id) {
        $this->render('view', array(
            'model' => $this->loadModel($id),
        ));
    }

    public function actionUpdate($id) {
        $model = $this->loadModel($id);

        if (isset($_POST['TaxNumber'])) {
//			$model->attributes = $_POST['TaxNumber'];
            $taxNumberStart = $_POST['TaxNumber']['taxNumberStart'];
//            $taxNumberEnd = $_POST['TaxNumber']['taxNumberEnd'];

            $model->cn_constant_start = $taxNumberStart;
//            $model->cn_constant_end = substr($taxNumberEnd, 0, 4);

//            $model->cn_ordinal_start =$taxNumberEnd;
//            $model->cn_ordinal_end = (int) substr($taxNumberEnd, 4, 4);

            if ($model->save())
                $this->redirect(array('view', 'id' => $id));
        }

        $this->render('update', array(
            'model' => $model,
        ));
    }

    public function actionAdmin() {
        $model = new TaxNumber('search');
        $model->unsetAttributes();
        if (isset($_GET['TaxNumber']))
            $model->attributes = $_GET['TaxNumber'];

        $this->render('admin', array(
            'model' => $model,
        ));
    }

    public function loadModel($id) {
        $model = TaxNumber::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

}
