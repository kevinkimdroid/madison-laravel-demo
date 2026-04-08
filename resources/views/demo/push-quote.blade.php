<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Life Systems demo — Push quote to LMS</title>
    <style>
        :root { color-scheme: light dark; font-family: system-ui, sans-serif; }
        body { max-width: 42rem; margin: 2rem auto; padding: 0 1rem; line-height: 1.5; }
        h1 { font-size: 1.25rem; font-weight: 600; }
        label { display: block; margin-bottom: 0.25rem; font-size: 0.875rem; }
        input[type="number"] { width: 100%; max-width: 16rem; padding: 0.5rem; font-size: 1rem; }
        button { margin-top: 1rem; padding: 0.5rem 1rem; font-size: 1rem; cursor: pointer; }
        .meta { font-size: 0.8125rem; opacity: 0.85; margin-top: 1.5rem; }
        .result { margin-top: 1.5rem; padding: 1rem; border-radius: 8px; }
        .result.ok { background: #0d4720; color: #e8f5e9; }
        .result.err { background: #4a1515; color: #ffebee; }
        code { font-size: 0.85em; }
    </style>
</head>
<body>
    <p class="meta" style="margin-top:0"><a href="{{ route('demo.update-final-quote') }}">Update final quote (full JSON) →</a></p>
    <h1>Push quotation to LMS (demo)</h1>
    <p>Calls <code>POST {{ $apiBase }}/quotations/pushQuote?QuoteCode=…</code> on the Java backend.</p>

    <form method="post" action="{{ url('/demo/push-quote') }}">
        @csrf
        <label for="quote_code">Quote code</label>
        <input type="number" name="quote_code" id="quote_code" min="1" required
               value="{{ old('quote_code', $lastQuoteCode ?? '') }}">
        <div>
            <button type="submit">Push to LMS</button>
        </div>
    </form>

    @if (isset($message))
        <div class="result {{ !empty($resultOk) ? 'ok' : 'err' }}">
            @if ($status !== null)
                <strong>HTTP {{ $status }}</strong><br>
            @endif
            {{ $message }}
        </div>
    @endif

    <p class="meta">Set <code>LIFE_SYSTEMS_API_BASE</code> in <code>.env</code>. If you get HTTP 403 from the backend, add the credentials it expects (e.g. <code>LIFE_SYSTEMS_API_TOKEN</code> or Basic / API key — see <code>.env.example</code>).</p>
</body>
</html>
