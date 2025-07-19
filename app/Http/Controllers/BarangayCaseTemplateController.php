<?php

namespace App\Http\Controllers;

use App\Http\Repositories\Base\BarangayCaseTemplateRepository;
use App\Http\Requests\BarangayCaseTemplate\StoreRequest;
use App\Http\Resources\BarangayCaseTemplate\ListResource;
use App\Models\BarangayCaseTemplate;
use DB;
use Illuminate\Http\Request;

class BarangayCaseTemplateController extends Controller
{
    private $barangayCaseTemplateRepository;

    public function __construct()
    {
        $this->barangayCaseTemplateRepository = new BarangayCaseTemplateRepository();
    }

    public function index(Request $request)
    {
        $templates = BarangayCaseTemplate::query();

        $templates->when(
            $request->filled('search'),
            function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
        );

        return ListResource::collection($templates->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayCaseTemplateRepository->store($request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while creating the template.'], 500);
        }
    }
}
