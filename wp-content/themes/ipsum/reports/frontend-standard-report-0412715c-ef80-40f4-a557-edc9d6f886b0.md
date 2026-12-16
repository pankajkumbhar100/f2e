# Frontend Coding Standards Check Report

- **Run:** `0412715c-ef80-40f4-a557-edc9d6f886b0`
- **Timestamp:** 2026-12-14T14:01:30.185Z
- **Project root:** `/var/www/html/f2e/wp-content/themes/ipsum`
- **Scope:** project
- **Categories:** a11y
- **Files scanned:** 81
- **Findings:** 25
- **Duration:** 504 ms

## Conclusion

**Not compliant** — score **34/100**.

3 critical or serious checks failed (25 instances) and 0 moderate checks failed (0 instances). A score of 100 is a clean scan score, not a WCAG certificate. WCAG 2.2 Level AA conformance requires every applicable Level A and AA success criterion to pass, and the Accessibility Checker 2024 study counts only 100 as compliant. A score from 85 to 99 is semi-compliant: that study treats scores above 85 as partly compliant, and the City of New York’s 2023 benchmark sets 85 as the minimum passing score for WCAG 2.1 AA. A score below 85 is not compliant. This score is below the 2024 average site score of about 60/100. This verdict covers checks this scan could detect. Automated tools miss some WCAG criteria, so a formal conformance claim still needs a manual review (WebAIM Million 2025).

| Verdict | Score |
| --- | --- |
| Scan score | 100 |
| Semi-compliant | 85–99 |
| Not compliant | below 85 | ← this scan

## Summary

| Severity | Count |
| --- | --- |
| critical | 0 |
| serious | 25 |
| moderate | 0 |
| minor | 0 |

| Category | Count |
| --- | --- |
| a11y | 25 |

## Recommendations

- Fix the 25 critical or serious finding(s) first; they are the ones most likely to block screen reader and keyboard users.
- Highest concentration of issues is in the a11y category (25 finding(s)).

## Critical

No findings at this severity.

## Serious

| File path | Rule name | Count | File wise Compliance Status |
| --- | --- | --- | --- |
| `patterns/cta-membership.php` | Links require valid href | 2 | Semi-compliant |
| `patterns/events-list.php` | Links require valid href | 4 | Semi-compliant |
| `patterns/footer-subscribe.php` | Links require valid href | 1 | Semi-compliant |
| `patterns/format-link.php` | Links require valid href | 1 | Semi-compliant |
| `patterns/gallery-grid-full.php` | Links require valid href | 1 | Semi-compliant |
| `patterns/gallery-grid-wide.php` | Links require valid href | 1 | Semi-compliant |
| `patterns/gallery-grid.php` | Links require valid href | 1 | Semi-compliant |
| `patterns/overlay-profile.php` | Links require valid href | 5 | Not compliant |
| `patterns/page-bio.php` | Page must have a descriptive title | 1 | Semi-compliant |
| `patterns/page-blog-home.php` | Links require valid href | 1 | Not compliant |
| `patterns/page-blog-home.php` | Page must have a descriptive title | 1 | Not compliant |
| `patterns/page-soon.php` | Links require valid href | 1 | Not compliant |
| `patterns/page-soon.php` | Page must have a descriptive title | 1 | Not compliant |
| `patterns/text-faqs.php` | Accordion controls must expose expanded state | 4 | Semi-compliant |

## Moderate

No findings at this severity.

## Minor

No findings at this severity.

Each table lists one rule in a file at that severity. File wise Compliance Status is for the whole file: 100 is a scan score, 85–99 is Semi-compliant, and below 85 is Not compliant.
