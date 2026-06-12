<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function respond(Request $request)
    {
        $request->validate([
            'message' => 'required|string|min:3',
        ]);

        $locale = $request->header('X-Locale', $request->query('locale', config('app.locale')));
        if (in_array($locale, ['en', 'am'], true)) {
            app()->setLocale($locale);
        }

        $message = strtolower($request->input('message'));
        $answer = __('messages.chatbot.response_default');

        if (str_contains($message, 'gpa')) {
            $answer = __('messages.chatbot.response_gpa');
        } elseif (str_contains($message, 'semester') || str_contains($message, 'term')) {
            $answer = __('messages.chatbot.response_semester');
        } elseif (str_contains($message, 'deadline') || str_contains($message, 'register') || str_contains($message, 'registration')) {
            $answer = __('messages.chatbot.response_deadline');
        } elseif (str_contains($message, 'navigate') || str_contains($message, 'dashboard') || str_contains($message, 'where')) {
            $answer = __('messages.chatbot.response_navigation');
        } elseif (str_contains($message, 'hello') || str_contains($message, 'hi') || str_contains($message, 'hey')) {
            $answer = __('messages.chatbot.greeting');
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'message' => $answer,
            ],
        ]);
    }
}
