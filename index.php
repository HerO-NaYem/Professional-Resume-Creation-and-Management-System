<?php
// index.php — Main entry point
// ─────────────────────────────────────────────
require_once 'config.php';

$pageTitle = 'Modern Resume Maker';

// If user is logged in, load their saved resume data
$resumeData = [];
if (isLoggedIn()) {
    $conn = getDB();
    $uid  = (int)$_SESSION['user_id'];

    // Get resume row (or create one)
    $res = $conn->query("SELECT * FROM resumes WHERE user_id = $uid LIMIT 1");
    if ($res->num_rows === 0) {
        $conn->query("INSERT INTO resumes (user_id) VALUES ($uid)");
        $_SESSION['resume_id'] = $conn->insert_id;
    } else {
        $row = $res->fetch_assoc();
        $_SESSION['resume_id'] = $row['id'];
        $resumeData['personal'] = $row;
    }

    $rid = (int)$_SESSION['resume_id'];

    // Load related data
    $resumeData['education']    = $conn->query("SELECT * FROM education    WHERE resume_id=$rid ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);
    $resumeData['skills']       = $conn->query("SELECT * FROM skills       WHERE resume_id=$rid ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);
    $resumeData['experience']   = $conn->query("SELECT * FROM experience   WHERE resume_id=$rid ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);
    $resumeData['projects']     = $conn->query("SELECT * FROM projects     WHERE resume_id=$rid ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);
    $resumeData['achievements'] = $conn->query("SELECT * FROM achievements WHERE resume_id=$rid ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);

    $conn->close();
}

// Include header (outputs <html><head>...<body><topbar>)
include 'includes/header.php';
?>

<!-- ── Auth Modal (shown only when NOT logged in) ── -->
<?php if (!isLoggedIn()): ?>
    <?php include 'includes/auth_modal.php'; ?>
<?php endif; ?>

<!-- ════════════════════════════════════════════════
     MAIN LAYOUT
════════════════════════════════════════════════ -->
<div class="main">

    <!-- ── LEFT: Form Panel ── -->
    <div class="form-panel">

        <!-- Step tabs -->
        <div class="steps-nav">
            <div class="steps-scroll" id="stepsNav">
                <button class="step-btn active" onclick="goStep(0)">👤 Personal</button>
                <button class="step-btn"        onclick="goStep(1)">🎯 Objective</button>
                <button class="step-btn"        onclick="goStep(2)">🎓 Education</button>
                <button class="step-btn"        onclick="goStep(3)">⚡ Skills</button>
                <button class="step-btn"        onclick="goStep(4)">💼 Experience</button>
                <button class="step-btn"        onclick="goStep(5)">🚀 Projects</button>
                <button class="step-btn"        onclick="goStep(6)">🏆 Achievements</button>
            </div>
        </div>

        <!-- Form content -->
        <div class="form-content">

            <!-- ── Step 0: Personal Info ── -->
            <div class="step-pane active" id="step0">
                <div class="pane-title">Personal Information</div>
                <div class="pane-sub">Your basic contact and identity details</div>

                <div class="photo-upload-area" onclick="document.getElementById('photoInput').click()">
                    <input type="file" id="photoInput" accept="image/*" onchange="handlePhoto(event)"/>
                    <div class="photo-preview" id="photoPreview">📷</div>
                    <div class="photo-hint">Click to upload profile photo</div>
                </div>

                <div class="field">
                    <label>Full Name <span class="req">*</span></label>
                    <input type="text" id="p_name" placeholder="Sony" oninput="updateResume()"/>
                </div>
                <div class="field">
                    <label>Job Title / Role</label>
                    <input type="text" id="p_title" placeholder="e.g. Full Stack Developer" oninput="updateResume()"/>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label>Phone</label>
                        <input type="text" id="p_phone" placeholder="+88011445566" oninput="updateResume()"/>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="email" id="p_email" placeholder="admin@gmail.com" oninput="updateResume()"/>
                    </div>
                </div>
                <div class="field">
                    <label>Address</label>
                    <input type="text" id="p_address" placeholder="City, Country" oninput="updateResume()"/>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label>LinkedIn</label>
                        <input type="text" id="p_linkedin" placeholder="linkedin.com/in/..." oninput="updateResume()"/>
                    </div>
                    <div class="field">
                        <label>GitHub</label>
                        <input type="text" id="p_github" placeholder="github.com/..." oninput="updateResume()"/>
                    </div>
                </div>
                <div class="field">
                    <label>Website / Portfolio</label>
                    <input type="text" id="p_website" placeholder="yoursite.com" oninput="updateResume()"/>
                </div>
            </div>

            <!-- ── Step 1: Career Objective ── -->
            <div class="step-pane" id="step1">
                <div class="pane-title">Career Objective</div>
                <div class="pane-sub">A professional summary (2–4 sentences)</div>
                <div class="field">
                    <label>Professional Summary</label>
                    <textarea id="p_objective" rows="6"
                        placeholder="e.g. Motivated software engineer with 3+ years of experience building scalable web applications. Passionate about clean code and performance. Seeking a challenging role at an innovative company."
                        oninput="updateResume()"></textarea>
                </div>
            </div>

            <!-- ── Step 2: Education ── -->
            <div class="step-pane" id="step2">
                <div class="pane-title">Education</div>
                <div class="pane-sub">Add your academic qualifications</div>

                <div class="entries-list" id="eduList"></div>

                <div class="inline-form" id="eduForm">
                    <div class="field">
                        <label>Degree / Qualification <span class="req">*</span></label>
                        <input type="text" id="edu_degree" placeholder="e.g. B.Sc. Computer Science"/>
                    </div>
                    <div class="field">
                        <label>Institution <span class="req">*</span></label>
                        <input type="text" id="edu_institution" placeholder="e.g. MIT"/>
                    </div>
                    <div class="field">
                        <label>Board / University</label>
                        <input type="text" id="edu_board" placeholder="e.g. State University Board"/>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label>Passing Year</label>
                            <input type="text" id="edu_year" placeholder="2024"/>
                        </div>
                        <div class="field">
                            <label>GPA / CGPA / Result</label>
                            <input type="text" id="edu_gpa" placeholder="3.8 / 4.0"/>
                        </div>
                    </div>
                    <div class="inline-form-actions">
                        <button class="btn-sm btn-sm-primary" onclick="saveEdu()">Add</button>
                        <button class="btn-sm btn-sm-cancel"  onclick="closeInlineForm('eduForm')">Cancel</button>
                    </div>
                </div>
                <button class="add-btn" onclick="openInlineForm('eduForm')">＋ Add Education</button>
            </div>

            <!-- ── Step 3: Skills ── -->
            <div class="step-pane" id="step3">
                <div class="pane-title">Skills</div>
                <div class="pane-sub">Technical, soft, and language skills</div>

                <div class="entries-list" id="skillList"></div>

                <div class="inline-form" id="skillForm">
                    <div class="field">
                        <label>Skill Name <span class="req">*</span></label>
                        <input type="text" id="skill_name" placeholder="e.g. JavaScript"/>
                    </div>
                    <div class="field">
                        <label>Category</label>
                        <select id="skill_cat">
                            <option value="Technical">Technical</option>
                            <option value="Soft Skill">Soft Skill</option>
                            <option value="Language">Language</option>
                            <option value="Tool">Tool / Software</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Proficiency Level</label>
                        <div class="skill-level-row">
                            <input type="radio" name="slevel" id="sl1" value="20" class="level-opt"/>
                            <label for="sl1" class="level-label">Beginner</label>
                            <input type="radio" name="slevel" id="sl2" value="45" class="level-opt"/>
                            <label for="sl2" class="level-label">Intermediate</label>
                            <input type="radio" name="slevel" id="sl3" value="70" class="level-opt" checked/>
                            <label for="sl3" class="level-label">Advanced</label>
                            <input type="radio" name="slevel" id="sl4" value="95" class="level-opt"/>
                            <label for="sl4" class="level-label">Expert</label>
                        </div>
                    </div>
                    <div class="inline-form-actions">
                        <button class="btn-sm btn-sm-primary" onclick="saveSkill()">Add</button>
                        <button class="btn-sm btn-sm-cancel"  onclick="closeInlineForm('skillForm')">Cancel</button>
                    </div>
                </div>
                <button class="add-btn" onclick="openInlineForm('skillForm')">＋ Add Skill</button>
            </div>

            <!-- ── Step 4: Work Experience ── -->
            <div class="step-pane" id="step4">
                <div class="pane-title">Work Experience</div>
                <div class="pane-sub">Your professional work history</div>

                <div class="entries-list" id="expList"></div>

                <div class="inline-form" id="expForm">
                    <div class="field">
                        <label>Job Title <span class="req">*</span></label>
                        <input type="text" id="exp_title" placeholder="e.g. Frontend Developer"/>
                    </div>
                    <div class="field">
                        <label>Company Name <span class="req">*</span></label>
                        <input type="text" id="exp_company" placeholder="e.g. Google"/>
                    </div>
                    <div class="field">
                        <label>Duration</label>
                        <input type="text" id="exp_duration" placeholder="e.g. Jan 2022 – Present"/>
                    </div>
                    <div class="field">
                        <label>Responsibilities</label>
                        <textarea id="exp_desc" rows="3" placeholder="Key responsibilities and achievements..."></textarea>
                    </div>
                    <div class="inline-form-actions">
                        <button class="btn-sm btn-sm-primary" onclick="saveExp()">Add</button>
                        <button class="btn-sm btn-sm-cancel"  onclick="closeInlineForm('expForm')">Cancel</button>
                    </div>
                </div>
                <button class="add-btn" onclick="openInlineForm('expForm')">＋ Add Experience</button>
            </div>

            <!-- ── Step 5: Projects ── -->
            <div class="step-pane" id="step5">
                <div class="pane-title">Projects</div>
                <div class="pane-sub">Academic or personal projects</div>

                <div class="entries-list" id="projList"></div>

                <div class="inline-form" id="projForm">
                    <div class="field">
                        <label>Project Title <span class="req">*</span></label>
                        <input type="text" id="proj_title" placeholder="e.g. E-Commerce Platform"/>
                    </div>
                    <div class="field">
                        <label>Technologies Used</label>
                        <input type="text" id="proj_tech" placeholder="e.g. React, Node.js, MongoDB"/>
                    </div>
                    <div class="field">
                        <label>Description</label>
                        <textarea id="proj_desc" rows="3" placeholder="What did you build and what problem did it solve?"></textarea>
                    </div>
                    <div class="inline-form-actions">
                        <button class="btn-sm btn-sm-primary" onclick="saveProj()">Add</button>
                        <button class="btn-sm btn-sm-cancel"  onclick="closeInlineForm('projForm')">Cancel</button>
                    </div>
                </div>
                <button class="add-btn" onclick="openInlineForm('projForm')">＋ Add Project</button>
            </div>

            <!-- ── Step 6: Achievements ── -->
            <div class="step-pane" id="step6">
                <div class="pane-title">Achievements &amp; Certifications</div>
                <div class="pane-sub">Awards, certifications, and notable accomplishments</div>

                <div class="entries-list" id="achList"></div>

                <div class="inline-form" id="achForm">
                    <div class="field">
                        <label>Title <span class="req">*</span></label>
                        <input type="text" id="ach_title" placeholder="e.g. AWS Certified Solutions Architect"/>
                    </div>
                    <div class="field">
                        <label>Description / Issuer</label>
                        <textarea id="ach_desc" rows="2" placeholder="Brief detail..."></textarea>
                    </div>
                    <div class="inline-form-actions">
                        <button class="btn-sm btn-sm-primary" onclick="saveAch()">Add</button>
                        <button class="btn-sm btn-sm-cancel"  onclick="closeInlineForm('achForm')">Cancel</button>
                    </div>
                </div>
                <button class="add-btn" onclick="openInlineForm('achForm')">＋ Add Achievement</button>
            </div>

        </div><!-- end .form-content -->

        <!-- Step navigation footer -->
        <div class="form-footer">
            <div class="step-indicator">Step <span id="stepNum">1</span> of 7</div>
            <div style="display:flex; gap:8px;">
                <button class="btn btn-outline" id="prevBtn" onclick="changeStep(-1)" style="display:none">← Back</button>
                <button class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">Next →</button>
            </div>
        </div>

    </div><!-- end .form-panel -->

    <!-- ── RIGHT: Live Resume Preview ── -->
    <div class="preview-panel">
        <?php include 'includes/resume_preview.php'; ?>
    </div>

</div><!-- end .main -->

<?php
// Include footer (closes </body></html>, adds JS)
include 'includes/footer.php';
?>
