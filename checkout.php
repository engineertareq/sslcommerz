<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SslCommerz Checkout Integration</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .checkout-container {
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header-title {
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container">
    <div class="checkout-container">
        <h2 class="header-title text-primary">Checkout Form</h2>

        <form action="checkout_hosted.php" method="POST">
            <div class="row">
                <div class="col-md-7 border-end">
                    <h4 class="mb-3">Billing Details</h4>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="customer_name" value="John Doe" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="customer_email" value="john.doe@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="mobile" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" id="mobile" name="customer_mobile" value="01711111111" required>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address (Optional)</label>
                        <input type="text" class="form-control" id="address" name="customer_address" value="Dhaka, Bangladesh">
                        <small class="text-muted">Note: Your PHP script currently hardcodes address to 'Dhaka'.</small>
                    </div>
                </div>

                <div class="col-md-5">
                    <h4 class="mb-3">Order Summary</h4>
                    
                    <ul class="list-group mb-3">
                        <li class="list-group-item d-flex justify-content-between lh-sm">
                            <div>
                                <h6 class="my-0">Product Name</h6>
                                <small class="text-muted">High-Performance Computer</small>
                            </div>
                            <span class="text-muted">1 Unit</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total (BDT)</span>
                            <strong>
                                <input type="number" name="amount" class="form-control text-end fw-bold" value="1050" style="width: 100px;">
                            </strong>
                        </li>
                    </ul>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Pay Now</button>
                    </div>
                    
                    <div class="mt-3 text-center">
                        <small class="text-muted">Secured by SSLCommerz</small>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>