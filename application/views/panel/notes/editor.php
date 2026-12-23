<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$color_map = [
    'default' => ['bg' => 'transparent',  'label' => 'Varsayılan'],
    'pink'    => ['bg' => '#fdf2f8',       'label' => 'Pembe'],
    'purple'  => ['bg' => '#faf5ff',       'label' => 'Mor'],
    'blue'    => ['bg' => '#eff6ff',       'label' => 'Mavi'],
    'green'   => ['bg' => '#f0fdf4',       'label' => 'Yeşil'],
    'yellow'  => ['bg' => '#fefce8',       'label' => 'Sarı'],
    'orange'  => ['bg' => '#fff7ed',       'label' => 'Turuncu'],
    'red'     => ['bg' => '#fef2f2',       'label' => 'Kırmızı'],
    'cyan'    => ['bg' => '#ecfeff',       'label' => 'Cyan'],
];
$icon_list = ['fa-file-alt','fa-code','fa-lightbulb','fa-heart','fa-star','fa-bookmark','fa-rocket','fa-palette','fa-graduation-cap','fa-music','fa-camera','fa-bolt','fa-leaf','fa-gem','fa-fire','fa-cloud'];
$cur_color = $note->color ?: 'default';
$cur_bg = $color_map[$cur_color]['bg'] ?? 'transparent';
?>

<!-- Editor Header -->
<div class="ne-header">
    <div class="ne-header-left">
        <a href="<?= site_url('notes/index') ?>" class="ne-back"><i class="fas fa-arrow-left"></i></a>
        <span class="ne-save-status" id="saveStatus"><i class="fas fa-check-circle"></i> Kaydedildi</span>
    </div>
    <div class="ne-header-right">
        <button class="ne-btn" id="btnHistory" title="Geçmiş Versiyonlar"><i class="fas fa-history"></i></button>
        <button class="ne-btn" id="btnPin" title="Sabitle/Kaldır">
            <i class="fas fa-thumbtack <?= $note->is_pinned ? 'pinned' : '' ?>"></i>
        </button>
        <button class="ne-btn" id="btnColor" title="Arka plan rengi"><i class="fas fa-palette"></i></button>
        <button class="ne-btn" id="btnIcon" title="İkon değiştir"><i class="fas fa-icons"></i></button>
        <a href="<?= site_url('notes/delete/' . $note->id) ?>" class="ne-btn ne-btn-danger" onclick="return confirm('Bu notu silmek istediğine emin misin?')" title="Sil">
            <i class="fas fa-trash-alt"></i>
        </a>
    </div>
</div>

<!-- Color Picker Dropdown -->
<div class="ne-dropdown" id="colorDropdown">
    <?php foreach ($color_map as $key => $val): ?>
    <button class="ne-color-opt <?= $key === $cur_color ? 'active' : '' ?>" data-color="<?= $key ?>" data-bg="<?= $val['bg'] ?>">
        <span class="ne-color-swatch" style="background:<?= $val['bg'] === 'transparent' ? '#f1f5f9' : $val['bg'] ?>;"></span>
        <?= $val['label'] ?>
    </button>
    <?php endforeach; ?>
</div>

<!-- Icon Picker Dropdown -->
<div class="ne-dropdown ne-dropdown-icons" id="iconDropdown">
    <?php foreach ($icon_list as $ic): ?>
    <button class="ne-icon-opt <?= $ic === $note->icon ? 'active' : '' ?>" data-icon="<?= $ic ?>">
        <i class="fas <?= $ic ?>"></i>
    </button>
    <?php endforeach; ?>
</div>

