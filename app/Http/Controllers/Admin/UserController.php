<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public const PER_PAGE = 10;

    public function index(Request $request): Response|RedirectResponse
    {
        $currentUserId = $request->user()?->id;

        $users = User::query()
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        if ($users->isEmpty() && $users->currentPage() > 1) {
            return redirect()->route('users.index', [
                'page' => $users->lastPage(),
            ]);
        }

        $users->through(fn (User $user): array => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'is_verified' => $user->email_verified_at !== null,
            'is_current' => $user->id === $currentUserId,
            'created_at' => $user->created_at?->format('d/m/Y'),
        ]);

        return Inertia::render('Users/Index', [
            'users' => $users,
            'stats' => [
                'total' => User::query()->count(),
                'active' => User::query()->whereNotNull('email_verified_at')->count(),
            ],
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        /** @var array{name: string, email: string, password: string} $validated */
        $validated = $request->validated();

        $user = new User;
        $user->forceFill([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
            'email_verified_at' => now(),
        ])->save();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Utilisateur ajouté avec succès. Il peut désormais accéder au tableau de bord.',
        ]);

        return back();
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Vous ne pouvez pas supprimer votre propre compte actif.',
            ]);

            return back();
        }

        $user->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Utilisateur supprimé avec succès.',
        ]);

        return back();
    }
}
