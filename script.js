$(document).ready(function () {
    const cardsContainer = document.querySelector('.cards-cont');
    $.ajax({
        url: 'fetch_data.php',
        type: "POST",
        dataType: 'json',
        success: function (data) {
            if (!Array.isArray(data) || data.length === 0) {
                cardsContainer.innerHTML = `<p>No Record Found.</p></br><button type="button" onclick="openModal('#newBookModal')">Add</button>`;
                return;
            }

            cardsContainer.innerHTML = ''; // Clear previous cards

            // Loop through all books from the PHP response
            data.forEach(function (book) {
                // Create card HTML dynamically
                const cardHTML = `
    <div class="card">
        <h2>${book.book_title}</h2>
        <p>By ${book.book_author}</p>
        <a href="${book.path}" target="_blank" class="view-btn">View PDF</a>
        <a href="${book.path}" download="${book.book_title}.pdf" class="download-btn">Download PDF</a>
    </div>
    `;
                cardsContainer.innerHTML += cardHTML;
            });
        },
        error: function (xhr, status, error) {
            console.error("Error fetching data:", error);
            cardsContainer.innerHTML = '<p>Failed to load books.</p>';
        }
    });
});


//Search BAr Active 
const search = document.getElementById("search");
search.classList.remove('active');

search.addEventListener("click", () => {
    search.classList.add('active');
});

document.body.addEventListener("click", (e) => {
    if (!search.contains(e.target)) {
        search.classList.remove('active');
        $("#showBookList").css('opacity', '0');

    }
});


// SEarch Bar

let timer;
const searchInput = document.querySelector("#searchBook");
searchInput.addEventListener("input", () => {
    clearTimeout(timer);
    let searchText = searchInput.value();

})
$(document).ready(function () {
    let timer;
    // Trigger search as user types
    $("#searchBook").on("input", function () {
        clearTimeout(timer); // clear previous timeout

        let searchText = $(this).val().trim();
        if (searchText.length === 0) {
            $("#showBookList").css('opacity', '0');
            return;
        }
        timer = setTimeout(function () {
            $.ajax({
                url: "search_books.php",
                type: "POST",
                data: { query: searchText },
                dataType: "json",
                success: function (data) {
                    let output = "";
                    if (data.length > 0) {
                        data.forEach(function (book) {
                            output += `
                            <div class="item">
                                    <a href="${book.file}" target="_blank" >
                                    <div class="content">
                                    <p class="title">${book.title}</p>
                                    <p class="author">${book.author}</p>
                                    </div>
                                    <span class="view-book">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960"
                                    width="24px" fill="#1f1f1f">
                                            <path
                                                d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-134 0-244.5-72T61-462q-5-9-7.5-18.5T51-500q0-10 2.5-19.5T61-538q64-118 174.5-190T480-800q134 0 244.5 72T899-538q5 9 7.5 18.5T909-500q0 10-2.5 19.5T899-462q-64 118-174.5 190T480-200Z" />
                                                </svg>
                                        </span>
                                        </a>
                                        </div>`;
                        });
                    } else {
                        output = "<p style='padding:10px;'>No books found.</p>";
                    }
                    $("#showBookList").css('opacity', '1');
                    $("#showBookList").html(output);
                },
                error: function () {
                    $("#showBookList").html("<p>Error loading books.</p>");
                }
            });
        }, 200); // slight delay for smoother live typing
    });

});
