<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use PhpCsFixer\Fixer\ClassNotation\SingleTraitInsertPerStatementFixer;
use PhpCsFixer\Fixer\Comment\HeaderCommentFixer;
use PhpCsFixer\Fixer\LanguageConstruct\NullableTypeDeclarationFixer;
use PhpCsFixer\Fixer\Strict\DeclareStrictTypesFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/bootstrap',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/public',
        __DIR__.'/resources',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])
    ->withRootFiles()
    ->withSkip([
        __DIR__.'/bootstrap/cache',
        '*.blade.php',
    ])
    ->withPreparedSets(laravel: true)
    ->withRules([
        DeclareStrictTypesFixer::class,
        SingleTraitInsertPerStatementFixer::class,
    ])
    ->withConfiguredRule(NullableTypeDeclarationFixer::class, [
        'syntax' => 'question_mark',
    ])
    ->withConfiguredRule(HeaderCommentFixer::class, [
        'header' => "SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>\nSPDX-License-Identifier: AGPL-3.0-or-later",
        'validator' => '/^SPDX-FileCopyrightText: 2016-20\d{2} Monica Team and contributors <https:\/\/github\.com\/monicahq\/monica\/graphs\/contributors>\nSPDX-License-Identifier: AGPL-3\.0-or-later$/',
        'comment_type' => 'comment',
        'location' => 'after_declare_strict',
        'separate' => 'both',
    ]);
