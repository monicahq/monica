# Research: Newest support requests first

## R1. Which date orders the queue

- **Decision**: the opening date, `created_at`, descending.
- **Rationale**: it is the date each row shows and the one the queue already sorts by.
- **Rejected**: `last_activity_at`, which would put an old request on top while its row reads "1 week ago".

## R2. Where the order lives

- **Decision**: reverse both sort keys, `created_at` then `id`, in `SupportQueue::query()`.
- **Rationale**: the screen, the API and MCP all read the queue through it. Reversing `id` too keeps ties stable across
  pages, and lets the existing index on `status` and `created_at` be read backwards.
- **Rejected**: an order parameter, which nobody asked for.

## R3. What has to be announced

- **Decision**: an entry in the API changelog, marked as breaking; none in What's new.
- **Rationale**: the API reference promised the oldest first, so an integration may rely on it. In the product, only
  administrators see the queue.
