<?php

namespace Models;

use Exception;
use PDO;

class Author extends Database
{
	private $id;
	private $last_name;
	private $first_name;
    private $nationality;
    private $birth_year;

	public function getAll()
	{
        $queryExecute = $this->db->prepare('SELECT * FROM authors ORDER BY last_name ASC');
		$queryExecute->execute();
        return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
	}
	
	
}
