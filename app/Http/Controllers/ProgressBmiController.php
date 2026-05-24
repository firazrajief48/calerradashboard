<?php

namespace App\Http\Controllers;

use App\Models\ProgressBmi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProgressBmiController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        
        // Ambil parameter filter (default 30 hari terakhir)
        $periode = $request->get('periode', '30');
        $startDate = Carbon::now()->subDays($periode);
        
        // Ambil data progres user berdasarkan created_at
        $progressData = ProgressBmi::forUser($userId)
            ->dateRange($startDate, Carbon::now())
            ->orderBy('created_at', 'asc')
            ->get();

        // Format data untuk chart
        $chartData = $this->formatChartData($progressData);
        
        // Statistik singkat
        $stats = $this->getProgressStats($progressData);

        return view('progress', compact('chartData', 'stats', 'periode'));
    }

    private function formatChartData($progressData)
    {
        return [
            'labels' => $progressData->map(function($item) {
                return $item->created_at->format('d/m H:i'); // Tampilkan tanggal + jam
            })->toArray(),
            'berat_badan' => $progressData->pluck('berat_badan')->toArray(),
            'bmi' => $progressData->pluck('bmi')->toArray(),
            'kategori' => $progressData->pluck('kategori')->toArray(),
            'dates' => $progressData->map(function($item) {
                return $item->created_at->format('d M Y, H:i');
            })->toArray()
        ];
    }

    private function getProgressStats($progressData)
    {
        if ($progressData->isEmpty()) {
            return [
                'total_entries' => 0,
                'berat_awal' => 0,
                'berat_akhir' => 0,
                'bmi_awal' => 0,
                'bmi_akhir' => 0,
                'perubahan_berat' => 0,
                'perubahan_bmi' => 0,
                'trend' => 'stable'
            ];
        }

        $dataAwal = $progressData->first();
        $dataAkhir = $progressData->last();
        
        $perubahanBerat = $dataAkhir->berat_badan - $dataAwal->berat_badan;
        $perubahanBmi = $dataAkhir->bmi - $dataAwal->bmi;

        return [
            'total_entries' => $progressData->count(),
            'berat_awal' => $dataAwal->berat_badan,
            'berat_akhir' => $dataAkhir->berat_badan,
            'bmi_awal' => $dataAwal->bmi,
            'bmi_akhir' => $dataAkhir->bmi,
            'perubahan_berat' => $perubahanBerat,
            'perubahan_bmi' => $perubahanBmi,
            'trend' => $perubahanBerat > 0 ? 'naik' : ($perubahanBerat < 0 ? 'turun' : 'stabil')
        ];
    }
}