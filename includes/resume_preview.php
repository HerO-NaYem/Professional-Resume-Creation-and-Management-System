<?php
// includes/resume_preview.php
// The live resume preview sheet - rendered on right side
// All IDs here are updated dynamically by app.js
?>

<div class="resume-sheet" id="resumeSheet">

    <!-- ── Sidebar ── -->
    <div class="r-sidebar">

        <div class="r-sidebar-top">
            <div class="r-photo" id="r_photo">👤</div>
            <div class="r-name"  id="r_name">Your Name</div>
            <div class="r-title" id="r_title">Job Title</div>
        </div>

        <!-- Contact Info -->
        <div class="r-sidebar-section">
            <div class="r-sidebar-heading">📞 Contact</div>
            <div id="r_contact_items">
                <div class="r-placeholder-text">Fill in the form →</div>
            </div>
        </div>

        <!-- Skills -->
        <div class="r-sidebar-section">
            <div class="r-sidebar-heading">⚡ Skills</div>
            <div id="r_skills_items">
                <div class="r-placeholder-text">Add your skills →</div>
            </div>
        </div>

    </div>

    <!-- ── Main Content ── -->
    <div class="r-main">

        <!-- Career Objective -->
        <div id="r_objective_block" style="display:none;">
            <div class="r-objective" id="r_objective_text"></div>
        </div>

        <!-- Education -->
        <div class="r-section" id="r_edu_section" style="display:none;">
            <div class="r-section-title">Education</div>
            <div id="r_edu_items"></div>
        </div>

        <!-- Work Experience -->
        <div class="r-section" id="r_exp_section" style="display:none;">
            <div class="r-section-title">Work Experience</div>
            <div id="r_exp_items"></div>
        </div>

        <!-- Projects -->
        <div class="r-section" id="r_proj_section" style="display:none;">
            <div class="r-section-title">Projects</div>
            <div id="r_proj_items"></div>
        </div>

        <!-- Achievements -->
        <div class="r-section" id="r_ach_section" style="display:none;">
            <div class="r-section-title">Achievements &amp; Certifications</div>
            <div id="r_ach_items"></div>
        </div>

        <!-- Empty State -->
        <div id="r_placeholder" class="r-empty-placeholder">
            <div class="r-empty-icon">📄</div>
            <p>Start filling the form to see your resume live</p>
        </div>

    </div>
</div>
