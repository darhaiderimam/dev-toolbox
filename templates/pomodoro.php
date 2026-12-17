<section class="card timer">
    <h1>Pomodoro</h1>
    <p class="muted">25 minutes focus, 5 minutes break. Runs entirely in your browser.</p>
    <div class="clock" id="clock">25:00</div>
    <div class="actions">
        <button class="btn" type="button" id="start">Start</button>
        <button class="btn secondary" type="button" id="pause">Pause</button>
        <button class="btn secondary" type="button" id="reset">Reset</button>
    </div>
    <div class="chips">
        <button class="chip" type="button" data-minutes="25">Focus 25</button>
        <button class="chip" type="button" data-minutes="5">Break 5</button>
        <button class="chip" type="button" data-minutes="15">Long break 15</button>
    </div>
    <p class="muted" id="mode-label">Mode: Focus</p>
</section>
<script>
(() => {
  const clock = document.getElementById('clock');
  const modeLabel = document.getElementById('mode-label');
  let total = 25 * 60;
  let remaining = total;
  let timer = null;

  const render = () => {
    const m = String(Math.floor(remaining / 60)).padStart(2, '0');
    const s = String(remaining % 60).padStart(2, '0');
    clock.textContent = `${m}:${s}`;
  };

  const stop = () => {
    if (timer) {
      clearInterval(timer);
      timer = null;
    }
  };

  document.getElementById('start').addEventListener('click', () => {
    if (timer) return;
    timer = setInterval(() => {
      if (remaining <= 0) {
        stop();
        modeLabel.textContent = 'Mode: Done — take a breath';
        return;
      }
      remaining -= 1;
      render();
    }, 1000);
  });

  document.getElementById('pause').addEventListener('click', stop);
  document.getElementById('reset').addEventListener('click', () => {
    stop();
    remaining = total;
    render();
  });

  document.querySelectorAll('[data-minutes]').forEach((btn) => {
    btn.addEventListener('click', () => {
      stop();
      const minutes = Number(btn.getAttribute('data-minutes'));
      total = minutes * 60;
      remaining = total;
      modeLabel.textContent = `Mode: ${minutes === 25 ? 'Focus' : 'Break'}`;
      render();
    });
  });

  render();
})();
</script>
