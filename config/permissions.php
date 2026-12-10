<?php

return [
    // false على اللايف حتى لا تُغلق صفحات غير مربوطة بعد الرفع مباشرة
    'deny_unmapped' => env('PERMISSIONS_DENY_UNMAPPED', false),
];
