<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include './boot.php' ?>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0b2340;
            --accent: #0f375b;
            --muted: #6b7280;
            --card: #ffffff
        }

        body {
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial;
            background: #fff
        }

        /* Top navbar */
        .site-nav {
            background: var(--navy);
            color: #fff
        }

        .site-nav a {
            color: #fff
        }

        /* Product hero */
        .product-hero {
            padding: 48px 0
        }

        .product-gallery {
            display: grid;
            grid-template-columns: 1fr 92px;
            gap: 12px
        }

        .thumb {
            border-radius: 12px;
            border: 1px solid #e6e9ee;
            padding: 6px;
            cursor: pointer
        }

        .main-image {
            border-radius: 18px;
            height: 500px;
            background: #f8fafc;
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: center
        }

        .main-image img {
            max-width: 100%;
            height: auto;
            border-radius: 14px
        }

        /* Info column */
        .price {
            font-size: 28px;
            font-weight: 700;
            color: #0b2340
        }

        .price small {
            color: var(--muted);
            text-decoration: line-through;
            margin-left: 10px;
            font-weight: 500
        }

        .badge-sale {
            background: #0b3b66;
            color: #fff;
            padding: 6px 10px;
            border-radius: 8px;
            font-weight: 600
        }

        .qty-input {
            width: 120px
        }

        .btn-outline-ghost {
            border-radius: 999px;
            border: 2px solid #e6e9ee;
            background: transparent
        }

        /* Icons/features */
        .feature-icon {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: #f1f5f9;
            display: inline-grid;
            place-items: center
        }

        /* Tabs and specs */
        .specs .row>div {
            padding: 16px 0;
            border-bottom: 1px solid #f1f5f9
        }

        .specs h6 {
            font-weight: 700
        }

        /* Footer */
        footer {
            background: var(--navy);
            color: #cfe7ff;
            padding: 40px 0;
            border-top-left-radius: 22px;
            border-top-right-radius: 22px
        }

        /* Responsive tweaks */
        @media(min-width:992px) {
            .main-left {
                position: sticky;
                top: 96px
            }
        }

        .sale {
            position: relative;
            overflow: hidden;
        }

        .sale::before {
            content: '';
            width: 15%;
            background: linear-gradient(to right, gray, white);
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            /* z-index: -1; */
            filter: blur(30px);
            transition: all 0.6s;
            animation: move 1s linear infinite;
        }

        @keyframes move {
            from {
                left: -15px;
            }

            to {
                left: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="site-nav navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <div style="width:36px;height:36px;background:#fff;border-radius:6px;margin-right:10px"></div>
                <span class="fw-semibold">Tech Hunk</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Earbuds</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Smart Watches</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Projectors</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Accessories</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <?php

    $data = $_GET['data'];
    $decode = json_decode($data);


    ?>

    <!-- PRODUCT HERO -->
    <section class="product-hero">
        <div class="container">
            <div class="row g-4 align-items-center">
                <!-- LEFT: gallery -->
                <div class="col-lg-6">
                    <div class="main-left">
                        <div class="product-gallery">
                            <div class="main-image shadow-sm">
                                <!-- Replace src with your high-res product image -->
                                <img id="mainImg" src="./product_images/<?php echo $decode->image ?>" alt="TH Ultra Classic">
                            </div>
                            <div class="d-flex flex-column align-items-center">
                                <img class="thumb mb-2" src="" width="72" data-src="/mnt/data/screencapture-techhunk-pk-products-th-ultra-classic-smartwatch-2025-09-22-19_33_44.png">
                                <img class="thumb mb-2" src="https://via.placeholder.com/72x72.png?text=1" width="72" data-src="https://via.placeholder.com/800x800.png?text=1">
                                <img class="thumb mb-2" src="https://via.placeholder.com/72x72.png?text=2" width="72" data-src="https://via.placeholder.com/800x800.png?text=2">
                            </div>
                        </div>

                        <div class="mt-3 d-flex gap-3">
                            <div class="d-inline-block text-center">
                                <div class="feature-icon mb-2">✓</div>
                                <small class="d-block">QC Passed</small>
                            </div>
                            <div class="d-inline-block text-center">
                                <div class="feature-icon mb-2">🚚</div>
                                <small class="d-block">Free Shipping</small>
                            </div>
                            <div class="d-inline-block text-center">
                                <div class="feature-icon mb-2">🔒</div>
                                <small class="d-block">Secure Checkout</small>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- RIGHT: product info -->
                <div class="col-lg-6">
                    <h2 class="fw-bold"><?php echo $decode->name ?></h2>
                    <p class="mb-1 text-uppercase text-muted" style="font-size:12px">90Hz AMOLED DISPLAY | 5 GIFTS FREE</p>

                    <div class="d-flex align-items-center mb-3">
                        <div class="price">
                            <span class="discounted_price">
                                Rs. <?php echo $decode->discount_price ?>
                            </span>
                            <span class="actual_price">
                                <small><?php echo $decode->price ?> </small>
                            </span>
                        </div>

                    </div>
                    <div class="ms-3 badge-sale ">
                        <div class="sale d-flex justify-content-between align-items-center">
                            <h3 class="m-0 position-relative z-3">40% OFF</h3>
                            <p class="m-0 position-relative z-3">SALE ENDING SON</p>
                            <div class="timer position-relative z-3 d-flex gap-2">
                                <h5 class="m-0">00h</h5>
                                <h5 class="m-0">40m</h5>
                                <h5 class="m-0">45s</h5>
                            </div>

                        </div>

                    </div>

                    <div class="mb-4">
                        <label class="form-label small">Quantity</label>
                        <div class="input-group qty-input">
                            <button class="btn btn-outline-secondary rounded-start-pill sub" id="decBtn" type="button">
                                <i class="bi bi-dash"></i>
                            </button>
                            <input type="text" id="qty" class="form-control text-center" value="1" aria-label="Quantity">
                            <button class="btn btn-outline-secondary rounded-end-pill add" id="incBtn" type="button">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2 mb-4">
                        <button class="btn btn-outline-info flex-grow-1 rounded-pill p-3 my-2">Add to cart</button>
                        <a href="./checkout.php?data=<?php echo urlencode($data)?>" class="btn text-decoration-none flex-grow-1 rounded-pill p-3 text-white" style="background:#142343">Buy it now</a>
                    </div>

                    <!-- login offer -->
                    <h5 class="text-secondary-emphasis my-3">
                        Login to avail 10% more discount
                        <a href="./register.php" class="text-primary text-decoration-none">Login</a>
                    </h5>

                    <p class="text-secondary">
                        if you login this <?php echo $decode->name ?> will cost you <span class="further_discount"></span>
                    </p>

                    <div class="mb-4">
                        <h6 class="mb-2">Explore the <span class="text-primary">Specs</span></h6>
                        <p class="text-muted">Premium Square Titanium-Finish Body with 3 different 49mm straps offering a classy yet durable look. Water Resistant IP68.</p>
                    </div>

                </div>
            </div>
        </div>
    </section>



    <!-- TABS: Overview / Review / Specs / FAQ -->
    <section class="py-4 bg-white">
        <div class="container">
            <ul class="nav nav-tabs" id="prodTab" role="tablist">
                <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#overview">Overview</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#review">Review</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#specs">Specs</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#faq">FAQ</button></li>
            </ul>

            <div class="tab-content mt-4">
                <div class="tab-pane fade show active" id="overview">
                    <!-- Embedded video preview -->
                    <div class="ratio ratio-16x9 mb-4">
                        <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="YouTube video" allowfullscreen></iframe>
                    </div>
                    <p class="lead">Explore the features, design & signature capabilities of the TH Ultra Classic smartwatch.</p>
                </div>

                <div class="tab-pane fade" id="review">
                    <p>Customer reviews will appear here. (Sample content)</p>
                </div>

                <div class="tab-pane fade" id="specs">
                    <div class="specs card p-3">
                        <div class="row">
                            <div class="col-md-3">
                                <h6>Display</h6>
                            </div>
                            <div class="col-md-9">Impressive 2.18" Super AMOLED display with buttery-smooth 90 Hz refresh rate and 485x520 resolution.</div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <h6>Battery</h6>
                            </div>
                            <div class="col-md-9">Average Use: 2-3 days per charge. Idle Time: Up to 7 days. Battery Capacity: 450mAh.</div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <h6>Connectivity</h6>
                            </div>
                            <div class="col-md-9">Bluetooth, NFC, 2.5 Bluetooth calling support. Supported OS: iOS 11.0+ / Android 6.0+</div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <h6>Sensor</h6>
                            </div>
                            <div class="col-md-9">Heart Rate Monitor, SpO₂, Pedometer, Sleep Analysis, Compass, Barometer.</div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="faq">
                    <div class="accordion" id="faqAcc">
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#q1">What sets it apart?</button></h2>
                            <div id="q1" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                                <div class="accordion-body">Smooth AMOLED, long battery and premium finish.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#q2">Does it support AI features?</button></h2>
                            <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                                <div class="accordion-body">Yes — basic AI watch face generator and voice memo features.</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="text-white">Tech Hunk</h5>
                    <p class="small">We're here to help. Call us: +92 305 1114485</p>
                </div>
                <div class="col-md-4">
                    <h6>Shop</h6>
                    <ul class="list-unstyled small">
                        <li>Earbuds</li>
                        <li>Smart Watches</li>
                        <li>Projectors</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Subscribe</h6>
                    <form class="d-flex" onsubmit="return false">
                        <input class="form-control me-2" placeholder="Email Address">
                        <button class="btn btn-light">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS + small custom script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Quantity controls
        const decBtn = document.getElementById('decBtn');
        const incBtn = document.getElementById('incBtn');
        const qtyInput = document.getElementById('qty');
        decBtn?.addEventListener('click', () => {
            let v = parseInt(qtyInput.value) || 1;
            if (v > 1) qtyInput.value = v - 1
        });
        incBtn?.addEventListener('click', () => {
            let v = parseInt(qtyInput.value) || 1;
            qtyInput.value = v + 1
        });

        // Thumbnail click -> change main image
        document.querySelectorAll('.thumb').forEach(t => {
            t.addEventListener('click', e => {
                const src = e.currentTarget.getAttribute('data-src') || e.currentTarget.src;
                document.getElementById('mainImg').src = src;
                document.querySelectorAll('.thumb').forEach(x => x.classList.remove('border-primary'));
                e.currentTarget.classList.add('border', 'border-primary');
            });
        });

        // Input validation for qty
        qtyInput?.addEventListener('input', () => {
            qtyInput.value = qtyInput.value.replace(/[^0-9]/g, '');
            if (qtyInput.value === '') qtyInput.value = '1'
        });

        let discount_text = document.querySelector('.discount')
        let discounted_price = document.querySelector('.discounted_price')
        let actual_price = document.querySelector('.actual_price')
        let more_discount = document.querySelector('.further_discount')

        let discount_more_price = discounted_price.innerHTML - ((10 / 100) * discounted_price.innerHTML)
        more_discount.innerHTML = `Rs. ${discount_more_price}`


        let discountPercentage = ((actual_price.innerHTML - discounted_price.innerHTML) / actual_price.innerHTML) * 100
        discount_text.innerHTML = `${discountPercentage}%`
    </script>
</body>

</html>