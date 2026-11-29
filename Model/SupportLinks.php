<?php
declare(strict_types=1);

namespace ReviewAutomation\Reviews\Model;

use Composer\InstalledVersions;

/** Opt-in website links; never include store configuration or customer data. */
final class SupportLinks
{
    private const PACKAGE = 'review-automation/magento2-reviews';
    private const CATALOGUE = 'https://www.williamjameswright.co.uk/magento-modules';

    public function getRegistrationUrl(): string
    {
        return self::forVersion($this->getInstalledVersion());
    }

    public function getSupportUrl(): string
    {
        return self::forVersion($this->getInstalledVersion(), true);
    }

    public static function forVersion(?string $version, bool $support = false): string
    {
        $module = 'review-automation';
        if ($version !== null && preg_match('/\A[A-Za-z0-9][A-Za-z0-9._+-]{0,63}\z/', $version)) {
            $module .= '@' . $version;
        }

        return self::CATALOGUE . '?module=' . rawurlencode($module)
            . ($support ? '&purpose=support' : '') . '#register-modules';
    }

    private function getInstalledVersion(): ?string
    {
        return class_exists(InstalledVersions::class) && InstalledVersions::isInstalled(self::PACKAGE)
            ? InstalledVersions::getPrettyVersion(self::PACKAGE)
            : null;
    }
}
