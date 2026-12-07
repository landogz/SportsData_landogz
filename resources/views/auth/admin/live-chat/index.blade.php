@extends('auth.layouts')

@section('content')
@php
  $stats = $stats ?? ['total' => 0, 'pinned' => 0, 'hidden' => 0];
  $initialTab = request()->query('tab', 'general');
  if (!in_array($initialTab, ['general', 'frontend', 'chat', 'embed'], true)) {
      $initialTab = 'general';
  }
@endphp
@include('auth.admin.live-chat.partials.styles')

<div
  class="lc-page"
  id="lc-admin-root"
  data-initial-tab="{{ $initialTab }}"
  data-store-url="{{ route('live-chat.store') }}"
  data-messages-url="{{ route('live-chat.messages') }}"
  data-queue-url="{{ route('live-chat.admin.moderation-queue') }}"
  data-bulk-delete-url="{{ route('live-chat.admin.bulk-delete') }}"
  data-clear-url="{{ route('live-chat.admin.clear') }}"
  data-pin-url-template="{{ url('/live-chat/admin/messages/__ID__/pin') }}"
  data-approve-url-template="{{ url('/live-chat/admin/messages/__ID__/approve') }}"
  data-delete-url-template="{{ url('/live-chat/admin/messages/__ID__') }}"
  data-embed-base="{{ url('/live-chat') }}"
  data-admin-name="{{ auth()->user()->name ?? 'Admin' }}"
  data-flash-success="{{ session('success') }}"
