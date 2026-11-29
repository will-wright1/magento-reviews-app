# Changelog

## 0.1.0-beta.1 — 29 November 2026

- Added William James Wright author/homepage/support metadata while retaining the Composer package, Magento identity, MIT licence and contributor credit.
- Added opt-in registration and direct-support links under existing module configuration, reusing the shared website form and Confirm Delete Actions registration screen.
- Documented current development install/upgrade commands, support requirements, compatibility evidence and release gates.
- The package homepage points to the Review Automation guide on the William James Wright website.

## Development updates — 23 October 2026

- Fixed email table-row containment and refreshed all five default customer email templates (`ea7d55c`). Saved Admin template copies require separate edits.
- Updated responsive customer landing pages and preserved POST confirmation/form-key protections.
- Replaced invalid dummy-token admin test links with explicit sample-only previews that do not expire or record customer actions (`641936d`). Old test links remain invalid; real token expiry is unchanged.

## Initial standalone extraction — 22 October 2026

- Extracted the shared Magento review automation functionality into `ReviewAutomation_Reviews`.
- Added Composer packaging, configurable store branding, neutral emails and disabled-by-default sending.
- Unified cron and manual email dispatch with shared locking, suppression and eligibility checks.
- Made public invitations independent of satisfaction and replaced sentiment/unsubscribe GET mutations with POST confirmation forms.
- Added order/feedback uniqueness, explicit transactional legacy imports and compatibility routing for imported tokens.
- Included isolated regression checks, PHP CI, runtime smoke tooling and installation, migration and publishing instructions.

Magento end-to-end staging acceptance remains required before the first stable release.
