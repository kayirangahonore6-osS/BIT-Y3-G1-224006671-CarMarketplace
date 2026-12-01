<h1>Admin dashboard</h1>
<div class="stats">
  <div class="card"><strong><?= (int)$stats['users'] ?></strong><span>Users</span></div>
  <div class="card"><strong><?= (int)$stats['cars'] ?></strong><span>Listings</span></div>
  <div class="card"><strong><?= (int)$stats['enquiries'] ?></strong><span>Enquiries</span></div>
  <div class="card"><strong><?= (int)$stats['open_reports'] ?></strong><span>Open reports</span></div>
</div>
<div class="actions">
  <a class="btn" href="<?= e(url('admin', 'users')) ?>">Manage users</a>
  <a class="btn" href="<?= e(url('admin', 'cars')) ?>">All listings</a>
  <a class="btn" href="<?= e(url('reports', 'review')) ?>">Review reports</a>
  <a class="btn" href="<?= e(url('enquiries', 'inbox')) ?>">All enquiries</a>
</div>
