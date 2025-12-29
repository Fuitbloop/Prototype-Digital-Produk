<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    public function index()
    {
        $accounts = BankAccount::latest()->get();
        return view('admin.bank-accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('admin.bank-accounts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bank_name'      => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_owner'  => 'required|string|max:100',
        ]);

        BankAccount::create([
            ...$data,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', 'Rekening berhasil ditambahkan');
    }

    public function edit(BankAccount $bankAccount)
    {
        return view('admin.bank-accounts.edit', compact('bankAccount'));
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'account_owner' => 'required|string|max:255',
            'is_active' => 'boolean'
        ]);

        $bankAccount->update([
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_owner' => $request->account_owner,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil diperbarui.');
    }

    public function toggle(BankAccount $bankAccount)
    {
        $bankAccount->update([
            'is_active' => ! $bankAccount->is_active,
        ]);

        return back()->with('success', 'Status rekening diubah');
    }
}
