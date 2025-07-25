<?php

namespace App\Http\Controllers\BarangayOrg;

use App\Http\Resources\BarangayOrg\BarangayEvent\ListResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\BarangayEvent;
use App\Http\Controllers\Controller;

class BarangayEventController extends Controller
{
    public function index(Request $request)
    {
        $filterYear = $request->input('year', Carbon::now()->year);
        $filterMonth = $request->input('month', Carbon::now()->month);

        $startOfMonth = Carbon::create($filterYear, $filterMonth, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $events = BarangayEvent::query();

        // Filter events that overlap with the target month
        $events->where(function ($query) use ($startOfMonth, $endOfMonth) {
            $query->whereDate('start_date', '<=', $endOfMonth)
                ->whereDate('end_date', '>=', $startOfMonth);
        });

        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $events->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('code', 'like', $search)
                    ->orWhere('location', 'like', $search);
            });
        }

        return ListResource::collection($events->get());
    }
}
