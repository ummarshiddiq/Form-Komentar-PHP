<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Form Komentar</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #54089b;
            font-family: Times New Roman, sans-serif;
        }

        .container {
            max-width: 750px;
            margin-top: 60px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .card-header {
            background: #097A05;
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0 !important;
        }

        .btn-kirim {
            background: #080A80;
            color: white;
            width: 100%;
        }

        .btn-kirim:hover {
            background: #07678D;
            color: white;
        }

        #hasil {
            display: none;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="card-header">
            <h3 class="mb-0">Form Komentar</h3>
            <small>Silahkan isi komentar anda di bawah ini</small>
        </div>

        <div class="card-body p-4">

            <form id="formKomentar">

                <div class="mb-3">

                    <label for="nama" class="form-label">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap anda"
                        maxlength="100"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label for="isi_komentar" class="form-label">
                        Komentar
                    </label>

                    <textarea
                        class="form-control"
                        id="isi_komentar"
                        name="isi_komentar"
                        rows="5"
                        placeholder="Tuliskan komentar anda"
                        required
                    ></textarea>

                </div>

                <button
                    type="submit"
                    class="btn btn-kirim"
                    id="btnKirim"
                >
                    Kirim Komentar
                </button>

            </form>

            <!-- Tempat menampilkan hasil -->
            <div id="hasil" class="alert" role="status"></div>

        </div>
    </div>

</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$(document).ready(function() {

    $("#formKomentar").submit(function(e) {

        // 1. Mencegah submit default
        e.preventDefault();

        // 2. Mengambil dan memvalidasi komentar
        let nama = $("#nama").val().trim();
        let komentar = $("#isi_komentar").val().trim();

        if (nama === "" || komentar === "") {

            $("#hasil")
                .removeClass("alert-success")
                .addClass("alert-danger")
                .text("Nama dan komentar tidak boleh kosong!")
                .show();

            return;
        }

        // 3. Mengambil semua data form
        let dataForm = $(this).serialize();

        // Menonaktifkan tombol sementara
        $("#btnKirim")
            .prop("disabled", true)
            .text("Mengirim...");

        // 4. Mengirim data menggunakan $.post()
        $.post(
            "simpan_komentar.php",
            dataForm,
            function(response) {

                if (response.status === "success") {

                    $("#hasil")
                        .removeClass("alert-danger")
                        .addClass("alert-success")
                        .html(
                            $("<div>").text(
                                "Komentar berhasil disimpan!\nNama: " +
                                response.data.nama +
                                "\nKomentar: " +
                                response.data.isi_komentar
                            ).html().replace(/\n/g, "<br>")
                        )
                        .show();

                    // Mengosongkan form
                    $("#formKomentar")[0].reset();

                } else {

                    $("#hasil")
                        .removeClass("alert-success")
                        .addClass("alert-danger")
                        .text(response.message)
                        .show();

                }

            },
            "json"
        )

        .fail(function(xhr) {

            let pesan = "Terjadi kesalahan saat mengirim komentar.";

            if (xhr.responseJSON && xhr.responseJSON.message) {
                pesan = xhr.responseJSON.message;
            }

            $("#hasil")
                .removeClass("alert-success")
                .addClass("alert-danger")
                .text(pesan)
                .show();

        })

        .always(function() {

            $("#btnKirim")
                .prop("disabled", false)
                .text("Kirim Komentar");

        });

    });

});

</script>

</body>
</html>