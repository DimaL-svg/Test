<?php
require_once 'UserModel.php';

class UserModel extends Model {
    public function __construct() {
        parent::__construct('users'); 
    }

  
    public function getUserByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
