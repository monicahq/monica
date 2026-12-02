<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\ContactSortEnum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ContactSortEnumTest extends TestCase
{
    #[Test]
    public function it_offers_the_list_every_order_but_the_last_view(): void
    {
        $this->assertSame(['name', 'nickname', 'last-spoke', 'added'], ContactSortEnum::listValues());
        $this->assertFalse(ContactSortEnum::LastViewed->isOfferedOnTheList());
    }

    #[Test]
    public function it_orders_the_list_by_name_when_asked_for_an_order_it_cannot_show(): void
    {
        $this->assertEquals(ContactSortEnum::LastSpoke, ContactSortEnum::forTheList('last-spoke'));
        $this->assertEquals(ContactSortEnum::Name, ContactSortEnum::forTheList('last-viewed'));
        $this->assertEquals(ContactSortEnum::Name, ContactSortEnum::forTheList(null));
    }
}
