# Changelog

All notable changes to this project will be documented in this file.

The format is based on Keep a Changelog (https://keepachangelog.com/en/1.1.0/),
and this project adheres to Semantic Versioning (https://semver.org/).

## [Unreleased]

### Experimental
- performance.js: Password strength meter on registration to encourage safer passwords
- performance.js: Show/Hide password toggle on login and register forms for better usability
- performance.js: Prevent double-submitting forms to avoid duplicate requests and accidental repeat actions
- performance.js: Optional "Remember email" using localStorage on the login form (device-only, not server stored)
- performance.js: Online/Offline status banner to inform users when connectivity is lost
- performance.js: Idle auto-logout with a 30s warning on the dashboard for better session security
- performance.js: Sortable columns and CSV export for the Services table on the dashboard to aid data review
- index.html/index.php: Social icon images set to loading="lazy" to improve page load performance
- dashboard.php: Logout links now point to logout.php; performance.js ensures empty Logout links are fixed at runtime
- index.html/index.php/dashboard.php: Included performance.js (experimental)

Note: enhancements.js was renamed to performance.js to better reflect its scope; references updated accordingly.

## [1.1.1] - 2025-10-30

Release type: patch (user-facing fixes and small improvements)

### Changed
- index.html: Register button now activates on a single click (usability)
- index.html: Forms now submit to server endpoints (login.php, register.php)
- register.php: Auto-login after successful registration and redirect to dashboard.php

### Fixed
- index.html: Removed duplicate JavaScript block
- index.html: Corrected redirect logic; removed client-side redirect to dashboard.html and rely on server redirect to dashboard.php

### Security
- index.html: Password fields now use type="password" so input is masked while typing

### Accessibility
- index.html: Added alt text to social icon images

## [1.1.0] - 2025-10-30

Release type: minor (new user-facing additions without breaking changes)

### Added
- Navigation script for site header/menu (nav.js) ([eeddbb5])
- Navigation stylesheet (nav.css) ([e97512f])
- Dashboard stylesheet (dashboard.css) ([25170da])
- Initial project files uploaded ([1e67c46])

### Changed
- Updated dashboard.php ([02bc337])

[eeddbb5]: https://github.com/azexus/wina-bwangu/commit/eeddbb5
[02bc337]: https://github.com/azexus/wina-bwangu/commit/02bc337
[1e67c46]: https://github.com/azexus/wina-bwangu/commit/1e67c46
[e97512f]: https://github.com/azexus/wina-bwangu/commit/e97512f
[25170da]: https://github.com/azexus/wina-bwangu/commit/25170da
