import { useCallback, useEffect, useState } from 'react'
import client, { parseError } from '../api/client'

/** Simple GET hook returning { data, loading, error, reload }. */
export default function useApi(url, params) {
  const [data, setData] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)

  const key = JSON.stringify(params || {})

  const reload = useCallback(async () => {
    setLoading(true)
    try {
      const res = await client.get(url, { params })
      setData(res.data.data)
      setError(null)
    } catch (err) {
      setError(parseError(err).message)
    } finally {
      setLoading(false)
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [url, key])

  useEffect(() => {
    reload()
  }, [reload])

  return { data, loading, error, reload }
}
