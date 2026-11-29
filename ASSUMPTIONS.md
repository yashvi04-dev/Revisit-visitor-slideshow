# Assumptions and Design Decisions

The original assignment describes the core visitor photo slideshow functionality but leaves several implementation details unspecified. The following assumptions were made to address these gaps.

## 1. Application Environment

**Gap:** The assignment does not specify the number of venues or display screens.

**Assumption:** The application supports one venue with a shared public slideshow displayed on a computer or connected television.

**Reason:** A single-venue architecture satisfies the core requirements without introducing unnecessary multi-tenant complexity.

## 2. Returning Visitor Identification

**Gap:** The assignment does not specify how returning visitors should be identified.

**Assumption:** A random 256-bit browser cookie identifies visitors for one year. Only its hash is stored in the database.

**Reason:** Browser-based identification avoids mandatory account registration, passwords and email collection while providing convenient recognition.

**Limitation:** Clearing cookies or changing browsers prevents automatic recognition. Shared browsers share visitor identity.

## 3. Photograph Upload Limits

**Gap:** The assignment does not specify supported image formats, quantities or file sizes.

**Assumption:**

- Minimum one and maximum five photographs per upload.
- Maximum file size of 5 MiB per photograph.
- Supported formats: JPEG, PNG and WebP.
- Maximum image resolution of 24 megapixels.
- SVG and executable files are not accepted.

**Reason:** These restrictions balance image quality, server performance, storage consumption and upload security.

## 4. Photograph Storage

**Gap:** The assignment does not specify where photographs should be stored.

**Assumption:** Photographs are stored as BLOBs in the MySQL database.

**Reason:** Database storage simplifies portable deployment, transactional consistency and deletion of associated visitor data without managing separate upload directories.

**Limitation:** Database size increases as more photographs are uploaded. Image metadata is not stripped.

## 5. Slideshow Duration

**Gap:** The assignment requires photographs to display for a specific duration but does not define that duration.

**Assumption:** Each photograph is allocated a five-second display slot. The display polls for new queue entries every second when idle.

**Reason:** Five seconds provides sufficient viewing time while maintaining a reasonable slideshow pace.

## 6. Slideshow Queue Management

**Gap:** The assignment does not specify the order of photographs or how simultaneous uploads should be handled.

**Assumption:** A First-In, First-Out (FIFO) queue is used. Database transactions and queue locking coordinate concurrent uploads. Active slides are not interrupted.

**Reason:** FIFO provides predictable ordering and prevents new uploads from unnecessarily interrupting photographs already being displayed.

Reloading the display replays the retained queue from the beginning. Queue entries remain until associated data is deleted.

## 7. Previous Photograph Replay

**Gap:** The assignment does not specify whether previous photographs should play before or after newly uploaded photographs.

**Assumption:** Newly uploaded photographs are queued first, followed by previously stored photographs belonging to the recognised visitor.

**Reason:** Prioritising new photographs gives visitors immediate feedback while still satisfying the returning visitor requirement.

## 8. Memories Gallery and Manual Replay

**Gap:** The assignment does not specify whether returning visitors should be able to replay photographs without uploading new ones.

**Assumption:** Returning visitors can view their saved photographs in a memories gallery and select Replay All Memories after confirming consent.

**Reason:** This improves usability and gives visitors greater control over their previously uploaded photographs.

The gallery is associated with the recognised browser identity. However, photographs intended for the public slideshow are not treated as confidential content.

## 9. Privacy and Consent

**Gap:** The assignment does not define photograph consent or privacy policies.

**Assumption:** Visitors must explicitly consent before uploading or manually replaying photographs. Consent covers public slideshow display and public image access.

The application is intended for consenting adults and non-sensitive photographs.

**Reason:** Explicit consent helps visitors understand how their photographs will be used.

## 10. Consent Withdrawal and Deletion

**Gap:** The assignment does not specify photograph removal or consent withdrawal.

**Assumption:** Visitors can withdraw consent and delete their associated photographs and queue records. The administrator can also remove photographs when requested.

**Reason:** Visitors should retain control over their uploaded content.

An already displayed photograph may remain visible until its current slideshow slot ends.

## 11. Data Retention

**Gap:** The assignment does not define a photograph retention period.

**Assumption:** Photographs remain stored until deleted by the visitor or administrator. No automatic retention schedule is implemented.

**Reason:** Persistent storage supports returning visitor functionality without introducing an arbitrary expiry period.

**Limitation:** The venue owner must manage storage and retention responsibly.

## 12. Administrator Access

**Gap:** The assignment does not define administrative roles or authentication requirements.

**Assumption:** A single administrator password is configured locally.

**Reason:** A single-owner model is sufficient for the intended small-venue application and avoids unnecessary role-management complexity.

HTTPS and restricted administrative access are recommended for deployment.

## 13. User Interface

**Gap:** The assignment does not specify a visual theme or interface layout.

**Assumption:** A colourful, responsive SaaS-style interface is used, with separate visitor upload and slideshow display pages.

**Reason:** A clear and engaging interface improves visitor participation while allowing the slideshow to run independently on a connected screen.

## 14. Technology and Deployment

**Gap:** The assignment does not mandate a programming language, framework or database.

**Assumption:** Core PHP, MySQL/MariaDB, HTML, CSS and vanilla JavaScript are used with Apache.

**Reason:** These technologies are compatible with Windows XAMPP and Ubuntu Apache environments and require no additional frontend build tools.

## 15. Server Configuration

**Gap:** The assignment does not specify server resource limits.

**Assumption:**

- PHP upload_max_filesize: at least 5M.
- PHP post_max_size: at least 30M.
- Database max_allowed_packet: greater than 5 MiB.

**Reason:** These settings support the selected photograph upload limits and database storage approach.

## 16. Production Scope and Limitations

**Gap:** The assignment does not specify enterprise-level security, moderation or scalability requirements.

**Assumption:** The application is an academic prototype intended for controlled venue usage.

Production-level rate limiting, automated content moderation, distributed slideshow synchronisation and automatic retention management are outside the current scope.

**Reason:** Development prioritises the core assignment requirements while documenting limitations transparently.

These features would be considered before deploying the application for unrestricted public use.
