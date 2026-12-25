// Run against an explicitly selected local WordPress instance.
const assert = require('node:assert/strict');
const base = new URL(process.env.TUOUGM_TEST_BASE || 'http://127.0.0.1:18093');
assert(['localhost', '127.0.0.1'].includes(base.hostname) && base.protocol === 'http:');
(async () => {
  for (const path of ['/', '/en/']) {
    const normal = new URL(path + '?track=123&utm_source=test', base);
    const direct = await fetch(normal, { redirect: 'manual' });
    assert.equal(direct.status, 200);
    for (const query of ['?track=123&track=456&album=789&utm_source=test', '?album=123&album=456&track=789&utm_source=test']) {
      const url = new URL(path + query, base);
      const response = await fetch(url, { redirect: 'manual' });
      assert.equal(response.status, 301, 'WordPress canonicalizes duplicate query keys');
      const target = new URL(response.headers.get('location'), url);
      assert.equal(target.origin, base.origin);
      assert.equal(target.pathname, path);
      assert.equal(target.searchParams.get('utm_source'), 'test');
      const key = query.startsWith('?track') ? 'track' : 'album';
      assert.equal(target.searchParams.getAll(key).length, 1);
      const final = await fetch(target);
      assert.equal(final.status, 200);
    }
  }
  console.log('Standard WordPress landing canonicalization: PASS');
})().catch(error => { console.error(error); process.exitCode = 1; });
