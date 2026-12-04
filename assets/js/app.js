/**
 * Modern Resume Maker — app.js
 * Handles: Steps, Form entries, Live preview, Auth, Save/Load
 */

'use strict';

// ══════════════════════════════════════════════════════════════
//  STATE
// ══════════════════════════════════════════════════════════════
let currentStep = 0;
let photoDataUrl = null;

const state = {
    edu:    [],   // education entries
    skills: [],   // skill entries
    exp:    [],   // experience entries
    proj:   [],   // project entries
    ach:    []    // achievement entries
};

// ══════════════════════════════════════════════════════════════
//  STEPS
// ══════════════════════════════════════════════════════════════
function goStep(n) {
    const panes = document.querySelectorAll('.step-pane');
    const btns  = document.querySelectorAll('.step-btn');
    const total = panes.length;

    if (n < 0 || n >= total) return;

    panes.forEach((p, i) => p.classList.toggle('active', i === n));
    btns.forEach((b, i) => {
        b.classList.toggle('active', i === n);
        b.classList.toggle('done',   i < n);
    });

    currentStep = n;
    document.getElementById('stepNum').textContent = n + 1;
    document.getElementById('prevBtn').style.display = n === 0 ? 'none' : 'inline-flex';
    document.getElementById('nextBtn').textContent   = n === total - 1 ? '✓ Done' : 'Next →';
}

function changeStep(dir) {
    goStep(currentStep + dir);
}

// ══════════════════════════════════════════════════════════════
//  INLINE FORMS
// ══════════════════════════════════════════════════════════════
function openInlineForm(id) {
    document.getElementById(id).classList.add('open');
}

function closeInlineForm(id) {
    document.getElementById(id).classList.remove('open');
}

// ══════════════════════════════════════════════════════════════
//  PHOTO
// ══════════════════════════════════════════════════════════════
function handlePhoto(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => {
        photoDataUrl = ev.target.result;
        const preview = document.getElementById('photoPreview');
        preview.innerHTML = `<img src="${photoDataUrl}" alt="Profile photo"/>`;
        updateResume();
    };
    reader.readAsDataURL(file);
}

// ══════════════════════════════════════════════════════════════
//  ENTRY RENDERERS
// ══════════════════════════════════════════════════════════════
function renderEntries(list, containerId, titleFn, subFn, removeFn) {
    const container = document.getElementById(containerId);
    if (!container) return;

    container.innerHTML = list.map((item, i) => `
        <div class="entry-card">
            <div class="entry-card-title">${esc(titleFn(item))}</div>
            <div class="entry-card-sub">${esc(subFn(item))}</div>
            <div class="entry-card-actions">
                <button class="entry-remove-btn" onclick="${removeFn}(${i})" title="Remove">✕</button>
            </div>
        </div>
    `).join('');
}

// ── Education ────────────────────────────────────────────────
function saveEdu() {
    const degree      = val('edu_degree');
    const institution = val('edu_institution');
    if (!degree || !institution) return showToast('Please fill required fields.', true);

    state.edu.push({
        degree,
        institution,
        board:        val('edu_board'),
        passing_year: val('edu_year'),
        result:       val('edu_gpa')
    });

    clearFields(['edu_degree','edu_institution','edu_board','edu_year','edu_gpa']);
    closeInlineForm('eduForm');
    refreshEduList();
    updateResume();
}

function removeEdu(i) {
    state.edu.splice(i, 1);
    refreshEduList();
    updateResume();
}

function refreshEduList() {
    renderEntries(
        state.edu, 'eduList',
        e => e.degree,
        e => `${e.institution}${e.passing_year ? ' · ' + e.passing_year : ''}${e.result ? ' · ' + e.result : ''}`,
        'removeEdu'
    );
}

