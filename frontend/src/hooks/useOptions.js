import { useEffect, useState } from 'react'
import client from '../api/client'

/**
 * Fetches a resource list and maps it to { value, label } select options.
 * `label` may be a key string or a function (row) => string.
 */
export default function useOptions(endpoint, label = 'name') {
  const [options, setOptions] = useState([])

  useEffect(() => {
    let active = true
    client
      .get(endpoint, { params: { per_page: 100 } })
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
  }, [endpoint, label])

  return options
}
