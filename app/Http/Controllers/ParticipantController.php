<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParticipantResquet;
use App\Services\ParticipantService;
use Illuminate\Support\Facades\Log;
use Exception;

class ParticipantController
{
    protected $participantService;

    public function __construct(ParticipantService $participantService)
    {
        $this->participantService = $participantService;
    }

    public function __invoke(ParticipantResquet $request, $pollId)
    {
        try {

            $this->participantService->create($request->participants, $pollId);

        } catch (Exception $e) {

            Log::error('Error participants', ['erro' => $e->getMessage()]);
            return response()->json(['message' => 'Erro create participants'], 500);
        }

        return response()->json(['message' => 'create participant with sucess'], 201);
    }
}
