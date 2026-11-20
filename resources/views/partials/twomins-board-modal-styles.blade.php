{{-- Shared modern modal chrome for CFB / CBB / NBA 2 Mins board admins --}}
<style>
  .tmm-modal .modal-content {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 24px 64px rgba(15, 23, 42, 0.18);
  }

  .tmm-modal .modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #e8edf3;
    background: #fff;
  }

  .tmm-modal .modal-title {
    margin: 0;
    margin-right: auto;
    font-size: 1.05rem;
    font-weight: 700;
    letter-spacing: -0.01em;
    color: #0f172a;
  }

  .tmm-modal .modal-header .btn-close {
    margin: 0 0 0 auto;
    padding: 0.5rem;
    min-width: 44px;
    min-height: 44px;
    background-size: 0.75rem;
    opacity: 0.55;
    flex-shrink: 0;
  }

  .tmm-modal .modal-header .btn-close:hover {
    opacity: 0.9;
  }

  .tmm-modal .modal-body.tmm-modal__body {
    padding: 1rem 1.25rem 1.25rem;
    background: #f7f9fc;
    max-height: min(70vh, 640px);
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
  }

  .tmm-modal .tmm-modal__section {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    padding: 0.9rem 1rem 1rem;
    margin-bottom: 0.85rem;
  }

  .tmm-modal .tmm-modal__section:last-child {
    margin-bottom: 0;
  }

  .tmm-modal .tmm-modal__section-title {
    margin: 0 0 0.75rem;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #64748b;
  }

  .tmm-modal .tmm-modal__grid {
    display: grid;
    gap: 0.75rem 0.85rem;
  }

  .tmm-modal .tmm-modal__grid--2 {
    grid-template-columns: 1fr;
  }

  .tmm-modal .tmm-modal__grid--3 {
    grid-template-columns: 1fr;
  }

  .tmm-modal .tmm-modal__grid--4 {
    grid-template-columns: 1fr 1fr;
  }

  .tmm-modal .tmm-modal__grid--5 {
    grid-template-columns: 1fr 1fr;
  }

  @media (min-width: 576px) {
    .tmm-modal .tmm-modal__grid--2 {
      grid-template-columns: 1fr 1fr;
    }
    .tmm-modal .tmm-modal__grid--3 {
      grid-template-columns: 1fr 1fr 1fr;
    }
  }

  @media (min-width: 768px) {
    .tmm-modal .tmm-modal__grid--4 {
      grid-template-columns: repeat(4, minmax(0, 1fr));
    }
    .tmm-modal .tmm-modal__grid--5 {
      grid-template-columns: repeat(5, minmax(0, 1fr));
    }
  }

  .tmm-modal .tmm-modal__field {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    min-width: 0;
  }

  .tmm-modal .tmm-modal__field label,
  .tmm-modal .tmm-modal__field .tmm-modal__label {
    margin: 0;
    font-size: 0.75rem;
    font-weight: 600;
    color: #334155;
    line-height: 1.2;
  }

  .tmm-modal .tmm-modal__field .form-control,
  .tmm-modal .tmm-modal__field .form-select,
  .tmm-modal .tmm-modal__field select.form-control {
    width: 100%;
    min-height: 42px;
    border-radius: 10px;
    border: 1px solid #d7dee8;
    background: #fff;
    padding: 0.5rem 0.75rem;
    font-size: 0.9rem;
    color: #0f172a;
    box-shadow: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .tmm-modal .tmm-modal__field .form-control:focus,
  .tmm-modal .tmm-modal__field .form-select:focus,
  .tmm-modal .tmm-modal__field select.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.18);
    outline: none;
  }

  .tmm-modal .tmm-modal__field .select2-container {
    width: 100% !important;
  }

  .tmm-modal .tmm-modal__field .select2-container .select2-selection--single {
    min-height: 42px;
    border-radius: 10px;
    border: 1px solid #d7dee8;
    padding: 0.35rem 0.5rem;
    display: flex;
    align-items: center;
  }

  .tmm-modal .tmm-modal__field .select2-container--default .select2-selection--single .select2-selection__rendered {
    padding-left: 0.25rem;
    line-height: 1.4;
    color: #0f172a;
  }

  .tmm-modal .tmm-modal__field .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px;
  }

  .tmm-modal .modal-footer {
    gap: 0.5rem;
    padding: 0.85rem 1.25rem;
    border-top: 1px solid #e8edf3;
    background: #fff;
  }

  .tmm-modal .modal-footer .btn {
    min-height: 44px;
    border-radius: 10px;
    padding: 0.55rem 1.1rem;
    font-weight: 600;
  }

  .tmm-modal .modal-footer .btn-secondary {
    background: #eef2f7;
    border: 1px solid #d7dee8;
    color: #334155;
  }

  .tmm-modal .modal-footer .btn-secondary:hover {
    background: #e2e8f0;
    color: #0f172a;
  }

  .tmm-modal .loadings {
    text-align: center;
    min-height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f7f9fc;
  }

  /* Legacy Bootstrap rows inside upgraded shells (e.g. NBA 2 Mins) */
  .tmm-modal .tmm-modal__body > .row,
  .tmm-modal .tmm-modal__body > .my-2,
  .tmm-modal .tmm-modal__body > .form-group {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    padding: 0.9rem 1rem 1rem;
    margin-bottom: 0.85rem !important;
    margin-left: 0;
    margin-right: 0;
  }

  .tmm-modal .tmm-modal__body > .row > [class*="col-"] {
    margin-bottom: 0.65rem;
  }

  .tmm-modal .tmm-modal__body label {
    display: block;
    margin-bottom: 0.35rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #334155;
  }

  .tmm-modal .tmm-modal__body .form-control,
  .tmm-modal .tmm-modal__body select.form-control {
    min-height: 42px;
    border-radius: 10px;
    border: 1px solid #d7dee8;
  }

  @media (max-width: 575.98px) {
    .tmm-modal .modal-dialog {
      margin: 0.5rem;
    }

    .tmm-modal .modal-body.tmm-modal__body {
      padding: 0.85rem;
      max-height: min(72vh, 560px);
    }

    .tmm-modal .tmm-modal__section {
      padding: 0.8rem;
    }
  }
</style>
