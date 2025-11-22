<h1><?= $title ?></h1>
<p>This is your eCommerce homepage!</p>


<div class="product-list">
<?php foreach ($products as $p): ?>
    <div class="product-card">
        <img src="/uploads/<?= $p['image'] ?>" width="150">
        <h3><?= $p['name'] ?></h3>
        <p>₹ <?= $p['price'] ?></p>
        <a href="/product?id=<?= $p['id'] ?>">View</a>
    </div>
<?php endforeach; ?>
</div>
