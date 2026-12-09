<?php
/** Base Model — holds the shared PDO connection. */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        require_once __DIR__ . '/../config/database.php';
        $this->db = Database::getConnection();
    }
}