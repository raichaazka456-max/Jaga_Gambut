const quizQuestions = window.GAMBUT.quiz;
let quizAnswers = [];
let currentQuestion = 0;
let timerInterval = null;
let timeLeft = 20;
let answerLocked = false;

function playCorrectSound() {
    const AudioContext = window.AudioContext || window.webkitAudioContext;

    if (!AudioContext) return;

    const audioContext = new AudioContext();
    const oscillator = audioContext.createOscillator();
    const gain = audioContext.createGain();

    oscillator.type = 'sine';
    oscillator.frequency.setValueAtTime(660, audioContext.currentTime);
    oscillator.frequency.setValueAtTime(880, audioContext.currentTime + 0.12);

    gain.gain.setValueAtTime(0.001, audioContext.currentTime);
    gain.gain.exponentialRampToValueAtTime(
        0.25,
        audioContext.currentTime + 0.02
    );
    gain.gain.exponentialRampToValueAtTime(
        0.001,
        audioContext.currentTime + 0.35
    );

    oscillator.connect(gain);
    gain.connect(audioContext.destination);

    oscillator.start();
    oscillator.stop(audioContext.currentTime + 0.35);
}

function playWrongSound() {
    const AudioContext = window.AudioContext || window.webkitAudioContext;

    if (!AudioContext) return;

    const audioContext = new AudioContext();
    const oscillator = audioContext.createOscillator();
    const gain = audioContext.createGain();

    oscillator.type = 'sawtooth';
    oscillator.frequency.setValueAtTime(220, audioContext.currentTime);
    oscillator.frequency.setValueAtTime(150, audioContext.currentTime + 0.15);

    gain.gain.setValueAtTime(0.001, audioContext.currentTime);
    gain.gain.exponentialRampToValueAtTime(
        0.2,
        audioContext.currentTime + 0.02
    );
    gain.gain.exponentialRampToValueAtTime(
        0.001,
        audioContext.currentTime + 0.35
    );

    oscillator.connect(gain);
    gain.connect(audioContext.destination);

    oscillator.start();
    oscillator.stop(audioContext.currentTime + 0.35);
}

function showQuizStart() {
    clearInterval(timerInterval);
    clearQuizResult();

    currentQuestion = 0;
    quizAnswers = [];

    const topbar = document.getElementById('kahootTopbar');
    const progress = document.getElementById('kahootProgress');
    const resetButton = document.querySelector('.btn-reset');
    const container = document.getElementById('quizContainer');

    if (topbar) {
        topbar.style.display = 'none';
    }

    if (progress) {
        progress.style.display = 'none';
    }

    if (resetButton) {
        resetButton.style.display = 'none';
    }

    container.innerHTML = `
        <div class="quiz-start-screen">
            <div class="quiz-start-icon">🎮</div>

            <h3>Siap Mengikuti Kuis Aksi?</h3>

            <p>
                Jawab pertanyaan tentang cara menjaga dan memulihkan
                lahan gambut. Setiap soal memiliki waktu 20 detik.
            </p>

            <button class="btn-start-quiz" onclick="startQuiz()">
                Mulai Kuis
            </button>
        </div>
    `;
}

function startQuiz() {
    quizAnswers = [];
    currentQuestion = 0;

    const topbar = document.getElementById('kahootTopbar');
    const progress = document.getElementById('kahootProgress');
    const resetButton = document.querySelector('.btn-reset');

    if (topbar) {
        topbar.style.display = 'flex';
    }

    if (progress) {
        progress.style.display = 'block';
    }

    if (resetButton) {
        resetButton.style.display = 'inline-block';
    }

    renderQuizQuestion();
}

function renderQuizQuestion() {
    clearInterval(timerInterval);

    answerLocked = false;

    const item = quizQuestions[currentQuestion];
    const container = document.getElementById('quizContainer');

    const counter = document.getElementById('quizCounter');
    const progress = document.getElementById('quizProgress');

    if (counter) {
        counter.textContent =
            `Soal ${currentQuestion + 1} dari ${quizQuestions.length}`;
    }

    if (progress) {
        progress.style.width =
            `${((currentQuestion + 1) / quizQuestions.length) * 100}%`;
    }

    container.innerHTML = `
        <div class="quiz-item kahoot-question-card">
            <div class="quiz-q">
                ${item.q}
            </div>

            <div class="kahoot-options">
                ${item.options.map((option, index) => `
                    <button
                        type="button"
                        class="kahoot-option option-${index}"
                        onclick="answerQuiz(${index}, this, false)">

                        <span class="answer-letter">
                            ${String.fromCharCode(65 + index)}
                        </span>

                        <span>${option}</span>
                    </button>
                `).join('')}
            </div>

            <div class="quiz-exp" id="quizExplanation">
                ${item.exp}
            </div>
        </div>
    `;

    const explanation = document.getElementById('quizExplanation');

    if (explanation) {
        explanation.style.display = 'none';
    }

    startTimer();
}

