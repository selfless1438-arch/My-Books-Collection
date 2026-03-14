<div class="modal" id="newBookModal">
    <div class="modal-dialogue">
        <div onclick="closeModal('#newBookModal')" class="closeBtn">
            <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="#1f1f1f">
                <path
                    d="M480-405.67 288-214.33q-15.33 15.33-37.33 15.66-22 .34-36.34-15.66-16-15.34-16-36.84 0-21.5 16-37.5l192-191.33-192-192.33q-16-15.34-16-36.84 0-21.5 16-37.5 14.34-15.33 36.34-15 22 .34 37.33 15.67l192 191.33L672-746q15.33-15.33 37.33-15.67 22-.33 36.34 15 16 16 16 37.5t-15.34 36.84L554.33-480l192 191.33q15.34 16 15.34 37.5t-16 36.84q-14.34 16-36.34 15.66-22-.33-37.33-15.66L480-405.67Z" />
            </svg>
        </div>
        <div class="modal-cont">
            <div class="modal-header">
                <h3>Header</h3>
            </div>
            <div class="modal-body">
                <form action="" id="newBookForm" method="POST" enctype="multipart/form-data">
                    <div>
                        <div class="input-cont">
                            <label for="title">Book Title</label>
                            <input type="text" name="title" id="title" placeholder="eg: Zero To One" required>
                        </div>
                        <div class="input-cont">
                            <label for="author">Author/Writer</label>
                            <input type="text" name="author" id="author" placeholder="eg: Peter Thiel" required>
                        </div>
                        <div class="input-cont input-file">
                            <label for="book">Select PDF</label>
                            <input type="file" name="book" id="book">
                            <span id="status"></span>
                        </div>
                        <div class="button-cont">
                            <button type="button" class="addBtn" onclick="addBook()">Add</button>
                            <button type="button" class="closeBtn" onclick="closeModal('#newBookModal')">Close</button>
                        </div>
                    </div>
                </form>
                <div class="success-body" id="newBookSuccess">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"
                            fill="#1f1f1f">
                            <path
                                d="m424-408-86-86q-11-11-28-11t-28 11q-11 11-11 28t11 28l114 114q12 12 28 12t28-12l226-226q11-11 11-28t-11-28q-11-11-28-11t-28 11L424-408Zm56 328q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q134 0 227-93t93-227q0-134-93-227t-227-93q-134 0-227 93t-93 227q0 134 93 227t227 93Zm0-320Z" />
                        </svg>
                    </div>
                    <div class="title">Added</div>
                    <div class="button-cont">
                        <button type="button" class="addBtn" onclick="closeModal(closeModal('#newBookModal'))">Add
                            More</button>
                        <button type="button" class="closeBtn" onclick="closeModal('#newBookModal')">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>