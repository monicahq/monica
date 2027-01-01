# Contract: Platform Adapter

```ts
interface Adapter {
  readonly platform: string;
  readonly label: string;
  matches(url: URL): boolean;
  normalizeProfileUrl(url: URL): string | null;
  parseSelection(text: string): ProposedFields;
}
```

- The three operations are synchronous and pure: same input, same output, no `fetch`, no `browser`, no date of today.
- `parseSelection` returns only what matches [R13](../research.md#parsing). It returns no note: the core puts the rest there.
- An adapter is added by writing its file and adding it to `registry.ts`. Its `label` is a brand name, never translated.

## Facebook

Hosts: `facebook.com` and its `www`, `web`, `m` and `mbasic` subdomains. Another host never matches, `facebook.com.example.org` included.

| Address | Result |
| --- | --- |
| `https://www.facebook.com/dwight.schrute?__tn__=x` | `https://www.facebook.com/dwight.schrute` |
| `https://m.facebook.com/dwight.schrute/about` | `https://www.facebook.com/dwight.schrute` |
| `https://www.facebook.com/profile.php?id=100001&sk=about` | `https://www.facebook.com/profile.php?id=100001` |
| `https://www.facebook.com/people/Dwight-Schrute/100001/` | `https://www.facebook.com/profile.php?id=100001` |
| `/profile.php` without a numeric `id` | No match |
| `/`, `/groups/…`, `/events/…`, `/pages/…`, `/watch`, `/marketplace`, `/share/…`, `/story.php`, `/photo`, `/reel/…` | No match |
| `/dwight.schrute/posts/1`, `/dwight.schrute/photos` | No match: only the profile and its About section are supported |
