'use strict';

// Initialise les contrôles de formulaires et les aperçus lorsque la page est chargée.
document.addEventListener('DOMContentLoaded', () => {
    // Contrôle la confirmation des mots de passe et les champs HTML requis.
    document.querySelectorAll('form[data-validate]').forEach((form) => {
        const matchedInputs = Array.from(form.querySelectorAll('[data-match]'));
        const updateMatchingInputs = () => {
            matchedInputs.forEach((input) => {
                const original = form.querySelector(`[name="${input.dataset.match}"]`);
                input.setCustomValidity(original && input.value !== original.value ? 'Les mots de passe ne correspondent pas.' : '');
            });
        };
        matchedInputs.forEach((input) => input.addEventListener('input', updateMatchingInputs));
        matchedInputs.forEach((input) => form.querySelector(`[name="${input.dataset.match}"]`)?.addEventListener('input', updateMatchingInputs));
        updateMatchingInputs();
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });
    });

    // Demande une confirmation avant les actions de suppression.
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    // Met à jour l'aperçu du score lorsque la difficulté ou le coefficient change.
    const difficulty = document.querySelector('input[name="difficulty"]');
    const coefficient = document.querySelector('input[name="coefficient"]');
    const priority = document.querySelector('#priority-preview strong');
    const updatePriority = () => {
        if (!difficulty || !coefficient || !priority) return;
        const score = (Number(difficulty.value) * 4) + (Number(coefficient.value) * 3);
        priority.textContent = Number.isFinite(score) ? `${score.toFixed(1)} + urgence` : '—';
    };
    difficulty?.addEventListener('input', updatePriority);
    coefficient?.addEventListener('input', updatePriority);
    updatePriority();

    const examSubject = document.querySelector('#exam-subject');
    const examDate = document.querySelector('input[name="exam_date"]');
    const examPriority = document.querySelector('#exam-priority-preview strong');
    const updateExamPriority = () => {
        const selected = examSubject?.selectedOptions[0];
        if (!selected || !selected.value || !examDate?.value || !examPriority) {
            if (examPriority) examPriority.textContent = '—';
            return;
        }
        // Lit le format français puis rejette les dates impossibles avant de calculer la priorité.
        const parts = examDate.value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
        if (!parts) {
            examPriority.textContent = '—';
            return;
        }
        const [, dayText, monthText, yearText] = parts;
        const day = Number(dayText);
        const month = Number(monthText);
        const year = Number(yearText);
        const examUtc = Date.UTC(year, month - 1, day);
        const exam = new Date(examUtc);
        if (exam.getUTCFullYear() !== year || exam.getUTCMonth() !== month - 1 || exam.getUTCDate() !== day) {
            examPriority.textContent = '—';
            return;
        }
        const now = new Date();
        const todayUtc = Date.UTC(now.getFullYear(), now.getMonth(), now.getDate());
        const daysUntilExam = Math.round((examUtc - todayUtc) / 86400000);
        const score = (Number(selected.dataset.difficulty) * 4)
            + (Number(selected.dataset.coefficient) * 3)
            + 30 - daysUntilExam;
        examPriority.textContent = `${score.toFixed(1)} · ${daysUntilExam} j avant l’examen`;
    };
    examSubject?.addEventListener('change', updateExamPriority);
    examDate?.addEventListener('input', updateExamPriority);
    updateExamPriority();

    // Additionne les disponibilités visibles pour afficher le total de la semaine.
    const hourInputs = Array.from(document.querySelectorAll('.availability-day input'));
    const weeklyTotal = document.querySelector('#weekly-total');
    const updateWeeklyTotal = () => {
        if (weeklyTotal) weeklyTotal.textContent = `${hourInputs.reduce((sum, input) => sum + (Number(input.value) || 0), 0)} h`;
    };
    hourInputs.forEach((input) => input.addEventListener('input', updateWeeklyTotal));
    updateWeeklyTotal();

    const generateButton = document.querySelector('#generate-plan');
    if (generateButton) {
        // Envoie la demande de génération et actualise les résultats sans recharger la page.
        generateButton.addEventListener('click', async () => {
            const feedback = document.querySelector('#planner-feedback');
            generateButton.disabled = true;
            generateButton.textContent = 'Génération en cours…';
            feedback.textContent = '';
            feedback.className = 'form-feedback';
            try {
                const response = await fetch('planner.php?action=generate', {
                    method: 'POST',
                    headers: { 'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content },
                    credentials: 'same-origin'
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.error || 'Impossible de générer le planning.');
                renderSchedule(result.schedule);
                renderChart(result.totals);
                feedback.textContent = `${result.message} ${result.total_hours} h réparties sur les 30 prochains jours.`;
                feedback.classList.add('success-text');
            } catch (error) {
                feedback.textContent = error.message || 'Une erreur est survenue. Veuillez réessayer.';
                feedback.classList.add('error-text');
            } finally {
                generateButton.disabled = false;
                generateButton.innerHTML = '<span class="button-icon">✦</span> Générer mon planning';
            }
        });
    }
});

