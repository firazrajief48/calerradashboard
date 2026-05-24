<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📊 Progres BMI Saya</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">📊 Progres BMI Saya</h1>
            <p class="text-gray-600">Pantau perjalanan kesehatan Anda dari waktu ke waktu</p>
        </div>

        <!-- Statistik Cards -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl mb-2">📈</div>
                <h3 class="text-sm font-semibold text-gray-700">Total Check</h3>
                <p class="text-2xl font-bold text-blue-600">{{ $stats['total_entries'] }}</p>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl mb-2">🏁</div>
                <h3 class="text-sm font-semibold text-gray-700">Berat Awal</h3>
                <p class="text-xl font-bold text-green-600">{{ $stats['berat_awal'] }} kg</p>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl mb-2">🎯</div>
                <h3 class="text-sm font-semibold text-gray-700">Berat Terkini</h3>
                <p class="text-xl font-bold text-purple-600">{{ $stats['berat_akhir'] }} kg</p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl mb-2">📊</div>
                <h3 class="text-sm font-semibold text-gray-700">BMI Terkini</h3>
                <p class="text-xl font-bold text-indigo-600">{{ number_format($stats['bmi_akhir'], 1) }}</p>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl mb-2">
                    @if($stats['trend'] == 'naik') 📈
                    @elseif($stats['trend'] == 'turun') 📉
                    @else ➡️ @endif
                </div>
                <h3 class="text-sm font-semibold text-gray-700">Perubahan</h3>
                <p class="text-lg font-bold {{ $stats['perubahan_berat'] > 0 ? 'text-red-500' : ($stats['perubahan_berat'] < 0 ? 'text-green-500' : 'text-gray-500') }}">
                    {{ $stats['perubahan_berat'] > 0 ? '+' : '' }}{{ number_format($stats['perubahan_berat'], 1) }} kg
                </p>
            </div>
        </div>

        <!-- Filter -->
        <div class="flex justify-between items-center mb-6">
            <form method="GET" class="flex items-center space-x-4">
                <select name="periode" onchange="this.form.submit()" class="bg-white border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    <option value="7" {{ request('periode') == '7' ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="30" {{ request('periode') == '30' ? 'selected' : '' }}>30 Hari Terakhir</option>
                    <option value="90" {{ request('periode') == '90' ? 'selected' : '' }}>90 Hari Terakhir</option>
                    <option value="365" {{ request('periode') == '365' ? 'selected' : '' }}>1 Tahun Terakhir</option>
                </select>
            </form>
            
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded-lg text-sm">
                💡 Data otomatis tersimpan setiap kali Anda cek BMI
            </div>
        </div>

        <!-- Chart Container -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">📊 Grafik Progres Berat Badan & BMI</h2>
            
            @if(count($chartData['labels']) > 0)
                <div class="relative h-96">
                    <canvas id="progressChart"></canvas>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-6xl mb-4">📊</div>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum Ada Data Progres</h3>
                    <p class="text-gray-500 mb-4">Cek BMI Anda terlebih dahulu untuk melihat grafik progress yang menakjubkan!</p>
                    <a href="{{ url('/') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                        🚀 Cek BMI Sekarang
                    </a>
                </div>
            @endif
        </div>

        <!-- Back to Dashboard -->
        <div class="text-center">
            <a href="{{ url('/form-nutrisi') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                🏠 Kembali ke Dashboard
            </a>
        </div>
    </div>

    @if(count($chartData['labels']) > 0)
    <script>
        const ctx = document.getElementById('progressChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                    label: '🏋️ Berat Badan (kg)',
                    data: @json($chartData['berat_badan']),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y'
                }, {
                    label: '📊 BMI',
                    data: @json($chartData['bmi']),
                    borderColor: 'rgb(147, 51, 234)',
                    backgroundColor: 'rgba(147, 51, 234, 0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    x: {
                        display: true,
                        title: {
                            display: true,
                            text: '📅 Tanggal'
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: '🏋️ Berat Badan (kg)'
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: '📊 BMI'
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: '📈 Perjalanan Kesehatan Anda'
                    }
                }
            }
        });
    </script>
    @endif

    @if(session('success'))
        <script>
            alert('{{ session('success') }}');
        </script>
    @endif
</body>
</html> berat badan di pagi hari sebelum makan</li>
                                <li>• Gunakan timbangan yang sama setiap kali</li>
                                <li>• Ukur tinggi badan tanpa alas kaki</li>
                                <li>• Catat data secara konsisten untuk hasil terbaik</li>
                            </ul>
                        </div>
                    </div>
                </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>