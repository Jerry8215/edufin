/* ============================================================
   EduFin · JavaScript del cliente
   - Progreso de cuestionarios
   - Marcado de módulos educativos (AJAX)
   - Gráficos con Chart.js
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {

  /* ---- Contador de progreso en los quiz ---- */
  const form = document.querySelector('form.quiz');
  const prog = document.getElementById('quizProgress');
  if (form && prog) {
    const groups = new Set(
      [...form.querySelectorAll('input[type=radio]')].map(i => i.name)
    );
    const total = groups.size;
    const update = () => {
      let answered = 0;
      groups.forEach(name => {
        if (form.querySelector('input[name="' + name + '"]:checked')) answered++;
      });
      prog.textContent = answered + ' / ' + total + ' respondidas';
    };
    form.addEventListener('change', update);
    update();
  }

  /* ---- Marcar módulo educativo como leído ---- */
  document.querySelectorAll('.btn-mod').forEach(btn => {
    btn.addEventListener('click', async function () {
      const modulo = this.dataset.modulo;
      this.disabled = true;
      try {
        const res = await fetch(window.EDUFIN_BASE + '/api/progreso.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'modulo=' + encodeURIComponent(modulo)
        });
        const data = await res.json();
        if (data.ok) {
          const card = document.getElementById('mod-' + modulo);
          if (data.done) {
            this.textContent = '✔ Completado';
            this.classList.remove('btn-ghost'); this.classList.add('btn-success');
            card && card.classList.add('done');
          } else {
            this.textContent = 'Marcar como leído';
            this.classList.add('btn-ghost'); this.classList.remove('btn-success');
            card && card.classList.remove('done');
          }
          const fill = document.querySelector('.progress-fill');
          if (fill) { fill.style.width = data.porcentaje + '%'; fill.textContent = data.porcentaje + '%'; }
        }
      } catch (e) {
        alert('No se pudo guardar el progreso. ¿Está activo el servidor?');
      } finally {
        this.disabled = false;
      }
    });
  });

  /* ---- Gráfico del simulador (líneas) ---- */
  const simEl = document.getElementById('simData');
  const growthCanvas = document.getElementById('growthChart');
  if (simEl && growthCanvas && window.Chart) {
    const d = JSON.parse(simEl.textContent);
    new Chart(growthCanvas, {
      type: 'line',
      data: {
        labels: d.labels.map(y => 'Año ' + y),
        datasets: d.series.map(s => ({
          label: s.label,
          data: s.data,
          borderColor: s.color,
          backgroundColor: s.color + '22',
          tension: .25,
          fill: false,
          pointRadius: 2
        }))
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: {
          y: { ticks: { callback: v => '$' + v.toLocaleString() } }
        }
      }
    });
  }

  /* ---- Gráfico del dashboard (dona de progreso educativo) ---- */
  const eduEl = document.getElementById('eduData');
  const eduCanvas = document.getElementById('eduChart');
  if (eduEl && eduCanvas && window.Chart) {
    const d = JSON.parse(eduEl.textContent);
    new Chart(eduCanvas, {
      type: 'doughnut',
      data: {
        labels: ['Completado', 'Pendiente'],
        datasets: [{
          data: [d.done, d.rest],
          backgroundColor: ['#0ea5a4', '#e2e8f0'],
          borderWidth: 0
        }]
      },
      options: {
        cutout: '68%',
        plugins: { legend: { position: 'bottom' } }
      }
    });
  }
});
