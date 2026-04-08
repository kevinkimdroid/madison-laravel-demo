<?php

namespace App\Http\Controllers\Demo;

use App\Data\UpdateFinalQuoteDefaultPayload;
use App\Http\Controllers\Controller;
use App\Services\LifeSystemsApiClient;
use Illuminate\Http\Request;
use Illuminate\View\View;
use JsonException;

class QuotationsDemoController extends Controller
{
    public function showPushQuote(): View
    {
        return view('demo.push-quote', [
            'apiBase' => config('lifesystems.api_base_url'),
        ]);
    }

    public function pushQuote(Request $request): View
    {
        $validated = $request->validate([
            'quote_code' => ['required', 'integer', 'min:1'],
        ]);

        $base = config('lifesystems.api_base_url');
        $url = $base.'/quotations/pushQuote';

        try {
            $response = LifeSystemsApiClient::http()
                ->accept('text/plain')
                ->post($url.'?QuoteCode='.urlencode((string) $validated['quote_code']));

            $body = $response->body();

            return view('demo.push-quote', [
                'apiBase' => $base,
                'lastQuoteCode' => $validated['quote_code'],
                'resultOk' => $response->successful(),
                'status' => $response->status(),
                'message' => $body !== '' ? $body : $response->reason(),
            ]);
        } catch (\Throwable $e) {
            return view('demo.push-quote', [
                'apiBase' => $base,
                'lastQuoteCode' => $validated['quote_code'],
                'resultOk' => false,
                'status' => null,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function showUpdateFinalQuote(): View
    {
        return view('demo.update-final-quote', [
            'endpointUrl' => config('lifesystems.update_final_quote_url'),
            'defaultJson' => UpdateFinalQuoteDefaultPayload::templateJsonPretty(),
        ]);
    }

    public function updateFinalQuote(Request $request): View
    {
        $validated = $request->validate([
            'payload_json' => ['required', 'string', 'max:524288'],
        ]);

        $url = config('lifesystems.update_final_quote_url');

        try {
            $payload = json_decode($validated['payload_json'], true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            return view('demo.update-final-quote', [
                'endpointUrl' => $url,
                'defaultJson' => $validated['payload_json'],
                'resultOk' => false,
                'status' => null,
                'message' => 'Invalid JSON: '.$e->getMessage(),
            ]);
        }

        if (! is_array($payload)) {
            return view('demo.update-final-quote', [
                'endpointUrl' => $url,
                'defaultJson' => $validated['payload_json'],
                'resultOk' => false,
                'status' => null,
                'message' => 'JSON must decode to an object at the root.',
            ]);
        }

        try {
            $response = LifeSystemsApiClient::http()
                ->acceptJson()
                ->asJson()
                ->post($url, $payload);

            $body = $response->body();
            $decoded = json_decode($body, true);
            $message = is_array($decoded)
                ? (string) json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                : $body;
            if ($message === '') {
                $message = $response->reason();
            }

            return view('demo.update-final-quote', [
                'endpointUrl' => $url,
                'defaultJson' => $validated['payload_json'],
                'resultOk' => $response->successful(),
                'status' => $response->status(),
                'message' => $message,
            ]);
        } catch (\Throwable $e) {
            return view('demo.update-final-quote', [
                'endpointUrl' => $url,
                'defaultJson' => $validated['payload_json'],
                'resultOk' => false,
                'status' => null,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
