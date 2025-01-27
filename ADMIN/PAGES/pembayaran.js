<script>
    function confirmPayment(bookingId) {
        // Menampilkan SweetAlert untuk konfirmasi
        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            text: "Apakah Anda yakin ingin mengkonfirmasi pembayaran ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#424242',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Konfirmasi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Mengirim permintaan AJAX untuk mengonfirmasi pembayaran
                $.ajax({
                    url: 'confirm_payment.php',
                    type: 'POST',
                    data: { booking_id: bookingId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                // Memuat ulang halaman setelah konfirmasi berhasil
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message || 'Konfirmasi pembayaran gagal.'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error); // Log error untuk debugging
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Terjadi kesalahan sistem. Silakan coba lagi nanti.'
                        });
                    }
                });
            }
        })
    }
</script>
