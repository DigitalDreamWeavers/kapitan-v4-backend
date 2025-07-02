<?php

namespace App\Http\Middleware;

use App\Http\Repositories\Base\FolderRepository;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDriveRootsExist
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    private $folderRepository;

    public function __construct()
    {
        $this->folderRepository = new FolderRepository;
    }
    public function handle(Request $request, Closure $next): Response
    {
        $this->folderRepository->checkIfUserHasFolderIfNoneCreate();
        return $next($request);
    }
}
