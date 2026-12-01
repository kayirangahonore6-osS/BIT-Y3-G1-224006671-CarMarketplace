<p><a href="<?= e(url()) ?>">← All cars</a></p>
<div class="detail">
  <div><?= car_image($car, 'photo') ?></div>
  <div>
    <h1><?= e($car['year'] . ' ' . $car['make'] . ' ' . $car['model']) ?> <?= $car['status'] !== 'available' ? status_badge($car['status']) : '' ?></h1>
    <p class="price-plate big"><?= e(money($car['price'])) ?></p>
    <dl class="specs">
      <dt>Make</dt><dd><?= e($car['make']) ?></dd>
      <dt>Model</dt><dd><?= e($car['model']) ?></dd>
      <dt>Year</dt><dd><?= (int)$car['year'] ?></dd>
      <dt>Mileage</dt><dd><?= e(number_format((int)$car['mileage'])) ?> km</dd>
      <dt>Seller</dt><dd><?= e($car['seller']) ?></dd>
      <dt>Listed</dt><dd><?= e(substr($car['created_at'], 0, 10)) ?></dd>
    </dl>
    <?php if ($car['description']): ?><p><?= nl2br(e($car['description'])) ?></p><?php endif; ?>

    <?php if ($owner): ?>
      <div class="actions">
        <a class="btn" href="<?= e(url('cars', 'edit', ['id' => $car['car_id']])) ?>">Edit listing</a>
        <?= post_form('cars', 'delete', [], 'Delete', 'btn btn-danger', 'Delete this listing and its enquiries?', ['id' => $car['car_id']]) ?>
      </div>
    <?php elseif (current_user()): ?>
      <p><?= $reported ? '<span class="muted">You reported this listing.</span>' : '<a href="' . e(url('reports', 'create', ['car_id' => $car['car_id']])) . '">Report this listing</a>' ?></p>
    <?php endif; ?>
  </div>
</div>

<?php if ($car['status'] === 'available' && !$owner): ?>
<section class="card" id="enquire">
  <h2>Ask the seller</h2>
  <form method="post" action="<?= e(url('enquiries', 'store')) ?>" novalidate data-validate>
    <?= csrf_field() ?>
    <input type="hidden" name="car_id" value="<?= (int)$car['car_id'] ?>">
    <div class="two">
      <label>Your name<input name="buyer_name" value="<?= old($in, 'buyer_name') ?>" required minlength="2" maxlength="100"><?= err($errors, 'buyer_name') ?></label>
      <label>Phone<input name="buyer_phone" value="<?= old($in, 'buyer_phone') ?>" required inputmode="tel" pattern="\+?[0-9 ]{9,15}" placeholder="0788123456"><?= err($errors, 'buyer_phone') ?></label>
    </div>
    <label>Message<textarea name="message" rows="4" required minlength="5" maxlength="1000"><?= old($in, 'message') ?></textarea><?= err($errors, 'message') ?></label>
    <button class="btn btn-accent" type="submit">Send enquiry</button>
  </form>
</section>
<?php endif; ?>

<?php
$carTitle = $car['year'] . ' ' . $car['make'] . ' ' . $car['model'];
$whatsappMessage = rawurlencode('Hi, I am interested in the ' . $carTitle . ' on KigaliCars.');
?>
<section class="card car-contact" aria-labelledby="car-contact-title">
  <div class="car-contact-heading">
    <span class="car-contact-kicker">SELLER CONTACT</span>
    <h2 id="car-contact-title">Interested in this car?</h2>
    <p>Choose how you would like to get in touch with the seller.</p>
  </div>
  <div class="car-contact-actions">
    <a class="car-contact-link car-contact-whatsapp" href="<?= e('https://wa.me/250790859935?text=' . $whatsappMessage) ?>" target="_blank" rel="noopener noreferrer">
      <span class="car-contact-icon" aria-hidden="true">WA</span>
      <span class="car-contact-copy"><strong>WhatsApp</strong><small>0790859935</small></span>
      <span class="car-contact-action">Chat now</span>
    </a>
    <a class="car-contact-link car-contact-call" href="tel:+250790859935">
      <span class="car-contact-icon" aria-hidden="true">&#9742;</span>
      <span class="car-contact-copy"><strong>Call the seller</strong><small>0790859935</small></span>
      <span class="car-contact-action">Call now</span>
    </a>
    <a class="car-contact-link car-contact-email" href="mailto:irakozekayiranga3@gmail.com?subject=<?= e(rawurlencode('Question about ' . $carTitle)) ?>">
      <span class="car-contact-icon" aria-hidden="true">&#9993;</span>
      <span class="car-contact-copy"><strong>Email</strong><small>irakozekayiranga3@gmail.com</small></span>
      <span class="car-contact-action">Send email</span>
    </a>
  </div>
</section>
