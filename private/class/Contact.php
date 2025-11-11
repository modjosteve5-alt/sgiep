<?php
// private/class/Contact.php
// Modèle simple pour contacts / clients / fournisseurs
class Contact {
    protected $db;
    public function __construct(PDO $db){ $this->db = $db; }

    public function create(array $data){
        $sql = "INSERT INTO contacts (type,name,email,phone,address,fiscal_number) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$data['type'],$data['name'],$data['email'],$data['phone'],$data['address'],$data['fiscal_number']]);
    }

    public function list($type=null) {
        if ($type) {
            $sql = "SELECT * FROM contacts WHERE type = ? ORDER BY name";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$type]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        $sql = "SELECT * FROM contacts ORDER BY name";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
