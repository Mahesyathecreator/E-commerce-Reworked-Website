<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Mpdf\Mpdf; // <-- tambahkan ini di atas

class DashboardController extends BaseController
{
    // ... fungsi dashboard(), index(), dll tetap ada

    // === TOMBOL PDF DI DASHBOARD ===
    public function export_pdf()
    {
        $period = $this->request->getGet('period') ?? 30;
        $days   = (int)$period;

        $orderModel = new \App\Models\OrderModel();

        // Total revenue & order dalam periode
        $total_revenue = $orderModel
            ->where('status', 'paid')
            ->where('created_at >=', date('Y-m-d', strtotime("-$days days")))
            ->selectSum('total')->first()['total'] ?? 0;

        $total_orders = $orderModel
            ->where('status', 'paid')
            ->where('created_at >=', date('Y-m-d', strtotime("-$days days")))
            ->countAllResults();

        // Data untuk chart
        $raw = $orderModel->select("DATE(created_at) as date, COALESCE(SUM(total),0) as total")
            ->where('status', 'paid')
            ->where('created_at >=', date('Y-m-d', strtotime("-$days days")))
            ->groupBy('DATE(created_at)')
            ->findAll();

        $labels = [];
        $sales  = [];
        $current = new \DateTime(date('Y-m-d', strtotime("-$days days")));
        $end     = new \DateTime('tomorrow');

        while ($current < $end) {
            $dateStr = $current->format('Y-m-d');
            $found   = array_filter($raw, fn($r) => $r['date'] == $dateStr);
            $total   = $found ? reset($found)['total'] : 0;

            $labels[] = $current->format('d M');
            $sales[]  = (float)$total;
            $current->modify('+1 day');
        }

        // Generate chart sebagai gambar (pakai QuickChart.io – gratis & cepat)
        $chartImage = $this->generateChartImage($labels, $sales);

        // Buat PDF dengan mPDF
        $mpdf = new Mpdf([
            'mode'        => 'utf-8',
            'format'      => 'A4',
            'orientation' => 'P',
            'margin_left'   => 15,
            'margin_right'  => 15,
            'margin_top'    => 20,
            'margin_bottom' => 25,
        ]);

        $html = view('admin/pdf_report', [
            'period'        => $period,
            'total_revenue' => $total_revenue,
            'total_orders'  => $total_orders,
            'chartImage'    => $chartImage,
            'date_range'    => "$days hari terakhir (" . date('d M Y', strtotime("-$days days")) . " - " . date('d M Y') . ")"
        ]);

        $mpdf->WriteHTML($html);
        $mpdf->SetTitle('Laporan Penjualan - ' . date('d-m-Y'));
        $mpdf->SetAuthor('Rexbrill Admin');

        // 'D' = force download, 'I' = buka di browser
        return $mpdf->Output('Laporan_Penjualan_' . date('Y-m-d') . '.pdf', 'D');
    }

    // Fungsi bantu: buat chart jadi gambar
    private function generateChartImage($labels, $sales)
    {
        $width  = 800;
        $height = 420;

        $chartUrl = "https://quickchart.io/chart?c=" . urlencode(json_encode([
            'type'    => 'line',
            'data'    => [
                'labels'   => $labels,
                'datasets' => [[
                    'label'           => 'Penjualan (Rp)',
                    'data'            => $sales,
                    'borderColor'     => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'tension'         => 0.4,
                    'fill'            => true,
                    'pointRadius'     => 4,
                ]]
            ],
            'options' => [
                'plugins' => ['legend' => ['display' => false]],
                'scales'  => [
                    'y' => ['beginAtZero' => true],
                    'x' => ['grid' => ['display' => false]]
                ]
            ]
        ])) . "&width=$width&height=$height&format=png";

        return $chartUrl;
    }
}