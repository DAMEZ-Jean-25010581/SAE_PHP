<?php

namespace routes;

use routes\base\Route;
use Utils\SessionHelpers;

class Web
{
    public function __construct()
    {
        Route::add('/', function () {
            (new \SAE_PHP\controllers\HomeController())->execute();
        });

        Route::add('/home', function () {
            (new \SAE_PHP\controllers\HomeController())->execute();
        });

        Route::add('/login', function () {
            (new \SAE_PHP\controllers\LoginController())->execute();
        }, ['GET', 'POST']);

        Route::add('/register', function () {
            (new \SAE_PHP\controllers\RegisterController())->execute();
        }, ['GET', 'POST']);

        Route::add('/logout', function () {
            (new \SAE_PHP\controllers\LogoutController())->execute();
        }, ['POST']);

        Route::add('/forgot_password', function () {
            (new \SAE_PHP\controllers\ForgotPasswordController())->execute();
        }, ['GET', 'POST']);

        Route::add('/reset_password', function () {
            (new \SAE_PHP\controllers\ResetPasswordController())->execute();
        }, ['GET', 'POST']);

        Route::add('/account', function () {
            (new \SAE_PHP\controllers\AccountController())->execute();
        }, ['GET', 'POST']);

        Route::add('/a-propos', function () {
            (new \SAE_PHP\controllers\AProposController())->execute();
        });

        Route::add('/contact', function () {
            (new \SAE_PHP\controllers\ContactController())->contact();
        }, ['GET', 'POST']);

        Route::add('/mentions-legales', function () {
            (new \SAE_PHP\controllers\MentionsLegalesController())->execute();
        });

        Route::add('/plan-site', function () {
            (new \SAE_PHP\controllers\PlanSiteController())->execute();
        });

        Route::add('/plan-du-site', function () {
            (new \SAE_PHP\controllers\PlanSiteController())->execute();
        });

        Route::add('/course', function () {
            (new \SAE_PHP\controllers\CourseController())->execute();
        }, ['GET', 'POST']);
    }
}