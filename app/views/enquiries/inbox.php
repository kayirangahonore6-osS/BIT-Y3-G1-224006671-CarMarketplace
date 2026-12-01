<h1>Enquiries</h1>
<?php if (!$items): ?>
  <p class="empty">No enquiries yet. They appear here when buyers message you about a listing.</p>
<?php endif; ?>
<?php foreach ($items as $i): ?>
  <article class="card enq <?= $i['status'] === 'new' ? 'is-new' : '' ?>">
    <header>
      <strong><?= e($i['buyer_name']) ?></strong> · <a href="tel:<?= e(preg_replace('/\s+/', '', $i['buyer_phone'])) ?>"><?= e($i['buyer_phone']) ?></a>
      <?= status_badge($i['status']) ?>
    </header>
    <p><?= nl2br(e($i['message'])) ?></p>
    <p class="muted">About <a href="<?= e(url('cars', 'show', ['id' => $i['car_id']])) ?>"><?= e($i['year'] . ' ' . $i['make'] . ' ' . $i['model']) ?></a> · <?= e($i['created_at']) ?></p>
    <div class="row-actions">
      <?= post_form('enquiries', 'mark', ['id' => $i['enquiry_id']], $i['status'] === 'new' ? 'Mark handled' : 'Mark new', 'btn btn-sm', '', ['status' => $i['status'] === 'new' ? 'handled' : 'new']) ?>
      <a class="btn btn-sm" href="<?= e(url('enquiries', 'edit', ['id' => $i['enquiry_id']])) ?>">Edit</a>
      <?= post_form('enquiries', 'delete', ['id' => $i['enquiry_id']], 'Delete', 'btn btn-sm btn-danger', 'Delete this enquiry?') ?>
    </div>
  </article>
<?php endforeach; ?>
