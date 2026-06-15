<h1>Đăng ký tham gia sự kiện</h1>
<p>Form này submit đến <strong>POST /events</strong>.</p>

<?php if (!empty($errors['_global'])): ?>
    <div class="alert error"><?= h($errors['_global']) ?></div>
<?php endif; ?>

<form method="post" action="/events" class="card">
    <div class="form-group">
        <label>Họ tên</label>
        <input name="name" value="<?= h($old['name'] ?? '') ?>">
        <?php if (!empty($errors['name'])): ?><div class="error-text"><?= h($errors['name']) ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input name="email" value="<?= h($old['email'] ?? '') ?>">
        <?php if (!empty($errors['email'])): ?><div class="error-text"><?= h($errors['email']) ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label>Số điện thoại</label>
        <input name="phone" value="<?= h($old['phone'] ?? '') ?>">
        <?php if (!empty($errors['phone'])): ?><div class="error-text"><?= h($errors['phone']) ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label>Loại sự kiện quan tâm</label>
        <select name="category">
            <option value="">-- Chọn loại sự kiện --</option>
            <option value="conference" <?= (($old['category'] ?? '') === 'conference') ? 'selected' : '' ?>>Hội nghị (Conference)</option>
            <option value="workshop"   <?= (($old['category'] ?? '') === 'workshop')   ? 'selected' : '' ?>>Hội thảo thực hành (Workshop)</option>
            <option value="seminar"    <?= (($old['category'] ?? '') === 'seminar')    ? 'selected' : '' ?>>Chuyên đề (Seminar)</option>
        </select>
        <?php if (!empty($errors['category'])): ?><div class="error-text"><?= h($errors['category']) ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label>Ghi chú / Yêu cầu đặc biệt</label>
        <textarea name="note"><?= h($old['note'] ?? '') ?></textarea>
        <?php if (!empty($errors['note'])): ?><div class="error-text"><?= h($errors['note']) ?></div><?php endif; ?>
    </div>

    <div class="honeypot">
        <label>Website</label>
        <input name="website" tabindex="-1" autocomplete="off">
    </div>

    <button class="btn primary" type="submit">Xác nhận đăng ký</button>
    <a class="btn secondary" href="/events">Quay lại danh sách</a>
</form>
