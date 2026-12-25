// Resolve landing parameters only against the authorized player catalog.
(function(root, factory) {
  if (typeof module === 'object' && module.exports) module.exports = factory();
  else root.tuougmPlayerLanding = factory();
})(typeof window !== 'undefined' ? window : globalThis, function() {
  'use strict';

  function parameterId(params, name) {
    const values = params.getAll(name);
    if (values.length !== 1 || !/^[1-9][0-9]*$/.test(values[0])) return null;
    const number = Number(values[0]);
    return Number.isSafeInteger(number) && String(number) === values[0] ? values[0] : null;
  }

  function resolve(search, catalog) {
    if (!Array.isArray(catalog)) return null;
    const params = new URLSearchParams(search);
    const trackId = parameterId(params, 'track');
    const albumId = parameterId(params, 'album');
    const albums = catalog.filter(function(album) {
      return album && !album.archive_only && Array.isArray(album.tracks) && album.tracks.length;
    });
    if (trackId) {
      for (const album of albums) {
        const index = album.tracks.findIndex(track => track && String(track.id) === trackId);
        if (index >= 0) return { albumId: album.id, index: index };
      }
    }
    if (albumId) {
      const album = albums.find(item => String(item.id) === albumId);
      if (album) return { albumId: album.id, index: 0 };
    }
    return null;
  }

  return { resolve: resolve };
});
