<!-- Frame 6: Customer Welcome Modal (Instant solid overlay matching Frame 6) -->
<div class="modal" id="customerWelcomeModal" tabindex="-1" aria-labelledby="customerWelcomeLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered modal-welcome-dialog">
    <div class="modal-content modal-welcome-content">
      
      <!-- Espresso Header -->
      <div class="modal-welcome-header">
        <div class="title-greeting">Hi, welcome to D8</div>
        <div class="title-brand">DNEIGHTT</div>
        <div class="title-table" id="modalTableDisplay"><?= htmlspecialchars($table ?? 'LT1 OUTDOOR/003') ?></div>
      </div>

      <!-- White Body -->
      <div class="modal-welcome-body">
        <form id="customerWelcomeForm" action="<?= \App\Helpers\Url::to('/customer/save') ?>" method="POST">
          <input type="hidden" name="table" id="modalTableInput" value="<?= htmlspecialchars($table ?? 'LT1 OUTDOOR/003') ?>">
          
          <div class="mb-3">
            <label class="d8-form-label" for="customerNameInput">Customer Name:</label>
            <input type="text" class="d8-input-box" id="customerNameInput" name="customer_name" required value="<?= htmlspecialchars($customerName ?? ($previousName ?? 'AFGAN')) ?>" placeholder="ENTER YOUR NAME" autocomplete="off">
          </div>

          <div class="mb-4">
            <label class="d8-form-label" for="previousNameInput">Previous Name:</label>
            <input type="text" class="d8-input-box text-muted" id="previousNameInput" readonly value="<?= htmlspecialchars($previousName ?? 'AFGAN') ?>">
          </div>

          <!-- Action Buttons -->
          <div class="d-flex gap-2 mb-3">
            <button type="button" class="btn btn-d8-navy flex-fill py-3" id="btnCancelModal" data-bs-dismiss="modal">
              CANCEL
            </button>
            <button type="submit" class="btn btn-d8-cream flex-fill py-3 shadow-sm" id="btnStartOrder">
              START ORDER
            </button>
          </div>

          <div class="text-center">
            <button type="button" class="btn btn-d8-outline w-100 py-2" id="btnChangeTableModal" data-bs-toggle="collapse" data-bs-target="#tableSelectCollapse">
              CHANGE TABLE
            </button>
          </div>

          <!-- Quick Table Picker Collapse -->
          <div class="collapse mt-3" id="tableSelectCollapse">
            <div class="p-3 bg-light rounded-3">
              <label class="d8-form-label text-muted small mb-2">Select Your Table QR Code:</label>
              <div class="row g-2">
                <?php
                $tables = ['LT1 OUTDOOR/001', 'LT1 OUTDOOR/002', 'LT1 OUTDOOR/003', 'LT1 OUTDOOR/005', 'LT2 INDOOR/010', 'LT2 INDOOR/012', 'LT2 INDOOR/015'];
                foreach ($tables as $t):
                ?>
                  <div class="col-6">
                    <button type="button" class="btn btn-sm w-100 btn-outline-dark table-pick-btn <?= ($table ?? '') === $t ? 'active' : '' ?>" data-table="<?= htmlspecialchars($t) ?>">
                      <?= htmlspecialchars($t) ?>
                    </button>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

        </form>
      </div>

    </div>
  </div>
</div>
