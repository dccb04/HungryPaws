$(document).ready(function () {
  $(".modal-with-form").magnificPopup({
    type: "inline",
    preloader: false,
    modal: true,
  });

  $(document).on("click", ".modal-dismiss", function (e) {
    e.preventDefault();
    $.magnificPopup.close();
  });

  $("#productSelect").select2({
    theme: "bootstrap",
    dropdownParent: $("#modalForm"),
    placeholder: "Select Product",
    allowClear: true,
    width: "100%",
  });

  handleServiceSelect();
});
$("#barcodeInput").focus();

$("#barcodeInput").on("focus", function () {
  updateScanner("Ready", "text-success", "bi-dot");
});

$("#barcodeInput").on("blur", function () {
  updateScanner("Idle", "text-dark", "bi-upc-scan");
});

$("#barcodeInput").on("keypress", function (e) {
  if (e.which === 13) {
    e.preventDefault();
    const barcode = $(this).val().trim();
    if (!barcode) return;

    updateScanner("Scanning...", "text-warning", "bi-hourglass-split");

    $.ajax({
      url: "/HungryPaws/backend/cashier/search-product.php",
      type: "POST",
      dataType: "json",
      data: { barcode: barcode },
      success: function (res) {
        if (res.status === "success") {
          updateScanner("Product found", "text-primary", "bi-check-circle");

          const product = res.data;
          $("#productSelect").val(product.id).trigger("change");
          $("#quantity").val(1);

          $.magnificPopup.open({
            items: { src: "#modalForm" },
            type: "inline",
          });

          setTimeout(() => $("#quantity").focus(), 200);
        } else {
          updateScanner("Not found", "text-danger", "bi-x-circle");
        }

        $("#barcodeInput").val("");

        setTimeout(() => {
          updateScanner("Ready", "text-success", "bi-dot");
        }, 1000);
      },
    });
  }
});

$(document).on("keydown", function (e) {
  if (e.key === "F2") {
    $("#barcodeInput").focus();
  }
});

$("#productSelect").on("change", function () {
  const price = $(this).find(":selected").data("price");
  const stock = $(this).find(":selected").data("stock");
  $("#price").val(price);
  $("#quantity").attr("max", stock);
});

$("#modalForm").on("keydown", function (e) {
  if (e.key === "Enter") {
    e.preventDefault();
    document.getElementById("addProductBtn").click();
  }
});

