document.addEventListener('DOMContentLoaded', () => {
    const sectionSel = document.getElementById('filterSection');
    const daySel = document.getElementById('filterDay');
    const container = document.getElementById('scheduleContainer');

    async function filter() {
        const section = sectionSel.value;
        const day = daySel.value;
        const res = await fetch(`api/schedule.php?section=${encodeURIComponent(section)}&day=${encodeURIComponent(day)}`);
        const data = await res.json();

        container.innerHTML = `
            <table class="schedule-table">
                <thead><tr><th>Секция</th><th>День</th><th>Время</th><th>Тренер</th><th>Место</th></tr></thead>
                <tbody>
                    ${data.map(l => `<tr>
                        <td>${l.section}</td><td>${l.day}</td><td>${l.time}</td>
                        <td>${l.coach}</td><td>${l.place}</td>
                    </tr>`).join('')}
                </tbody>
            </table>`;
    }

    sectionSel?.addEventListener('change', filter);
    daySel?.addEventListener('change', filter);
});