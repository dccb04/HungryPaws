<!doctype html>
<html class="modern fixed has-top-menu has-left-sidebar-half">

<?php
$title = "Order Receipt | Hungry Paws";

include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/manager/manager-head.php';
$fetch = new fetchClass();
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $orderID = $_GET['id'];
    $orderInfo = $fetch->getOrderInfo($orderID);
    $orderDetails = $fetch->getOrderDetails($orderID);
    $groomingDetail = $fetch->getGroomingDetails($orderID);
    $bookingDetail = $fetch->getBookingDetails($orderID);
} else {
    header("Location: /hungrypaws/manager/orders");
    exit;
}
?>

<body>
    <section class="body">

        <?php
        include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/manager/manager-header.php';
        ?>

        <div class="inner-wrapper">
            <?php
            include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/manager/manager-sidebar.php';
            ?>

            <section role="main" class="content-body content-body-modern mt-0">
                <header class="page-header page-header-left-inline-breadcrumb">
                    <h2 class="font-weight-bold text-6">View Order Receipt</h2>
                </header>


                <!-- start: page -->
                <section class="card">
                    <div class="card-body">
                        <div class="invoice">
                            <header class="clearfix">
                                <div class="row">
                                    <div class="col-sm-6 mt-3">
                                        <h2 class="h2 mt-0 mb-1 text-dark font-weight-bold">ORDER RECEIPT</h2>
                                        <h4 class="h4 m-0 text-dark font-weight-bold">#<?= htmlspecialchars($orderID) ?>
                                        </h4>
                                    </div>
                                    <div class="col-sm-6 text-end mt-3 mb-3">
                                        <div class="ib mb-3">
                                            <img src="/HungryPaws/assets/img/hungrypaws.png" alt="Hungry Paws"
                                                class="invoice-logo" />
                                        </div>
                                    </div>
                                </div>
                            </header>
                            <div class="bill-info">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="bill-to">
                                            <p class="h5 mb-1 text-dark font-weight-semibold">Branch:</p>
                                            <address>
                                                <?= htmlspecialchars($orderInfo['branch_name']) ?>
                                                <br />
                                                <?= htmlspecialchars($orderInfo['address']) ?>
                                                <br />
                                                <?= htmlspecialchars($orderInfo['contact_number']) ?>
                                            </address>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="bill-to text-end">
                                            <p class="mb-0">
                                                <span class="text-dark">Order Date:</span>
                                                <span
                                                    class="value"><?= htmlspecialchars($orderInfo['order_date']) ?></span>
                                            </p>
                                            <p class="mb-0">
                                                <span class="text-dark">Payment Method:</span>
                                                <span
                                                    class="value"><?= htmlspecialchars($orderInfo['payment_method']) ?></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php
                            $hasGrooming = !empty($groomingDetail);
                            $hasHotel = !empty($bookingDetail);

                            $columnClass = ($hasGrooming && $hasHotel) ? 'col-6' : 'col-12';
                            ?>
                            
                            <div class="bill-info mb-2">
                                <div class="row gx-3 flex-nowrap">
                            
                                    <?php if ($hasGrooming): ?>
                                        <?php $pet = $groomingDetail[0]; ?>
                            
                                        <div class="<?= $columnClass ?>">
                                            <div class="bill-to h-100">
                                                <p class="h5 mb-2 text-dark font-weight-semibold">
                                                    Grooming Pet Profile
                                                </p>
                            
                                                <span>
                                                    <strong>Pet Owner:</strong>
                                                    <?= htmlspecialchars($pet['pet_owner']) ?><br>
                            
                                                    <strong>Pet Name:</strong>
                                                    <?= htmlspecialchars($pet['pet_name']) ?><br>
                            
                                                    <strong>Pet Type:</strong>
                                                    <?= htmlspecialchars($pet['pet_type']) ?><br>
                            
                                                    <strong>Breed:</strong>
                                                    <?= htmlspecialchars($pet['pet_breed']) ?><br>
                            
                                                    <strong>Gender:</strong>
                                                    <?= htmlspecialchars($pet['pet_gender']) ?><br>
                            
                                                    <strong>Age:</strong>
                                                    <?= htmlspecialchars($pet['pet_age']) ?><br>
                            
                                                    <strong>Size:</strong>
                                                    <?= htmlspecialchars($pet['pet_size']) ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                            
                                    <?php if ($hasHotel): ?>
                                        <div class="<?= $columnClass ?>">
                                            <div class="bill-to h-100">
                                                <p class="h5 mb-2 text-dark font-weight-semibold">
                                                    Hotel Pet Profile
                                                </p>
                            
                                                <span>
                                                    <strong>Pet Owner:</strong>
                                                    <?= htmlspecialchars($bookingDetail['pet_owner']) ?><br>
                            
                                                    <strong>Pet Name:</strong>
                                                    <?= htmlspecialchars($bookingDetail['pet_name']) ?><br>
                            
                                                    <strong>Pet Type:</strong>
                                                    <?= htmlspecialchars($bookingDetail['pet_type']) ?><br>
                            
                                                    <strong>Gender:</strong>
                                                    <?= htmlspecialchars($bookingDetail['pet_gender']) ?><br>
                            
                                                    <strong>Age:</strong>
                                                    <?= htmlspecialchars($bookingDetail['pet_age']) ?><br>
                            
                                                    <strong>Check-in:</strong>
                                                    <?= date("F d, Y h:i A", strtotime($bookingDetail['check_in_date'])) ?><br>
                            
                                                    <strong>Check-out:</strong>
                                                    <?= date("F d, Y h:i A", strtotime($bookingDetail['check_out_date'])) ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                            
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped align-middle text-dark">
                                    <thead>
                                        <tr class="text-dark">
                                            <th id="cell-id" class="font-weight-semibold">#</th>
                                            <th id="cell-item" class="font-weight-semibold">Product</th>
                                            <th id="cell-price" class="text-center font-weight-semibold">Price</th>
                                            <th id="cell-qty" class="text-center font-weight-semibold">Quantity</th>
                                            <th id="cell-total" class="text-center font-weight-semibold">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $productTotal = 0; ?>

                                        <?php if (!empty($orderDetails)): ?>
                                            <?php foreach ($orderDetails as $orderDetail): ?>

                                                <?php $productTotal += $orderDetail['total_price']; ?>

                                                <tr>
                                                    <td><?= htmlspecialchars($orderDetail['barcode']) ?></td>

                                                    <td class="font-weight-semibold text-dark">
                                                        <?= htmlspecialchars($orderDetail['product_name']) ?>
                                                    </td>

                                                    <td class="text-center">
                                                        ₱<?= number_format($orderDetail['unit_price_at_sale'], 2) ?>
                                                    </td>

                                                    <td class="text-center">
                                                        <?= htmlspecialchars($orderDetail['quantity_sold']) ?>
                                                    </td>

                                                    <td class="text-center">
                                                        ₱<?= number_format($orderDetail['total_price'], 2) ?>
                                                    </td>
                                                </tr>

                                            <?php endforeach; ?>

                                        <?php endif; ?>
                                        <?php $groomingTotal = 0; ?>

                                        <?php
                                        if (!empty($groomingDetail)):
                                            foreach ($groomingDetail as $groom):

                                                $groomingTotal += $groom['price'];
                                                ?>
                                                <tr>
                                                    <td>
                                                        <?= htmlspecialchars($groom['service_id']) ?>
                                                    </td>

                                                    <td class="font-weight-semibold text-dark">
                                                        <?= htmlspecialchars($groom['grooming_name']) ?>
                                                    </td>

                                                    <td class="text-center">
                                                        ₱<?= number_format($groom['price'], 2) ?>
                                                    </td>

                                                    <td class="text-center">
                                                        1
                                                    </td>

                                                    <td class="text-center">
                                                        ₱<?= number_format($groom['price'], 2) ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            endforeach;
                                        endif;
                                        ?>

                                        <?php $hotelTotal = 0; ?>

                                        <?php if (!empty($bookingDetail)): ?>

                                            <?php $hotelTotal += $bookingDetail['cost']; ?>

                                            <tr>
                                                <td>
                                                    <?= htmlspecialchars($bookingDetail['booking_id']) ?>
                                                </td>

                                                <td class="font-weight-semibold text-dark">
                                                    <?= htmlspecialchars($bookingDetail['hotel_name']) ?>
                                                </td>

                                                <td class="text-center">
                                                    ₱<?= number_format($bookingDetail['cost'], 2) ?>
                                                </td>

                                                <td class="text-center">
                                                    1
                                                </td>

                                                <td class="text-center">
                                                    ₱<?= number_format($bookingDetail['cost'], 2) ?>
                                                </td>
                                            </tr>

                                        <?php endif; ?>

                                        <tr>
                                            <td colspan="5" class="text-center">
                                                <strong>--- Nothing Follows ---</strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>


                            <?php
                            $grandTotal = $productTotal + $groomingTotal + $hotelTotal;
                            ?>

                            <div class="invoice-summary">
                                <div class="row justify-content-end">
                                    <div class="col-sm-5">
                                        <table class="table h6 text-dark">
                                            <tbody>

                                                <tr class="b-top-0">
                                                    <td>Products Total</td>
                                                    <td class="text-end">
                                                        ₱ <?= number_format($productTotal, 2) ?>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>Pet Grooming Total</td>
                                                    <td class="text-end">
                                                        ₱ <?= number_format($groomingTotal, 2) ?>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>Pet Hotel Total</td>
                                                    <td class="text-end">
                                                        ₱ <?= number_format($hotelTotal, 2) ?>
                                                    </td>
                                                </tr>

                                                <tr class="h5">
                                                    <td><strong>Grand Total</strong></td>
                                                    <td class="text-end">
                                                        <strong>
                                                            ₱ <?= number_format($grandTotal, 2) ?>
                                                        </strong>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <?php
                            $comment = '';

                            if (!empty($groomingDetail)) {
                                $comment = trim($groomingDetail[0]['comment']);
                            }
                            ?>

                            <?php if (!empty($comment)): ?>
                                <div class="bill-info mt-3">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="bill-to">
                                                <p class="h5 mb-2 text-dark font-weight-semibold">
                                                    Grooming Notes / Special Instructions
                                                </p>

                                                <p class="mb-0">
                                                    <?= nl2br(htmlspecialchars($comment)) ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>
                    <div class="d-grid gap-3 d-md-flex justify-content-md-end me-2">
                        <a href="print-receipt?id=<?= urlencode($orderID) ?>" target="_blank"
                            class="btn btn-success ms-3"><i class="fas fa-print"></i> Print</a>
                        <a href="orders" class="btn btn-primary ms-3"><i class="fas fa-arrow-left"></i> Back</a>

                    </div>
        </div>


    </section>
    <!-- end: page -->
    </section>
    </div>
    </section>


    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/manager/logout-modal.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/vendor.php';
    ?>

    <!-- Specific Page Vendor -->

    <script src="/HungryPaws/assets/vendor/datatables/media/js/jquery.dataTables.min.js"></script>
    <script src="/HungryPaws/assets/vendor/datatables/media/js/dataTables.bootstrap5.min.js"></script>
    <script src="/HungryPaws/assets/js/manager/notification.js"></script>

    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/theme.php';
    ?>

    <!-- Examples -->
    <script src="/HungryPaws/assets/js/examples/examples.header.menu.js"></script>
    <script src="/HungryPaws/assets/js/examples/examples.ecommerce.datatables.list.js"></script>

</body>

</html>