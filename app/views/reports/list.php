<h1><?= $admin ? 'Review reports' : 'My reports' ?></h1>
<?php if (!$items): ?>
  <p class="empty"><?= $admin ? 'No reports to review.' : 'You have not reported any listing.' ?></p>
<?php else: ?>
<div class="table-wrap"><table>
  <thead><tr><th>Car</th><?php if ($admin): ?><th>Reported by</th><?php endif; ?><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($items as $r): ?>
    <tr>
      <td><a href="<?= e(url('cars', 'show', ['id' => $r['car_id']])) ?>"><?= e($r['year'] . ' ' . $r['make'] . ' ' . $r['model']) ?></a></td>
      <?php if ($admin): ?><td><?= e($r['reporter']) ?></td><?php endif; ?>
      <td><?= e($r['reason']) ?></td>
      <td><?= status_badge($r['status']) ?></td>
      <td class="row-actions">
        <?php if ($admin): ?>
          <?= post_form('reports', 'resolve', [], 'Reviewed', 'btn btn-sm', '', ['id' => $r['report_id'], 'status' => 'reviewed']) ?>
          <?= post_form('reports', 'resolve', [], 'Review + hide car', 'btn btn-sm', 'Mark reviewed and hide this car from the marketplace?', ['id' => $r['report_id'], 'status' => 'reviewed', 'hide_car' => '1']) ?>
          <?= post_form('reports', 'resolve', [], 'Dismiss', 'btn btn-sm', '', ['id' => $r['report_id'], 'status' => 'dismissed']) ?>
          <?= post_form('reports', 'delete', [], 'Delete', 'btn btn-sm btn-danger', 'Delete this report?', ['id' => $r['report_id']]) ?>
        <?php elseif ($r['status'] === 'open'): ?>
          <a class="btn btn-sm" href="<?= e(url('reports', 'edit', ['id' => $r['report_id']])) ?>">Edit</a>
          <?= post_form('reports', 'delete', [], 'Withdraw', 'btn btn-sm btn-danger', 'Withdraw this report?', ['id' => $r['report_id']]) ?>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
