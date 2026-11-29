# Publishing with GitHub Desktop and Packagist

Repository: <https://github.com/will-wright1/magento-reviews-app>
Package: <https://packagist.org/packages/review-automation/magento2-reviews>

Both already exist. Preserve the package name, `ReviewAutomation_Reviews` module ID, MIT licence and contributor notices. Do not create a second Packagist submission or add a manifest `version` field.

## Before publishing

1. Confirm the website checkout and production baseline. Other local module preparations may contain unrelated changes; do not deploy them implicitly. Assemble only the reviewed website changes on the verified production baseline if releasing separately.
2. Deploy/verify the product destination and shared registration/support form before any package metadata points to a newly created page. Until then the package homepage uses the existing Magento catalogue. Keep its published version/date unchanged until Packagist resolves the release.
3. Run `composer validate --strict`, `python3 tools/check.py` and `php tests/run.php`. Complete the relevant Magento staging checks in `TESTING.md` and record exact platform/PHP/database/theme/transport versions. Mocked transport tests are not delivery or inbox confirmation.
4. Review licence, contributor credits, manifest, changelog, compatibility and migration notes. Keep credentials, private configuration, store identifiers and customer data out of commits and screenshots.
5. In GitHub Desktop, add/open the existing module repository; do not nest another repository. Review and commit only the scoped changes, then push the reviewed branch and merge through the normal workflow. Keep GitHub About aligned with the verified product page.

## Publish a beta

Create a GitHub release targeting the tested commit with the next version tag and mark beta releases as **pre-release**. The examples below verify `0.1.0-beta.1`. Do not move an existing tag. After GitHub/Packagist integration has indexed it, verify:

```sh
composer show --all review-automation/magento2-reviews 0.1.0-beta.1
```

Check its exact source reference, MIT licence and homepage, then use a clean supported Magento project with its normal Adobe repository credentials:

```sh
composer require 'review-automation/magento2-reviews:0.1.0-beta.1'
bin/magento module:enable ReviewAutomation_Reviews
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
```

Deploy the actual frontend/admin themes and locales, retaining matching preprocessed templates. Confirm fresh installation remains disabled and upgrade retains settings, opt-outs and legacy links. No additional module repository is needed; standard Magento Composer authentication/plugin setup still applies. For an installation already on the proposed beta series, use `composer require 'review-automation/magento2-reviews:^0.1@beta'` when deliberately allowing future beta updates. Do not document this as available before indexing.

Only after exact-version resolution succeeds, update the website catalogue/detail page and README with the published version and release date. Verify live catalogue, detail, installation, registration, support and legacy single-module links. If the homepage moves from the fallback to the detail page after a release, publish that metadata in a subsequent version rather than rewriting a tag.

Packagist credentials belong in account configuration, never source or CI. Verify automatic updates in Packagist settings when authorised to release; check public indexing and update the package through its existing Packagist listing if needed.

Launch posts stay drafts until separately published by the owner.

References: [Packagist publishing](https://packagist.org/about), [Composer schema](https://getcomposer.org/doc/04-schema.md), [Adobe component naming](https://developer.adobe.com/commerce/php/development/build/component-name).
