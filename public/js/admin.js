// JavaScript/jQuery untuk halaman admin
$(function () {

    // DataTables: semua tabel dengan class .datatable
    $('.datatable').each(function () {
        var nonOrder = String($(this).data('nonorder') || '')
            .split(',')
            .filter(function (x) { return x !== ''; })
            .map(Number);

        $(this).DataTable({
            pageLength: 10,
            columnDefs: [{ orderable: false, searchable: false, targets: nonOrder }],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(disaring dari _MAX_ data)',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
            }
        });
    });

    // Konfirmasi sebelum menghapus
    $(document).on('submit', 'form[data-konfirmasi]', function (e) {
        if (!confirm($(this).data('konfirmasi'))) {
            e.preventDefault();
        }
    });

    // Pratinjau gambar sebelum diupload
    $('#inputGambar').on('change', function () {
        var file = this.files[0];
        if (file) {
            $('#preview').attr('src', URL.createObjectURL(file)).removeClass('d-none');
        }
    });
});
