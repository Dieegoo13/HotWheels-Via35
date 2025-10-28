<?php 

namespace App\Models; 

use Config\Database;  
use PDO;

class Equipe {

    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function getAll(){
        $query = "SELECT * FROM tb_equipes";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM tb_equipes WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function getBySlug($slug)
    {
        $query = "SELECT * FROM tb_equipes WHERE slug = :slug";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':slug', $slug);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}
