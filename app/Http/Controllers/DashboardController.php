<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_clients' => Client::count(),
            'total_paiement' => Transaction::sum('credit'),
            'total_dette' => Transaction::sum('debit'),
        ];

        // Top 5 clients débiteurs
        $top_debiteurs = Client::withSum('transactions as debit_total', 'debit')
            ->withSum('transactions as credit_total', 'credit')
            ->get()
            ->map(function ($client) {
                $client->solde = ($client->debit_total - $client->credit_total + $client->solde_initial);
                return $client;
            })
            ->filter(function ($client) {
                return $client->solde > 0;
            })
            ->sortByDesc('solde')
            ->take(5);

        // Top 5 clients créditeurs
        $top_crediteurs = Client::withSum('transactions as debit_total', 'debit')
            ->withSum('transactions as credit_total', 'credit')
            ->get()
            ->map(function ($client) {
                $client->solde = ($client->debit_total - $client->credit_total + $client->solde_initial);
                return $client;
            })
            ->filter(function ($client) {
                return $client->solde < 0;
            })
            ->sortBy('solde')
            ->take(5);

        // Statistiques mensuelles
        $monthly_stats = Transaction::selectRaw('
            YEAR(date) as year,
            MONTH(date) as month,
            SUM(debit) as total_debit,
            SUM(credit) as total_credit,
            COUNT(*) as total_transactions
        ')
        ->groupBy('year', 'month')
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->take(6)
        ->get()
        ->map(function ($stat) {
            $stat->month_name = date('F', mktime(0, 0, 0, $stat->month, 1));
            return $stat;
        });

        // Solde global
        $solde_global = Client::all()->sum(function ($client) {
            $debit = $client->transactions()->sum('debit') + $client->solde_initial;
            $credit = $client->transactions()->sum('credit');
            return $debit - $credit;
        });

        return view('dashboard', compact('stats', 'top_debiteurs', 'top_crediteurs', 'monthly_stats', 'solde_global'));
    }
}