function renderSchedule(schedule) {
    // Construit les éléments avec textContent afin de traiter les données comme du texte.
    const container = document.querySelector('#schedule-results');
    container.replaceChildren();
    if (!schedule.length) {
        const empty = document.createElement('div');
        empty.className = 'empty-state compact';
        empty.textContent = 'Aucune heure disponible avant vos prochaines échéances.';
        container.append(empty);
        return;
    }
    const list = document.createElement('div');
    list.className = 'schedule-list';
    schedule.forEach((day) => {
        const heading = document.createElement('div');
        heading.className = 'schedule-day-heading';
        heading.textContent = `${day.day} ${formatDate(day.date)}`;
        list.append(heading);
        day.items.forEach((item) => {
            const row = document.createElement('div');
            row.className = 'schedule-row';
            const subject = document.createElement('strong');
            subject.textContent = item.subject;
            const hours = document.createElement('span');
            hours.className = 'schedule-hours';
            hours.textContent = `${item.hours} h`;
            row.append(subject, hours);
            list.append(row);
        });
    });
    container.append(list);
}

function renderChart(totals) {
    // Reconstruit le graphique SVG et sa légende depuis les totaux calculés par le serveur.
    const svg = document.querySelector('#study-chart');
    const legend = document.querySelector('#chart-legend');
    const empty = document.querySelector('#chart-empty');
    svg.replaceChildren();
    legend.replaceChildren();
    if (!totals.length) {
        empty.hidden = false;
        return;
    }
    empty.hidden = true;
    const colors = ['#3678e5', '#8659d9', '#ec9c42', '#30a887', '#e16e89', '#45a7bf', '#8190a8'];
    const namespace = 'http://www.w3.org/2000/svg';
    // Crée chaque barre et son entrée de légende à partir d'une matière.
    totals.forEach((entry, index) => {
        const y = 30 + index * 43;
        const color = colors[index % colors.length];
        const title = document.createElementNS(namespace, 'text');
        title.setAttribute('x', '0');
        title.setAttribute('y', String(y));
        title.setAttribute('class', 'chart-label');
        title.textContent = entry.name.length > 23 ? `${entry.name.slice(0, 20)}…` : entry.name;
        const percent = document.createElementNS(namespace, 'text');
        percent.setAttribute('x', '350');
        percent.setAttribute('y', String(y));
        percent.setAttribute('text-anchor', 'end');
        percent.setAttribute('class', 'chart-percent');
        percent.textContent = `${entry.percentage}%`;
        const background = document.createElementNS(namespace, 'rect');
        background.setAttribute('x', '0');
        background.setAttribute('y', String(y + 9));
        background.setAttribute('width', '350');
        background.setAttribute('height', '12');
        background.setAttribute('rx', '6');
        background.setAttribute('class', 'chart-track');
        const bar = document.createElementNS(namespace, 'rect');
        bar.setAttribute('x', '0');
        bar.setAttribute('y', String(y + 9));
        bar.setAttribute('width', String(350 * entry.percentage / 100));
        bar.setAttribute('height', '12');
        bar.setAttribute('rx', '6');
        bar.setAttribute('fill', color);
        svg.append(title, percent, background, bar);

        const item = document.createElement('li');
        const dot = document.createElement('span');
        dot.className = 'legend-dot';
        dot.style.backgroundColor = color;
        const label = document.createElement('span');
        label.textContent = `${entry.name} · ${entry.hours} h`;
        item.append(dot, label);
        legend.append(item);
    });
    svg.setAttribute('viewBox', `0 0 360 ${Math.max(80, totals.length * 43 + 10)}`);
}

function formatDate(value) {
    // Les dates du planning arrivent en ISO depuis le serveur et sont présentées en jour/mois.
    const [year, month, day] = value.split('-');
    return `${day}/${month}`;
}
