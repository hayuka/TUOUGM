// Run against an explicitly selected local WordPress instance.
const assert = require('node:assert/strict');
const base = new URL(process.env.TUOUGM_TEST_BASE || 'http://127.0.0.1:18093');
assert(['localhost', '127.0.0.1'].includes(base.hostname) && base.protocol === 'http:');
(async () => {
  for (const path of ['/', '/en/']) {
    for (const query of ['?track=123&track=456&album=789', '?album=123&album=456&track=789']) {
      const response = await fetch(new URL(path + query, base), { redirect: 'manual' });
      assert.equal(response.status, 200, path + query + ' must retain duplicate parameters');
      assert.equal(response.headers.get('location'), null);
    }
    const normal = await fetch(new URL(path + '?track=123&utm_source=test', base), { redirect: 'manual' });
    assert.equal(normal.status, 200);
  }
  console.log('Landing canonical duplicate preservation: PASS');
})().catch(error => { console.error(error); process.exitCode = 1; });
