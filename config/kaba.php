<?php

return [

    // Rahasia untuk Vercel Cron (header Authorization: Bearer ...)
    'cron_secret' => env('CRON_SECRET'),
    /*
    | Fitur AI: ringkasan feedback pelanggan di dashboard admin.
    | Isi API key di file .env (JANGAN di-commit ke GitHub).
    | AI_PROVIDER = gemini atau openai
    */
    'ai' => [
        'provider' => env('AI_PROVIDER', 'gemini'),
        'gemini_key' => env('GEMINI_API_KEY'),
        'gemini_model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
        'openai_key' => env('OPENAI_API_KEY'),
        'openai_model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    ],
];
