<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('manage.users.index', [
            'users' => User::withCount(['articles', 'proposals', 'reviews'])->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('manage.users.create');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        User::create($request->safe()->only(['name', 'email', 'bio', 'role', 'password']));

        return redirect()->route('manage.users.index')->with('success', 'Пользователь создан.');
    }

    public function edit(User $user): View
    {
        if ($user->isAdmin()) {
            return $this->adminProfileNotice();
        }

        return view('manage.users.edit', ['managedUser' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            abort(403);
        }

        $data = $request->safe()->except('password');
        if ($request->filled('password')) {
            $data['password'] = $request->string('password');
        }
        $user->update($data);

        return redirect()->route('manage.users.index')->with('success', 'Пользователь обновлён.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id() || $user->isAdmin()) {
            return back()->with('error', 'Нельзя удалить свой аккаунт или учётную запись администратора.');
        }

        if ($user->articles()->exists()) {
            return back()->with('error', 'У пользователя есть опубликованные материалы. Сначала смените их автора.');
        }

        $user->delete();

        return redirect()->route('manage.users.index')->with('success', 'Пользователь удалён.');
    }

    private function adminProfileNotice(): View
    {
        return view('manage.users.edit', ['managedUser' => null, 'adminNotice' => true]);
    }
}
