# Quickstart: SPDX copyright notices

Run from the repository root. `uvx` fetches the REUSE tool on first use.

## 1. Every file is covered (SC-001)

```bash
uvx reuse lint
```

Expected: the summary reports the project as compliant, with no file missing copyright or licence
information, and the used licences are `AGPL-3.0-or-later`, `MIT` and `CC-BY-4.0` only.

## 2. Nothing but comments changed (SC-002)

```bash
vendor/bin/pint --test --format agent
vendor/bin/phpstan analyse --no-progress
PAO_DISABLE=1 php artisan test --parallel --compact
```

Expected: all three pass.

## 3. A new file gets its notice (SC-003)

```bash
php artisan make:class Helpers/NoticeProbe --no-interaction
vendor/bin/pint --dirty --format agent
head -8 app/Helpers/NoticeProbe.php
rm app/Helpers/NoticeProbe.php
```

Expected: the notice sits after `declare(strict_types=1);`.

## 4. A file without a notice is caught (SC-004)

```bash
printf '{{-- A probe. --}}\n' > resources/views/components/notice-probe.blade.php
uvx reuse lint; echo "exit $?"
rm resources/views/components/notice-probe.blade.php
```

Expected: a non zero exit, and the probe named among the files without licensing information.

## 5. Third party files keep their licence (SC-005)

```bash
uvx reuse spdx | grep -A6 'FileName: ./lang/fr_FR/auth.php'
```

Expected: the Laravel Lang holder and `MIT` in the expression. Repeat for
`.specify/scripts/bash/common.sh` and for a `speckit-*` skill: `MIT`, and no Monica copyright line.
