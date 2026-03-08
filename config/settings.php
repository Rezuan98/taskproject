<?php 

return [

    /*
    |--------------------------------------------------------------------------
    | User Inactivity Days
    |--------------------------------------------------------------------------
    |
    | This value determines the number of days of inactivity after which a user
    | should receive a reminder email. You can adjust this value as needed.
    |
    */

    'inactivity_days' => env('USER_INACTIVITY_DAYS', 7),

];