# Changelog

## [Unreleased]

- Bugfix: Check access of content elements in recent changes widget against their page
- Bugfix: Only list and count images whose metadata the user may edit in image widget

## [1.9.0] - 2026-11-02

- Feature: Add widget for searches without results (indexed_search)
- Feature: Add widget for searches without results (ke_search)
- Feature: Make day thresholds of widgets configurable
- Feature: Make search threshold of widget configurable
- Bugfix: Ignore excludePageUids in total page count

## [1.8.0] - 2026-08-14

- Feature: Add widget with content statistics
- Feature: Add widget for missing page fields
- Feature: Add widget for untranslated pages
- Feature: Add link to show all results in pagetree (TYPO3 only)
- Feature: Add match/total counter to all widgets
- Feature: Apply access checks before cutting result lists
- Feature: Add anchors to content element widgets

## [1.7.0] - 2026-08-11

- Feature: Add preview links to matching frontend pages
- Feature: Add badge to show »new« pages
- Feature: Add widget for recent changes
- Bugfix: Catch exception for missing files in image widget

## [1.6.0] - 2026-04-21

- Feature: Drop support for TYPO3 v11, add support for TYPO3 v14

## [1.5.1] - 2026-03-23

- Bugfix: Catch empty page exception

## [1.5.0] - 2025-12-12

- Feature: Add widget for empty pages
- Feature: Add config to set pagetypes to check for empty pages

## [1.4.0] - 2025-12-01

- Feature: Add dashboard preset

## [1.3.0] - 2025-11-27

- Feature: Add widget for daily missions
- Feature: Add widget for broken links
- Feature: Add DDEV with demo setup

## [1.2.2] - 2025-11-05

- Bugfix: Add missing dashboard group for TYPO3 < v13

## [1.2.1] - 2025-10-10

- Bugfix: Fix limit restriction in TYPO3 v13
- Bugfix: Remove double widget title in TYPO3 v13

## [1.2.0] - 2025-09-29

- Feature: Add widget to show images without alt text
- Feature: Add widget to show long hidden content (show content which is hidden for more than x days)

## [1.1.1] - 2025-09-22

- Bugfix: Use correct access right fields

## [1.1.0] - 2025-09-22

- Feature: Add widget to show long hidden pages (show pages which are hidden for more than x days)
- Feature: Add widget to show fresh pages (show pages updated in the last x days)
- Feature: Check access rights for pages (don't show/link pages for editors they have no access to)

## [1.0.0] - 2025-06-04

- Initial release
