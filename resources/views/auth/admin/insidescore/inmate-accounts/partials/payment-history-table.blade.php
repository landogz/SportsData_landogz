<style>
  .ia-history-wrap{overflow:auto;-webkit-overflow-scrolling:touch;max-width:100%}
  .ia-history-table{
    width:100%;margin:0;font-size:.84rem;border-collapse:collapse;
    --ia-ink:#0b2545;--ia-muted:#64748b;--ia-line:#e2e8f0;--ia-soft:#f8fafc;
  }
  .ia-history-table th,
  .ia-history-table td{
    padding:.65rem .75rem;border-bottom:1px solid var(--ia-line);
    vertical-align:middle;white-space:nowrap;color:var(--ia-ink);
  }
  .ia-history-table thead th{
    font-size:.68rem;text-transform:uppercase;letter-spacing:.05em;
    color:var(--ia-muted);font-weight:800;background:var(--ia-soft);
  }
  .ia-history-table tbody tr:last-child td{border-bottom:0}
  .ia-history-table .ia-empty{
    color:var(--ia-muted);text-align:center;padding:1.5rem .75rem;white-space:normal;
  }
  .ia-history-table .text-end{text-align:right}
</style>
<div class="ia-history-wrap">
  <table class="ia-history-table" aria-label="Payment history">
    <thead>
      <tr>
        <th>Recorded</th>
        <th>Payment date</th>
        <th>Method</th>
        <th class="text-end">Amount</th>
        <th>Payee name</th>
        <th>Payee email</th>
        <th>Payee mobile</th>
        <th>Remarks</th>
        <th>By</th>
      </tr>
    </thead>
    <tbody>
      @forelse($paymentHistories as $history)
        <tr>
          <td>{{ $history->created_at?->format('Y-m-d H:i') ?? '—' }}</td>
          <td>{{ $history->payment_date ? $history->payment_date->format('Y-m-d') : '—' }}</td>
          <td>{{ $history->payment_method ? ($paymentMethodChoices[$history->payment_method] ?? $history->payment_method) : '—' }}</td>
          <td class="text-end">{{ $history->payment_amount !== null ? number_format((float) $history->payment_amount, 2) : '—' }}</td>
          <td>{{ $history->payee_name ?? '—' }}</td>
          <td>{{ $history->payee_email ?? '—' }}</td>
          <td>{{ $history->payee_mobile ?? '—' }}</td>
          <td>{{ $history->remarks ? \Illuminate\Support\Str::limit($history->remarks, 80) : '—' }}</td>
          <td>{{ $history->user?->name ?? $history->user?->email ?? '—' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="9" class="ia-empty">No payment history yet. Changes to payment fields are recorded automatically.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
