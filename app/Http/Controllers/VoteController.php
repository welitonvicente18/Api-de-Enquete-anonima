<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoteResquest;
use App\Services\VoteService;
use Exception;

class VoteController
{
    protected $voteService;

    public function __construct(VoteService $voteService)
    {
        $this->voteService = $voteService;
    }
    /**
     * Handle the incoming request.
     */
    public function __invoke(VoteResquest $request)
    {
        try {

            $this->voteService->voteExecute($request->all());

        } catch (Exception $e) {
            return response()->json(['message', 'Participant not found'], 404);
        }

        return response()->json(['message' => 'vote sucess!']);
    }
}
