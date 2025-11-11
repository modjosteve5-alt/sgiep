<?php
// private/class/SalesController.php
require_once __DIR__ . '/Quote.php';
require_once __DIR__ . '/QuoteLine.php';

class SalesController {
    protected $db;
    protected $quoteModel;
    protected $lineModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->quoteModel = new Quote($db);
        $this->lineModel = new QuoteLine($db);
    }

    public function newQuoteForm() {
        include __DIR__ . '/../../pages/form/new_quote.php';
    }

    public function createQuote($post) {
        $contact_id = !empty($post['contact_id']) ? $post['contact_id'] : null;
        $quoteId = $this->quoteModel->create($contact_id);
        if (!empty($post['lines']) && is_array($post['lines'])) {
            foreach ($post['lines'] as $l) {
                $product = $l['product'] ?? '';
                $unit_price = (float)($l['unit_price'] ?? 0);
                $quantity = (int)($l['quantity'] ?? 1);
                $multiplier_type = $l['multiplier_type'] ?? 'none';
                $multiplier_value = is_numeric($l['multiplier_value']) ? $l['multiplier_value'] : 1;
                $description = $l['description'] ?? '';
                $this->lineModel->addLine($quoteId, $product, $unit_price, $quantity, $multiplier_type, $multiplier_value, $description);
            }
        }
        header('Location: /?page=quote&id=' . $quoteId);
        exit;
    }
}
