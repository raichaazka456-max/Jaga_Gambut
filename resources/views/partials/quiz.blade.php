<section id="kuis" class="card-section">
    <div class="section-header {{ !empty($showQuizStatusBadge) ? 'quiz-section-header-row' : '' }}">
        <div>
            <h2>{{ $quizTitle ?? '6. Kuis Aksi Restorasi Gambut' }}</h2>
            <p>
                @isset($quizDesc)
                    {{ $quizDesc }}
                @else
                    Uji pemahamanmu mengenai strategi
                    <strong>Rewetting</strong>,
                    <strong>Revegetation</strong>, dan
                    <strong>Revitalization</strong>.
                @endisset
            </p>
        </div>
        @if(!empty($showQuizStatusBadge))
            <span id="subbab-score-badge" class="pill">Belum Dikerjakan</span>
        @endif
    </div>
    <div class="kahoot-topbar" id="kahootTopbar" style="display:none;">
        <span id="quizCounter">
            Soal 1
        </span>

        <span class="quiz-time">
            ⏱️ Waktu:
            <strong id="quizTimer">20</strong>
            detik
        </span>
    </div>

    <div class="kahoot-progress" id="kahootProgress" style="display:none;">
        <div id="quizProgress"></div>
    </div>

    <div class="quiz-list" id="quizContainer"></div>

    <div
        id="quizResult"
        class="game-feedback"
        style="display:none;margin-top:1.2rem;">
    </div>

    <div style="margin-top:1rem;">
        <button
            type="button"
            class="btn-reset"
            onclick="showQuizStart()"
            style="display:none;">
            Ulangi Kuis
        </button>
    </div>
</section>
