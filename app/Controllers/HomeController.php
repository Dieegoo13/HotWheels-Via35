<?php

namespace App\Controllers;

use Core\Action;
use App\Models\Equipe;

class HomeController extends Action
{
    public function index()
    {
        $equipes = (new Equipe())->getAll();

        $this->render('home/index', [
            'equipes' => $equipes,
            'pageTitle' => 'Home - Hot Wheels Via 35',
            'pageCSS' => 'home',
            'pageJS' => 'carrossel'
        ], 'default');
    }
}