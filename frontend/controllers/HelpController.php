<?php

namespace frontend\controllers;

use yii\web\Controller;

class HelpController extends Controller
{
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    public function actionAccountSettings()
    {
        return $this->render('accountSettings');
    }

    public function actionLoginAndSecurity(){
        return $this->render('loginAndSecurity');
    }

}