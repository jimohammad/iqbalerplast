<!-- Expenses -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Expenses</h1><p class="page-subtitle">Track all business expenses</p></div>
    <button class="btn btn-primary" onclick="document.getElementById('addExpenseForm').style.display='block'">
        <i class="bi bi-plus-lg me-1"></i> Add Expense
    </button>
</div>

<!-- Add Expense Form -->
<div class="card mb-4" id="addExpenseForm" style="display:none;">
    <div class="card-header d-flex justify-content-between">
        <span>New Expense</span>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="this.closest('.card').style.display='none'">✕</button>
    </div>
    <div class="card-body">
        <form method="POST" action="?page=expenses&action=store">
    <?= Auth::csrfField() ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Uncategorized</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Amount <span class="text-danger">*</span></label>
                    <input type="number" name="amount" class="form-control" step="0.001" min="0.001" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Account <span class="text-danger">*</span></label>
                    <select name="account_id" class="form-select" required>
                        <?php foreach ($accounts as $acc): ?>
                        <option value="<?= $acc['id'] ?>"><?= htmlspecialchars($acc['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control" placeholder="What was this for?">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-sm">Save Expense</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary by Category -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1">Total Expenses</p>
            <p class="stat-value" style="font-size:1.3rem;color:var(--danger);"><?= APP_CURRENCY ?> <?= number_format($totalAmt, DECIMAL_PLACES) ?></p>
            <p class="mb-0 text-muted" style="font-size:0.78rem;"><?= count($expenses) ?> entries</p>
        </div>
    </div>
    <?php foreach (array_slice($summary, 0, 3) as $s): ?>
    <div class="col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1"><?= htmlspecialchars($s['category'] ?? 'Other') ?></p>
            <p class="stat-value" style="font-size:1.1rem;"><?= APP_CURRENCY ?> <?= number_format($s['total'], DECIMAL_PLACES) ?></p>
            <p class="mb-0 text-muted" style="font-size:0.78rem;"><?= $s['count'] ?> entries</p>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="expenses">
            <div class="col-12 col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Expense no, description..." value="<?= htmlspecialchars($filters['search']) ?>">
            </div>
            <div class="col-6 col-md-2">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $filters['category_id']==$cat['id']?'selected':'' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2"><input type="date" name="from_date" class="form-control form-control-sm" value="<?= $filters['from_date'] ?>"></div>
            <div class="col-6 col-md-2"><input type="date" name="to_date" class="form-control form-control-sm" value="<?= $filters['to_date'] ?>"></div>
            <div class="col-6 col-md-2">
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                    <a href="?page=expenses" class="btn btn-outline-secondary btn-sm">✕</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0" id="expensesTable">
            <thead>
                <tr>
                    <th>Expense No</th>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Account</th>
                    <th>Description</th>
                    <th class="text-end">Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($expenses)): ?>
                <tr><td colspan="7" class="text-center text-muted py-5">No expenses found</td></tr>
                <?php else: ?>
                <?php foreach ($expenses as $e): ?>
                <tr>
                    <td style="font-weight:600;"><?= $e['expense_no'] ?></td>
                    <td><?= date('d M Y', strtotime($e['date'])) ?></td>
                    <td><?= htmlspecialchars($e['category_name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($e['account_name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($e['description'] ?? '—') ?></td>
                    <td class="text-end fw-semibold" style="color:var(--danger);"><?= APP_CURRENCY ?> <?= number_format($e['amount'], DECIMAL_PLACES) ?></td>
                    <td>
                        <?php if (Auth::can('expenses','delete')): ?>
                        <a href="?page=expenses&action=delete&id=<?= $e['id'] ?>"
                           onclick="return confirm('Delete this expense?')"
                           class="btn btn-sm" style="background:rgba(239,68,68,0.15);color:var(--danger);border:none;">
                            <i class="bi bi-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script>$(document).ready(() => { $('#expensesTable').DataTable({pageLength:25, order:[[1,'desc']}); });</script>
