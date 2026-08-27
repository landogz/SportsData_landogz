<div class="tmc-grade-card">
  <div class="tmc-grade-badge {{ $row['dove'] ?? ($row['grade_tone'] ?? 'watch') }}">
    <span class="tmc-letter">{{ strtoupper(substr((string) ($row['dove'] ?? $row['grade'] ?? 'D'), 0, 1)) }}</span>
    <span class="tmc-glabel">{{ $row['dove'] ?? $row['grade_label'] ?? 'Watch' }}</span>
  </div>
  <div class="tmc-grade-main">
    <div class="tmc-grade-team">{{ $row['team'] ?? '' }}</div>
    <div class="tmc-grade-meta">
      Rot {{ $row['rot'] ?? '—' }} · {{ $row['tc'] ?? '—' }}
      @if(!empty($row['streak']) && $row['streak'] !== '—') · {{ $row['streak'] }} @endif
      @if(!empty($row['role'])) · {{ $row['role'] }} @endif
    </div>
    <div class="tmc-line-seq">
      <span><em>Line</em>{{ $row['current_line'] ?? $row['line'] ?? '—' }}</span>
      <span><em>Avg</em>{{ $row['avg_line'] ?? '—' }}</span>
      <span><em>LD</em>{{ $row['avg_ld'] ?? '—' }}</span>
      <span><em>Gap</em>{{ $row['gap_vs_line'] ?? '—' }}</span>
    </div>
  </div>
  <div class="tmc-grade-side">
    <div class="tmc-grade-line">{{ $row['current_line'] ?? $row['line'] ?? '—' }}</div>
    <div class="tmc-grade-pct">{{ $row['pct'] ?? '—' }}</div>
  </div>
</div>
