const statusEl = document.getElementById("api-status");
const listEl = document.getElementById("api-list");
const form = document.getElementById("add-form");

function show(text) {
    statusEl.textContent = text;
}

async function load() {
    show("Загрузка...");
    try {
        const res = await fetch("api-news.php");
        const data = await res.json();

        if (!data.success) {
            show("Ошибка: " + data.error);
            return;
        }
        if (data.records.length === 0) {
            show("Список пуст");
            listEl.textContent = "";
            return;
        }

        listEl.textContent = "";
        for (const record of data.records) {
            const card = document.createElement("div");
            card.className = "card";

            const h = document.createElement("h3");
            h.textContent = record.title;

            const p = document.createElement("p");
            p.textContent = record.content;

            const lvl = document.createElement("p");
            lvl.textContent = "Уровень: " + record.level;

            const del = document.createElement("button");
            del.textContent = "Удалить";
            del.addEventListener("click", function () {
                removeRecord(record.id);
            });

            card.appendChild(h);
            card.appendChild(p);
            card.appendChild(lvl);
            card.appendChild(del);
            listEl.appendChild(card);
        }

        show("Загружено записей: " + data.records.length);
    } catch (e) {
        show("Ошибка сети: " + e.message);
    }
}

async function add() {
    const title = form.title.value.trim();
    const content = form.content.value.trim();
    const level = form.level.value;

    if (title.length < 3) {
        show("Ошибка: заголовок короче 3 символов");
        return;
    }
    if (content.length < 20) {
        show("Ошибка: описание короче 20 символов");
        return;
    }

    show("Отправка...");
    try {
        const res = await fetch("api-news.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ title: title, content: content, level: level })
        });
        const data = await res.json();

        if (!data.success) {
            show("Ошибка: " + data.error);
            return;
        }

        form.reset();
        show("Добавлена запись с id " + data.id);
        load();
    } catch (e) {
        show("Ошибка сети: " + e.message);
    }
}

async function removeRecord(id) {
    if (!confirm("Удалить запись?")) return;

    show("Удаление...");
    try {
        const res = await fetch("api-news.php?id=" + id, { method: "DELETE" });
        const data = await res.json();

        if (!data.success) {
            show("Ошибка: " + data.error);
            return;
        }

        show("Запись удалена");
        load();
    } catch (e) {
        show("Ошибка сети: " + e.message);
    }
}

document.getElementById("load-btn").addEventListener("click", load);
form.addEventListener("submit", function (e) {
    e.preventDefault();
    add();
});
load();
