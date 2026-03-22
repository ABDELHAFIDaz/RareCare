<?php
namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Services\GroqService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function __construct(private GroqService $ai) {}

    public function startSession(Request $request): JsonResponse
    {
        $data = $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'title'      => 'nullable|string|max:100',
        ]);

        $session = ChatSession::create([
            'patient_id' => $data['patient_id'] ?? null,
            'title'      => $data['title'] ?? 'New Conversation',
        ]);

        return response()->json(['success' => true, 'data' => $session], 201);
    }

    public function sendMessage(Request $request, string $sessionId): JsonResponse
    {
        $session   = ChatSession::findOrFail($sessionId);
        $validated = $request->validate(['message' => 'required|string|max:2000']);

        $session->messages()->create([
            'role'    => 'user',
            'content' => $validated['message'],
        ]);

        try {
            $reply = $this->ai->chat($session, $validated['message']);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 503);
        }

        $session->messages()->create(['role' => 'assistant', 'content' => $reply]);

        return response()->json([
            'success' => true,
            'data'    => ['session_id' => $session->id, 'reply' => $reply],
        ]);
    }

    public function getHistory(string $sessionId): JsonResponse
    {
        $session = ChatSession::with(['messages', 'patient'])->findOrFail($sessionId);
        return response()->json(['success' => true, 'data' => $session]);
    }

    public function deleteSession(string $sessionId): JsonResponse
    {
        ChatSession::findOrFail($sessionId)->delete();
        return response()->json(['success' => true, 'message' => 'Session deleted']);
    }
}
