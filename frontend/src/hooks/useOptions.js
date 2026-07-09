import { useEffect, useState } from 'react'
import client from '../api/client'

/**
 * Fetches a resource list and maps it to { value, label } select options.
 * `label` may be a key string or a function (row) => string.
 */
export default function useOptions(endpoint, label = 'name', params = null) {
  const [options, setOptions] = useState([])
  const paramsKey = params ? JSON.stringify(params) : ''

  useEffect(() => {
    let active = true
    if (!endpoint) {
      setOptions([])
      return
    }
    client
      .get(endpoint, { params: { per_page: 100, ...(params || {}) } })
      .then(({ data }) => {
        if (!active) return
        const items = data.data.items || data.data || []
        setOptions(
          items.map((row) => ({
            value: row.id,
            label: typeof label === 'function' ? label(row) : row[label],
          })),
        )
      })
      .catch(() => active && setOptions([]))
    return () => {
      active = false
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [endpoint, label, paramsKey])

  return options
}
