<!DOCTYPE html>
<html lang="tk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anonim Anket</title>
    <style>
        @font-face {
            font-family: "Gilroy";
            src: url("{{ asset('fonts/Gilroy-Regular.ttf') }}") format("truetype");
            font-weight: 400;
            font-display: swap;
        }
        @font-face {
            font-family: "Gilroy";
            src: url("{{ asset('fonts/Gilroy-Medium.ttf') }}") format("truetype");
            font-weight: 500;
            font-display: swap;
        }
        @font-face {
            font-family: "Gilroy";
            src: url("{{ asset('fonts/Gilroy-SemiBold.ttf') }}") format("truetype");
            font-weight: 600;
            font-display: swap;
        }
        @font-face {
            font-family: "Gilroy";
            src: url("{{ asset('fonts/Gilroy-Bold.ttf') }}") format("truetype");
            font-weight: 700 800;
            font-display: swap;
        }
        :root {
            color-scheme: light;
            --primary: #6d5ef8;
            --primary-dark: #5a48e6;
            --ink: #181b2e;
            --muted: #6b7080;
        }
        * { box-sizing: border-box; }
        html, body {
            height: 100%;
        }
        body {
            margin: 0;
            font-family: "Gilroy", -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            color: var(--ink);
            min-height: 100vh;
            background: #0f1024;
            background:
                radial-gradient(900px 500px at 15% -10%, rgba(109,94,248,.35), transparent 60%),
                radial-gradient(700px 500px at 110% 10%, rgba(255,113,206,.22), transparent 55%),
                radial-gradient(800px 600px at 50% 120%, rgba(94,164,255,.25), transparent 60%),
                #f5f5fb;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }
        .wrap {
            width: 100%;
            max-width: 560px;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .brand {
            color: var(--ink);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
        }
        .lang-switch {
            display: flex;
            background: rgba(109,94,248,.08);
            border: 1px solid rgba(109,94,248,.18);
            border-radius: 999px;
            padding: 3px;
            gap: 2px;
        }
        .lang-switch button {
            background: transparent;
            color: var(--ink);
            opacity: .55;
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 999px;
            transition: all .15s;
        }
        .lang-switch button:hover {
            opacity: .85;
        }
        .lang-switch button.active {
            background: #fff;
            color: var(--primary-dark);
            opacity: 1;
            box-shadow: 0 2px 8px rgba(20,10,60,.12);
        }
        .card {
            background: #fff;
            border-radius: 22px;
            box-shadow: 0 24px 60px rgba(20, 10, 60, .25), 0 2px 8px rgba(20,10,60,.06);
            padding: 40px 36px;
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(109,94,248,.14), transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .badge-anon {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(135deg, #efedff, #f3ecff);
            color: var(--primary-dark);
            font-size: 12.5px;
            font-weight: 700;
            padding: 7px 14px 7px 10px;
            border-radius: 999px;
            margin-bottom: 18px;
        }
        .badge-anon svg { width: 14px; height: 14px; }

        h1 {
            font-size: 26px;
            margin: 0 0 8px;
            letter-spacing: -.4px;
            font-weight: 800;
        }
        .subtitle {
            color: var(--muted);
            font-size: 14.5px;
            margin: 0 0 26px;
            line-height: 1.6;
        }

        /* Intro screen */
        .intro-list {
            list-style: none;
            margin: 0 0 30px;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .intro-list li {
            display: flex;
            gap: 14px;
            align-items: center;
            font-size: 15px;
            color: #3a3f52;
        }
        .intro-list .ico {
            flex: 0 0 auto;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f0eeff, #e9f1ff);
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .intro-list .ico svg { width: 19px; height: 19px; }
        .intro-list b { color: var(--ink); }

        /* Progress */
        .progress-wrap {
            margin-bottom: 30px;
        }
        .progress-meta {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #a7abbb;
            margin-bottom: 8px;
            font-weight: 700;
            letter-spacing: .3px;
            text-transform: uppercase;
        }
        .progress-track {
            height: 6px;
            border-radius: 999px;
            background: #eef0f8;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), #a78bfa);
            border-radius: 999px;
            transition: width .3s ease;
            width: 0%;
        }

        /* Steps */
        .step {
            display: none;
            flex-direction: column;
            animation: fadeIn .3s ease;
        }
        .step.active { display: flex; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .q-num-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--primary), #8b7bfb);
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 14px;
        }
        .q-text {
            font-weight: 800;
            font-size: 21px;
            line-height: 1.4;
            margin: 0 0 26px;
            color: var(--ink);
            letter-spacing: -.2px;
        }

        .yesno {
            display: flex;
            gap: 12px;
        }
        .yesno label {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-align: center;
            border: 2px solid #e7e8f2;
            border-radius: 14px;
            padding: 18px;
            cursor: pointer;
            font-weight: 700;
            font-size: 15px;
            color: #444a5c;
            transition: all .15s;
            user-select: none;
        }
        .yesno label .dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #d6d8e6;
            flex: 0 0 auto;
            position: relative;
            transition: all .15s;
        }
        .yesno label .dot::after {
            content: '';
            position: absolute;
            inset: 3px;
            border-radius: 50%;
            background: #fff;
            transform: scale(0);
            transition: transform .15s;
        }
        .yesno label:hover {
            border-color: #cfd0f5;
            background: #fafaff;
        }
        .yesno input { display: none; }
        .yesno label.checked {
            border-color: var(--primary);
            background: linear-gradient(135deg, #f4f2ff, #f7f3ff);
            color: var(--primary-dark);
        }
        .yesno label.checked .dot {
            border-color: var(--primary);
            background: var(--primary);
        }
        .yesno label.checked .dot::after {
            background: var(--primary);
            transform: scale(1);
            inset: 5px;
        }
        .yesno.invalid label {
            border-color: #fca5a5;
        }

        .step-error {
            display: none;
            background: #fef2f2;
            border: 1.5px solid #fecaca;
            color: #b91c1c;
            padding: 10px 14px;
            border-radius: 10px;
            margin-top: 14px;
            font-size: 13px;
            font-weight: 600;
        }
        .step-error.show { display: block; }

        .note-field { margin-top: 16px; }
        textarea {
            width: 100%;
            min-height: 130px;
            border: 2px solid #e7e8f2;
            border-radius: 14px;
            padding: 15px 16px;
            font-size: 14.5px;
            font-family: inherit;
            resize: vertical;
            transition: border-color .15s, box-shadow .15s;
            color: var(--ink);
        }
        .note-field textarea { min-height: 90px; }
        textarea::placeholder { color: #a7abbb; }
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(109,94,248,.12);
        }

        /* Buttons */
        .actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        button { border: none; font-family: inherit; cursor: pointer; }
        .btn-primary {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            padding: 16px;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            box-shadow: 0 10px 22px rgba(109,94,248,.35);
            transition: transform .12s, box-shadow .12s, opacity .15s;
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 14px 26px rgba(109,94,248,.4); }
        .btn-primary:active { transform: translateY(0) scale(.98); }
        .btn-primary:disabled { opacity: .4; cursor: not-allowed; box-shadow: none; transform: none; }
        .btn-primary svg { width: 17px; height: 17px; }

        .btn-back {
            flex: 0 0 auto;
            background: #f3f3f8;
            color: #565b6d;
            padding: 16px 18px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            transition: background .15s;
        }
        .btn-back:hover { background: #e9e9f3; }

        /* Success / already-done */
        .success { text-align: center; padding: 20px 0 4px; }
        .success .icon {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .success .icon svg { width: 32px; height: 32px; }
        .success h2 { font-size: 21px; margin: 0 0 8px; font-weight: 800; }
        .success p { color: var(--muted); font-size: 14.5px; line-height: 1.6; margin: 0; }

        .error-box {
            background: #fef2f2;
            border: 1.5px solid #fecaca;
            color: #b91c1c;
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 600;
        }
        .empty { text-align: center; color: var(--muted); padding: 40px 0; }

        @media (max-width: 480px) {
            .card { padding: 30px 22px; border-radius: 18px; }
            h1 { font-size: 22px; }
            .q-text { font-size: 18px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="topbar">
            <div class="brand">Akbulut</div>
            <div class="lang-switch" data-lang-switch>
                <button type="button" data-lang="tk">TM</button>
                <button type="button" data-lang="ru">RU</button>
                <button type="button" data-lang="en">EN</button>
            </div>
        </div>
        <div class="card">
            @if($alreadyDone ?? false)
                <div class="success">
                    <div class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                    </div>
                    <h2 data-i18n="doneTitle">Sag boluň!</h2>
                    <p data-i18n="doneMsg">Bu enjamdan anket eýýäm doldurylan.<br>Her enjamdan diňe bir gezek gatnaşyp bolýar.</p>
                </div>
            @elseif(session('survey_success'))
                <div class="success">
                    <div class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                    </div>
                    <h2 data-i18n="doneTitle">Sag boluň!</h2>
                    <p data-i18n="successMsg">Jogaplaryňyz doly anonim şekilde kabul edildi.</p>
                </div>
            @elseif($questions->isEmpty())
                <p class="empty" data-i18n="emptyMsg">Häzirki wagtda aktiw anket ýok. Taýyn bolanda size habar iberiler.</p>
            @else
                @if($errors->any())
                    <div class="error-box" data-i18n="errorMsg">Ähli hökmany soraglara jogap beriň.</div>
                @endif

                <form method="POST" action="{{ route('survey.store') }}" id="survey-form" novalidate>
                    @csrf
                    <input type="hidden" name="device_fingerprint" id="device_fingerprint_field" value="">

                    {{-- Step 0: intro / info screen --}}
                    <div class="step active" data-step="0">
                        <span class="badge-anon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            <span data-i18n="badge">Anonim anket</span>
                        </span>
                        <h1 data-i18n="introTitle">Anketa başlamazdan öň</h1>
                        <ul class="intro-list">
                            <li>
                                <span class="ico">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
                                </span>
                                <span><b data-i18n="pointAnon">Doly anonim</b></span>
                            </li>
                            <li>
                                <span class="ico">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                                </span>
                                <span><b data-i18n="pointDevice">Enjam başyna 1 gezek</b></span>
                            </li>
                            <li>
                                <span class="ico">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                                </span>
                                <span data-i18n-tpl="pointCount" data-count="{{ $questions->count() }}">{{ $questions->count() }} sorag &middot; 1 minut</span>
                            </li>
                        </ul>
                        <div class="actions">
                            <button type="button" class="btn-primary" data-next>
                                <span data-i18n="start">Başla</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </button>
                        </div>
                    </div>

                    {{-- Question steps --}}
                    @foreach($questions as $question)
                        <div class="step" data-step="{{ $loop->iteration }}" data-required="{{ in_array($question->type, ['yes_no', 'yes_no_text']) ? '1' : '0' }}">
                            <div class="progress-wrap">
                                <div class="progress-meta">
                                    <span data-progress-label data-idx="{{ $loop->iteration }}" data-total="{{ $questions->count() }}"></span>
                                    <span class="progress-pct"></span>
                                </div>
                                <div class="progress-track"><div class="progress-fill"></div></div>
                            </div>

                            <span class="q-num-badge">{{ $loop->iteration }}</span>
                            <p class="q-text" data-tk="{{ $question->question_tk }}" data-ru="{{ $question->question_ru ?: $question->question_tk }}" data-en="{{ $question->question_en ?: $question->question_tk }}">{{ $question->question_tk }}</p>

                            @if($question->type === 'yes_no' || $question->type === 'yes_no_text')
                                <div class="yesno" data-group>
                                    <label>
                                        <span class="dot"></span>
                                        <input type="radio" name="answers[{{ $question->id }}]" value="evet" {{ old('answers.' . $question->id) === 'evet' ? 'checked' : '' }}>
                                        <span data-i18n="yes">Gowy</span>
                                    </label>
                                    <label>
                                        <span class="dot"></span>
                                        <input type="radio" name="answers[{{ $question->id }}]" value="hayir" {{ old('answers.' . $question->id) === 'hayir' ? 'checked' : '' }}>
                                        <span data-i18n="no">Erbet</span>
                                    </label>
                                </div>
                                <div class="step-error" data-i18n="errorMsg">Ähli hökmany soraglara jogap beriň.</div>

                                @if($question->type === 'yes_no_text')
                                    <div class="note-field">
                                        <textarea name="notes[{{ $question->id }}]" data-i18n-placeholder="notePlaceholder" placeholder="Islegiňiz bolsa, teswir ýazyň (hökman däl)...">{{ old('notes.' . $question->id) }}</textarea>
                                    </div>
                                @endif
                            @else
                                <textarea name="answers[{{ $question->id }}]" data-i18n-placeholder="textPlaceholder" placeholder="Jogabyňyzy şu ýere ýazyň...">{{ old('answers.' . $question->id) }}</textarea>
                            @endif

                            <div class="actions">
                                <button type="button" class="btn-back" data-prev><span data-i18n="back">Yza</span></button>
                                @if($loop->last)
                                    <button type="submit" class="btn-primary" data-submit>
                                        <span data-i18n="submit">Iberiň</span>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </button>
                                @else
                                    <button type="button" class="btn-primary" data-next>
                                        <span data-i18n="next">Indiki</span>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </form>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@fingerprintjs/fingerprintjs@4/dist/fp.min.js"></script>
    <script>
        (function () {
            var STRINGS = {
                tk: {
                    badge: 'Anonim anket',
                    introTitle: 'Anketa başlamazdan öň',
                    pointAnon: 'Doly anonim',
                    pointDevice: 'Enjam başyna 1 gezek',
                    pointCount: '{n} sorag · 1 minut',
                    start: 'Başla',
                    next: 'Indiki',
                    back: 'Yza',
                    submit: 'Iberiň',
                    yes: 'Gowy',
                    no: 'Erbet',
                    notePlaceholder: 'Islegiňiz bolsa, teswir ýazyň (hökman däl)...',
                    textPlaceholder: 'Jogabyňyzy şu ýere ýazyň...',
                    progressLabel: 'Sorag {i} / {n}',
                    doneTitle: 'Sag boluň!',
                    doneMsg: 'Bu enjamdan anket eýýäm doldurylan.<br>Her enjamdan diňe bir gezek gatnaşyp bolýar.',
                    successMsg: 'Jogaplaryňyz doly anonim şekilde kabul edildi.',
                    emptyMsg: 'Häzirki wagtda aktiw anket ýok. Taýyn bolanda size habar iberiler.',
                    errorMsg: 'Ähli hökmany soraglara jogap beriň.'
                },
                ru: {
                    badge: 'Анонимный опрос',
                    introTitle: 'Перед началом опроса',
                    pointAnon: 'Полностью анонимно',
                    pointDevice: 'Один раз с устройства',
                    pointCount: '{n} вопрос(ов) · 1 минута',
                    start: 'Начать',
                    next: 'Далее',
                    back: 'Назад',
                    submit: 'Отправить',
                    yes: 'Хорошо',
                    no: 'Плохо',
                    notePlaceholder: 'При желании напишите комментарий (необязательно)...',
                    textPlaceholder: 'Напишите ваш ответ здесь...',
                    progressLabel: 'Вопрос {i} / {n}',
                    doneTitle: 'Спасибо!',
                    doneMsg: 'С этого устройства опрос уже пройден.<br>Каждое устройство может участвовать только один раз.',
                    successMsg: 'Ваши ответы приняты полностью анонимно.',
                    emptyMsg: 'В данный момент нет активного опроса. Мы сообщим вам, когда он будет готов.',
                    errorMsg: 'Пожалуйста, ответьте на все обязательные вопросы.'
                },
                en: {
                    badge: 'Anonymous survey',
                    introTitle: 'Before you start',
                    pointAnon: 'Fully anonymous',
                    pointDevice: 'Once per device',
                    pointCount: '{n} questions · 1 minute',
                    start: 'Start',
                    next: 'Next',
                    back: 'Back',
                    submit: 'Submit',
                    yes: 'Good',
                    no: 'Bad',
                    notePlaceholder: 'Add an optional comment...',
                    textPlaceholder: 'Write your answer here...',
                    progressLabel: 'Question {i} / {n}',
                    doneTitle: 'Thank you!',
                    doneMsg: 'This survey has already been completed from this device.<br>Each device can only participate once.',
                    successMsg: 'Your answers were submitted fully anonymously.',
                    emptyMsg: 'There is no active survey right now. We will notify you when it is ready.',
                    errorMsg: 'Please answer all required questions.'
                }
            };

            var urlLang = @json($initialLang ?? null);
            var currentLang = urlLang || localStorage.getItem('survey_lang') || 'tk';
            if (!STRINGS[currentLang]) currentLang = 'tk';

            function applyLang(lang) {
                if (!STRINGS[lang]) lang = 'tk';
                currentLang = lang;
                localStorage.setItem('survey_lang', lang);
                document.documentElement.setAttribute('lang', lang);

                document.querySelectorAll('[data-i18n]').forEach(function (el) {
                    var key = el.getAttribute('data-i18n');
                    if (STRINGS[lang][key] !== undefined) {
                        el.innerHTML = STRINGS[lang][key];
                    }
                });

                document.querySelectorAll('[data-i18n-tpl]').forEach(function (el) {
                    var key = el.getAttribute('data-i18n-tpl');
                    var count = el.getAttribute('data-count') || '';
                    if (STRINGS[lang][key] !== undefined) {
                        el.innerHTML = STRINGS[lang][key].replace('{n}', count);
                    }
                });

                document.querySelectorAll('[data-i18n-placeholder]').forEach(function (el) {
                    var key = el.getAttribute('data-i18n-placeholder');
                    if (STRINGS[lang][key] !== undefined) {
                        el.setAttribute('placeholder', STRINGS[lang][key]);
                    }
                });

                document.querySelectorAll('[data-tk]').forEach(function (el) {
                    var val = el.getAttribute('data-' + lang);
                    if (val) el.textContent = val;
                });

                document.querySelectorAll('[data-progress-label]').forEach(function (el) {
                    var tpl = STRINGS[lang].progressLabel;
                    el.textContent = tpl.replace('{i}', el.getAttribute('data-idx')).replace('{n}', el.getAttribute('data-total'));
                });

                document.querySelectorAll('[data-lang-switch] button').forEach(function (btn) {
                    btn.classList.toggle('active', btn.getAttribute('data-lang') === lang);
                });
            }

            document.querySelectorAll('[data-lang-switch] button').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    applyLang(btn.getAttribute('data-lang'));
                });
            });

            applyLang(currentLang);
        })();

        (function () {
            var form = document.getElementById('survey-form');
            if (!form) return;

            var steps = Array.prototype.slice.call(form.querySelectorAll('.step'));
            var current = 0;

            function isStepValid(step) {
                if (step.dataset.required !== '1') return true;
                if (step.querySelector('input[type="radio"]:checked')) return true;
                // A written note is an acceptable alternative to picking Gowy/Erbet.
                var note = step.querySelector('.note-field textarea');
                return !!(note && note.value.trim() !== '');
            }

            function setStepError(step, show) {
                var group = step.querySelector('.yesno');
                var err = step.querySelector('.step-error');
                if (group) group.classList.toggle('invalid', show);
                if (err) err.classList.toggle('show', show);
            }

            function updateProgress(step) {
                var track = step.querySelector('.progress-fill');
                var pct = step.querySelector('.progress-pct');
                if (!track) return;
                var qSteps = steps.filter(function (s) { return s.dataset.step !== '0'; });
                var idx = qSteps.indexOf(step) + 1;
                var percent = Math.round((idx / qSteps.length) * 100);
                track.style.width = percent + '%';
                if (pct) pct.textContent = percent + '%';
            }

            function showStep(index) {
                steps.forEach(function (s, i) {
                    s.classList.toggle('active', i === index);
                });
                current = index;
                updateProgress(steps[index]);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            form.querySelectorAll('[data-next]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var step = steps[current];
                    if (!isStepValid(step)) {
                        setStepError(step, true);
                        var group = step.querySelector('.yesno');
                        if (group) group.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        return;
                    }
                    setStepError(step, false);
                    if (current < steps.length - 1) showStep(current + 1);
                });
            });

            form.querySelectorAll('[data-prev]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (current > 0) showStep(current - 1);
                });
            });

            form.addEventListener('submit', function (e) {
                var step = steps[current];
                if (!isStepValid(step)) {
                    e.preventDefault();
                    setStepError(step, true);
                    var group = step.querySelector('.yesno');
                    if (group) group.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });

            form.querySelectorAll('[data-group]').forEach(function (group) {
                group.querySelectorAll('input[type="radio"]').forEach(function (input) {
                    if (input.checked) input.closest('label').classList.add('checked');
                    input.addEventListener('change', function () {
                        group.querySelectorAll('label').forEach(function (label) {
                            label.classList.remove('checked');
                        });
                        this.closest('label').classList.add('checked');
                        var step = group.closest('.step');
                        if (step) setStepError(step, false);
                    });
                });
            });

            form.querySelectorAll('.note-field textarea').forEach(function (textarea) {
                textarea.addEventListener('input', function () {
                    if (this.value.trim() === '') return;
                    var step = this.closest('.step');
                    if (step) setStepError(step, false);
                });
            });

            showStep(0);
        })();
        (function () {
            var field = document.getElementById('device_fingerprint_field');
            if (!field || typeof FingerprintJS === 'undefined') return;
            FingerprintJS.load().then(function (fp) {
                return fp.get();
            }).then(function (result) {
                field.value = result.visitorId;
            }).catch(function () {});
        })();
    </script>
</body>
</html>
