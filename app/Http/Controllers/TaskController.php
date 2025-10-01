<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Route;

class TaskController extends Controller
{
    public function index(): string
    {
        return json_encode(['name' => 'huangzexiao']);
    }

    public function write($id, $name): string
    {
        return 'id: ' . $id . ' name: ' . $name;
    }

    public function read($id): string
    {
        return 'id: ' . $id;
    }

    public function boot(): void
    {
        Route::pattern('id', '[0-9]+');
        Route::pattern('name', '^[a-z]+$');
        parent::boot();
    }
}
