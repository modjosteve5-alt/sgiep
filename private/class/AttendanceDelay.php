<?php
// private/class/AttendanceDelay.php
// Modèle minimal pour retards de présence
class AttendanceDelay {
    protected $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function add($user_id, $date, $minutes, $reason='') {
        $sql = "INSERT INTO attendance_delays (user_id, date, minutes_delay, reason) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$user_id, $date, $minutes, $reason]);
    }

    public function listForUser($user_id) {
        $sql = "SELECT * FROM attendance_delays WHERE user_id = ? ORDER BY date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