>
  <div class="lc-hero">
    <div class="container-fluid px-3 px-md-4">
      <nav aria-label="breadcrumb">
        <ol class="lc-crumb">
          <li><a href="{{ route('dashboard') }}">Dashboard</a> <span aria-hidden="true">/</span></li>
          <li class="active" aria-current="page">Live Chat Admin</li>
        </ol>
      </nav>
      <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
        <div>
          <h1>Live Chat Admin</h1>
          <p>Moderate the room, tune the frontend, and embed the stream on partner sites.</p>
        </div>
        <span class="lc-status {{ $config->is_live ? 'is-live' : 'is-offline' }}" data-lc-status role="status" aria-atomic="true">
          <span class="lc-status-dot" aria-hidden="true"></span>
          <span data-lc-status-label>{{ $config->is_live ? 'Live' : 'Offline' }}</span>
        </span>
      </div>
      <div class="lc-hero-actions">
        <a href="{{ route('live-chat.show') }}" target="_blank" rel="noopener" class="lc-btn lc-btn-ghost">
          <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Preview chat
        </a>
        <form action="{{ route('live-chat.admin.clear') }}" method="POST" id="lc-clear-form" data-lc-ajax-clear="1" data-lc-confirm="Clear all chat messages? This cannot be undone." data-lc-confirm-title="Clear chat" data-lc-confirm-btn="Clear all" data-lc-danger="1">
          @csrf
          <button type="submit" class="lc-btn lc-btn-danger">
            <i class="bi bi-trash" aria-hidden="true"></i> Clear chat
          </button>
        </form>
        <button type="submit" form="lc-settings-form" class="lc-btn lc-btn-primary" id="lc-save-settings-btn">
          <i class="bi bi-check2" aria-hidden="true"></i> Save settings
        </button>
      </div>
    </div>
  </div>

  <div class="container-fluid px-3 px-md-4 lc-wrap">
    <div class="lc-metrics" aria-label="Chat metrics">
      <div class="lc-metric">
        <div class="lc-metric-icon is-navy" aria-hidden="true"><i class="bi bi-chat-dots"></i></div>
        <div>
          <p class="lc-metric-label">Messages</p>
          <p class="lc-metric-value" data-lc-stat="total">{{ number_format($stats['total']) }}</p>
        </div>
      </div>
      <div class="lc-metric">
        <div class="lc-metric-icon is-amber" aria-hidden="true"><i class="bi bi-pin-angle"></i></div>
        <div>
          <p class="lc-metric-label">Pinned</p>
          <p class="lc-metric-value" data-lc-stat="pinned">{{ number_format($stats['pinned']) }}</p>
        </div>
      </div>
      <div class="lc-metric">
        <div class="lc-metric-icon is-slate" aria-hidden="true"><i class="bi bi-eye-slash"></i></div>
        <div>
          <p class="lc-metric-label">Hidden</p>
          <p class="lc-metric-value" data-lc-stat="hidden">{{ number_format($stats['hidden']) }}</p>
        </div>
      </div>
    </div>

    <div class="lc-toolbar">
      <nav class="lc-subnav mb-0" role="tablist" aria-label="Live Chat sections">
        <button type="button" data-lc-tab="general" role="tab" aria-selected="true" class="is-active">
          <i class="bi bi-sliders" aria-hidden="true"></i> General
        </button>
        <button type="button" data-lc-tab="frontend" role="tab" aria-selected="false">
          <i class="bi bi-layout-sidebar" aria-hidden="true"></i> Frontend
        </button>
        <button type="button" data-lc-tab="chat" role="tab" aria-selected="false">
          <i class="bi bi-chat-square-text" aria-hidden="true"></i> Chat
        </button>
        <button type="button" data-lc-tab="embed" role="tab" aria-selected="false">
          <i class="bi bi-code-slash" aria-hidden="true"></i> Embed
        </button>
      </nav>
      <span class="lc-status {{ $config->is_live ? 'is-live' : 'is-offline' }}" data-lc-status role="status" aria-atomic="true">
        <span class="lc-status-dot" aria-hidden="true"></span>
        <span data-lc-status-label>{{ $config->is_live ? 'Live' : 'Offline' }}</span>
      </span>
    </div>

    <form action="{{ route('live-chat.admin.config') }}" method="POST" id="lc-settings-form">
      @csrf
      <div id="lc-settings-panes">
        <div class="lc-pane" data-lc-pane="general">
          <div class="lc-card">
            <div class="lc-card-head"><p class="lc-card-title">General settings</p></div>
            <div class="lc-card-body">
              <div class="lc-grid lc-grid-3">
                <div class="lc-field">
                  <label for="lc-title">Title</label>
                  <input type="text" id="lc-title" name="title" value="{{ old('title', $config->title) }}" required maxlength="100" placeholder="e.g. SportsData Interactive">
                </div>
                <div class="lc-field">
                  <label for="lc-host-name">Host name</label>
                  <input type="text" id="lc-host-name" name="host_name" value="{{ old('host_name', $config->host_name) }}" required maxlength="100" placeholder="Shown in chat header">
                </div>
                <div class="lc-field">
                  <label for="lc-league">League</label>
                  <select id="lc-league" name="league_id">
                    <option value="">— None —</option>
                    @foreach($leagues as $league)
                      <option value="{{ $league->id }}" {{ (string) old('league_id', $config->league_id) === (string) $league->id ? 'selected' : '' }}>
                        {{ $league->league_name ?? $league->league_abbreviation }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="lc-field mb-0">
                <label for="lc-is-live">Chat status</label>
                <div class="lc-switch">
                  <input type="hidden" name="is_live" value="0">
                  <input type="checkbox" name="is_live" value="1" id="lc-is-live" {{ $config->is_live ? 'checked' : '' }}>
                  <label class="fw-bold mb-0" for="lc-is-live">Accept messages (live)</label>
                  <span class="lc-status {{ $config->is_live ? 'is-live' : 'is-offline' }}" data-lc-status>
                    <span class="lc-status-dot" aria-hidden="true"></span>
                    <span data-lc-status-label>{{ $config->is_live ? 'Live' : 'Offline' }}</span>
                  </span>
                </div>
              </div>
              <div class="mt-3">
                <button type="submit" class="lc-btn lc-btn-primary">Save settings</button>
              </div>
            </div>
          </div>
        </div>

        <div class="lc-pane" data-lc-pane="frontend" hidden>
          <div class="lc-card">
            <div class="lc-card-head"><p class="lc-card-title">Frontend appearance</p></div>
            <div class="lc-card-body">
              <div class="lc-field">
                <label for="lc-left-title">Left side title</label>
                <input type="text" id="lc-left-title" name="left_title" value="{{ old('left_title', $config->left_title) }}" maxlength="200" placeholder="e.g. Today's Magic">
              </div>
              <div class="lc-field">
                <label for="lc-left-description">Left side description</label>
                <textarea id="lc-left-description" name="left_description" rows="5" maxlength="10000" placeholder="Sports commentary shown beside the live chat.">{{ old('left_description', $config->left_description) }}</textarea>
                <div class="lc-char-count" id="lc-char-count"><span id="lc-char-num">{{ strlen($config->left_description ?? '') }}</span> / 10000</div>
              </div>
              <div class="lc-field">
                <label for="lc-youtube-input">YouTube embed</label>
                <input type="text" id="lc-youtube-input" name="youtube_embed" value="{{ old('youtube_embed', $config->youtube_embed) }}" maxlength="500" placeholder="https://www.youtube.com/watch?v=VIDEO_ID or VIDEO_ID">
                <p class="lc-hint">Paste a watch URL or video ID (<code>youtu.be/</code> works too).</p>
                <div class="lc-youtube-preview" id="lc-youtube-preview">
                  <iframe id="lc-youtube-preview-iframe" title="YouTube preview"></iframe>
                </div>
                <button type="button" class="lc-btn lc-btn-solid lc-btn-sm mt-2" id="lc-test-embed-btn">Test embed</button>
              </div>
              <button type="submit" class="lc-btn lc-btn-primary">Save settings</button>
            </div>
          </div>
        </div>
      </div>
    </form>

    <div id="lc-ops-panes" hidden>
      <div class="lc-pane" data-lc-pane="chat" hidden>
        <div class="lc-chat-layout">
          <div class="lc-card mb-0">
            <div class="lc-card-head">
              <p class="lc-card-title"><i class="bi bi-chat-square-text me-1" aria-hidden="true"></i> Live preview</p>
              <span class="lc-status {{ $config->is_live ? 'is-live' : 'is-offline' }}" data-lc-status>
                <span class="lc-status-dot" aria-hidden="true"></span>
                <span data-lc-status-label>{{ $config->is_live ? 'Live' : 'Offline' }}</span>
              </span>
            </div>
            <div class="lc-admin-chat">
              <div class="lc-admin-chat-header">{{ $config->title }} — {{ $config->host_name }}</div>
              <div class="lc-admin-chat-messages" id="lc-admin-messages" aria-live="polite">
                <div class="lc-admin-chat-empty" id="lc-admin-empty">Loading…</div>
              </div>
              @if($config->is_live)
                <div class="lc-admin-chat-input">
                  <label class="lc-sr-only visually-hidden" for="lc-admin-msg-input">Message</label>
                  <input type="text" id="lc-admin-msg-input" placeholder="Type a message…" maxlength="500" autocomplete="off">
                  <button type="button" class="lc-btn lc-btn-ok" id="lc-admin-msg-send">
                    <i class="bi bi-send" aria-hidden="true"></i> Send
                  </button>
                </div>
              @else
                <div class="p-3 text-center small text-muted border-top">Enable “Accept messages” in General to send.</div>
              @endif
            </div>
          </div>

          <div class="lc-card">
            <div class="lc-card-head">
              <p class="lc-card-title">Moderation queue <span class="lc-live-poll" id="lc-queue-live" aria-live="polite">Live</span></p>
              <div class="d-flex flex-wrap align-items-center gap-2">
                <input type="search" class="lc-search" id="lc-msg-search" placeholder="Search messages…" aria-label="Search messages">
                <span class="lc-badge is-hidden" id="lc-queue-count">{{ $messages->total() }} shown</span>
                <form action="{{ route('live-chat.admin.bulk-delete') }}" method="POST" id="lc-bulk-delete-form">
                  @csrf
                  <button type="submit" class="lc-btn lc-btn-danger lc-btn-sm" id="lc-bulk-delete-btn" disabled>
                    <i class="bi bi-trash" aria-hidden="true"></i> Delete selected
                  </button>
                </form>
              </div>
            </div>
            <div class="px-3 pt-3">
              <div class="lc-filters" role="group" aria-label="Message filters">
                <button type="button" data-lc-filter="all" class="is-active">All</button>
                <button type="button" data-lc-filter="visible">Visible</button>
                <button type="button" data-lc-filter="pinned">Pinned</button>
                <button type="button" data-lc-filter="hidden">Hidden</button>
              </div>
            </div>
            <div class="lc-table-wrap">
              <table class="lc-table" id="lc-messages-table">
                <thead>
                  <tr>
                    <th scope="col"><input type="checkbox" class="form-check-input" id="lc-select-all" title="Select all" aria-label="Select all messages"></th>
                    <th scope="col">Time</th>
                    <th scope="col">User</th>
                    <th scope="col">Message</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                  </tr>
                </thead>
                <tbody id="lc-queue-body">
                  <tr>
                    <td colspan="6">
                      <div class="lc-empty">
                        <i class="bi bi-chat" aria-hidden="true"></i>
                        Loading moderation queue…
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="lc-pane" data-lc-pane="embed" hidden>
        <div class="lc-card">
          <div class="lc-card-head">
            <p class="lc-card-title"><i class="bi bi-code-slash me-1" aria-hidden="true"></i> Embed on other sites</p>
          </div>
          <div class="lc-card-body">
            <p class="lc-hint mb-3">Adjust size and theme, then copy the iframe. Partner sites can drop this in anywhere.</p>
            <div class="lc-grid lc-grid-3 mb-3">
              <div class="lc-field mb-0">
                <label for="lc-embed-width">Width</label>
                <input type="number" id="lc-embed-width" value="420" min="260" max="1200">
              </div>
              <div class="lc-field mb-0">
                <label for="lc-embed-height">Height</label>
                <input type="number" id="lc-embed-height" value="500" min="260" max="1200">
              </div>
              <div class="lc-field mb-0">
                <label for="lc-embed-theme">Theme</label>
                <select id="lc-embed-theme">
                  <option value="light" selected>Light</option>
                  <option value="dark">Dark</option>
                </select>
              </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mb-2">
              <button type="button" class="lc-btn lc-btn-primary" id="lc-embed-copy">
                <i class="bi bi-clipboard" aria-hidden="true"></i> Copy code
              </button>
            </div>
            <label class="visually-hidden" for="lc-embed-code">Embed code</label>
            <textarea id="lc-embed-code" class="lc-embed-code" rows="4" readonly></textarea>
            <p class="lc-hint mt-2">Dark theme appends <code>?theme=dark</code> to the iframe URL.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="{{ asset('js/modules/live-chat/admin.js') }}?v=5"></script>
@endpush
