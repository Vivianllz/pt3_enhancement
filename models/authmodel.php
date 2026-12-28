<?php

class AuthModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // 按员工编号查出一条记录（里面带着密码指纹和角色）
    public function findByNum($staffNum) {
        $sql = "SELECT * FROM tbl_staffs_a215514 WHERE fld_staff_num = :staff_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $staffNum, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
