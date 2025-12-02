<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>❌ Крестики-Нолики ⭕ - MusicBot</title>
    <style>
        :root {
            --primary-color: #ff6b6b;
            --secondary-color: #4ecdc4;
            --bg-color: #1a1a2e;
            --card-bg: rgba(255, 255, 255, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-color);
            color: white;
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .game-container {
            max-width: 600px;
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .game-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .game-title {
            font-size: 3rem;
            margin-bottom: 15px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .game-subtitle {
            font-size: 1.2rem;
            opacity: 0.8;
            margin-bottom: 30px;
        }
        
        .game-status {
            font-size: 1.8rem;
            padding: 20px;
            background: rgba(0,0,0,0.3);
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: bold;
            border: 2px solid rgba(255,255,255,0.1);
        }
        
        .game-board {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 40px auto;
            max-width: 450px;
        }
        
        .cell {
            aspect-ratio: 1;
            background: rgba(255, 255, 255, 0.05);
            border: 3px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            font-size: 4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }
        
        .cell:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.05);
        }
        
        .cell.x {
            color: var(--primary-color);
            text-shadow: 0 0 20px rgba(255, 107, 107, 0.5);
        }
        
        .cell.o {
            color: var(--secondary-color);
            text-shadow: 0 0 20px rgba(78, 205, 196, 0.5);
        }
        
        .game-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 40px 0;
        }
        
        .stat-card {
            background: rgba(255,255,255,0.05);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .stat-value {
            font-size: 2.5rem;
            font-weight: bold;
            margin-top: 10px;
        }
        
        .stat-x {
            color: var(--primary-color);
        }
        
        .stat-o {
            color: var(--secondary-color);
        }
        
        .stat-draw {
            color: #aaa;
        }
        
        .game-controls {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            flex-wrap: wrap;
        }
        
        .control-btn {
            padding: 18px 35px;
            font-size: 1.1rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 180px;
            justify-content: center;
        }
        
        .btn-restart {
            background: linear-gradient(45deg, var(--primary-color), #ffa502);
            color: white;
        }
        
        .btn-home {
            background: rgba(255,255,255,0.1);
            color: white;
            border: 2px solid rgba(255,255,255,0.2);
        }
        
        .control-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }
        
        .game-history {
            margin-top: 40px;
            padding: 25px;
            background: rgba(0,0,0,0.2);
            border-radius: 15px;
        }
        
        .history-title {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #aaa;
        }
        
        .history-list {
            max-height: 150px;
            overflow-y: auto;
        }
        
        .history-item {
            padding: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
        }
        
        @media (max-width: 600px) {
            .game-container {
                padding: 25px;
            }
            
            .game-title {
                font-size: 2.2rem;
            }
            
            .cell {
                font-size: 3rem;
            }
            
            .game-stats {
                grid-template-columns: 1fr;
            }
            
            .control-btn {
                min-width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="game-container">
        <div class="game-header">
            <h1 class="game-title">❌ Крестики-Нолики ⭕</h1>
            <p class="game-subtitle">Играйте прямо в Telegram WebApp</p>
            <div class="game-status" id="status">Ход: ❌</div>
        </div>
        
        <div class="game-board" id="board">
            <!-- Клетки будут созданы через JavaScript -->
        </div>
        
        <div class="game-stats">
            <div class="stat-card">
                <h3><i class="fas fa-times"></i> Побед X</h3>
                <div class="stat-value stat-x" id="winsX">0</div>
            </div>
            <div class="stat-card">
                <h3><i class="fas fa-circle"></i> Побед O</h3>
                <div class="stat-value stat-o" id="winsO">0</div>
            </div>
            <div class="stat-card">
                <h3><i class="fas fa-handshake"></i> Ничьих</h3>
                <div class="stat-value stat-draw" id="draws">0</div>
            </div>
        </div>
        
        <div class="game-history">
            <h3 class="history-title"><i class="fas fa-history"></i> История ходов</h3>
            <div class="history-list" id="historyList">
                <!-- История будет добавляться здесь -->
            </div>
        </div>
        
        <div class="game-controls">
            <button class="control-btn btn-restart" onclick="resetGame()">
                <i class="fas fa-redo"></i> Новая игра
            </button>
            <button class="control-btn btn-home" onclick="window.location.href='index.php'">
                <i class="fas fa-home"></i> На главную
            </button>
        </div>
    </div>

    <script>
        // Инициализация игрового поля
        const boardElement = document.getElementById('board');
        for (let i = 0; i < 9; i++) {
            const cell = document.createElement('div');
            cell.className = 'cell';
            cell.onclick = () => makeMove(i);
            boardElement.appendChild(cell);
        }
        
        // Игровые переменные
        let currentPlayer = '❌';
        let gameBoard = ['', '', '', '', '', '', '', '', ''];
        let gameActive = true;
        let stats = { X: 0, O: 0, draws: 0 };
        let moveHistory = [];
        let gameNumber = 1;
        
        // Загрузка статистики из localStorage
        function loadStats() {
            const saved = localStorage.getItem('ticTacToeStats');
            if (saved) {
                stats = JSON.parse(saved);
                updateStatsDisplay();
            }
        }
        
        // Сохранение статистики
        function saveStats() {
            localStorage.setItem('ticTacToeStats', JSON.stringify(stats));
            updateStatsDisplay();
        }
        
        // Обновление отображения статистики
        function updateStatsDisplay() {
            document.getElementById('winsX').textContent = stats.X;
            document.getElementById('winsO').textContent = stats.O;
            document.getElementById('draws').textContent = stats.draws;
        }
        
        // Добавление хода в историю
        function addToHistory(move) {
            const historyList = document.getElementById('historyList');
            const moveItem = document.createElement('div');
            moveItem.className = 'history-item';
            moveItem.innerHTML = `
                <span>Ход ${moveHistory.length + 1}: ${move.player}</span>
                <span>(${Math.floor(move.index/3) + 1}, ${move.index%3 + 1})</span>
            `;
            historyList.appendChild(moveItem);
            historyList.scrollTop = historyList.scrollHeight;
        }
        
        // Основная функция хода
        function makeMove(index) {
            if (!gameActive || gameBoard[index] !== '') return;
            
            // Делаем ход
            gameBoard[index] = currentPlayer;
            const cell = document.getElementsByClassName('cell')[index];
            cell.textContent = currentPlayer;
            cell.classList.add(currentPlayer === '❌' ? 'x' : 'o');
            
            // Добавляем в историю
            moveHistory.push({ player: currentPlayer, index: index });
            addToHistory({ player: currentPlayer, index: index });
            
            // Проверяем победу
            if (checkWin()) {
                document.getElementById('status').innerHTML = 
                    `🎉 <span style="color:${currentPlayer === '❌' ? '#ff6b6b' : '#4ecdc4'}">${currentPlayer}</span> побеждает!`;
                gameActive = false;
                
                // Обновляем статистику
                stats[currentPlayer === '❌' ? 'X' : 'O']++;
                saveStats();
                
                // Подсветка выигрышной комбинации
                highlightWinningCells();
                
            } else if (isBoardFull()) {
                document.getElementById('status').innerHTML = '🤝 <span style="color:#aaa">Ничья!</span>';
                gameActive = false;
                stats.draws++;
                saveStats();
                
            } else {
                // Меняем игрока
                currentPlayer = currentPlayer === '❌' ? '⭕' : '❌';
                document.getElementById('status').innerHTML = 
                    `Ход: <span style="color:${currentPlayer === '❌' ? '#ff6b6b' : '#4ecdc4'}">${currentPlayer}</span>`;
            }
        }
        
        // Проверка победы
        function checkWin() {
            const winPatterns = [
                [0,1,2], [3,4,5], [6,7,8], // строки
                [0,3,6], [1,4,7], [2,5,8], // столбцы
                [0,4,8], [2,4,6]           // диагонали
            ];
            
            for (const pattern of winPatterns) {
                const [a,b,c] = pattern;
                if (gameBoard[a] && gameBoard[a] === gameBoard[b] && gameBoard[a] === gameBoard[c]) {
                    return { pattern: pattern, winner: gameBoard[a] };
                }
            }
            return null;
        }
        
        // Проверка заполненности доски
        function isBoardFull() {
            return gameBoard.every(cell => cell !== '');
        }
        
        // Подсветка выигрышной комбинации
        function highlightWinningCells() {
            const winInfo = checkWin();
            if (winInfo) {
                winInfo.pattern.forEach(index => {
                    const cell = document.getElementsByClassName('cell')[index];
                    cell.style.animation = 'pulse 0.5s infinite alternate';
                    cell.style.boxShadow = '0 0 30px currentColor';
                });
            }
        }
        
        // Сброс игры
        function resetGame() {
            gameBoard = ['', '', '', '', '', '', '', '', ''];
            currentPlayer = '❌';
            gameActive = true;
            moveHistory = [];
            gameNumber++;
            
            document.getElementById('status').innerHTML = 
                `Ход: <span style="color:#ff6b6b">${currentPlayer}</span>`;
            
            document.getElementById('historyList').innerHTML = '';
            
            document.querySelectorAll('.cell').forEach((cell, index) => {
                cell.textContent = '';
                cell.className = 'cell';
                cell.style.animation = '';
                cell.style.boxShadow = '';
            });
        }
        
        // Инициализация игры
        function initGame() {
            loadStats();
            resetGame();
            
            // Добавляем стиль для анимации
            const style = document.createElement('style');
            style.textContent = `
                @keyframes pulse {
                    from { transform: scale(1); opacity: 1; }
                    to { transform: scale(1.1); opacity: 0.8; }
                }
            `;
            document.head.appendChild(style);
        }
        
        // Запуск игры при загрузке страницы
        window.onload = initGame;
    </script>
</body>
</html>