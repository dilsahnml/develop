
const events = [
    {
        id: 1,
        title: "Yapay Zeka Zirvesi",
        date: "20 Aralık 2026",
        location: "Konferans Salonu",
        category: "Teknoloji",
        quota: 100
    },
    {
        id: 2,
        title: "Kariyer ve Girişimcilik",
        date: "23 Aralık 2026",
        location: "Mehmet Akif Salonu",
        category: "Kariyer",
        quota: 75
    },
    {
        id: 3,
        title: "Web Teknolojileri Atölyesi",
        date: "27 Aralık 2026",
        location: "Bilgisayar Laboratuvarı",
        category: "Eğitim",
        quota: 40
    }
];

const eventList = document.getElementById("event-list");

function renderEvents() {
    eventList.innerHTML = "";

    events.forEach(event => {
        const card = document.createElement("article");
        card.className = "event-card";

        const title = document.createElement("h3");
        title.textContent = event.title;

        const date = document.createElement("p");
        date.textContent = "Tarih: " + event.date;

        const location = document.createElement("p");
        location.textContent = "Konum: " + event.location;

        const category = document.createElement("p");
        category.textContent = "Kategori: " + event.category;

        const quota = document.createElement("p");
        quota.textContent = "Kontenjan: " + event.quota;

        const button = document.createElement("button");
        button.textContent = "Kayıt Ol";

        button.addEventListener("click", () => {
            alert(event.title + " etkinliği için demo kayıt işlemi.");
        });

        card.append(title, date, location, category, quota, button);
        eventList.appendChild(card);
    });
}

renderEvents();