<!-- Notion-style Editor -->
<div class="ne-page" id="notePage" style="background:<?= $cur_bg ?>;">
    
    <!-- Cover Image Area -->
    <div class="ne-cover-area" id="coverArea" style="<?= $note->cover_image ? 'background-image:url('.htmlspecialchars($note->cover_image).'); display:block;' : 'display:none;' ?>">
        <button class="ne-cover-btn" id="btnChangeCover"><i class="fas fa-image"></i> Kapağı Değiştir</button>
        <button class="ne-cover-btn" id="btnRemoveCover"><i class="fas fa-times"></i></button>
    </div>

    <!-- Top Add Buttons -->
    <div class="ne-top-actions">
        <?php if(!$note->emoji): ?>
        <button class="ne-top-btn" id="btnAddEmoji"><i class="far fa-smile"></i> Emoji Ekle</button>
        <?php endif; ?>
        <?php if(!$note->cover_image): ?>
        <button class="ne-top-btn" id="btnAddCover"><i class="far fa-image"></i> Kapak Ekle</button>
        <?php endif; ?>
    </div>

    <!-- Icon/Emoji + Title -->
    <div class="ne-title-area">
        <span class="ne-title-emoji" id="titleEmoji" style="<?= $note->emoji ? '' : 'display:none;' ?>"><?= htmlspecialchars($note->emoji) ?></span>
        <span class="ne-title-icon" id="titleIcon" style="<?= $note->emoji ? 'display:none;' : '' ?>"><i class="fas <?= htmlspecialchars($note->icon) ?>"></i></span>
        <input type="text" class="ne-title" id="noteTitle" value="<?= htmlspecialchars($note->title) ?>" placeholder="Başlık..." maxlength="255">
    </div>

    <!-- Floating Toolbar -->
    <div class="ne-toolbar" id="toolbar">
        <button data-cmd="bold" title="Kalın"><i class="fas fa-bold"></i></button>
        <button data-cmd="italic" title="İtalik"><i class="fas fa-italic"></i></button>
        <button data-cmd="underline" title="Altı çizili"><i class="fas fa-underline"></i></button>
        <button data-cmd="strikeThrough" title="Üstü çizili"><i class="fas fa-strikethrough"></i></button>
        <span class="ne-toolbar-sep"></span>
        <button data-cmd="formatBlock" data-val="H1" title="Başlık 1">H1</button>
        <button data-cmd="formatBlock" data-val="H2" title="Başlık 2">H2</button>
        <button data-cmd="formatBlock" data-val="H3" title="Başlık 3">H3</button>
        <button data-cmd="formatBlock" data-val="P" title="Paragraf">¶</button>
        <span class="ne-toolbar-sep"></span>
        <button data-cmd="insertUnorderedList" title="Madde"><i class="fas fa-list-ul"></i></button>
        <button data-cmd="insertOrderedList" title="Sıralı"><i class="fas fa-list-ol"></i></button>
        <button data-cmd="formatBlock" data-val="BLOCKQUOTE" title="Alıntı"><i class="fas fa-quote-left"></i></button>
        <span class="ne-toolbar-sep"></span>
        <button id="btnCodeBlock" title="Kod bloğu"><i class="fas fa-code"></i></button>
        <button data-cmd="createLink" title="Bağlantı"><i class="fas fa-link"></i></button>
        <button data-cmd="removeFormat" title="Formatı temizle"><i class="fas fa-eraser"></i></button>
        <span class="ne-toolbar-sep"></span>
        <select id="textColorSel" title="Metin rengi">
            <option value="">Renk</option>
            <option value="#1e1b4b" style="color:#1e1b4b;">Koyu</option>
            <option value="#dc2626" style="color:#dc2626;">Kırmızı</option>
            <option value="#ea580c" style="color:#ea580c;">Turuncu</option>
            <option value="#ca8a04" style="color:#ca8a04;">Sarı</option>
            <option value="#16a34a" style="color:#16a34a;">Yeşil</option>
            <option value="#2563eb" style="color:#2563eb;">Mavi</option>
            <option value="#7c3aed" style="color:#7c3aed;">Mor</option>
            <option value="#db2777" style="color:#db2777;">Pembe</option>
            <option value="#64748b" style="color:#64748b;">Gri</option>
        </select>
        <select id="bgColorSel" title="Arka plan rengi">
            <option value="">Vurgu</option>
            <option value="#fef2f2" style="background:#fef2f2;">Kırmızı</option>
            <option value="#fff7ed" style="background:#fff7ed;">Turuncu</option>
            <option value="#fefce8" style="background:#fefce8;">Sarı</option>
            <option value="#f0fdf4" style="background:#f0fdf4;">Yeşil</option>
            <option value="#eff6ff" style="background:#eff6ff;">Mavi</option>
            <option value="#faf5ff" style="background:#faf5ff;">Mor</option>
            <option value="#fdf2f8" style="background:#fdf2f8;">Pembe</option>
        </select>
    </div>

    <!-- Content editable area -->
    <div class="ne-content" id="noteContent" contenteditable="true" spellcheck="true" data-placeholder="Yazmaya başla... ( / komut menüsü için)"><?= $note->content ?></div>

    <!-- Slash command menu -->
    <div class="ne-slash-menu" id="slashMenu">
        <div class="ne-slash-item" data-type="p"><i class="fas fa-paragraph"></i> Metin</div>
        <div class="ne-slash-item" data-type="h1"><i class="fas fa-heading"></i> Başlık 1</div>
        <div class="ne-slash-item" data-type="h2"><i class="fas fa-heading" style="font-size:.8em;"></i> Başlık 2</div>
        <div class="ne-slash-item" data-type="h3"><i class="fas fa-heading" style="font-size:.65em;"></i> Başlık 3</div>
        <div class="ne-slash-item" data-type="todo"><i class="fas fa-check-square"></i> To-Do Listesi</div>
        <div class="ne-slash-item" data-type="page"><i class="fas fa-file-alt"></i> Yeni Alt Sayfa</div>
        <div class="ne-slash-item" data-type="ul"><i class="fas fa-list-ul"></i> Madde Listesi</div>
        <div class="ne-slash-item" data-type="ol"><i class="fas fa-list-ol"></i> Sıralı Liste</div>
        <div class="ne-slash-item" data-type="quote"><i class="fas fa-quote-left"></i> Alıntı</div>
        <div class="ne-slash-item" data-type="code"><i class="fas fa-code"></i> Kod Bloğu</div>
        <div class="ne-slash-item" data-type="hr"><i class="fas fa-minus"></i> Ayırıcı</div>
    </div>
