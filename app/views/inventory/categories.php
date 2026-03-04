<style>
.cat-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    overflow: hidden;
}
.cat-header {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.cat-table th {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted);
    font-weight: 600;
    padding: 10px 16px;
    border-bottom: 1px solid var(--border-color);
    background: transparent;
}
.cat-table td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--border-color);
    color: var(--text-main);
    vertical-align: middle;
}
.cat-table tr:last-child td { border-bottom: none; }
.cat-table tr:hover td { background: rgba(99,102,241,0.04); }
.cat-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: rgba(99,102,241,0.12);
    color: var(--primary);
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}
.cat-icon {
    width: 36px; height: 36px;
    border-radius: 9px;
    background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(139,92,246,0.15));
    display: flex; align-items: center; justify-content: center;
    color: var(--primary);
    font-size: 1rem;
}
.action-btn {
    border: none; background: none;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.85rem;
    transition: all 0.15s;
}
.action-btn.edit  { color: #3b82f6; }
.action-btn.edit:hover  { background: rgba(59,130,246,0.1); }
.action-btn.del   { color: #ef4444; }
.action-btn.del:hover  { background: rgba(239,68,68,0.1); }

/* Modal */
.modal-overlay {
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 9999;
    display: none; align-items: center; justify-content: center;
}
.modal-overlay.show { display: flex; }
.modal-box {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 14px;
    padding: 28px;
    width: 100%; max-width: 440px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}
.modal-title {
    font-size: 1rem; font-weight: 700;
    color: var(--text-main);
    margin-bottom: 20px;
    display: flex; justify-content: space-between; align-items: center;
}
.modal-title button {
    background: none; border: none;
    color: var(--text-muted); font-size: 1.3rem;
    cursor: pointer; line-height: 1;
}
.modal-label {
    font-size: 0.8rem; font-weight: 600;
    color: var(--text-muted);
    margin-bottom: 5px; display: block;
    text-transform: uppercase; letter-spacing: 0.4px;
}
.modal-input {
    width: 100%;
    background: var(--bg-main);
    border: 1.5px solid var(--border-color);
    color: var(--text-main);
    border-radius: 8px;
    padding: 9px 12px;
    font-size: 0.875rem;
    outline: none;
    transition: border-color 0.15s;
    margin-bottom: 14px;
}
.modal-input:focus { border-color: var(--primary); }
.modal-footer {
    display: flex; justify-content: flex-end; gap: 10px;
    margin-top: 6px;
}
.btn-cancel {
    background: transparent;
    border: 1px solid var(--border-color);
    color: var(--text-muted);
    padding: 7px 20px; border-radius: 8px;
    cursor: pointer; font-size: 0.875rem;
    transition: all 0.15s;
}
.btn-cancel:hover { border-color: var(--primary); color: var(--primary); }
.btn-submit {
    background: var(--primary); border: none; color: #fff;
    padding: 7px 24px; border-radius: 8px;
    cursor: pointer; font-size: 0.875rem; font-weight: 600;
    transition: background 0.15s;
}
.btn-submit:hover { background: var(--primary-hover); }
.empty-state {
    text-align: center; padding: 60px 20px;
    color: var(--text-muted);
}
.empty-state i { font-size: 3rem; opacity: 0.3; display: block; margin-bottom: 12px; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="page-title">Item Categories</h4>
        <p class="page-subtitle">Organize your items into categories</p>
    </div>
    <button class="btn btn-primary btn-sm d-flex align-items-center gap-2"
            onclick="openAddModal()">
        <i class="bi bi-plus-lg"></i> New Category
    </button>
</div>

<div class="cat-card">
    <?php if (empty($categories)): ?>
    <div class="empty-state">
        <i class="bi bi-tag"></i>
        No categories yet. Create your first one!
    </div>
    <?php else: ?>
    <table class="cat-table w-100">
        <thead>
            <tr>
                <th style="width:44px;"></th>
                <th>Category Name</th>
                <th>Parent</th>
                <th>Items</th>
                <th>Description</th>
                <th style="width:100px;text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
            <tr>
                <td>
                    <div class="cat-icon">
                        <i class="bi bi-tag"></i>
                    </div>
                </td>
                <td>
                    <strong style="font-size:0.9rem;"><?= htmlspecialchars($cat['name']) ?></strong>
                </td>
                <td>
                    <?php if ($cat['parent_name']): ?>
                    <span class="cat-badge"><i class="bi bi-diagram-2"></i> <?= htmlspecialchars($cat['parent_name']) ?></span>
                    <?php else: ?>
                    <span style="color:var(--text-muted);font-size:0.82rem;">—</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="cat-badge"><?= $cat['item_count'] ?> items</span>
                </td>
                <td style="color:var(--text-muted);font-size:0.82rem;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <?= htmlspecialchars($cat['description'] ?: '—') ?>
                </td>
                <td style="text-align:right;">
                    <button class="action-btn edit"
                        onclick="openEditModal(<?= $cat['id'] ?>, '<?= addslashes(htmlspecialchars($cat['name'])) ?>', <?= $cat['parent_id'] ?: 'null' ?>, '<?= addslashes(htmlspecialchars($cat['description'] ?? '')) ?>')"
                        title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <a href="?page=categories&action=delete&id=<?= $cat['id'] ?>"
                       class="action-btn del"
                       onclick="return confirm('Delete this category? Items in it won\'t be deleted.')"
                       title="Delete">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<!-- ADD MODAL -->
<div class="modal-overlay" id="addModal">
    <div class="modal-box">
        <div class="modal-title">
            <span><i class="bi bi-tag me-2" style="color:var(--primary);"></i>New Category</span>
            <button onclick="closeModal('addModal')">×</button>
        </div>
        <form method="POST" action="?page=categories&action=store">
            <label class="modal-label">Category Name *</label>
            <input type="text" name="name" class="modal-input" placeholder="e.g. Smartphones" required autofocus>

            <label class="modal-label">Parent Category (optional)</label>
            <select name="parent_id" class="modal-input" style="cursor:pointer;">
                <option value="">— None (Top Level) —</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label class="modal-label">Description (optional)</label>
            <input type="text" name="description" class="modal-input" placeholder="Short description...">

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn-submit"><i class="bi bi-check-lg me-1"></i> Save</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <div class="modal-title">
            <span><i class="bi bi-pencil me-2" style="color:var(--primary);"></i>Edit Category</span>
            <button onclick="closeModal('editModal')">×</button>
        </div>
        <form method="POST" action="?page=categories&action=update" id="editForm">
            <input type="hidden" name="id" id="editId">

            <label class="modal-label">Category Name *</label>
            <input type="text" name="name" id="editName" class="modal-input" required>

            <label class="modal-label">Parent Category (optional)</label>
            <select name="parent_id" id="editParent" class="modal-input" style="cursor:pointer;">
                <option value="">— None (Top Level) —</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label class="modal-label">Description (optional)</label>
            <input type="text" name="description" id="editDesc" class="modal-input" placeholder="Short description...">

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="btn-submit"><i class="bi bi-check-lg me-1"></i> Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('addModal').classList.add('show');
    document.querySelector('#addModal input[name="name"]').focus();
}
function openEditModal(id, name, parentId, desc) {
    document.getElementById('editId').value     = id;
    document.getElementById('editName').value   = name;
    document.getElementById('editDesc').value   = desc;
    const sel = document.getElementById('editParent');
    sel.value = parentId || '';
    // Disable current category as its own parent
    Array.from(sel.options).forEach(opt => {
        opt.disabled = (parseInt(opt.value) === id);
    });
    document.getElementById('editModal').classList.add('show');
    document.getElementById('editName').focus();
}
function closeModal(id) {
    document.getElementById(id).classList.remove('show');
}
// Close on overlay click
document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', function(e) {
        if (e.target === this) closeModal(this.id);
    });
});
</script>
