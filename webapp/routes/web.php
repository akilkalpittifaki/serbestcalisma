<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    die("TESTTEST - Çalışıyor!");
    $html = '<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Test Uygulaması</title>
    <style>
        * {margin: 0; padding: 0; box-sizing: border-box;}
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 60px 40px;
            text-align: center;
            max-width: 600px;
            width: 100%;
            animation: fadeIn 0.8s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h1 {
            color: #333;
            font-size: 3em;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        p { color: #666; font-size: 1.2em; margin-bottom: 30px; }
        .info-box { background: #f8f9fa; border-radius: 10px; padding: 20px; margin-top: 30px; }
        .info-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e0e0e0; }
        .info-item:last-child { border-bottom: none; }
        .info-label { font-weight: bold; color: #667eea; }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
            transition: transform 0.3s;
        }
        .btn:hover { transform: translateY(-3px); }
        .emoji { font-size: 4em; animation: bounce 2s infinite; }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-top: 30px; }
        .feature { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="emoji">🚀</div>
        <h1>Merhaba!</h1>
        <p>Laravel web uygulaması başarıyla çalışıyor!</p>
        <div class="features">
            <div class="feature">⚡<br>Hızlı</div>
            <div class="feature">🎨<br>Modern</div>
            <div class="feature">✅<br>Basit</div>
        </div>
        <div class="info-box">
            <div class="info-item">
                <span class="info-label">PHP:</span>
                <span>'.PHP_VERSION.'</span>
            </div>
            <div class="info-item">
                <span class="info-label">Laravel:</span>
                <span>'.app()->version().'</span>
            </div>
            <div class="info-item">
                <span class="info-label">Tarih:</span>
                <span>'.now()->format('d.m.Y H:i:s').'</span>
            </div>
        </div>
        <a href="#" class="btn" onclick="alert(\'Button çalışıyor! 🎉\'); return false;">Test Button</a>
    </div>
    <script>console.log("Laravel çalışıyor! 🚀");</script>
</body>
</html>';
    return $html;
});
