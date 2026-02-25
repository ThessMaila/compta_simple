<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('created_at', 'asc')->get();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'adresse' => 'required|string',
            'email' => 'required|email|unique:clients,email',
            'telephone' => 'required|string|max:20',
        ], [
            'email.unique' => 'Cette adresse email est déjà utilisée par un autre client.'
        ]);

        Client::create($validated);

        return redirect()->route('clients.index')->with('success', 'Client ajouté avec succès');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'adresse' => 'required|string',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'telephone' => 'required|string|max:20',
        ], [
            'email.unique' => 'Cette adresse email est déjà utilisée par un autre client.'
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')->with('success', 'Client modifié avec succès');
    }

    public function destroy(Request $request, Client $client)
    {
        $request->validate([
            'password' => 'required'
        ]);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->with('error', 'Le mot de passe est incorrect. Le client n\'a pas été supprimé.');
        }

        if ($client->transactions()->exists()) {
            if (!$request->has('confirm_with_transactions')) {
                return back()->with('warning', 'Ce client a des transactions. Confirmez-vous la suppression ?')
                    ->with('client_to_delete', $client->id);
            }
        }

        DB::beginTransaction();
        try {
            // Supprimer les transactions du client
            $client->transactions()->delete();
            
            // Supprimer le client
            $client->delete();

            DB::commit();
            return redirect()->route('clients.index')
                ->with('success', 'Client et toutes ses transactions supprimés avec succès');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('clients.index')
                ->with('error', 'Une erreur est survenue lors de la suppression du client');
        }
    }

    public function updateSolde(Request $request, Client $client)
    {
        $validated = $request->validate([
            'solde_initial' => 'required|numeric',
            'date_solde_initial' => 'required_if:solde_initial,!=,0|date'
        ], [
            'date_solde_initial.required_if' => 'La date est requise lorsque le solde initial est différent de 0.'
        ]);

        $client->update([
            'solde_initial' => $validated['solde_initial'],
            'date_solde_initial' => $validated['solde_initial'] != 0 ? $validated['date_solde_initial'] : null
        ]);

        return back()->with('success', 'Solde initial mis à jour avec succès');
    }
}
