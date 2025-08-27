<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Http\Requests\Chat\StoreMessageRequest;
use App\Models\Message;
use App\Traits\HandlesFileUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ChatController extends Controller
{
    use HandlesFileUpload;

    public function index(Request $request)
    {
        // latest first page (you can paginate or infinite-scroll)
        $messages = Message::with('user:id,name,role')
            ->latest()
            ->limit(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json($messages);
    }

    public function store(StoreMessageRequest $request)
    {
       
        $validated = $request->validated();

        // deny empty payload
        if (!$request->hasFile('file') && empty($validated['body'])) {
            return response()->json(['message' => 'Message body or file is required.'], 422);
        }

        // use trait
        $fileMeta = $this->handleFileUpload($request->file('file'), 'chat_uploads');

        $message = Message::create(array_merge([
            'user_id' => $request->user()->id,
            'body'    => $validated['body'] ?? null,
        ], $fileMeta));

        // broadcast to authorized users
        broadcast(new MessageSent($message->load('user:id,name,role')))->toOthers();

        return response()->json($message->load('user:id,name,role'), 201);
    }
}
