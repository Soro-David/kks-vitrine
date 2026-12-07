<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    public const PER_PAGE = 10;

    public function index(Request $request): Response|RedirectResponse
    {
        $filter = (string) $request->query('filter', 'all');
        if (! in_array($filter, ['all', 'unread', 'read'], true)) {
            $filter = 'all';
        }

        $search = trim((string) $request->query('search', ''));

        $query = ContactMessage::query()->latest();

        if ($filter === 'unread') {
            $query->whereNull('read_at');
        } elseif ($filter === 'read') {
            $query->whereNotNull('read_at');
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like): void {
                $builder
                    ->where('full_name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('company', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('budget_range', 'like', $like)
                    ->orWhere('message', 'like', $like);
            });
        }

        $messages = $query
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        if ($messages->isEmpty() && $messages->currentPage() > 1) {
            return redirect()->route('messages.index', array_filter([
                'filter' => $filter !== 'all' ? $filter : null,
                'search' => $search !== '' ? $search : null,
                'page' => $messages->lastPage(),
            ]));
        }

        $messages->through(
            fn (ContactMessage $message): array => $message->toAdminPayload(),
        );

        $totalCount = ContactMessage::query()->count();
        $unreadCount = ContactMessage::query()->whereNull('read_at')->count();
        $latestMessage = ContactMessage::query()->latest()->first();

        return Inertia::render('Messages/Index', [
            'messages' => $messages,
            'stats' => [
                'total' => $totalCount,
                'unread' => $unreadCount,
                'read' => max(0, $totalCount - $unreadCount),
                'latest_at' => $latestMessage?->created_at?->format('d/m/Y à H:i'),
            ],
            'filters' => [
                'filter' => $filter,
                'search' => $search,
            ],
        ]);
    }

    public function markAsRead(ContactMessage $contactMessage): RedirectResponse
    {
        if ($contactMessage->read_at === null) {
            $contactMessage->forceFill([
                'read_at' => now(),
            ])->save();
        }

        return back();
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Message supprimé avec succès.',
        ]);

        return back();
    }
}
