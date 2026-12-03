<?php

namespace Models;

use Exception;
use PDO;

class Database
{
	private static $instance = null;

	protected $db;

	public function __construct()
	{
		$this->db = self::getInstance();
	}

	public static function getInstance()
	{
		if (self::$instance === null) {
			try {
				self::$instance = new PDO(
					'mysql:host=mysql;dbname=database;charset=utf8mb4',
					'user',
					'password',
					[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
				);
			} catch (Exception $e) {
				die('Erreur : ' . $e->getMessage());
			}
		}

		return self::$instance;
	}
}
