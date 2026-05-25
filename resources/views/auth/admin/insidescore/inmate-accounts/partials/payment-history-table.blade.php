<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover align-middle mb-0">
        <thead class="table-light">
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
                    <td class="text-nowrap">{{ $history->created_at?->format('Y-m-d H:i') ?? '—' }}</td>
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
                    <td colspan="9" class="text-center text-muted py-4">No payment history yet. Changes to payment fields are recorded automatically.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
