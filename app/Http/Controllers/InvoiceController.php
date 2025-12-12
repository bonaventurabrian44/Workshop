<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function show($id)
    {
        $invoice = Invoice::with([
            'details.product' // ⬅️ INI KUNCINYA
        ])->findOrFail($id);

        return view('invoice.show', compact('invoice'));
    }

}
