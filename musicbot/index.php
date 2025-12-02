<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎵 MusicBot 🎮</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }
        .container {
            text-align: center;
            background: rgba(0, 0, 0, 0.8);
            padding: 50px;
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            max-width: 800px;
            width: 90%;
            backdrop-filter: blur(10px);
        }
        h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .subtitle {
            font-size: 1.4rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }
        .buttons {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin: 40px 0;
            flex-wrap: wrap;
        }
        .btn {
            padding: 20px 40px;
            font-size: 1.2rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
            font-weight: bold;
            min-width: 250px;
            justify-content: center;
        }
        .btn-game {
            background: linear-gradient(45deg, #ff6b6b, #ffa502);
            color: white;
        }
        .btn-music {
            background: linear-gradient(45deg, #4ecdc4, #44a08d);
            color: white;
        }
        .btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-top: 50px;
            text-align: left;
        }
        .feature {
            background: rgba(255,255,255,0.1);
            padding: 25px;
            border-radius: 15px;
            transition: all 0.3s;
        }
        .feature:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-5px);
        }
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        .bot-info {
            margin-top: 40px;
            padding: 20px;
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            font-size: 0.9rem;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-music"></i> MusicBot <i class="fas fa-gamepad"></i></h1>
        <p class="subtitle">
            Spotify-like музыкальный плеер + игра в крестики-нолики прямо в Telegram
        </p>
        
        <div class="buttons">
            <a href="game.php" class="btn btn-game">
                <i class="fas fa-gamepad"></i> Играть в крестики-нолики
            </a>
            <a href="music.php" class="btn btn-music">
                <i class="fas fa-headphones"></i> Открыть музыкальный плеер
            </a>
        </div>
        
        <div class="features">
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <h3>Telegram Бот</h3>
                <p>Полное управление через Telegram с кнопками WebApp</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-gamepad"></i>
                </div>
                <h3>Оффлайн Игра</h3>
                <p>Крестики-нолики работают без интернета</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-music"></i>
                </div>
                <h3>Музыкальный Плеер</h3>
                <p>Плейлисты, управление воспроизведением, избранное</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Безопасность</h3>
                <p>HTTPS соединение, защита данных</p>
            </div>
        </div>
        
        <div class="bot-info">
            <p><i class="fas fa-info-circle"></i> Чтобы начать:</p>
            <p>1. Найдите бота в Telegram</p>
            <p>2. Напишите <code>/start</code></p>
            <p>3. Нажмите кнопку для открытия WebApp</p>
        </div>
        
        <p style="margin-top: 40px; opacity: 0.7; font-size: 0.9rem;">
            <i class="fas fa-code"></i> Powered by Flask & Telegram API
        </p>
    </div>
</body>
</html>