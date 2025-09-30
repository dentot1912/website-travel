// PEMILIHAN TANGGAL
const clickDate = document.getElementById('date');
const date = document.querySelector('.calendar');
const penawaran = document.querySelector('.penawaran');

clickDate.addEventListener('click', () => {
    date.classList.toggle('show');
    penawaran.classList.toggle('show');
});

const monthYearEl = document.getElementById('month-year');
const daysGrid = document.getElementById('days-grid');
const dateInput = document.getElementById('date');
const prevMonthBtn = document.getElementById('prev-month');
const nextMonthBtn = document.getElementById('next-month');
const calendar = document.querySelector('.calendar');

let currentDate = new Date();

const tanggal = localStorage.getItem('tanggal');
function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const today = new Date();
    const yesterday = new Date();
    yesterday.setDate(today.getDate() - 1);

    monthYearEl.textContent = currentDate.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long'
    });

    daysGrid.innerHTML = '';

    const firstDayOfMonth = new Date(year, month, 1);
    const lastDayOfMonth = new Date(year, month + 1, 0);
    const firstDayIndex = (firstDayOfMonth.getDay() + 6) % 7;

    for (let i = 0; i < firstDayIndex; i++) {
    daysGrid.innerHTML += `<div></div>`;
    }

    const monthNames = [
        'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
        'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Des'
    ];

    for (let day = 1; day <= lastDayOfMonth.getDate(); day++) {
    const dayEl = document.createElement('div');
    dayEl.textContent = day;
    dayEl.classList.add('day');

    const date = new Date(year, month, day);
    const isToday =
        day === today.getDate() &&
        month === today.getMonth() &&
        year === today.getFullYear();

    if (isToday) {
        dayEl.classList.add('today');
    }

    if (date.getDay() === 0) {
        dayEl.classList.add('sunday');
    }

    // Disable dates before yesterday
    if (date <= yesterday) {
        dayEl.classList.add('disabled');
    } else {
        dayEl.addEventListener('click', () => {
        document.querySelectorAll('.day').forEach(el => el.classList.remove('today'));
        dayEl.classList.add('today');
        calendar.classList.toggle('show');
        penawaran.classList.toggle('show');
        dateInput.value = `${String(day).padStart(2, '0')} ${monthNames[month]} ${year}`;
        localStorage.setItem('tanggal', `${String(day).padStart(2, '0')} ${monthNames[month]} ${year}`);
        });
    }

    daysGrid.appendChild(dayEl);
    }
}

prevMonthBtn.addEventListener('click', () => {
    const today = new Date();
    if (
    currentDate.getFullYear() > today.getFullYear() ||
    (currentDate.getFullYear() === today.getFullYear() && currentDate.getMonth() > today.getMonth())
    ) {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
    }
});

nextMonthBtn.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
});

renderCalendar();

// PEMILIHAN PENUMPANG
const clickClass = document.getElementById('passenger');
const container = document.querySelector('.container');
clickClass.addEventListener('click', () => {
    container.classList.toggle('show');
    penawaran.classList.toggle('show');
});
const classInput = document.getElementById('passenger');
document.addEventListener('DOMContentLoaded', function () {
    function updateCount(target, increment) {
        const countSpan = document.getElementById(`${target}-count`);
        let currentCount = parseInt(countSpan.textContent);

        if (increment) {
            currentCount++;
        } else {
            currentCount = currentCount > 0 ? currentCount - 1 : 0;
        }

        countSpan.textContent = currentCount;
    }

    document.querySelectorAll('.increment').forEach(button => {
        button.addEventListener('click', () => {
            updateCount(button.dataset.target, true);
        });
    });

    document.querySelectorAll('.decrement').forEach(button => {
        button.addEventListener('click', () => {
            updateCount(button.dataset.target, false);
        });
    });

    document.querySelector('.next-button').addEventListener('click', () => {
    const adultCount = document.getElementById('adult-count').textContent;
    const childCount = document.getElementById('child-count').textContent;
    const selectedClass = document.querySelector('input[name="cabin_class"]:checked').value;
    const countTotal = parseInt(adultCount) + parseInt(childCount);

    classInput.value = `${countTotal} Penumpang, ${selectedClass}`;

    const container = document.querySelector('.container');
    container.classList.toggle('show');
    penawaran.classList.toggle('show');
    });
});