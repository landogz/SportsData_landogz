{{--
  Shared Add / Edit ledger fields.
  @var string $idPrefix  e.g. tmoAdd | tmoEdit
  @var bool   $sportPlaceholder  show empty "Select sport" (Add only)
--}}
@php
  $idPrefix = $idPrefix ?? 'tmoAdd';
  $sportPlaceholder = $sportPlaceholder ?? false;
@endphp

<div class="tmo-form">
  <section class="tmo-form-section" aria-labelledby="{{ $idPrefix }}MetaLabel">
    <h6 class="tmo-form-section-title" id="{{ $idPrefix }}MetaLabel">Report</h6>
    <div class="tmo-form-meta">
      <div class="tmo-field">
        <label class="tmo-field-label" for="{{ $idPrefix }}Date">Date</label>
        <input type="date" class="form-control" id="{{ $idPrefix }}Date" required>
      </div>
      <div class="tmo-field">
        <label class="tmo-field-label" for="{{ $idPrefix }}Sport">Sport</label>
        <select class="form-select" id="{{ $idPrefix }}Sport" required>
          @if($sportPlaceholder)
            <option value="">Select sport</option>
          @endif
          @foreach($sports as $sport)
            <option value="{{ $sport }}">{{ $sport }}</option>
          @endforeach
        </select>
      </div>
      <div class="tmo-field">
        <label class="tmo-field-label" for="{{ $idPrefix }}Type">Type</label>
        <select class="form-select" id="{{ $idPrefix }}Type" required>
          @foreach($types as $type)
            <option value="{{ $type }}" @selected($sportPlaceholder && $type === 'ATS')>{{ $type }}</option>
          @endforeach
        </select>
      </div>
    </div>
  </section>

  <section class="tmo-form-section" aria-labelledby="{{ $idPrefix }}ResultLabel">
    <h6 class="tmo-form-section-title" id="{{ $idPrefix }}ResultLabel">Result</h6>
    <div class="tmo-form-result">
      <div class="tmo-field">
        <label class="tmo-field-label" for="{{ $idPrefix }}Win">Win</label>
        <input type="number" class="form-control tmo-input-num" id="{{ $idPrefix }}Win" min="0" step="1" inputmode="numeric" required>
      </div>
      <div class="tmo-field">
        <label class="tmo-field-label" for="{{ $idPrefix }}Loss">Loss</label>
        <input type="number" class="form-control tmo-input-num" id="{{ $idPrefix }}Loss" min="0" step="1" inputmode="numeric" required>
      </div>
      <div class="tmo-field">
        <label class="tmo-field-label" for="{{ $idPrefix }}Profit">Profit</label>
        <input type="number" class="form-control tmo-input-num" id="{{ $idPrefix }}Profit" step="1" inputmode="numeric" required>
      </div>
    </div>
  </section>
</div>
