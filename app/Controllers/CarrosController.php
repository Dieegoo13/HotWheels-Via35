<?php 

namespace App\Controllers;

use Core\Action;
use App\Models\Equipe;
use App\Models\Carro;


class CarroController extends Action{

    public function index(){

        $carros = (new Carro())->getAll();


        $equipes = (new Equipe()) -> getAll();
        $this->render('carro/index', [
            'carros' => $carros,
            'equipes' => $equipes
        ], 'default'
        );

    }



}



?>