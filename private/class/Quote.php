<?php
// private/class/Quote.php
// Modèle minimal pour devis
class Quote {
    protected $db;
    public function __construct(PDO $db){ $this->db = $db; }

    public function create($contact_id, $reference = null) {
        if (!$reference) $reference = 'Q'.time();
        $sql = "INSERT INTO quotes (reference, contact_id) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$reference, $contact_id]);
        return $this->db->lastInsertId();
    }

    public function get($id) {
        $sql = "SELECT * FROM quotes WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listAll() {
        $sql = "SELECT * FROM quotes ORDER BY created_at DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