</div>

<!-- History Modal -->
<div class="modal fade" id="historyModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="background:var(--bg-card);color:var(--text);">
      <div class="modal-header">
        <h5 class="modal-title">Sayfa Geçmişi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="historyBody" style="max-height:60vh;overflow-y:auto;">
        Yükleniyor...
      </div>
    </div>
  </div>
</div>

<style>
/* ═══════════════ EDITOR HEADER ═══════════════ */
.ne-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.5rem 0; margin-bottom: 0.5rem;
    border-bottom: 1px solid var(--border-light, var(--border, #e2e8f0));
    flex-wrap: wrap; gap: 0.5rem;
}
.ne-header-left, .ne-header-right { display: flex; align-items: center; gap: 0.4rem; }

.ne-back {
    display: inline-flex; align-items: center; justify-content: center;
    width: 34px; height: 34px; border-radius: 10px;
    color: var(--text-muted, #64748b); text-decoration: none;
    transition: all 0.2s;
}
.ne-back:hover { background: var(--bg-hover, #f5f3ff); color: var(--primary, #7c5cfc); }

.ne-save-status {
    font-size: 0.72rem; color: var(--text-muted, #94a3b8);
    display: flex; align-items: center; gap: 0.3rem;
}
.ne-save-status.saving { color: var(--primary, #7c5cfc); }
.ne-save-status.saved  { color: #10b981; }
.ne-save-status.error  { color: #ef4444; }

.ne-btn {
    display: inline-flex; align-items: center; justify-content: center;
    width: 34px; height: 34px; border-radius: 10px;
    border: 1px solid transparent; background: transparent;
    color: var(--text-muted, #64748b); cursor: pointer;
    font-size: 0.82rem; transition: all 0.2s;
}
.ne-btn:hover { background: var(--bg-hover, #f5f3ff); color: var(--primary, #7c5cfc); }
.ne-btn-danger:hover { background: #fef2f2; color: #ef4444; }
.ne-btn .pinned { color: var(--primary, #7c5cfc); transform: rotate(30deg); }

/* ═══════════════ DROPDOWNS ═══════════════ */
.ne-dropdown {
    display: none; position: absolute; z-index: 500;
    background: var(--bg-card, #fff);
    border: 1px solid var(--border, #e2e8f0);
    border-radius: var(--radius-lg, 14px);
    padding: 0.4rem;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    min-width: 150px;
}
.ne-dropdown.show { display: flex; flex-direction: column; }
.ne-dropdown-icons.show { display: flex; flex-wrap: wrap; width: 220px; }

.ne-color-opt {
    display: flex; align-items: center; gap: 0.6rem;
    padding: 0.4rem 0.7rem; border: none; background: none;
    border-radius: 8px; cursor: pointer; font-size: 0.78rem;
    color: var(--text, #1e1b4b); transition: background 0.15s;
    width: 100%; text-align: left;
}
.ne-color-opt:hover { background: var(--bg-hover, #f5f3ff); }
.ne-color-opt.active { font-weight: 700; }
.ne-color-swatch {
    width: 20px; height: 20px; border-radius: 6px;
    border: 1.5px solid rgba(0,0,0,0.1); flex-shrink: 0;
}

.ne-icon-opt {
    width: 40px; height: 40px;
    display: flex; align-items: center; justify-content: center;
    border: none; background: none; border-radius: 8px;
    cursor: pointer; font-size: 1rem;
    color: var(--text-muted, #64748b); transition: all 0.15s;
}
.ne-icon-opt:hover { background: var(--bg-hover, #f5f3ff); color: var(--primary, #7c5cfc); }
.ne-icon-opt.active { background: var(--primary-light, rgba(124,92,252,0.1)); color: var(--primary, #7c5cfc); }

/* ═══════════════ EDITOR PAGE ═══════════════ */
.ne-page {
    border-radius: var(--radius-lg, 20px);
    padding: 2rem 2.5rem 3rem;
    min-height: calc(100vh - 260px);
    transition: background 0.35s ease;
    position: relative;
}

.ne-title-area {
    display: flex; align-items: center; gap: 0.8rem;
    margin-bottom: 1.5rem;
}
.ne-title-icon {
    font-size: 1.8rem; opacity: 0.5; cursor: pointer;
    transition: opacity 0.2s;
    color: var(--primary, var(--accent, #7c5cfc));
}
.ne-title-icon:hover { opacity: 0.8; }

.ne-title {
    flex: 1; border: none; outline: none; background: transparent;
    font-size: 2rem; font-weight: 800;
    color: var(--text, #1e1b4b);
    font-family: inherit;
    letter-spacing: -0.5px;
}
.ne-title::placeholder { color: var(--text-muted, #94a3b8); opacity: 0.5; }

/* ═══════════════ FLOATING TOOLBAR ═══════════════ */
.ne-toolbar {
    display: none; position: absolute; z-index: 600;
    background: var(--bg-card, #fff);
    border: 1px solid var(--border, #e2e8f0);
    border-radius: 12px;
    padding: 4px 6px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    align-items: center; gap: 2px;
    flex-wrap: wrap;
}
.ne-toolbar.show { display: flex; }

.ne-toolbar button, .ne-toolbar select {
    border: none; background: transparent;
    width: 30px; height: 30px;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: 6px; cursor: pointer;
    font-size: 0.75rem; color: var(--text, #1e1b4b);
    transition: background 0.15s;
}
.ne-toolbar button:hover { background: var(--bg-hover, #f5f3ff); }
.ne-toolbar select {
    width: auto; font-size: 0.68rem;
    padding: 0 4px; color: var(--text-muted, #64748b);
}

.ne-toolbar-sep {
    width: 1px; height: 18px; margin: 0 3px;
    background: var(--border, #e2e8f0);
}

/* ═══════════════ CONTENT AREA ═══════════════ */
.ne-content {
    min-height: 300px;
    outline: none; font-size: 0.92rem; line-height: 1.75;
    color: var(--text, #1e1b4b);
}
.ne-content:empty::before {
    content: attr(data-placeholder);
    color: var(--text-muted, #94a3b8);
    opacity: 0.5; pointer-events: none;
}

/* Notion-style content blocks */
.ne-content h1 {
    font-size: 1.8rem; font-weight: 800; margin: 1.2rem 0 0.6rem;
    letter-spacing: -0.5px; line-height: 1.3;
}
.ne-content h2 {
    font-size: 1.4rem; font-weight: 700; margin: 1rem 0 0.5rem;
    letter-spacing: -0.3px;
}
.ne-content h3 {
    font-size: 1.1rem; font-weight: 700; margin: 0.8rem 0 0.4rem;
}

.ne-content blockquote {
    border-left: 3px solid var(--primary, var(--accent, #7c5cfc));
    margin: 0.8rem 0; padding: 0.5rem 0 0.5rem 1.2rem;
    color: var(--text-muted, #64748b);
    font-style: italic; background: var(--bg-hover, rgba(124,92,252,0.04));
    border-radius: 0 10px 10px 0;
}

.ne-content pre, .ne-content .code-block {
    background: #1e1e2e; color: #cdd6f4;
    border-radius: 10px; padding: 1rem 1.2rem;
    margin: 0.8rem 0;
    font-family: 'JetBrains Mono', 'Fira Code', 'Cascadia Code', monospace;
    font-size: 0.82rem; line-height: 1.6;
    overflow-x: auto; white-space: pre-wrap;
    tab-size: 2;
}

.ne-content ul, .ne-content ol {
    margin: 0.5rem 0; padding-left: 1.5rem;
}
.ne-content li { margin-bottom: 0.2rem; }
.ne-content li::marker { color: var(--primary, var(--accent, #7c5cfc)); }

.ne-content hr {
    border: none; height: 2px; margin: 1.5rem 0;
    background: linear-gradient(90deg, transparent, var(--border, #e2e8f0), transparent);
}

.ne-content a { color: var(--primary, #7c5cfc); text-decoration: underline; }

/* ═══════════════ SLASH MENU ═══════════════ */
.ne-slash-menu {
    display: none; position: absolute; z-index: 700;
    background: var(--bg-card, #fff);
    border: 1px solid var(--border, #e2e8f0);
    border-radius: 12px; padding: 0.4rem;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    min-width: 200px;
}
.ne-slash-menu.show { display: block; }

.ne-slash-item {
    display: flex; align-items: center; gap: 0.7rem;
    padding: 0.5rem 0.8rem; border-radius: 8px;
    cursor: pointer; font-size: 0.82rem;
    color: var(--text, #1e1b4b);
    transition: background 0.12s;
}
.ne-slash-item:hover, .ne-slash-item.active {
    background: var(--bg-hover, #f5f3ff);
    color: var(--primary, #7c5cfc);
}
.ne-slash-item i { width: 20px; text-align: center; opacity: 0.6; }

@media (max-width: 768px) {
    .ne-page { padding: 1rem 1.2rem 2rem; }
    .ne-title { font-size: 1.4rem; }
    .ne-content h1 { font-size: 1.3rem; }
}
</style>

<script>
(function() {
    var BASE = '<?= base_url() ?>';
    var NOTE_ID = <?= $note->id ?>;
    var saveTimer = null;
    var currentColor = '<?= $cur_color ?>';
    var currentIcon = '<?= $note->icon ?>';
    var currentEmoji = '<?= $note->emoji ?>';
    var currentCover = '<?= $note->cover_image ?>';

    var noteTitle = document.getElementById('noteTitle');
    var noteContent = document.getElementById('noteContent');
    var saveStatus = document.getElementById('saveStatus');
    var colorDd = document.getElementById('colorDropdown');
    var iconDd = document.getElementById('iconDropdown');
    var notePage = document.getElementById('notePage');
    var titleIcon = document.getElementById('titleIcon');
    var titleEmoji = document.getElementById('titleEmoji');
    var slashMenu = document.getElementById('slashMenu');
    var toolbar = document.getElementById('toolbar');

    function doSave() {
        saveStatus.className = 'ne-save-status saving';
        saveStatus.innerHTML = '<i class="fas fa-sync fa-spin"></i> Kaydediliyor...';
        
        var fd = new FormData();
        fd.append('id', NOTE_ID);
        fd.append('title', noteTitle.value);
        fd.append('content', noteContent.innerHTML);
        fd.append('color', currentColor);
        fd.append('icon', currentIcon);
        fd.append('emoji', currentEmoji);
        fd.append('cover_image', currentCover);
        fd.append('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');

        fetch(BASE + 'notes/save', {
            method: 'POST',
            body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.ok) {
                saveStatus.innerHTML = '<i class="fas fa-check-circle"></i> Kaydedildi';
                saveStatus.className = 'ne-save-status saved';
                if (d.csrf_hash) CSRF_HASH = d.csrf_hash;
            } else {
                saveStatus.innerHTML = '<i class="fas fa-times-circle"></i> Hata';
                saveStatus.className = 'ne-save-status error';
            }
        })
        .catch(function() {
            saveStatus.innerHTML = '<i class="fas fa-times-circle"></i> Bağlantı hatası';
            saveStatus.className = 'ne-save-status error';
        });
    }

    noteTitle.addEventListener('input', scheduleSave);
    noteContent.addEventListener('input', scheduleSave);

    // ─── Floating Toolbar ───
    document.addEventListener('selectionchange', function() {
        var sel = window.getSelection();
        if (!sel.rangeCount || sel.isCollapsed || !noteContent.contains(sel.anchorNode)) {
            toolbar.classList.remove('show');
            return;
        }
        var range = sel.getRangeAt(0);
        var rect  = range.getBoundingClientRect();
        var parentRect = notePage.getBoundingClientRect();

        toolbar.classList.add('show');
        toolbar.style.top  = (rect.top - parentRect.top - toolbar.offsetHeight - 8) + 'px';
        toolbar.style.left = (rect.left - parentRect.left + rect.width / 2 - toolbar.offsetWidth / 2) + 'px';
    });

    // Toolbar commands
    toolbar.addEventListener('click', function(e) {
        var btn = e.target.closest('button');
        if (!btn) return;
        e.preventDefault();

        // Code block
        if (btn.id === 'btnCodeBlock') {
            document.execCommand('formatBlock', false, 'PRE');
            // Add class for styling
            var sel = window.getSelection();
            if (sel.anchorNode) {
                var pre = sel.anchorNode.closest ? sel.anchorNode.closest('pre') : sel.anchorNode.parentElement.closest('pre');
                if (pre) pre.classList.add('code-block');
            }
            scheduleSave();
            return;
        }

        // Link
        if (btn.dataset.cmd === 'createLink') {
            var url = prompt('URL gir:');
            if (url) document.execCommand('createLink', false, url);
            scheduleSave();
            return;
        }

        var cmd = btn.dataset.cmd;
        var val = btn.dataset.val || null;
        if (cmd) {
            document.execCommand(cmd, false, val);
            scheduleSave();
        }
    });

    // Color selects
    document.getElementById('textColorSel').addEventListener('change', function() {
        if (this.value) document.execCommand('foreColor', false, this.value);
        this.value = '';
        scheduleSave();
    });
    document.getElementById('bgColorSel').addEventListener('change', function() {
        if (this.value) document.execCommand('hiliteColor', false, this.value);
        this.value = '';
        scheduleSave();
    });

    // ─── Slash Command Menu ───
    noteContent.addEventListener('keydown', function(e) {
        if (slashActive) {
            var items = slashMenu.querySelectorAll('.ne-slash-item');
            var active = slashMenu.querySelector('.ne-slash-item.active');
            var idx = active ? Array.from(items).indexOf(active) : -1;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (active) active.classList.remove('active');
                idx = (idx + 1) % items.length;
                items[idx].classList.add('active');
                return;
            }
            if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (active) active.classList.remove('active');
                idx = (idx - 1 + items.length) % items.length;
                items[idx].classList.add('active');
                return;
            }
            if (e.key === 'Enter') {
                e.preventDefault();
                if (active) active.click();
                return;
            }
            if (e.key === 'Escape') {
                closeSlash();
                return;
            }
        }

        // Keyboard shortcuts
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            clearTimeout(saveTimer);
            doSave();
        }
    });

    noteContent.addEventListener('input', function(e) {
        // Check for slash at start of block
        var sel = window.getSelection();
        if (!sel.rangeCount) return;
        var node = sel.anchorNode;
        if (node && node.nodeType === 3) {
            var text = node.textContent;
            if (text === '/') {
                slashActive = true;
                slashRange = sel.getRangeAt(0).cloneRange();
                var rect = sel.getRangeAt(0).getBoundingClientRect();
                var parentRect = notePage.getBoundingClientRect();
                slashMenu.classList.add('show');
                slashMenu.style.top  = (rect.bottom - parentRect.top + 4) + 'px';
                slashMenu.style.left = (rect.left - parentRect.left) + 'px';
                // Reset active
                slashMenu.querySelectorAll('.ne-slash-item').forEach(function(i) { i.classList.remove('active'); });
                slashMenu.querySelector('.ne-slash-item').classList.add('active');
                return;
            }
        }
        if (slashActive) closeSlash();
    });

    function closeSlash() {
        slashActive = false;
        slashMenu.classList.remove('show');
    }

    slashMenu.addEventListener('click', function(e) {
        var item = e.target.closest('.ne-slash-item');
        if (!item) return;
        var type = item.dataset.type;

        // Remove the '/' character
        if (slashRange) {
            var sel = window.getSelection();
            var node = slashRange.startContainer;
            if (node && node.nodeType === 3 && node.textContent.indexOf('/') !== -1) {
                node.textContent = node.textContent.replace('/', '');
            }
        }

        switch (type) {
            case 'p':  document.execCommand('formatBlock', false, 'P'); break;
            case 'h1': document.execCommand('formatBlock', false, 'H1'); break;
            case 'h2': document.execCommand('formatBlock', false, 'H2'); break;
            case 'h3': document.execCommand('formatBlock', false, 'H3'); break;
            case 'ul': document.execCommand('insertUnorderedList'); break;
            case 'ol': document.execCommand('insertOrderedList'); break;
            case 'quote': document.execCommand('formatBlock', false, 'BLOCKQUOTE'); break;
            case 'code':
                document.execCommand('formatBlock', false, 'PRE');
                break;
            case 'todo':
                document.execCommand('insertHTML', false, '<ul class="ne-todo-list"><li><input type="checkbox" style="margin-right:8px;"> <span contenteditable="true">Yeni Görev</span></li></ul><p><br></p>');
                break;
            case 'page':
                fetch(BASE + 'notes/create/' + NOTE_ID, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.json())
                .then(d => {
                    if (d.ok) {
                        document.execCommand('insertHTML', false, '<a href="'+d.url+'" class="ne-page-link" contenteditable="false"><i class="fas fa-file-alt"></i> Yeni Alt Sayfa</a>&nbsp;');
                        scheduleSave();
                    }
                });
                break;
            case 'hr':
                document.execCommand('insertHTML', false, '<hr><p><br></p>');
                break;
        }
        closeSlash();
        scheduleSave();
        noteContent.focus();
    });

    // ─── Color Picker ───
    document.getElementById('btnColor').addEventListener('click', function(e) {
        e.stopPropagation();
        iconDd.classList.remove('show');
        colorDd.classList.toggle('show');
        var rect = this.getBoundingClientRect();
        var pRect = this.closest('.ne-header').getBoundingClientRect();
        colorDd.style.top  = (rect.bottom - pRect.top + 8) + 'px';
        colorDd.style.right = '0';
        colorDd.style.position = 'absolute';
    });

    colorDd.addEventListener('click', function(e) {
        var opt = e.target.closest('.ne-color-opt');
        if (!opt) return;
        currentColor = opt.dataset.color;
        notePage.style.background = opt.dataset.bg;
        colorDd.querySelectorAll('.ne-color-opt').forEach(function(o) { o.classList.remove('active'); });
        opt.classList.add('active');
        colorDd.classList.remove('show');
        scheduleSave();
    });

    // ─── Cover Image ───
    var coverArea = document.getElementById('coverArea');
    var btnAddCover = document.getElementById('btnAddCover');
    var btnChangeCover = document.getElementById('btnChangeCover');
    var btnRemoveCover = document.getElementById('btnRemoveCover');

    function updateCover(url) {
        currentCover = url;
        if (url) {
            coverArea.style.backgroundImage = 'url(' + url + ')';
            coverArea.style.display = 'block';
            if(btnAddCover) btnAddCover.style.display = 'none';
        } else {
            coverArea.style.display = 'none';
            if(btnAddCover) btnAddCover.style.display = 'inline-block';
        }
        scheduleSave();
    }

    if (btnAddCover) {
        btnAddCover.addEventListener('click', function() {
            var url = prompt("Kapak görseli URL'si girin (örn: https://source.unsplash.com/random/800x200):");
            if (url) updateCover(url);
        });
    }
    if (btnChangeCover) {
        btnChangeCover.addEventListener('click', function() {
            var url = prompt("Yeni kapak görseli URL'si:", currentCover);
            if (url !== null) updateCover(url);
        });
    }
    if (btnRemoveCover) {
        btnRemoveCover.addEventListener('click', function() { updateCover(''); });
    }

    // ─── Emoji ───
    var btnAddEmoji = document.getElementById('btnAddEmoji');
    if (btnAddEmoji) {
        btnAddEmoji.addEventListener('click', function() {
            var e = prompt("Bir emoji girin (örn: 🚀, 💡, 🎉):");
            if (e) {
                currentEmoji = e;
                titleEmoji.textContent = e;
                titleEmoji.style.display = 'inline-block';
                titleIcon.style.display = 'none';
                btnAddEmoji.style.display = 'none';
                scheduleSave();
            }
        });
    }

    // ─── History ───
    document.getElementById('btnHistory').addEventListener('click', function() {
        var hBody = document.getElementById('historyBody');
        hBody.innerHTML = 'Yükleniyor...';
        var myModal = new bootstrap.Modal(document.getElementById('historyModal'));
        myModal.show();
        
        fetch(BASE + 'notes/history/' + NOTE_ID, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(d => {
            if (d.ok && d.history.length > 0) {
                var html = '';
                d.history.forEach(function(h) {
                    html += '<div style="border-bottom:1px solid var(--border);padding:10px 0;">';
                    html += '<strong>' + new Date(h.created_at).toLocaleString('tr-TR') + '</strong>';
                    html += '<div style="background:rgba(0,0,0,0.03);padding:10px;margin-top:5px;border-radius:6px;max-height:150px;overflow-y:auto;">' + h.content + '</div>';
                    html += '<button class="ne-btn" style="margin-top:5px;color:var(--primary);" onclick="restoreHistory(this)" data-content="'+encodeURIComponent(h.content)+'"><i class="fas fa-undo"></i> Bu Sürümü Yükle</button>';
                    html += '</div>';
                });
                hBody.innerHTML = html;
            } else {
                hBody.innerHTML = 'Geçmiş versiyon bulunamadı.';
            }
        });
    });

    window.restoreHistory = function(btn) {
        if (confirm("Bu sürümü yüklemek istediğinize emin misiniz?")) {
            var c = decodeURIComponent(btn.dataset.content);
            noteContent.innerHTML = c;
            scheduleSave();
            bootstrap.Modal.getInstance(document.getElementById('historyModal')).hide();
        }
    };

    // ─── Icon Picker ───
    var btnIcon = document.getElementById('btnIcon');
    if (btnIcon) {
        btnIcon.addEventListener('click', function(e) {
            e.stopPropagation();
            colorDd.classList.remove('show');
            iconDd.classList.toggle('show');
            var rect = this.getBoundingClientRect();
            var pRect = this.closest('.ne-header').getBoundingClientRect();
            iconDd.style.top  = (rect.bottom - pRect.top + 8) + 'px';
            iconDd.style.right = '0';
            iconDd.style.position = 'absolute';
        });
    }

    function openIconPickerOnTitle(e) {
        e.stopPropagation();
        colorDd.classList.remove('show');
        iconDd.classList.toggle('show');
        var rect = this.getBoundingClientRect();
        var pRect = notePage.getBoundingClientRect();
        iconDd.style.top  = (rect.bottom - pRect.top + 8) + 'px';
        iconDd.style.left = (rect.left - pRect.left) + 'px';
        iconDd.style.position = 'absolute';
    }

    if (titleIcon) titleIcon.addEventListener('click', openIconPickerOnTitle);
    if (titleEmoji) titleEmoji.addEventListener('click', openIconPickerOnTitle);

    iconDd.addEventListener('click', function(e) {
        var opt = e.target.closest('.ne-icon-opt');
        if (!opt) return;
        currentIcon = opt.dataset.icon;
        currentEmoji = ''; // reset emoji
        titleIcon.innerHTML = '<i class="fas ' + currentIcon + '"></i>';
        titleIcon.style.display = 'inline-block';
        titleEmoji.style.display = 'none';
        if (btnAddEmoji) btnAddEmoji.style.display = 'inline-block';
        
        iconDd.querySelectorAll('.ne-icon-opt').forEach(function(o) { o.classList.remove('active'); });
        opt.classList.add('active');
        iconDd.classList.remove('show');
        scheduleSave();
    });

    // ─── Pin Toggle ───
    document.getElementById('btnPin').addEventListener('click', function() {
        var btn = this;
        fetch(BASE + 'notes/pin/' + NOTE_ID, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.ok) {
                var icon = btn.querySelector('i');
                icon.classList.toggle('pinned', d.pinned);
            }
        });
    });

    // Click outside to close dropdowns
    document.addEventListener('click', function(e) {
        if (!colorDd.contains(e.target) && !e.target.closest('#btnColor')) colorDd.classList.remove('show');
        if (!iconDd.contains(e.target) && !e.target.closest('#btnIcon') && !e.target.closest('#titleIcon') && !e.target.closest('#titleEmoji')) iconDd.classList.remove('show');
    });

    // ─── Tab key in code blocks ───
    noteContent.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            var sel = window.getSelection();
            if (sel.anchorNode) {
                var pre = sel.anchorNode.closest ? sel.anchorNode.closest('pre') : (sel.anchorNode.parentElement ? sel.anchorNode.parentElement.closest('pre') : null);
                if (pre) {
                    e.preventDefault();
                    document.execCommand('insertText', false, '  ');
                }
            }
        }
    });

    // Paste as plain text in code blocks
    noteContent.addEventListener('paste', function(e) {
        var sel = window.getSelection();
        if (sel.anchorNode) {
            var pre = sel.anchorNode.closest ? sel.anchorNode.closest('pre') : (sel.anchorNode.parentElement ? sel.anchorNode.parentElement.closest('pre') : null);
            if (pre) {
                e.preventDefault();
                var text = (e.clipboardData || window.clipboardData).getData('text/plain');
                document.execCommand('insertText', false, text);
            }
        }
    });

    // Save before leaving
    window.addEventListener('beforeunload', function() {
        if (saveTimer) { clearTimeout(saveTimer); doSave(); }
    });
})();
</script>
