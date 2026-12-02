<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Payment Window
    |--------------------------------------------------------------------------
    |
    | Number of hours a participant has to upload a payment proof before their
    | registration is automatically cancelled and the quota is released.
    |
    */

    'payment_due_hours' => (int) env('PAYMENT_DUE_HOURS', 24),

];
