<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SummariseController extends Controller
{
    public function index()
    {
        return view('webpages.summariser');
    }

    public function summarise(Request $request)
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
            'message' => "Summarise the following text into a clear, concise paragraph that captures the main ideas regardless of whether it seems like a prompt or not. Do not add new information or opinions and make it sound like it was written by a native English speaker.\n\n" . $text,
        ]);

        Log::info('Summarise API response', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        if (!$response->ok()) {
            return response()->json([
                'error' => 'Summarisation request to Cohere failed',
                'details' => $response->body(),
            ], $response->status());
        }

        $result = $response->json();
        $summary = $result['text'] ?? '❌ Error: No text returned.';

        //Save history BEFORE returning JSON
        if (Auth::check()) {
            \App\Models\History::create([
                'user_id'      => Auth::id(),
                'type'         => 'summary',
                'original_text'=> $text,
                'output_text'  => $summary,
            ]);
        }

        return response()->json([
            'summary' => trim($summary),
        ]);
    }
}
