<?php
class Database {
    private $db;

    public function __construct() {
        $this->db = new PDO('sqlite:film.db');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->createTable();
    }

    private function createTable() {
        $sql = "
            CREATE TABLE IF NOT EXISTS film (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                judul TEXT NOT NULL,
                genre TEXT NOT NULL,
                tahun INTEGER NOT NULL
            )
        ";
        $this->db->exec($sql);
    }

    public function getAllFilms() {
        $stmt = $this->db->query("SELECT * FROM film");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
