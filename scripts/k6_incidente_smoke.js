import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  vus: 20,
  duration: '60s',
  thresholds: {
    http_req_failed: ['rate<0.05'],
    http_req_duration: ['p(95)<1200'],
  },
};

const base = __ENV.BASE_URL || 'http://localhost/sistema_salas_v3_avancado';

export default function () {
  const home = http.get(`${base}/`);
  check(home, {
    'home 2xx/3xx': (r) => r.status >= 200 && r.status < 400,
  });

  const login = http.get(`${base}/login`);
  check(login, {
    'login 2xx/3xx': (r) => r.status >= 200 && r.status < 400,
  });

  sleep(1);
}
