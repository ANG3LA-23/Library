const searchInput = document.getElementById("search");
const bookList = document.getElementById("book-list");
const bookForm = document.getElementById("book-form");
const formMessage = document.getElementById("form-message");
const totalBooks = document.getElementById("total-books");

//Create a safe table row from a book returned by php
function displayBook(book) {
    const row = document.createElement("tr");
    row.dataset.book = "true";

    const status = Number(book.available_copies) > 0
    ?"Available"
    :"Borrowed";

    const values=[
        book.book_code,
        book.title,
        book.author,
        book.category,
        String(book.quantity),
        status
    ];

    values.forEach(function(value) {
        const cell = document.createElement("td");
        cell.textContent = value;
        row.appendChild(cell);
    });

        const actionCell = document.createElement("td");

        const editButton = document.createElement("button");
        editButton.textContent = "Edit";
        editButton.type = "button";
        editButton.classList.add("edit-button");

        editButton.addEventListener("click", function() {
            editBook(book);
        });

        const deleteButton = document.createElement("button");
        deleteButton.textContent = "Delete";
        deleteButton.type = "button";
        deleteButton.classList.add("delete-button");

        deleteButton.addEventListener("click", function() {
            deleteBook(book);
        });

// Put both buttons inside the Action cell
        actionCell.append(editButton, deleteButton);
        row.appendChild(actionCell);
        bookList.appendChild(row);
}

    function editBook(book) { 
    document.getElementById("book_id").value =
        book.id;

          document.getElementById("title").value =
        book.title;

    document.getElementById("author").value =
        book.author;

    document.getElementById("category").value =
        book.category;

    document.getElementById("quantity").value =
        book.quantity;


    // Change button text from Register to Update
    const submitButton = bookForm.querySelector(
        'button[type="submit"]'
    );

    submitButton.textContent = "Update Book";

    formMessage.textContent =
        "You are editing: " + book.title;

    // Scroll back to the form
    bookForm.scrollIntoView({
        behavior: "smooth"
    });
}              
// Delete an existing book
async function deleteBook(book) {

    if (!confirm(`Delete "${book.title}" from the catalogue?`)) {
        return;
    }

    const data = new FormData();
    data.append("id", book.id);

    try {
  const response = await fetch("delete-book.php", {
            method: "POST",
            body: data
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to delete book."
            );
        }

        formMessage.textContent = result.message;

        // Refresh the catalogue
        await loadBooks();

    } catch (error) {

        formMessage.textContent = error.message;

    }
}

//Update the dashboard count
function updateBookCount() {
    totalBooks.textContent =
       bookList.querySelectorAll("tr[data-book]").length;
}

//Load books from the database through PHP
async function loadBooks() {
    bookList.replaceChildren();

    const loadingRow = document.createElement("tr");
    const loadingCell = document.createElement("td");
    loadingCell.colSpan = 7;
    loadingCell.textContent = "Loading books...";
    loadingRow.appendChild(loadingCell);
    bookList.appendChild(loadingRow);

    try{
        const response = await fetch("view-book.php");
        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to load books."
            );
        }

        bookList.replaceChildren();

        if (result.books.length === 0)  {
            const row = document.createElement("tr");
            const cell = document.createElement("td");
            cell.colSpan = 7;
            cell.textContent = "No books have been registered yet.";
            row.appendChild(cell);
            bookList.appendChild(row);
        } else {
            result.books.forEach(function(book){
                displayBook(book);
            });
        }

        updateBookCount();
        filterBooks();
    } catch(error) {
        bookList.replaceChildren();

        const row = document.createElement("tr");
        const cell = document.createElement("td");
        cell.colSpan = 7;
        cell.textContent =
          "Could not load books. Check PHP and MySQL.";
        row.appendChild(cell);
        bookList.appendChild(row);

        formMessage.textContent = error.message;
    }
}

//Search by any displayed book detail
function filterBooks() {
    const searchTerm = searchInput.value.toLowerCase().trim();

    bookList.querySelectorAll("tr[data-book]").forEach(function(row) {
        row.hidden=
         !row.textContent.toLowerCase().includes(searchTerm);
    });
}

//Register a book and save it in MySQL
bookForm.addEventListener("submit",async function (event) {
    event.preventDefault();

    const submitButton = bookForm.querySelector(
        'button[type="submit"]'
    );

    submitButton.disabled = true;
    formMessage.textContent = "Saving book...";

try {
    const bookId = document.getElementById(
    "book_id"
).value;

const url = bookId
    ? "update-book.php"
    : "add-book.php";

const response = await fetch( "update-book.php", {
    method: "POST",
    body: new FormData(bookForm)
});

    const result = await response.json();

    if( !response.ok || !result.success){
        throw new Error (           
         result.message || 'Error: Unable to save the book.'
        );
    }

    formMessage.textContent = result.message;

    bookForm.reset();

document.getElementById("quantity").value = 1;

document.getElementById("book_id").value = "";

submitButton.textContent = "Register Book";

    //Retrieve the saved database records again
    await loadBooks();
} catch(error) {
    formMessage.textContent=
    error.message || "Could not contact server.";
} finally {
    submitButton.disabled = false;
}
});

searchInput.addEventListener("input", filterBooks);
/*const originalDisplayBook = displayBook;
displayBook= function(book) {
    originalDisplayBook(book);

    bookList.lastElementChild.dataset.book = "true";
}*/
//Mark each actual book row so counts and search ignore messages

//Load the database catalogue when the page opens
loadBooks ();