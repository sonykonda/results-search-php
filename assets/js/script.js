// Simple alert example
function confirmDelete() {
    return confirm("Are you sure you want to delete this student?");
}

// Auto close alerts after 3 seconds
setTimeout(() => {
    let alertBox = document.querySelector(".alert");
    if (alertBox) {
        alertBox.style.display = "none";
    }
}, 3000);
