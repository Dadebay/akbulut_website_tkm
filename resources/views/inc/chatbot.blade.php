{{-- ═══════════════ CHATBOT (scripted lead-capture assistant) ═══════════════ --}}
<div id="akChat" class="ak-chat" data-lang="{{ app()->getLocale() }}">
    <button type="button" class="ak-chat__fab" id="akChatFab" aria-label="{{ trans('chatbot.open') }}" aria-expanded="false" aria-controls="akChatPanel">
        <span class="ak-chat__fab-icon" aria-hidden="true">
            <svg class="ak-chat__fab-open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.9 8.9 0 0 1-3.6-.8L3 21l1.9-5.1A8.4 8.4 0 1 1 21 11.5z"/><path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01" stroke-width="2.6"/></svg>
            <svg class="ak-chat__fab-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
            <i class="ak-chat__dot"></i>
        </span>
        <span class="ak-chat__fab-label">{{ trans('chatbot.open') }}</span>
    </button>

    <section class="ak-chat__panel" id="akChatPanel" role="dialog" aria-label="{{ trans('chatbot.title') }}" hidden>
        <header class="ak-chat__head">
            <div class="ak-chat__avatar" aria-hidden="true"><img src="{{ asset('images/brand/logo-blue.webp') }}" alt="" width="26" height="26" loading="lazy"><i class="ak-chat__dot ak-chat__dot--sm"></i></div>
            <div class="ak-chat__head-text">
                <strong>{{ trans('chatbot.title') }}</strong>
                <span>{{ trans('chatbot.subtitle') }}</span>
            </div>
            <button type="button" class="ak-chat__restart" id="akChatRestart" title="{{ trans('chatbot.restart') }}" aria-label="{{ trans('chatbot.restart') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
            </button>
            <button type="button" class="ak-chat__x" id="akChatClose" aria-label="{{ trans('chatbot.close') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </header>

        <div class="ak-chat__log" id="akChatLog" aria-live="polite"></div>

        <div class="ak-chat__chips" id="akChatChips"></div>

        <form class="ak-chat__form" id="akChatForm" autocomplete="off" novalidate>
            {{-- honeypot --}}
            <input type="text" name="website" id="akChatHp" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;opacity:0;height:0;width:0">
            <input type="text" id="akChatInput" class="ak-chat__input" placeholder="{{ trans('chatbot.placeholder') }}" maxlength="500" aria-label="{{ trans('chatbot.placeholder') }}">
            <button type="submit" class="ak-chat__send" id="akChatSend" aria-label="{{ trans('chatbot.send') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
            </button>
        </form>
    </section>
</div>

<style>
.ak-chat { --ak-blue:#1d56a8; --ak-blue-2:#0f3a78; --ak-soft:#eaf1fc; --ak-bg:#f3f6fb; --ak-text:#17263d; --ak-muted:#6a7a92; --ak-green:#22c55e;
    position: fixed; right: 22px; bottom: 22px; z-index: 99000; font-family: inherit; -webkit-font-smoothing: antialiased; }

