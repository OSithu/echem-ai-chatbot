<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OpenAIService;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    protected $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    /**
     * Handle incoming chat messages
     */
    public function chat(Request $request)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'conversation_history' => 'array|nullable'
        ]);

        $userMessage = $validated['message'];
        $conversationHistory = $validated['conversation_history'] ?? [];

        try {
            // Get AI response
            $aiResponse = $this->openAIService->getChatResponse($userMessage, $conversationHistory);

            // Add the new exchange to conversation history
            $conversationHistory[] = [
                'role' => 'user',
                'content' => $userMessage
            ];
            $conversationHistory[] = [
                'role' => 'assistant',
                'content' => $aiResponse
            ];

            // Check if the user wants to talk to a human
            $needsHuman = $this->checkIfNeedsHuman($userMessage, $aiResponse);

            return response()->json([
                'success' => true,
                'reply' => $aiResponse,
                'conversation_history' => $conversationHistory,
                'needs_human' => $needsHuman,
                'timestamp' => now()->toIso8601String()
            ]);

        } catch (\Exception $e) {
            Log::error('Chatbot Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'reply' => 'I apologize, but I\'m having trouble processing your request right now. Please try again or contact us directly at student.echem.lk',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
                'needs_human' => true
            ], 500);
        }
    }

    /**
     * Check if the query needs human intervention
     */
    private function checkIfNeedsHuman($userMessage, $aiResponse)
    {
        $humanTriggers = [
            'talk to human',
            'speak to someone',
            'contact support',
            'human agent',
            'real person',
            'can\'t help',
            'don\'t know',
            'not sure',
            'unable to assist'
        ];

        $message = strtolower($userMessage . ' ' . $aiResponse);

        foreach ($humanTriggers as $trigger) {
            if (strpos($message, $trigger) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Reset conversation (optional endpoint)
     */
    public function reset()
    {
        return response()->json([
            'success' => true,
            'message' => 'Conversation reset successfully'
        ]);
    }
}