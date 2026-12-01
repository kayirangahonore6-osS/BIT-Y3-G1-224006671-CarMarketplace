<div class="head"><h1>My listings</h1><a class="btn btn-accent" href="<?= e(url('cars', 'create')) ?>">List a car</a></div>
<?php if (!$cars): ?>
  <p class="empty">You have not listed a car yet. Add your first one to start receiving enquiries.</p>
<?php else: ?>
<div class="table-wrap"><table>
  <thead><tr><th>Car</th><th>Price</th><th>Status</th><th>New enquiries</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($cars as $c): ?>
    <tr>
      <td><a href="<?= e(url('cars', 'show', ['id' => $c['car_id']])) ?>"><?= e($c['year'] . ' ' . $c['make'] . ' ' . $c['model']) ?></a></td>
      <td><?= e(money($c['price'])) ?></td>
      <td><?= status_badge($c['status']) ?></td>
      <td><?= (int)$c['new_enquiries'] ?></td>
      <td class="row-actions">
        <a class="btn btn-sm btn-show" href="<?= e(url('cars', 'show', ['id' => $c['car_id']])) ?>">
          <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
          Show
        </a>
        <a class="btn btn-sm" href="<?= e(url('cars', 'edit', ['id' => $c['car_id']])) ?>">Edit</a>
        <?php if ($c['status'] !== 'sold'): ?><?= post_form('cars', 'status', ['id' => $c['car_id']], 'Mark sold', 'btn btn-sm', '', ['status' => 'sold']) ?><?php endif; ?>
        <?= post_form('cars', 'delete', [], 'Delete', 'btn btn-sm btn-danger', 'Delete this listing?', ['id' => $c['car_id']]) ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
