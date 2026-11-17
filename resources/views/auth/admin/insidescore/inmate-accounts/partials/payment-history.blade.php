<section class="ia-card" aria-labelledby="ia-sec-history">
  <div class="ia-card-section-head">
    <span class="ia-card-section-icon" aria-hidden="true"><i class="bi bi-clock-history"></i></span>
    <div>
      <h2 class="ia-title" id="ia-sec-history">Payment history</h2>
      <p class="ia-card-section-sub">Automatic ledger of payment field changes</p>
    </div>
  </div>
  @include('auth.admin.insidescore.inmate-accounts.partials.payment-history-table', [
    'paymentHistories' => $paymentHistories,
    'paymentMethodChoices' => $paymentMethodChoices,
  ])
</section>
