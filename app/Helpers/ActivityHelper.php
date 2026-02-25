<?php

use App\Models\ActivityLog;

if (!function_exists('activity_log')) {

    function activity_log($description)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'description' => $description
        ]);
    }

}
