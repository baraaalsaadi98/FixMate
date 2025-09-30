<?php

namespace App\Services;

use App\Models\ContactRequest;
use Illuminate\Support\Facades\Auth;

class ContactRequestService
{
    public function store(array $data): ContactRequest
    {
        if (Auth::check()) $data['user_id'] = Auth::id();
        $data['status'] = 'unread';
        return ContactRequest::create($data);
    }
}
