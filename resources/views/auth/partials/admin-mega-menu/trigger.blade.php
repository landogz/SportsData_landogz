{{-- Admin mega menu trigger (header) --}}
@if(!empty($adminMenu['groups']))
<button type="button"
  class="amm-trigger"
  id="ammTrigger"
  aria-expanded="false"
  aria-controls="ammPanel"
  aria-haspopup="dialog"
  title="Search menus (Ctrl/Cmd+K or /)">
  <i class="bi bi-search" aria-hidden="true"></i>
  <span class="amm-trigger-label">Search menus…</span>
  <kbd class="amm-kbd d-none d-md-inline">⌘K</kbd>
</button>
@endif
