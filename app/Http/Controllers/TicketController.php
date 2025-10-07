<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\Models\BarangayProfile;
use App\Services\TicketService;
use App\Http\Requests\Ticket\StoreRequest;
use Symfony\Component\HttpFoundation\Response;

class TicketController extends Controller
{

    public function __construct(protected TicketService $ticketService)
    {
    }

    protected function getBarangayId(Request $request)
    {
        $user_id = $request->user()->id;

        $user_profile = Profile::where('user_id', $user_id)->firstOrFail();

        return $user_profile->barangay_profile_id;

    }

    public function index(Request $request)
    {
        $tenant_id = $this->getBarangayId($request);
        return response()->json($this->ticketService->getAllTickets($tenant_id), Response::HTTP_OK);
    }

    public function store(StoreRequest $request)
    {

        $tenant_id = $this->getBarangayId($request);

        $response = $this->ticketService->createTicket($request, $tenant_id);

        return response()->json($response, Response::HTTP_CREATED);
    }

    public function show(Request $request)
    {
        $tenant_id = $this->getBarangayId($request);

        $ticketId = $request->route('id');

        $response = $this->ticketService->showTicket($tenant_id, $ticketId);

        return response()->json($response, Response::HTTP_OK);
    }

    public function addComment(Request $request)
    {

        $tenantId = $this->getBarangayId($request);

        $ticketId = $request->route('id');

        $response = $this->ticketService->addComment($request, $tenantId, $ticketId);

        return response()->json($response, Response::HTTP_CREATED);
    }

}
