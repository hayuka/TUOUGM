const assert = require('node:assert/strict');
const test = require('node:test');
const { resolve } = require('../themes/TUOUGM5pjax/js/player-landing.js');

const albums = [
  { id: '1', archive_only: true, tracks: [{ id: '9' }] },
  { id: '2', archive_only: false, tracks: [{ id: '10' }, { id: '11' }] },
  { id: '3', archive_only: false, tracks: [{ id: '11' }, { id: '12' }] },
  { id: '4', archive_only: false, tracks: [] }
];

test('selects authorized normal albums and the first matching shared track', () => {
  assert.deepEqual(resolve('?album=3', albums), { albumId: '3', index: 0 });
  assert.deepEqual(resolve('?album=3&track=11', albums), { albumId: '2', index: 1 });
  assert.deepEqual(resolve('?track=12', albums), { albumId: '3', index: 1 });
  assert.equal(resolve('?track=9', albums), null);
  assert.equal(resolve('?album=1', albums), null);
  assert.equal(resolve('?album=4', albums), null);
  assert.equal(resolve('?track=999', albums), null);
  assert.deepEqual(resolve('?track=999&album=3&utm_source=test', albums), { albumId: '3', index: 0 });
});

test('rejects duplicate, noncanonical and unsafe values independently', () => {
  for (const value of ['', '0', '01', '-1', '%2B1', '%201', '1.0', '1e1', '9007199254740992', '9999999999999999999999']) {
    assert.equal(resolve('?track=' + value, albums), null, value);
    assert.deepEqual(resolve('?track=' + value + '&album=3', albums), { albumId: '3', index: 0 });
  }
  assert.equal(resolve('?track=10&track=11', albums), null);
  assert.deepEqual(resolve('?track=10&track=11&album=3', albums), { albumId: '3', index: 0 });
  assert.deepEqual(resolve('?track=11&album=2&album=3', albums), { albumId: '2', index: 1 });
  assert.equal(resolve('?album=2&album=3', albums), null);
  assert.equal(resolve('?album=2', null), null);
});
