<?php

namespace App\Services;

use App\Models\Participant;
use Illuminate\Support\Facades\Log;

class ParticipantService
{
    public function create($participantsRequest, int $pollId)
    {
        $participants = [];
        foreach ($participantsRequest as $key => $participant) {

            $participantsCreate = [
                'name' => $participant['name'],
                'email' => $participant['email'],
                'fone' => $participant['fone'],
                'poll_id' => $pollId,
            ];

            $participants[] = Participant::create($participantsCreate);
        }

        $tokenService = new TokenService();
        $participantsSendEmail = $tokenService->createTokens($participants);

        if (is_array($participantsSendEmail)) {
            $this->sendEmail($participantsSendEmail);
        }

        return;
    }


    public function sendEmail(array $participantsInsert)
    {
        foreach ($participantsInsert as $key => $partipant) {
            Log::info("Send mail: " . $partipant['name'] . " | Token: " . $partipant['token']);
        }
    }

}