// ── Skills ───────────────────────────────────────────────────
function saveSkill() {
    const skill_name = val('skill_name');
    if (!skill_name) return showToast('Please enter a skill name.', true);

    const checkedLevel = document.querySelector('input[name="slevel"]:checked');
    const skill_level  = checkedLevel ? parseInt(checkedLevel.value) : 70;

    state.skills.push({
        skill_name,
        category:    document.getElementById('skill_cat').value,
        skill_level
    });

    clearFields(['skill_name']);
    document.getElementById('skill_cat').value = 'Technical';
    document.getElementById('sl3').checked = true; // reset to Advanced
    closeInlineForm('skillForm');
    refreshSkillList();
    updateResume();
}

function removeSkill(i) {
    state.skills.splice(i, 1);
    refreshSkillList();
    updateResume();
}

function refreshSkillList() {
    renderEntries(
        state.skills, 'skillList',
        s => s.skill_name,
        s => `${s.category} · ${levelLabel(s.skill_level)}`,
        'removeSkill'
    );
}

function levelLabel(v) {
    if (v <= 20) return 'Beginner';
    if (v <= 45) return 'Intermediate';
    if (v <= 70) return 'Advanced';
    return 'Expert';
}

// ── Experience ───────────────────────────────────────────────
function saveExp() {
    const job_title    = val('exp_title');
    const company_name = val('exp_company');
    if (!job_title || !company_name) return showToast('Please fill required fields.', true);

    state.exp.push({
        job_title,
        company_name,
        duration:    val('exp_duration'),
        description: val('exp_desc')
    });

    clearFields(['exp_title','exp_company','exp_duration','exp_desc']);
    closeInlineForm('expForm');
    refreshExpList();
    updateResume();
}

function removeExp(i) {
    state.exp.splice(i, 1);
    refreshExpList();
    updateResume();
}

function refreshExpList() {
    renderEntries(
        state.exp, 'expList',
        e => e.job_title,
        e => `${e.company_name}${e.duration ? ' · ' + e.duration : ''}`,
        'removeExp'
    );
}

// ── Projects ─────────────────────────────────────────────────
function saveProj() {
    const project_title = val('proj_title');
    if (!project_title) return showToast('Please enter a project title.', true);

    state.proj.push({
        project_title,
        technology:  val('proj_tech'),
        description: val('proj_desc')
    });

    clearFields(['proj_title','proj_tech','proj_desc']);
    closeInlineForm('projForm');
    refreshProjList();
    updateResume();
}

function removeProj(i) {
    state.proj.splice(i, 1);
    refreshProjList();
    updateResume();
}

function refreshProjList() {
    renderEntries(
        state.proj, 'projList',
        p => p.project_title,
        p => p.technology || 'Project',
        'removeProj'
    );
}

// ── Achievements ─────────────────────────────────────────────
function saveAch() {
    const title = val('ach_title');
    if (!title) return showToast('Please enter a title.', true);

    state.ach.push({
        title,
        description: val('ach_desc')
    });

    clearFields(['ach_title','ach_desc']);
    closeInlineForm('achForm');
    refreshAchList();
    updateResume();
}

function removeAch(i) {
    state.ach.splice(i, 1);
    refreshAchList();
    updateResume();
}

function refreshAchList() {
    renderEntries(
        state.ach, 'achList',
        a => a.title,
        a => a.description || 'Achievement',
        'removeAch'
    );
}

