<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        /** @var array{
         *     full_name: string,
         *     email: string,
         *     company?: string|null,
         *     phone?: string|null,
         *     project_types: list<string>,
         *     timeline?: string|null,
         *     budget_range?: string|null,
         *     message?: string|null
         * } $validated */
        $validated = $request->validated();

        $rawMessage = isset($validated['message']) ? trim($validated['message']) : '';
        $timeline = isset($validated['timeline']) && trim($validated['timeline']) !== ''
            ? trim($validated['timeline'])
            : null;

        $storedMessage = $rawMessage;
        if ($timeline !== null) {
            $prefix = "Échéance souhaitée : {$timeline}";
            $storedMessage = $storedMessage !== '' ? "{$prefix}\n\n{$storedMessage}" : $prefix;
        }
        if ($storedMessage === '') {
            $storedMessage = 'Demande transmise via le formulaire contact (WhatsApp).';
        }

        ContactMessage::query()->create([
            'full_name' => trim($validated['full_name']),
            'email' => strtolower(trim($validated['email'])),
            'company' => isset($validated['company']) && trim($validated['company']) !== ''
                ? trim($validated['company'])
                : null,
            'phone' => isset($validated['phone']) && trim($validated['phone']) !== ''
                ? trim($validated['phone'])
                : null,
            'project_types' => array_values($validated['project_types']),
            'budget_range' => isset($validated['budget_range']) && trim($validated['budget_range']) !== ''
                ? trim($validated['budget_range'])
                : null,
            'message' => $storedMessage,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Votre message a bien été envoyé. Nous vous répondrons sous 24h ouvrées.',
        ]);

        return back();
    }
}

