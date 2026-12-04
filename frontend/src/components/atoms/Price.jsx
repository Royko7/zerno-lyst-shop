import { formatPrice } from '../../lib/format.js';

export function Price({ value, as: Tag = 'span', className = '' }) {
  return <Tag className={['tabular', className].filter(Boolean).join(' ')}>{formatPrice(value)}</Tag>;
}
