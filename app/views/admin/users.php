<h1>Manage users</h1>
<div class="table-wrap"><table>
  <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Listings</th><th>Joined</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($users as $x): ?>
    <tr>
      <td><?= e($x['username']) ?></td><td><?= e($x['email']) ?></td><td><?= status_badge($x['role']) ?></td>
      <td><?= (int)$x['car_count'] ?></td><td><?= e(substr($x['created_at'], 0, 10)) ?></td>
      <td class="row-actions">
        <a class="btn btn-sm" href="<?= e(url('admin', 'user_edit', ['id' => $x['user_id']])) ?>">Edit</a>
        <?= post_form('admin', 'user_delete', [], 'Delete', 'btn btn-sm btn-danger', 'Delete this user and all their listings?', ['id' => $x['user_id']]) ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