// ══════════════════════════════════════════════════════════════
//  LIVE RESUME UPDATE
// ══════════════════════════════════════════════════════════════
function updateResume() {
    const name      = val('p_name')      || 'Your Name';
    const title     = val('p_title')     || 'Job Title';
    const phone     = val('p_phone');
    const email     = val('p_email');
    const address   = val('p_address');
    const linkedin  = val('p_linkedin');
    const github    = val('p_github');
    const website   = val('p_website');
    const objective = val('p_objective');

    // Header
    setText('r_name',  name);
    setText('r_title', title);

    // Photo
    const photoEl = document.getElementById('r_photo');
    if (photoDataUrl) {
        photoEl.innerHTML = `<img src="${photoDataUrl}" alt="Profile"/>`;
        photoEl.style.fontSize = '';
    } else {
        const initials = name.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase();
        photoEl.innerHTML  = initials || '👤';
        photoEl.style.fontSize = initials ? '20px' : '28px';
    }

    // Contact items
    const contacts = [];
    if (phone)   contacts.push({ icon: '📞', text: phone });
    if (email)   contacts.push({ icon: '✉', text: email });
    if (address) contacts.push({ icon: '📍', text: address });
    if (linkedin)contacts.push({ icon: '🔗', text: linkedin });
    if (github)  contacts.push({ icon: '💻', text: github });
    if (website) contacts.push({ icon: '🌐', text: website });

    setHtml('r_contact_items',
        contacts.length
            ? contacts.map(c => `<div class="r-contact-item"><span class="r-icon">${c.icon}</span><span>${esc(c.text)}</span></div>`).join('')
            : '<div class="r-placeholder-text">Fill in the form →</div>'
    );

    // Skills
    setHtml('r_skills_items',
        state.skills.length
            ? state.skills.map(s => `
                <div class="r-skill-item">
                    <div class="r-skill-name">
                        <span>${esc(s.skill_name)}</span>
                        <span class="r-skill-level-text">${levelLabel(s.skill_level)}</span>
                    </div>
                    <div class="r-skill-bar-bg">
                        <div class="r-skill-bar" style="width:${s.skill_level}%"></div>
                    </div>
                </div>`).join('')
            : '<div class="r-placeholder-text">Add skills →</div>'
    );

    // Objective
    toggleSection('r_objective_block', !!objective);
    if (objective) setText('r_objective_text', objective);

    // Education
    toggleSection('r_edu_section', state.edu.length > 0);
    setHtml('r_edu_items', state.edu.map(e => `
        <div class="r-entry">
            <div class="r-entry-header">
                <div class="r-entry-title">${esc(e.degree)}</div>
                <div class="r-entry-date">${esc(e.passing_year)}</div>
            </div>
            <div class="r-entry-sub">${esc(e.institution)}${e.board ? ' · ' + esc(e.board) : ''}</div>
            ${e.result ? `<div class="r-entry-sub">Result: ${esc(e.result)}</div>` : ''}
        </div>`).join(''));

    // Experience
    toggleSection('r_exp_section', state.exp.length > 0);
    setHtml('r_exp_items', state.exp.map(e => `
        <div class="r-entry">
            <div class="r-entry-header">
                <div class="r-entry-title">${esc(e.job_title)}</div>
                <div class="r-entry-date">${esc(e.duration)}</div>
            </div>
            <div class="r-entry-sub">${esc(e.company_name)}</div>
            ${e.description ? `<div class="r-entry-desc">${esc(e.description)}</div>` : ''}
        </div>`).join(''));

    // Projects
    toggleSection('r_proj_section', state.proj.length > 0);
    setHtml('r_proj_items', state.proj.map(p => `
        <div class="r-entry">
            <div class="r-entry-title">${esc(p.project_title)}</div>
            ${p.technology ? `<div class="r-entry-tags">${p.technology.split(',').map(t => `<span class="r-tag">${esc(t.trim())}</span>`).join('')}</div>` : ''}
            ${p.description ? `<div class="r-entry-desc">${esc(p.description)}</div>` : ''}
        </div>`).join(''));

    // Achievements
    toggleSection('r_ach_section', state.ach.length > 0);
    setHtml('r_ach_items', state.ach.map(a => `
        <div class="r-achievement">
            ${esc(a.title)}${a.description ? ` — <span style="color:#64748b;font-size:9.5px">${esc(a.description)}</span>` : ''}
        </div>`).join(''));

    // Placeholder
    const hasContent = objective || phone || email || state.edu.length || state.exp.length || state.proj.length || state.ach.length;
    toggleSection('r_placeholder', !hasContent);
}

