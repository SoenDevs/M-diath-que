<?php

namespace Models;

use Exception;
use PDO;

class Membres extends Database {
    private $id;
    private $last_name;
    private $first_name;
    private $email;
    private $phone;
    private $registered_at;
    private $is_active;

    public function getAll()
    {
        $sql = $this->db->prepare("SELECT *, IF(is_active = 1, 'Actif', 'Inactif') AS statut 
        FROM members");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllActif()
    {
        $sql = $this->db->prepare("SELECT * FROM members WHERE is_active = 1 ORDER BY registered_at DESC");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setId($value)
    {
        if (empty($value))
            throw new Exception('Id obligatoire !');
        $this->id = $value;
    }


    public function getOne()
    {
        $sql = $this->db->prepare('SELECT * from members WHERE id = :id');
        $sql->bindValue(':id', $this->id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
}
