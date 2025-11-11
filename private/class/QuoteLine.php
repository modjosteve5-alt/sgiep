<?php
// private/class/QuoteLine.php
// Lignes d'un devis avec multiplicateur (jours, participants, custom)
class QuoteLine {
    protected $db;
    public function __construct(PDO $db){ $this->db = $db; }

    public function addLine($quote_id, $product, $unit_price, $quantity = 1, $multiplier_type='none', $multiplier_value=1, $description='') {
        $line_total = $unit_price * $quantity * (float)$multiplier_value;
        $sql = "INSERT INTO quote_lines (quote_id, product, description, unit_price, quantity, multiplier_type, multiplier_value, line_total)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quote_id, $product, $description, $unit_price, $quantity, $multiplier_type, $multiplier_value, $line_total]);
    }

    public function listForQuote($quote_id) {
        $sql = "SELECT * FROM quote_lines WHERE quote_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$quote_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
