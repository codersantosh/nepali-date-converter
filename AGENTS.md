# AGENTS.md

Guidance for OpenCode sessions in this repo. Nepali Date Converter converts
between English (AD) and Nepali (BS) dates: converter widget + shortcodes
(`[nepali-date-converter]`, `[ndc-today-date]`), post-date conversion, and
developer functions (`ndc_convert_eng_to_nep()`, `ndc_convert_nep_to_eng()` —
both always return the date-data array; check the `error` key).

## Build & verify

- No JS build step. PHP plugin; floors: `Requires at least: 4.9`,
  `Requires PHP: 7.2` (do not raise floors in a patch).
- Tests: `php tests/run.php` (dependency-free stub runner; notices are
  promoted to failures). CI also lints on PHP 7.2 and 8.6.
- Plugin Check: shipped-code errors must be 0. Findings inside `tests/` and
  `.github/` are not shipped (excluded from the distribution staging) — they
  do not count against the release.

## Releasing a version

Bump the version in all of these:

- `nepali-date-converter.php` → `Version:` header **and**
  `NEPALI_DATE_CONVERTER_VERSION`
- `readme.txt` → `Stable tag:` **and** top entry in `== Changelog ==`
- `readme.md` → matching top entry in `## Changelog`

`Tested up to` lives in `readme.txt` only; raise it only after verification
on the target WP version. Keep changelog entries for security fixes vague —
never name endpoints, capabilities, parameters, or reproduction steps.

Release flow: branch `fix/X.Y.Z-hotfix` → PR → merge to `main` first, then
tag `vX.Y.Z` (tag must point at a commit on `main`; the deploy guard enforces
ancestry). The deploy workflow is release-triggered: publish a non-prerelease
GitHub Release to deploy to WordPress.org SVN (`wordpress-org` environment +
tag policy `v*`; `SVN_USERNAME`/`SVN_PASSWORD` repo secrets). Dry-runs via
`workflow_dispatch` (`ref=<tag>`, `dry_run=true`) build/package only and never
commit to SVN. **Attach the built ZIP + `.sha256` to the Release** — the deploy
job downloads the asset from the Release, not from workflow artifacts.
