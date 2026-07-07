<?php

class ProductController extends CrudController {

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

    public function actionCreate() {
        $model = new Product;

        if (isset($_POST['Product'])) {
            $model->attributes = $_POST['Product'];
            if ($model->save())
                $this->redirect(array('view', 'id' => $model->id));
        }

        $this->render('create', array(
            'model' => $model,
        ));
    }

    public function actionUpdate($id) {
        $model = $this->loadModel($id);

        if (isset($_POST['Product'])) {
            $model->attributes = $_POST['Product'];
            if ($model->save())
                $this->redirect(array('view', 'id' => $model->id));
        }

        $this->render('update', array(
            'model' => $model,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $this->loadModel($id)->delete();

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionIndex() {
        $dataProvider = new CActiveDataProvider('Product');
        $this->render('index', array(
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionAdmin() {
        $model = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $model->resetScope()->searchWithPaging();
        $dataProvider->criteria->order = 't.name ASC, t.size ASC';

        $this->render('admin', array(
            'model' => $model,
            'dataProvider' => $dataProvider,
        ));
    }

    public function loadModel($id) {
        $model = Product::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function actionUpload() {
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes.PHPExcel') . DIRECTORY_SEPARATOR . 'IOFactory.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

		set_time_limit(0);
		ini_set('memory_limit', '1024M');
		
        $model = new ImportForm;

        if (isset($_POST['ImportForm'])) {
            $model->attributes = $_POST['ImportForm'];

            $fileUpload = CUploadedFile::getInstance($model, 'file_excel');
            $path = Yii::getPathOfAlias('webroot') . '/FileExcel/' . $fileUpload;
            $fileUpload->saveAs($path);

            if (!file_exists($path))
                die('File could not be found at: ' . $path);

            $objPHPExcel = PHPExcel_IOFactory::load($path);
            $sheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);

            $code = array();
            $quantity = array();
            $price = array();
            $j = 0;
            $count = 1;

            foreach ($sheet as $row) {
                if ($count > 1) {
                    foreach ($row as $key => $val) {
                        if ($key == 'A')
                            $code[$j] = $row[$key];
                        else if ($key == 'B')
                            $quantity[$j] = $row[$key];
                        else if ($key == 'C')
                            $price[$j] = $row[$key];
                    }
                    $j++;
                }
                $count++;
            }

            for ($i = 0; $i < $j; $i++) {

                if ($price[$i] != NULL) {
                    $product = Product::model()->findByAttributes(array('code' => $code[$i]));

                    if ($product) {
                        $inventory = new Inventory();
                        $inventory->transaction_ordinal = 1;
                        $inventory->transaction_month = 8;
                        $inventory->transaction_year = 16;
                        $inventory->date = '2016-08-31';
                        $inventory->transaction_type = 2;
                        $inventory->transaction_subject = 'beginning stock';
                        $inventory->quantity_in = $quantity[$i];
                        $inventory->price = $price[$i];
                        $inventory->product_id = $product->id;
                        $inventory->admin_id = 1;

                        $dbTransaction = Yii::app()->db->beginTransaction();
                        try {
                            $valid = $inventory->save();

                            if ($valid)
                                $dbTransaction->commit();
                            else {
                                Yii::app()->user->setFlash('error', 'Upload failed.');
                                $dbTransaction->rollback();
                            }
                        } catch (Exception $e) {
                            Yii::app()->user->setFlash('error', 'Upload failed.');
                            $dbTransaction->rollback();
                        }
                    }
                }
            }

            unlink($path);
            Yii::app()->user->setFlash('message', 'Upload Successful.');
        }

        $this->render('upload', array('model' => $model));
    }

}
