<?php

return [
    'declaration_urgent_after_days' => (int) env('TRIAGE_DECLARATION_URGENT_AFTER_DAYS', 3),
    'demande_urgent_after_days' => (int) env('TRIAGE_DEMANDE_URGENT_AFTER_DAYS', 15),
];
