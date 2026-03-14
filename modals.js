function openModal(id) {
    const modal = document.querySelector(id);
    modal.classList.add('show');
}

function closeModal(id) {
    const modal = document.querySelector(id);
    modal.classList.remove('show');
}

// Adding New Book 
const fileInput = document.getElementById("book");
const fileStatus = document.getElementById("status");
fileInput.addEventListener("change", () => {
    const file = fileInput.files[0];
    if (file) {
        fileStatus.innerHTML = '';
    } else {
        fileStatus.innerHTML = 'Please Select File';
    }
});

function addBook() {
    const title = $("#title").val();
    const bookTtile = title;
    const author = $("#author").val();
    const file = $("#book")[0].files[0];
    const status = $("#status");

    // Validation
    if (!title || !author) {
        status.text("Please fill in all fields.").css("color", "red");
        return;
    }

    if (!file) {
        status.text("Please select a PDF file.").css("color", "red");
        return;
    }

    // Create FormData
    const formData = new FormData();
    formData.append("title", title);
    formData.append("author", author);
    formData.append("book", file);

    // AJAX request
    $.ajax({
        url: "upload.php",
        type: "POST",
        data: formData,
        contentType: false, // Important
        processData: false, // Important
        success: function (response) {
            $("#newBookForm")[0].reset();
            $("#newBookForm").css("display", "none");
            $("#newBookSuccess").css("display", "flex");
            $("#newBookSuccess .title").text(bookTtile + '   Added');
        },
        error: function () {
            status.text("Upload failed. Try again.").css("color", "red");
        }
    });
}


