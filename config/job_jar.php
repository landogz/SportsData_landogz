<?php

return [
    'ai_enabled' => env('JOB_JAR_AI_ENABLED', true),
    'anthropic_api_key' => env('ANTHROPIC_API_KEY'),
    'anthropic_model' => env('ANTHROPIC_MODEL', 'claude-sonnet-4-20250514'),
    'anthropic_api_url' => env('ANTHROPIC_API_URL', 'https://api.anthropic.com/v1/messages'),
    'anthropic_version' => env('ANTHROPIC_VERSION', '2023-06-01'),
    'mlb_daily_through' => '2026-09-30',

    /*
    | Phase 2 — Cursor Cloud Agents on Active plans
    | Key: Cursor Dashboard → Integrations / API Keys (CURSOR_API_KEY).
    | Repo must be a GitHub URL Cursor can clone (GitLab origins need a GitHub mirror).
    */
    'cursor_enabled' => env('JOB_JAR_CURSOR_ENABLED', true),
    'cursor_api_key' => env('CURSOR_API_KEY'),
    'cursor_api_url' => env('CURSOR_API_URL', 'https://api.cursor.com/v1'),
    'cursor_repo_url' => env('JOB_JAR_CURSOR_REPO_URL'),
    'cursor_starting_ref' => env('JOB_JAR_CURSOR_STARTING_REF', 'main'),
    'cursor_model' => env('JOB_JAR_CURSOR_MODEL'), // omit = Cursor default
    'cursor_auto_create_pr' => env('JOB_JAR_CURSOR_AUTO_PR', true),
    'cursor_skip_reviewer_request' => env('JOB_JAR_CURSOR_SKIP_REVIEWER', true),

    /*
    | Phase 2 — $Money outcome ledger tags
    */
    'money_tags' => ['friction', 'visitor', 'revenue', 'retention', 'ops'],
    'money_results' => ['pending', 'win', 'lose', 'unknown'],

    /*
    | Phase 2 — multi-tenant SaaS pilots (soft scaffold)
    | Filter board by ?tenant=slug when pilots_enabled.
    */
    'pilots_enabled' => env('JOB_JAR_PILOTS_ENABLED', false),
    'default_tenant' => env('JOB_JAR_DEFAULT_TENANT', 'sportsdata'),
];
