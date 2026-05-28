function renderCalendarYear(containerId, ano, diasTrabalhados, feriados) {
    const container = document.getElementById(containerId);
    if (!container) return;
    container.innerHTML = '';

    for (let m = 0; m < 12; m++) {
        const monthDiv = document.createElement('div');
        monthDiv.className = 'calendar-month';
        monthDiv.innerHTML = `
            <div class="calendar-month-header">${MESES[m]} ${ano}</div>
            <div class="calendar-weekdays">
                <span>Dom</span><span>Seg</span><span>Ter</span><span>Qua</span><span>Qui</span><span>Sex</span><span>Sab</span>
            </div>
            <div class="calendar-days" id="cal-days-${m}"></div>
        `;
        container.appendChild(monthDiv);
        renderMonthDays(m, ano, diasTrabalhados, feriados, `cal-days-${m}`);
    }
}

function renderSingleMonth(container, month, year, diasTrabalhados, feriados) {
    if (!container) return;
    container.innerHTML = '';

    const monthDiv = document.createElement('div');
    monthDiv.className = 'calendar-month';
    monthDiv.innerHTML = `
        <div class="calendar-month-header">${MESES[month]} ${year}</div>
        <div class="calendar-weekdays">
            <span>Dom</span><span>Seg</span><span>Ter</span><span>Qua</span><span>Qui</span><span>Sex</span><span>Sab</span>
        </div>
        <div class="calendar-days" id="cal-single-days"></div>
    `;
    container.appendChild(monthDiv);
    renderMonthDays(month, year, diasTrabalhados, feriados, 'cal-single-days');
}

function renderMonthDays(month, year, diasTrabalhados, feriados, containerId) {
    const daysContainer = document.getElementById(containerId);
    if (!daysContainer) return;

    const firstDay = new Date(year, month, 1).getDay();
    const totalDays = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const feriadoDates = feriados.map(f => f.data);

    for (let i = 0; i < firstDay; i++) {
        const empty = document.createElement('div');
        empty.className = 'calendar-day empty';
        daysContainer.appendChild(empty);
    }

    for (let d = 1; d <= totalDays; d++) {
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
        const dateObj = new Date(year, month, d);
        const dayEl = document.createElement('div');
        dayEl.className = 'calendar-day';
        dayEl.textContent = d;

        const isToday = dateObj.getTime() === today.getTime();
        const isFuture = dateObj > today;
        const isWeekend = dateObj.getDay() === 0 || dateObj.getDay() === 6;
        const isFeriado = feriadoDates.includes(dateStr);
        const isWorked = diasTrabalhados.includes(dateStr);

        if (isToday) dayEl.classList.add('today');

        if (isFuture) {
            dayEl.classList.add('future');
        } else if (isFeriado) {
            dayEl.classList.add('holiday');
            const fer = feriados.find(f => f.data === dateStr);
            if (fer) dayEl.title = fer.descricao;
            if (isWorked) {
                dayEl.classList.remove('holiday');
                dayEl.classList.add('worked');
                dayEl.title = (fer ? fer.descricao + ' - ' : '') + 'Hora Extra';
            }
        } else if (isWorked) {
            dayEl.classList.add('worked');
        } else if (!isFuture && !isWeekend) {
            dayEl.classList.add('not-worked');
        } else if (isWeekend) {
            dayEl.classList.add('weekend');
        }

        daysContainer.appendChild(dayEl);
    }
}
