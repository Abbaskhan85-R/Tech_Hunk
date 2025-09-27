<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">


    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="shortcut icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ6OIKBl6n5s0uF1QtfZbdhUz_WPjojH0SiSA&s" type="image/x-icon">

    <link rel="stylesheet" href="./style.css">

    <title>TechHunk</title>


    <script defer src="./script.js"></script>

</head>

<body>
    <?php include './page-navbar.php' ;
    $data = $_GET['data'];
    $product_data = json_decode($data);
    ?>

    <div class="col-xl-8 col-md-8 col-11 mx-auto" style="margin-top: 6rem;">
        <div class="row">
            <div class="col-lg-6 border-end min-vh-100">
                <form action="./order.php" method="POST">
                    <input type="hidden" name="product_info" value="<?php echo urlencode($data)?>">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="">Contact</h3>
                        <a href="" class="fs-5 text-primary">
                            sign in
                        </a>
                    </div>


                    <div class="input-div position-relative">
                        <p class="text-secondary m-0 px-2 position-absolute my-placeholder" style="font-size: 0.7rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Enter Mobile number or Email</p>
                        <input type="text" name="email" class="form-control py-3 email-input">
                    </div>


                    <h5 class="mt-4">Delivery</h5>
                    <div class="input-div position-relative">
                        <p class="text-secondary m-0 position-absolute" style="font-size: 0.9rem;top:20%;transform:translate(12px,-50%);pointer-events:none;transition:all 0.5s">Country / Region</p>
                        <select type="text" class="form-control py-3 email-input">
                            <option value="pakistan">pakistan</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="input-div position-relative mt-4">
                                <p class="text-secondary m-0 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">First Name (optional)</p>
                                <input type="text" name="firstname" class="form-control py-3 email-input">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-div position-relative mt-4">
                                <p class="text-secondary m-0 mb-2 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Last Name (optional)</p>
                                <input type="text" name="lastname" class="form-control py-3 email-input">
                            </div>
                        </div>
                    </div>


                    <div class="input-div position-relative mt-4">
                        <p class="text-secondary m-0 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Address</p>
                        <input type="text" name="address" class="form-control py-3 email-input">
                    </div>

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="input-div position-relative mt-4">
                                <p class="text-secondary m-0 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">City</p>
                                <input type="text" name="city" class="form-control py-3 email-input">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-div position-relative mt-4">
                                <p class="text-secondary m-0 mb-2 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Postal Code (optional)</p>
                                <input type="text" name="postal" class="form-control py-3 email-input">
                            </div>
                        </div>
                    </div>


                    <div class="input-div position-relative mt-4">
                        <p class="text-secondary m-0 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Phone</p>
                        <input type="text" name="phone" class="form-control py-3 email-input">
                    </div>
                    <div class="radio" class="mt-5">
                        <input type="checkbox"> Save this information for next time
                    </div>

                    <!-- shippping method -->

                    <h3 class="mt-5">shopping method</h3>
                    <div class="input-div  position-relative mt-2 ">
                        <div class="ship d-flex justify-content-between">
                            <p class="text-dark m-0 px-2 position-absolute my-placeholder" style="font-size: 1rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Free shippping</p>
                            <p class="m-0 px-2 text-dark fw-bold position-absolute myaceholder" style="font-size: 1rem;top:50%;right:0;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">FREE</p>
                            <input type="text" name="free" class="form-control py-3 border-primary rounded-4 email-input" style="background-color: #f5f6ff;">
                        </div>
                    </div>


                    <h3 class="mt-5">Payment</h3>
                    <div class="input-div  position-relative mt-2 mb-2">
                        <div class="ship d-flex justify-content-between">
                            <p class="text-dark m-0 px-2 position-absolute my-placeholder" style="font-size: 1rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Cash on Delivery(COD)</p>

                            <input type="text" name="cash" class="form-control py-3 border-primary rounded-4 email-input" style="background-color: #f5f6ff;">
                        </div>
                    </div>

                    <!-- Billing Address -->

                    <h4 class="mt-4">Billing Address</h4>

                    <div class="accordion mb-5" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="w-100 bg-white border" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <div class="radio  d-flex align-items-center gap-3">
                                        <input type="checkbox" name="saveinfo">
                                        <p style="font-size: 20px;">same is shippping Address</p>
                                    </div>
                                </button>
                            </h2>

                        </div>
                        <div class="accordion-item border-2">
                            <h2 class="accordion-header">
                                <input name="newinfo" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Use a Diffrent Billing Address
                                </input>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="input-div position-relative">
                                            <p class="text-secondary m-0 position-absolute" style="font-size: 0.9rem;top:20%;transform:translate(12px,-50%);pointer-events:none;transition:all 0.5s">Country / Region</p>
                                            <select type="text" class="form-control py-3 email-input">
                                                <option value="pakistan">pakistan</option>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="input-div position-relative mt-4">
                                                    <p class="text-secondary m-0 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">First Name (optional)</p>
                                                    <input type="text" name="newfname" class="form-control py-3 email-input">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="input-div position-relative mt-4">
                                                    <p class="text-secondary m-0 mb-2 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Last Name (optional)</p>
                                                    <input type="text" name="newlname" class="form-control py-3 email-input">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="input-div position-relative mt-4">
                                            <p class="text-secondary m-0 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Address</p>
                                            <input type="text" name="newaddress" class="form-control py-3 email-input">
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="input-div position-relative mt-4">
                                                    <p class="text-secondary m-0 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">City</p>
                                                    <input type="text" name="newcity" class="form-control py-3 email-input">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="input-div position-relative mt-4">
                                                    <p class="text-secondary m-0 mb-2 px-2 position-absolute my-placeholder" style="font-size: 0.9rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Postal Code (optional)</p>
                                                    <input type="text" name="newpostalcode" class="form-control py-3 email-input">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="input-div  position-relative mt-2 ">
                                            <div class="ship d-flex justify-content-between">
                                                <p class="text-dark m-0 px-2 position-absolute my-placeholder" style="font-size: 1rem;top:50%;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;">Phone (optional)</p>
                                                <p class="m-0 px-2 text-dark fw-bold position-absolute my-placeholder" style="font-size: 1rem;top:50%;right:10px;transform:translate(1px,-50%);pointer-events:none;transition:all 0.5s; z-index: 1;"><i class="bi bi-question-circle"></i></p>
                                                <input type="text" name="newphone" class="form-control py-3 border-primary email-input" style="background-color: #f5f6ff;">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <button class="btn btn-primary w-100 mb-2 p-3">complete order</button>


            </div>
            </form>
            <div class="col-lg-6 bg-body-tertiary min-vh-100">
                <div class="container py-5">
                    <div class="p-4">
                        <div class="row align-items-center mb-3">
                            <div class="col-auto">
                                <div class="product-container">
                                    <img src="./product_images/<?php echo $product_data->image?>" class="product-img" alt="TH Beast Smart Watch">
                                    <!-- <span class="quantity-badge">1</span> -->
                                </div>
                            </div>
                            <div class="col">
                                <h6 class="mb-1 fw-bold"><?php echo $product_data->name?></h6>
                                <small class="text-muted"><?php echo $product_data->color?></small>
                            </div>
                            <div class="col-auto">
                                <span class="fw-bold">RS. <?php echo $product_data->discount_price?></span>
                            </div>
                        </div>

                    

                        <div class="row mb-2">
                            <div class="col">Subtotal</div>
                            <div class="col-auto fw-bold">RS. <?php echo $product_data->discount_price?></div>
                        </div>

                        <div class="row mb-4">
                            <div class="col d-flex align-items-center">
                                Shipping
                                <span class="ms-1 text-muted" data-bs-toggle="tooltip" title="Shipping charges will be calculated at checkout">
                                    <i class="bi bi-question-circle"></i>
                                </span>
                            </div>
                            <div class="col-auto">
                                <div style="width:40px;height:15px;background:#e5e5e5;border-radius:8px;"></div>
                            </div>
                        </div>

                        

                        <div class="row">
                            <div class="col">
                                <h5 class="fw-bold">Total</h5>
                            </div>
                            <div class="col-auto">
                                <h5 class="fw-bold">PKR RS. <?php echo $product_data->discount_price?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>

    <script>
        let my_placeholder = document.querySelectorAll('.my-placeholder')
        let email_input = document.querySelectorAll('.email-input')

        email_input.forEach((item, index) => {
            item.addEventListener('input', () => {
                if (item.value.length > 0) {
                    my_placeholder[index].style.transform = 'translate(1px,-120%)'
                    item.style.transform = 'translateY(5px)'
                } else {
                    my_placeholder[index].style.transform = 'translate(1px,-50%)'
                    item.style.transform = 'translateY(0px)'

                }
            })
        })
    </script>

</body>

</html>