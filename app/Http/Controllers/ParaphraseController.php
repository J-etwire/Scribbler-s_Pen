<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ParaphraseController extends Controller
{
    public function index()
    {
        return view('webpages.paraphraser');
    }

    public function paraphrase(Request $request)
    {
        $text = $request->input('text');

        if (!$text) {
            return response()->json(['error' => 'No text provided.'], 400);
        }

        $apiKey = env('COHERE_API_KEY');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.cohere.ai/v1/chat', [
            'model' => 'command-a-03-2025',
            'message' => "Rewrite the following text in a natural and fluent way, keeping the original meaning and tone. Avoid changing factual details or shortening it too much and make it sound like it was written by a native English speaker and only give the output.\n\n" . $text,
        ]);

        Log::info('Paraphrase API response', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        if (!$response->ok()) {
            return response()->json([
                'error' => 'Paraphrasing request to Cohere failed',
                'details' => $response->body(),
            ], $response->status());
        }

        $result = $response->json();
        $paraphrased = $result['text'] ?? '❌ Error: No text returned.';

        //Save history BEFORE returning JSON
        if (Auth::check()) {
            \App\Models\History::create([
                'user_id'      => Auth::id(),
                'type'         => 'paraphrase',
                'original_text'=> $text,
                'output_text'  => $paraphrased,
            ]);
        }

        return response()->json([
            'paraphrased' => trim($paraphrased),
        ]);
    }
}
