<?php

return [
    'alert_emails' => array_filter(array_map('trim', explode(',', env('STATUS_ALERT_EMAILS', '')))),
];
