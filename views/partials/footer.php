</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <p>&copy; <?= date('Y') ?> ENSIAS Lost & Found. Designed for students and professors.</p>
    </div>
</footer>
<!-- CNDP Cookie Consent Banner -->
<div id="cndp-cookie-banner" style="display: none; position: fixed; bottom: 0; left: 0; right: 0; background: var(--surface); border-top: 1px solid var(--border); box-shadow: 0 -4px 20px rgba(0,0,0,0.08); padding: 1.25rem 2rem; z-index: 9999; align-items: center; justify-content: space-between; gap: 1.5rem; flex-wrap: wrap; transition: transform 0.4s ease; transition: background var(--transition-speed) ease, border-color var(--transition-speed) ease;">
    <div style="flex: 1; min-width: 280px; font-size: 0.9rem; color: var(--text); line-height: 1.5;">
        Ce site utilise des cookies et traite vos données personnelles pour assurer le fonctionnement du service ENSIAS Lost & Found en conformité avec la loi marocaine <strong>n° 09-08 (CNDP)</strong>. 
        Pour en savoir plus, consultez notre <a href="privacy_policy.php" style="color: var(--primary); text-decoration: underline; font-weight: 600;">Charte de Confidentialité</a>.
    </div>
    <div style="display: flex; gap: 1rem; align-items: center;">
        <button id="cndp-accept-btn" class="button button-primary" style="padding: 0.6rem 1.5rem; font-size: 0.9rem; border: none;">Accepter & Continuer</button>
    </div>
</div>

<script>
    // Theme toggle handling is implemented in views/partials/header.php.
    // This block is intentionally disabled to avoid conflicting listeners.


    // CNDP Cookie Banner handling
    (function() {
        const banner = document.getElementById('cndp-cookie-banner');
        const acceptBtn = document.getElementById('cndp-accept-btn');
        
        if (!localStorage.getItem('cndp_consent_accepted')) {
            banner.style.display = 'flex';
        }
        
        acceptBtn.addEventListener('click', function() {
            localStorage.setItem('cndp_consent_accepted', 'true');
            banner.style.transform = 'translateY(100%)';
            setTimeout(() => {
                banner.style.display = 'none';
            }, 400);
        });
    })();
</script>
</body>
</html>
