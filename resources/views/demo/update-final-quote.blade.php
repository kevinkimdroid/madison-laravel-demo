<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update final quote — LMS</title>
    <style>
        :root { color-scheme: light dark; font-family: system-ui, sans-serif; }
        body { max-width: 52rem; margin: 2rem auto; padding: 0 1rem; line-height: 1.5; }
        h1 { font-size: 1.25rem; font-weight: 600; }
        .nav { font-size: 0.875rem; margin-bottom: 1rem; opacity: 0.9; }
        .nav a { color: inherit; }
        label { display: block; margin-bottom: 0.35rem; font-size: 0.875rem; }
        textarea {
            width: 100%;
            min-height: 28rem;
            padding: 0.65rem;
            font-family: ui-monospace, monospace;
            font-size: 0.8rem;
            line-height: 1.4;
            box-sizing: border-box;
            border-radius: 8px;
            border: 1px solid color-mix(in srgb, CanvasText 20%, Canvas);
            background: Field;
            color: FieldText;
        }
        button { margin-top: 0.75rem; padding: 0.5rem 1rem; font-size: 1rem; cursor: pointer; border-radius: 6px; }
        .meta { font-size: 0.8125rem; opacity: 0.85; margin-top: 1rem; word-break: break-all; }
        .result { margin-top: 1.25rem; padding: 1rem; border-radius: 8px; white-space: pre-wrap; font-size: 0.8rem; overflow-x: auto; }
        .result.ok { background: #0d4720; color: #e8f5e9; }
        .result.err { background: #4a1515; color: #ffebee; }
        code { font-size: 0.85em; }
    </style>
</head>
<body>
    <p class="nav"><a href="{{ route('demo.push-quote') }}">← Push quote (legacy)</a></p>
    <h1>Push to LMS — <code>updateFinalQuote</code></h1>
    <p class="meta">POST JSON to <code>{{ $endpointUrl }}</code> (session bearer / env token applied when configured).</p>

    <form method="post" action="{{ url('/demo/update-final-quote') }}">
        @csrf
        <label for="payload_json">Request body (JSON)</label>
        <textarea name="payload_json" id="payload_json" required spellcheck="false">{{ old('payload_json', $defaultJson) }}</textarea>
        <div>
            <button type="submit">Send to LMS</button>
        </div>
    </form>

    @if (isset($message))
        <div class="result {{ !empty($resultOk) ? 'ok' : 'err' }}">
            @if ($status !== null)
                <strong>HTTP {{ $status }}</strong>

            @endif
{{ $message }}
        </div>
    @endif
</body>
</html>
