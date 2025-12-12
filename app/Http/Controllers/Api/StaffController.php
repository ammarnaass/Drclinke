<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        return User::query()
            ->with(['roles', 'staffProfile'])
            ->orderBy('name')
            ->paginate(20);
    }

    public function show(User $staff)
    {
        return $staff->load(['roles', 'staffProfile']);
    }
}
