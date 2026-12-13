// JavaScript/jQuery untuk halaman publik
$(function () {
    // Filter di halaman Kamar langsung dikirim saat pilihan diubah
    $('.filter-otomatis').on('change', function () {
        $(this).closest('form').trigger('submit');
    });
});
