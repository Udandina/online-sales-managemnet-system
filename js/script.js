// Example of validating order form before submission
document.getElementById('order-form').addEventListener('submit', function(event) {
    let quantity = document.getElementById('quantity').value;
    if (quantity <= 0) {
        event.preventDefault();
        alert('Quantity must be greater than 0');
    }
});