function startTimer() {
    clearInterval(timerInterval);

    timeLeft = 20;

    const timer = document.getElementById('quizTimer');

    if (timer) {
        timer.textContent = timeLeft;
        timer.classList.remove('timer-warning');
    }

    timerInterval = setInterval(() => {
        timeLeft--;

        if (timer) {
            timer.textContent = timeLeft;
        }

        if (timeLeft <= 5 && timer) {
            timer.classList.add('timer-warning');
        }

        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            answerQuiz(-1, null, true);
        }
    }, 1000);
}


function answerQuiz(answerIndex, selectedButton, isTimeout = false) {
    if (answerLocked) {
        return;
    }

    answerLocked = true;
    clearInterval(timerInterval);

    const item = quizQuestions[currentQuestion];
    const buttons = document.querySelectorAll('.kahoot-option');
    const questionCard = document.querySelector('.kahoot-question-card');

    quizAnswers[currentQuestion] = answerIndex;

    buttons.forEach((button, index) => {
        button.disabled = true;
        if (index === item.answer) {
            button.classList.add('correct');

            button.innerHTML = `
                <span class="answer-letter">✓</span>
                <span>${item.options[index]}</span>
            `;
        }
    });

    if (isTimeout) {
        playWrongSound();

        const timeoutMessage = document.createElement('div');

        timeoutMessage.className = 'correct-answer-note';
        timeoutMessage.innerHTML = `
            ⏰ Waktu habis!<br>
            Jawaban yang benar:
            <strong>${item.options[item.answer]}</strong>
        `;

        questionCard.appendChild(timeoutMessage);
    } else if (answerIndex === item.answer) {
        selectedButton.classList.add('correct');
        playCorrectSound();
    } else {
        selectedButton.classList.add('wrong');
        playWrongSound();

        const wrongMessage = document.createElement('div');

        wrongMessage.className = 'correct-answer-note';
        wrongMessage.innerHTML = `
            Jawaban yang benar:
            <strong>${item.options[item.answer]}</strong>
        `;

        questionCard.appendChild(wrongMessage);
    }

    const explanation = document.getElementById('quizExplanation');

    if (explanation) {
        explanation.style.display = 'block';
        explanation.classList.add('show');
    }
    setTimeout(() => {
        currentQuestion++;

        if (currentQuestion < quizQuestions.length) {
            renderQuizQuestion();
        } else {
            finishQuiz();
        }
    }, 2200);
}

async function finishQuiz() {
    clearInterval(timerInterval);

    const correct = quizQuestions.filter((question, index) => {
        return quizAnswers[index] === question.answer;
    }).length;

    const score = correct * 100;
    const resultBox = document.getElementById('quizResult');

    const topbar = document.getElementById('kahootTopbar');
    const progress = document.getElementById('kahootProgress');

    if (topbar) {
        topbar.style.display = 'none';
    }

    if (progress) {
        progress.style.display = 'none';
    }

    resultBox.className = 'game-feedback success';
    resultBox.style.display = 'block';
    resultBox.innerHTML = `
        🎉 Kuis selesai!<br>
        Jawaban benar:
        <strong>${correct} dari ${quizQuestions.length}</strong><br>
        Skor kamu:
        <strong>${score}</strong>
    `;
    const response = await postScore({
        type: 'quiz',
        answers: quizAnswers
    });
    const note = document.createElement('div');
    note.innerHTML = saveNoteHtml(response);
    resultBox.appendChild(note);
    if (correct === quizQuestions.length) {
        const achievement = document.createElement('div');

        achievement.className = 'quiz-achievement';
        achievement.innerHTML = `
            🏆 Achievement terbuka:
            <strong>Ahli Restorasi Gambut!</strong>
        `;
        resultBox.appendChild(achievement);
    }
}

function clearQuizResult() {
    const result = document.getElementById('quizResult');

    if (result) {
        result.style.display = 'none';
        result.innerHTML = '';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    showQuizStart();
});