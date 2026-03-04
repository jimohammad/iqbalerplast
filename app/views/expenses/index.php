<style>
/* ══ EXPENSE PAGE ══ */
.exp-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}
.exp-header-left h1{font-size:1.4rem;font-weight:800;color:var(--text-main);margin:0;}
.exp-header-left p{color:var(--text-muted);font-size:0.82rem;margin:2px 0 0;}
.btn-add-exp{display:inline-flex;align-items:center;gap:8px;padding:9px 20px;background:linear-gradient(135deg,#8b5cf6,#7c3aed);border:none;color:#fff;border-radius:10px;font-size:0.875rem;font-weight:700;cursor:pointer;box-shadow:0 3px 12px rgba(139,92,246,0.35);transition:all 0.15s;text-decoration:none;}
.btn-add-exp:hover{transform:translateY(-1px);box-shadow:0 5px 16px rgba(139,92,246,0.45);color:#fff;}

/* Stats */
.exp-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:24px;}
.exp-stat{background:var(--bg-card);border:1px solid var(--border-color);border-radius:14px;padding:18px 20px;position:relative;overflow:hidden;transition:transform 0.15s;}
.exp-stat:hover{transform:translateY(-2px);}
.exp-stat::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;}
.exp-stat.total::before{background:linear-gradient(90deg,#8b5cf6,#a78bfa);}
.exp-stat.cat::before{background:linear-gradient(90deg,#f59e0b,#fbbf24);}
.exp-stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;margin-bottom:12px;}
.exp-stat.total .exp-stat-icon{background:rgba(139,92,246,0.12);color:#8b5cf6;}
.exp-stat.cat .exp-stat-icon{background:rgba(245,158,11,0.12);color:#f59e0b;}
.exp-stat-value{font-size:1.3rem;font-weight:800;color:var(--text-main);line-height:1;}
.exp-stat-label{font-size:0.75rem;color:var(--text-muted);margin-top:4px;font-weight:500;}
.exp-stat-sub{font-size:0.72rem;color:var(--text-muted);margin-top:6px;}

/* Add Form Panel */
.exp-form-panel{background:var(--bg-card);border:1px solid var(--border-color);border-radius:14px;margin-bottom:24px;overflow:hidden;}
.exp-form-header{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;background:linear-gradient(135deg,rgba(139,92,246,0.08),rgba(251,113,133,0.05));border-bottom:1px solid var(--border-color);}
.exp-form-header span{font-weight:700;font-size:0.9rem;color:var(--text-main);display:flex;align-items:center;gap:8px;}
.exp-form-header span i{color:#8b5cf6;}
.exp-form-close{background:none;border:none;color:var(--text-muted);font-size:1.3rem;cursor:pointer;line-height:1;padding:0;transition:color 0.15s;}
.exp-form-close:hover{color:#8b5cf6;}
.exp-form-body{padding:20px;}
.exp-form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;}
.exp-field label{display:block;font-size:0.77rem;font-weight:600;color:var(--text-muted);margin-bottom:5px;text-transform:uppercase;letter-spacing:0.4px;}
.exp-field input,.exp-field select{width:100%;padding:9px 12px;border:2px solid var(--border-color);border-radius:9px;font-size:0.85rem;background:var(--bg-main);color:var(--text-main);outline:none;transition:border-color 0.15s;}
.exp-field input:focus,.exp-field select:focus{border-color:#8b5cf6;box-shadow:0 0 0 3px rgba(139,92,246,0.1);}
.exp-save-row{display:flex;justify-content:flex-end;gap:10px;margin-top:16px;padding-top:16px;border-top:1px solid var(--border-color);}
.btn-exp-save{padding:9px 24px;background:linear-gradient(135deg,#8b5cf6,#7c3aed);border:none;color:#fff;border-radius:9px;font-weight:700;font-size:0.88rem;cursor:pointer;transition:all 0.15s;}
.btn-exp-save:hover{transform:translateY(-1px);}
.btn-exp-cancel{padding:9px 18px;background:var(--bg-main);border:1.5px solid var(--border-color);color:var(--text-muted);border-radius:9px;font-weight:500;font-size:0.88rem;cursor:pointer;}

/* Filters */
.exp-filters{background:var(--bg-card);border:1px solid var(--border-color);border-radius:14px;padding:14px 18px;margin-bottom:18px;}
.exp-filters form{display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
.exp-filters input,.exp-filters select{padding:7px 12px;border:1.5px solid var(--border-color);border-radius:8px;font-size:0.82rem;background:var(--bg-main);color:var(--text-main);outline:none;height:36px;}
.exp-filters input:focus,.exp-filters select:focus{border-color:#8b5cf6;}
.btn-filter{padding:7px 16px;background:linear-gradient(135deg,#8b5cf6,#7c3aed);border:none;color:#fff;border-radius:8px;font-size:0.82rem;font-weight:600;cursor:pointer;height:36px;}
.btn-clear{padding:7px 12px;background:var(--bg-main);border:1.5px solid var(--border-color);color:var(--text-muted);border-radius:8px;font-size:0.82rem;cursor:pointer;height:36px;text-decoration:none;display:inline-flex;align-items:center;}
.btn-clear:hover{border-color:#8b5cf6;color:#8b5cf6;}

/* Table */
.exp-table-card{background:var(--bg-card);border:1px solid var(--border-color);border-radius:14px;overflow:hidden;}
.exp-table-head{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid var(--border-color);}
.exp-table-head span{font-weight:700;font-size:0.875rem;color:var(--text-main);display:flex;align-items:center;gap:8px;}
.exp-table-head span i{color:#8b5cf6;}
.exp-count{font-size:0.75rem;background:rgba(139,92,246,0.1);color:#8b5cf6;padding:3px 10px;border-radius:20px;font-weight:700;}
table.exp-tbl{width:100%;border-collapse:collapse;font-size:0.83rem;}
table.exp-tbl th{padding:10px 14px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);background:transparent;border-bottom:2px solid var(--border-color);white-space:nowrap;}
table.exp-tbl td{padding:11px 14px;border-bottom:1px solid var(--border-color);vertical-align:middle;color:var(--text-main);}
table.exp-tbl tbody tr:last-child td{border-bottom:none;}
table.exp-tbl tbody tr{transition:background 0.1s;}
table.exp-tbl tbody tr:hover{background:rgba(139,92,246,0.03);}
.exp-no{font-weight:700;color:#8b5cf6;font-family:monospace;font-size:0.82rem;}
.exp-date{font-size:0.82rem;color:var(--text-muted);}
.exp-cat-badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:0.72rem;font-weight:700;background:rgba(245,158,11,0.12);color:#f59e0b;border:1px solid rgba(245,158,11,0.25);}
.exp-desc{max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.exp-amount{font-weight:800;color:#8b5cf6;font-size:0.9rem;text-align:right;white-space:nowrap;}
.btn-del{width:30px;height:30px;border-radius:7px;background:rgba(139,92,246,0.1);border:1px solid rgba(139,92,246,0.2);color:#8b5cf6;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.15s;text-decoration:none;}
.btn-del:hover{background:#8b5cf6;color:#fff;border-color:#8b5cf6;}
.exp-empty{text-align:center;padding:60px 20px;color:var(--text-muted);}
.exp-empty i{font-size:2.5rem;opacity:0.3;display:block;margin-bottom:10px;}
</style>

<!-- Header -->
<div class="exp-header">
    <div class="exp-header-left">
        <h1><i class="bi bi-receipt me-2" style="color:#8b5cf6;"></i>Expenses</h1>
        <p>Track and manage all business expenses</p>
    </div>
    <button class="btn-add-exp" onclick="toggleExpForm()">
        <i class="bi bi-plus-lg"></i> Add Expense
    </button>
</div>

<!-- Stats -->
<div class="exp-stats">
    <div class="exp-stat total">
        <div class="exp-stat-icon"><i class="bi bi-cash-stack"></i></div>
        <div class="exp-stat-value"><?= APP_CURRENCY ?> <?= number_format($totalAmt, DECIMAL_PLACES) ?></div>
        <div class="exp-stat-label">Total Expenses</div>
        <div class="exp-stat-sub"><?= count($expenses) ?> entries</div>
    </div>
    <?php foreach (array_slice($summary, 0, 3) as $s): ?>
    <div class="exp-stat cat">
        <div class="exp-stat-icon"><i class="bi bi-tag"></i></div>
        <div class="exp-stat-value"><?= APP_CURRENCY ?> <?= number_format($s['total'], DECIMAL_PLACES) ?></div>
        <div class="exp-stat-label"><?= htmlspecialchars($s['category'] ?? 'Other') ?></div>
        <div class="exp-stat-sub"><?= $s['count'] ?> entries</div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Add Expense Form Panel -->
<div class="exp-form-panel" id="addExpenseForm" style="display:<?= isset($_GET['new']) ? 'block' : 'none' ?>;">
    <div class="exp-form-header">
        <span><i class="bi bi-plus-circle-fill"></i> New Expense</span>
        <button class="exp-form-close" onclick="toggleExpForm()">×</button>
    </div>
    <div class="exp-form-body">
        <form method="POST" action="?page=expenses&action=store">
            <?= Auth::csrfField() ?>
            <div class="exp-form-grid">
                <div class="exp-field">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="">Uncategorized</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="exp-field">
                    <label>Amount <span style="color:#8b5cf6;">*</span></label>
                    <input type="number" name="amount" step="0.001" min="0.001" placeholder="0.000" required>
                </div>
                <div class="exp-field">
                    <label>Date <span style="color:#8b5cf6;">*</span></label>
                    <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="exp-field">
                    <label>Account <span style="color:#8b5cf6;">*</span></label>
                    <select name="account_id" required>
                        <?php foreach ($accounts as $acc): ?>
                        <option value="<?= $acc['id'] ?>"><?= htmlspecialchars($acc['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="exp-field" style="grid-column:span 2;">
                    <label>Description</label>
                    <input type="text" name="description" placeholder="What was this expense for?">
                </div>
            </div>
            <div class="exp-save-row">
                <button type="button" class="btn-exp-cancel" onclick="toggleExpForm()">Cancel</button>
                <button type="submit" class="btn-exp-save"><i class="bi bi-check-lg me-1"></i> Save Expense</button>
            </div>
        </form>
    </div>
</div>

<!-- Filters -->
<div class="exp-filters">
    <form method="GET">
        <input type="hidden" name="page" value="expenses">
        <input type="text" name="search" placeholder="Search expense no, description..." value="<?= htmlspecialchars($filters['search']) ?>" style="min-width:220px;">
        <select name="category_id">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $filters['category_id']==$cat['id']?'selected':'' ?>><?= htmlspecialchars($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="from_date" value="<?= $filters['from_date'] ?>" title="From date">
        <input type="date" name="to_date" value="<?= $filters['to_date'] ?>" title="To date">
        <button type="submit" class="btn-filter"><i class="bi bi-funnel me-1"></i> Filter</button>
        <a href="?page=expenses" class="btn-clear" title="Clear filters"><i class="bi bi-x-lg"></i></a>
    </form>
</div>

<!-- Table -->
<div class="exp-table-card">
    <div class="exp-table-head">
        <span><i class="bi bi-list-ul"></i> Expense Records</span>
        <span class="exp-count"><?= count($expenses) ?> records</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="exp-tbl" id="expensesTable">
            <thead>
                <tr>
                    <th>Expense No</th>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Account</th>
                    <th>Description</th>
                    <th style="text-align:right;">Amount</th>
                    <th style="width:50px;"></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($expenses)): ?>
                <tr><td colspan="7">
                    <div class="exp-empty">
                        <i class="bi bi-receipt"></i>
                        No expenses found
                    </div>
                </td></tr>
                <?php else: ?>
                <?php foreach ($expenses as $e): ?>
                <tr>
                    <td><span class="exp-no"><?= $e['expense_no'] ?></span></td>
                    <td><span class="exp-date"><?= date('d M Y', strtotime($e['date'])) ?></span></td>
                    <td>
                        <?php if (!empty($e['category_name'])): ?>
                        <span class="exp-cat-badge"><i class="bi bi-tag me-1"></i><?= htmlspecialchars($e['category_name']) ?></span>
                        <?php else: ?>
                        <span style="color:var(--text-muted);font-size:0.8rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="color:var(--text-muted);font-size:0.82rem;"><?= htmlspecialchars($e['account_name'] ?? '—') ?></td>
                    <td><span class="exp-desc" title="<?= htmlspecialchars($e['description'] ?? '') ?>"><?= htmlspecialchars($e['description'] ?? '—') ?></span></td>
                    <td><span class="exp-amount"><?= APP_CURRENCY ?> <?= number_format($e['amount'], DECIMAL_PLACES) ?></span></td>
                    <td>
                        <?php if (Auth::can('expenses','delete')): ?>
                        <a href="?page=expenses&action=delete&id=<?= $e['id'] ?>"
                           onclick="return confirm('Delete this expense?')"
                           class="btn-del" title="Delete">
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

<script>
function toggleExpForm() {
    const panel = document.getElementById('addExpenseForm');
    const isHidden = panel.style.display === 'none';
    panel.style.display = isHidden ? 'block' : 'none';
    if (isHidden) setTimeout(() => panel.scrollIntoView({ behavior: 'smooth', block: 'start' }), 50);
}
<?php if (isset($_GET['new'])): ?>
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => document.getElementById('addExpenseForm')?.scrollIntoView({ behavior: 'smooth' }), 100);
});
<?php endif; ?>
$(document).ready(() => {
    $('#expensesTable').DataTable({
        pageLength: 25,
        order: [[1, 'desc']],
        columnDefs: [{ orderable: false, targets: 6 }]
    });
});
</script>
