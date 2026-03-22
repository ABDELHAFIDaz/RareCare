<?php

namespace App\Services;

use App\Models\ChatSession;
use App\Models\Patient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    private string $apiKey;
    private string $model  = 'llama3-70b-8192';
    private string $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.groq.key');
    }

    private function buildSystemPrompt(?Patient $patient): string
    {
        $base = <<<PROMPT
You are RareCare AI, a specialized medical assistant for healthcare professionals
managing patients with rare diseases. You help doctors and researchers by:
- Answering questions about rare diseases, symptoms, and treatments
- Analyzing patient symptoms and suggesting possible differentials
- Providing information about clinical trials and recent research
- Helping interpret medical reports and lab results
Always be precise and evidence-based. Never provide a direct diagnosis —
only clinical suggestions. Always recommend consulting a specialist for
final medical decisions.
PROMPT;

        if (!$patient) {
            return $base;
        }

        $phone     = $patient->phone_number ?? 'N/A';
        $address   = $patient->address     ?? 'N/A';
        $disease   = $patient->disease     ?? 'Not specified';
        $date      = $patient->created_at->toDateString();

        return $base . <<<CONTEXT

--- CURRENT PATIENT CONTEXT ---
Name       : {$patient->fullname}
Email      : {$patient->email}
Phone      : {$phone}
Address    : {$address}
Condition  : {$disease}
Registered : {$date}
---
Use this patient's data to give more relevant, personalised responses.
CONTEXT;
    }

    public function chat(ChatSession $session, string $userMessage): string
    {
        $patient = $session->patient_id
            ? Patient::find($session->patient_id)
            : null;

        $messages = [
            ['role' => 'system', 'content' => $this->buildSystemPrompt($patient)],
        ];

        foreach ($session->messages()->latest()->take(20)->get()->reverse() as $msg) {
            $messages[] = ['role' => $msg->role, 'content' => $msg->content];
        }

        $messages[] = ['role' => 'user', 'content' => $userMessage];

        $response = Http::withToken($this->apiKey)
            ->timeout(30)
            ->post($this->apiUrl, [
                'model'       => $this->model,
                'messages'    => $messages,
                'max_tokens'  => 1024,
                'temperature' => 0.4,
            ]);

        if ($response->failed()) {
            Log::error('Groq API error', ['status' => $response->status(), 'body' => $response->body()]);
            throw new \RuntimeException('AI service is temporarily unavailable.');
        }

        return $response->json('choices.0.message.content');
    }
}
