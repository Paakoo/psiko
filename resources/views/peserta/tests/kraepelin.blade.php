@extends('layouts.app')

@section('title', 'Tes Kraepelin')

@section('content')
<h1 style="margin-bottom: 24px;">Tes Kraepelin</h1>

<div class="card" style="margin-bottom: 20px;">
    <p><strong>Kegiatan:</strong> {{ $activity->name }}</p>
    @if($activityTest->duration_minutes)
        <p><strong>Durasi:</strong> {{ $activityTest->duration_minutes }} menit</p>
    @endif
    @if($activityTest->instructions)
    @if($activityTest->instructions)
        <p><strong>Instruksi:</strong> {{ $activityTest->instructions }}</p>
    @endif
    @else
        <p><strong>Instruksi Default:</strong> Jumlahkan dua angka bersebelahan dari bawah ke atas. Jika hasil penjumlahan 2 digit (misal 12), tulis angka belakangnya saja (2). Kerjakan secepat dan seteliti mungkin.</p>
    @endif
</div>

<div class="card">
    <h2 style="color: #2563eb; margin-bottom: 16px;">Tes Kraepelin</h2>
    <p style="margin-bottom: 12px; color: #6b7280;">Isi jawaban dengan satu digit (0-9). Tekan angka di numpad, jawaban langsung tersimpan dan soal berpindah otomatis ke nomor berikutnya.</p>

    <form id="kraepelin-form" action="{{ route('peserta.test.submit-kraepelin', $activity) }}" method="POST">
        @csrf
        <input type="hidden" name="answers" id="answers-payload" value="[]">

        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px; margin-bottom: 16px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 12px; flex-wrap: wrap;">
                <div><strong>Soal <span id="current-number">1</span> / <span id="total-number">{{ $questionsCount ?? 40 }}</span></strong></div>
                <div style="font-size: 0.875rem; color: #475569;">Terjawab: <strong id="answered-count">0</strong></div>
            </div>

            <div style="height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin-bottom: 16px;">
                <div id="progress-fill" style="height: 100%; width: 0%; background: #22c55e;"></div>
            </div>

            <div style="text-align: center; margin-bottom: 16px;">
                <div style="font-size: 2rem; font-weight: 700; color: #0f172a; letter-spacing: 0.5px;">
                    <span id="top-number">0</span> + <span id="bottom-number">0</span> = <span id="current-answer" style="display: inline-block; min-width: 28px; border-bottom: 2px solid #64748b;">&nbsp;</span>
                </div>
                <div style="font-size: 0.875rem; color: #64748b; margin-top: 8px;">Jika hasil 2 digit, ambil angka belakang.</div>
            </div>

            <div id="numpad" style="display: grid; grid-template-columns: repeat(3, minmax(80px, 1fr)); gap: 10px; max-width: 340px; margin: 0 auto 12px auto;"></div>
        </div>

        <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
            <button type="submit" class="btn btn-success">Selesai Tes</button>
        </div>
    </form>

    <p style="margin-top: 12px; color: #6b7280; font-size: 0.875rem;">
        Jumlah soal: <strong id="question-count">0</strong>
    </p>
</div>

