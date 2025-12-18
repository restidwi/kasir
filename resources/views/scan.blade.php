<script>
document.addEventListener("DOMContentLoaded", function () {

    const html5QrCode = new Html5Qrcode("reader");

    html5QrCode.start(
        { video: true }, // AUTO PILIH KAMERA
        {
            fps: 10,
            qrbox: { width: 250, height: 250 }
        },
        (decodedText) => {

            document.getElementById("result").innerText = decodedText;

            html5QrCode.stop();

            sendBarcode(decodedText);
        }
    );

    function sendBarcode(barcode) {
        fetch("{{ route('scan.barcode') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ barcode })
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
        });
    }

});
</script>