// ══════════════════════════════════════════════════════════════
//  LOAD SAVED DATA (from PHP session)
// ══════════════════════════════════════════════════════════════
function loadSavedData(data) {
    if (!data) return;

    // Personal info
    const p = data.personal || {};
    setVal('p_name',      p.full_name    || '');
    setVal('p_title',     p.job_title    || '');
    setVal('p_phone',     p.phone        || '');
    setVal('p_email',     p.email        || '');
    setVal('p_address',   p.address      || '');
    setVal('p_linkedin',  p.linkedin     || '');
    setVal('p_github',    p.github       || '');
    setVal('p_website',   p.website      || '');
    setVal('p_objective', p.objective    || '');

    // Photo
    if (p.profile_image) {
        photoDataUrl = p.profile_image;
        const preview = document.getElementById('photoPreview');
        if (preview) preview.innerHTML = `<img src="${photoDataUrl}" alt="Profile"/>`;
    }

    // Arrays
    state.edu    = data.education    || [];
    state.skills = data.skills       || [];
    state.exp    = data.experience   || [];
    state.proj   = data.projects     || [];
    state.ach    = data.achievements || [];

    // Normalize skills
    state.skills = state.skills.map(s => ({
        skill_name:  s.skill_name,
        category:    s.category,
        skill_level: parseInt(s.skill_level) || 70
    }));

    refreshEduList();
    refreshSkillList();
    refreshExpList();
    refreshProjList();
    refreshAchList();
    updateResume();
}

