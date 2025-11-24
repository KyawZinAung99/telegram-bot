<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Telegram\Bot\Api;
use Illuminate\Support\Facades\Log;

class TelegramController extends Controller
{
    public function webhook(Request $request)
    {
        // Log raw request
        Log::info("Webhook called", $request->all());

        $telegram = new Api(env('TELEGRAM_BOT_TOKEN'));

        $update = $request->all(); // <-- Use the raw request from Telegram

        if (!isset($update['message'])) {
            Log::info("No message found in update", $update);
            return response()->json(['status' => 'no message']);
        }

        $chatId = $update['message']['chat']['id'] ?? null;
        $text = $update['message']['text'] ?? '';

        if (!$chatId) {
            Log::info('No chat id found', $update);
            return response()->json(['status' => 'no chat id']);
        }

        $textLower = strtolower($text);

        // =============================
        // AUTO-REPLY LOGIC
        // =============================
        if ($textLower === '/start') {
            $reply = "👋 Hello! Welcome to my Laravel Telegram Bot.";
        } elseif (str_contains($textLower, 'hi') || str_contains($textLower, 'hello')) {
            $reply = "Hi there! 😄 How can I help you today?";
        } elseif (str_contains($textLower, 'help')) {
            $reply = "Type /start, hi, hello, or myanmar.";
        } elseif (str_contains($textLower, 'myanmar')) {
            $reply = '🇲🇲 မင်္ဂလာပါ! Myanmar keyword ကိုသိလိုက်ပါတယ်။';
        } else {
            $reply = "Thanks for your message! I don't fully understand yet.";
        }

        // Send reply
        $telegram->sendMessage([
            'chat_id' => $chatId,
            'text' => $reply,
        ]);

        Log::info("Reply sent", ['chat_id' => $chatId, 'reply' => $reply]);

        return response()->json(['status' => 'ok']);
    }
}