$("#addProductBtn").click(function (e) {
  e.preventDefault();

  const productId = $("#productSelect").val();
  const selectedOption = $("#productSelect option:selected");

  const productName = selectedOption.text().trim();
  const barcode = selectedOption.data("barcode");
  const price = parseFloat(selectedOption.data("price"));
  const stock = parseInt(selectedOption.data("stock"), 10);
  const quantity = parseInt($("#quantity").val(), 10);

  if (!productId) {
    showWarningAlert("Please select a product.");
    return;
  }

  if (!quantity || quantity <= 0) {
    showWarningAlert("Please enter a valid quantity.");
    return;
  }

  if (stock <= 0) {
    showWarningAlert(`No stock available for ${productName}.`);
    return;
  }

  if (quantity > stock) {
    showWarningAlert(
      `Only ${stock} units available in stock for ${productName}.`,
    );
    return;
  }

  const existingRow = $(
    `#datatable-add-order tbody tr[data-id="${productId}"]`,
  );

  // Product already exists
  if (existingRow.length) {
    let currentQty = parseInt(existingRow.find(".qty-display").text());

    let newQty = currentQty + quantity;

    if (newQty > stock) {
      showWarningAlert(`Only ${stock} units available for ${productName}.`);
      return;
    }

    existingRow.find(".qty-display").text(newQty);
    existingRow.find(".qty-hidden").val(newQty);

    updateRow(existingRow);
  } else {
    const total = (price * quantity).toFixed(2);

    $("#datatable-add-order tbody").append(`
<tr
    data-type="PRODUCT"
    data-id="${productId}"
    data-stock="${stock}">

    <td class="ps-4">

        <span class="badge badge-primary">
            Product
        </span>

        <br>

        <small>${barcode}</small>

        <input type="hidden"
            name="products[${productId}][id]"
            value="${productId}">

    </td>

    <td>

        ${productName}

        <input
            type="hidden"
            name="products[${productId}][name]"
            value="${productName}">

    </td>

    <td class="text-end">

        ₱${price.toFixed(2)}

        <input
            type="hidden"
            name="products[${productId}][price]"
            value="${price}">

    </td>

    <td class="text-center">

        <div class="d-inline-flex align-items-center">

            <button
                type="button"
                class="btn btn-default btn-xs btn-minus">

                <i class="fas fa-minus"></i>

            </button>

            <span class="qty-display mx-2 fw-bold">
                ${quantity}
            </span>

            <button
                type="button"
                class="btn btn-default btn-xs btn-plus">

                <i class="fas fa-plus"></i>

            </button>

        </div>

        <input
            type="hidden"
            class="qty-hidden"
            name="products[${productId}][quantity]"
            value="${quantity}">

    </td>

    <td
        class="text-end row-total"
        data-price="${price}">

        ₱${total}

        <input
            type="hidden"
            class="total-hidden"
            name="products[${productId}][total]"
            value="${total}">

    </td>

    <td class="text-center">

        <button
            type="button"
            class="btn btn-danger btn-xs remove-product">

            <i class="bx bx-trash"></i>

        </button>

    </td>

</tr>
`);
  }

  updateOrderSummary();

  $("#orderTotalVal").val($("#orderTotal").text());

  $.magnificPopup.close();

  $("#productSelect").val("").trigger("change");
  $("#quantity").val("");
});

let rowToRemove = null;

$(document).on("click", ".remove-product", function (e) {
  e.preventDefault();
  rowToRemove = $(this).closest("tr");

  $.magnificPopup.open({
    items: { src: "#confirmRemoveModal" },
    type: "inline",
    preloader: false,
    modal: true,
  });
});

$(document).on("click", "#confirmRemoveBtn", function () {
  if (rowToRemove) {
    rowToRemove.remove();
    updateOrderSummary();
    rowToRemove = null;
  }

  $.magnificPopup.close();
});

document
  .getElementById("addOrderForm")
  .addEventListener("submit", function (e) {
    e.preventDefault();

    if ($("#datatable-add-order tbody tr").length === 0) {
      showWarning(
        "Warning!",
        "Please add at least one product or service to the receipt.",
      );
      return;
    }

    const formData = new FormData(this);

    formData.append("submitType", "addOrder");
    const hotelPrice = $("#roomType").data("hotelPrice") || 0;

    formData.append("hotelPrice", hotelPrice);

    fetch("/HungryPaws/backend/handle-post.php", {
      method: "POST",
      body: formData,
    })
      .then(async (response) => {
        const data = await response.json();

        if (!response.ok) {
          throw new Error(data.message || "Something went wrong.");
        }

        switch (data.status) {
          case "warning":
            showWarning(data.title, data.message);
            break;

          case "error":
            showError(data.title, data.message);
            break;

          case "success":
            latestOrderId = data.orderId;
            showSuccess(data.title, data.message);
            break;

          default:
            showError("Error", "Unexpected server response.");
        }
      })
      .catch((error) => {
        showError("Error", error.message);
      });
  });

$(document).on("click", "#printReceiptBtn", function (e) {
  e.preventDefault();

  $.magnificPopup.close();

  if (!latestOrderId) {
    showWarning(
      "Missing Order ID",
      "Unable to print receipt. Please refresh and try again.",
    );
    return;
  }

  // Save before clearing
  const orderId = latestOrderId;

  resetAddOrderForm();

  setTimeout(() => {
    window.open(
      `/HungryPaws/cashier/print-receipt?id=${encodeURIComponent(orderId)}`,
      "_blank",
    );
  }, 300);
});

