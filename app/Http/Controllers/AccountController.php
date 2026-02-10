<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\User;
use App\Http\Resources\AccountResource;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $accounts = $request->user()->accounts;

        return AccountResource::collection($accounts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $account = Account::create($validated);

        $request->user()->accounts()->attach($account->id);

        // pour signaler a la bdd, sinon affiche null
        $account->refresh();

        return new AccountResource($account);
    }

    public function show(Account $account)
    {
        if (!$account->users->contains(auth()->id())) {
            abort(403, "Vous n'avez pas accès à ce compte.");
        }

        return new AccountResource($account);
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $account->update($validated);
        return new AccountResource($account);
    }

    public function destroy(Account $account)
    {
        $account->users()->detach();
        $account->delete();

        return response()->json(['message' => 'Compte supprimé']);
    }

    public function userAccounts(User $user)
    {
        return AccountResource::collection($user->accounts);
    }
}

