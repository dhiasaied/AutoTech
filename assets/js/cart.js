// Update price dynamically when quantity changes
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('input', (e) => {
            const quantity = parseInt(e.target.value) || 1;
            const price = parseFloat(e.target.getAttribute('data-price'));
            const index = e.target.getAttribute('data-index');
            
            // Update cart data in session
            updateCartItem(index, quantity);
            
            // Recalculate total price
            recalculateTotal();
        });
    });

    // Add click event listener to checkout button
    const checkoutButton = document.querySelector('.checkout-button');
    if (checkoutButton) {
        checkoutButton.addEventListener('click', processCheckout);
    }
});

// Function to update cart item in session
function updateCartItem(index, quantity) {
    fetch('/cart/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            index: index,
            quantity: quantity
        })
    });
}

// Function to recalculate the total price
function recalculateTotal() {
    let total = 0;
    document.querySelectorAll('.quantity-input').forEach(input => {
        const quantity = parseInt(input.value) || 1;
        const price = parseFloat(input.getAttribute('data-price'));
        total += quantity * price;
    });
    document.getElementById('total-price').textContent = `${total.toFixed(2)} €`;
}

function processCheckout() {
    console.log('processCheckout called');
    
    // Gather cart items
    const cartItems = [];
    document.querySelectorAll('table tbody tr').forEach(row => {
        const name = row.querySelector('td:nth-child(2)').textContent;
        const price = parseFloat(row.querySelector('td:nth-child(5)').textContent.replace('€', '').replace(',', '.').trim());
        const quantity = parseInt(row.querySelector('.quantity-input').value) || 1;
        
        cartItems.push({
            name: name,
            price: price,
            quantity: quantity
        });
    });

    console.log('Cart items:', cartItems);

    if (cartItems.length === 0) {
        console.log('Cart is empty');
        Swal.fire({
            title: 'Panier vide',
            text: 'Votre panier est vide.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }

    const total = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    console.log('Total:', total);
    
    // Show order summary
    Swal.fire({
        title: 'Confirmation de commande',
        html: `
            <div class="cart-summary">
                <h4>Récapitulatif de votre commande:</h4>
                ${cartItems.map(item => `
                    <div class="cart-item">
                        <p>${item.name}</p>
                        <p>Prix: ${item.price.toFixed(2)} € x ${item.quantity}</p>
                        <p>Total: ${(item.price * item.quantity).toFixed(2)} €</p>
                    </div>
                `).join('')}
                <h5 class="mt-3">Total: <strong>${total.toFixed(2)} €</strong></h5>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Confirmer et Payer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            console.log('User confirmed order');
            // Show loading state
            Swal.fire({
                title: 'Traitement en cours...',
                html: 'Veuillez patienter pendant que nous traitons votre commande.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Send the cart data to the server
            fetch('/checkout/confirm', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ items: cartItems })
            })
            .then(response => {
                console.log('Response received:', response);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    Swal.fire({
                        title: 'Succès!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        } else {
                            window.location.href = '/cart';
                        }
                    });
                } else {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        Swal.fire({
                            title: 'Erreur!',
                            text: data.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                }
            })
            .catch(error => {
                console.error('Error during fetch:', error);
                Swal.fire({
                    title: 'Erreur!',
                    text: 'Une erreur est survenue lors du traitement de votre commande.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
        }
    });
}

function confirmDeletion(deleteUrl) {
    Swal.fire({
        title: 'Voulez-vous vraiment supprimer cet article du panier ?',
        text: 'Cette action est irréversible.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'OK',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = deleteUrl;
        }
    });
} 