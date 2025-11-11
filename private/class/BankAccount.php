<?php
// private/class/BankAccount.php
class BankAccount {
    protected $db;
    public function __construct(PDO $db){ $this->db = $db; }

    public function create($name, $account_number, $bank_name, $currency='EUR') {
        $sql = "INSERT INTO bank_accounts (name, account_number, bank_name, currency) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$name, $account_number, $bank_name, $currency]);
    }

    public function list(){ 
        $sql = "SELECT * FROM bank_accounts ORDER BY name";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
