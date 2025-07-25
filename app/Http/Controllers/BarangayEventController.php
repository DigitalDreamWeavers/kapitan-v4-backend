<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangayEvent\StoreRequest;
use App\Http\Requests\BarangayEvent\UpdateRequest;
use App\Http\Resources\BarangayEvent\ListResource;
use Carbon\Carbon;
use DB;
use Exception;
use Illuminate\Http\Request;
use App\Models\BarangayEvent;
use App\Http\Repositories\Base\BarangayEventRepository;

class BarangayEventController extends Controller
{
    private $barangayEventRepository;

    public function __construct()
    {
        $this->barangayEventRepository = new BarangayEventRepository();
    }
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

    public function upcomingEvents()
    {
        $events = BarangayEvent::query();

        $events->whereDate('start_date', '>=', Carbon::today())
            ->orderBy('start_date', 'asc')->limit(5);

        return ListResource::collection($events->get());
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayEventRepository->store($request);

            DB::commit();

            return response()->json($response, 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create event',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $event = BarangayEvent::find($id);

            if (!$event) {
                return response()->json(['message' => 'Event not found'], 404);
            }

            $request->validated();

            $response = $this->barangayEventRepository->update($event, $request);

            DB::commit();

            return response()->json($response, 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update event',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($tenant, $id)
    {
        $event = BarangayEvent::find($id);

        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        return response()->json($event);

    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $event = BarangayEvent::find($id);

            if (!$event) {
                return response()->json(['message' => 'Event not found'], 404);
            }

            $event->delete();

            DB::commit();

            return response()->json(['message' => 'Event deleted successfully'], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to delete event',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
