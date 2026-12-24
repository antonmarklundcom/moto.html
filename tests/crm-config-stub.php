<?php
/**
 * Test double for lib/vendercrm-config.php. verify.sh puts it into a THROWAWAY
 * copy of the site so enviar.php can post to tests/mock-crm.php, which is plain
 * http on 127.0.0.1. The real helper only accepts a public https origin, and
 * must stay that way: its own rules are tested by tests/vendercrm-config.php.
 */

declare(strict_types=1);

namespace VenderCRM;

final class Config
{
    /** null = "no canonical source": cfg() then reads VENDERCRM_* from the environment. */
    public static function optional(string $publicRoot, ?array $environment = null): ?self
    {
        return null;
    }
}
