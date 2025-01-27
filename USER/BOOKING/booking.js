// Form Validation
function validateForm(step) {
const form = document.querySelector(`#form-step-${step}`);
if (!form) return true;
const inputs = form.querySelectorAll('input:required, textarea:required');
let isValid = true;

inputs.forEach((input) => {
    if (!input.value.trim()) {
        input.classList.add('invalid');
        isValid = false;
    } else {
        input.classList.remove('invalid');
    }
});

  // Step specific validations
switch(step) {
    case 1:
        const checkIn = new Date(document.querySelector('#check_in').value);
        const checkOut = new Date(document.querySelector('#check_out').value);
        const today = new Date();
        today.setHours(0,0,0,0);

        if (checkIn < today) {
            alert('Tanggal Check-in tidak boleh kurang dari hari ini!');
            isValid = false;
        } else if (checkOut <= checkIn) {
            alert('Tanggal Check-out harus setelah Tanggal Check-in!');
            isValid = false;
        }
        break;

    case 3:
        const email = document.querySelector('#email').value;
        const phone = document.querySelector('#phone').value;
        if (!/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/.test(email)) {
            alert('Format email tidak valid!');
            isValid = false;
        }
        if (!/^\d{10,13}$/.test(phone)) {
            alert('Nomor telepon harus 10-13 digit!');
            isValid = false;
        }
        break;
}

return isValid;
}

// Steps Event Listeners
document.addEventListener('DOMContentLoaded', () => {
  // Step 1: Check In/Out & Guests
document.querySelector('#form-step-1')?.addEventListener('submit', (e) => {
    e.preventDefault();
    if (validateForm(1)) {
        const formData = new FormData(e.target);
        formData.forEach((value, key) => sessionStorage.setItem(key, value));
        window.location.href = 'booking.php?step=2';
    }
});

  // Step 2: Room Selection
document.querySelectorAll('.room-select-btn')?.forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        sessionStorage.setItem('room_id', btn.dataset.roomId);
        window.location.href = 'booking.php?step=3';
    });
});

  // Step 3: Personal Information
document.querySelector('#form-step-3')?.addEventListener('submit', (e) => {
    e.preventDefault();
    if (validateForm(3)) {
        const formData = new FormData(e.target);
        formData.forEach((value, key) => sessionStorage.setItem(key, value));
        window.location.href = 'booking.php?step=4';
    }
});

  // Step 4: Order Details
document.querySelector('#form-step-4')?.addEventListener('submit', (e) => {
    e.preventDefault();
    window.location.href = 'booking.php?step=5';
});

  // Step 5: Payment Method
document.querySelector('#form-step-5')?.addEventListener('submit', (e) => {
    e.preventDefault();
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    if (paymentMethod) {
        sessionStorage.setItem('payment_method', paymentMethod.value);
        window.location.href = 'booking.php?step=6';
    } else {
        alert('Silakan pilih metode pembayaran!');
    }
});

  // Step 6: Virtual Account & Status
document.querySelector('#form-step-6')?.addEventListener('submit', (e) => {
    e.preventDefault();
    const virtualAccount = document.querySelector('#virtual_account').value;
    sessionStorage.setItem('virtual_account', virtualAccount);
    window.location.href = 'booking.php?step=7';
});

  // Step 7: Save Booking
document.querySelector('#form-step-7')?.addEventListener('submit', (e) => {
    e.preventDefault();
    window.location.href = 'booking.php?step=8';
});

  // Step 8: Print Receipt
document.querySelector('#print-receipt')?.addEventListener('click', () => {
    window.print();
});

  // Finish Booking
document.querySelector('#finish-booking')?.addEventListener('click', () => {
    sessionStorage.clear();
    window.location.href = 'dashboard.php';
});
});

// Payment Method Change Handler
document.querySelectorAll('input[name="payment_method"]')?.forEach(input => {
input.addEventListener('change', (e) => {
    document.querySelectorAll('.payment-details').forEach(div => {
        div.style.display = 'none';
    });
    const selectedMethod = document.querySelector(`#${e.target.value}-details`);
    if (selectedMethod) {
        selectedMethod.style.display = 'block';
    }
});
});