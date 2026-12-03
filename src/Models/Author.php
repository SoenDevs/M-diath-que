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
        $queryExecute = $this->db->prepare(
            "SELECT * FROM authors ORDER BY last_name ASC",
        );
        $queryExecute->execute();
        return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setLastName(string $value)
    {
        if (empty($value)) throw new Exception("Nom obligatoire.");
        if (mb_strlen($value) < 2 || mb_strlen($value) > 100) throw new Exception("Le nom doit faire entre 2 et 100 caractères.");
        $this->last_name = $value;
    }

    public function setFirstName(string $value)
    {
        if (empty($value)) throw new Exception("Prénom obligatoire.");
        if (mb_strlen($value) < 2 || mb_strlen($value) > 100) throw new Exception("Le prénom doit faire entre 2 et 100 caractères.",);
        $this->first_name = $value;
    }

    public function setNationality(string $value)
    {
        if (empty($value)) throw new Exception("Nationalité obligatoire.");
        if (mb_strlen($value) > 80) throw new Exception("La nationalité fait 80 caractères maximum.");
        $this->nationality = $value;
    }

    public function setBirth(string $value)
    {
        $year = filter_var(trim($value), FILTER_VALIDATE_INT);
        if ($year === false) throw new Exception("L'année de naissance doit être un nombre entier.", );
        if ($year < 1800 || $year > (int) date("Y")) throw new Exception("L'année doit être comprise entre 1800 et " . date("Y") . ".",);
        $this->birth_year = $year;
    }

    public function addAuthor()
    {
        $sql = $this->db->prepare("INSERT INTO authors(`last_name`, `first_name`, `nationality`, `birth_year`) VALUE (:last_name, :first_name, :nationality, :birth_year)");
        $sql->bindValue(':last_name', $this->last_name, PDO::PARAM_STR);
        $sql->bindValue(':first_name', $this->first_name, PDO::PARAM_STR);
        $sql->bindValue(':nationality', $this->nationality, PDO::PARAM_STR);
        $sql->bindValue(':birth_year', $this->birth_year, PDO::PARAM_STR);
        $sql->execute();
    }
}