$(document).on("click", "#closeSuccessModal", function (e) {
  e.preventDefault();

  $.magnificPopup.close();

  resetAddOrderForm();
});

$("#groomingPetType").on("change", function () {
  let petType = $(this).val();

  $.ajax({
    url: "/HungryPaws/backend/handle-fetch.php",
    type: "POST",
    data: {
      submitType: "getBreeds",
      petType: petType,
    },
    dataType: "json",
    success: function (response) {
      let breed = $("#groomingPetBreed");

      breed.empty();

      breed.append(
        '<option value="" disabled selected>Select Pet Breed</option>',
      );

      $.each(response, function (i, item) {
        breed.append(`<option value="${item.id}">${item.breed}</option>`);
      });

      breed.trigger("change.select2");
    },
  });
});

$("#groomingOption").select2({
  placeholder: "Select Grooming Option",
  closeOnSelect: false,
  width: "100%",
});

$("#groomingOption").on("change", function () {
  refreshGroomingReceipt();
});

$("#groomingPetType, #groomingPetSize").on("change", function () {
  loadGroomingOptions();
});

$("#hotelPetType").on("change", function () {
  loadHotelOptions();
});

$("#roomType").on("change", refreshHotelReceipt);

$("#checkinDate,#checkinTime,#checkoutDate,#checkoutTime").on(
  "change",
  refreshHotelReceipt,
);

$("#samePetProfile").on("change", toggleSamePetProfile);

toggleSamePetProfile();

$("#groomingPetName, #groomingPetOwner, #petAge").on("input", function () {
  if ($("#samePetProfile").is(":checked")) {
    syncPetProfile();
  }
});

$("#groomingPetType, #groomingPetGender").on("change", function () {
  if ($("#samePetProfile").is(":checked")) {
    syncPetProfile();
  }
});

$("#grooming_select, #hotel_select").on(
  "change",
  updateSamePetProfileVisibility,
);

updateSamePetProfileVisibility();

$(document).on("click", ".btn-plus", function () {
  const row = $(this).closest("tr");

  const stock = parseInt(row.data("stock"));
  let qty = parseInt(row.find(".qty-display").text());

  if (qty >= stock) {
    showWarningAlert(`Only ${stock} units available.`);
    return;
  }

  qty++;

  row.find(".qty-display").text(qty);
  row.find(".qty-hidden").val(qty);

  updateRow(row);
});

$(document).on("click", ".btn-minus", function () {
  const row = $(this).closest("tr");

  let qty = parseInt(row.find(".qty-display").text());

  if (qty > 1) {
    qty--;

    row.find(".qty-display").text(qty);
    row.find(".qty-hidden").val(qty);

    updateRow(row);
  }
});

function updateRow(row) {
  const price = parseFloat(row.find(".row-total").data("price"));
  const qty = parseInt(row.find(".qty-display").text());

  const total = price * qty;

  row.find(".row-total").contents().first()[0].textContent =
    "₱" + total.toFixed(2);

  row.find(".total-hidden").val(total.toFixed(2));

  updateOrderSummary();
}

function updateSamePetProfileVisibility() {
  const groomingSelected = $("#grooming_select").is(":checked");
  const hotelSelected = $("#hotel_select").is(":checked");

  if (groomingSelected && hotelSelected) {
    $("#samePetProfileContainer").show();
  } else {
    $("#samePetProfileContainer").hide();
    $("#samePetProfile").prop("checked", false);
  }

  toggleSamePetProfile();
}

function syncPetProfile() {
  $("#hotelPetName").val($("#groomingPetName").val());

  $("#hotelPetOwner").val($("#groomingPetOwner").val());

  $("#hotelPetAge").val($("#petAge").val());

  $("#hotelPetType").val($("#groomingPetType").val()).trigger("change");

  $("#hotelPetGender").val($("#groomingPetGender").val()).trigger("change");
}

function toggleSamePetProfile() {
  const same = $("#samePetProfile").is(":checked");

  if (same) {
    syncPetProfile();
  }
}

