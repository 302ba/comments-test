<?php if (!empty($comments)): ?>
    <?php foreach ($comments as $c): ?>
        <?php $atPos = strpos($c->name, '@'); ?>
        <?php $username = $atPos !== false ? substr($c->name, 0, $atPos) : $c->name; ?>
        <div class="comment-item" data-id="<?= $c->id ?>">
            <div class="comment-body"><?= nl2br(esc($c->text)) ?></div>
            <div class="comment-footer">
                <span class="comment-author" title="<?= esc($c->name) ?>"><?= esc($username) ?></span>
                <span class="comment-date"><?= date('d.m.Y H:i', strtotime($c->date)) ?></span>
                <button class="btn-delete" data-id="<?= $c->id ?>">Delete</button>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="no-comments">No comments yet. Be the first!</p>
<?php endif; ?>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <button class="page-btn <?= $i === $page ? 'active' : '' ?>" data-page="<?= $i ?>"><?= $i ?></button>
    <?php endfor; ?>
</div>
<?php endif; ?>

<?php if ($total > 0): ?>
<div class="info-bar">
    Page <?= $page ?> of <?= $totalPages ?> (total: <?= $total ?>)
</div>
<?php endif; ?>
