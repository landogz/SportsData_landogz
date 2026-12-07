@extends('layouts.default')

@section('seo_title', ($config->title ?: 'Live Chat') . ' · SportsData')

@section('content')
@php
  $theme = request()->query('theme') === 'dark' ? 'dark' : 'light';
  $leftTitle = trim((string) ($config->left_title ?: ''));
  $leftDesc = trim((string) ($config->left_description ?: ''));
@endphp
@include('live-chat.partials.styles')

<section
  class="lc-public {{ $theme === 'dark' ? 'is-theme-dark' : '' }}"
  id="lc-public-root"
  data-messages-url="{{ route('live-chat.messages') }}"
  data-store-url="{{ route('live-chat.store') }}"
  data-is-live="{{ $config->is_live ? '1' : '0' }}"
  data-host-name="{{ $config->host_name }}"
  data-auth-name="{{ auth()->check() ? (auth()->user()->name ?? auth()->user()->email ?? 'User') : '' }}"
  data-auth-id="{{ auth()->id() ?? '' }}"
>
  <div class="lc-shell">
    <div class="lc-topbar">
      <div>
        <h1>{{ $config->title ?: 'SportsData Live Chat' }}</h1>
        <p class="lc-topbar-sub">Host · {{ $config->host_name }}@if($config->league) · {{ $config->league->league_name ?? $config->league->league_abbreviation }}@endif</p>
      </div>
      <span class="lc-status {{ $config->is_live ? 'is-live' : 'is-offline' }}" id="lc-status" role="status" aria-atomic="true">
        <span class="lc-status-dot" aria-hidden="true"></span>
        <span id="lc-status-label">{{ $config->is_live ? 'Live' : 'Offline' }}</span>
      </span>
    </div>

    <div class="lc-layout">
      <aside class="lc-stage">
        <h2 class="lc-stage-title">{{ $leftTitle !== '' ? $leftTitle : "Today's Magic" }}</h2>
        @if($leftDesc !== '')
          <div class="lc-stage-desc">{{ $leftDesc }}</div>
        @else
          <div class="lc-stage-desc">Drop into the room for live notes, questions, and host callouts. Chat opens when the board is live.</div>
        @endif
        @if($config->youtube_embed_url)
          <div class="lc-video">
            <div class="lc-video-frame">
              <iframe
                src="{{ $config->youtube_embed_url }}?autoplay=1&mute=0&rel=0&modestbranding=1&iv_load_policy=3&controls=1"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen
                title="Live stream"
              ></iframe>
            </div>
          </div>
        @endif
      </aside>

      <div class="lc-chat-col">
        <div class="lc-chat">
          <div class="lc-chat-head">
            @if($config->league && $config->league->logo_one)
              <img src="{{ asset($config->league->logo_one) }}" alt="" class="lc-league-logo" width="36" height="36">
            @endif
            <div>
              <h2 class="lc-chat-title">{{ $config->title }}</h2>
              <p class="lc-chat-host">Host · {{ $config->host_name }}</p>
            </div>
          </div>

          <div class="lc-chat-meta">
            <span id="lc-date-time">{{ now()->format('m/d/y') }} · {{ now()->format('g:i A') }}</span>
            <span id="lc-room-note">{{ $config->is_live ? 'Room open' : 'Room closed' }}</span>
          </div>

          <div class="lc-chat-hint-bar">Ask a question or drop a comment to get the chat going.</div>

          <div class="lc-pinned-slot" id="lc-pinned" hidden aria-live="polite"></div>

          <div class="lc-messages" id="lc-messages" aria-live="polite">
            <div class="lc-empty" id="lc-empty">Loading…</div>
          </div>

          <button type="button" class="lc-scroll-new" id="lc-scroll-bottom" hidden>↓ New messages</button>

          @if($config->is_live)
            <div class="lc-composer">
              <form id="lc-form" action="{{ route('live-chat.store') }}" method="POST" class="lc-form" novalidate>
                @csrf
                @auth
                  <input type="hidden" name="user_name" id="lc-user-name" value="{{ auth()->user()->name ?? auth()->user()->email ?? 'User' }}">
                @else
                  <div class="lc-name-row">
                    <div class="lc-field-grow">
                      <label class="lc-field-label" for="lc-user-name">Your name</label>
                      <input type="text" name="user_name" id="lc-user-name" class="lc-name-input" placeholder="Your name" maxlength="100" autocomplete="nickname">
                    </div>
                  </div>
                @endauth
                <div class="lc-message-wrap">
                  <label class="lc-field-label" for="lc-message">Message</label>
                  <div class="lc-input-row">
                    <input
                      type="text"
                      name="message"
                      id="lc-message"
                      class="lc-message-input"
                      placeholder="Type a message…"
                      maxlength="500"
                      autocomplete="off"
                      aria-describedby="lc-message-hint lc-message-count"
                    >
                    <button type="button" class="lc-icon-btn" id="lc-emoji-btn" aria-label="Insert emoji" aria-expanded="false" aria-controls="lc-emoji-picker" title="Insert emoji">☺</button>
                    <button type="submit" class="lc-send-btn" id="lc-send" aria-label="Send message">
                      <i class="fas fa-paper-plane" aria-hidden="true"></i>
                    </button>
                  </div>
                  <div id="lc-emoji-picker" class="lc-emoji-picker" role="listbox" aria-label="Emoji picker" hidden>
                    <div class="lc-emoji-grid"></div>
                  </div>
                  <div class="lc-composer-meta">
                    <span id="lc-message-hint" class="lc-field-error" role="alert" hidden></span>
                    <span id="lc-message-count" class="lc-count">0/500</span>
                  </div>
                </div>
              </form>
            </div>
          @else
            <div class="lc-composer-closed" role="status">Chat is currently closed. Check back when the room goes live.</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('pagescript')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/modules/live-chat/show.js') }}?v=4"></script>
@endsection
