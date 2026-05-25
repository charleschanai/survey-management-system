<?php

namespace App\Policies;

use App\Models\Survey;
use App\Models\User;

class SurveyPolicy
{
    public function update(User $user, Survey $survey)
    {
        return $user->id === $survey->surveyer_id;
    }
}