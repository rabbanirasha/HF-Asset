<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;

class PdfController extends Controller
{
    public function generateInvoice(Request $request)
    {
        // $invoice = $request->invoice; // Get invoice data from the request

        // Pdf::view('welcome', ['invoice' => $invoice])
        return Pdf::html('<h1>Hello world!!</h1>')->format('a4')->name('invoice.pdf');

        // return response()->download(public_path('invoice.pdf'));
    }

}
