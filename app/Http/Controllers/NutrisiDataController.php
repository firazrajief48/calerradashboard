<?php

namespace App\Http\Controllers;

use App\Models\NutrisiData;
use App\Models\ProgressBmi; // TAMBAHAN
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // TAMBAHAN

class NutrisiDataController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'usia' => 'required|numeric',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'jenis_kelamin' => 'required',
            'tujuan_diet' => 'required',
            'tingkat_aktivitas' => 'required',
        ]);

        $bmi = $data['berat_badan'] / pow($data['tinggi_badan'] / 100, 2);
        
        // Logic kategori (sama seperti sebelumnya)
        if ($bmi < 18.5) {
            $kategori = '🌱 Kurus';
            $rekomendasi = '💪 Saatnya membangun fondasi tubuh yang lebih kuat! Berat badan Anda saat ini membutuhkan perhatian khusus. Mari tingkatkan asupan kalori secara cerdas dan konsisten, sambil memfokuskan diri pada pembentukan massa otot melalui latihan beban yang terstruktur. Perubahan positif dimulai dari langkah kecil hari ini!';
            $nutrisi = '🥑 Sahabat nutrisi terbaik Anda: alpukat creamy, kacang-kacangan renyah, daging tanpa lemak yang lezat, susu full cream yang kaya, plus karbohidrat pintar seperti nasi merah dan roti gandum utuh. Jangan lupa camilan power seperti granola crunchy atau smoothie selai kacang yang menggugah selera!';
        } elseif ($bmi >= 18.5 && $bmi < 25) {
            $kategori = '✨ Ideal';
            $rekomendasi = '🎉 Luar biasa! Anda telah mencapai zona emas kesehatan tubuh! Berat badan Anda berada pada titik sempurna yang diimpikan banyak orang. Kini tantangannya adalah mempertahankan pencapaian istimewa ini dengan konsistensi gaya hidup sehat yang sudah Anda jalani.';
            $nutrisi = '🌈 Formula piring sehat Anda: setengah piring dipenuhi sayuran berwarna-warni & buah segar, seperempat bagian protein berkualitas tinggi (ayam tanpa kulit yang tender, ikan segar, tahu dan tempe premium), plus seperempat karbohidrat cerdas (nasi merah aromatik, kentang rebus yang lembut). Hindari jebakan makanan ultra-proses dan jaga tubuh tetap terhidrasi optimal!';
        } else {
            $kategori = '⚡ Perlu Perhatian';
            $rekomendasi = '🚀 Waktunya transformasi dimulai! Tubuh Anda sedang memberi sinyal untuk kembali ke zona nyaman yang lebih sehat. Ini bukan tentang diet ekstrem, tapi tentang perubahan gaya hidup yang berkelanjutan. Mari mulai dengan aktivitas menyenangkan seperti jalan santai, berenang refreshing, atau bersepeda menikmati udara segar!';
            $nutrisi = '🥗 Strategi nutrisi pintar: kurangi secara bertahap makanan tinggi lemak jenuh dan gula tersembunyi seperti gorengan crispy, kue manis, dan minuman bergula. Gantikan dengan sayuran hijau segar, buah berserat tinggi yang memuaskan (apel crispy, pir juicy), protein ramping berkualitas (ikan panggang, telur rebus sempurna), plus hidrasi optimal dengan 8 gelas air putih setiap hari. Setiap pilihan makanan adalah investasi untuk tubuh yang lebih baik!';
        }

        // 🔥 OTOMATIS SIMPAN KE PROGRESS JIKA USER LOGIN
        if (Auth::check()) {
            ProgressBmi::create([
                'user_id' => Auth::id(),
                'usia' => $data['usia'],
                'berat_badan' => $data['berat_badan'],
                'tinggi_badan' => $data['tinggi_badan'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'tujuan_diet' => $data['tujuan_diet'],
                'tingkat_aktivitas' => $data['tingkat_aktivitas'],
                'bmi' => $bmi,
                'kategori' => $kategori
                // created_at otomatis terisi oleh Laravel
            ]);
        }

        return view('hasil', [
            'data' => $data,
            'kategori' => $kategori,
            'rekomendasi' => $rekomendasi,
            'nutrisi' => $nutrisi,
            'bmi' => $bmi, // TAMBAHAN untuk ditampilkan
            'show_progress_link' => Auth::check() // TAMBAHAN untuk link progress
        ]);
    }
}