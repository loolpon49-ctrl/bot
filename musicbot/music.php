<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎵 Музыкальный Плеер - MusicBot</title>
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #ff6b6b;
            --bg-dark: #121212;
            --card-bg: rgba(255, 255, 255, 0.05);
            --text-light: #ffffff;
            --text-secondary: #aaaaaa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--bg-dark) 0%, #1a1a1a 100%);
            color: var(--text-light);
            min-height: 100vh;
            padding: 20px;
        }
        
        .player-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }
        
        @media (max-width: 900px) {
            .player-container {
                grid-template-columns: 1fr;
            }
        }
        
        .player-main {
            background: var(--card-bg);
            border-radius: 25px;
            padding: 40px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .player-sidebar {
            background: var(--card-bg);
            border-radius: 25px;
            padding: 30px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .player-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .player-title {
            font-size: 2.8rem;
            margin-bottom: 10px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .player-subtitle {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 30px;
        }
        
        .now-playing {
            display: flex;
            align-items: center;
            gap: 40px;
            margin-bottom: 50px;
            background: rgba(0,0,0,0.3);
            padding: 30px;
            border-radius: 20px;
        }
        
        .album-art {
            width: 250px;
            height: 250px;
            flex-shrink: 0;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6rem;
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
            animation: spin 20s linear infinite;
            animation-play-state: paused;
        }
        
        .album-art.playing {
            animation-play-state: running;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .track-info {
            flex-grow: 1;
        }
        
        .track-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
            line-height: 1.2;
        }
        
        .track-artist {
            font-size: 1.5rem;
            color: var(--text-secondary);
            margin-bottom: 20px;
        }
        
        .track-album {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 30px;
        }
        
        .progress-container {
            margin: 40px 0;
        }
        
        .progress-bar {
            height: 8px;
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 10px;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            width: 35%;
            border-radius: 4px;
            transition: width 0.3s;
        }
        
        .time-display {
            display: flex;
            justify-content: space-between;
            font-size: 1rem;
            color: var(--text-secondary);
        }
        
        .player-controls {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin: 40px 0;
        }
        
        .control-btn {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: none;
            background: rgba(255,255,255,0.1);
            color: white;
            font-size: 1.8rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .control-btn:hover {
            background: rgba(255,255,255,0.2);
            transform: scale(1.1);
        }
        
        .play-btn {
            width: 90px;
            height: 90px;
            background: linear-gradient(45deg, var(--accent-color), #ffa502);
            font-size: 2.5rem;
        }
        
        .volume-control {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 30px;
        }
        
        .volume-slider {
            flex-grow: 1;
            height: 6px;
            background: rgba(255,255,255,0.1);
            border-radius: 3px;
            outline: none;
            -webkit-appearance: none;
        }
        
        .volume-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--primary-color);
            cursor: pointer;
        }
        
        .playlist-section {
            margin-top: 50px;
        }
        
        .section-title {
            font-size: 1.8rem;
            margin-bottom: 25px;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .playlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .playlist-card {
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .playlist-card:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-5px);
        }
        
        .playlist-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        
        .queue-list {
            margin-top: 30px;
        }
        
        .queue-item {
            padding: 15px;
            background: rgba(255,255,255,0.05);
            margin-bottom: 10px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .queue-item:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .queue-item.playing {
            background: rgba(102, 126, 234, 0.2);
            border-left: 4px solid var(--primary-color);
        }
        
        .btn-home {
            display: block;
            width: 100%;
            padding: 18px;
            background: rgba(255,255,255,0.1);
            color: white;
            border: 2px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            cursor: pointer;
            font-size: 1.1rem;
            text-align: center;
            margin-top: 30px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-home:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-3px);
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="player-container">
        <div class="player-main">
            <div class="player-header">
                <h1 class="player-title"><i class="fas fa-headphones"></i> Музыкальный Плеер</h1>
                <p class="player-subtitle">Слушайте музыку прямо в Telegram WebApp</p>
            </div>
            
            <div class="now-playing">
                <div class="album-art" id="albumArt">
                    <i class="fas fa-music"></i>
                </div>
                <div class="track-info">
                    <div class="track-title" id="currentTrack">Blinding Lights</div>
                    <div class="track-artist" id="currentArtist">The Weeknd</div>
                    <div class="track-album" id="currentAlbum">After Hours</div>
                    
                    <div class="progress-container">
                        <div class="progress-bar">
                            <div class="progress-fill" id="progressFill"></div>
                        </div>
                        <div class="time-display">
                            <span id="currentTime">1:45</span>
                            <span id="totalTime">3:20</span>
                        </div>
                    </div>
                    
                    <div class="volume-control">
                        <i class="fas fa-volume-up"></i>
                        <input type="range" class="volume-slider" id="volumeSlider" min="0" max="100" value="80">
                        <span id="volumeValue">80%</span>
                    </div>
                </div>
            </div>
            
            <div class="player-controls">
                <button class="control-btn" onclick="previousTrack()">
                    <i class="fas fa-step-backward"></i>
                </button>
                <button class="control-btn" onclick="toggleShuffle()" id="shuffleBtn">
                    <i class="fas fa-random"></i>
                </button>
                <button class="control-btn play-btn" onclick="togglePlay()" id="playBtn">
                    <i class="fas fa-play" id="playIcon"></i>
                </button>
                <button class="control-btn" onclick="toggleRepeat()" id="repeatBtn">
                    <i class="fas fa-redo"></i>
                </button>
                <button class="control-btn" onclick="nextTrack()">
                    <i class="fas fa-step-forward"></i>
                </button>
            </div>
            
            <div class="playlist-section">
                <h2 class="section-title"><i class="fas fa-list-music"></i> Плейлисты</h2>
                <div class="playlist-grid" id="playlistGrid">
                    <!-- Плейлисты будут созданы через JavaScript -->
                </div>
            </div>
        </div>
        
        <div class="player-sidebar">
            <h2 class="section-title"><i class="fas fa-clock"></i> Недавние треки</h2>
            <div class="queue-list" id="recentTracks">
                <!-- Недавние треки будут добавлены здесь -->
            </div>
            
            <h2 class="section-title" style="margin-top: 40px;"><i class="fas fa-heart"></i> Избранное</h2>
            <div class="queue-list" id="favoriteTracks">
                <!-- Избранные треки будут добавлены здесь -->
            </div>
            
            <a href="index.php" class="btn-home">
                <i class="fas fa-home"></i> На главную
            </a>
        </div>
    </div>

    <script>
        // Музыкальная библиотека
        const musicLibrary = {
            playlists: [
                {
                    id: 'popular',
                    name: '🔥 Популярное',
                    icon: 'fas fa-fire',
                    tracks: [
                        { id: 1, title: 'Blinding Lights', artist: 'The Weeknd', album: 'After Hours', duration: '3:20' },
                        { id: 2, title: 'Save Your Tears', artist: 'The Weeknd', album: 'After Hours', duration: '3:35' },
                        { id: 3, title: 'Stay', artist: 'The Kid LAROI, Justin Bieber', album: 'F*CK LOVE 3', duration: '2:21' },
                        { id: 4, title: 'Heat Waves', artist: 'Glass Animals', album: 'Dreamland', duration: '3:58' },
                        { id: 5, title: 'As It Was', artist: 'Harry Styles', album: "Harry's House", duration: '2:47' }
                    ]
                },
                {
                    id: 'chill',
                    name: '😌 Чилл',
                    icon: 'fas fa-cloud',
                    tracks: [
                        { id: 6, title: 'drivers license', artist: 'Olivia Rodrigo', album: 'SOUR', duration: '4:02' },
                        { id: 7, title: 'Good Days', artist: 'SZA', album: 'Good Days', duration: '4:39' },
                        { id: 8, title: 'Peaches', artist: 'Justin Bieber', album: 'Justice', duration: '3:18' }
                    ]
                },
                {
                    id: 'workout',
                    name: '💪 Тренировка',
                    icon: 'fas fa-running',
                    tracks: [
                        { id: 9, title: 'INDUSTRY BABY', artist: 'Lil Nas X', album: 'MONTERO', duration: '3:32' },
                        { id: 10, title: 'Kings & Queens', artist: 'Ava Max', album: 'Heaven & Hell', duration: '2:42' }
                    ]
                }
            ]
        };
        
        // Состояние плеера
        let playerState = {
            isPlaying: false,
            currentTrackIndex: 0,
            currentPlaylist: 'popular',
            shuffle: false,
            repeat: false,
            volume: 80,
            currentTime: 105, // 1:45 в секундах
            totalTime: 200,   // 3:20 в секундах
            recentTracks: [],
            favoriteTracks: []
        };
        
        // Инициализация плеера
        function initPlayer() {
            loadPlayerState();
            renderPlaylists();
            updatePlayerDisplay();
            updateRecentTracks();
            updateFavoriteTracks();
            
            // Настройка прогресса
            setInterval(updateProgress, 1000);
            
            // Настройка громкости
            document.getElementById('volumeSlider').value = playerState.volume;
            document.getElementById('volumeSlider').oninput = function() {
                playerState.volume = this.value;
                document.getElementById('volumeValue').textContent = playerState.volume + '%';
                savePlayerState();
            };
        }
        
        // Сохранение состояния плеера
        function savePlayerState() {
            localStorage.setItem('musicPlayerState', JSON.stringify(playerState));
        }
        
        // Загрузка состояния плеера
        function loadPlayerState() {
            const saved = localStorage.getItem('musicPlayerState');
            if (saved) {
                playerState = JSON.parse(saved);
            }
        }
        
        // Отрисовка плейлистов
        function renderPlaylists() {
            const playlistGrid = document.getElementById('playlistGrid');
            playlistGrid.innerHTML = '';
            
            musicLibrary.playlists.forEach(playlist => {
                const card = document.createElement('div');
                card.className = 'playlist-card';
                card.onclick = () => loadPlaylist(playlist.id);
                card.innerHTML = `
                    <div class="playlist-icon">
                        <i class="${playlist.icon}"></i>
                    </div>
                    <h3>${playlist.name}</h3>
                    <p>${playlist.tracks.length} треков</p>
                `;
                playlistGrid.appendChild(card);
            });
        }
        
        // Загрузка плейлиста
        function loadPlaylist(playlistId) {
            playerState.currentPlaylist = playlistId;
            playerState.currentTrackIndex = 0;
            updatePlayerDisplay();
            savePlayerState();
            alert(`Плейлист "${playlistId}" загружен`);
        }
        
        // Обновление отображения плеера
        function updatePlayerDisplay() {
            const playlist = musicLibrary.playlists.find(p => p.id === playerState.currentPlaylist);
            if (!playlist || !playlist.tracks[playerState.currentTrackIndex]) return;
            
            const track = playlist.tracks[playerState.currentTrackIndex];
            
            document.getElementById('currentTrack').textContent = track.title;
            document.getElementById('currentArtist').textContent = track.artist;
            document.getElementById('currentAlbum').textContent = track.album;
            document.getElementById('totalTime').textContent = track.duration;
            
            // Добавляем в недавние
            addToRecentTracks(track);
        }
        
        // Обновление прогресса
        function updateProgress() {
            if (!playerState.isPlaying) return;
            
            playerState.currentTime++;
            const progressPercent = (playerState.currentTime / playerState.totalTime) * 100;
            document.getElementById('progressFill').style.width = progressPercent + '%';
            
            // Форматирование времени
            const formatTime = (seconds) => {
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                return `${mins}:${secs.toString().padStart(2, '0')}`;
            };
            
            document.getElementById('currentTime').textContent = formatTime(playerState.currentTime);
            
            // Если трек закончился
            if (playerState.currentTime >= playerState.totalTime) {
                if (playerState.repeat) {
                    playerState.currentTime = 0;
                } else {
                    nextTrack();
                }
            }
        }
        
        // Переключение воспроизведения
        function togglePlay() {
            playerState.isPlaying = !playerState.isPlaying;
            const playIcon = document.getElementById('playIcon');
            const albumArt = document.getElementById('albumArt');
            
            if (playerState.isPlaying) {
                playIcon.className = 'fas fa-pause';
                albumArt.classList.add('playing');
            } else {
                playIcon.className = 'fas fa-play';
                albumArt.classList.remove('playing');
            }
            
            savePlayerState();
        }
        
        // Следующий трек
        function nextTrack() {
            const playlist = musicLibrary.playlists.find(p => p.id === playerState.currentPlaylist);
            if (!playlist) return;
            
            if (playerState.shuffle) {
                playerState.currentTrackIndex = Math.floor(Math.random() * playlist.tracks.length);
            } else {
                playerState.currentTrackIndex = (playerState.currentTrackIndex + 1) % playlist.tracks.length;
            }
            
            playerState.currentTime = 0;
            updatePlayerDisplay();
            savePlayerState();
        }
        
        // Предыдущий трек
        function previousTrack() {
            const playlist = musicLibrary.playlists.find(p => p.id === playerState.currentPlaylist);
            if (!playlist) return;
            
            playerState.currentTrackIndex = (playerState.currentTrackIndex - 1 + playlist.tracks.length) % playlist.tracks.length;
            playerState.currentTime = 0;
            updatePlayerDisplay();
            savePlayerState();
        }
        
        // Переключение перемешивания
        function toggleShuffle() {
            playerState.shuffle = !playerState.shuffle;
            const shuffleBtn = document.getElementById('shuffleBtn');
            shuffleBtn.style.color = playerState.shuffle ? '#667eea' : 'white';
            savePlayerState();
        }
        
        // Переключение повтора
        function toggleRepeat() {
            playerState.repeat = !playerState.repeat;
            const repeatBtn = document.getElementById('repeatBtn');
            repeatBtn.style.color = playerState.repeat ? '#667eea' : 'white';
            savePlayerState();
        }
        
        // Добавление в недавние
        function addToRecentTracks(track) {
            if (!playerState.recentTracks.some(t => t.id === track.id)) {
                playerState.recentTracks.unshift(track);
                if (playerState.recentTracks.length > 5) {
                    playerState.recentTracks.pop();
                }
                updateRecentTracks();
                savePlayerState();
            }
        }
        
        // Обновление недавних треков
        function updateRecentTracks() {
            const recentTracksEl = document.getElementById('recentTracks');
            recentTracksEl.innerHTML = '';
            
            playerState.recentTracks.forEach(track => {
                const item = document.createElement('div');
                item.className = 'queue-item';
                item.onclick = () => playTrack(track);
                item.innerHTML = `
                    <div>
                        <strong>${track.title}</strong><br>
                        <small>${track.artist}</small>
                    </div>
                    <span>${track.duration}</span>
                `;
                recentTracksEl.appendChild(item);
            });
        }
        
        // Обновление избранного
        function updateFavoriteTracks() {
            const favoriteTracksEl = document.getElementById('favoriteTracks');
            favoriteTracksEl.innerHTML = '';
            
            playerState.favoriteTracks.forEach(track => {
                const item = document.createElement('div');
                item.className = 'queue-item';
                item.onclick = () => playTrack(track);
                item.innerHTML = `
                    <div>
                        <strong>${track.title}</strong><br>
                        <small>${track.artist}</small>
                    </div>
                    <span>${track.duration}</span>
                `;
                favoriteTracksEl.appendChild(item);
            });
        }
        
        // Воспроизведение трека
        function playTrack(track) {
            const playlist = musicLibrary.playlists.find(p => 
                p.tracks.some(t => t.id === track.id)
            );
            
            if (playlist) {
                playerState.currentPlaylist = playlist.id;
                playerState.currentTrackIndex = playlist.tracks.findIndex(t => t.id === track.id);
                playerState.currentTime = 0;
                updatePlayerDisplay();
                
                if (!playerState.isPlaying) {
                    togglePlay();
                }
            }
        }
        
        // Инициализация при загрузке страницы
        window.onload = initPlayer;
    </script>
</body>
</html>