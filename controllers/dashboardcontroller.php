<?php

require_once 'core/gemini.php';

class DashboardController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("dashboardmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Dashboard 属于管理分析页面，只允许 Admin 访问
        $this->requireRole(['Admin']);
    }

    public function index() {
        // 1. 从数据库取真实历史数据
        $bestSellers = $this->model->getBestSellingProducts();
        $staffSales  = $this->model->getStaffSales();

        // 2. 把真实数字交给 Gemini 生成解读
        $bestAnalysis  = geminiGenerate($this->buildBestSellerPrompt($bestSellers));
        $staffAnalysis = geminiGenerate($this->buildStaffPrompt($staffSales));

        // 3. 传给视图渲染
        $this->view("dashboard", [
            "bestSellers"   => $bestSellers,
            "staffSales"    => $staffSales,
            "bestAnalysis"  => $bestAnalysis,
            "staffAnalysis" => $staffAnalysis
        ]);
    }

    // 主题 b：畅销商品分析用的 prompt
    private function buildBestSellerPrompt($rows) {
        $top = array_slice($rows, 0, 10);

        $lines = [];
        foreach ($top as $row) {
            $lines[] = "- {$row['fld_product_num']} {$row['fld_product_name']}: "
                     . "{$row['total_qty']} units sold, revenue $"
                     . number_format((float)$row['total_sales'], 2);
        }
        $data = implode("\n", $lines);

        return "You are a business analyst for Keycap Store, a bicycle retail store.\n"
             . "Below is REAL data queried from the store database: products ranked by total units sold, aggregated from all order details.\n\n"
             . "Top 10 products by units sold:\n"
             . $data . "\n\n"
             . "Write 4 to 5 short sentences of plain English analysis (no markdown, no bullet points) covering:\n"
             . "1) which product is the best seller and how big its lead is;\n"
             . "2) the overall demand pattern across the ranked products;\n"
             . "3) which products are underperforming;\n"
             . "4) one concrete restocking recommendation.\n"
             . "Use ONLY the numbers given above. Do not invent or estimate any figure.";
    }

    // 主题 d：员工销售表现分析用的 prompt
    private function buildStaffPrompt($rows) {
        $lines = [];
        foreach ($rows as $row) {
            $lines[] = "- {$row['fld_staff_num']} {$row['fld_staff_name']}: "
                     . "{$row['total_orders']} orders, total sales $"
                     . number_format((float)$row['total_sales'], 2);
        }
        $data = implode("\n", $lines);

        return "You are a business analyst for Keycap Store, a bicycle retail store.\n"
             . "Below is REAL data queried from the store database: each staff member's number of orders handled and total sales value generated.\n\n"
             . "Staff performance:\n"
             . $data . "\n\n"
             . "Write 4 to 5 short sentences of plain English analysis (no markdown, no bullet points) covering:\n"
             . "1) which staff member leads in sales and by how much;\n"
             . "2) how concentrated the sales are among the staff;\n"
             . "3) how order volume relates to sales value;\n"
             . "4) one operational recommendation for the team.\n"
             . "Use ONLY the numbers given above. Do not invent or estimate any figure.";
    }
}
