<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include './boot.php' ?>

    <style>
      .product::-webkit-scrollbar{
        width: 0;
        height: 0;
      }
    </style>
</head>

<body>

    <div class="underlay position-fixed top-0 min-vh-100 w-100">
        <div class="sidebar col-md-5 col-6 min-vh-100 bg-white position-relative">
            <i class="bi bi-x-lg close-sidebar position-absolute" style="left:10px; top: 20px;"></i>
            <img src="https://techhunk.pk/cdn/shop/files/logo.svg?v=1756199596&width=180" class="d-block mx-auto py-4"
                alt="">
            <hr class="border-secondary">
            <ul class="list-unstyled fw-semibold">
                <li class="px-4">Home</li>
                <hr class="border-secondary">
                <li class="px-4">EarBuds</li>
                <hr class="border-secondary">
                <li class="px-4">Smart Watches</li>
                <hr class="border-secondary">
                <li class="px-4">Projectors</li>
                <hr class="border-secondary">
                <li class="px-4">Tech Essentials</li>
                <hr class="border-secondary">
                <li class="px-4">Help</li>
                <hr class="border-secondary">
                <li class="px-4">Support</li>
                <hr class="border-secondary">
                <li class="px-4">Track Your Order</li>
                <hr class="border-secondary">
                <li class="px-4 d-flex gap-4 align-items-center">
                    <a href="https://www.instagram.com" target="_blank" class="text-decoration-none">
                        <i class="bi bi-instagram border rounded-circle d-flex justify-content-center align-items-center"
                            style="width: 40px;height: 40px;"></i>
                    </a>
                    <i class="bi bi-youtube border rounded-circle d-flex justify-content-center align-items-center"
                        style="width: 40px;height: 40px;"></i>

                    <i class="bi bi-facebook border rounded-circle d-flex justify-content-center align-items-center"
                        style="width: 40px;height: 40px;"></i>
                </li>
                <hr class="border-secondary">


            </ul>
        </div>
    </div>


    <div class="container-fluid position-relative p-0">

        <nav
            class="custom-navbar rounded-4 position-absolute z-3 d-flex justify-content-lg-center justify-content-between align-items-center gap-5 p-sm-3 p-2 text-white">
            <i class="bi bi-list list-icon fs-2 d-block d-lg-none"></i>
            <img src="https://techhunk.pk/cdn/shop/files/logo_1.png?v=1756293749&width=210" alt="" width="100px">
            <ul class="list-unstyled d-flex gap-4 m-0 d-none d-lg-flex">
                <a href="./index.php"></a>
                <li>Home</li>
                <a href="./Earbuds.php" class="text-decoration-none text-white">
                    <li>EarBuds</li>
                </a>
                <li>Smart Watches</li>
                <li>Projectors</li>
                <li>Accessories</li>
                <li>Supports</li>
            </ul>
            <div class="d-flex gap-4">
                <i class="bi fs-4 bi-search"></i>
                <a href="./sign-in.php">
                    <i class="bi fs-4 bi-person text-white"></i>
                </a>
                <a href="./add-cart.php">
                    <i class="bi fs-4 bi-bag text-white"></i>
                </a>
            </div>
        </nav>

        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" style="height: 80vh;">
                    <img width="100%" height="100%"
                        src="https://techhunk.pk/cdn/shop/files/gen_3ookppc_11zon.webp?v=1757525647&width=2000"
                        class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item" style="height: 80vh;">
                    <img width="100%" height="100%"
                        src="https://techhunk.pk/cdn/shop/files/gen_3_pcok_11zon.webp?v=1757521393&width=2000"
                        class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item" style="height: 80vh;">
                    <img width="100%" height="100%"
                        src="https://techhunk.pk/cdn/shop/files/sonic_pcok_11zon.webp?v=1757521334&width=2000"
                        class="d-block w-100 object-fit-cover" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>


    <!-- products-->

    <div class="container position-relative ">

      <i class="bi bi-chevron-left  product-chevron shadow-lg rounded-circle d-flex justify-content-center align-items-center fs-5 z-3 left top-50" style="left:-2px;"></i>
      <i class="bi bi-chevron-right product-chevron shadow-lg rounded-circle d-flex justify-content-center align-items-center fs-5 z-3 right" style="right:0px;top:50%;"></i>

        <div class="d-flex gap-4 product my-5 overflow-x-scroll">

            <?php include './config.php';

      $products = "SELECT * FROM product";
      $result = mysqli_query($connection, $products);

      foreach ($result as $row) {



        ?>

            <div class="card flex-shrink-0 p-2 border border-dark rounded-4" style="width: 300px;">
                <div class="d-flex flex-shrink-0 flex-column h-100 justify-content-between">
                    <img src="<?php echo "./product_images/" . $row['image']; ?>
                       " width="100%" alt="">

                    <h4 class="m-0 mt-3">
                        <?php echo $row['name'] ?>
                    </h4>
                    <p class="m-0 text-secondary prod-desc" style="font-size:0.85rem">
                        <?php echo $row['discriptiion'] ?>
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                       <div class="">
                         ⭐⭐⭐⭐<span class="fw-bold">4.8</span>
                       </div>
                       <div class="rounded-circle" style="width: 10px;height: 10px;background:<?php echo $row['color']?>"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3><?php echo $row['price']?></h3>
                        <a href="./single-product.php?data=<?php echo urlencode(json_encode($row)) ?>" class="btn fw-semibold text-primary ">
                            Buy Now
                        </a>
                    </div>
                </div>
            </div>
            <?php
      }
      ?>
        </div>
    </div>

</body>

</html>