<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Typing Speed Game</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">

</head>
<body>
    <div class="container typing-container">
        <h1>Typing Speed Game</h1>
        <div class="nickname-input">
            <label>Nickname: <input type="text" id="nickname" placeholder="Enter your nickname"></label>
        </div>
        <div class="difficulty">
            <label>Difficulty:</label>
            <select id="difficulty">
                <option value="easy">Easy (~50 words)</option>
                <option value="medium">Medium (~100 words)</option>
                <option value="hard">Hard (~150 words)</option>
                <option value="hardcore">HardCore (~300 words)</option>
            </select>
            <button id="start-btn">Start Game</button>
        </div>
        <div id="start-message" style="text-align: center; font-size: 18px; color: #666; margin-bottom: 10px; display: none;">Start typing</div>
        <div id="text-display"></div>
        <textarea id="typing-input" placeholder="Start typing here..." spellcheck="true"></textarea>
        <div class="stats">
            <div id="time">0.0</div>
            <div>
                <p>WPM: <span id="wpm">0</span></p>
                <p>Accuracy: <span id="accuracy">100</span>%</p>
            </div>
        </div>
        <div class="leaderboard">
            <h2>Leaderboard</h2>
            <table id="leaderboard-table">
                <tr><th>Nickname</th><th>Difficulty</th><th>Time</th><th>WPM</th></tr>
            </table>
        </div>
        <a href="{{ url('/') }}" class="back-btn">Back to Home</a>
    </div>

    <script>
        const textDisplay = document.getElementById('text-display');
        const difficultySelect = document.getElementById('difficulty');
        const startBtn = document.getElementById('start-btn');
        const timeEl = document.getElementById('time');
        const wpmEl = document.getElementById('wpm');
        const accuracyEl = document.getElementById('accuracy');
        const nicknameInput = document.getElementById('nickname');
        const startMessage = document.getElementById('start-message');
        const leaderboardTable = document.getElementById('leaderboard-table');
        const typingInput = document.getElementById('typing-input');

        let startTime;
        let timer;
        let text = '';
        let totalWords;
        let typedText = '';

        const sampleTexts = {
            easy: "The quick brown fox jumps over the lazy dog. This is a simple sentence for typing practice. Keep your fingers on the home row. Practice makes perfect. Typing speed improves with regular exercise. Focus on accuracy first, then speed. Good luck with your typing test.",
            medium: "The quick brown fox jumps over the lazy dog. This is a longer paragraph for medium difficulty typing practice. Keep your fingers on the home row and maintain good posture. Practice makes perfect, so type regularly to improve your skills. Typing speed and accuracy are both important. Focus on one word at a time. Good luck with your typing test. Remember to breathe and stay relaxed.",
            hard: "The quick brown fox jumps over the lazy dog. This is an even longer paragraph designed for hard difficulty typing practice. Keep your fingers on the home row, maintain good posture, and avoid looking at the keyboard. Practice makes perfect, so dedicate time each day to improve your skills. Typing speed and accuracy are crucial for productivity. Focus on one word at a time, and don't worry about mistakes. Good luck with your typing test. Remember to breathe, stay relaxed, and take breaks if needed.",
            hardcore: "The quick brown fox jumps over the lazy dog. This is a very long paragraph for hardcore difficulty typing practice. Keep your fingers on the home row, maintain excellent posture, and never look at the keyboard. Practice makes perfect, so commit to daily typing exercises to dramatically improve your skills. Typing speed and accuracy are essential for professional work. Focus on one word at a time, correct errors immediately, and build muscle memory. Good luck with your typing test. Remember to breathe deeply, stay relaxed, take short breaks, and stay hydrated. Consistency is key to becoming a fast typist."
        };

        function initGame() {
            const difficulty = difficultySelect.value;
            text = sampleTexts[difficulty];
            const chars = text.split('');
            textDisplay.innerHTML = chars.map(char => `<span class="char">${char}</span>`).join('');
            typedText = '';
            typingInput.value = '';
            typingInput.focus();
            totalWords = text.split(/\s+/).filter(w => w).length;
            timeEl.innerText = '0.0';
            wpmEl.innerText = '0';
            accuracyEl.innerText = '100';
            clearInterval(timer);
            startTime = null;
            startMessage.style.display = 'block';
        }

        function updateStats() {
            // Normalize typed input (remove CRs from Windows newlines) and compare per-char
            const typed = (typedText || '').replace(/\r/g, '');
            const charSpans = textDisplay.querySelectorAll('.char');
            let correctChars = 0;
            let totalTypedChars = typed.length;

            // Character-level feedback
            for (let i = 0; i < charSpans.length; i++) {
                charSpans[i].classList.remove('typed-correct', 'typed-incorrect', 'almost');
                if (i < typed.length) {
                    const typedChar = typed.charAt(i);
                    const targetChar = text.charAt(i);
                    if (typedChar === targetChar) {
                        charSpans[i].classList.add('typed-correct');
                        correctChars++;
                    } else {
                        charSpans[i].classList.add('typed-incorrect');
                    }
                }
                // If not typed, keep 'char' which is gray
            }

            const accuracy = totalTypedChars > 0 ? Math.round((correctChars / totalTypedChars) * 100) : 100;
            accuracyEl.innerText = accuracy;

            if (startTime) {
                const time = (Date.now() - startTime) / 1000 / 60;
                const wpm = time > 0 ? Math.round((typed.split(/\s+/).filter(w => w).length) / time) : 0;
                wpmEl.innerText = wpm;
            }

            if (typed === text) {
                clearInterval(timer);
                const time = ((Date.now() - startTime) / 1000).toFixed(1);
                const finalWpm = Math.round((text.split(/\s+/).filter(w => w).length) / (parseFloat(time) / 60));
                alert(`Finished! Time: ${time}s, WPM: ${finalWpm}, Accuracy: ${accuracy}%`);
                saveScore(nicknameInput.value || 'Anonymous', difficultySelect.value, parseFloat(time), finalWpm);
                displayLeaderboard();
                typingInput.disabled = true; // Disable input after finishing
            }
        }

        function saveScore(nickname, difficulty, time, wpm) {
            const scores = JSON.parse(localStorage.getItem('typingScores') || '[]');
            scores.push({ nickname, difficulty, time, wpm });
            scores.sort((a, b) => a.time - b.time); // Sort by time ascending
            localStorage.setItem('typingScores', JSON.stringify(scores.slice(0, 10))); // Keep top 10
        }

        function displayLeaderboard() {
            const scores = JSON.parse(localStorage.getItem('typingScores') || '[]');
            leaderboardTable.innerHTML = '<tr><th>Nickname</th><th>Difficulty</th><th>Time (s)</th><th>WPM</th></tr>';
            scores.forEach(score => {
                leaderboardTable.innerHTML += `<tr><td>${score.nickname}</td><td>${score.difficulty}</td><td>${score.time}</td><td>${score.wpm}</td></tr>`;
            });
        }

        typingInput.addEventListener('input', () => {
            if (startMessage.style.display !== 'none') {
                startMessage.style.display = 'none';
            }
            if (!startTime) {
                startTime = Date.now();
                timer = setInterval(() => {
                    const elapsed = (Date.now() - startTime) / 1000;
                    timeEl.innerText = elapsed.toFixed(1);
                }, 100);
            }
            typedText = typingInput.value;
            updateStats();
        });

        // Prevent Enter key inside the typing textarea from bubbling up and starting the game
        typingInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                // Allow newline in textarea but prevent global handlers
                e.stopPropagation();
                return;
            }
        });

        startBtn.addEventListener('click', initGame);

        document.addEventListener('keydown', (e) => {
            // Only start game with Enter when no input or textarea is focused
            const active = document.activeElement && document.activeElement.tagName;
            if (e.key === 'Enter' && active !== 'INPUT' && active !== 'TEXTAREA') {
                startBtn.click();
            }
        });

        displayLeaderboard();
    </script>
</body>
</html>