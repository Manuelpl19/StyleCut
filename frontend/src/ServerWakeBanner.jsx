import { useEffect, useState } from 'react';
import { API_URL } from './api';

// /up no tiene CORS; se usa un endpoint ligero de la API
const HEALTH_URL = `${API_URL}/services`;

export default function ServerWakeBanner() {
  const [visible, setVisible] = useState(false);

  useEffect(() => {
    let done = false;
    let retry;
    const showTimer = setTimeout(() => { if (!done) setVisible(true); }, 1500);

    const ping = () => {
      fetch(HEALTH_URL)
        .then((res) => {
          if (!res.ok) throw new Error(res.status);
          done = true;
          setVisible(false);
        })
        .catch(() => { if (!done) retry = setTimeout(ping, 3000); });
    };
    ping();

    return () => { done = true; clearTimeout(showTimer); clearTimeout(retry); };
  }, []);

  if (!visible) return null;

  return (
    <div role="status" className="bg-amber-50 border-b border-amber-200 text-amber-900 text-sm text-center px-4 py-2">
      Despertando el servidor gratuito… la primera carga puede tardar hasta 30 segundos.
    </div>
  );
}
