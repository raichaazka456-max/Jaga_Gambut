const gambutPayload = window.GAMBUT || {};
const quizQuestions = gambutPayload.quiz || [];
const quizMeta = Object.assign({
    mode: 'aksi3r',
    scoreType: 'quiz',
    timePerQuestion: 20,
    startIcon: '🎮',
    startTitle: 'Siap Mengikuti Kuis Aksi?',
    startDesc: 'Jawab pertanyaan tentang cara menjaga dan memulihkan lahan gambut. Setiap soal memiliki waktu 20 detik.',
    startButtonText: 'Mulai Kuis',
    resultTitle: 'Kuis selesai!',
    perfectAchievement: 'Ahli Restorasi Gambut!',
    saveToServer: true,
    storageKey: null,
    nextAction: null,
}, gambutPayload.quizMeta || {});

let quizAnswers = [];
let currentQuestion = 0;
let timerInterval = null;
let nextQuestionTimeout = null;
let timeLeft = quizMeta.timePerQuestion;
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
    gain.gain.exponentialRampToValueAtTime(0.25, audioContext.currentTime + 0.02);
    gain.gain.exponentialRampToValueAtTime(0.001, audioContext.currentTime + 0.35);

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
    gain.gain.exponentialRampToValueAtTime(0.2, audioContext.currentTime + 0.02);
    gain.gain.exponentialRampToValueAtTime(0.001, audioContext.currentTime + 0.35);

    oscillator.connect(gain);
    gain.connect(audioContext.destination);

    oscillator.start();
    oscillator.stop(audioContext.currentTime + 0.35);
}

function getSavedQuizRecord(storageKey) {
    if (!storageKey) return null;
    try {
        const raw = localStorage.getItem(`gambut_quiz_${storageKey}`);
        return raw ? JSON.parse(raw) : null;
    } catch (e) {
        return null;
    }
}

function saveQuizRecord(storageKey, record) {
    if (!storageKey) return;
    try {
        const existing = getSavedQuizRecord(storageKey);
        const bestPercent = existing ? Math.max(existing.percent || 0, record.percent) : record.percent;
        const bestCorrect = existing ? Math.max(existing.correct || 0, record.correct) : record.correct;
        localStorage.setItem(`gambut_quiz_${storageKey}`, JSON.stringify({
            correct: bestCorrect,
            lastCorrect: record.correct,
            total: record.total,
            percent: bestPercent,
            lastPercent: record.percent,
            updatedAt: Date.now(),
        }));
    } catch (e) {
        
    }
}

function updateQuizStatusBadge(record) {
    const badge = document.getElementById('subbab-score-badge');
    if (!badge || !record) return;
    badge.textContent = `Nilai Terbaik: ${record.percent}% (${record.correct}/${record.total})`;
    badge.classList.toggle('pill-done', record.percent >= 60);
}

function clearTimers() {
    clearInterval(timerInterval);
    clearTimeout(nextQuestionTimeout);
    timerInterval = null;
    nextQuestionTimeout = null;
}

function showQuizStart() {
    clearTimers();
    clearQuizResult();

    currentQuestion = 0;
    quizAnswers = [];

    const topbar = document.getElementById('kahootTopbar');
    const progress = document.getElementById('kahootProgress');
    const resetButton = document.querySelector('#kuis .btn-reset') || document.querySelector('.btn-reset');
    const container = document.getElementById('quizContainer');

    if (!container) return;

    if (topbar) topbar.style.display = 'none';
    if (progress) progress.style.display = 'none';
    if (resetButton) resetButton.style.display = 'none';

    const saved = getSavedQuizRecord(quizMeta.storageKey);
    updateQuizStatusBadge(saved);

    const savedBanner = saved
        ? `<div class="quiz-prev-score">Skor terbaikmu sebelumnya: <strong>${saved.percent}%</strong> (${saved.correct}/${saved.total} benar)</div>`
        : '';

    container.innerHTML = `
        <div class="quiz-start-screen">
            <div class="quiz-start-icon">${quizMeta.startIcon}</div>

            <h3>${quizMeta.startTitle}</h3>

            <p>${quizMeta.startDesc}</p>

            <div class="quiz-start-meta">
                <span>📝 ${quizQuestions.length} Soal</span>
                <span>⏱️ ${quizMeta.timePerQuestion} Detik / Soal</span>
            </div>

            ${savedBanner}

            <button type="button" class="btn-start-quiz" onclick="startQuiz()">
                ${quizMeta.startButtonText}
            </button>
        </div>
    `;
}

