# Notes

- Built as a theme-first practical test, including CPT registration and booking storage inside the theme.
- For production, CPTs and booking persistence would usually move into a small plugin so data survives theme changes.
- The speaker grid uses `WP_Query` and shared render helpers for both initial page load and REST responses.
- Filtering uses the WordPress REST API because it keeps the server-side query clear and avoids a page reload.
- Booking requests are stored as private `zaan_sdt_booking` posts visible in wp-admin only.
- Public pages never render visitor names or emails; admin columns expose booking details for site managers.
- Inputs are sanitized, dynamic output is escaped, emails are validated server-side, and REST requests require a nonce.
- Demo speaker data was seeded locally with WP-CLI and is documented in `docs/demo-speaker-data.md`.
