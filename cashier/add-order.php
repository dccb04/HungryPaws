<!doctype html>
<html class="modern fixed has-top-menu has-left-sidebar-half">

<?php
$title = "Add Order | Hungry Paws";

include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/cashier/cashier-head.php';
$fetch = new fetchClass();
$branch = $fetch->getBranchDetails($branch_id);
$products = $fetch->getCashierProducts($branch_id);
$groomers = $fetch->getGroomerList($branch_id);
?>

<body>
    <section class="body">

        <?php
        include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/cashier/cashier-header.php';
        ?>

        <div class="inner-wrapper">
            <?php
            include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/cashier/cashier-sidebar.php';
            ?>

            <section role="main" class="content-body content-body-modern mt-0">
                <header class="page-header page-header-left-inline-breadcrumb">
                    <h2 class="font-weight-bold text-6">Add Order</h2>
                </header>


                <div id="scannerIndicator" class="position-fixed end-0 mt-4 me-4" style="z-index: 2000; top: 10%;">
                    <div class="card shadow-lg border-0">
                        <div class="card-body py-2 px-3 d-flex align-items-center gap-2">
                            <div id="scannerIcon" class="text-secondary">
                                <i class="bi bi-upc-scan fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Scanner</small>
                                <span id="scannerStatus" class="fw-bold text-dark">Idle</span>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- start: page -->
                <form class="order-details action-buttons-fixed" method="post" id="addOrderForm">
                    <div class="row">
                        <div class="col-xl-4 mb-4 mb-xl-0">

                            <div class="card card-modern">
                                <div class="card-header">
                                    <h2 class="card-title">General</h2>
                                </div>
                                <div class="card-body">
                                    <div class="form-row">
                                        <div class="form-group col mb-3">
                                            <label class="d-block">Service</label>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input service-checkbox" type="checkbox"
                                                    name="service[]" id="grooming_select" value="grooming">
                                                <label class="form-check-label" for="grooming_select">Pet
                                                    Grooming</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input service-checkbox" type="checkbox"
                                                    name="service[]" id="hotel_select" value="pet_hotel">
                                                <label class="form-check-label" for="hotel_select">Pet
                                                    Hotel</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col mb-3">
                                            <label>Payment Method</label>
                                            <select class="form-control form-control-modern" name="paymentMethod"
                                                id="paymentMethod" data-plugin-selectTwo>
                                                <option value="" selected disabled>Select Payment Method</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Gcash">Gcash</option>
                                                <option value="Maya">Maya</option>
                                                <option value="Bank Transfer">Bank Transfer</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-xl-8">

                            <div class="card card-modern">
                                <div class="card-header">
                                    <h2 class="card-title">Order Details</h2>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-xl-auto me-xl-5 pe-xl-5 mb-4 mb-xl-0">
                                            <h3 class="text-color-dark font-weight-bold text-4 line-height-1 mt-0 mb-3">
                                                BRANCH</h3>
                                            <ul class="list list-unstyled list-item-bottom-space-0">
                                                <li><strong><?= htmlspecialchars($branch['branch_name']) ?></strong>
                                                </li>
                                                <li><?= htmlspecialchars($branch['address']) ?></li>
                                            </ul>
                                            <strong class="d-block text-color-dark mt-3">Contact Number:</strong>
                                            <p class="text-color-dark">
                                                <?= htmlspecialchars($branch['contact_number']) ?>
                                            </p>
                                            <strong class="d-block text-color-dark mt-3">Cashier:</strong>
                                            <p class="text-color-dark">
                                                <?= htmlspecialchars($first_name . ' ' . $last_name) ?>
                                            </p>
                                            <strong class="d-block text-color-dark mt-3">Services Availed:</strong>
                                            <p class="text-color-dark" id="serviceAvailed">
                                                None
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="card card-modern">
                                <div class="card-header">
                                    <h2 class="card-title">Pet Grooming Details</h2>
                                </div>
                                <div class="card-body" id="groomingCardBody">
                                    <div class="row">
                                        <div class="col-md-6">

                                            <div class="form-group mb-3">
                                                <label>Select Groomer</label>
                                                <select class="form-control form-control-modern" name="groomerSelect"
                                                    id="groomerSelect" data-plugin-selectTwo>
                                                    <?php if (!empty($groomers)): ?>
                                                        <option value="" disabled selected>Select Groomer</option>
                                                        <?php foreach ($groomers as $groomer): ?>
                                                            <option value="<?= htmlspecialchars($groomer['user_id']) ?>">
                                                                <?= htmlspecialchars($groomer['first_name'] . ' ' . $groomer['last_name']) ?>
                                                            </option>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <option value="" disabled selected>No Groomers Available</option>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label>Pet Type</label>
                                                <select class="form-control form-control-modern" name="groomingPetType"
                                                    id="groomingPetType" data-plugin-selectTwo>
                                                    <option value="" selected disabled>Select Pet Type</option>
                                                    <option value="DOG">Dog</option>
                                                    <option value="CAT">Cat</option>
                                                    <option value="OTHER">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label>Pet Breed</label>
                                                <select class="form-control form-control-modern" name="groomingPetBreed"
                                                    id="groomingPetBreed" data-plugin-selectTwo>

                                                    <option value="" selected disabled>
                                                        Select Pet Breed
                                                    </option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="groomingPetName">Pet Name</label>
                                                <input type="text" class="form-control form-control-modern"
                                                    name="groomingPetName" id="groomingPetName"
                                                    placeholder="Enter Pet Name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="groomingPetOwner">Pet Owner's Name</label>
                                                <input type="text" class="form-control form-control-modern"
                                                    name="groomingPetOwner" id="groomingPetOwner"
                                                    placeholder="Enter Owner Name">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label>Pet Gender</label>
                                                <select class="form-control form-control-modern"
                                                    name="groomingPetGender" id="groomingPetGender"
                                                    data-plugin-selectTwo>

                                                    <option value="" selected disabled>
                                                        Select Pet Gender
                                                    </option>

                                                    <option value="Male">
                                                        Male
                                                    </option>

                                                    <option value="Female">
                                                        Female
                                                    </option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="petAge">Pet Age</label>
                                                <input type="number" class="form-control form-control-modern"
                                                    name="petAge" id="petAge" placeholder="Enter Pet Age">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label>Pet Size</label>
                                                <select class="form-control form-control-modern" name="groomingPetSize"
                                                    id="groomingPetSize" data-plugin-selectTwo>

                                                    <option value="" selected disabled>
                                                        Select Pet Size
                                                    </option>
                                                    <option value="Small">
                                                        Small
                                                    </option>
                                                    <option value="Medium">
                                                        Medium
                                                    </option>
                                                    <option value="Large">
                                                        Large
                                                    </option>
                                                    <option value="XL">
                                                        XL
                                                    </option>
                                                    <option value="Giant">
                                                        Giant
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group mb-3">
                                                <label>Grooming Option</label>
                                                <select class="form-control form-control-modern" id="groomingOption"
                                                    name="groomingOption[]" multiple data-plugin-selectTwo>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group mb-3">
                                                <label>Comments / Special Instructions</label>
                                                <textarea class="form-control form-control-modern" id="groomingComments"
                                                    name="groomingComments" rows="4"
                                                    placeholder="Enter any special grooming requests, pet behavior, allergies, health conditions, or other notes..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="card card-modern">
                                <div class="card-header">
                                    <h2 class="card-title">Pet Hotel Booking Details</h2>
                                </div>
                                <div class="card-body" id="petHotelCardBody">
                                    <div class="form-group mb-3" id="samePetProfileContainer" style="display: none;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="samePetProfile" checked>

                                            <label class="form-check-label" for="samePetProfile">
                                                Same pet profile as Grooming
                                            </label>
                                        </div>
                                    </div>
                                    <div id="hotelPetProfile">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Pet Type</label>
                                                    <select class="form-control form-control-modern" name="hotelPetType"
                                                        id="hotelPetType" data-plugin-selectTwo>
                                                        <option value="" selected disabled>Select Pet Type</option>
                                                        <option value="DOG">Dog</option>
                                                        <option value="CAT">Cat</option>
                                                        <option value="OTHER">Other</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="hotelPetName">Pet Name</label>
                                                    <input type="text" class="form-control form-control-modern"
                                                        name="hotelPetName" id="hotelPetName"
                                                        placeholder="Enter Pet Name">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="hotelPetOwner">Pet Owner's Name</label>
                                                    <input type="text" class="form-control form-control-modern"
                                                        name="hotelPetOwner" id="hotelPetOwner"
                                                        placeholder="Enter Pet Owner's Name">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label>Pet Gender</label>
                                                    <select class="form-control form-control-modern"
                                                        name="hotelPetGender" id="hotelPetGender" data-plugin-selectTwo>

                                                        <option value="" selected disabled>
                                                            Select Pet Gender
                                                        </option>

                                                        <option value="Male">
                                                            Male
                                                        </option>

                                                        <option value="Female">
                                                            Female
                                                        </option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="hotelPetAge">Pet Age</label>
                                                    <input type="number" class="form-control form-control-modern"
                                                        name="hotelPetAge" id="hotelPetAge" placeholder="Enter Pet Age">
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group mb-3">
                                                <label>Room Type</label>
                                                <select class="form-control form-control-modern" id="roomType"
                                                    name="roomType" data-plugin-selectTwo>
                                                    <option value="" disabled selected>
                                                        Select Room Type
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <!-- Check In -->
                                        <div class="col-md-6">
                                            <label class="mb-2">Check In</label>

                                            <div class="row">
                                                <div class="col-md-7">
                                                    <div class="form-group mb-3">
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <i class="fas fa-calendar-alt"></i>
                                                            </span>

                                                            <input type="text" data-plugin-datepicker
                                                                class="form-control form-control-modern"
                                                                name="checkinDate" id="checkinDate"
                                                                placeholder="Select Date">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-5">
                                                    <div class="form-group mb-3">
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <i class="fas fa-clock"></i>
                                                            </span>

                                                            <input type="time" class="form-control form-control-modern"
                                                                name="checkinTime" id="checkinTime">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Check Out -->
                                        <div class="col-md-6">
                                            <label class="mb-2">Check Out</label>

                                            <div class="row">
                                                <div class="col-md-7">
                                                    <div class="form-group mb-3">
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <i class="fas fa-calendar-alt"></i>
                                                            </span>

                                                            <input type="text" data-plugin-datepicker
                                                                class="form-control form-control-modern"
                                                                name="checkoutDate" id="checkoutDate"
                                                                placeholder="Select Date">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-5">
                                                    <div class="form-group mb-3">
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <i class="fas fa-clock"></i>
                                                            </span>

                                                            <input type="time" class="form-control form-control-modern"
                                                                name="checkoutTime" id="checkoutTime">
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

                    <div class="row">
                        <div class="col">
                            <div class="card card-modern">
                                <div class="card-header">
                                    <h2 class="card-title">Items</h2>
                                </div>

                                <div class="card-body">

                                    <div class="table-responsive">
                                        <table
                                            class="table table-ecommerce-simple table-ecommerce-simple-border-bottom table-borderless table-striped mb-0"
                                            id="datatable-add-order" style="min-width: 700px;">

                                            <thead>
                                                <tr>
                                                    <th width="8%" class="ps-4">Category</th>
                                                    <th width="42%">Description</th>
                                                    <th width="15%" class="text-end">Unit Price</th>
                                                    <th width="15%" class="text-center">Qty</th>
                                                    <th width="15%" class="text-end">Total</th>
                                                    <th width="5%" class="text-center">Remove</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                            </tbody>

                                        </table>
                                    </div>

                                    <div class="row justify-content-end flex-column flex-lg-row my-4">

                                        <!-- Product Subtotal -->
                                        <div class="col-auto me-5">

                                            <h3 class="font-weight-bold text-color-dark text-4 mb-3">
                                                Product Subtotal
                                            </h3>

                                            <span class="d-flex align-items-center">
                                                <span id="itemCount">0 Item(s)</span>

                                                <i class="fas fa-chevron-right text-color-primary px-3"></i>

                                                <b class="text-color-dark text-xxs">
                                                    ₱<span id="subTotalAmount">0.00</span>
                                                </b>
                                            </span>

                                        </div>

                                        <!-- Service Subtotal -->
                                        <div class="col-auto me-5">

                                            <h3 class="font-weight-bold text-color-dark text-4 mb-3">
                                                Service Subtotal
                                            </h3>

                                            <span class="d-flex align-items-center">
                                                <span id="serviceCount">0 Service(s)</span>

                                                <i class="fas fa-chevron-right text-color-primary px-3"></i>

                                                <b class="text-color-dark text-xxs">
                                                    ₱<span id="serviceTotal">0.00</span>
                                                </b>
                                            </span>

                                        </div>

                                        <!-- Grand Total -->
                                        <div class="col-auto">

                                            <h3 class="font-weight-bold text-color-dark text-4 mb-3">
                                                Grand Total
                                            </h3>

                                            <span class="d-flex align-items-center justify-content-lg-end">
                                                <strong class="text-color-dark text-5">
                                                    ₱<span id="orderTotal">0.00</span>
                                                </strong>
                                            </span>

                                            <input type="hidden" name="orderTotalVal" id="orderTotalVal">

                                        </div>

                                    </div>

                                    <p class="subtitle mb-0">
                                        Press F2 to scan barcode of products.
                                    </p>

                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="row action-buttons align-items-start align-items-md-center">
                        <div class="col-12 col-md-auto">
                            <a href="#modalForm"
                                class="modal-with-form btn dynamic-role-btn btn-px-4 py-3 d-flex align-items-center font-weight-semibold line-height-1">
                                <i class="bx bx-plus text-4 me-2"></i> Add Product
                            </a>
                        </div>

                        <div class="col-12 col-md-auto px-md-0 mt-3 mt-md-0">
                            <button type="submit"
                                class="submit-button btn btn-success btn-px-4 py-3 d-flex align-items-center font-weight-semibold line-height-1"
                                data-loading-text="Loading...">
                                <i class="bx bx-save text-4 me-2"></i> Save Order
                            </button>
                        </div>

                        <div class="col-12 col-md-auto mt-3 mt-md-0 ms-md-auto text-start text-md-end">
                            <a href="orders" class="btn btn-danger btn-px-4 py-3 border font-weight-semibold text-3">
                                Cancel
                            </a>
                        </div>
                    </div>
                    <input type="hidden" name="orderBranch" id="orderBranch"
                        value="<?= htmlspecialchars($branch['branch_id']) ?>">
                    <input type="hidden" name="orderCashier" id="orderCashier"
                        value="<?= htmlspecialchars($user_id) ?>">

                </form>
                <!-- end: page -->
                <form class="opacity-0">
                    <input type="text" id="barcodeInput" autocomplete="off" placeholder="Scan barcode here">
                </form>

            </section>
        </div>
    </section>


    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/cashier/add-order-modal.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/cashier/logout-modal.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/vendor.php';
    ?>

    <!-- Specific Page Vendor -->
    <script src="/HungryPaws/assets/vendor/jquery-validation/jquery.validate.js"></script>
    <script src="/HungryPaws/assets/vendor/select2/js/select2.js"></script>
    <script src="/HungryPaws/assets/vendor/dropzone/dropzone.js"></script>
    <script src="/HungryPaws/assets/vendor/pnotify/pnotify.custom.js"></script>
    <script src="/HungryPaws/assets/vendor/jquery-ui/jquery-ui.js"></script>
    <script src="/HungryPaws/assets/vendor/jqueryui-touch-punch/jquery.ui.touch-punch.js"></script>
    <script src="/HungryPaws/assets/vendor/bootstrap-multiselect/js/bootstrap-multiselect.js"></script>
    <script src="/HungryPaws/assets/vendor/jquery-maskedinput/jquery.maskedinput.js"></script>
    <script src="/HungryPaws/assets/vendor/bootstrap-tagsinput/bootstrap-tagsinput.js"></script>
    <script src="/HungryPaws/assets/vendor/bootstrap-timepicker/js/bootstrap-timepicker.js"></script>
    <script src="/HungryPaws/assets/vendor/fuelux/js/spinner.js"></script>
    <script src="/HungryPaws/assets/vendor/dropzone/dropzone.js"></script>
    <script src="/HungryPaws/assets/vendor/bootstrap-markdown/js/markdown.js"></script>
    <script src="/HungryPaws/assets/vendor/bootstrap-markdown/js/to-markdown.js"></script>
    <script src="/HungryPaws/assets/vendor/bootstrap-markdown/js/bootstrap-markdown.js"></script>
    <script src="/HungryPaws/assets/vendor/summernote/summernote-bs4.js"></script>
    <script src="/HungryPaws/assets/vendor/bootstrap-maxlength/bootstrap-maxlength.js"></script>
    <script src="/HungryPaws/assets/vendor/ios7-switch/ios7-switch.js"></script>
    <script src="/HungryPaws/assets/vendor/datatables/media/js/jquery.dataTables.min.js"></script>
    <script src="/HungryPaws/assets/vendor/datatables/media/js/dataTables.bootstrap5.min.js"></script>

    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/HungryPaws/includes/theme.php';
    ?>
    <script src="/HungryPaws/assets/js/order/add-order.js"></script>

    <!-- Examples -->
    <script src="/HungryPaws/assets/js/examples/examples.header.menu.js"></script>
    <script src="/HungryPaws/assets/js/examples/examples.ecommerce.datatables.list.js"></script>

</body>

</html>