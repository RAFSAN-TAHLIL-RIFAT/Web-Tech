function updatePrice() {
    let price = 500;
    let qty = document.getElementById("qty").value;


    if (qty <= 0) {
        alert("Quantity must be at least 1!");
        document.getElementById("qty").value = 1;
        qty = 1;
    }


    let total = price * qty;
    document.getElementById("total").innerText = total;


    if (total >= 1000) {
        document.getElementById("msg").innerText = "You are now eligible for a coupon.";
    } else {
        document.getElementById("msg").innerText = "";
    }

    let delivery = parseInt(document.getElementById("delivery").value);
    document.getElementById("finalPrice").innerText = total + delivery;
}

function toggleBtn() {
    let checkBox = document.getElementById("terms");
    let btn = document.getElementById("btn");

    if (checkBox.checked) {
        btn.style.display = "inline";
    } else {
        btn.style.display = "none";
    }
}