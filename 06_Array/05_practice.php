<?php

$products = [
    [
        "id" => 1,
        "name" => "Coca Cola",
        "price" => 2,
        "qty" => 10,
        "description" => "Coca Cola is one of the best soft drinks in the world.",
        "image" => "https://images.unsplash.com/photo-1554866585-cd94860890b7?w=400"
    ],
    [
        "id" => 2,
        "name" => "Pepsi",
        "price" => 1.5,
        "qty" => 15,
        "description" => "Pepsi is a popular carbonated soft drink.",
        "image" => "https://images.unsplash.com/photo-1629203851122-3726ecdf080e?w=400"
    ],
    [
        "id" => 3,
        "name" => "Mineral Water",
        "price" => 1,
        "qty" => 20,
        "description" => "Fresh and clean drinking water.",
        "image" => "https://images.unsplash.com/photo-1564419320461-6870880221ad?w=400"
    ],
    [
        "id" => 4,
        "name" => "Orange Juice",
        "price" => 2.5,
        "qty" => 12,
        "description" => "Fresh orange juice with a delicious taste.",
        "image" => "https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=400"
    ],
    [
        "id" => 5,
        "name" => "Milk",
        "price" => 2,
        "qty" => 18,
        "description" => "Fresh milk for everyday nutrition.",
        "image" => "https://images.unsplash.com/photo-1563636619-e9143da7973b?w=400"
    ],
    [
        "id" => 6,
        "name" => "Potato Chips",
        "price" => 1.25,
        "qty" => 25,
        "description" => "Crispy and delicious potato chips.",
        "image" => "https://images.unsplash.com/photo-1566478989037-eec170784d0b?w=400"
    ],
    [
    "id" => 7,
    "name" => "Chocolate",
    "price" => 1.75,
    "qty" => 14,
    "description" => "Sweet and tasty chocolate snack.",
    "image" => "https://images.unsplash.com/photo-1511381939415-e44015466834?w=400"
    ],

    [
        "id" => 8,
        "name" => "Instant Noodles",
        "price" => 0.75,
        "qty" => 30,
        "description" => "Quick and easy instant noodles.",
        "image" => "https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?w=400"
    ],
    [
        "id" => 9,
        "name" => "Bread",
        "price" => 1.5,
        "qty" => 16,
        "description" => "Soft and fresh bread for breakfast.",
        "image" => "https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400"
    ],
    [
        "id" => 10,
        "name" => "Coffee",
        "price" => 2.5,
        "qty" => 22,
        "description" => "Delicious coffee for coffee lovers.",
        "image" => "https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400"
    ]
];

?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Our Products</h2>
        <p class="text-muted">Explore our products</p>
    </div>
    <div class="row g-4">
        <?php foreach($products as $pro): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden">

                <img src="<?= $pro['image'];?>" 
                     alt="<?= $pro['name'];?>" 
                     class="card-img-top img-fluid"
                     style="height: 210px; object-fit: cover;">

                <div class="card-body p-3 d-flex flex-column">
                    <h5 class="card-title fw-bold text-dark">
                        <?= $pro['name']; ?>
                    </h5>
                    <h4 class="text-success fw-bold mb-3">
                        $<?= $pro['price']?>
                    </h4>
                    <p class="card-text text-secondary small">
                        <?= $pro['description']?>
                    </p>
                    <button class="btn btn-primary w-100 mt-auto rounded-3 py-2 fw-semibold">
                        View Details
                        <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
