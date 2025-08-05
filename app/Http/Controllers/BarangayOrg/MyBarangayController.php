<?php

namespace App\Http\Controllers\BarangayOrg;

use Exception;
use Illuminate\Http\Request;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\BarangayContent;
use App\Models\BarangayTemplate;
use App\Http\Controllers\Controller;
use App\Notifications\BarangayOrgFeedBack;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use App\Notifications\ThankYouForFeedBackNotification;

class MyBarangayController extends Controller
{
    public function index()
    {
        return response()->json([
            'code' => tenant('code'),
            'province' => tenant('province'),
            'city' => tenant()->city,
            'barangay' => tenant()->barangay,
            'barangay_logo' => getDOAsset(tenant('barangay_logo')),
            'city_logo' => getDOAsset(tenant('city_logo')),
            'tagline' => tenant('tagline'),
            'address' => tenant('address'),
            'contact_no' => tenant('contact_no'),
            'total_residents' => tenant()->residents()->count(),
        ]);
    }

    public function getPuroks()
    {
        $puroks = BarangayPurok::all();

        return response()->json($puroks->map(function ($purok) {
            return [
                'id' => $purok->id,
                'name' => $purok->name,
            ];
        }));
    }

    public function getStreets()
    {
        $streets = BarangayStreet::all();

        return response()->json($streets->map(function ($street) {
            return [
                'id' => $street->id,
                'name' => $street->name,
            ];
        }));
    }

    public function officials()
    {
        $officials = tenant()->officials()->get();

        return response()->json($officials->map(function ($official) {
            return [
                'id' => $official->id,
                'photo' => getDOAsset($official->photo),
                'name' => ($official->prefix ? $official->prefix . ' ' : '') . $official->name,
                'position' => $official->position ? $official->position->name : null,
                'term' => "{$official->start_term} - {$official->end_term}",
            ];
        }));
    }

    public function getDocumentTemplates(Request $request)
    {
        $docTemplates = BarangayTemplate::where('constituent_type_id', $request->constituent)->get();

        return response()->json(
            $docTemplates->map(function ($docTemplate) {
                $inputs = $docTemplate->inputs;

                // If it's a string, try to decode JSON
                if (is_string($inputs)) {
                    $decoded = json_decode($inputs, true);
                    $inputs = is_array($decoded) ? $decoded : [];
                }

                return [
                    'id' => $docTemplate->id,
                    'code' => $docTemplate->code,
                    'constituent_type' => [
                        'id' => $docTemplate->constituent_type_id,
                        'name' => $docTemplate->constituentTypes[$docTemplate->constituent_type_id] ?? 'Unknown'
                    ],
                    'name' => $docTemplate->name,
                    'inputs' => $inputs,
                ];
            })
        );
    }

    public function establishments()
    {
        $establishments = tenant()->establishments()->inRandomOrder()->limit(2)->get();

        return response()->json($establishments->map(function ($establishment) {
            return [
                'name' => $establishment->name,
                'contact' => $establishment->contact,
                'address' => $establishment->address,
            ];
        }));
    }

    public function contents()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No contents found'], 404);
        }

        return response()->json(
            $contents->content
        );
    }

    public function chairmanMessage()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No chairman message found'], 404);
        }

        return response()->json($contents->chairman_message);
    }

    public function historyHeritage()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No history found'], 404);
        }

        return response()->json($contents->history_heritage);
    }

    public function quickFacts()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No quick facts found'], 404);
        }

        return response()->json($contents->quick_facts);
    }

    public function noticeBoards()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No notice boards found'], 404);
        }

        return response()->json(collect($contents->notice_boards)->map(function ($board) {
            return [
                'date' => $board['date'],
                'title' => $board['title'],
                'content' => $board['content'],
                'document' => isset($board['document']) ? getDOAsset($board['document']) : null,
            ];
        }));
    }

    public function trivia()
    {
        $contents = BarangayContent::first();

        if (!$contents || empty($contents->trivias)) {
            return response()->json(['message' => 'No trivias found'], 404);
        }

        $randomTrivia = collect($contents->trivias)->random();

        return response()->json($randomTrivia['content']);
    }

    public function touristsSpots()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No tourists spots found'], 404);
        }

        return response()->json(collect($contents->tourists_spots)->map(function ($spot) {
            return [
                'name' => $spot['name'],
                'location' => $spot['location'],
                'description' => $spot['description'],
                'image' => getDOAsset($spot['image']),
            ];
        }));
    }

    public function news()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No news found'], 404);
        }

        return response()->json(collect($contents->news)->map(function ($newItem) {
            return [
                'date' => $newItem['date'],
                'title' => $newItem['title'],
                'content' => $newItem['content'],
                'source' => [
                    'from' => $newItem['source']['from'] ?? null,
                    'link' => $newItem['source']['link'] ?? null,
                ],
                'photo' => getDOAsset($newItem['photo']),
            ];
        }));
    }

    public function socials()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No socials found'], 404);
        }

        return response()->json($contents->socials);
    }

    public function adjacentLocations()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No adjacent locations found'], 404);
        }

        return response()->json($contents->adjacent_locations);
    }

    public function sendFeedback(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'message' => 'required|string|max:1000',
                'barangay' => 'required',
            ]);

            Notification::route('mail', env('MAIL_RECEIVER', 'admin@primex.ventures'))
                ->notify(new BarangayOrgFeedBack($validated));

            Notification::route('mail', $validated['email'])
                ->notify(new ThankYouForFeedBackNotification($validated));

            return response()->json([
                'message' => 'Feedback sent successfully',
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'An error occurred',
                'errors' => $e->getMessage(),
            ], 500);
        }
    }

}
