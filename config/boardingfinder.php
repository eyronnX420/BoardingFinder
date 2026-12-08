<?php

return [
    /*
     | When true, new accounts must click the link sent to their email before they can apply,
     | message, or manage listings. Needs a real mail driver (MAIL_MAILER) in .env.
     | When false (default for local/demo use), new accounts are marked verified automatically.
     */
    'require_email_verification' => (bool) env('REQUIRE_EMAIL_VERIFICATION', false),
];