function showSuccess(title, message) {
  document.getElementById("successTitle").textContent = title;
  document.getElementById("successMessage").textContent = message;
  $.magnificPopup.open({
    items: { src: "#modalSuccess" },
    type: "inline",
    preloader: false,
    modal: true,
  });
}

function showError(title, message) {
  document.getElementById("errorTitle").textContent = title;
  document.getElementById("errorMessage").textContent = message;
  $.magnificPopup.open({
    items: { src: "#modalDanger" },
    type: "inline",
    preloader: false,
    modal: true,
  });
}

function refreshProductOptions() {
  const orderBranch = document.getElementById("orderBranch").value;

  $.ajax({
    url: "/HungryPaws/backend/handle-fetch.php",
    method: "POST",
    data: { submitType: "getCashierProducts", branchId: orderBranch },
    dataType: "json",
    success: function (response) {
      const productSelect = $("#productSelect");
      productSelect.empty();

      if (response.length > 0) {
        productSelect.append(
          '<option value="" disabled selected>Select Product</option>',
        );

        response.forEach((product) => {
          productSelect.append(`
            <option value="${product.product_id}" 
                    data-stock="${product.stock_level}" 
                    data-price="${product.selling_price}">
              ${product.product_name}
            </option>
          `);
        });
      } else {
        productSelect.append(
          '<option value="" disabled selected>No Products Available</option>',
        );
      }

      productSelect.trigger("change.select2");
    },
    error: function (xhr, status, error) {
      console.error("Error fetching products:", error);
    },
  });
}

function showWarningAlert(message) {
  document.getElementById("validatorMessage").textContent = message;
  document.getElementById("modalFormValidator").classList.remove("d-none");
}

function hideWarningAlert() {
  document.getElementById("modalFormValidator").classList.add("d-none");
}

function updateOrderSummary() {
  let productSubtotal = 0;
  let serviceSubtotal = 0;

  let productCount = 0;
  let serviceCount = 0;

  $("#datatable-add-order tbody tr").each(function () {
    const row = $(this);
    const type = row.data("type");

    const total = parseFloat(row.find(".total-hidden").val()) || 0;
    const quantity = parseInt(row.find(".qty-hidden").val()) || 1;

    if (type === "PRODUCT") {
      productSubtotal += total;
      productCount += quantity;
    } else {
      serviceSubtotal += total;
      serviceCount++;
    }
  });

  const grandTotal = productSubtotal + serviceSubtotal;

  $("#itemCount").text(
    `${productCount} ${productCount === 1 ? "Item" : "Items"}`,
  );

  $("#serviceCount").text(
    `${serviceCount} ${serviceCount === 1 ? "Service" : "Services"}`,
  );

  $("#subTotalAmount").text(productSubtotal.toFixed(2));
  $("#serviceTotal").text(serviceSubtotal.toFixed(2));
  $("#orderTotal").text(grandTotal.toFixed(2));

  $("#orderTotalVal").val(grandTotal.toFixed(2));
}

function showAlert(type, message) {
  const alertContainer = document.getElementById("alert-container");
  const alert = document.createElement("div");

  alert.className = `alert alert-${type} alert-dismissible fade show`;
  alert.setAttribute("role", "alert");
  alert.innerHTML = `
    ${message}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  `;

  alertContainer.appendChild(alert);

  setTimeout(() => {
    alert.classList.remove("show");
    setTimeout(() => alert.remove(), 150);
  }, 3000);
}

