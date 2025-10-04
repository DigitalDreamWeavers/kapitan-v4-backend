<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\HttpException;

class TicketService
{

    protected $secretKey;

    protected $apiKey;

    protected $tickets = 'tickets';

    protected $url;

    public function __construct()
    {
        $this->secretKey = env('X_SECRET_KEY');
        $this->apiKey = env('X_API_KEY');
        $this->url = env('APP_PULITIKA_URL');
    }

    public function getAllTickets($tenant_id)
    {
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'x-api-secret' => $this->secretKey,
            'Accept' => 'application/json'
        ])->get("{$this->url}/{$tenant_id}/{$this->tickets}");

        if ($response->failed()) {
            $status = $response->status();
            $message = $response->json('message') ?? $response->body();

            throw new HttpException($status, $message);
        }

        return $response->json();
    }

    public function createTicket($data, $tenant_id)
    {
        try {

            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'x-api-secret' => $this->secretKey,
                'Accept' => 'application/json'
            ]);

            $created = $response->post(
                "{$this->url}/{$tenant_id}/{$this->tickets}",
                $data->toArray()
            );

            if ($created->failed()) {
                throw new HttpException($created->status(), $created->body());
            }

            return $created->json();

        } catch (\Exception $e) {
            throw new HttpException(500, $e->getMessage(), $e);
        }
    }

    public function addComment($comment, $tenant_id, $id)
    {
        try {

            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'x-api-secret' => $this->secretKey,
                'Accept' => 'application/json'
            ]);

            $addedComment = $response->post(
                "{$this->url}/{$tenant_id}/{$this->tickets}/{$id}/comments",
                $comment->toArray()
            );

            if ($addedComment->failed()) {
                throw new HttpException($addedComment->status(), $addedComment->body());
            }

            return $addedComment->json();

        } catch (\Exception $e) {
            throw new HttpException(500, $e->getMessage(), $e);
        }
    }

    public function showTicket($tenant_id, $id)
    {
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'x-api-secret' => $this->secretKey,
            'Accept' => 'application/json'
        ])->get("{$this->url}/{$tenant_id}/{$this->tickets}/{$id}");

        if ($response->failed()) {
            $status = $response->status();
            $message = $response->json('message') ?? $response->body();

            throw new HttpException($status, $message);
        }

        return $response->json();
    }

}