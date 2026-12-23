<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2>Gelir Hedefleri</h2>
    <button onclick="openGoalModal()" class="btn-primary-sm">+ Yeni Hedef</button>
</div>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert-success-bar"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<div class="goals-grid">
<?php if (empty($goals)): ?>
    <p class="empty-msg">Hedef yok.</p>
<?php else: ?>
    <?php foreach ($goals as $g): ?>
    <?php
        $pct     = $g->target_amount > 0 ? min(100, round($g->realized / $g->target_amount * 100)) : 0;
        $overdue = $g->deadline && strtotime($g->deadline) < time() && $pct < 100;
        
        // Modal variables
        $goal_json = htmlspecialchars(json_encode([
            'id' => $g->id,
            'title' => $g->title,
            'description' => $g->description,
            'target_amount' => $g->target_amount,
            'period' => $g->period,
            'start_date' => $g->start_date,
            'end_date' => $g->end_date,
        ]), ENT_QUOTES);
    ?>
    <div class="goal-card <?= $overdue ? 'overdue' : '' ?>">
        <div class="goal-top">
            <span class="goal-name"><?= htmlspecialchars($g->title, ENT_QUOTES) ?></span>
            <span class="goal-pct"><?= $pct ?>%</span>
        </div>
        <div class="goal-bar-track">
            <div class="goal-bar-fill" style="width:<?= $pct ?>%"></div>
        </div>
        <div class="goal-meta">
            <span><?= number_format($g->realized, 2) ?> / <?= number_format($g->target_amount, 2) ?> ₺</span>
            <?php if ($g->end_date): ?><span><?= date('d.m.Y', strtotime($g->end_date)) ?></span><?php endif; ?>
        </div>
        <?php if ($g->description): ?><p class="goal-desc"><?= htmlspecialchars($g->description, ENT_QUOTES) ?></p><?php endif; ?>
        <div class="card-actions">
            <a href="javascript:void(0)" onclick="openGoalModal(<?= $goal_json ?>)">Düzenle</a>
            <a href="<?= site_url("goals/delete/{$g->id}") ?>" onclick="return confirm('Sil?')" class="danger-link">Sil</a>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<!-- Modal Overlay -->
<div id="goalModal" class="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div class="modal-box" style="background:var(--card-bg, #fff); width:90%; max-width:450px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <div class="modal-header" style="display:flex; justify-content:space-between; padding:15px; border-bottom:1px solid var(--border-color, #eee);">
            <h3 id="goalModalTitle">Yeni Hedef</h3>
            <button class="modal-close" onclick="closeGoalModal()" style="border:none; background:none; cursor:pointer;">&times;</button>
        </div>
        <form id="goalForm" method="post" action="<?= site_url('goals/create') ?>" class="modal-form" style="padding:15px; display:flex; flex-direction:column; gap:15px;">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            
            <div class="form-group">
                <label>Başlık *</label>
                <input type="text" name="title" id="goal_title" required class="form-control" style="width:100%;">
            </div>
            <div class="form-group">
                <label>Açıklama</label>
                <textarea name="description" id="goal_description" rows="2" class="form-control" style="width:100%;"></textarea>
            </div>
            <div class="form-row" style="display:flex; gap:10px;">
                <div class="form-group" style="flex:1;">
                    <label>Hedef Gelir (₺) *</label>
                    <input type="number" step="0.01" name="target_amount" id="goal_target" required class="form-control" style="width:100%;">
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Periyot</label>
                    <select name="period" id="goal_period" class="form-control" style="width:100%;">
                        <option value="monthly">Aylık</option>
                        <option value="yearly">Yıllık</option>
                        <option value="custom">Özel</option>
                    </select>
                </div>
            </div>
            <div class="form-row" style="display:flex; gap:10px;">
                <div class="form-group" style="flex:1;">
                    <label>Başlangıç</label>
                    <input type="date" name="start_date" id="goal_start" class="form-control" style="width:100%;">
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Bitiş</label>
                    <input type="date" name="end_date" id="goal_end" class="form-control" style="width:100%;">
                </div>
            </div>

            <div class="form-actions" style="margin-top:10px; display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="closeGoalModal()" class="btn-cancel" style="padding:8px 16px; border:1px solid #ccc; background:none; border-radius:4px; cursor:pointer;">İptal</button>
                <button type="submit" class="btn-submit" style="padding:8px 16px; background:var(--accent-color, #00ff41); color:#fff; border:none; border-radius:4px; cursor:pointer;">Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
function openGoalModal(data = null) {
    var modal = document.getElementById('goalModal');
    var form = document.getElementById('goalForm');
    var title = document.getElementById('goalModalTitle');
    
    if (data) {
        title.innerText = 'Hedef Düzenle';
        form.action = '<?= site_url("goals/edit/") ?>' + data.id;
        document.getElementById('goal_title').value = data.title || '';
        document.getElementById('goal_description').value = data.description || '';
        document.getElementById('goal_target').value = data.target_amount || '';
        document.getElementById('goal_period').value = data.period || 'monthly';
        document.getElementById('goal_start').value = data.start_date || '';
        document.getElementById('goal_end').value = data.end_date || '';
    } else {
        title.innerText = 'Yeni Hedef';
        form.action = '<?= site_url("goals/create") ?>';
        form.reset();
    }
    
    modal.style.display = 'flex';
}

function closeGoalModal() {
    document.getElementById('goalModal').style.display = 'none';
}
</script>

<style>
.goals-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem; margin-top: 1rem; }
.goal-card { background: var(--card-bg, #fff); border: 1px solid var(--border-color, #ddd); border-radius: 12px; padding: 1rem; }
.goal-card.overdue { border-color: #e05050; }
.goal-top { display: flex; justify-content: space-between; margin-bottom: .5rem; }
.goal-name { font-weight: bold; }
.goal-pct { font-size: .85rem; opacity: .8; }
.goal-bar-track { background: var(--bar-bg, #e0e0e0); border-radius: 6px; height: 8px; margin-bottom: .5rem; }
.goal-bar-fill { background: var(--accent-color, #00ff41); height: 100%; border-radius: 6px; transition: width .4s; }
.goal-meta { display: flex; justify-content: space-between; font-size: .8rem; opacity: .7; }
.goal-desc { font-size: .82rem; opacity: .6; margin: .4rem 0 0; }
.card-actions { margin-top: .5rem; display: flex; gap: .5rem; }
.card-actions a { font-size: .82rem; color: var(--accent-color, #00ff41); text-decoration: none; }
</style>
