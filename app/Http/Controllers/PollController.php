<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePollRequest;
use App\Models\Option;
use App\Models\Participant;
use App\Models\Poll;
use App\Services\PollService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class PollController
{
    protected $pollService;

    public function __construct(PollService $pollService)
    {
        $this->pollService = $pollService;
    }

    public function create(CreatePollRequest $request)
    {
        try {

            $pollWithOptons = $this->pollService->createPollWithOption($request->all());
        } catch (Exception $e) {

            Log::error('Error create poll', ['erro' => $e->getMessage()]);
            return response()->json(['message' => 'Error create poll'], 500);
        }

        return response()->json($pollWithOptons, 201);
    }

    public function show($idPoll)
    {
        $poll = Poll::find($idPoll);

        if (!$poll) {
            return response()->json(['message' => 'Error find poll'], 404);
        }

        $options = Option::where('poll_id', $poll->id)->get();

        $participants = Participant::where('poll_id', $idPoll)->get();

        return response()->json([
            'poll' => $poll,
            'options' => $options,
            'participants' => $participants,
        ]);
    }

    public function update(Request $request, $idPoll)
    {
        $validated = $request->validate([
            'is_active' => ['required', 'in:true,false,1,0']
        ]);

        $poll = Poll::find($idPoll);

        if ($poll->is_active == $validated['is_active']) {
            throw new Exception('Poll already open or close');
        }

        $poll->is_active = $validated['is_active'];
        $poll->update();

        return response()->json($poll);
    }
}
