<div class="form-card mt-4">
    <div class="card-head"><i class="bi bi-clock-history me-2"></i>Payment history</div>
    <div class="card-body p-0">
        @include('auth.admin.insidescore.inmate-accounts.partials.payment-history-table', [
            'paymentHistories' => $paymentHistories,
            'paymentMethodChoices' => $paymentMethodChoices,
        ])
    </div>
</div>
