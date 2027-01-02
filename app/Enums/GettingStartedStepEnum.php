<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Enums;

use App\Contracts\Translatable;
use Override;

enum GettingStartedStepEnum: string implements Translatable
{
    case FirstContact = 'first_contact';
    case FirstRelationship = 'first_relationship';
    case FirstLifeEvent = 'first_life_event';
    case FirstKeepInTouch = 'first_keep_in_touch';
    case FirstManualReminder = 'first_manual_reminder';
    case FirstKnowledgeNote = 'first_knowledge_note';
    case CustomLifeEventType = 'custom_life_event_type';
    case CustomContactTemplate = 'custom_contact_template';

    public function label(): string
    {
        return match ($this) {
            self::FirstContact => 'Add your first contact',
            self::FirstRelationship => 'Add a relationship',
            self::FirstLifeEvent => 'Record a life event',
            self::FirstKeepInTouch => 'Set up Keep in touch',
            self::FirstManualReminder => 'Create a reminder',
            self::FirstKnowledgeNote => 'Write your first note',
            self::CustomLifeEventType => 'Create your own life event type',
            self::CustomContactTemplate => 'Customise a contact template',
        };
    }

    public function section(): GettingStartedSectionEnum
    {
        return match ($this) {
            self::CustomLifeEventType, self::CustomContactTemplate => GettingStartedSectionEnum::Personalize,
            default => GettingStartedSectionEnum::Discover,
        };
    }

    /** @return list<string> */
    #[Override]
    public function translationKeys(): array
    {
        return [$this->label()];
    }
}
