<?php

namespace App\Services;

use App\Models\Option;
use App\Models\Token;
use App\Models\Vote;
use Illuminate\Support\Str;

class VoteService
{
    protected $tokenService;
    protected $options;
    public function __construct(TokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }
    public function voteExecute(array $participantRequest)
    {
        $token = $this->tokenService->findToken($participantRequest['token']);

        if (!$token) {
            throw new \Exception('Token invalid');
        }

        if ($token->was_used) {
            throw new \Exception('Token already used');
        }

        $option = Option::where('id', $participantRequest['option'])
            ->where('poll_id', $token['poll_id'])
            ->first();

        if (!$option) {
            throw new \Exception('Option invalid');
        }

        $tokenSalve = [
            'poll_id' => $token->poll_id,
            'option_id' => $participantRequest['option'],
            'date' => now(),
        ];

        // Register vote
        Vote::create($tokenSalve);

        // update token
        $token->was_used = 1;
        $token->save();
    }
}
