<?php
// includes/footer.php
// Included at the bottom of every page
?>

<!-- Toast notification -->
<div class="toast" id="toast"></div>

<!-- JavaScript -->
<script src="assets/js/app.js"></script>

<?php if (isLoggedIn()): ?>
<script>
    // Pass PHP session data to JS
    const RESUME_DATA = <?= json_encode($resumeData ?? []) ?>;
    const USER_ID = <?= (int)($_SESSION['user_id'] ?? 0) ?>;
    const RESUME_ID = <?= (int)($_SESSION['resume_id'] ?? 0) ?>;
</script>
<script>
    // Load saved data on page init
    document.addEventListener('DOMContentLoaded', function() {
        if (RESUME_DATA && Object.keys(RESUME_DATA).length > 0) {
            loadSavedData(RESUME_DATA);
        }
    });
</script>
<?php else: ?>
<script>
    const RESUME_DATA = {};
    const USER_ID = 0;
    const RESUME_ID = 0;
</script>
<?php endif; ?>

</body>
</html>
