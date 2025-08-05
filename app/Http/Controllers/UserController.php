<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Application|Factory|Response|View
     */
    public function index()
    {
        return view('dashboard.users.index', ['users' => User::paginate(20)]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|Response|View
     */
    public function create()
    {
        return view('dashboard.users.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return RedirectResponse|Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'password' => 'required|string|min:6',
            'email' => 'required|email|max:255|unique:users,email',
            'mobile' => 'nullable|numeric|required_without:email|required_with:notify_by_mobile|unique:users,mobile',
        ]);

        User::create([
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'email' => $request->email,
            'mobile' => $request->mobile,
            'notify_by_email' => $request->notify_by_email,
            'notify_by_mobile' => $request->notify_by_mobile,
            'is_super_admin' => $request->is_super_admin
        ]);

        return redirect()->action('UserController@index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param User $user
     * @return Application|Factory|Response|View
     */
    public function edit(User $user)
    {
        return view('dashboard.users.edit', ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param User $user
     * @return RedirectResponse
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'password' => 'nullable|string|min:6',
            'email' => 'required|email|max:255|unique:users,mobile,' . $user->id,
            'mobile' => 'nullable|required_without:email|required_with:notify_by_mobile|unique:users,mobile,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'notify_by_email' => $request->notify_by_email,
            'notify_by_mobile' => $request->notify_by_mobile,
            'is_super_admin' => $request->is_super_admin
        ]);

        return redirect()->action('UserController@index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param User $user
     * @return RedirectResponse
     * @throws Exception
     */
    public function destroy(User $user)
    {
        $user->websites()->sync([]);
        $user->delete();

        return back();
    }
}
