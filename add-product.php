<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include './boot.php' ?>
</head>

<body class="overflow-hidden">

    <div class="row">
        <?php include './admin-sidebar.php' ?>

        <div class="col-xl-10 col-lg-9 col-md-8">
            <form action="./add-product-data.php" method="POST" enctype="multipart/form-data" class="container p-5"
                style="overflow-y:scroll;height:100vh;">
                <h2>Product Detail</h2>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Product Name</label>
                            <input type="text" name="name" placeholder="e.g  Smart Watch..." class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Product Color</label>
                            <input type="color" name="color" placeholder="e.g  Smart Watch..."
                                class="form-control form-control-color w-100">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="Descrip" class="form-label">Description</label>
                    <textarea name="description" id="Descrip" class="form-control" rows='4'
                        placeholder="Smart Watches with...">   </textarea>
                </div>
                <h2>Pricing Detail</h2>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Product Price</label>
                            <input type="number" name="price" placeholder="e.g  4900 ..." class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Product Discounted Price</label>
                            <input type="number" name="discount" placeholder="e.g  20%..." class="form-control w-100">
                        </div>
                    </div>
                </div>

                <label for="product_name"
                    class="w-100 form-control bg-body-secondary my-3 mb-4 d-flex justify-content-center align-items-center"
                    style="height: 200px;">
                    <input type="file" name="image" id="product_name" class="d-none ">
                    <i class="bi bi-images  fs-1"></i>

                </label>

                <button class="btn btn-dark w-100 my-2">Add product</button>

            </form>
        </div>
    </div>
</body>

</html>