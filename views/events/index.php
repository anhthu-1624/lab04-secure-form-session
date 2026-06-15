<?php
/** @var array $items */
?>

<h1>Danh sách đăng ký tham gia sự kiện</h1>
<p><a class="btn primary" href="/events/create">Đăng ký mới</a></p>

<table class="table">
    <thead>
    <tr>
        <th>ID</th><th>Họ tên</th><th>Email</th><th>Phone</th><th>Loại sự kiện</th><th>Ghi chú</th><th>Thời gian đăng ký</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($items)): ?>
        <tr><td colspan="7">Chưa có đăng ký nào.</td></tr>
    <?php endif; ?>
    <?php foreach ($items as $item): ?>
        <tr>
            <td><?= h($item['id']) ?></td>
            <td><?= h($item['name']) ?></td>
            <td><?= h($item['email']) ?></td>
            <td><?= h($item['phone']) ?></td>
            <td><?= h($item['category']) ?></td>
            <td><?= h($item['note']) ?></td>
            <td><?= h($item['created_at']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
