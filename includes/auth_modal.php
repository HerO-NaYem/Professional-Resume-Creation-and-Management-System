<?php
// includes/auth_modal.php
// Login / Register modal — included in index.php when user is NOT logged in
?>

<div class="modal-overlay" id="authModal">
    <div class="modal">
        <div class="modal-logo">Resume<span>Maker</span></div>
        <p class="modal-sub">Create professional resumes in minutes</p>

        <div class="modal-tabs">
            <button class="modal-tab active" onclick="switchTab('login')">Sign In</button>
            <button class="modal-tab" onclick="switchTab('register')">Register</button>
        </div>

        <div id="authError"  class="modal-error"></div>
        <div id="authSuccess" class="modal-success"></div>

        <!-- ── Login Form ── -->
        <div class="modal-form active" id="loginForm">
            <div class="modal-field">
                <label>Email</label>
                <input type="email" id="loginEmail" placeholder="you@example.com" autocomplete="email"/>
            </div>
            <div class="modal-field">
                <label>Password</label>
                <input type="password" id="loginPass" placeholder="••••••••" autocomplete="current-password"/>
            </div>
            <button class="modal-btn-full" onclick="doLogin()">Sign In</button>
        </div>

        <!-- ── Register Form ── -->
        <div class="modal-form" id="registerForm">
            <div class="modal-field">
                <label>Full Name</label>
                <input type="text" id="regName" placeholder="Your full name"/>
            </div>
            <div class="modal-field">
                <label>Email</label>
                <input type="email" id="regEmail" placeholder="you@example.com" autocomplete="email"/>
            </div>
            <div class="modal-field">
                <label>Password</label>
                <input type="password" id="regPass" placeholder="Min 6 characters" autocomplete="new-password"/>
            </div>
            <button class="modal-btn-full" onclick="doRegister()">Create Account</button>
        </div>

        <div class="modal-skip">
            <a onclick="skipAuth()">Continue as Guest (no saving)</a>
        </div>
    </div>
</div>
