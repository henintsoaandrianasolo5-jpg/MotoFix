// JAVASCRIPT //

document.addEventListener("DOMContentLoaded", function () {
    var messages = document.querySelectorAll(
        ".auth-alert-success, .auth-alert-warning, .checkout-alert-success, .cart-alert-success, .shop-cart-success, .shop-stock-message.success, .detail-cart-success, .reservation-success-box, .admin-flash-success, .checkout-alert-error, .cart-alert-error, .shop-stock-message.error, .detail-cart-error, .admin-flash-warning, .admin-error-toast"
    );

    messages.forEach(function (message) {
        setTimeout(function () {
            if (message.parentNode) {
                message.parentNode.removeChild(message);
            }
        }, 4300);
    });
});
