# API plan (future)

This project has **no backend today**.

## Proposed endpoints (later)

### `POST /api/chat`
- Body: `{ messages: [], attachments?: [] }`
- Returns: streamed or JSON assistant message

### `POST /api/uploads`
- Multipart file upload
- Returns: `{ id, url, name, mime }`

### Notes
- Keep CORS locked to known origins
- Rate-limit public chat
- Never expose model keys in the frontend
