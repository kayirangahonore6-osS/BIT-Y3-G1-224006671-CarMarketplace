<section class="card narrow">
  <h1>Edit enquiry</h1>
  <p class="muted">About <?= e($enq['year'] . ' ' . $enq['make'] . ' ' . $enq['model']) ?></p>
  <form method="post" action="<?= e(url('enquiries', 'update', ['id' => $enq['enquiry_id']])) ?>" novalidate data-validate>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$enq['enquiry_id'] ?>">
    <label>Buyer name<input name="buyer_name" value="<?= old($enq, 'buyer_name') ?>" required><?= err($errors, 'buyer_name') ?></label>
    <label>Phone<input name="buyer_phone" value="<?= old($enq, 'buyer_phone') ?>" required pattern="\+?[0-9 ]{9,15}"><?= err($errors, 'buyer_phone') ?></label>
    <label>Message<textarea name="message" rows="4" required minlength="5" maxlength="1000"><?= old($enq, 'message') ?></textarea><?= err($errors, 'message') ?></label>
    <button class="btn btn-accent" type="submit">Save changes</button>
    <a class="btn btn-ghost" href="<?= e(url('enquiries', 'inbox')) ?>">Cancel</a>
  </form>
</section>
