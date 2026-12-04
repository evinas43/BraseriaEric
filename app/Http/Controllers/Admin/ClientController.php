<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index()
    {
        $clients = User::where('role', User::ROLE_CLIENT)
            ->orderBy('surname')
            ->orderBy('name')
            ->get();

        return view('admin.clients.index', compact('clients'));
    }

    public function edit(User $client)
    {
        $this->ensureIsClient($client);

        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, User $client)
    {
        $this->ensureIsClient($client);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'surname' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($client->id)],
            'phone' => ['required', 'regex:/^[0-9+ ]{9,20}$/'],
        ]);

        $client->update($data);

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client actualitzat.');
    }

    public function destroy(User $client)
    {
        $this->ensureIsClient($client);

        $client->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client eliminat.');
    }

    private function ensureIsClient(User $user): void
    {
        abort_unless($user->role === User::ROLE_CLIENT, 404);
    }
}
