
import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  thresholds: {
    http_req_duration: ['p(95)<1000'],
    http_req_failed: ['rate<0.01'],
  },
};

const BASE_URL = __ENV.URL || 'http://localhost:8080';

export default function () {
  const home = http.get(`${BASE_URL}/`);

  check(home, {
    'halaman utama status 200': (r) => r.status === 200,
  });

  const healthz = http.get(`${BASE_URL}/healthz`);

  check(healthz, {
    'healthz status 200': (r) => r.status === 200,
  });

  const health = http.get(`${BASE_URL}/health`);

  check(health, {
    'health database status 200': (r) => r.status === 200,
    'database berstatus ok': (r) => r.body.includes('"db":"ok"'),
  });

  sleep(1);
}
