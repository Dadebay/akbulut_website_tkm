<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <title>404 — Страница не найдена | AK BULUT</title>
    <style>
        :root { --brand:#0b3d91; --accent:#e30613; --ink:#1a1a1a; --muted:#6b7280; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:'Segoe UI',Arial,sans-serif; background:#f6f8fb; color:var(--ink);
               min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
        .card { max-width:560px; text-align:center; background:#fff; border-radius:16px; padding:48px 40px;
                box-shadow:0 10px 40px rgba(11,61,145,.08); }
        .code { font-size:88px; font-weight:800; color:var(--brand); line-height:1; letter-spacing:-2px; }
        h1 { font-size:24px; margin:12px 0 8px; }
        p { color:var(--muted); font-size:16px; line-height:1.6; margin:0 0 28px; }
        .btns { display:flex; gap:12px; flex-wrap:wrap; justify-content:center; }
        a.btn { display:inline-block; padding:12px 24px; border-radius:10px; text-decoration:none;
                font-weight:600; font-size:15px; }
        .primary { background:var(--brand); color:#fff; }
        .ghost { background:#eef2f9; color:var(--brand); }
        .wa { background:#25d366; color:#fff; }
    </style>
</head>
<body>
    <div class="card">
        <div class="code">404</div>
        <h1>Страница не найдена</h1>
        <p>Запрашиваемая страница не существует или была перемещена. Вернитесь на главную или свяжитесь с нами по вопросам поставок и дистрибуции.</p>
        <div class="btns">
            <a class="btn primary" href="{{ url('/ru') }}">На главную</a>
            <a class="btn ghost" href="{{ url('/ru/products') }}">Продукция</a>
            <a class="btn wa" href="https://wa.me/99363404363" rel="noopener">WhatsApp</a>
        </div>
    </div>
</body>
</html>
