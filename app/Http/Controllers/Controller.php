<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    // Gives every controller the $this->authorize() method,
    // which checks a Policy (e.g. ReviewPolicy) before an action.
    use AuthorizesRequests;
}