// ══════════════════════════════════════════════════════════════
//  SAVE TO SERVER
// ══════════════════════════════════════════════════════════════
async function saveResume() {
    const saveBtn = document.getElementById('saveBtn');
    const saveStatus = document.getElementById('saveStatus');
    if (saveBtn) { saveBtn.textContent = '⏳ Saving...'; saveBtn.disabled = true; }
    if (saveStatus) { saveStatus.textContent = 'Saving...'; saveStatus.className = 'save-status saving'; }

    const payload = {
        personal: {
            full_name:     val('p_name'),
            job_title:     val('p_title'),
            phone:         val('p_phone'),
            email:         val('p_email'),
            address:       val('p_address'),
            linkedin:      val('p_linkedin'),
            github:        val('p_github'),
            website:       val('p_website'),
            objective:     val('p_objective'),
            profile_image: photoDataUrl || ''
        },
        education:    state.edu,
        skills:       state.skills,
        experience:   state.exp,
        projects:     state.proj,
        achievements: state.ach
    };

    try {
        const response = await fetch('actions/save_resume.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const result = await response.json();

        if (result.success) {
            showToast('Resume saved!');
            if (saveStatus) { saveStatus.textContent = 'All changes saved'; saveStatus.className = 'save-status saved'; }
        } else {
            showToast(result.error || 'Save failed.', true);
            if (saveStatus) saveStatus.textContent = 'Save failed';
        }
    } catch (err) {
        showToast('Network error. Check your connection.', true);
    } finally {
        if (saveBtn) { saveBtn.textContent = '💾 Save'; saveBtn.disabled = false; }
    }
}

// ══════════════════════════════════════════════════════════════
//  AUTH
// ══════════════════════════════════════════════════════════════
function showAuthModal() {
    const overlay = document.getElementById('authModal');
    if (overlay) overlay.style.display = 'flex';
}

function switchTab(tab) {
    document.querySelectorAll('.modal-tab').forEach((t, i) => {
        t.classList.toggle('active', (tab === 'login' && i === 0) || (tab === 'register' && i === 1));
    });
    document.getElementById('loginForm').classList.toggle('active',    tab === 'login');
    document.getElementById('registerForm').classList.toggle('active', tab === 'register');
    clearAuthMessages();
}

function clearAuthMessages() {
    document.getElementById('authError').style.display   = 'none';
    document.getElementById('authSuccess').style.display = 'none';
}

function showAuthError(msg) {
    const el = document.getElementById('authError');
    el.textContent = msg;
    el.style.display = 'block';
    document.getElementById('authSuccess').style.display = 'none';
}

function showAuthSuccess(msg) {
    const el = document.getElementById('authSuccess');
    el.textContent = msg;
    el.style.display = 'block';
    document.getElementById('authError').style.display = 'none';
}

async function doLogin() {
    const email    = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPass').value;
    if (!email || !password) return showAuthError('Please fill in all fields.');

    const form = new FormData();
    form.append('email', email);
    form.append('password', password);

    try {
        const response = await fetch('actions/login.php', { method: 'POST', body: form });
        const result   = await response.json();
        if (result.success) {
            showAuthSuccess('Signing you in...');
            setTimeout(() => location.reload(), 600);
        } else {
            showAuthError(result.error || 'Login failed.');
        }
    } catch (e) {
        showAuthError('Network error.');
    }
}

async function doRegister() {
    const name     = document.getElementById('regName').value.trim();
    const email    = document.getElementById('regEmail').value.trim();
    const password = document.getElementById('regPass').value;
    if (!name || !email || !password) return showAuthError('Please fill in all fields.');
    if (password.length < 6) return showAuthError('Password must be at least 6 characters.');

    const form = new FormData();
    form.append('name', name);
    form.append('email', email);
    form.append('password', password);

    try {
        const response = await fetch('actions/register.php', { method: 'POST', body: form });
        const result   = await response.json();
        if (result.success) {
            showAuthSuccess('Account created! Loading...');
            setTimeout(() => location.reload(), 700);
        } else {
            showAuthError(result.error || 'Registration failed.');
        }
    } catch (e) {
        showAuthError('Network error.');
    }
}

function skipAuth() {
    const overlay = document.getElementById('authModal');
    if (overlay) overlay.style.display = 'none';
    showToast('Continuing as guest. Changes won\'t be saved.');
}

// ══════════════════════════════════════════════════════════════
//  CLEAR ALL
// ══════════════════════════════════════════════════════════════
function clearResume() {
    if (!confirm('Clear all resume data? This cannot be undone.')) return;

    ['p_name','p_title','p_phone','p_email','p_address','p_linkedin','p_github','p_website','p_objective']
        .forEach(id => setVal(id, ''));

    state.edu = []; state.skills = []; state.exp = []; state.proj = []; state.ach = [];
    photoDataUrl = null;

    const preview = document.getElementById('photoPreview');
    if (preview) { preview.innerHTML = '📷'; }

    refreshEduList(); refreshSkillList(); refreshExpList(); refreshProjList(); refreshAchList();
    updateResume();
    showToast('Resume cleared.');
}

// ══════════════════════════════════════════════════════════════
//  TOAST
// ══════════════════════════════════════════════════════════════
let toastTimer = null;
function showToast(msg, isError = false) {
    const t = document.getElementById('toast');
    if (!t) return;
    t.textContent = msg;
    t.classList.toggle('error', isError);
    t.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => t.classList.remove('show'), 2800);
}

// ══════════════════════════════════════════════════════════════
//  HELPERS
// ══════════════════════════════════════════════════════════════
function val(id) {
    const el = document.getElementById(id);
    return el ? el.value.trim() : '';
}

function setVal(id, v) {
    const el = document.getElementById(id);
    if (el) el.value = v;
}

function setText(id, text) {
    const el = document.getElementById(id);
    if (el) el.textContent = text;
}

function setHtml(id, html) {
    const el = document.getElementById(id);
    if (el) el.innerHTML = html;
}

function toggleSection(id, show) {
    const el = document.getElementById(id);
    if (el) el.style.display = show ? '' : 'none';
}

function clearFields(ids) {
    ids.forEach(id => setVal(id, ''));
}

function esc(s) {
    if (!s) return '';
    return String(s)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

// ══════════════════════════════════════════════════════════════
//  INIT
// ══════════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', () => {
    goStep(0);
    updateResume();
});
