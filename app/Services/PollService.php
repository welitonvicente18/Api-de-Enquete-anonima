<?php

namespace App\Services;

use App\Models\Poll;
use App\Models\Option;
use Exception;

class PollService
{
    public function createPollWithOption($pollRequest)
    {
        $pollSalve = Poll::create($pollRequest);

        // Create options the poll
        if ($pollSalve) {

            $options = json_decode($pollRequest['options'], true);
            $newOptions = [];
            foreach ($options as $option) {
                $newOptions[] = [
                    'poll_id' => $pollSalve->id,
                    'option' => $option,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            Option::insert($newOptions);
        }

        return $pollSalve;
    }
}
