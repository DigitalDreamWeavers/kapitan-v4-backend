<?php

namespace App\Http\Controllers;

use App\Http\Resources\BarangayAiTransaction\ListResource;
use Illuminate\Http\Request;

class BarangayAiTransactionController extends Controller
{
    public function __invoke()
    {
        return ListResource::collection(tenant()->aiTransactions()->paginate(10));
    }
}
