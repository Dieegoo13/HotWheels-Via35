<?php 

namespace App\Models; 

use Config\Database;  
use PDO;

class Piloto {

    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function getByEquipeId($equipe_id)
    {
        $query = "
            SELECT 
                p.*,
                c.nome AS carro_nome,
                c.imagem AS carro_imagem
            FROM tb_pilotos p
            LEFT JOIN tb_carros c ON p.carro_id = c.id
            WHERE p.equipe_id = :equipe_id
            ORDER BY p.id ASC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':equipe_id', $equipe_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getById($id)
    {
        $query = "
            SELECT 
                p.*,
                e.nome AS equipe_nome,
                c.nome AS carro_nome
            FROM tb_pilotos p
            LEFT JOIN tb_equipes e ON p.equipe_id = e.id
            LEFT JOIN tb_carros c ON p.carro_id = c.id
            WHERE p.id = :id
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
