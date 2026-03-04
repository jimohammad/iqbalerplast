<!-- Party Form -->
<div class="d-flex align-items-center mb-4 gap-3">
    <a href="?page=parties" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h1 class="page-title mb-0"><?= isset($editMode) ? 'Edit Party' : 'New Party' ?></h1>
</div>

<div class="row justify-content-center">
    <div class="col-md-9">
        <form method="POST" action="?page=parties&action=<?= isset($editMode) ? 'update' : 'store' ?>">
            <?= Auth::csrfField() ?>
            <?php if (isset($editMode)): ?>
            <input type="hidden" name="id" value="<?= $party['id'] ?>">
            <?php endif; ?>

            <!-- Basic Info -->
            <div class="card mb-3">
                <div class="card-header d-flex align-items-center gap-2" style="background:rgba(99,102,241,0.08);border-bottom:2px solid rgba(99,102,241,0.2);">
                    <div style="width:32px;height:32px;border-radius:8px;background:rgba(99,102,241,0.15);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-fill" style="color:#6366f1;font-size:0.9rem;"></i>
                    </div>
                    <span style="font-weight:600;color:var(--text-main);">Basic Information</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-500">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required
                                value="<?= htmlspecialchars($party['name'] ?? '') ?>" placeholder="Full name">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Party ID</label>
                            <input type="text" class="form-control" readonly
                                value="<?= isset($editMode) ? $party['party_code'] : ($nextCode ?? '') ?>"
                                style="background:#f1f5f9;font-weight:700;color:#4338ca;letter-spacing:1px;">
                            <small class="text-muted">Auto generated</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="customer" <?= ($party['type'] ?? '') === 'customer' ? 'selected' : '' ?>>Customer / Agent</option>
                                <option value="supplier" <?= ($party['type'] ?? '') === 'supplier' ? 'selected' : '' ?>>Supplier</option>
                                <option value="both"     <?= ($party['type'] ?? '') === 'both'     ? 'selected' : '' ?>>Both</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500">Address</label>
                            <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($party['address'] ?? '') ?>" placeholder="Street address">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Area</label>
                            <select name="city" class="form-select">
                                <option value="">Select Area...</option>
                                <?php foreach (['Sharq','Fahaheel','Mahboula','Margab','Maliya','Jahra','Jaleeb','Souk Wataniya','Hawally','Salmiya'] as $area): ?>
                                <option value="<?= $area ?>" <?= ($party['city'] ?? '') === $area ? 'selected' : '' ?>><?= $area ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Country</label>
                            <input type="text" name="country" class="form-control" value="<?= htmlspecialchars($party['country'] ?? 'Kuwait') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Kuwait Civil ID</label>
                            <input type="text" name="id_card" class="form-control" maxlength="12"
                                value="<?= htmlspecialchars($party['id_card'] ?? '') ?>"
                                placeholder="12-digit Civil ID">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div class="card mb-3">
                <div class="card-header d-flex align-items-center gap-2" style="background:rgba(16,185,129,0.08);border-bottom:2px solid rgba(16,185,129,0.2);">
                    <div style="width:32px;height:32px;border-radius:8px;background:rgba(16,185,129,0.15);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-telephone-fill" style="color:#10b981;font-size:0.9rem;"></i>
                    </div>
                    <span style="font-weight:600;color:var(--text-main);">Contact Details</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-500">Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($party['phone'] ?? '') ?>" placeholder="+965 XXXX XXXX">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Phone 2</label>
                            <input type="text" name="phone2" class="form-control" value="<?= htmlspecialchars($party['phone2'] ?? '') ?>" placeholder="Optional">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($party['email'] ?? '') ?>" placeholder="Optional">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial -->
            <div class="card mb-3">
                <div class="card-header d-flex align-items-center gap-2" style="background:rgba(245,158,11,0.08);border-bottom:2px solid rgba(245,158,11,0.2);">
                    <div style="width:32px;height:32px;border-radius:8px;background:rgba(245,158,11,0.15);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-wallet2" style="color:#f59e0b;font-size:0.9rem;"></i>
                    </div>
                    <span style="font-weight:600;color:var(--text-main);">Financial Settings</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Credit Limit</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:rgba(245,158,11,0.1);border-color:var(--border-color);color:#f59e0b;font-weight:600;"><?= APP_CURRENCY ?></span>
                                <input type="number" name="credit_limit" class="form-control" step="0.001" min="0"
                                    value="<?= number_format((float)($party['credit_limit'] ?? 0), 3, '.', '') ?>"
                                    placeholder="0.000 = no limit">
                            </div>
                            <small class="text-muted">Set to 0 for no limit. Agent cannot be issued invoices above this amount.</small>
                        </div>
                        <?php if (!isset($editMode)): ?>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Opening Balance</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:rgba(245,158,11,0.1);border-color:var(--border-color);color:#f59e0b;font-weight:600;"><?= APP_CURRENCY ?></span>
                                <input type="number" name="opening_balance" class="form-control" step="0.001" value="0.000">
                            </div>
                            <small class="text-muted">Any existing balance before using this system.</small>
                        </div>
                        <?php endif; ?>
                        <?php if (isset($editMode)): ?>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                    <?= ($party['is_active'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label">Active</label>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-flex gap-2 justify-content-end">
                <a href="?page=parties" class="btn btn-outline-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i><?= isset($editMode) ? 'Update Party' : 'Save Party' ?>
                </button>
            </div>

        </form>
    </div>
</div>
