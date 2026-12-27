# Music Library preview comparison

The public production library was opened in Chrome at 1440px and 390px without starting audio. The reference was also checked against `themes/TUOUGM5pjax/footer.php`, `css/style.css`, `js/accordion.js` and the active player script `js/audio(5)-track-trigger.js`.

The preview follows the production blue borders, dark album cards, artwork and radio selector, numbered track list, selected-track highlight and triangle, translucent panel, and desktop two-column/mobile stacked layout. The panel opens above the single fixed player. The compact player remains in place when the panel closes.

The five album labels and track titles come from the public catalog. Artwork is local. Album and track selection update the visual preview only. The lyrics area contains an explanatory placeholder, and the screen-awake checkbox changes only its visual state. No audio, wake lock, authorization, API calls or WordPress integration is provided. The static page background and compact player differ from the production page, and responsive panel height accommodates the approved compact player.

Local Chrome checks at 1440px, 390px and 320px covered opening, album selection, track selection and closing. The checks found no horizontal overflow, page errors or media requests. Production screenshots were used for comparison and are not committed.
