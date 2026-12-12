document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('subbab-quiz-container');
    const submitBtn = document.getElementById('btn-submit-subbab-quiz');
    const scoreBadge = document.getElementById('subbab-score-badge');
    const questions = window.SUBBAB_QUIZ_DATA || [];

    if (!container || questions.length === 0) return;

    const letters = ['A', 'B', 'C', 'D', 'E'];
    const userAnswers = {};

    container.innerHTML = questions.map((item, idx) => `
        <div class="quiz-item" data-q="${idx}">
            <div class="quiz-q">${idx + 1}. ${item.q}</div>
            <div class="quiz-options">
                ${item.options.map((opt, optIdx) => `
                    <button type="button"
                            class="quiz-opt subbab-opt-btn"
                            data-q="${idx}"
                            data-opt="${optIdx}">
                        <strong>${letters[optIdx]}.</strong> ${opt}
                    </button>
                `).join('')}
            </div>
            <div class="quiz-exp" id="subbab_exp_${idx}"></div>
        </div>
    `).join('');

    container.querySelectorAll('.subbab-opt-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const qIdx = btn.dataset.q;
            const optIdx = parseInt(btn.dataset.opt, 10);
            userAnswers[qIdx] = optIdx;

            container.querySelectorAll(`.subbab-opt-btn[data-q="${qIdx}"]`).forEach(b => {
                b.style.borderColor = '';
                b.style.background = '';
                b.style.color = '';
            });

            btn.style.borderColor = 'var(--moss-primary, #4e8263)';
            btn.style.background = 'rgba(78, 130, 99, 0.14)';
        });
    });

    submitBtn.addEventListener('click', () => {
        let correct = 0;

        questions.forEach((item, idx) => {
            const chosen = userAnswers[idx];
            const expEl = document.getElementById(`subbab_exp_${idx}`);
            const optBtns = container.querySelectorAll(`.subbab-opt-btn[data-q="${idx}"]`);

            optBtns.forEach(b => {
                b.classList.remove('correct', 'wrong');
                b.style.borderColor = '';
                b.style.background = '';
                b.style.color = '';
            });

            if (chosen === undefined) {
                expEl.textContent = '⚠ Pilih salah satu jawaban terlebih dahulu.';
                expEl.classList.add('show');
                return;
            }

            if (chosen === item.answer) {
                correct++;
                optBtns[chosen].classList.add('correct');
                expEl.textContent = '✓ Jawaban Benar!';
            } else {
                optBtns[chosen].classList.add('wrong');
                optBtns[item.answer].classList.add('correct');
                expEl.textContent = `✗ Kurang tepat. Jawaban yang benar adalah ${letters[item.answer]}. ${item.options[item.answer]}`;
            }

            expEl.classList.add('show');
        });

        const score = Math.round((correct / questions.length) * 100);
        scoreBadge.textContent = `Skor Sub-Bab: ${score}%`;
        scoreBadge.style.borderColor = score >= 70 ? 'var(--moss-primary, #4e8263)' : 'var(--red-danger, #c94040)';
    });
});