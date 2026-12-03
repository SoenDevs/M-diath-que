<?php

namespace Models;

use Exception;
use PDO;

class Category extends Database
{
	private $id;
	private $name;
	private $description;

	public function getAll()
	{
        $queryExecute = $this->db->prepare('SELECT * FROM categories');
		$queryExecute->execute();
        return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}

	public function get()
	{
        $queryExecute = $this->db->prepare('SELECT * FROM categories WHERE id = :id');
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
		$queryExecute->execute();
        return $queryExecute->fetch(PDO::FETCH_ASSOC);
	}
	
	public function setName(string $value)
	{   
	    if (empty($value)) throw new Exception('Nom vide interdit.');
        if (\strlen($value) < 5 || \strlen($value) > 100) throw new Exception('Nom doit être compris entre 5 & 100.');
        $this->name = $value;
	}
	
	public function setDesc(string $value)
	{
        if (empty($value)) throw new Exception('Description vide interdite.');
        if (\strlen($value) < 5 || \strlen($value) > 255) throw new Exception('Desciption doit être compris entre 5 & 255.');
        $this->description = $value;
	}

	public function addCat()
	{
        $sql = $this->db->prepare('INSERT INTO categories(`name`, `description`) VALUES (:name, :description)');
        $sql->bindValue(':name', $this->name, PDO::PARAM_STR);
        $sql->bindValue(':description', $this->description, PDO::PARAM_STR);
        $sql->execute();
	}

	public function setId(int $value)
	{
        if (empty($value)) throw new Exception('Vous devez mettre un ID !');
        $this->id = $value;
	}

	public function update()
	{
        $sql = $this->db->prepare('UPDATE categories SET `name` = :name, `description` = :description WHERE id = :id');
        $sql->bindValue(':name', $this->name, PDO::PARAM_STR);
        $sql->bindValue(':description', $this->description, PDO::PARAM_STR);
        $sql->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sql->execute();
	}

	public function countBooks()
	{
        $sql = $this->db->prepare('SELECT COUNT(*) FROM books WHERE category_id = :id');
        $sql->bindValue(':id', $this->id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchColumn();
	}

	public function delete()
	{
        $sql = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        $sql->bindValue(':id', $this->id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->rowCount();
	}
}
