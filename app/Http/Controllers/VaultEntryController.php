<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVaultEntryRequest;
use App\Http\Requests\UpdateVaultEntryRequest;
use App\Models\VaultEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class VaultEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Auth::user()->vaultEntries();

        // Búsqueda
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('service_name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('username', 'like', '%' . $searchTerm . '%');
            });
        }

        $entries = $query->latest()->paginate(20);

        return view('vault.index', compact('entries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vault.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVaultEntryRequest $request)
    {
        $validated = $request->validated();

        Auth::user()->vaultEntries()->create([
            'service_name' => $validated['service_name'],
            'username' => $validated['username'],
            'url' => $validated['url'],
            'encrypted_password' => Crypt::encryptString($validated['password']),
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('vault.index')->with('success', 'Entry created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VaultEntry $vault)
    {
        // Usa Policy para autorización
        $this->authorize('update', $vault);

        // Desencripta password para edición
        $decryptedPassword = Crypt::decryptString($vault->encrypted_password);

        return view('vault.edit', ['vaultEntry' => $vault, 'decryptedPassword' => $decryptedPassword]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVaultEntryRequest $request, VaultEntry $vault)
    {
        // Usa Policy para autorización
        $this->authorize('update', $vault);

        $validated = $request->validated();

        $data = [
            'service_name' => $validated['service_name'],
            'username' => $validated['username'] ?? null,
            'url' => $validated['url'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['encrypted_password'] = Crypt::encryptString($validated['password']);
        }

        $vault->update($data);

        return redirect()->route('vault.index')->with('success', 'Entry updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VaultEntry $vault)
    {
        // Usa Policy para autorización
        $this->authorize('delete', $vault);

        $vault->delete();

        return redirect()->route('vault.index')->with('success', 'Entry deleted successfully.');
    }
}
