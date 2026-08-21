# aurox-meta-inquiry-ui

Standalone Meta Inquiry chat UI (frontend only).
HTML / CSS / JS — no Laravel, CRM, admin, or backend.

## Structure

```
public/           runnable site
  index.html
  css/
  js/
  images/
  icons/
prompts/          AI prompt drafts
docs/             roadmap & notes
```

## Run locally

```bash
cd public
php -S 127.0.0.1:5173
```

Open: http://127.0.0.1:5173/

## Notes

- UI is frontend-only; chat replies are simulated.
- Uploads stay in the browser (no server upload).
