<?php

namespace App\Http\Controllers;

use App\Models\BarangayContent;
use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BarangayContentController extends Controller
{
    public function index()
    {
        $content = BarangayContent::first();

        if (!$content) {
            return response()->json([
                'message' => 'No content found',
            ], 404);
        }

        return response()->json([
            'content' => $content->toArray(),
        ]);
    }

    public function update(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'contents' => 'required|string',
            ]);

            $barangayProfileId = tenant('id'); // assuming you use this for multi-tenancy

            // You probably want to update or create by tenant and section
            $barangayContent = BarangayContent::updateOrCreate(
                [
                    'barangay_profile_id' => $barangayProfileId,
                ],
                [
                    'content' => $request->contents,
                ]
            );

            DB::commit();

            return response()->json(['message' => 'Content updated successfully.', 'content' => $barangayContent]);
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
