<?php
// hotwheels/app/Models/Carro.php

namespace App\Models;

use Config\Database;
use PDO;

class Carro
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }


    public function getByEquipeId($equipe_id)
    {
        $query = "
            SELECT 
                c.*,
                e.nome AS equipe_nome,
                e.cor_principal AS equipe_cor
            FROM tb_carros c
            LEFT JOIN tb_equipes e ON c.equipe_id = e.id
            WHERE c.equipe_id = :equipe_id
            ORDER BY c.id ASC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':equipe_id', $equipe_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getAll()
    {
        $query = "
            SELECT 
                c.*,
                e.nome AS equipe_nome,
                e.logo AS equipe_logo,
                e.cor_principal AS equipe_cor,
                e.slug AS equipe_slug
            FROM tb_carros c
            LEFT JOIN tb_equipes e ON c.equipe_id = e.id
            ORDER BY e.id, c.id
        ";
        
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getById($id)
    {
        $query = "
            SELECT 
                c.*,
                e.nome AS equipe_nome,
                e.logo AS equipe_logo,
                e.cor_principal AS equipe_cor
            FROM tb_carros c
            LEFT JOIN tb_equipes e ON c.equipe_id = e.id
            WHERE c.id = :id
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function countByEquipeId($equipe_id)
    {
        $query = "SELECT COUNT(*) as total FROM tb_carros WHERE equipe_id = :equipe_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':equipe_id', $equipe_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}