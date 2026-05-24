<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Analisis Nutrisi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 30px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            max-width: 1000px;
            margin: 0 auto 30px auto;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .calculator-icon {
            background: linear-gradient(45deg, #2a5298, #334155);
            color: white;
            padding: 10px;
            border-radius: 12px;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            box-shadow: 0 4px 15px rgba(42, 82, 152, 0.3);
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(45deg, #2a5298, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 25px;
            max-width: 900px;
            margin: auto;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2a5298, #667eea, #764ba2);
            border-radius: 25px 25px 0 0;
        }
        
        h2 {
            text-align: center;
            background: linear-gradient(45deg, #2a5298, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 35px;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        
        .user-data {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }
        
        .data-card {
            background: rgba(42, 82, 152, 0.05);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(42, 82, 152, 0.1);
            transition: all 0.3s ease;
        }
        
        .data-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(42, 82, 152, 0.15);
        }
        
        .data-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 12px 0;
            padding: 8px 0;
            border-bottom: 1px solid rgba(42, 82, 152, 0.1);
        }
        
        .data-item:last-child {
            border-bottom: none;
        }
        
        .label {
            font-weight: 600;
            color: #334155;
            font-size: 14px;
        }
        
        .value {
            color: #2a5298;
            font-weight: 700;
            font-size: 15px;
        }
        
        .results-section {
            background: linear-gradient(135deg, rgba(42, 82, 152, 0.1), rgba(102, 126, 234, 0.1));
            padding: 30px;
            border-radius: 20px;
            margin: 30px 0;
            border: 1px solid rgba(42, 82, 152, 0.2);
            position: relative;
        }
        
        .results-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #2a5298, #667eea);
            border-radius: 2px;
        }
        
        .result-item {
            margin: 20px 0;
            padding: 15px 0;
        }
        
        .result-item h3 {
            color: #2a5298;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .result-value {
            font-size: 16px;
            color: #334155;
            line-height: 1.6;
        }
        
        .bmi-indicator {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            margin-left: 10px;
        }
        
        .bmi-normal { background: #dcfce7; color: #166534; }
        .bmi-underweight { background: #fef3c7; color: #92400e; }
        .bmi-overweight { background: #fed7d7; color: #c53030; }
        
        .tip-card {
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 15px;
            margin: 25px 0;
            border-left: 4px solid;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        .tip-success { border-color: #10b981; }
        .tip-warning { border-color: #f59e0b; }
        .tip-info { border-color: #3b82f6; }
        
        .buttons-section {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid rgba(42, 82, 152, 0.1);
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 15px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }
        
        .btn-secondary {
            background: linear-gradient(45deg, #6b7280, #9ca3af);
            color: white;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #2a5298, #3b82f6);
            color: white;
        }
        
        .btn-success {
            background: linear-gradient(45deg, #10b981, #34d399);
            color: white;
        }
        
        .chatbot-section {
            text-align: center;
            background: rgba(42, 82, 152, 0.05);
            padding: 25px;
            border-radius: 15px;
            margin-top: 30px;
        }
        
        .chatbot-text {
            margin-bottom: 15px;
            color: #64748b;
            font-size: 16px;
        }
        
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
        }
        
        .floating-circle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, rgba(42, 82, 152, 0.1), rgba(102, 126, 234, 0.1));
            animation: float 6s ease-in-out infinite;
        }
        
        .circle-1 {
            width: 80px;
            height: 80px;
            top: 10%;
            right: 10%;
            animation-delay: 0s;
        }
        
        .circle-2 {
            width: 60px;
            height: 60px;
            bottom: 15%;
            left: 15%;
            animation-delay: 2s;
        }
        
        .circle-3 {
            width: 40px;
            height: 40px;
            top: 60%;
            right: 20%;
            animation-delay: 4s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }
        
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .navbar {
                padding: 15px 20px;
            }
            
            .container {
                padding: 25px 20px;
            }
            
            h2 {
                font-size: 26px;
            }
            
            .user-data {
                grid-template-columns: 1fr;
            }
            
            .buttons-section {
                flex-direction: column;
                align-items: stretch;
            }
            
            .btn {
                justify-content: center;
                text-align: center;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 20px 15px;
            }
            
            h2 {
                font-size: 22px;
            }
            
            .results-section {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <div class="calculator-icon">≡</div>
            <div class="logo-text">WELCOME Calerra</div>
        </div>
    </div>

    <div class="container">
        <div class="floating-elements">
            <div class="floating-circle circle-1"></div>
            <div class="floating-circle circle-2"></div>
            <div class="floating-circle circle-3"></div>
        </div>
        
        <h2>🎯 Hasil Perhitungan AKG</h2>

<div class="user-data">
    <div class="data-card">
        <div class="data-item">
            <span class="label">👤 Usia</span>
            <span class="value">{{ $data['usia'] }} tahun</span>
        </div>
        <div class="data-item">
            <span class="label">⚖️ Berat Badan</span>
            <span class="value">{{ $data['berat_badan'] }} kg</span>
        </div>
        <div class="data-item">
            <span class="label">📏 Tinggi Badan</span>
            <span class="value">{{ $data['tinggi_badan'] }} cm</span>
        </div>
    </div>

    <div class="data-card">
        <div class="data-item">
            <span class="label">👥 Jenis Kelamin</span>
            <span class="value">{{ ucfirst($data['jenis_kelamin']) }}</span>
        </div>
        <div class="data-item">
            <span class="label">🎯 Tujuan Diet</span>
            <span class="value">{{ ucfirst($data['tujuan_diet']) }}</span>
        </div>
        <div class="data-item">
            <span class="label">🏃 Tingkat Aktivitas</span>
            <span class="value">{{ ucfirst($data['tingkat_aktivitas']) }}</span>
        </div>
    </div>
</div>
<div class="hasil-detail">
    <div class="results-section">
    <div class="result-item">
        <h3>📊 Nilai BMI</h3>
        <div class="result-value">
            {{ number_format($data['berat_badan'] / pow($data['tinggi_badan'] / 100, 2), 2) }}
            <span class="bmi-indicator bmi-normal">{{ $kategori }}</span>
        </div>
    </div>

    <div class="result-item">
        <h3>📋 Kategori Berat Badan</h3>
        <div class="result-value">
            {{ $kategori }}
        </div>
    </div>

    <div class="result-item">
        <h3>💪 Rekomendasi Kegiatan</h3>
        <div class="result-value">
            {{ $rekomendasi }}
        </div>
    </div>

    <div class="result-item">
        <h3>🥗 Rekomendasi Nutrisi</h3>
        <div class="result-value">
            {{ $nutrisi }}
        </div>
    </div>
</div>

<div class="tip-card tip-success">
    <p><strong>🌟 Tips untuk Anda:</strong> Pertahankan gaya hidup aktif dan jangan lupa istirahat cukup! Konsistensi adalah kunci utama menjaga kesehatan optimal.</p>
</div>

        
  <div class="buttons-section">
            <a class="btn btn-secondary" href="{{ route('form-nutrisi') }}">
                ← Kembali
            </a>
            
            <a class="btn btn-success" href="{{ url('/progress') }}">
                📈 Lihat Progres Nutrisi →
            </a>
        </div>
        
        <div class="chatbot-section">
            <p class="chatbot-text">Masih bingung atau ingin bertanya lebih lanjut?</p>
            <a class="btn btn-primary" href="https://calerra.netlify.app/" target="_blank">
                🤖 Tanya Chatbot Sekarang
            </a>
        </div>
    </div>
</body>
</html>