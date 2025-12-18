<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory Card Game</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">

</head>
<body>
    <div class="container">
        <h1>Memory Card Game</h1>
        <div class="nickname-input">
            <label>Nickname: <input type="text" id="nickname" placeholder="Enter your nickname"></label>
        </div>
        <div class="difficulty">
            <label>Difficulty:</label>
            <select id="difficulty">
                <option value="easy">Easy (2x2)</option>
                <option value="medium">Medium (3x4)</option>
                <option value="hard">Hard (4x5)</option>
            </select>
            <button id="start-btn">Start Game</button>
        </div>
        <div class="grid" id="grid"></div>
        <div class="stats">
            <p>Time: <span id="time">0</span>s</p>
            <p>Moves: <span id="moves">0</span></p>
            <p>Matches: <span id="matches">0</span></p>
        </div>
        <div class="high-scores">
            <h2>Leaderboard</h2>
            <table id="high-scores-table">
                <tr><th>Nickname</th><th>Difficulty</th><th>Time (s)</th><th>Moves</th></tr>
            </table>
        </div>
        <a href="{{ url('/') }}" class="back-btn">Back to Home</a>
    </div>

    <script>
        const grid = document.getElementById('grid');
        const difficultySelect = document.getElementById('difficulty');
        const startBtn = document.getElementById('start-btn');
        const timeEl = document.getElementById('time');
        const movesEl = document.getElementById('moves');
        const matchesEl = document.getElementById('matches');
        const highScoresTable = document.getElementById('high-scores-table');
        const nicknameInput = document.getElementById('nickname');

        let cards = [];
        let flippedCards = [];
        let matchedPairs = 0;
        let moves = 0;
        let startTime;
        let timer;
        let totalPairs;
        let gridSize;

        const emojis = ['🐶', '🐱', '🐭', '🐹', '🐰', '🦊', '🐻', '🐼', '🐨', '🐯', '🦁', '🐸', '🐵', '🐔', '🐧', '🐦', '🐤', '🐣', '🐥', '🦆'];

        function initGame() {
            const difficulty = difficultySelect.value;
            if (difficulty === 'easy') {
                gridSize = { rows: 2, cols: 2 };
                totalPairs = 2;
            } else if (difficulty === 'medium') {
                gridSize = { rows: 3, cols: 4 };
                totalPairs = 6;
            } else {
                gridSize = { rows: 4, cols: 5 };
                totalPairs = 10;
            }
            grid.style.gridTemplateColumns = `repeat(${gridSize.cols}, 80px)`;
            grid.style.gridTemplateRows = `repeat(${gridSize.rows}, 80px)`;

            cards = emojis.slice(0, totalPairs).concat(emojis.slice(0, totalPairs)).sort(() => Math.random() - 0.5);
            grid.innerHTML = '';
            flippedCards = [];
            matchedPairs = 0;
            moves = 0;
            timeEl.innerText = '0';
            movesEl.innerText = moves;
            matchesEl.innerText = matchedPairs;
            clearInterval(timer);

            cards.forEach((emoji, index) => {
                const card = document.createElement('div');
                card.classList.add('card');
                card.dataset.index = index;
                card.dataset.emoji = emoji;
                card.addEventListener('click', flipCard);
                grid.appendChild(card);
            });
        }

        function flipCard() {
            if (flippedCards.length < 2 && !this.classList.contains('flipped') && !this.classList.contains('matched')) {
                if (!startTime) {
                    startTime = Date.now();
                    timer = setInterval(updateTime, 1000);
                }
                this.classList.add('flipped');
                this.innerText = this.dataset.emoji;
                flippedCards.push(this);

                if (flippedCards.length === 2) {
                    moves++;
                    movesEl.innerText = moves;
                    setTimeout(checkMatch, 1000);
                }
            }
        }

        function checkMatch() {
            const [card1, card2] = flippedCards;
            if (card1.dataset.emoji === card2.dataset.emoji) {
                card1.classList.add('matched');
                card2.classList.add('matched');
                matchedPairs++;
                matchesEl.innerText = matchedPairs;
                if (matchedPairs === totalPairs) {
                    clearInterval(timer);
                    const time = Math.floor((Date.now() - startTime) / 1000);
                    alert(`You won in ${time} seconds with ${moves} moves!`);
                    saveScore(nicknameInput.value || 'Anonymous', difficultySelect.value, time, moves);
                    displayHighScores();
                }
            } else {
                card1.classList.remove('flipped');
                card1.innerText = '';
                card2.classList.remove('flipped');
                card2.innerText = '';
            }
            flippedCards = [];
        }

        function updateTime() {
            const elapsed = Math.floor((Date.now() - startTime) / 1000);
            timeEl.innerText = elapsed;
        }

        function saveScore(nickname, difficulty, time, moves) {
            const scores = JSON.parse(localStorage.getItem('memoryScores') || '[]');
            scores.push({ nickname, difficulty, time, moves });
            scores.sort((a, b) => a.time - b.time); // Sort by time ascending
            localStorage.setItem('memoryScores', JSON.stringify(scores.slice(0, 10))); // Keep top 10
        }

        function displayHighScores() {
            const scores = JSON.parse(localStorage.getItem('memoryScores') || '[]');
            highScoresTable.innerHTML = '<tr><th>Nickname</th><th>Difficulty</th><th>Time (s)</th><th>Moves</th></tr>';
            scores.forEach(score => {
                highScoresTable.innerHTML += `<tr><td>${score.nickname}</td><td>${score.difficulty}</td><td>${score.time}</td><td>${score.moves}</td></tr>`;
            });
        }

        startBtn.addEventListener('click', () => {
            startTime = null;
            initGame();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && document.activeElement !== nicknameInput) {
                startBtn.click();
            }
        });

        displayHighScores();
    </script>
</body>
</html>