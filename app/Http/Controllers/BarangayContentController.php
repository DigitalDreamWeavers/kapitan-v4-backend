<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangayContent\UpdateRequest;
use DB;
use Exception;
use Illuminate\Http\Request;
use App\Models\BarangayContent;
use Illuminate\Validation\ValidationException;
use App\Http\Repositories\Base\BarangayContentRepository;

class BarangayContentController extends Controller
{
    private $barangayContentRepository;

    public function __construct()
    {
        $this->barangayContentRepository = new BarangayContentRepository();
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

        return response()->json($contents->notice_boards);
    }

    public function trivias()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No notice boards found'], 404);
        }

        return response()->json($contents->trivias);
    }

    public function touristsSpots()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No tourists spots found'], 404);
        }

        return response()->json($contents->tourists_spots);
    }

    public function news()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No news found'], 404);
        }

        return response()->json($contents->news);
    }


    public function update(UpdateRequest $request)
    {
        DB::beginTransaction();

        try {
            $request->validated();

            $response = $this->barangayContentRepository->update($request);

            DB::commit();

            return $response;
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
