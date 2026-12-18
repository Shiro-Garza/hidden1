</main>

<footer>
  <p>© 2026 Detachment 842 | University of Texas at San Antonio</p>
  <p class="footer-links">
    <a href="privacy.php">Privacy, Security &amp; Disclaimer</a>
  </p>
</footer>

<script>
    // Tells assets/js/tab-auth.js whether this page needs a POC login.
    const POC_PAGE_PROTECTED = <?php echo defined('POC_GUARD_ACTIVE') ? 'true' : 'false'; ?>;
</script>
<script src="assets/js/tab-auth.js"></script>

</body>
</html>
