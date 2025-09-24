<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include './boot.php' ?>
</head>

<body>
    <div class="sign-in-page d-flex justify-content-center align-items-center">
        <div
            class="col-xl-6 col-lg-6 my-5 col-md-8 col-sm-10 col-12 m-auto shadow rounded-4 d-flex justify-content-center align-items-center">
            <div class="sign mt-5">
                <img src="https://cdn.shopify.com/s/files/1/0952/7728/5655/files/logo_1_200x60@2x.webp?v=1757506485.webp"
                    width="70%" alt="">
                <div class="sign-text mt-5">
                    <h1>Sign In</h1>
                    <p>Enter your email and we'll send you a verification code</p>
                </div>
                <form action="./index.php">
                    <div class="form-group">
                        <input type="email" placeholder="Email" class="form-control mb-4 " style="height:4rem;">

                    </div>
                    
                        <button class="btn btn-primary w-100 mb-4 fw-semibold fs-5"
                            style="height:4rem;">Continus</button>
                    
                    <div class="hyperlinks mb-4 d-flex gap-4">
                        <a href="" class="text-decoration-none">Privacy Policy</a>
                        <a href="" class="text-decoration-none">Terms of Services</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>