# Assumptions
- One venue, public wall and public image URLs: consent explicitly covers public access; use only consenting adults and non-sensitive photos. No private gallery.
- A random 256-bit browser cookie identifies repeat visitors for one year; only its hash is stored. Shared devices share identity; clearing cookies loses access. Admin can remove photos on request.
- 1–5 JPEG/PNG/WebP files per visit, 5 MiB each and 24 megapixels maximum; no SVG or executable file storage. BLOBs simplify portable deployment. Metadata is not stripped; do not upload sensitive images.
- Each upload queues new photos first and all older photos once per visit. FIFO, one-second idle polling and five-second slots; active slides are not interrupted. Reload replays queue from start. Queue is retained until deletion.
- Consent withdrawal deletes visitor, photos and queue records; an already visible slide may remain until its slot ends. No automatic retention schedule; owner must manage deletion.
- Single owner password configured locally; HTTPS and restricted venue access recommended. No production rate limiting or moderation before display.
- Database packet limit must exceed 5 MiB and PHP post_max_size exceed 25 MiB; configure upload_max_filesize at least 5M and post_max_size at least 30M.
