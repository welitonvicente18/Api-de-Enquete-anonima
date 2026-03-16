<?php

namespace App\Services;

use App\Models\Participant;
use App\Models\Token;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TokenService
{
    public function createTokens(array $participants)
    {
        $participantsInsert = [];
        foreach ($participants as $participant) {

            $createToken = hash('sha256', Str::random(length: 40));

            $participantsInsert[] = [
                'token' => $createToken,
                'poll_id' => $participant['poll_id'],
                'participant_id' => $participant['id'],
                'was_used' => false,
                'date' => now(),
            ];

            $participantsSendEmail[] = [
                'token' => $createToken,
                'name' => $participant['name'],
                'email' => $participant['email'],
            ];
        }

        $registerToken = Token::insert($participantsInsert);

        if ($registerToken) {
            return $participantsSendEmail;
        }

        return false;
    }

    public function findToken(string $token)
    {
        return Token::where('token', $token)->first();
    }

}
