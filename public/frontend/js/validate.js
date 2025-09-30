// NOTIFICATION
let toastTimeout;

function showToast(message) {
    let toastContainer = document.querySelector(".toast-container");
    if (!toastContainer) {
        toastContainer = document.createElement("div");
        toastContainer.classList.add("toast-container");
        document.body.appendChild(toastContainer);
    }

    // Hapus toast yang ada sebelum membuat yang baru
    let existingToast = toastContainer.querySelector(".toast");
    if (existingToast) {
        clearTimeout(toastTimeout);
        existingToast.remove();
    }

    let toast = document.createElement("div");
    toast.classList.add("toast");
    toast.innerText = message;
    toastContainer.appendChild(toast);

    toastTimeout = setTimeout(() => {
        toast.remove();
    }, 3000);
}

function validateForm(event) {
    event.preventDefault();

    let inputFields = [
        { id: "dari", message: "Origin tidak boleh kosong" },
        { id: "ke", message: "Destination tidak boleh kosong" },
        { id: "passenger", message: "Class tidak boleh kosong" }
    ];

    for (let field of inputFields) {
        let inputElement = document.getElementById(field.id);
        if (!inputElement || inputElement.value.trim() === "") {
            showToast(field.message);
            return;
        }
    }
    document.getElementById("flightForm").submit();
}

function validateDetail(event) {
    event.preventDefault();

    let inputFields = [
        { id: "telepon", message: "Telepon seluler tidak boleh kosong" },
        { id: "email", message: "Email tidak boleh kosong" },
        { id: "email-confirm", message: "Email konfirmasi tidak boleh kosong" },
        { id: "sapaan", message: "Sapaan tidak boleh kosong" },
        { id: "nama-depan", message: "Nama Depan tidak boleh kosong" },
        { id: "nama-belakang", message: "Nama Belakang tidak boleh kosong" },
        { id: "tanggal-lahir", message: "Tanggal Lahir tidak boleh kosong" }
    ];

    for (let field of inputFields) {
        let inputElement = document.getElementById(field.id);
        if (!inputElement || inputElement.value.trim() === "") {
            showToast(field.message);
            return;
        }
    }

    // Cek kecocokan email dan konfirmasi email
    const email = document.getElementById("email").value.trim();
    const emailConfirm = document.getElementById("email-confirm").value.trim();

    if (email !== emailConfirm) {
        showToast("Alamat E-mail dan konfirmasi harus cocok");
        return;
    }

    // Submit form jika semua valid
    document.getElementById("detailForm").submit();
}

document.addEventListener("DOMContentLoaded", function () {
    let flightForm = document.getElementById("flightForm");
    let detailForm = document.getElementById("detailForm");

    if (flightForm) {
        flightForm.addEventListener("submit", validateForm);
    }

    if (detailForm) {
        detailForm.addEventListener("submit", validateDetail);
    }
});
