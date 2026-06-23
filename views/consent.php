<section class="section auth-section">
    <div class="auth-card" style="width: min(600px, 100%);">
        <h2>Consentement & Onboarding</h2>
        <p>Conformément à la loi marocaine 09-08 sur la protection des données personnelles.</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error" style="margin-bottom: 1.5rem;"><?= sanitize($error) ?></div>
        <?php endif; ?>

        <form method="post" action="consent.php">
            <?= csrf_field() ?>

            <?php if ($showRoleSelection): ?>
                <div class="form-card" style="border: none; padding: 0; box-shadow: none; margin-bottom: 1.5rem; gap: 0.5rem;">
                    <label>
                        Quel est votre rôle à l'ENSIAS ?
                        <select name="role" required style="margin-top: 0.5rem;">
                            <option value="student" <?= ($user['role'] ?? '') === 'student' ? 'selected' : '' ?>>Étudiant (Student)</option>
                            <option value="professor" <?= ($user['role'] ?? '') === 'professor' ? 'selected' : '' ?>>Professeur (Professor)</option>
                        </select>
                    </label>
                </div>
            <?php endif; ?>

            <div class="form-card" style="border: none; padding: 0; box-shadow: none; display: flex; flex-direction: column; gap: 1rem;">
                <p style="font-size: 0.95rem; color: var(--muted); line-height: 1.5; margin: 0;">
                    Pour continuer d'utiliser <strong>ENSIAS Lost & Found</strong>, vous devez consentir au traitement de vos données à caractère personnel (nom, e-mail, photos téléchargées d'objets, réclamations). Ces informations sont exclusivement réservées à la gestion des objets perdus et trouvés au sein de l'école.
                </p>
                
                <p style="font-size: 0.95rem; color: var(--muted); line-height: 1.5; margin: 0;">
                    Vous conservez un contrôle total sur vos données, y compris le droit de télécharger un export de vos données, de modifier vos détails ou de supprimer définitivement votre compte à tout moment depuis votre page profil.
                </p>

                <label style="display: flex; align-items: flex-start; gap: 0.75rem; font-weight: normal; cursor: pointer; user-select: none;">
                    <input type="checkbox" name="cndp_consent" value="1" required style="width: auto; margin-top: 0.3rem;">
                    <span style="font-size: 0.95rem;">J'accepte les termes du traitement de mes données personnelles conformément à la <a href="privacy_policy.php" target="_blank" style="color: var(--primary); font-weight: 600; text-decoration: underline;">Charte de Confidentialité (Loi 09-08)</a>.</span>
                </label>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="button button-primary" style="flex: 1;">Activer mon compte</button>
                <a href="logout.php" class="button button-secondary" style="flex: 1; text-align: center;">Refuser & Déconnexion</a>
            </div>
        </form>
    </div>
</section>
