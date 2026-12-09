<section class="login-layout">
    <div class="login-story">
        <p class="eyebrow">A more personal kind of fashion</p>
        <h1>Beautifully made.<br><em>Thoughtfully managed.</em></h1>
        <p>Keep every fitting, detail and delivery in its right place.</p>
        <div class="stitch-line" aria-hidden="true"></div>
        <p class="story-note">Your studio workspace, ready when you are.</p>
    </div>
    <div class="login-card">
        <p class="eyebrow">Studio workspace</p>
        <h2>Welcome back</h2>
        <p class="muted">Sign in to manage your tailoring studio.</p>
        <?php if (!empty($errors['login'])): ?>
            <div class="form-alert" role="alert"><?= e($errors['login']) ?></div>
        <?php endif; ?>
        <form method="post" action="index.php?route=login" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="field">
                <label for="identity">Username or email</label>
                <input id="identity" name="identity" type="text" autocomplete="username" required value="<?= e($identity) ?>">
                <?php if (!empty($errors['identity'])): ?><small class="field-error"><?= e($errors['identity']) ?></small><?php endif; ?>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                <?php if (!empty($errors['password'])): ?><small class="field-error"><?= e($errors['password']) ?></small><?php endif; ?>
            </div>
            <button class="button button-primary button-wide" type="submit">Sign in <span aria-hidden="true">→</span></button>
        </form>
        <p class="login-footnote">Studio access is provided by your administrator.</p>
    </div>
</section>
