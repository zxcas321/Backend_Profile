<?php

namespace App\Services\ContactMessage;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageService
{
    public function getAll(array $filters)
    {
        return ContactMessage::query()
            ->when(isset($filters['is_read']), fn($q) => $q->where('is_read', $filters['is_read']))
            ->latest()
            ->get();
    }

    public function create(Request $request): ContactMessage
    {
        return ContactMessage::create($request->validated());
    }

    public function markAsRead(ContactMessage $contactMessage): ContactMessage
    {
        $contactMessage->update(['is_read' => true]);

        return $contactMessage->fresh();
    }

    public function delete(ContactMessage $contactMessage): void
    {
        $contactMessage->delete();
    }
}