function startQuiz() {
    if (quizQuestions.length === 0) return;

    clearTimers();
    clearQuizResult();
    quizAnswers = [];
    currentQuestion = 0;

    const topbar = document.getElementById('kahootTopbar');
    const progress = document.getElementById('kahootProgress');
    const resetButton = document.querySelector('#kuis .btn-reset') || document.querySelector('.btn-reset');

    if (topbar) topbar.style.display = 'flex';
    if (progress) progress.style.display = 'block';
    if (resetButton) resetButton.style.display = 'inline-block';

    renderQuizQuestion();
}

function renderQuizQuestion() {
    clearTimers();

    answerLocked = false;

    const item = quizQuestions[currentQuestion];
    const container = document.getElementById('quizContainer');
    const counter = document.getElementById('quizCounter');
    const progress = document.getElementById('quizProgress');

    if (counter) {
        counter.textContent = `Soal ${currentQuestion + 1} dari ${quizQuestions.length}`;
    }

    if (progress) {
        progress.style.width = `${((currentQuestion + 1) / quizQuestions.length) * 100}%`;
    }

    const topicHtml = item.bab
        ? `<div class="quiz-topic-badge">${item.bab}</div>`
        : '';

    container.innerHTML = `
        <div class="quiz-item kahoot-question-card">
            ${topicHtml}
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
                ${item.exp || ''}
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

    timeLeft = quizMeta.timePerQuestion;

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
    if (explanation && item.exp) {
        explanation.style.display = 'block';
        explanation.classList.add('show');
    }

    nextQuestionTimeout = setTimeout(() => {
        currentQuestion++;

        if (currentQuestion < quizQuestions.length) {
            renderQuizQuestion();
        } else {
            finishQuiz();
        }
    }, 2200);
}

function getEvaluationGrade(percent) {
    if (percent >= 85) return 'Sangat Baik — Pemahaman materi gambut sangat kuat!';
    if (percent >= 70) return 'Baik — Kamu sudah memahami sebagian besar materi.';
    if (percent >= 50) return 'Cukup — Coba baca ulang materi yang masih keliru.';
    return 'Perlu Pendalaman — Pelajari kembali sub-bab materi sebelum mengulang.';
}

async function finishQuiz() {
    clearTimers();

    const correct = quizQuestions.filter((question, index) => quizAnswers[index] === question.answer).length;
    const total = quizQuestions.length;
    const percent = total > 0 ? Math.round((correct / total) * 100) : 0;
    const score = percent;

    const resultBox = document.getElementById('quizResult');
    const topbar = document.getElementById('kahootTopbar');
    const progress = document.getElementById('kahootProgress');
    const container = document.getElementById('quizContainer');

    if (topbar) topbar.style.display = 'none';
    if (progress) progress.style.display = 'none';
    if (container && quizMeta.mode !== 'aksi3r') {
        container.innerHTML = '';
    }

    resultBox.className = 'game-feedback success';
    resultBox.style.display = 'block';

    const gradeLine = quizMeta.mode === 'aksi3r'
        ? ''
        : `<div class="quiz-grade-line">${getEvaluationGrade(percent)}</div>`;

    resultBox.innerHTML = `
        🎉 ${quizMeta.resultTitle}<br>
        Jawaban benar:
        <strong>${correct} dari ${total}</strong><br>
        Skor kamu:
        <strong>${score} / 100</strong>
        ${gradeLine}
    `;

    if (quizMeta.storageKey) {
        saveQuizRecord(quizMeta.storageKey, { correct, total, percent });
        updateQuizStatusBadge(getSavedQuizRecord(quizMeta.storageKey));
    }

    if (quizMeta.saveToServer && typeof postScore === 'function') {
        const response = await postScore({
            type: quizMeta.scoreType || 'quiz',
            answers: quizAnswers,
        });
        const note = document.createElement('div');
        note.innerHTML = saveNoteHtml(response);
        resultBox.appendChild(note);
    }

    if (correct === total && quizMeta.perfectAchievement) {
        const achievement = document.createElement('div');
        achievement.className = 'quiz-achievement';
        achievement.innerHTML = `
            🏆 Pencapaian:
            <strong>${quizMeta.perfectAchievement}</strong>
        `;
        resultBox.appendChild(achievement);
    }

    if (quizMeta.nextAction && quizMeta.nextAction.url) {
        const nextWrap = document.createElement('div');
        nextWrap.className = 'quiz-result-next';
        nextWrap.innerHTML = `<a href="${quizMeta.nextAction.url}" class="primary-button">${quizMeta.nextAction.label}</a>`;
        resultBox.appendChild(nextWrap);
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
