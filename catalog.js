const cardsContainer = document.querySelector(".grid");
const counterText = document.getElementById("counter");
const toggleBtn = document.getElementById("toggleBtn");

function updateCounter() {
    const cards = cardsContainer.querySelectorAll(".card");
    counterText.textContent = "Видимых карточек: " + cards.length;
}

toggleBtn.addEventListener("click", function () {
    const descriptions = cardsContainer.querySelectorAll(".card-description");

    for (const description of descriptions) {
        description.classList.toggle("hidden");
    }

    if (toggleBtn.textContent === "Скрыть описания") {
        toggleBtn.textContent = "Показать описания";
    } else {
        toggleBtn.textContent = "Скрыть описания";
    }
});

updateCounter();