<script>
    (function () {
        const totalQuestions = {{ $questionsCount ?? 40 }};
        const questions = [];
        const answers = Array(totalQuestions).fill(null);
        let currentIndex = 0;

        const answersPayload = document.getElementById('answers-payload');
        const questionCount = document.getElementById('question-count');
        const form = document.getElementById('kraepelin-form');
        const numpadContainer = document.getElementById('numpad');
        const currentNumberEl = document.getElementById('current-number');
        const totalNumberEl = document.getElementById('total-number');
        const answeredCountEl = document.getElementById('answered-count');
        const progressFillEl = document.getElementById('progress-fill');
        const topNumberEl = document.getElementById('top-number');
        const bottomNumberEl = document.getElementById('bottom-number');
        const currentAnswerEl = document.getElementById('current-answer');

        function randomDigit() {
            return Math.floor(Math.random() * 10);
        }

        function countAnswered() {
            return answers.filter((item) => item !== null).length;
        }

        function updateMeta() {
            const answered = countAnswered();
            const progress = (answered / totalQuestions) * 100;

            answeredCountEl.textContent = String(answered);
            progressFillEl.style.width = progress + '%';
            currentNumberEl.textContent = String(currentIndex + 1);

            const currentAnswer = answers[currentIndex];
            currentAnswerEl.textContent = currentAnswer === null ? '\u00A0' : String(currentAnswer);
        }

        function renderCurrentQuestion() {
            const item = questions[currentIndex];
            topNumberEl.textContent = String(item.top_number);
            bottomNumberEl.textContent = String(item.bottom_number);

            updateMeta();
        }

        function serializeAnswers() {
            const payload = [];

            questions.forEach(function (question, index) {
                if (answers[index] === null) {
                    return;
                }

                payload.push({
                    top_number: question.top_number,
                    bottom_number: question.bottom_number,
                    user_answer: answers[index],
                });
            });

            answersPayload.value = JSON.stringify(payload);
            return payload;
        }

        function buildQuestions() {
            questions.length = 0;

            for (let i = 0; i < totalQuestions; i++) {
                questions.push({
                    top_number: randomDigit(),
                    bottom_number: randomDigit(),
                });
                answers[i] = null;
            }

            currentIndex = 0;
            renderCurrentQuestion();
            serializeAnswers();
        }

        function goNext() {
            if (currentIndex < totalQuestions - 1) {
                currentIndex += 1;
                renderCurrentQuestion();
            }
        }

        function goPrev() {
            if (currentIndex > 0) {
                currentIndex -= 1;
                renderCurrentQuestion();
            }
        }

        function setAnswerAndAdvance(digit) {
            answers[currentIndex] = digit;
            serializeAnswers();

            // If this is the last question, auto-submit the form
            if (currentIndex === totalQuestions - 1) {
                form.submit();
                return;
            }

            // Otherwise, advance to next question
            if (currentIndex < totalQuestions - 1) {
                currentIndex += 1;
            }

            renderCurrentQuestion();
        }

        function clearCurrentAnswer() {
            answers[currentIndex] = null;
            serializeAnswers();
            renderCurrentQuestion();
        }

        function createNumpad() {
            const keys = [1, 2, 3, 4, 5, 6, 7, 8, 9, 0];
            numpadContainer.innerHTML = '';

            keys.forEach(function (digit) {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = String(digit);
                button.style.height = '48px';
                button.style.border = '1px solid #94a3b8';
                button.style.borderRadius = '8px';
                button.style.background = '#ffffff';
                button.style.fontSize = '1.125rem';
                button.style.fontWeight = '700';
                button.style.cursor = 'pointer';
                button.addEventListener('click', function () {
                    setAnswerAndAdvance(digit);
                });

                numpadContainer.appendChild(button);
            });

            const fillerA = document.createElement('div');
            const fillerB = document.createElement('div');
            numpadContainer.insertBefore(fillerA, numpadContainer.children[9]);
            numpadContainer.appendChild(fillerB);
        }

        function bindEvents() {
            form.addEventListener('submit', function (event) {
                const payload = serializeAnswers();

                if (payload.length === 0) {
                    event.preventDefault();
                    alert('Silakan isi minimal 1 jawaban sebelum submit.');
                }
            });
        }

        function init() {
            totalNumberEl.textContent = String(totalQuestions);
            questionCount.textContent = String(totalQuestions);

            createNumpad();
            bindEvents();
            buildQuestions();
        }

        init();
    })();
</script>

<div style="margin-top: 20px;">
    <a href="{{ route('peserta.activity.show', $activity) }}" class="btn">Kembali</a>
</div>
@endsection
