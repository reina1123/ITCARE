<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function page(string $view, string $title, string $sub, array $data = [])
    {
        $user = auth()->user()->loadMissing('role', 'store');
        return view($view, $data + [
            'user' => $user, 'title' => $title, 'sub' => $sub, 'roleLabel' => $user->role->label,
            'menu' => config('itcare.menus.' . $user->role->name, []),
            'unread' => $user->notifications()->unread()->count(),
        ]);
    }
}
