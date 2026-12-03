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
	
	
}
