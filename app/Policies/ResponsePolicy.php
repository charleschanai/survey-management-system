<?php

namespace App\Policies;

use App\Models\Response;
use App\Models\User;

class ResponsePolicy
{
    public function view(User $user, Response $response)
    {
        return $user->id === $response->user_id;
    }

    public function viewAsSurveyer(User $user, Response $response)
    {
        return $user->id === $response->survey->surveyer_id;
    }
}