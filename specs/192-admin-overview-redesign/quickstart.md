# Quickstart: Admin overview redesign

Checks that prove the screen once built. The rules they prove are in [spec.md](spec.md).

## Prerequisites

```bash
composer install && bun install
php artisan migrate:fresh --seed
bun run build
```

Sign in as an administrator, then open `/admin`.

## Automated

```bash
php artisan test --compact tests/Unit/ViewModels/Admin tests/Feature/Controllers/App/Admin
vendor/bin/pint --dirty --format agent
vendor/bin/phpstan analyse
php artisan monica:localize --check
```

## By hand

| Scenario | Do | Expect |
| --- | --- | --- |
| Default period | Open `/admin` | 30 days chosen, 30 bars, best bar black, readout names the best day |
| Each period | Pick 7 days, 90 days, 12 months | Figures, captions and bars follow. 12 months shows 12 bars and **Best month** |
| Period kept | Pick 90 days, press **Count again**, reload | 90 days still chosen |
| Bad period | Open `/admin?period=abc` | 200, 30 days chosen |
| Readout | Hover, tab to and tap a bar | Readout shows that day, returns to the best day on leaving |
| Keyboard | Tab into the chart, press arrows, Home and End | One tab stop, focus moves bar by bar, readout follows |
| Waiting queue | Submit a marketplace version | Panel names how many wait, no green tick |
| Empty instance | Fresh install with one account, then none | Notice shown, zeros, chart without bars, no failure |
| Delivery | Seed one bounced email in 702 | Reads 99.9%, never 100% |
| Widths | 320, 768 and 1280 pixels | No sideways scroll, grids reflow as the spec says |
| Language | Switch to Arabic and French | Mirrored, counted phrases read right at 0, 1 and many |
| Motion | Enable reduced motion | No animation on a period change |

Out of scope and unchanged: the sidebar, the top bar and the yellow notice.
