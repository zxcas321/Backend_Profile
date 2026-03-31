<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactMessage\ContactMessageRequest;
use App\Http\Resources\ContactMessage\ContactMessageResource;
use App\Models\ContactMessage;
use App\Services\ContactMessage\ContactMessageService;

class ContactMessageController extends Controller
{
    public function __construct(
        protected ContactMessageService $contactMessageService
    ) {}

    // 🔹 Admin - list all messages
    public function index(Request $request)
    {
        $messages = $this->contactMessageService->getAll($request->all());

        return $this->successResponse(
            ContactMessageResource::collection($messages)
        );
    }

    // 🔹 Admin - detail message
    public function show(ContactMessage $contactMessage)
    {
        return $this->successResponse(
            new ContactMessageResource($contactMessage)
        );
    }

    // 🔹 Public - submit contact form
    public function store(ContactMessageRequest $request)
    {
        $message = $this->contactMessageService->create($request->validated());

        return $this->successResponse(
            new ContactMessageResource($message),
            'Message sent successfully',
            201
        );
    }

    // 🔹 Admin - mark message as read
    public function markAsRead(ContactMessage $contactMessage)
    {
        $contactMessage = $this->contactMessageService->markAsRead($contactMessage);

        return $this->successResponse(
            new ContactMessageResource($contactMessage),
            'Message marked as read'
        );
    }

    // 🔹 Admin - delete message
    public function destroy(ContactMessage $contactMessage)
    {
        $this->contactMessageService->delete($contactMessage);

        return $this->successResponse(null, 'Message deleted successfully');
    }
}