function handleServiceSelect() {
  const groomingCheckbox = document.getElementById("grooming_select");
  const hotelCheckbox = document.getElementById("hotel_select");
  const serviceAvailed = document.getElementById("serviceAvailed");

  const groomingCardBody = document.getElementById("groomingCardBody");
  const petHotelCardBody = document.getElementById("petHotelCardBody");

  const groomingInputs = groomingCardBody.querySelectorAll(
    "input, select, textarea",
  );
  const hotelInputs = petHotelCardBody.querySelectorAll(
    "input, select, textarea",
  );

  function clearInputs(inputs) {
    inputs.forEach((el) => {
      if (el.type === "checkbox" || el.type === "radio") {
        el.checked = false;
      } else if (el.tagName.toLowerCase() === "select") {
        $(el).val("").trigger("change");
      } else {
        el.value = "";
      }
    });
  }

  function updateServiceState() {
    const groomingSelected = groomingCheckbox.checked;
    const hotelSelected = hotelCheckbox.checked;

    // Grooming inputs
    groomingInputs.forEach((el) => {
      el.disabled = !groomingSelected;
    });

    if (!groomingSelected) {
      clearInputs(groomingInputs);
    }

    // Hotel inputs
    hotelInputs.forEach((el) => {
      el.disabled = !hotelSelected;
    });

    if (!hotelSelected) {
      clearInputs(hotelInputs);
    }

    // Service text
    if (groomingSelected && hotelSelected) {
      serviceAvailed.textContent = "Pet Grooming Service and Pet Hotel Service";
    } else if (groomingSelected) {
      serviceAvailed.textContent = "Pet Grooming Service";
    } else if (hotelSelected) {
      serviceAvailed.textContent = "Pet Hotel Service";
    } else {
      serviceAvailed.textContent = "None";
    }
  }

  groomingCheckbox.addEventListener("change", updateServiceState);
  hotelCheckbox.addEventListener("change", updateServiceState);

  // Initialize
  updateServiceState();
}

function updateScanner(statusText, colorClass, iconClass) {
  $("#scannerStatus")
    .text(statusText)
    .removeClass("text-success text-dark text-warning text-danger text-primary")
    .addClass(colorClass);

  $("#scannerIcon i")
    .removeClass(
      "bi-upc-scan bi-dot bi-check-circle bi-x-circle bi-hourglass-split",
    )
    .addClass(iconClass);
}

function loadGroomingOptions() {
  const petType = $("#groomingPetType").val();
  const petSize = $("#groomingPetSize").val();

  const grooming = $("#groomingOption");

  grooming.empty();

  if (!petType || !petSize) {
    grooming.trigger("change.select2");
    refreshGroomingReceipt();
    return;
  }

  $.ajax({
    url: "/HungryPaws/backend/handle-fetch.php",
    type: "POST",
    data: {
      submitType: "getGroomingOptions",
      petType: petType,
      petSize: petSize,
    },
    dataType: "json",
    success: function (response) {
      $.each(response, function (_, item) {
        grooming.append(`
          <option
              value="${item.id}"
              data-price="${item.price}">
              ${item.groom}
          </option>
        `);
      });

      grooming.trigger("change.select2");
      refreshGroomingReceipt();
    },
  });
}

function refreshGroomingReceipt() {
  // Remove previous grooming rows
  $("#datatable-add-order tbody tr[data-type='GROOMING']").remove();

  $("#groomingOption option:selected").each(function () {
    const id = $(this).val();
    const name = $(this).text();
    const price = parseFloat($(this).data("price"));

    $("#datatable-add-order tbody").append(`
      <tr
          class="grooming-service-row"
          data-type="GROOMING"
          data-id="${id}">

          <td class="ps-4">
              <span class="badge badge-success">
                  Grooming
              </span>
          </td>

          <td>
              ${name}
          </td>

          <td class="text-end">
              ₱${price.toFixed(2)}
          </td>

          <td class="text-center fw-bold">
              1
          </td>

          <td class="text-end">
              ₱${price.toFixed(2)}

              <input
                  type="hidden"
                  class="total-hidden"
                  value="${price}">
          </td>

          <td></td>
      </tr>
    `);
  });

  updateOrderSummary();
}

