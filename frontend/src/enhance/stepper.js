/**
 * Степпер на сторінці товару: ± змінюють число в полі, межі беруться з min/max.
 * Без JS кнопок не видно, лишається звичайне поле type="number".
 */
export function initSteppers() {
  document.querySelectorAll('[data-stepper]').forEach((stepper) => {
    const input = stepper.querySelector('input');
    if (!input) return;

    stepper.addEventListener('click', (event) => {
      const button = event.target.closest('[data-step]');
      if (!button) return;
      const next = Number(input.value || 1) + Number(button.dataset.step);
      input.value = String(Math.min(Number(input.max), Math.max(Number(input.min), next)));
    });
  });
}
