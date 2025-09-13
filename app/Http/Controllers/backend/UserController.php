<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $users = User::withTrashed()->get();
    return view('backend.user.index', compact('users'));
}

public function destroy(User $user)
{
    $user->delete();
    return redirect()->route('backend.user.index')->with('success', 'User đã xóa mềm.');
}

public function restore($id)
{
    $user = User::withTrashed()->findOrFail($id);
    $user->restore();
    return redirect()->route('backend.user.index')->with('success', 'User đã khôi phục.');
}

}
