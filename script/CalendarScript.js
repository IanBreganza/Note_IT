const daysTag = document.querySelector(".days"),
    currentDate = document.querySelector(".current-date"),
    prevNextIcon = document.querySelectorAll(".icons span");

let date = new Date(),
    currYear = date.getFullYear(),
    currMonth = date.getMonth(),
    selectedDate = new Date(); // Variable for selected date

// Display the selected date
document.getElementById("selected-date-text").innerText = selectedDate.toDateString();

const months = ["January", "February", "March", "April", "May", "June", "July",
                "August", "September", "October", "November", "December"];

const renderCalendar = () => {
    let firstDayofMonth = new Date(currYear, currMonth, 1).getDay(),
        lastDateofMonth = new Date(currYear, currMonth + 1, 0).getDate(),
        lastDayofMonth = new Date(currYear, currMonth, lastDateofMonth).getDay(),
        lastDateofLastMonth = new Date(currYear, currMonth, 0).getDate();

    let liTag = "";

    // Generate previous month's last days
    for (let i = firstDayofMonth; i > 0; i--) {
        liTag += `<li class="inactive">${lastDateofLastMonth - i + 1}</li>`;
    }

    // Generate current month's days
    for (let i = 1; i <= lastDateofMonth; i++) {
        let isToday = (i === date.getDate() && currMonth === new Date().getMonth() && currYear === new Date().getFullYear()) ? "active" : "";
        let isSelected = (selectedDate.getDate() === i && selectedDate.getMonth() === currMonth && selectedDate.getFullYear() === currYear) ? "selected" : "";
        liTag += `<li class="${isToday} ${isSelected}" data-day="${i}">${i}</li>`;
    }

    // Generate next month's first days
    for (let i = lastDayofMonth; i < 6; i++) {
        liTag += `<li class="inactive">${i - lastDayofMonth + 1}</li>`;
    }

    currentDate.innerText = `${months[currMonth]} ${currYear}`;
    daysTag.innerHTML = liTag;

    const dayElements = daysTag.querySelectorAll("li:not(.inactive)");
    dayElements.forEach(day => {
        day.addEventListener("click", () => {
            selectedDate = new Date(currYear, currMonth, day.dataset.day);
            console.log("Selected Date:", selectedDate); // Log selected date

            renderCalendar();
            loadPlansForDate(selectedDate);
            document.getElementById("selected-date-text").innerText = selectedDate.toDateString();
        });
    });
};

// Show plans for the selected date
function loadPlansForDate(date) {
    const formattedDate = formatDateToLocal(date);
    console.log("Loading plans for:", formattedDate);

    const plansContainer = document.getElementById('plans-container');
    plansContainer.innerHTML = '';
    console.log("Cleared previous events");

    fetch('./controllers/events-planner.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({ selected_date: formattedDate })
    })
    .then(response => response.text())
    .then(data => {
        console.log("Received Response:", data);
        if (data.trim() === '') {
            plansContainer.innerHTML = '<p>No plans for this day.</p>';
            console.log("No events found for this date");
        } else {
            plansContainer.innerHTML = data;
            console.log("Events loaded successfully");
        }
    })
    .catch(error => {
        console.error('Error fetching events:', error);
    });
}

function formatDateToLocal(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

// Urgent Events
function loadUrgentMatters() {
    const urgentContainer = document.getElementById('urgent-plans-container');
    urgentContainer.innerHTML = '';

    fetch('./controllers/events-planner.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({ fetch_urgent: true })
    })
    .then(response => response.text())
    .then(data => {
        urgentContainer.innerHTML = data;
    })
    .catch(error => {
        console.error('Error fetching urgent events:', error);
    });
}

// Future Events
function fetchFutureEvents() {
    const futurePlansContainer = document.querySelector('.future-plans-content');
    futurePlansContainer.innerHTML = '';

    fetch('./controllers/events-planner.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({ fetch_future: true })
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === '') {
            futurePlansContainer.innerHTML = '<p>No events for the next 7 days.</p>';
        } else {
            futurePlansContainer.innerHTML = data;
        }
    })
    .catch(error => {
        futurePlansContainer.innerHTML = '<p>An error occurred while loading future events.</p>';
        console.error('Error fetching future events:', error);
    });
}

// Event form submission
document.getElementById('event-form').addEventListener('submit', function(event) {
    event.preventDefault();

    const eventTitle = document.getElementById('event-title').value;
    const eventDesc = document.getElementById('event-desc').value;
    const eventTime = document.getElementById('event-time').value;

    const formattedDate = formatDateToLocal(selectedDate);

    const formData = new URLSearchParams();
    formData.append('event-title', eventTitle);
    formData.append('event-desc', eventDesc);
    formData.append('event-time', eventTime);
    formData.append('event-date', formattedDate); 

    fetch('./controllers/events-planner.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData.toString(),
    })
    .then(response => response.text())
    .then(data => {
        console.log('Event Added Response:', data); 

        // Update the UI
        loadPlansForDate(selectedDate); // Load plans for the currently selected date
        fetchFutureEvents(); // Load future events to update the future plans section
    })
    .catch(error => {
        console.error('Error adding event:', error);
    });

    document.getElementById('event-form').reset();
});


fetchFutureEvents();
loadUrgentMatters();
renderCalendar();
loadPlansForDate(selectedDate);

prevNextIcon.forEach(icon => {
    icon.addEventListener("click", () => {
        currMonth = icon.id === "prev" ? currMonth - 1 : currMonth + 1;
        if (currMonth < 0 || currMonth > 11) {
            date = new Date(currYear, currMonth, new Date().getDate());
            currYear = date.getFullYear();
            currMonth = date.getMonth();
        }
        renderCalendar();
    });
});