function loadHotelOptions() {
  const petType = $("#hotelPetType").val();

  const room = $("#roomType");

  room.empty();

  if (!petType) {
    room.append('<option value="" disabled selected>Select Room Type</option>');

    room.trigger("change.select2");
    refreshHotelReceipt();

    return;
  }

  $.ajax({
    url: "/HungryPaws/backend/handle-fetch.php",
    type: "POST",
    data: {
      submitType: "getHotelRates",
      petType: petType,
    },
    dataType: "json",
    success: function (response) {
      room.append(
        '<option value="" disabled selected>Select Room Type</option>',
      );

      $.each(response, function (_, item) {
        room.append(`
          <option
              value="${item.id}"
              data-price="${item.price}">
              ${item.hotel}
          </option>
        `);
      });

      room.trigger("change.select2");
      refreshHotelReceipt();
    },
  });
}

function refreshHotelReceipt() {
  $("#datatable-add-order tbody tr[data-type='HOTEL']").remove();

  const selected = $("#roomType option:selected");

  if (!selected.val()) {
    updateOrderSummary();
    return;
  }

  const roomName = selected.text();
  const roomPrice = parseFloat(selected.data("price"));

  const checkInDate = $("#checkinDate").val();
  const checkInTime = $("#checkinTime").val();

  const checkOutDate = $("#checkoutDate").val();
  const checkOutTime = $("#checkoutTime").val();

  if (!checkInDate || !checkOutDate || !checkInTime || !checkOutTime) {
    updateOrderSummary();
    return;
  }

  const start = new Date(`${checkInDate} ${checkInTime}`);
  const end = new Date(`${checkOutDate} ${checkOutTime}`);

  if (end <= start) {
    updateOrderSummary();
    return;
  }

  const hours = (end - start) / (1000 * 60 * 60);

  let qty = 1;
  let total = 0;
  let description = roomName;

  // Day Care
  if (roomName.toLowerCase().includes("day care")) {
    qty = Math.ceil(hours);

    if (hours <= 3) {
      total = 200;
    } else {
      total = 200 + Math.ceil(hours - 3) * 50;
    }

    description += ` (${qty} Hour${qty > 1 ? "s" : ""})`;
  }

  // Pet Hotel
  else {
    qty = Math.ceil(hours / 24);

    total = qty * roomPrice;

    description += ` (${qty} Day${qty > 1 ? "s" : ""})`;
  }

  $("#datatable-add-order tbody").append(`
      <tr
          class="hotel-service-row"
          data-type="HOTEL">

          <td class="ps-4">
              <span class="badge badge-info">
                  Hotel
              </span>
          </td>

          <td>
              ${description}
          </td>

          <td class="text-end">
              ₱${roomPrice.toFixed(2)}
          </td>

          <td class="text-center fw-bold">
              ${qty}
          </td>

          <td class="text-end">
              ₱${total.toFixed(2)}

              <input
                  type="hidden"
                  class="total-hidden"
                  value="${total}">
          </td>

          <td></td>
      </tr>
  `);

  $("#roomType").data("hotelPrice", total);
  updateOrderSummary();
}

function resetAddOrderForm() {
  const $form = $("#addOrderForm");

  // Reset native form
  $form[0].reset();

  // Clear all inputs
  $form
    .find(
      "input[type='text'], input[type='number'], input[type='date'], input[type='time'], textarea",
    )
    .val("");

  // Uncheck checkboxes
  $form.find("input[type='checkbox']").prop("checked", false);

  // Reset selects
  $form.find("select").each(function () {
    if ($(this).prop("multiple")) {
      $(this).val(null).trigger("change");
    } else {
      $(this).prop("selectedIndex", 0).trigger("change");
    }
  });

  // Clear receipt table
  $("#datatable-add-order tbody").empty();

  // Reset totals
  $("#orderTotal").text("0.00");
  $("#orderTotalVal").val("0.00");
  $("#subTotalAmount").text("0.00");
  $("#itemCount").text("0 Items");

  // Reset service text
  $("#serviceAvailed").text("None");

  // Reinitialize UI
  handleServiceSelect();
  refreshProductOptions();
  updateOrderSummary();
}
