<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Nutrisi</title>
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
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 30px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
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
        
        .logo span:first-of-type {
            color: #2a5298;
            font-weight: 700;
            font-size: 20px;
        }
        
        .logo span:last-of-type {
            color: #334;
            font-weight: 700;
            font-size: 20px;
        }
        
        .nav-links {
            display: flex;
        }
        
        .nav-links a {
            margin-left: 20px;
            text-decoration: none;
            color: #334;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .nav-links a:hover {
            color: #2a5298;
        }
        
        .nav-links a i {
            margin-right: 8px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2a5298, #667eea, #764ba2);
            border-radius: 25px 25px 0 0;
        }
        
        h1, h2 {
            text-align: center;
            background: linear-gradient(45deg, #2a5298, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 25px;
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        
        .description {
            text-align: center;
            line-height: 1.8;
            margin-bottom: 40px;
            color: #64748b;
            font-size: 16px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 25px;
            gap: 25px;
        }
        
        .form-group {
            flex: 1;
            min-width: 280px;
            margin-bottom: 20px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2a5298;
            font-size: 15px;
        }
        
        .form-control {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid rgba(42, 82, 152, 0.2);
            border-radius: 12px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .form-control:focus {
            outline: none;
            border-color: #2a5298;
            box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
            background: white;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232a5298' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 1.2em;
            cursor: pointer;
        }
        
        .btn-calculate {
            background: linear-gradient(45deg, #2a5298, #3b82f6);
            color: white;
            border: none;
            padding: 18px 40px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            display: block;
            margin: 40px auto 20px;
            width: 250px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(42, 82, 152, 0.3);
            letter-spacing: 0.5px;
        }
        
        .btn-calculate:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(42, 82, 152, 0.4);
            background: linear-gradient(45deg, #1a4188, #2563eb);
        }
        
        .corner-decoration {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, rgba(42, 82, 152, 0.1), rgba(102, 126, 234, 0.1));
            animation: float 6s ease-in-out infinite;
        }
        
        .top-left {
            width: 150px;
            height: 150px;
            top: -75px;
            left: -75px;
            animation-delay: 0s;
        }
        
        .bottom-right {
            width: 200px;
            height: 200px;
            bottom: -100px;
            right: -100px;
            animation-delay: 3s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }
        
        /* Form styling */
        form {
            margin: 0 auto;
            max-width: 800px;
            position: relative;
            z-index: 1;
        }
        
        form label {
            display: inline-block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2a5298;
            font-size: 15px;
        }
        
        form input, form select {
            margin-bottom: 20px;
            padding: 15px 20px;
            border: 2px solid rgba(42, 82, 152, 0.2);
            border-radius: 12px;
            width: 100%;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        form input:focus, form select:focus {
            outline: none;
            border-color: #2a5298;
            box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
            background: white;
        }
        
        form select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232a5298' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 1.2em;
            cursor: pointer;
        }
        
        form button {
            background: linear-gradient(45deg, #2a5298, #3b82f6);
            color: white;
            border: none;
            padding: 18px 40px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(42, 82, 152, 0.3);
            letter-spacing: 0.5px;
        }
        
        form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(42, 82, 152, 0.4);
            background: linear-gradient(45deg, #1a4188, #2563eb);
        }
        
        /* Info section styling */
        .info-section {
            margin-top: 50px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .info-section h2 {
            text-align: center;
            color: #2a5298;
            margin-bottom: 25px;
            font-size: 28px;
            font-weight: 700;
        }
        
        .info-section p {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 25px;
            line-height: 1.8;
            color: #64748b;
            font-size: 16px;
        }
        
        .info-section strong {
            color: #2a5298;
            font-weight: 600;
        }
        
        .info-section em {
            color: #2a5298;
            font-style: italic;
            font-weight: 500;
        }
        
        /* Table styling */
        table {
            margin: 30px auto;
            border-collapse: collapse;
            width: 90%;
            max-width: 600px;
            font-size: 16px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        thead {
            background: linear-gradient(45deg, #2a5298, #3b82f6);
            color: white;
        }
        
        th, td {
            padding: 15px 20px;
            text-align: center;
            border: none;
        }
        
        tbody tr {
            transition: background-color 0.3s ease;
        }
        
        tbody tr:nth-child(even) {
            background-color: rgba(42, 82, 152, 0.05);
        }
        
        tbody tr:hover {
            background-color: rgba(42, 82, 152, 0.1);
        }
        
        /* Tips list styling */
        .info-section ul {
            max-width: 800px;
            margin: 30px auto;
            list-style: none;
            padding: 0;
        }
        
        .info-section li {
            background: rgba(42, 82, 152, 0.05);
            margin: 15px 0;
            padding: 15px 20px;
            border-radius: 12px;
            border-left: 4px solid #2a5298;
            font-size: 16px;
            color: #334155;
            transition: all 0.3s ease;
        }
        
        .info-section li:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(42, 82, 152, 0.15);
        }
        
        /* Chatbot section styling */
        .chatbot-section {
            text-align: center;
            margin: 40px auto 20px;
            padding: 30px;
            background: linear-gradient(135deg, rgba(42, 82, 152, 0.05), rgba(102, 126, 234, 0.05));
            border-radius: 20px;
            border: 2px solid rgba(42, 82, 152, 0.1);
            max-width: 600px;
        }
        
        .chatbot-text {
            font-size: 18px;
            font-weight: 600;
            color: #2a5298;
            margin-bottom: 20px;
        }
        
        .btn {
            display: inline-block;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #2a5298, #3b82f6);
            color: white;
            box-shadow: 0 8px 25px rgba(42, 82, 152, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(42, 82, 152, 0.4);
            background: linear-gradient(45deg, #1a4188, #2563eb);
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }
            
            .container {
                padding: 20px 15px;
            }
            
            .content {
                padding: 30px 25px;
            }
            
            h1 {
                font-size: 28px;
            }
            
            .form-group {
                min-width: 100%;
            }
            
            .btn-calculate {
                width: 100%;
            }
            
            .info-section {
                padding: 30px 20px;
            }
            
            .chatbot-section {
                padding: 25px 15px;
            }
            
            table {
                width: 100%;
                font-size: 14px;
            }
            
            th, td {
                padding: 12px 10px;
            }
        }
        
        @media (max-width: 480px) {
            .content {
                padding: 25px 20px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            .description {
                font-size: 14px;
            }
            
            .info-section {
                padding: 25px 15px;
            }
            
            .info-section h2 {
                font-size: 22px;
            }
            
            .info-section p {
                font-size: 14px;
            }
            
            .chatbot-section {
                padding: 20px 15px;
            }
            
            .chatbot-text {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <div class="calculator-icon">≡</div>
            <span>WELCOME</span> <span>Calerra</span>
        </div>
    </div>
    
    <div class="container">
        <div class="content">
            <div class="corner-decoration top-left"></div>
            <div class="corner-decoration bottom-right"></div>
            
            <h1>🧮 Kalkulator Kalori</h1>
            <p class="description">
                Kalkulator kalori ini menghitung kalori yang perlu Anda konsumsi sehubungan dengan tujuan kesehatan dan kebugaran Anda termasuk
                pemeliharaan berat badan, penurunan berat badan, dan penambahan otot. Dapatkan jumlah kalori dan masukkan ke dalam rencana diet Anda
                dengan mempertimbangkan berat badan Anda saat ini.
            </p>
            
            <form action="{{ route('nutrisi.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="usia">👤 Usia:</label>
                    <input type="number" id="usia" name="usia" class="form-control" placeholder="Masukkan usia Anda" required>
                </div>
                
                <div class="form-group">
                    <label for="berat_badan">⚖️ Berat Badan (kg):</label>
                    <input type="number" id="berat_badan" name="berat_badan" class="form-control" placeholder="Masukkan berat badan" required>
                </div>
                
                <div class="form-group">
                    <label for="tinggi_badan">📏 Tinggi Badan (cm):</label>
                    <input type="number" id="tinggi_badan" name="tinggi_badan" class="form-control" placeholder="Masukkan tinggi badan" required>
                </div>
                
                <div class="form-group">
                    <label for="jenis_kelamin">👥 Jenis Kelamin:</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="laki-laki">Laki-laki</option>
                        <option value="perempuan">Perempuan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tujuan_diet">🎯 Tujuan Diet:</label>
                    <select id="tujuan_diet" name="tujuan_diet" class="form-control" required>
                        <option value="">Pilih tujuan diet</option>
                        <option value="turun">Turun Berat Badan</option>
                        <option value="naik">Naik Berat Badan</option>
                        <option value="pertahankan">Pertahankan Berat Badan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tingkat_aktivitas">🏃 Tingkat Aktivitas:</label>
                    <select id="tingkat_aktivitas" name="tingkat_aktivitas" class="form-control" required>
                        <option value="">Pilih tingkat aktivitas</option>
                        <option value="jarang">Jarang (Tidak berolahraga)</option>
                        <option value="sedikit">Sedikit (Olahraga 1-3x/minggu)</option>
                        <option value="aktif">Aktif (Olahraga 3-5x/minggu)</option>
                        <option value="sangat_aktif">Sangat Aktif (Olahraga 6-7x/minggu)</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-calculate">🧮 Hitung AKG saya</button>
            </form>
        </div>
        
        <section class="info-section">
            <h2>🤔 Apa Itu BMI & Kenapa Penting?</h2>
            <p>
                BMI (Body Mass Index) adalah ukuran sederhana berdasarkan tinggi dan berat badan yang digunakan untuk mengetahui apakah berat badan Anda tergolong kurus, ideal, atau berlebih. 
                Rumusnya adalah:
                <strong>BMI = Berat Badan (kg) / (Tinggi Badan (m) x Tinggi Badan (m))</strong>
            </p>
            
            <h2 style="margin-top: 40px;">📊 Kategori BMI</h2>
            <p>
                Berikut ini adalah kategori BMI berdasarkan standar WHO (World Health Organization). 
                Setelah Anda menghitung BMI, cocokkan hasilnya dengan kategori berikut:
            </p>
            
            <table>
                <thead>
                    <tr>
                        <th>Rentang BMI</th>
                        <th>Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>&lt; 18.5</td>
                        <td>Kurus</td>
                    </tr>
                    <tr>
                        <td>18.5 - 24.9</td>
                        <td>Ideal</td>
                    </tr>
                    <tr>
                        <td>25.0 - 29.9</td>
                        <td>Kelebihan Berat Badan</td>
                    </tr>
                    <tr>
                        <td>&ge; 30.0</td>
                        <td>Obesitas</td>
                    </tr>
                </tbody>
            </table>

            <p>
                <strong>Contoh:</strong> Jika Anda memiliki berat 70 kg dan tinggi 170 cm, maka:
                <em>BMI = 70 / (1.7 x 1.7) = 24.2</em> yang termasuk kategori berat badan ideal.
            </p>

            <h2 style="margin-top: 40px;">💪 Tips Pola Hidup Sehat</h2>
            <ul>
                <li>🧘‍♂️ Rutin berolahraga minimal 3x seminggu</li>
                <li>🥗 Konsumsi makanan bergizi seimbang (karbohidrat, protein, sayur, buah)</li>
                <li>💧 Minum air putih 2 liter per hari</li>
                <li>😴 Tidur cukup 7-8 jam setiap malam</li>
                <li>🚭 Hindari rokok dan konsumsi alkohol berlebihan</li>
                <li>💆‍♀️ Kelola stres dengan baik dan lakukan aktivitas yang disukai</li>
            </ul>
            
            <div class="chatbot-section">
                <p class="chatbot-text">Masih bingung atau ingin bertanya lebih lanjut?</p>
                <a class="btn btn-primary" href="https://calerra.netlify.app/" target="_blank">
                    🤖 Tanya Chatbot Sekarang
                </a>
            </div>
        </section>
    </div>
</body>
</html>