<?php

class DashboardModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // 分析一：畅销商品（按销售数量排名，附销售额）
    public function getBestSellingProducts() {
        $sql = "SELECT p.fld_product_num,
                       p.fld_product_name,
                       SUM(d.fld_order_detail_quantity) AS total_qty,
                       ROUND(SUM(d.fld_order_detail_quantity * p.fld_product_price), 2) AS total_sales
                FROM tbl_orders_details_a215514 d
                JOIN tbl_products_a215514 p ON p.fld_product_num = d.fld_product_num
                GROUP BY p.fld_product_num, p.fld_product_name
                ORDER BY total_qty DESC, total_sales DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 分析二：员工销售表现（订单数 + 总销售额，按销售额排名）
    public function getStaffSales() {
        $sql = "SELECT s.fld_staff_num,
                       s.fld_staff_name,
                       COUNT(DISTINCT o.fld_order_num) AS total_orders,
                       ROUND(SUM(d.fld_order_detail_quantity * p.fld_product_price), 2) AS total_sales
                FROM tbl_orders_a215514 o
                JOIN tbl_staffs_a215514 s ON s.fld_staff_num = o.fld_staff_num
                JOIN tbl_orders_details_a215514 d ON d.fld_order_num = o.fld_order_num
                JOIN tbl_products_a215514 p ON p.fld_product_num = d.fld_product_num
                GROUP BY s.fld_staff_num, s.fld_staff_name
                ORDER BY total_sales DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
