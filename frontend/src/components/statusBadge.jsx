export default function statusBadge(row) {
  return (
    <span className={row.status ? 'badge badge--ok' : 'badge badge--off'}>
      {row.status ? 'Active' : 'Inactive'}
    </span>
  )
}
