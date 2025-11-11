<?php
// private/class/Salary.php
// Modèle minimal pour la gestion des salaires
class Salary {
    protected $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function create($user_id, $base_salary, $bonus, $month) {
        $sql = "INSERT INTO salaries (user_id, base_salary, bonus, month) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$user_id, $base_salary, $bonus, $month]);
    }

    public function listByMonth($month) {
        $sql = "SELECT s.* FROM salaries s WHERE month = ? ORDER BY s.user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$month]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
