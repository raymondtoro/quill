document.addEventListener("DOMContentLoaded", () => {
    // ===== Live Grid Search =====
    const searchInput = document.getElementById("bookSearch");
    const bookCards = document.querySelectorAll(".books-grid .book-card");

    if (searchInput && bookCards.length) {
        searchInput.addEventListener("input", () => {
            const query = searchInput.value.trim().toLowerCase();

            bookCards.forEach(card => {
                const title = card.querySelector(".book-info h3")?.textContent.toLowerCase() || "";
                const author = card.querySelector(".book-info .author")?.textContent.toLowerCase() || "";

                if (title.includes(query) || author.includes(query)) {
                    card.style.display = ""; // show
                } else {
                    card.style.display = "none"; // hide
                }
            });
        });
    }

    // ===== Sort Dropdown =====
    const sortSelect = document.getElementById("sortSelect");
    if (sortSelect) {
        sortSelect.addEventListener("change", () => {
            const sort = sortSelect.value;
            const cardsContainer = document.querySelector(".books-grid");

            if (!cardsContainer) return;

            const cardsArray = Array.from(bookCards);

            cardsArray.sort((a, b) => {
                if (sort === "latest") {
                    return parseInt(b.dataset.created) - parseInt(a.dataset.created);
                }
                if (sort === "oldest") {
                    return parseInt(a.dataset.created) - parseInt(b.dataset.created);
                }
                if (sort === "title") {
                    const titleA = a.querySelector(".book-info h3").textContent.toLowerCase();
                    const titleB = b.querySelector(".book-info h3").textContent.toLowerCase();
                    return titleA.localeCompare(titleB);
                }
                return 0;
            });

            cardsArray.forEach(card => cardsContainer.appendChild(card));
        });
    }
});
