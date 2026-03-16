<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use Illuminate\Support\Facades\DB;

class ResultController
{
    public function __invoke($idPoll)
    {
        $poll = Poll::find($idPoll);

        if (!$poll) {
            return response()->json(['message' => 'Error find poll'], 404);
        }

        if ($poll->is_active) {
            return response()->json(['message' => "The poll is not finished yet. Waiting for votes."], 409);
        }

        $votes = DB::table('vote')
            ->select('option_id', DB::raw('COUNT(*) as count_option'))
            ->groupBy('option_id')
            ->get();

        return response()->json($votes);
    }
}
