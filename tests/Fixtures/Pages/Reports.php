<?php

namespace Arzcode\FilamentDocs\Tests\Fixtures\Pages;

use Filament\Pages\Page;
use UnitEnum;

/**
 * Open to everyone in the panel.
 */
class Reports extends Page
{
    /** Set by a test to nest it under another item, as `$navigationParentItem` would. */
    public static ?string $nestedUnder = null;

    protected static string|UnitEnum|null $navigationGroup = 'Content';
    protected static ?int $navigationSort = 2;
    protected string $view = 'filament-panels::pages.dashboard';

    public static function getNavigationParentItem(): ?string
    {
        return static::$nestedUnder;
    }
}
