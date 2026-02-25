<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Transaction;
use Illuminate\Http\Request;
use PDF;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request, Client $client)
    {
        $transactions = $client->transactions()
            ->orderBy('date', 'asc')
            ->get();

        // Convertir la date du solde initial en objet Carbon si elle existe
        if ($client->date_solde_initial) {
            $client->date_solde_initial = Carbon::parse($client->date_solde_initial);
        }

        return view('transactions.index', compact('client', 'transactions'));
    }

    public function store(Request $request, Client $client)
    {
        // Vérifier si le solde initial est défini
        if ($client->solde_initial === 0 && !$client->date_solde_initial) {
            return back()->withErrors(['message' => 'Veuillez d\'abord définir le solde initial du compte avant d\'ajouter des transactions.']);
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'libelle' => 'required|string|max:255',
            'debit' => 'required|numeric|min:0',
            'credit' => 'required|numeric|min:0',
        ], [
            'date.required' => 'La date est obligatoire',
            'date.date' => 'La date doit être valide',
            'libelle.required' => 'Le libellé est obligatoire',
            'libelle.max' => 'Le libellé ne doit pas dépasser 255 caractères',
            'debit.numeric' => 'Le débit doit être un nombre',
            'debit.min' => 'Le débit doit être positif ou nul',
            'credit.numeric' => 'Le crédit doit être un nombre',
            'credit.min' => 'Le crédit doit être positif ou nul',
        ]);

        // Vérifier qu'il y a soit un débit soit un crédit, mais pas les deux
        if (($validated['debit'] > 0 && $validated['credit'] > 0) || 
            ($validated['debit'] == 0 && $validated['credit'] == 0)) {
            return back()->withErrors(['message' => 'Une transaction doit avoir soit un débit, soit un crédit, mais pas les deux.']);
        }

        // Vérifier que la date de la transaction est postérieure à la date du solde initial
        if ($client->date_solde_initial && $validated['date'] < $client->date_solde_initial->format('Y-m-d')) {
            return back()->withErrors(['message' => 'La date de la transaction ne peut pas être antérieure à la date du solde initial (' . $client->date_solde_initial->format('d/m/Y') . ').']);
        }

        $client->transactions()->create($validated);

        return back()->with('success', 'Transaction ajoutée avec succès');
    }

    public function downloadStatement(Client $client)
    {
        $transactions = $client->transactions()
            ->orderBy('date', 'asc')
            ->get();

        $clients = Client::all();
        $balance = [];
        
        foreach ($clients as $c) {
            $totalDebit = $c->transactions()->sum('debit');
            $totalCredit = $c->transactions()->sum('credit');
            $solde = $c->solde_initial + $totalDebit - $totalCredit;
            
            $balance[] = [
                'id' => $c->id,
                'nom' => $c->nom,
                'prenom' => $c->prenom,
                'telephone' => $c->telephone,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'solde' => $solde
            ];
        }

        return view('transactions.balance-preview', [
            'balance' => $balance
        ]);
    }

    public function downloadBalancePdf()
    {
        $clients = Client::all();
        $balance = [];
        
        foreach ($clients as $client) {
            $totalDebit = $client->transactions()->sum('debit');
            $totalCredit = $client->transactions()->sum('credit');
            $solde = $client->solde_initial + $totalDebit - $totalCredit;
            
            $balance[] = [
                'id' => $client->id,
                'nom' => $client->nom,
                'prenom' => $client->prenom,
                'telephone' => $client->telephone,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'solde' => $solde
            ];
        }
        
        $pdf = PDF::loadView('transactions.balance-pdf', [
            'balance' => $balance
        ]);

        return $pdf->download('balance_' . now()->format('Y-m-d') . '.pdf');
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        $request->validate([
            'password' => 'required'
        ]);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->with('error', 'Le mot de passe est incorrect. La transaction n\'a pas été supprimée.');
        }

        $transaction->delete();
        return back()->with('success', 'Transaction supprimée avec succès');
    }
}
