<?php

namespace App\Controllers;

use Core\Action;
use App\Models\Equipe;
use App\Models\Carro;
use App\Models\Piloto;


class EquipesController extends Action{

    public function detalhes($slug){

        $equipeModel = new Equipe();
        $equipe = $equipeModel->getBySlug($slug);


        if (!$equipe) {

            http_response_code(404);
            echo "<h1>Equipe não encontrada!</h1>";
            echo "<p>A equipe '<strong>{$slug}</strong>' não existe.</p>";
            echo "<a href='/'>Voltar para Home</a>";
            return;
        }

        $carros = (new Carro())->getByEquipeId($equipe['id']);
        $pilotos = (new Piloto())->getByEquipeId($equipe['id']);

        $this->render('equipes/detalhes', [
            'equipe' => $equipe,
            'carros' => $carros,
            'pilotos' => $pilotos
        ], 'equipe');

    }

}





?>