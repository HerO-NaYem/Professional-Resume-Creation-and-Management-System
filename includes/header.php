<?php
// includes/header.php
// Included at the top of every page
require_once __DIR__ . '/../config.php';

$pageTitle = $pageTitle ?? 'Modern Resume Maker';
$currentUser = getUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=Lora:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>

<!-- ── Top Bar ── -->
<div class="topbar">
    <div class="topbar-logo">
        <div class="logo-dot">R</div>
        ResumeMaker
    </div>

    <div class="topbar-center">
        <?php if (isLoggedIn()): ?>
            <span class="save-status" id="saveStatus">All changes saved</span>
        <?php endif; ?>
    </div>

    <div class="topbar-actions">
        <?php if (isLoggedIn()): ?>
            <!-- Logged-in user chip -->
            <div class="user-chip">
                <div class="user-avatar">
                    <?= strtoupper(substr($currentUser['name'], 0, 2)) ?>
                </div>
                <span><?= htmlspecialchars($currentUser['name']) ?></span>
            </div>
            <button class="btn btn-outline" onclick="clearResume()">🗑 Clear</button>
            <button class="btn btn-outline" onclick="window.print()">🖨 Print</button>
            <button class="btn btn-primary" id="saveBtn" onclick="saveResume()">💾 Save</button>
            <a href="actions/logout.php" class="btn btn-outline">Logout</a>
        <?php else: ?>
            <button class="btn btn-outline" onclick="clearResume()">🗑 Clear</button>
            <button class="btn btn-outline" onclick="window.print()">🖨 Print</button>
            <button class="btn btn-primary" onclick="showAuthModal()">Sign In to Save</button>
        <?php endif; ?>
    </div>
</div>
