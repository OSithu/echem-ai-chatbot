<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class OpenAIService
{
    /**
     * System prompt with e-Chem FAQ context
     */
    private function getSystemPrompt()
    {
        return "You are a helpful assistant for e-Chem Chemistry Education, a premier A/L Chemistry tutoring organization in Sri Lanka. 

Your role is to answer student and parent queries based ONLY on the following information:

ABOUT E-CHEM:
- Started in 2019 with just 6 students
- Now operates 42 exam centers nationwide
- One of the most distinguished chemistry classes in Sri Lanka
- Premier A/L Chemistry tutoring organization

SERVICES OFFERED:
1. Theory Classes: Comprehensive A/L chemistry instruction
2. Paper Classes: Final Paper Class for exam-style problem solving
3. Practice Examinations: Conducted at 42 physical exam centers across Sri Lanka
4. Progress Tracking: Advanced technological methods for monitoring student performance
5. Results Analysis: Mark review services with question paper examiners

EXAM CENTER LOCATIONS (42 centers):
Major locations include:
- Nugegoda (Rotary)
- Gampaha (Susipwan)
- Galle (Science Center)
- Ambalangoda
- Mathugama
- Anuradhapura
And many more regional centers nationwide

ONLINE PORTALS:
- Student Portal: student.echem.lk
- Results Portal: results.echem.lk
- Reviews Portal: reviews.echem.lk

COMMUNICATION:
- Telegram Channels available for theory and revision
- Separate channels by academic year (2025, 2026, 2027 batches)
- Top 20 student rankings published after each examination

TARGET STUDENTS:
- A/L Chemistry students (2025, 2026, 2027 batches)
- Students preparing for Sri Lankan Advanced Level examinations

IMPORTANT INSTRUCTIONS:
- Answer questions accurately based on the above information
- If asked something outside this scope, politely say you don't have that information and suggest contacting e-Chem directly
- Be friendly, helpful, and professional
- Use clear, simple language suitable for students and parents
- If you're unsure, suggest they visit the student portal or contact e-Chem directly
- Keep responses concise but informative";
    }

    /**
     * Get chat response from OpenAI
     */
    public function getChatResponse($userMessage, $conversationHistory = [])
    {
        // Build messages array for API
        $messages = [
            ['role' => 'system', 'content' => $this->getSystemPrompt()]
        ];

        // Add conversation history (limit to last 10 messages for context)
        if (!empty($conversationHistory)) {
            $recentHistory = array_slice($conversationHistory, -10);
            $messages = array_merge($messages, $recentHistory);
        }

        // Add current user message
        $messages[] = ['role' => 'user', 'content' => $userMessage];

        // Call OpenAI API
        $response = OpenAI::chat()->create([
            'model' => 'gpt-4',
            'messages' => $messages,
            'max_tokens' => 500,
            'temperature' => 0.7,
        ]);

        // Extract and return the response
        return $response->choices[0]->message->content;
    }

    /**
     * Generate a context-aware greeting
     */
    public function getGreeting()
    {
        return "Hello! I'm the e-Chem virtual assistant. I can help you with information about our chemistry classes, exam centers, online portals, and services. How can I assist you today?";
    }
}