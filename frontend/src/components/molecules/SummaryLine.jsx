// Рядок підсумку «Назва: значення» всередині <dl class="summary__lines">
export function SummaryLine({ label, children, valueClassName = 'tabular' }) {
  return (
    <div className="summary__line">
      <dt>{label}</dt>
      <dd className={valueClassName}>{children}</dd>
    </div>
  );
}
