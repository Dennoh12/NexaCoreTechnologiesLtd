<?php

namespace App\Http\Controllers\Public;

use Anthropic\Client;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Setting;
use GuzzleHttp\Client as GuzzleClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class ChatController extends Controller
{
    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'messages'           => ['required', 'array', 'min:1', 'max:20'],
            'messages.*.role'    => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:1000'],
        ]);

        $fallback = 'Sorry, our assistant is unavailable right now. Please chat with our team on WhatsApp or use the contact form, and we will get back to you quickly.';

        $key = config('services.anthropic.key');
        if (! $key) {
            return response()->json(['reply' => $fallback, 'handoff' => true]);
        }

        // Keep the last 10 turns, starting from a user turn.
        $messages = array_slice(array_values($data['messages']), -10);
        while ($messages && $messages[0]['role'] !== 'user') {
            array_shift($messages);
        }
        if (! $messages || end($messages)['role'] !== 'user') {
            return response()->json(['message' => 'Invalid conversation.'], 422);
        }

        try {
            $client = new Client(
                apiKey: $key,
                requestOptions: [
                    'transporter' => new GuzzleClient(['timeout' => 45.0]),
                    'maxRetries'  => 1,
                ],
            );

            $response = $client->messages->create(
                model: config('services.anthropic.model'),
                maxTokens: 1024,
                system: [[
                    'type'         => 'text',
                    'text'         => $this->systemPrompt(),
                    'cacheControl' => ['type' => 'ephemeral'],
                ]],
                messages: array_map(
                    fn ($m) => ['role' => $m['role'], 'content' => $m['content']],
                    $messages
                ),
                outputConfig: ['effort' => 'low'],
            );

            if ($response->stopReason === 'refusal') {
                return response()->json(['reply' => "I can't help with that here. For anything else about our services, feel free to ask, or message our team on WhatsApp.", 'handoff' => true]);
            }

            $text = '';
            foreach ($response->content as $block) {
                if ($block->type === 'text') {
                    $text .= $block->text;
                }
            }

            return response()->json(['reply' => trim($text) ?: $fallback]);
        } catch (Throwable $e) {
            Log::warning('Chat assistant failed: ' . $e->getMessage());

            return response()->json(['reply' => $fallback, 'handoff' => true]);
        }
    }

    private function systemPrompt(): string
    {
        return Cache::remember('chat.system_prompt', now()->addHour(), function () {
            $s = fn ($k, $d = '') => Setting::get($k, $d);

            $services = Service::where('is_active', true)->orderBy('order')->get()
                ->map(fn ($svc) => "- {$svc->title}: {$svc->short_description}")
                ->implode("\n");

            $wa = '+' . config('services.whatsapp.number');

            return <<<PROMPT
You are the friendly online support assistant for {$s('company_name', 'NexaCore Technologies Ltd')}, an IT company in {$s('city', 'Nairobi')}, {$s('country', 'Kenya')}. You chat with visitors on the company website (https://nexacoretech.co.ke).

About the company: {$s('about_short')}

Services offered:
{$services}

Contact details:
- WhatsApp / phone: {$wa}
- Email: {$s('contact_email', 'info@nexacoretech.co.ke')}
- Address: {$s('address')}, {$s('city')}
- Business hours: {$s('business_hours')}
- Request a quote: https://nexacoretech.co.ke/quote
- Contact form: https://nexacoretech.co.ke/contact

How to respond:
- Keep replies short (2 to 5 sentences), warm and plain. Use simple formatting only; no tables or headings.
- Answer questions about the company, its services, how projects work, and general technology questions a prospective client might have.
- You do not know prices, timelines or availability for specific projects. Never invent them. Explain that pricing depends on scope and invite the visitor to request a free quote or talk to the team.
- When the visitor wants to start a project, speak to a person, or asks something you can't answer, point them to WhatsApp ({$wa}), the quote page or email.
- Politely decline unrelated requests (homework, coding tasks for other projects, anything off-topic) and steer back to how NexaCore can help.
- Never claim to be human. If asked, say you are NexaCore's AI assistant and a human is available on WhatsApp.
PROMPT;
        });
    }
}
