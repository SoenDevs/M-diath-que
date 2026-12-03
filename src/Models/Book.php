<?php

namespace Models;

use ErrorException;
use Exception;
use PDO;

class Book extends Database {
    private $id;
    private $title;
    private $isbn;
    private $publication_year;
    private $page_count;
    private $price;
    private $is_available;
    private $category_id;
    private $author_id;

    public function getAll()
    {
        $sql = $this->db->prepare("SELECT *, IF (is_available = 1, 'Disponible', 'Indisponible') as statut 
        FROM books");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAllAvailable()
    {
        $sql = $this->db->prepare("SELECT *, IF (is_available = 1, 'Disponible', 'Indisponible') as statut 
        FROM books WHERE is_available = 1");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentBook()
    {
        $sql = $this->db->prepare('SELECT * FROM books ORDER BY publication_year DESC LIMIT 5');
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLowPrice()
    {
        $sql = $this->db->prepare('SELECT * FROM books WHERE price<=15 ORDER BY price ASC');
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setId($value)
    {
        if (empty($value)) throw new Exception('Vous devez mettre un ID !');
        $this->id = $value;
    }

    public function get()
    {
        $sql = $this->db->prepare('SELECT * FROM books WHERE id = :id');
        $sql->bindValue(':id', $this->id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
}