/* ── Launcher button ── */
.ak-chat__fab { display: flex; align-items: center; gap: 12px; height: 58px; padding: 0 22px 0 9px; border: 0; border-radius: 999px; cursor: pointer; color: #fff; font: inherit;
    background: linear-gradient(135deg, #2a6bc9 0%, var(--ak-blue) 45%, var(--ak-blue-2) 100%);
    box-shadow: 0 1px 0 rgba(255,255,255,.25) inset, 0 10px 28px rgba(15,58,120,.38), 0 2px 6px rgba(15,58,120,.25);
    transition: transform .25s cubic-bezier(.2,.8,.2,1), box-shadow .25s ease, padding .25s ease, gap .25s ease; animation: akFabIn .6s cubic-bezier(.2,.8,.2,1) .8s both; }
@keyframes akFabIn { from { opacity: 0; transform: translateY(18px) scale(.9); } to { opacity: 1; transform: none; } }
.ak-chat__fab:hover { transform: translateY(-3px); box-shadow: 0 1px 0 rgba(255,255,255,.25) inset, 0 16px 34px rgba(15,58,120,.42), 0 3px 8px rgba(15,58,120,.25); }
.ak-chat__fab:active { transform: translateY(-1px) scale(.98); }
.ak-chat__fab-icon { position: relative; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex: none;
    background: rgba(255,255,255,.18); box-shadow: 0 0 0 1px rgba(255,255,255,.22) inset; }
.ak-chat__fab-label { font-size: 15px; font-weight: 600; letter-spacing: .01em; white-space: nowrap; }
.ak-chat__fab-close { display: none; }
.ak-chat__dot { position: absolute; top: 0; right: 0; width: 11px; height: 11px; border-radius: 50%; background: var(--ak-green); border: 2px solid var(--ak-blue); }
.ak-chat__dot::after { content: ''; position: absolute; inset: -2px; border-radius: 50%; background: var(--ak-green); opacity: .6; animation: akPing 2s ease-out infinite; }
@keyframes akPing { 0% { transform: scale(1); opacity: .6; } 80%, 100% { transform: scale(2.4); opacity: 0; } }
/* open state: collapses to a round close button */
.ak-chat.is-open .ak-chat__fab { padding: 0 9px; gap: 0; }
.ak-chat.is-open .ak-chat__fab-label, .ak-chat.is-open .ak-chat__fab-open, .ak-chat.is-open .ak-chat__dot { display: none; }
.ak-chat.is-open .ak-chat__fab-close { display: block; }
.ak-chat__fab:focus-visible, .ak-chat__x:focus-visible, .ak-chat__restart:focus-visible, .ak-chat__send:focus-visible, .ak-chat__chip:focus-visible { outline: 3px solid #93b9f5; outline-offset: 2px; }

/* ── Panel ── */
.ak-chat__panel { position: absolute; right: 0; bottom: 74px; width: 380px; max-width: calc(100vw - 28px); height: 560px; max-height: calc(100vh - 120px);
    background: #fff; border-radius: 22px; overflow: hidden; display: flex; flex-direction: column;
    box-shadow: 0 24px 60px rgba(12,32,66,.30), 0 4px 14px rgba(12,32,66,.12); transform-origin: bottom right; animation: akPop .28s cubic-bezier(.2,.8,.2,1); }
.ak-chat__panel[hidden] { display: none; }
@keyframes akPop { from { opacity: 0; transform: translateY(14px) scale(.96); } to { opacity: 1; transform: none; } }
.ak-chat__head { position: relative; display: flex; align-items: center; gap: 12px; padding: 16px 12px 16px 16px; color: #fff; overflow: hidden;
    background: radial-gradient(120% 160% at 100% 0%, #2f7ae0 0%, transparent 55%), linear-gradient(135deg, var(--ak-blue) 0%, var(--ak-blue-2) 100%); }
.ak-chat__avatar { position: relative; width: 44px; height: 44px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; flex: none; box-shadow: 0 2px 8px rgba(0,0,0,.18); }
.ak-chat__avatar img { width: 26px; height: auto; object-fit: contain; }
.ak-chat__dot--sm { top: auto; bottom: 0; right: -1px; border-color: #fff; width: 12px; height: 12px; }
.ak-chat__head-text { flex: 1; min-width: 0; line-height: 1.3; }
.ak-chat__head-text strong { display: block; font-size: 16px; font-weight: 700; }
.ak-chat__head-text span { display: block; font-size: 12px; opacity: .85; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ak-chat__x, .ak-chat__restart { width: 34px; height: 34px; border: 0; border-radius: 10px; background: rgba(255,255,255,.1); color: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; flex: none; transition: background .15s; }
.ak-chat__x:hover, .ak-chat__restart:hover { background: rgba(255,255,255,.24); }

/* ── Messages ── */
.ak-chat__log { flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; padding: 18px 16px 10px; background: var(--ak-bg); display: flex; flex-direction: column; gap: 10px; scroll-behavior: smooth; }
.ak-chat__log::-webkit-scrollbar { width: 6px; } .ak-chat__log::-webkit-scrollbar-thumb { background: #cdd7e6; border-radius: 6px; }
.ak-chat__msg { max-width: 86%; padding: 10px 14px; border-radius: 18px; font-size: 14.5px; line-height: 1.5; color: var(--ak-text); white-space: pre-wrap; word-wrap: break-word; animation: akIn .22s cubic-bezier(.2,.8,.2,1); }
@keyframes akIn { from { opacity: 0; transform: translateY(8px) scale(.98); } to { opacity: 1; transform: none; } }
.ak-chat__msg--bot { align-self: flex-start; background: #fff; border-bottom-left-radius: 6px; box-shadow: 0 1px 2px rgba(18,40,80,.07), 0 0 0 1px rgba(18,40,80,.04); }
.ak-chat__msg--user { align-self: flex-end; color: #fff; border-bottom-right-radius: 6px; background: linear-gradient(135deg, #2a6bc9, var(--ak-blue-2)); box-shadow: 0 3px 10px rgba(15,58,120,.25); }
.ak-chat__msg--err { color: #b42318; background: #fef3f2; box-shadow: 0 0 0 1px #fecdca; }
.ak-chat__typing { align-self: flex-start; background: #fff; border-radius: 18px; border-bottom-left-radius: 6px; padding: 13px 16px; display: flex; gap: 5px; box-shadow: 0 1px 2px rgba(18,40,80,.07); }
.ak-chat__typing i { width: 7px; height: 7px; border-radius: 50%; background: #9db0cc; animation: akDot 1.1s infinite ease-in-out; }
.ak-chat__typing i:nth-child(2) { animation-delay: .15s; } .ak-chat__typing i:nth-child(3) { animation-delay: .3s; }
@keyframes akDot { 0%, 80%, 100% { transform: translateY(0); opacity: .45; } 40% { transform: translateY(-4px); opacity: 1; } }

/* ── Quick-reply buttons ── */
.ak-chat__chips { display: flex; flex-wrap: wrap; gap: 8px; padding: 4px 16px 14px; background: var(--ak-bg); max-height: 220px; overflow-y: auto; }
.ak-chat__chips:empty { display: none; }
.ak-chat__chip { display: inline-flex; align-items: center; gap: 8px; border: 1.5px solid #cfdcf1; background: #fff; color: var(--ak-blue); font: inherit; font-size: 13.5px; font-weight: 600; padding: 9px 15px; border-radius: 14px; cursor: pointer;
    box-shadow: 0 1px 2px rgba(18,40,80,.05); transition: transform .15s ease, background .15s ease, border-color .15s ease, color .15s ease, box-shadow .15s ease; animation: akIn .25s cubic-bezier(.2,.8,.2,1) both; }
.ak-chat__chip:nth-child(2) { animation-delay: .04s; } .ak-chat__chip:nth-child(3) { animation-delay: .08s; } .ak-chat__chip:nth-child(4) { animation-delay: .12s; } .ak-chat__chip:nth-child(5) { animation-delay: .16s; }
.ak-chat__chip:hover { background: var(--ak-blue); border-color: var(--ak-blue); color: #fff; transform: translateY(-1px); box-shadow: 0 6px 14px rgba(29,86,168,.28); }
.ak-chat__chip:active { transform: scale(.97); }
.ak-chat__chip--ghost { background: transparent; border-color: #d3dbe8; color: var(--ak-muted); box-shadow: none; font-weight: 500; }
.ak-chat__chip--ghost:hover { background: #e7edf6; border-color: #c4cfdf; color: var(--ak-text); box-shadow: none; }

/* ── Input ── */
.ak-chat__form { display: flex; align-items: center; gap: 8px; padding: 12px 14px 14px; background: #fff; border-top: 1px solid #e8edf5; position: relative; }
.ak-chat__form.is-hidden { display: none; }
.ak-chat__input { -webkit-user-select: text; user-select: text; pointer-events: auto; touch-action: manipulation; -webkit-appearance: none; appearance: none; flex: 1; min-width: 0; border: 1.5px solid #d7e0ee; background: var(--ak-bg); border-radius: 999px; padding: 12px 18px; font-size: 16px; font-family: inherit; color: #17263d !important; -webkit-text-fill-color: #17263d; caret-color: var(--ak-blue); outline: none; transition: border-color .15s, background .15s, box-shadow .15s; }
.ak-chat__input::placeholder { color: #93a1b8; -webkit-text-fill-color: #93a1b8; opacity: 1; }
.ak-chat__input::selection { background: #bcd3f5; color: #17263d; -webkit-text-fill-color: #17263d; }
.ak-chat__input:-webkit-autofill { -webkit-text-fill-color: #17263d; -webkit-box-shadow: 0 0 0 40px #fff inset; }
.ak-chat__input:focus { border-color: var(--ak-blue); background: #fff; box-shadow: 0 0 0 4px rgba(29,86,168,.12); }
.ak-chat__send { width: 44px; height: 44px; border: 0; border-radius: 50%; color: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; flex: none;
    background: linear-gradient(135deg, #2a6bc9, var(--ak-blue-2)); box-shadow: 0 5px 12px rgba(15,58,120,.3); transition: transform .15s, box-shadow .15s; }
.ak-chat__send:hover { transform: scale(1.06); box-shadow: 0 7px 16px rgba(15,58,120,.38); }
.ak-chat__send:disabled, .ak-chat__input:disabled { opacity: .5; cursor: not-allowed; transform: none; }

/* ── Phones: icon-only launcher, full-width bottom sheet ── */
@media (max-width: 520px) {
    .ak-chat { right: 16px; bottom: 16px; }
    .ak-chat__fab { padding: 0 9px; gap: 0; height: 58px; }
    .ak-chat__fab-label { display: none; }
    .ak-chat.is-open { right: 0; bottom: 0; left: 0; }
    .ak-chat.is-open .ak-chat__fab { display: none; }
    .ak-chat__panel { position: fixed; inset: auto 0 0 0; width: 100%; max-width: 100%; height: min(88vh, 680px); border-radius: 22px 22px 0 0; bottom: 0; transform-origin: bottom center; }
}
@media (prefers-reduced-motion: reduce) { .ak-chat *, .ak-chat *::after { animation: none !important; transition: none !important; } .ak-chat__log { scroll-behavior: auto; } }
</style>

<script>
(function () {
    var T = @json(trans('chatbot'));
    var root = document.getElementById('akChat');
    if (!root || !T) return;

    var fab = document.getElementById('akChatFab'), panel = document.getElementById('akChatPanel'),
        log = document.getElementById('akChatLog'), chips = document.getElementById('akChatChips'),
        form = document.getElementById('akChatForm'), input = document.getElementById('akChatInput'),
        sendBtn = document.getElementById('akChatSend'), hp = document.getElementById('akChatHp');
    var LEAD_URL = @json(route('chatbot.lead'));
    var LANG = root.getAttribute('data-lang') || 'en';

    var state, started = false, busy = false, timer = null;

    function reset() { state = { step: 'topic', topic: null, answers: [], name: '', phone: '', email: '' }; }
    reset();

    function scroll() {
        log.scrollTop = log.scrollHeight;
        requestAnimationFrame(function () { log.scrollTop = log.scrollHeight; });
        setTimeout(function () { log.scrollTop = log.scrollHeight; }, 120);
    }
    // layout changes (chips appear, input shows/hides, panel resizes) -> stay pinned to the bottom
    if (window.ResizeObserver) { new ResizeObserver(function () { log.scrollTop = log.scrollHeight; }).observe(log); new ResizeObserver(scroll).observe(chips); }
    function clearChips() { chips.innerHTML = ''; scroll(); }
    function setInput(on, ph, type, noFocus) {
        form.classList.toggle('is-hidden', !on); scroll();
        input.disabled = !on; sendBtn.disabled = !on;
        input.value = ''; input.placeholder = ph || T.placeholder;
        input.type = type || 'text';
        input.setAttribute('inputmode', type === 'tel' ? 'tel' : (type === 'email' ? 'email' : 'text'));
        if (on && !noFocus && panel.hidden === false) setTimeout(function () { input.focus(); }, 60);
    }
    function addMsg(text, who, extra) {
        var d = document.createElement('div');
        d.className = 'ak-chat__msg ak-chat__msg--' + who + (extra ? ' ' + extra : '');
        d.textContent = text; log.appendChild(d); scroll(); return d;
    }
    function bot(text, cb, extra) {
        var t = document.createElement('div'); t.className = 'ak-chat__typing'; t.innerHTML = '<i></i><i></i><i></i>';
        log.appendChild(t); scroll();
        timer = setTimeout(function () { t.remove(); addMsg(text, 'bot', extra); if (cb) cb(); }, 420);
    }
    function choices(list, withSkip) {
        clearChips();
        list.forEach(function (label, i) {
            var b = document.createElement('button'); b.type = 'button'; b.className = 'ak-chat__chip'; b.textContent = label;
            b.addEventListener('click', function () { handle(label, i); }); chips.appendChild(b);
        });
        if (withSkip) addSkip();
    }
    function addSkip() {
        var s = document.createElement('button'); s.type = 'button'; s.className = 'ak-chat__chip ak-chat__chip--ghost'; s.textContent = T.skip;
        s.addEventListener('click', function () { handle('', -1, true); }); chips.appendChild(s);
    }

    // ---- conversation steps ----
    function askTopic() {
        state.step = 'topic'; setInput(false);
        bot(T.q_topic, function () {
            setInput(true, T.type_or, 'text', true);
            choices(Object.keys(T.topics).map(function (k) { return T.topics[k]; }));
        });
    }
    function askKind() {
        var key = state.topic;
        if (!T.q_kind[key]) return askVolume();
        state.step = 'kind'; setInput(false);
        bot(T.q_kind[key], function () { setInput(true, T.type_or, 'text', true); choices(T.kinds[key]); });
    }
    function askVolume() { state.step = 'volume'; clearChips(); bot(T.q_volume, function () { setInput(true); addSkip(); }); }
    function askCity()   { state.step = 'city';   clearChips(); bot(T.q_city,   function () { setInput(true); addSkip(); }); }
    function askDetails(){ state.step = 'details';clearChips(); bot(T.q_details,function () { setInput(true); addSkip(); }); }
    function askName()   { state.step = 'name';   clearChips(); setInput(false); bot(T.q_intro, function () { bot(T.q_name, function () { setInput(true, '', 'text'); }); }); }
    function askPhone()  { state.step = 'phone';  clearChips(); bot(T.q_phone, function () { setInput(true, '+993 ', 'tel'); }); }
    function askEmail()  { state.step = 'email';  clearChips(); bot(T.q_email, function () { setInput(true, 'name@example.com', 'email'); addSkip(); }); }

    function record(question, answer) { if (answer) state.answers.push({ q: question, a: answer }); }

    function handle(value, idx, skipped) {
        if (busy) return;
        value = (value || '').trim();
        var shown = skipped ? T.skip : value;
        if (!skipped && !value) return;
        var step = state.step;

        if (step === 'topic') {
            var keys = Object.keys(T.topics); state.topic = (typeof idx === 'number' && idx >= 0) ? keys[idx] : 'other';
            addMsg(value, 'user'); clearChips(); record(T.q_topic, value); return askKind();
        }
        if (step === 'kind') {
            addMsg(value, 'user'); clearChips(); record(T.q_kind[state.topic], value); return askVolume();
        }
        if (step === 'volume')  { addMsg(shown, 'user'); record(T.q_volume, skipped ? '' : value);  return askCity(); }
        if (step === 'city')    { addMsg(shown, 'user'); record(T.q_city, skipped ? '' : value);    return askDetails(); }
        if (step === 'details') { addMsg(shown, 'user'); record(T.q_details, skipped ? '' : value); return askName(); }
        if (step === 'name') {
            if (value.length < 2) { return bot(T.bad_name, null, 'ak-chat__msg--err'); }
            addMsg(value, 'user'); state.name = value; return askPhone();
        }
        if (step === 'phone') {
            if (!/^[0-9+()\-\s]{6,40}$/.test(value) || value.replace(/\D/g, '').length < 6) { return bot(T.bad_phone, null, 'ak-chat__msg--err'); }
            addMsg(value, 'user'); state.phone = value; return askEmail();
        }
        if (step === 'email') {
            if (!skipped && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) { return bot(T.bad_email, null, 'ak-chat__msg--err'); }
            addMsg(shown, 'user'); state.email = skipped ? '' : value; return submit();
        }
    }

    function submit() {
        busy = true; state.step = 'sending'; clearChips(); setInput(false);
        var wait = addMsg(T.sending, 'bot');
        var transcript = state.answers.length ? state.answers.slice() : [{ q: T.q_topic, a: '-' }];
        var meta = document.querySelector('meta[name="csrf-token"]');
        fetch(LEAD_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': meta ? meta.content : '', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ name: state.name, phone: state.phone, email: state.email, lang: LANG, transcript: transcript, website: hp.value })
        }).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok && j.ok !== false, status: r.status }; }); })
          .catch(function () { return { ok: false }; })
          .then(function (res) {
              busy = false; wait.remove();
              if (res.ok) {
                  state.step = 'done';
                  addMsg(T.done.replace(':name', state.name), 'bot');
                  setTimeout(function () { addMsg(T.done_hint, 'bot'); }, 350);
              } else {
                  state.step = 'error'; addMsg(T.error, 'bot', 'ak-chat__msg--err');
              }
              var r = document.createElement('button'); r.type = 'button'; r.className = 'ak-chat__chip ak-chat__chip--ghost'; r.textContent = T.restart;
              r.addEventListener('click', start); chips.appendChild(r);
          });
    }

    function start() {
        clearTimeout(timer); busy = false; reset(); log.innerHTML = ''; clearChips(); setInput(false);
        bot(T.greeting, askTopic);
    }

    // ---- open / close ----
    function open() {
        panel.hidden = false; root.classList.add('is-open'); fab.setAttribute('aria-expanded', 'true'); fab.setAttribute('aria-label', T.close);
        if (!started) { started = true; start(); } else if (!form.classList.contains('is-hidden')) { input.focus(); }
    }
    function close() { panel.hidden = true; root.classList.remove('is-open'); fab.setAttribute('aria-expanded', 'false'); fab.setAttribute('aria-label', T.open); fab.focus(); }
    fab.addEventListener('click', function () { panel.hidden ? open() : close(); });
    document.getElementById('akChatClose').addEventListener('click', close);
    document.getElementById('akChatRestart').addEventListener('click', start);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) close(); });
    ['keydown', 'keyup', 'keypress'].forEach(function (ev) { input.addEventListener(ev, function (e) { e.stopPropagation(); }); });
    form.addEventListener('pointerdown', function (e) { if (!input.disabled && !sendBtn.contains(e.target)) { setTimeout(function () { input.focus(); }, 0); } });
    form.addEventListener('submit', function (e) { e.preventDefault(); handle(input.value); input.value = ''; });
    document.addEventListener('click', function (e) {
        var t = e.target.closest && e.target.closest('[data-ak-chat-open]');
        if (t) { e.preventDefault(); if (panel.hidden) open(); }
    });
    window.akChatOpen = open;
})();
</script>
