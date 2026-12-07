@php
  $insidescore = $insidescore ?? [];
@endphp
@if(count($insidescore))
  <div class="mb-3">
    <p class="mc-card-title" style="margin-bottom:.85rem;">InsideScore · Inmate packages</p>
    <div class="mc-grid mc-grid-3">
      @foreach($insidescore as $isc)
        @php
          $canRenew = !empty($isc['can_renew']);
          $pkgExpired = !empty($isc['package_expired']);
          $title = $isc['inmate_name'] ?: 'InsideScore';
          $plan = $isc['plan_label'] ?: 'Package';
          $accent = $pkgExpired ? '#c2410c' : '#0369a1';
          $icon = $pkgExpired ? 'bi-exclamation-circle' : 'bi-person-badge';
        @endphp
        <article class="mc-plan {{ $canRenew ? 'is-featured' : '' }}">
          @if($canRenew)
            <span class="mc-badge is-hot">Ready to renew</span>
          @elseif($pkgExpired)
            <span class="mc-badge is-expired">Expired</span>
          @else
            <span class="mc-badge is-active">{{ $isc['status_label'] ?? 'Active' }}</span>
          @endif
          <div style="font-size:1.6rem;color:{{ $accent }};"><i class="bi {{ $icon }}" aria-hidden="true"></i></div>
          <h2 style="margin:0;font-size:1.15rem;font-weight:800;color:#0b2545;">{{ $title }}</h2>
          <p style="margin:0;color:#64748b;">
            {{ $plan }}@if(!empty($isc['inmate_masked'])) · ID {{ $isc['inmate_masked'] }}@endif
          </p>
          @if(isset($isc['amount']))
            <p class="mc-plan-price">
              ${{ number_format((float) $isc['amount'], 0) }}
              <span>/ last payment</span>
            </p>
          @endif
          <ul>
            @if(!empty($isc['has_package']) && !empty($isc['package_ends_label']))
              <li>
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                <span>Package {{ $pkgExpired ? 'expired' : 'ends' }} {{ $isc['package_ends_label'] }}</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                <span>
                  @if($canRenew)
                    Renew available now
                  @else
                    Renew after {{ $isc['renew_after_label'] ?? $isc['package_ends_label'] }}
                  @endif
                </span>
              </li>
            @endif
            @if(!empty($isc['membership_ends_label']))
              <li>
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                <span>Member/VIP rate through {{ $isc['membership_ends_label'] }}</span>
              </li>
            @endif
            <li>
              <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
              <span>No auto-charge</span>
            </li>
          </ul>
          @if($canRenew)
            <a href="{{ $isc['renew_url'] }}" class="mc-btn mc-btn-primary mc-btn-block mt-auto" style="text-decoration:none;">
              Renew package
            </a>
          @elseif(!empty($isc['has_package']))
            <button type="button" class="mc-btn mc-btn-ghost mc-btn-block mt-auto" disabled aria-disabled="true">
              Renew after {{ $isc['renew_after_label'] ?? 'expiry' }}
            </button>
          @else
            <a href="{{ route('insidescore.checkout') }}" class="mc-btn mc-btn-primary mc-btn-block mt-auto" style="text-decoration:none;">
              Add package
            </a>
          @endif
        </article>
      @endforeach
    </div>
  </div>
@endif
